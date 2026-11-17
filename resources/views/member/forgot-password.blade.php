<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>পাসওয়ার্ড ভুলে গেছেন — ট্রাস্ট ওয়েলফেয়ার</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-forgot-password-blade-.css') }}">
</head>
<body>

<div class="card">

    {{-- Top accent already in ::before --}}

    {{-- Header --}}
    <div class="card-head">
        <div class="logo-ring"><i class="fas fa-key"></i></div>
        <div class="card-title">পাসওয়ার্ড ভুলে গেছেন?</div>
        <button type="submit" class="btn-main" id="resetBtn">

            <i class="fas fa-lock" style="font-size:13px"></i>

            পাসওয়ার্ড সেট করুন

        </button>

        {{-- Security note --}}

        <div style="display:flex;align-items:flex-start;gap:7px;padding:10px 12px;background:rgba(249,115,22,.08);border:1px solid rgba(249,115,22,.2);border-radius:6px;margin-top:12px">

            <i class="fas fa-shield-alt" style="color:#f97316;font-size:11px;margin-top:2px;flex-shrink:0"></i>

            <span style="font-size:11px;color:#f97316;line-height:1.6">

            পাসওয়ার্ড পরিবর্তনের পর নিরাপত্তার জন্য Manager পুনরায় অনুমোদন করবেন। অনুমোদনের পর লগইন করতে পারবেন।

        </span>

        </div>
    </div>

    {{-- Steps --}}
    <div class="steps">
        <div class="step-item">
            <div class="step-circle {{ session('phone_verified') ? 'done' : 'active' }}">
                @if(session('phone_verified'))
                    <i class="fas fa-check" style="font-size:10px"></i>
                @else
                    ১
                @endif
            </div>
            <span class="step-label {{ session('phone_verified') ? 'done' : 'active' }}">নম্বর যাচাই</span>
        </div>
        <div class="step-line {{ session('phone_verified') ? 'done' : '' }}"></div>
        <div class="step-item">
            <div class="step-circle {{ session('phone_verified') ? 'active' : '' }}">২</div>
            <span class="step-label {{ session('phone_verified') ? 'active' : '' }}">নতুন পাসওয়ার্ড</span>
        </div>
    </div>

    <div class="card-body">

        {{-- ══ STEP 1: Phone verify ══ --}}
        @if(!session('phone_verified'))

            @if($errors->has('phone'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle" style="flex-shrink:0;margin-top:1px"></i>
                    <span>{{ $errors->first('phone') }}</span>
                </div>
            @endif

            <div class="alert alert-info" style="margin-bottom:18px">
                <i class="fas fa-info-circle" style="flex-shrink:0;margin-top:1px"></i>
                <span>আপনার নিবন্ধিত মোবাইল নম্বরটি লিখুন। নম্বর মিললে সরাসরি পাসওয়ার্ড পরিবর্তন করতে পারবেন।</span>
            </div>

            <form method="POST" action="{{ route('member.forgot-password.verify') }}">
                @csrf
                <div class="mb14">
                    <label class="f-label">
                        মোবাইল নম্বর <span class="req">*</span>
                    </label>
                    <div class="f-wrap">
                        <i class="fas fa-mobile-alt f-icon"></i>
                        <input type="tel" name="phone"
                               value="{{ old('phone') }}"
                               class="f-input"
                               placeholder="01X-XXXXXXXX"
                               inputmode="numeric"
                               autofocus required>
                    </div>
                </div>

                <button type="submit" class="btn-main">
                    <i class="fas fa-search" style="font-size:13px"></i>
                    নম্বর যাচাই করুন
                </button>
            </form>

            {{-- ══ STEP 2: New Password ══ --}}
        @else

            {{-- Verified badge --}}
            <div class="verified-badge">
                <i class="fas fa-user-check"></i>
                <div>
                    <span>{{ session('member_name') }}</span>
                    <small>সদস্য যাচাই সম্পন্ন — নতুন পাসওয়ার্ড দিন</small>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle" style="flex-shrink:0;margin-top:1px"></i>
                    <ul style="list-style:disc;padding-left:14px;line-height:1.8">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('member.reset-password') }}">
                @csrf

                {{-- New password --}}
                <div class="mb14">
                    <label class="f-label">
                        নতুন পাসওয়ার্ড <span class="req">*</span>
                    </label>
                    <div class="f-wrap">
                        <input type="password" name="new_password" id="new_password"
                               class="f-input no-icon"
                               placeholder="কমপক্ষে ৬ অক্ষর"
                               minlength="6" autofocus required
                               autocomplete="new-password">
                        <button type="button" class="eye-btn" data-target="new_password" tabindex="-1">
                            <i class="fas fa-eye" style="font-size:13px"></i>
                        </button>
                    </div>
                    <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                    <div class="strength-text" id="strengthText"></div>
                </div>

                {{-- Confirm password --}}
                <div class="mb14">
                    <label class="f-label">
                        পাসওয়ার্ড নিশ্চিত করুন <span class="req">*</span>
                    </label>
                    <div class="f-wrap">
                        <input type="password" name="new_password_confirmation" id="confirm_password"
                               class="f-input no-icon"
                               placeholder="আবার পাসওয়ার্ড লিখুন"
                               required autocomplete="new-password">
                        <button type="button" class="eye-btn" data-target="confirm_password" tabindex="-1">
                            <i class="fas fa-eye" style="font-size:13px"></i>
                        </button>
                    </div>
                    <div class="match-hint" id="matchHint"></div>
                </div>

                <button type="submit" class="btn-main" id="resetBtn">
                    <i class="fas fa-lock" style="font-size:13px"></i>
                    পাসওয়ার্ড সেট করুন
                </button>
            </form>

        @endif

        <div class="divider">অথবা</div>
        <a href="{{ route('member.login') }}" class="back-link">
            <i class="fas fa-arrow-left" style="font-size:11px"></i>
            লগইন পেজে ফিরে যান
        </a>

    </div>
</div>

<script>
    (function () {
        /* Eye toggles */
        document.querySelectorAll('.eye-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const el   = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');
                if (el.type === 'password') {
                    el.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    el.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        });

        /* Strength meter */
        const newPwd       = document.getElementById('new_password');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');
        const confirmPwd   = document.getElementById('confirm_password');
        const matchHint    = document.getElementById('matchHint');

        if (newPwd) {
            newPwd.addEventListener('input', function () {
                const val = this.value;
                if (!val) {
                    strengthFill.style.width = '0';
                    strengthText.textContent  = '';
                    return;
                }
                let score = 0;
                if (val.length >= 6)           score++;
                if (val.length >= 10)          score++;
                if (/[A-Z]/.test(val))         score++;
                if (/[0-9]/.test(val))         score++;
                if (/[^A-Za-z0-9]/.test(val))  score++;

                const pct = Math.min(score * 20, 100);
                const map = [
                    ['#f87171','দুর্বল'],
                    ['#fb923c','মোটামুটি'],
                    ['#facc15','ভালো'],
                    ['#4ade80','শক্তিশালী'],
                    ['#22c55e','অত্যন্ত শক্তিশালী'],
                ];
                const [color, label] = map[Math.max(0, score - 1)] || map[0];
                strengthFill.style.width      = pct + '%';
                strengthFill.style.background = color;
                strengthText.textContent       = label;
                strengthText.style.color       = color;

                if (confirmPwd && confirmPwd.value) checkMatch();
            });
        }

        function checkMatch() {
            if (!matchHint || !confirmPwd) return;
            const a = newPwd.value, b = confirmPwd.value;
            if (!b) { matchHint.style.display = 'none'; return; }
            matchHint.style.display = 'flex';
            if (a === b) {
                matchHint.className = 'match-hint match-ok';
                matchHint.innerHTML = '<i class="fas fa-check-circle" style="font-size:10px"></i>পাসওয়ার্ড মিলেছে';
            } else {
                matchHint.className = 'match-hint match-no';
                matchHint.innerHTML = '<i class="fas fa-times-circle" style="font-size:10px"></i>পাসওয়ার্ড মেলেনি';
            }
        }

        if (confirmPwd) confirmPwd.addEventListener('input', checkMatch);
    })();
</script>

</body>
</html>
