<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id', 'member_id', 'borrower_type',
        'external_name', 'external_phone', 'external_nid', 'identity_document_type', 'identity_document_path', 'identity_document_back_path', 'applicant_photo_path', 'external_address', 'public_application_token',
        'principal_amount', 'interest_rate', 'profit_rate_basis', 'referrer_member_id', 'referral_bonus_rate', 'referral_bonus_amount', 'referral_transaction_id',
        'duration_months', 'monthly_installment', 'total_payable',
        'paid_amount', 'remaining_amount', 'status', 'purpose',
        'guarantor_name', 'guarantor_phone', 'guarantor_member_id', 'requested_disbursement_method', 'requested_disbursement_account', 'approved_date',
        'disburse_date', 'due_date', 'approved_by', 'remarks',
    ];

    protected $casts = [
        'principal_amount'    => 'decimal:2',
        'interest_rate'       => 'decimal:2',
        'monthly_installment' => 'decimal:2',
        'total_payable'       => 'decimal:2',
        'paid_amount'         => 'decimal:2',
        'remaining_amount'    => 'decimal:2',
        'approved_date'       => 'date',
        'disburse_date'       => 'date',
        'due_date'            => 'date',
    ];

    // ── Relationships ──────────────────────────────────────
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }

    public function referrer()
    {
        return $this->belongsTo(Member::class, 'referrer_member_id')->withTrashed();
    }

    public function guarantorMember()
    {
        return $this->belongsTo(Member::class, 'guarantor_member_id')->withTrashed();
    }

    public function referralTransaction()
    {
        return $this->belongsTo(Transaction::class, 'referral_transaction_id');
    }

    // ── Borrower Helpers ───────────────────────────────────
    public function getBorrowerNameAttribute(): string
    {
        return $this->borrower_type === 'external'
            ? ($this->external_name ?? 'অজানা')
            : (optional($this->member)->name ?? 'অজানা');
    }

    public function getBorrowerPhoneAttribute(): string
    {
        return $this->borrower_type === 'external'
            ? ($this->external_phone ?? '—')
            : (optional($this->member)->phone ?? '—');
    }

    public function getIsExternalAttribute(): bool
    {
        return $this->borrower_type === 'external';
    }

    // ── Calculated Attributes ──────────────────────────────
    public function getProgressPercentAttribute(): float
    {
        if ($this->total_payable <= 0) return 0;
        return round(($this->paid_amount / $this->total_payable) * 100, 1);
    }

    public function getProgressColorAttribute(): string
    {
        $pct = $this->progress_percent;
        if ($this->status === 'overdue') return 'var(--red)';
        if ($pct >= 70) return 'var(--green)';
        if ($pct >= 30) return 'var(--yellow)';
        return 'var(--red)';
    }

    // ── Interest Calculation (Flat Rate) ───────────────────
    public static function calculateInstallment(float $principal, float $rate, int $months): array
    {
        $interest = ($principal * $rate * $months) / 100;
        $total    = $principal + $interest;
        $monthly  = round($total / $months, 2);
        return [
            'interest'            => round($interest, 2),
            'total_payable'       => round($total, 2),
            'monthly_installment' => $monthly,
        ];
    }

    /** Calculate a flat percentage applied once to the full loan term. */
    public static function calculateInstallmentForTerm(float $principal, float $termRate, int $months): array
    {
        $profit = round($principal * $termRate / 100, 2);
        $total = round($principal + $profit, 2);
        return [
            'interest' => $profit,
            'total_payable' => $total,
            'monthly_installment' => $months > 0 ? round($total / $months, 2) : 0,
        ];
    }
    public static function generateReceiptNumber(): string
    {
        $year = now()->year;
        $prefix = "TWSC-{$year}-";

        // দুই table মিলিয়ে unique রাখতে চাইলে
        $lastLoan = static::where('receipt_number', 'like', $prefix . '%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(receipt_number, '-', -1) AS UNSIGNED) DESC")
            ->value('receipt_number');

        $lastTxn = \App\Models\Transaction::where('receipt_number', 'like', $prefix . '%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(receipt_number, '-', -1) AS UNSIGNED) DESC")
            ->value('receipt_number');

        $maxLoan = $lastLoan ? (int) explode('-', $lastLoan)[2] : 0;
        $maxTxn  = $lastTxn  ? (int) explode('-', $lastTxn)[2]  : 0;
        $next    = max($maxLoan, $maxTxn) + 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    // ── Auto-generate Loan ID ──────────────────────────────
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($loan) {
            if (empty($loan->loan_id)) {
                $year  = now()->year;
                $count = static::whereYear('created_at', $year)->count() + 1;
                $loan->loan_id = 'LN-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
            }
            $loan->remaining_amount = $loan->total_payable - $loan->paid_amount;
        });

        static::updating(function ($loan) {
            $loan->remaining_amount = $loan->total_payable - $loan->paid_amount;
            if ($loan->remaining_amount <= 0) {
                $loan->status = 'completed';
            }
        });
    }

    // ── Scopes ─────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['active', 'overdue']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function installments()
    {
        return $this->hasMany(LoanInstallment::class);
    }

    public function disbursementTransaction()
    {
        return $this->hasOne(Transaction::class)->where('type', 'loan_disburse')->latestOfMany();
    }

    public function generateInstallments(): void
    {
        if ($this->installments()->exists()) {
            return; // ইতিমধ্যে তৈরি থাকলে skip
        }

        $date    = \Carbon\Carbon::parse($this->disburse_date);
        $months  = $this->duration_months;
        $running = 0;

        // মোট payable এর মধ্যে interest এর অনুপাত (flat rate হওয়ায় প্রতি কিস্তিতে একই ratio প্রযোজ্য)
        $interestRatio = $this->total_payable > 0
            ? ($this->total_payable - $this->principal_amount) / $this->total_payable
            : 0;

        $runningPrincipal = 0;
        $runningInterest  = 0;

        for ($i = 1; $i <= $months; $i++) {
            $dueDate = $date->copy()->addMonths($i);

            if ($i === $months) {
                $amount        = round($this->total_payable - $running, 2); // শেষ কিস্তিতে rounding diff সমন্বয়
                $interestPart  = round($this->total_payable - $this->principal_amount - $runningInterest, 2);
                $principalPart = round($amount - $interestPart, 2);
            } else {
                $amount        = $this->monthly_installment;
                $interestPart  = round($amount * $interestRatio, 2);
                $principalPart = round($amount - $interestPart, 2);
                $running          += $amount;
                $runningPrincipal += $principalPart;
                $runningInterest  += $interestPart;
            }

            $this->installments()->create([
                'installment_no' => $i,
                'due_date'       => $dueDate->toDateString(),
                'amount'         => $amount,
                'principal_part' => $principalPart,
                'interest_part'  => $interestPart,
            ]);
        }
    }
}
