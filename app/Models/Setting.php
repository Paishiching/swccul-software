<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    // Helper: যেকোনো জায়গা থেকে setting পড়তে
    public static function get(string $key, $default = null)
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    // Helper: setting সেট করতে
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /** Return configured whole-term profit rates, keyed by duration in months. */
    public static function loanTermRates(string $borrowerType): array
    {
        $borrowerType = $borrowerType === 'external' ? 'external' : 'member';
        $settingKey = $borrowerType . '_loan_term_profit_rates';
        $configured = json_decode((string) static::get($settingKey, ''), true);

        if (is_array($configured) && $configured !== []) {
            $rates = [];
            foreach ($configured as $months => $rate) {
                if (is_numeric($months) && (int) $months > 0 && is_numeric($rate)) {
                    $rates[(int) $months] = (float) $rate;
                }
            }
            ksort($rates);
            if ($rates !== []) return $rates;
        }

        // Preserve the existing annual setting as a sensible starting point
        // until the admin saves custom term based rates.
        $legacyKey = $borrowerType . '_loan_profit_rate';
        $annualRate = (float) static::get($legacyKey, static::get('default_interest_rate', '10'));
        $rates = [];
        foreach ([1, 3, 12, 24, 36, 60, 72] as $months) {
            $rates[$months] = round($annualRate * $months / 12, 2);
        }
        return $rates;
    }

    public static function loanTermRate(string $borrowerType, int $months): ?float
    {
        $rates = static::loanTermRates($borrowerType);
        return array_key_exists($months, $rates) ? (float) $rates[$months] : null;
    }
}
