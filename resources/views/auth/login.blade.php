{{-- Trust Welfare — Login Page --}}
    <!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>লগইন — সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('resources/css/pages/auth/auth-login.css') }}">
</head>
<body>

<div class="glow glow-blue"></div>
<div class="glow glow-purple"></div>

@php
    try {
        $loginLogoPath = \App\Models\Setting::get('logo_login') ?: \App\Models\Setting::get('logo_main');
    } catch (\Throwable $e) {
        $loginLogoPath = null;
    }
    $loginLogoUrl = $loginLogoPath
        ? asset('storage/' . $loginLogoPath)
        : asset('assets/logo/society-receipt-logo.jpg');
@endphp

<div class="page">

    <!-- ══ LEFT PANEL ══ -->
    <div class="left-panel">
        <div class="brand">
            <div class="brand-icon">
                <img src="{{ $loginLogoUrl }}" alt="সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ লোগো">
            </div>
            <div class="brand-text">
                <div class="en">সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন <br>লিঃ</div>
            </div>
        </div>

        <div class="left-mid">
            <div>
                <div class="left-headline">সদস্যদের জন্য<br>একটি <span>বিশ্বস্ত</span> প্ল্যাটফর্ম</div>
            </div>
            <div>
                <p class="left-sub">সঞ্চয়, ঋণ ও আর্থিক লেনদেন পরিচালনার সম্পূর্ণ সমাধান।</p>
            </div>

            <div class="features">
                <div class="feature-item">
                    <div class="fi-icon blue"><i class="fas fa-shield-alt"></i></div>
                    <div>
                        <div class="fi-title">নিরাপদ লেনদেন</div>
                        <div class="fi-desc">সম্পূর্ণ এনক্রিপ্টেড এবং সুরক্ষিত সিস্টেম</div>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="fi-icon green"><i class="fas fa-chart-line"></i></div>
                    <div>
                        <div class="fi-title">রিয়েল-টাইম ড্যাশবোর্ড</div>
                        <div class="fi-desc">সব শাখার আর্থিক তথ্য এক জায়গায়</div>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="fi-icon purple"><i class="fas fa-users"></i></div>
                    <div>
                        <div class="fi-title">সদস্য ব্যবস্থাপনা</div>
                        <div class="fi-desc">ঋণ, কিস্তি ও সঞ্চয় ট্র্যাকিং</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="left-footer">
            © ২০২৬ সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ · সর্বস্বত্ব সংরক্ষিত
        </div>
    </div>

    <!-- ══ RIGHT PANEL ══ -->
    <div class="right-panel">
        <div class="login-card">

            {{-- Mobile-only brand (left panel is hidden on small screens) --}}
            <div class="mobile-brand">
                <div class="brand-icon">
                    <img src="{{ $loginLogoUrl }}" alt="সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ লোগো">
                </div>
                <div class="mobile-brand-text">সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</div>
            </div>

            <div class="card-header">
                <h2>স্বাগতম 👋</h2>
                <p>আপনার অ্যাকাউন্টে লগইন করুন</p>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Session Status --}}
            @if (session('status'))
                <div class="status-msg">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">ইমেইল অ্যাড্রেস</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope input-icon"></i>
                        <input
                            id="email"
                            class="form-input @error('email') error @enderror"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="আপনার ইমেইল লিখুন"
                            required autofocus autocomplete="username"
                        >
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">পাসওয়ার্ড</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input
                            id="password"
                            class="form-input @error('password') error @enderror"
                            type="password"
                            name="password"
                            placeholder="পাসওয়ার্ড দিন"
                            required autocomplete="current-password"
                        >
                        <button type="button" class="pw-toggle" onclick="togglePw()" id="pwToggle">
                            <i class="fas fa-eye" id="pwIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember + Forgot -->
                <div class="form-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" id="remember_me">
                        <div class="custom-check"></div>
                        মনে রাখুন
                    </label>
                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">পাসওয়ার্ড ভুলেছেন?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> লগইন করুন
                </button>
            </form>

            <div class="divider">অথবা</div>

            <div class="info-strip">
                <i class="fas fa-info-circle"></i>
                <span>সদস্যপদ পেতে অফিসে যোগাযোগ করুন। শুধুমাত্র নিবন্ধিত সদস্য ও অ্যাডমিন লগইন করতে পারবেন।</span>
            </div>

            <div class="card-footer">
                <a href="#">গোপনীয়তা নীতি</a> &nbsp;·&nbsp;
                <a href="#">সহায়তা</a> &nbsp;·&nbsp;
                <a href="#">যোগাযোগ</a>
            </div>

        </div>
    </div>

</div>

<script>
    function togglePw() {
        const inp  = document.getElementById('password');
        const icon = document.getElementById('pwIcon');
        if (inp.type === 'password') {
            inp.type  = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            inp.type  = 'password';
            icon.className = 'fas fa-eye';
        }
    }
</script>
</body>
</html>
