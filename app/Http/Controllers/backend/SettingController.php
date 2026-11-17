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
        ]);

        // ── টেক্সট/সিলেক্ট ফিল্ড সেভ করুন (ফাইল ইনপুট বাদ দিয়ে) ──
        foreach ($request->except(array_merge(['_token'], $this->logoKeys)) as $key => $value) {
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
