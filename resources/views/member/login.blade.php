@php
    $memberLogoPath = \App\Models\Setting::get('logo_main');
    $memberLogo = $memberLogoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($memberLogoPath)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($memberLogoPath)
        : asset('assets/logo/society-receipt-logo.jpg');
@endphp
<!DOCTYPE html>
<html lang="bn">
<head>
    <link rel="icon" type="image/jpeg" href="{{ asset('favicon.ico') }}?v=20261127">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>সদস্য লগইন — সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-login.css') }}">
</head>
<body>

<!-- Left decorative panel -->
<div class="left-panel">
    <div class="left-grid"></div>
    <div class="deco-ring deco-ring-1"></div>
    <div class="deco-ring deco-ring-2"></div>

    <div class="left-content">
        <div class="brand-mark"><img src="{{ $memberLogo }}" alt="সোসাইটি ওয়েলফেয়ার লোগো"></div>

        <h1>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ<br><span>সমিতি পোর্টাল</span></h1>
        <p>আপনার সঞ্চয়, ঋণ ও লেনদেন সব কিছু এক জায়গায় — যেকোনো সময়, যেকোনো ডিভাইস থেকে।</p>

        <div class="feature-pills">
            <div class="pill">
                <div class="pill-icon">💰</div>
                <div class="pill-text">
                    <strong>সঞ্চয় ও ঋণ ট্র্যাকিং</strong>
                    <span>রিয়েল-টাইম ব্যালেন্স ও কিস্তির হিসাব</span>
                </div>
            </div>
            <div class="pill">
                <div class="pill-icon">📤</div>
                <div class="pill-text">
                    <strong>অনলাইন জমা/উত্তোলন</strong>
                    <span>বিকাশ ও নগদ পেমেন্ট প্রুফ আপলোড</span>
                </div>
            </div>
            <div class="pill">
                <div class="pill-icon">📢</div>
                <div class="pill-text">
                    <strong>নোটিশ ও আপডেট</strong>
                    <span>সমিতির সকল ঘোষণা সরাসরি পোর্টালে</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Right form panel -->
<div class="right-panel">

    <!-- Mobile only brand (shows when left panel is hidden) -->
    <div class="mobile-brand">
        <div class="brand-mark-sm"><img src="{{ $memberLogo }}" alt="সোসাইটি ওয়েলফেয়ার লোগো"></div>
        <div class="brand-text">
            <strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong>
            <span>সমিতি ম্যানেজমেন্ট সিস্টেম</span>
        </div>
    </div>

    <div class="form-header">
        <div class="eyebrow">সদস্য পোর্টাল</div>
        <h2>স্বাগতম 👋</h2>
        <p>আপনার অ্যাকাউন্টে প্রবেশ করতে ফোন নম্বর ও পাসওয়ার্ড দিন।</p>
    </div>

    {{-- Error / Success alerts --}}
    @if ($errors->any())
        <div class="alert alert-error">
            <span class="alert-icon">⚠️</span>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            <span class="alert-icon">✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('member.login.post') }}" id="loginForm">
        @csrf

        <div class="form-group">
            <label for="phone">ফোন নম্বর</label>
            <div class="input-wrap">
                <span class="input-icon">📱</span>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    placeholder="01XXXXXXXXX"
                    value="{{ old('phone') }}"
                    class="{{ $errors->has('phone') ? 'is-invalid' : '' }}"
                    autocomplete="username"
                    required
                >
            </div>
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password">পাসওয়ার্ড</label>
            <div class="input-wrap">
                <span class="input-icon">🔒</span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    required
                >
                <button type="button" class="toggle-pass" onclick="togglePass()" title="পাসওয়ার্ড দেখুন">
                    👁️
                </button>
            </div>
        </div>

        <div class="bottom-row">
            <div class="remember-wrap">
                <input type="checkbox" name="remember" id="remember" class="custom-check">
                <label for="remember">মনে রাখুন</label>
            </div>
            <a href="{{ route('member.forgot-password') }}" class="forgot-link">পাসওয়ার্ড ভুলেছেন?</a>
        </div>

        <button type="submit" class="btn-login" id="submitBtn">
            লগইন করুন →
        </button>
    </form>

    <div class="divider">অথবা</div>

    <div class="form-footer">
        <div class="register-cta">
            নতুন সদস্য?
            <a href="{{ route('member.register') }}">অ্যাকাউন্ট খুলুন →</a>
        </div>
        <div class="admin-cta">
            <a href="{{ url('/backend') }}">⚙️ অ্যাডমিন প্যানেল</a>
        </div>
    </div>

    <div class="copyright">© {{ date('Y') }} সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</div>
</div>

<script>
    function togglePass() {
        const input = document.getElementById('password');
        const btn = input.nextElementSibling;
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = '🙈';
        } else {
            input.type = 'password';
            btn.textContent = '👁️';
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.classList.add('loading');
        btn.textContent = 'অপেক্ষা করুন...';
    });
</script>
</body>
</html>
