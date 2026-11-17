<?php

namespace App\Http\Controllers\member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MemberAuthController extends Controller
{
    // ── Login ──────────────────────────────────────────────
    public function showLogin()
    {
        if (Auth::guard('member')->check()) {
            return redirect()->route('member.dashboard');
        }
        return view('member.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string',
            'password' => 'required|string',
        ], [
            'phone.required'    => 'ফোন নম্বর দিন।',
            'password.required' => 'পাসওয়ার্ড দিন।',
        ]);

        $member = Member::where('phone', $request->phone)->first();

        // ১. ফোন নম্বর দিয়ে member পাওয়া গেলো না
        if (!$member) {
            return back()->withErrors([
                'phone' => 'এই ফোন নম্বরে কোনো সদস্য পাওয়া যায়নি।',
            ])->withInput($request->only('phone'));
        }

        // ২. status active না হলে
        if ($member->status !== 'active') {
            return back()->withErrors([
                'phone' => 'আপনার অ্যাকাউন্ট এখনও অনুমোদিত হয়নি বা নিষ্ক্রিয় আছে।',
            ])->withInput($request->only('phone'));
        }

        // ৩. পাসওয়ার্ড সঠিক না হলে
        if (!Hash::check($request->password, $member->password)) {
            return back()->withErrors([
                'password' => 'পাসওয়ার্ড সঠিক নয়।',
            ])->withInput($request->only('phone'));
        }

        // ৪. সব ঠিক থাকলে লগইন
        Auth::guard('member')->login($member, $request->boolean('remember'));
        $request->session()->regenerate();
        $member->update(['last_login_at' => now()]);

        return redirect()->route('member.dashboard');
    }

    // ── Register ───────────────────────────────────────────
    public function showRegister()
    {
        if (Auth::guard('member')->check()) {
            return redirect()->route('member.dashboard');
        }
        return view('member.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:100',
            'phone'                 => 'required|string|unique:members,phone',
            'password'              => 'required|min:6|confirmed',
            'email'                 => 'nullable|email|unique:members,email',
            'date_of_birth'         => 'nullable|date',
            'address'               => 'nullable|string|max:255',
            'nominee_name'          => 'nullable|string|max:100',
            'nominee_phone'         => 'nullable|string|max:20',
            'nominee_relation'      => 'nullable|string|max:50',
        ], [
            'name.required'         => 'নাম দিন।',
            'phone.required'        => 'ফোন নম্বর দিন।',
            'phone.unique'          => 'এই ফোন নম্বর ইতোমধ্যে নিবন্ধিত।',
            'password.required'     => 'পাসওয়ার্ড দিন।',
            'password.min'          => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষর হতে হবে।',
            'password.confirmed'    => 'পাসওয়ার্ড মিলছে না।',
            'email.unique'          => 'এই ইমেইল ইতোমধ্যে নিবন্ধিত।',
        ]);

        $member = Member::create([
            'name'             => $request->name,
            'phone'            => $request->phone,
            'password'         => Hash::make($request->password),
            'email'            => $request->email,
            'date_of_birth'    => $request->date_of_birth,
            'address'          => $request->address,
            'nominee_name'     => $request->nominee_name,
            'nominee_phone'    => $request->nominee_phone,
            'nominee_relation' => $request->nominee_relation,
            'joining_date'     => now(),
            'status'           => 'pending', // Admin approve করবে
        ]);

        return redirect()->route('member.login')
            ->with('success', 'নিবন্ধন সফল হয়েছে! Admin অনুমোদনের পর লগইন করতে পারবেন।');
    }

    // ── Logout ─────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::guard('member')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('member.login');
    }
    public function showForgotPassword()
    {
        return view('member.forgot-password');
    }

    public function verifyPhone(Request $request)
    {
        $request->validate(['phone' => 'required|string']);
        $member = \App\Models\Member::where('phone', $request->phone)->first();
        if (!$member) {
            return back()
                ->withErrors(['phone' => 'এই নম্বরে কোনো সদস্য পাওয়া যায়নি।'])
                ->withInput();
        }

        if (!$member) {
            return back()
                ->withErrors(['phone' => 'এই নম্বরে কোনো সক্রিয় সদস্য পাওয়া যায়নি।'])
                ->withInput();
        }

        session(['pwd_reset_member_id' => $member->id]);

        return back()
            ->with('phone_verified', true)
            ->with('member_name', $member->name);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'new_password'              => 'required|string|min:6|confirmed',
            'new_password_confirmation' => 'required',
        ]);

        $memberId = session('pwd_reset_member_id');

        if (!$memberId) {
            return redirect()->route('member.forgot-password')
                ->withErrors(['phone' => 'সেশন মেয়াদ শেষ। আবার চেষ্টা করুন।']);
        }

        $member = \App\Models\Member::findOrFail($memberId);

        // পাসওয়ার্ড বদলালে pending করে দাও — admin re-approve করবে
        $member->update([
            'password' => bcrypt($request->new_password),
            'status'   => 'pending',
        ]);

        session()->forget('pwd_reset_member_id');

        return redirect()->route('member.login')
            ->with('success', 'পাসওয়ার্ড পরিবর্তন হয়েছে। Manager অনুমোদনের পর লগইন করতে পারবেন।');
    }

}
