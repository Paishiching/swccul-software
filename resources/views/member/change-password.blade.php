@extends('member.layouts.app')
@php $lang = session('lang', 'bn'); @endphp

@section('title',      $lang === 'en' ? 'Change Password' : 'পাসওয়ার্ড পরিবর্তন')
@section('page-title', $lang === 'en' ? 'Change Password' : 'পাসওয়ার্ড পরিবর্তন')
@section('page-sub',   $lang === 'en' ? 'Update your account password' : 'আপনার অ্যাকাউন্টের পাসওয়ার্ড আপডেট করুন')

@push('styles')
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-change-password-blade-.css') }}">
@endpush

@section('content')

    <div class="form-wrap">
        <div class="card">

            <div class="info-box">
                <span>💡</span>
                {{ $lang === 'en'
                    ? 'Use a strong password with at least 6 characters including letters and numbers.'
                    : 'কমপক্ষে ৬ অক্ষরের শক্তিশালী পাসওয়ার্ড ব্যবহার করুন।' }}
            </div>

            <form method="POST" action="{{ route('member.change-password.post') }}">
                @csrf

                {{-- Current Password --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $lang === 'en' ? 'Current Password' : 'বর্তমান পাসওয়ার্ড' }}
                    </label>
                    <div class="input-wrap">
                        <input type="password" name="current_password" id="current_password"
                               class="form-input {{ $errors->has('current_password') ? 'is-error' : '' }}"
                               placeholder="{{ $lang === 'en' ? 'Enter current password' : 'বর্তমান পাসওয়ার্ড দিন' }}"
                               autocomplete="current-password">
                        <button type="button" class="toggle-pw" onclick="togglePw('current_password', this)">👁</button>
                    </div>
                    @error('current_password')
                    <div class="field-error">⚠ {{ $message }}</div>
                    @enderror
                </div>

                {{-- New Password --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $lang === 'en' ? 'New Password' : 'নতুন পাসওয়ার্ড' }}
                    </label>
                    <div class="input-wrap">
                        <input type="password" name="password" id="password"
                               class="form-input {{ $errors->has('password') ? 'is-error' : '' }}"
                               placeholder="{{ $lang === 'en' ? 'Enter new password' : 'নতুন পাসওয়ার্ড দিন' }}"
                               autocomplete="new-password"
                               oninput="checkStrength(this.value)">
                        <button type="button" class="toggle-pw" onclick="togglePw('password', this)">👁</button>
                    </div>
                    <div class="strength-bar">
                        <div class="strength-fill" id="strengthFill"></div>
                    </div>
                    <div class="strength-label" id="strengthLabel"></div>
                    @error('password')
                    <div class="field-error">⚠ {{ $message }}</div>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $lang === 'en' ? 'Confirm New Password' : 'পাসওয়ার্ড নিশ্চিত করুন' }}
                    </label>
                    <div class="input-wrap">
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-input"
                               placeholder="{{ $lang === 'en' ? 'Re-enter new password' : 'পাসওয়ার্ড আবার দিন' }}"
                               autocomplete="new-password">
                        <button type="button" class="toggle-pw" onclick="togglePw('password_confirmation', this)">👁</button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    🔒 {{ $lang === 'en' ? 'Update Password' : 'পাসওয়ার্ড পরিবর্তন করুন' }}
                </button>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function togglePw(id, btn) {
            const input = document.getElementById(id);
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁';
            }
        }

        function checkStrength(val) {
            const fill  = document.getElementById('strengthFill');
            const label = document.getElementById('strengthLabel');
            const isEn  = {{ $lang === 'en' ? 'true' : 'false' }};

            let score = 0;
            if (val.length >= 6)  score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const levels = isEn
                ? ['', 'Weak', 'Fair', 'Good', 'Strong', 'Very Strong']
                : ['', 'দুর্বল', 'মোটামুটি', 'ভালো', 'শক্তিশালী', 'খুব শক্তিশালী'];
            const colors = ['', '#f87171', '#fbbf24', '#fbbf24', '#34d399', '#34d399'];

            if (val.length === 0) {
                fill.style.width = '0%';
                label.textContent = '';
                return;
            }

            fill.style.width   = (score * 20) + '%';
            fill.style.background = colors[score] || '#f87171';
            label.textContent  = levels[score] || levels[1];
            label.style.color  = colors[score] || '#f87171';
        }
    </script>
@endpush
