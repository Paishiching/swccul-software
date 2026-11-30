<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'txn_id', 'public_receipt_token', 'member_id', 'loan_id', 'type', 'amount', 'balance_after',
        'status', 'payment_method', 'reference', 'payment_proof',
        'reject_reason', 'note', 'created_by', 'requested_by', 'approved_by', 'approved_at',
        'transaction_date', 'receipt_number',
    ];

    protected $casts = [
        'amount'           => 'decimal:2',
        'balance_after'    => 'decimal:2',
        'transaction_date' => 'date',
        'approved_at'      => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────
    public function member()
    {
        return $this->belongsTo(Member::class)->withTrashed();
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }

    public function requester()
    {
        return $this->belongsTo(Member::class, 'requested_by');
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    // ── Accessors ─────────────────────────────────────────
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
        'deposit'          => 'জমা',
        'withdraw'         => 'উত্তোলন',
        'loan_installment' => 'ঋণ কিস্তি',
        'monthly_savings'  => 'মাসিক সঞ্চয়',
        'loan_disburse'    => 'ঋণ বিতরণ',
        'admission_fee'    => 'ভর্তি ফি',
        'profit'           => 'লভ্যাংশ',
        'referral_bonus'   => 'রেফারেল বোনাস',
        'loan_penalty'     => 'লোনের জরিমানা',
        'share_penalty'    => 'শেয়ারের জরিমানা',
        default            => $this->type,
           };
    }

    public function getTypeBadgeAttribute(): string
    {
        $cls = match ($this->type) {
        'deposit', 'loan_installment', 'monthly_savings' => 'tx-type deposit',
        'withdraw'      => 'tx-type withdraw',
        'loan_disburse' => 'tx-type loan',
        'admission_fee' => 'tx-type admission',
        'profit', 'referral_bonus', 'loan_penalty', 'share_penalty' => 'tx-type profit',
        default         => 'tx-type saving',
       };
      return "<span class=\"{$cls}\">{$this->type_label}</span>";
    }

    /**
     * Receipt number generate — race-condition-safe.
     * Same MySQL row-lock ব্যবহার করে যাতে দুইজন admin একসাথে
     * request পাঠালে duplicate receipt_number না হয়।
     * IMPORTANT: এই method সবসময় একটা DB::transaction() এর ভেতর থেকে কল করতে হবে।
     */
    public static function generateReceiptNumber(): string
    {
        $year   = now()->year;
        $prefix = "TWSC-{$year}-";

        $last = static::withTrashed()
            ->where('receipt_number', 'like', $prefix . '%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(receipt_number, '-', -1) AS UNSIGNED) DESC")
            ->lockForUpdate()
            ->value('receipt_number');

        $next = $last ? ((int) explode('-', $last)[2]) + 1 : 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    // ── Auto-generate TXN ID ───────────────────────────────
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($txn) {
            if (empty($txn->txn_id)) {
                $year = now()->year;

                // lockForUpdate দিয়ে count নেওয়া — same year এর মধ্যে duplicate ঠেকাতে
                $count = static::withTrashed()
                        ->whereYear('created_at', $year)
                        ->lockForUpdate()
                        ->count() + 1;

                $txn->txn_id = 'TXN-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    // ── Scopes ────────────────────────────────────────────
    public function scopeDeposits($query)
    {
        return $query->where('type', 'deposit');
    }

    public function scopeWithdrawals($query)
    {
        return $query->where('type', 'withdraw');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRequested($query)
    {
        return $query->whereNotNull('requested_by');
    }
}
