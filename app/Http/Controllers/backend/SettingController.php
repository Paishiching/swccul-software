<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    protected array $logoKeys = ['logo_main', 'logo_login', 'logo_favicon', 'logo_dark'];

    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        return view('backend.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo_main'    => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'logo_login'   => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'logo_favicon' => 'nullable|image|mimes:png,jpg,jpeg,ico,svg|max:512',
            'logo_dark'    => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'member_loan_profit_rate' => 'nullable|numeric|min:0|max:50',
            'external_loan_profit_rate' => 'nullable|numeric|min:0|max:50',
            'loan_referral_bonus_rate' => 'nullable|numeric|min:0|max:100',
            'member_loan_term_rates' => 'required|array|min:1',
            'member_loan_term_rates.*.months' => 'required|integer|min:1|max:120|distinct',
            'member_loan_term_rates.*.rate' => 'required|numeric|min:0|max:100',
            'external_loan_term_rates' => 'required|array|min:1',
            'external_loan_term_rates.*.months' => 'required|integer|min:1|max:120|distinct',
            'external_loan_term_rates.*.rate' => 'required|numeric|min:0|max:100',
            'payment_bkash_number' => 'nullable|string|max:30',
            'payment_nagad_number' => 'nullable|string|max:30',
            'payment_bank_enabled' => 'nullable|in:0,1',
            'payment_bank_account_name' => 'nullable|string|max:100',
            'payment_bank_name' => 'nullable|string|max:100',
            'payment_bank_branch' => 'nullable|string|max:100',
            'payment_bank_division' => 'nullable|string|max:100',
            'payment_bank_account_number' => 'nullable|string|max:50',
        ]);

        foreach ([
            'member_loan_term_rates' => 'member_loan_term_profit_rates',
            'external_loan_term_rates' => 'external_loan_term_profit_rates',
        ] as $inputKey => $settingKey) {
            $rates = [];
            foreach ($request->input($inputKey, []) as $row) {
                $rates[(int) $row['months']] = (float) $row['rate'];
            }
            ksort($rates);
            Setting::set($settingKey, json_encode($rates));
        }

        // ── টেক্সট/সিলেক্ট ফিল্ড সেভ করুন (ফাইল ইনপুট বাদ দিয়ে) ──
        foreach ($request->except(array_merge(['_token', 'member_loan_term_rates', 'external_loan_term_rates'], $this->logoKeys)) as $key => $value) {
            Setting::set($key, $value);
        }

        // ── লোগো ফাইল আপলোড হ্যান্ডেল করুন ──
        foreach ($this->logoKeys as $key) {
            if ($request->hasFile($key)) {
                // পুরনো ফাইল থাকলে ডিলিট করুন
                $old = Setting::get($key);
                if ($old && Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }

                $path = $request->file($key)->store('logos', 'public');
                Setting::set($key, $path);
            }
        }

        return redirect()->route('backend.settings.index')
            ->with('success', 'সেটিংস সংরক্ষণ হয়েছে।');
    }
}
