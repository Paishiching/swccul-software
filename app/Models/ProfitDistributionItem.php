<?php
// app/Models/ProfitDistributionItem.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfitDistributionItem extends Model
{
    protected $fillable = [
        'profit_distribution_id', 'member_id', 'avg_balance',
        'regular_months', 'base_profit', 'bonus_amount',
        'total_profit', 'transaction_id',
    ];

    protected $casts = [
        'avg_balance'   => 'decimal:2',
        'base_profit'   => 'decimal:2',
        'bonus_amount'  => 'decimal:2',
        'total_profit'  => 'decimal:2',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function distribution()
    {
        return $this->belongsTo(ProfitDistribution::class, 'profit_distribution_id');
    }
}
