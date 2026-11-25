<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['member', 'external'] as $type) {
            $key = $type . '_loan_term_profit_rates';
            $existing = DB::table('settings')->where('key', $key)->value('value');
            $rates = json_decode((string) $existing, true);
            if (!is_array($rates)) $rates = [];

            $annual = (float) (DB::table('settings')->where('key', $type . '_loan_profit_rate')->value('value')
                ?? DB::table('settings')->where('key', 'default_interest_rate')->value('value')
                ?? 10);
            foreach ([60, 72] as $months) {
                if (!array_key_exists($months, $rates)) {
                    $rates[$months] = round($annual * $months / 12, 2);
                }
            }
            ksort($rates, SORT_NUMERIC);
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => json_encode($rates), 'group' => 'loan']
            );
        }

        $maxDuration = DB::table('settings')->where('key', 'max_loan_duration')->value('value');
        if ($maxDuration === null || (int) $maxDuration <= 60) {
            DB::table('settings')->updateOrInsert(
                ['key' => 'max_loan_duration'],
                ['value' => '72', 'group' => 'loan']
            );
        }
    }

    public function down(): void
    {
        // Keep configured rates because an administrator may have edited them.
    }
};
