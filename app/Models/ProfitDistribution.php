<?php
// app/Models/ProfitDistribution.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfitDistribution extends Model
{
    protected $fillable = [
        'year', 'period_type', 'month', 'profit_rate', 'bonus_rate', 'bonus_min_months',
        'status', 'total_distributed', 'created_by', 'approved_at',
    ];

    protected $casts = [
        'month'       => 'integer',
        'approved_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(ProfitDistributionItem::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
