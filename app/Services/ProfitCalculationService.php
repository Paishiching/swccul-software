<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Transaction;
use App\Models\ProfitDistribution;
use App\Models\ProfitDistributionItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\TenureProfitRateCalculator;

class ProfitCalculationService
{
    /**
     * Preview করে (কোনো কিছু save না করেই) কে কত profit পাবে তা বের করে দেয়।
     *
     * $periodType: 'yearly' | 'monthly'
     * $month: শুধু monthly হলে দরকার (1-12)
     * $memberIds: null মানে সব active member, নাহলে শুধু এই id গুলোর জন্য হিসাব হবে
     */
    public function preview(
        int $year,
        string $periodType,
        ?int $month,
        string $rateMode,
        float $profitRate,
        float $bonusRate,
        int $bonusMinMonths,
        ?array $memberIds = null,
        ?float $tenureBaseRate = null,
        ?int $tenureMilestoneMonths = null,
        ?float $tenureMilestoneRate = null,
        ?float $tenureIncrementRate = null
    ): array {
        $query = Member::active();
        if ($memberIds !== null) {
            $query->whereIn('id', $memberIds);
        }
        $members = $query->get(['id', 'member_id', 'name', 'joining_date']);

        // rate_mode = tenure হলে প্রতি সদস্যের joining date অনুযায়ী rate আলাদা হবে
        $tenureCalculator = $rateMode === 'tenure'
            ? new TenureProfitRateCalculator(
                $tenureBaseRate ?? 2.0,
                $tenureMilestoneMonths ?? 24,
                $tenureMilestoneRate ?? 3.0,
                $tenureIncrementRate ?? 1.0,
            )
            : null;

        // tenure হিসাবের জন্য এই period-এর শেষ তারিখ পর্যন্ত মাস গণনা হবে
        $asOfDate = $periodType === 'monthly'
            ? Carbon::create($year, $month, 1)->endOfMonth()
            : Carbon::create($year, 12, 31);

        $results = [];
        $totalProfit = 0;

        foreach ($members as $member) {
            if ($periodType === 'monthly') {
                $balance = $this->getClosingBalance($member->id, $year, $month);
                $hasDeposit = $this->hasDepositInMonth($member->id, $year, $month);
                $regularMonths = $hasDeposit ? 1 : 0;
                $bonusThreshold = min($bonusMinMonths, 1); // monthly-তে ১ মাসের বেশি লাগবে না
            } else {
                $balance = array_sum($this->getMonthlyClosingBalances($member->id, $year)) / 12;
                $regularMonths = $this->countRegularMonths($member->id, $year);
                $bonusThreshold = $bonusMinMonths;
            }

            if ($balance <= 0) {
                continue; // ব্যালেন্স-ই ছিল না, বাদ
            }

            // flat mode হলে সবার rate same; tenure mode হলে joining date অনুযায়ী আলাদা
            $memberRate = $profitRate;
            if ($tenureCalculator && $member->joining_date) {
                $memberRate = $tenureCalculator->rateFor(Carbon::parse($member->joining_date), $asOfDate);
            }

            $baseProfit  = round($balance * ($memberRate / 100), 2);
            $bonusAmount = ($regularMonths >= $bonusThreshold)
                ? round($balance * ($bonusRate / 100), 2)
                : 0;

            $totalMemberProfit = round($baseProfit + $bonusAmount, 2);

            $results[] = [
                'member_id'      => $member->id,
                'member_code'    => $member->member_id,
                'member_name'    => $member->name,
                'profit_rate'    => $memberRate,
                'avg_balance'    => round($balance, 2),
                'regular_months' => $regularMonths,
                'base_profit'    => $baseProfit,
                'bonus_amount'   => $bonusAmount,
                'total_profit'   => $totalMemberProfit,
            ];

            $totalProfit += $totalMemberProfit;
        }

        return ['items' => $results, 'total' => round($totalProfit, 2)];
    }
    /**
     * প্রতি মাসের শেষ দিনের closing balance (১২টি মাসের array)। yearly-এর জন্য।
     */
    protected function getMonthlyClosingBalances(int $memberId, int $year): array
    {
        $balances = [];

        $carry = Transaction::where('member_id', $memberId)
                ->where('status', 'paid')
                ->where('transaction_date', '<', "{$year}-01-01")
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->value('balance_after') ?? 0;

        for ($m = 1; $m <= 12; $m++) {
            $lastInMonth = Transaction::where('member_id', $memberId)
                ->where('status', 'paid')
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $m)
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->value('balance_after');

            if ($lastInMonth !== null) {
                $carry = $lastInMonth;
            }

            $balances[$m] = (float) $carry;
        }

        return $balances;
    }

    /**
     * নির্দিষ্ট একটা মাসের শেষ দিনের closing balance। monthly-এর জন্য।
     */
    protected function getClosingBalance(int $memberId, int $year, int $month): float
    {
        $lastInMonth = Transaction::where('member_id', $memberId)
            ->where('status', 'paid')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->value('balance_after');

        if ($lastInMonth !== null) {
            return (float) $lastInMonth;
        }

        // ঐ মাসে transaction না থাকলে, তার আগের সর্বশেষ known balance
        $endOfMonth = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        return (float) (Transaction::where('member_id', $memberId)
                ->where('status', 'paid')
                ->where('transaction_date', '<=', $endOfMonth)
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->value('balance_after') ?? 0);
    }

    /**
     * কয়টা মাসে সদস্য কমপক্ষে একটা deposit/monthly_savings করেছে (yearly)
     */
    protected function countRegularMonths(int $memberId, int $year): int
    {
        return Transaction::where('member_id', $memberId)
            ->where('status', 'paid')
            ->whereIn('type', ['deposit', 'monthly_savings'])
            ->whereYear('transaction_date', $year)
            ->distinct()
            ->count(DB::raw('MONTH(transaction_date)'));
    }

    /**
     * নির্দিষ্ট মাসে deposit করেছে কিনা (monthly)
     */
    protected function hasDepositInMonth(int $memberId, int $year, int $month): bool
    {
        return Transaction::where('member_id', $memberId)
            ->where('status', 'paid')
            ->whereIn('type', ['deposit', 'monthly_savings'])
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->exists();
    }

    /**
     * $items — preview()-এর রেজাল্ট (admin কোনো row হাতে edit করে থাকলে সেটাসহ)।
     * এখানে আর নতুন করে balance/rate calculate করা হয় না — যা পাঠানো হয়েছে ঠিক তাই সেভ হবে।
     */
    public function approve(
        int $year,
        string $periodType,
        ?int $month,
        string $rateMode,
        float $profitRate,
        float $bonusRate,
        int $bonusMinMonths,
        array $items,
        ?float $tenureBaseRate = null,
        ?int $tenureMilestoneMonths = null,
        ?float $tenureMilestoneRate = null,
        ?float $tenureIncrementRate = null
    ): ProfitDistribution {
        $total = round(array_sum(array_column($items, 'total_profit')), 2);

        return DB::transaction(function () use (
            $year, $periodType, $month, $rateMode, $profitRate, $bonusRate, $bonusMinMonths,
            $items, $total, $tenureBaseRate, $tenureMilestoneMonths, $tenureMilestoneRate, $tenureIncrementRate
        ) {
            $label = $periodType === 'monthly'
                ? Carbon::create($year, $month, 1)->translatedFormat('F') . " {$year}"
                : "{$year}";

            $distribution = ProfitDistribution::create([
                'year'                    => $year,
                'period_type'             => $periodType,
                'month'                   => $periodType === 'monthly' ? $month : null,
                'rate_mode'               => $rateMode,
                'profit_rate'             => $profitRate,
                'bonus_rate'              => $bonusRate,
                'bonus_min_months'        => $bonusMinMonths,
                'tenure_base_rate'        => $rateMode === 'tenure' ? ($tenureBaseRate ?? 2.0) : null,
                'tenure_milestone_months' => $rateMode === 'tenure' ? ($tenureMilestoneMonths ?? 24) : null,
                'tenure_milestone_rate'   => $rateMode === 'tenure' ? ($tenureMilestoneRate ?? 3.0) : null,
                'tenure_increment_rate'   => $rateMode === 'tenure' ? ($tenureIncrementRate ?? 1.0) : null,
                'status'                  => 'approved',
                'total_distributed'       => $total,
                'created_by'              => auth()->id(),
                'approved_at'             => now(),
            ]);

            foreach ($items as $item) {
                $member = Member::where('id', $item['member_id'])->lockForUpdate()->first();
                if (!$member) continue;

                $totalProfit = round((float) $item['total_profit'], 2);

                $member->increment('savings_balance', $totalProfit);
                $member->refresh();

                $txn = Transaction::create([
                    'member_id'        => $member->id,
                    'type'             => 'profit',
                    'amount'           => $totalProfit,
                    'balance_after'    => $member->savings_balance,
                    'status'           => 'paid',
                    'payment_method'   => 'cash',
                    'note'             => "{$label} সালের লভ্যাংশ",
                    'transaction_date' => now()->toDateString(),
                    'created_by'       => auth()->id(),
                ]);

                ProfitDistributionItem::create([
                    'profit_distribution_id' => $distribution->id,
                    'member_id'              => $member->id,
                    'profit_rate'            => $item['profit_rate'] ?? $profitRate,
                    'avg_balance'            => $item['avg_balance'],
                    'regular_months'         => $item['regular_months'],
                    'base_profit'            => $item['base_profit'],
                    'bonus_amount'           => $item['bonus_amount'],
                    'total_profit'           => $totalProfit,
                    'transaction_id'         => $txn->id,
                ]);
            }

            return $distribution;
        });
    }
}
