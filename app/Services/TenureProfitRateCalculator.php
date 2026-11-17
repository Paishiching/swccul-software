<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * সদস্যর joining date অনুযায়ী তার জন্য প্রযোজ্য profit rate (%) বের করে।
 *
 * নিয়ম (ডিফল্ট):
 *  - ০ থেকে ২৪ মাসের নিচে (< ২৪ মাস)  → base rate (২%)
 *  - ২৪ মাস পূর্ণ হওয়ার সাথে সাথে      → milestone rate (৩%)
 *  - এরপর প্রতি অতিরিক্ত ২৪ মাস পার হলে → +increment rate (১%) করে বাড়তে থাকবে
 *
 *  উদাহরণ: ১২ মাস → ২%, ২৩ মাস → ২%, ২৪ মাস → ৩%, ৪৭ মাস → ৩%,
 *          ৪৮ মাস → ৪%, ৭২ মাস → ৫% ... ইত্যাদি।
 */
class TenureProfitRateCalculator
{
    public function __construct(
        protected float $baseRate = 2.0,
        protected int $milestoneMonths = 24,
        protected float $milestoneRate = 3.0,
        protected float $incrementRate = 1.0,
    ) {}

/**
 * joiningDate থেকে asOfDate পর্যন্ত মোট কত মাস পার হয়েছে সেই হিসেবে
 * প্রযোজ্য profit rate (%) রিটার্ন করে।
 */
public function rateFor(Carbon $joiningDate, Carbon $asOfDate): float
{
    $monthsElapsed = $this->monthsElapsed($joiningDate, $asOfDate);

    if ($monthsElapsed < $this->milestoneMonths) {
        return $this->baseRate;
    }

    // milestone পার হওয়ার পর থেকে প্রতি milestoneMonths ব্লকে rate বাড়বে
    $extraBlocks = intdiv($monthsElapsed - $this->milestoneMonths, $this->milestoneMonths);

    return round($this->milestoneRate + ($extraBlocks * $this->incrementRate), 2);
}

/**
 * কত মাস পার হয়েছে (negative হলে 0 রিটার্ন করবে, যদি ভবিষ্যতের joining date হয়)
 */
protected function monthsElapsed(Carbon $joiningDate, Carbon $asOfDate): int
{
    if ($joiningDate->greaterThan($asOfDate)) {
        return 0;
    }

    return (int) $joiningDate->diffInMonths($asOfDate);
}

/**
 * এই distribution-এ কোন rule ব্যবহার হয়েছিল তা ProfitDistribution টেবিলে
 * সেভ করার জন্য সহজ array আকারে দেয় (audit/history-এর জন্য)।
 */
public function configSnapshot(): array
{
    return [
        'tenure_base_rate'        => $this->baseRate,
        'tenure_milestone_months' => $this->milestoneMonths,
        'tenure_milestone_rate'   => $this->milestoneRate,
        'tenure_increment_rate'   => $this->incrementRate,
    ];
}
}
