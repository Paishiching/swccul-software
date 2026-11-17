{{-- Trust Welfare — Register Page --}}
    <!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>নিবন্ধন — সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('resources/css/pages/auth/auth-register-blade-.css') }}">
</head>
<body>

<div class="glow glow-blue"></div>
<div class="glow glow-purple"></div>

<div class="page">

    <!-- ══ LEFT PANEL ══ -->
    <div class="left-panel">
        <div class="brand">
            <div class="brand-icon">🏛️</div>
            <div class="brand-text">
                <div class="en">সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন <br>লিঃ</div>
            </div>
        </div>

        <div class="left-mid">
            <div>
                <div class="left-headline">অ্যাকাউন্ট<br><span>খুলতে মাত্র</span><br>৩টি ধাপ</div>
            </div>
            <div>
                <p class="left-sub">নিবন্ধনের পর অ্যাডমিন অনুমোদনের মাধ্যমে আপনি সক্রিয় সদস্য হবেন।</p>
            </div>

            <div class="steps">
                <div class="step-item">
                    <div class="step-num">০১</div>
                    <div>
                        <div class="step-title">তথ্য পূরণ করুন</div>
                        <div class="step-desc">নাম, ইমেইল ও পাসওয়ার্ড দিয়ে ফর্ম সম্পন্ন করুন</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">০২</div>
                    <div>
                        <div class="step-title">অনুমোদনের অপেক্ষা</div>
                        <div class="step-desc">অ্যাডমিন আপনার আবেদন যাচাই করবেন</div>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-num">০৩</div>
                    <div>
                        <div class="step-title">সক্রিয় সদস্য</div>
                        <div class="step-desc">অনুমোদনের পর সব সেবা ব্যবহার করুন</div>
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
        <div class="reg-card">

            <div class="card-header">
                <h2>নতুন অ্যাকাউন্ট ✨</h2>
                <p>আপনার তথ্য দিয়ে নিবন্ধন করুন</p>
            </div>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-grid-2">

                    <!-- নাম -->
                    <div class="form-group full">
                        <label class="form-label" for="name">পূর্ণ নাম</label>
                        <div class="input-wrap">
                            <i class="fas fa-user input-icon"></i>
                            <input
                                id="name"
                                class="form-input @error('name') error @enderror"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="আপনার পূর্ণ নাম লিখুন"
                                required autofocus autocomplete="name"
                            >
                        </div>
                    </div>

                    <!-- ইমেইল -->
                    <div class="form-group full">
                        <label class="form-label" for="email">ইমেইল অ্যাড্রেস</label>
                        <div class="input-wrap">
                            <i class="fas fa-envelope input-icon"></i>
                            <input
                                id="email"
                                class="form-input @error('email') error @enderror"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="example@email.com"
                                required autocomplete="username"
                            >
                        </div>
                    </div>

                    <!-- পাসওয়ার্ড -->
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
                                required autocomplete="new-password"
                                oninput="checkStrength(this.value)"
                            >
                            <button type="button" class="pw-toggle" onclick="togglePw('password','pwIcon1')">
                                <i class="fas fa-eye" id="pwIcon1"></i>
                            </button>
                        </div>
                        <div class="pw-strength">
                            <div class="pw-bars">
                                <div class="pw-bar" id="bar1"></div>
                                <div class="pw-bar" id="bar2"></div>
                                <div class="pw-bar" id="bar3"></div>
                                <div class="pw-bar" id="bar4"></div>
                            </div>
                            <div class="pw-hint" id="pwHint">কমপক্ষে ৮ অক্ষর ব্যবহার করুন</div>
                        </div>
                    </div>

                    <!-- কনফার্ম পাসওয়ার্ড -->
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">পাসওয়ার্ড নিশ্চিত করুন</label>
                        <div class="input-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input
                                id="password_confirmation"
                                class="form-input"
                                type="password"
                                name="password_confirmation"
                                placeholder="আবার পাসওয়ার্ড দিন"
                                required autocomplete="new-password"
                            >
                            <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation','pwIcon2')">
                                <i class="fas fa-eye" id="pwIcon2"></i>
                            </button>
                        </div>
                    </div>

                </div>

                {{-- Terms & Privacy --}}
                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <label class="terms-row">
                        <input type="checkbox" name="terms" id="terms" required>
                        <div class="custom-check"></div>
                        <div class="terms-text">
                            আমি
                            <a href="{{ route('terms.show') }}" target="_blank">সেবার শর্তাবলী</a>
                            এবং
                            <a href="{{ route('policy.show') }}" target="_blank">গোপনীয়তা নীতি</a>
                            পড়েছি ও সম্মত আছি।
                        </div>
                    </label>
                @endif

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> নিবন্ধন করুন
                </button>

            </form>

            <div class="login-link">
                ইতিমধ্যে অ্যাকাউন্ট আছে? <a href="{{ route('login') }}">লগইন করুন</a>
            </div>

        </div>
    </div>

</div>

<script>
    function togglePw(id, iconId) {
        const inp  = document.getElementById(id);
        const icon = document.getElementById(iconId);
        if (inp.type === 'password') {
            inp.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            inp.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }

    function checkStrength(val) {
        const bars = [document.getElementById('bar1'), document.getElementById('bar2'),
            document.getElementById('bar3'), document.getElementById('bar4')];
        const hint = document.getElementById('pwHint');

        bars.forEach(b => { b.className = 'pw-bar'; });

        if (!val) { hint.textContent = 'কমপক্ষে ৮ অক্ষর ব্যবহার করুন'; return; }

        let score = 0;
        if (val.length >= 8)  score++;
        if (val.length >= 12) score++;
        if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const cls  = score <= 1 ? 'weak' : score <= 2 ? 'medium' : 'strong';
        const msgs = { weak: 'দুর্বল — আরও শক্তিশালী করুন', medium: 'মাঝারি — সংখ্যা ও বড় অক্ষর যোগ করুন', strong: 'শক্তিশালী পাসওয়ার্ড ✓' };
        const colors = { weak: '#cf222e', medium: '#9a6700', strong: '#1a7f37' };

        for (let i = 0; i < score; i++) bars[i].classList.add(cls);
        hint.textContent  = msgs[cls];
        hint.style.color  = colors[cls];
    }
</script>
</body>
</html>
