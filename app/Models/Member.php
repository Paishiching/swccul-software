<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'member_id', 'name', 'name_bn', 'phone', 'password', 'email', 'nid',
        'date_of_birth', 'address', 'photo', 'savings_balance',
        'status', 'nominee_name', 'nominee_phone', 'nominee_relation',
        'joining_date', 'last_login_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'joining_date'    => 'date',
        'date_of_birth'   => 'date',
        'savings_balance' => 'decimal:2',
        'last_login_at'   => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans()
    {
        return $this->hasMany(Loan::class)->whereIn('status', ['active', 'overdue']);
    }

    // ── Accessors ─────────────────────────────────────────
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
        'active'   => '<span class="badge paid">সক্রিয়</span>',
            'inactive' => '<span class="badge overdue">নিষ্ক্রিয়</span>',
            'pending'  => '<span class="badge pending">যাচাই বাকি</span>',
            default    => '',
        };
    }

    public function getAvatarTextAttribute(): string
    {
        return mb_substr($this->name, 0, 1);
    }

    public function getTotalDepositAttribute(): float
    {
        return $this->transactions()->where('type', 'deposit')->where('status', 'paid')->sum('amount');
    }

    public function getTotalWithdrawAttribute(): float
    {
        return $this->transactions()->where('type', 'withdraw')->where('status', 'paid')->sum('amount');
    }

    /**
     * Next member_id preview/generate — 'TW-XXXX' format.
     * boot()-এর creating hook এবং কোনো preview endpoint (যেমন MemberController::nextId)
     * — দুই জায়গা থেকেই এই একই method কল হওয়া উচিত, যাতে ফরম্যাট mismatch না হয়।
     *
     * lockForUpdate() ব্যবহার করা হয়েছে race condition ঠেকাতে (দুইজন admin একসাথে
     * member create করলে duplicate member_id না হয়) — কিন্তু এটা কার্যকর হবে শুধু
     * তখনই যখন এই method একটা DB::transaction() এর ভেতর থেকে কল হবে।
     * তাই MemberController::store() অবশ্যই DB::transaction() দিয়ে wrap করতে হবে।
     */
    public static function generateNextMemberId(): string
    {
        $last = static::withTrashed()
            ->orderByRaw("CAST(SUBSTRING_INDEX(member_id, '-', -1) AS UNSIGNED) DESC")
            ->whereRaw("member_id REGEXP '^TW-[0-9]+$'")
            ->lockForUpdate()
            ->value('member_id');

        $next = $last ? ((int) explode('-', $last)[1]) + 1 : 1;

        return 'TW-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    // ── Auto-generate member ID ────────────────────────────
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            if (empty($member->member_id)) {
                $member->member_id = static::generateNextMemberId();
            }
        });
    }

    // ── Scopes ────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('member_id', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%");
        });
    }
    public function profitDistributionItems()
    {
        return $this->hasMany(ProfitDistributionItem::class);
    }
}
