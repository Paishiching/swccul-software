<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanInstallment extends Model
{
    protected $fillable = [
        'loan_id', 'installment_no', 'due_date', 'amount',
        'principal_part', 'interest_part',
        'paid_amount', 'status', 'paid_date', 'transaction_id',
    ];

    protected $casts = [
        'due_date'       => 'date',
        'paid_date'      => 'date',
        'amount'         => 'decimal:2',
        'principal_part' => 'decimal:2',
        'interest_part'  => 'decimal:2',
        'paid_amount'    => 'decimal:2',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function scopeOverdue($query)
    {
        return $query->whereIn('status', ['pending', 'partial'])->whereDate('due_date', '<', now());
    }

    public function scopeDueThisMonth($query)
    {
        return $query->whereMonth('due_date', now()->month)->whereYear('due_date', now()->year);
    }

    public function getRemainingAttribute(): float
    {
        return (float) $this->amount - (float) $this->paid_amount;
    }
}
