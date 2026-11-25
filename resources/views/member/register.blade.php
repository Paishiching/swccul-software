@php
    $memberLogoPath = \App\Models\Setting::get('logo_main');
    $memberLogo = $memberLogoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($memberLogoPath)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($memberLogoPath)
        : asset('assets/logo/society-receipt-logo.jpg');
@endphp
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>সদস্য নিবন্ধন — সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-register.css') }}">
</head>
<body>

<!-- ── Left Panel ── -->
<div class="left-panel">
    <div class="left-grid"></div>
    <div class="deco-ring deco-ring-1"></div>
    <div class="deco-ring deco-ring-2"></div>

    <div class="left-content">
        <div class="brand-mark"><img src="{{ $memberLogo }}" alt="সোসাইটি ওয়েলফেয়ার লোগো"></div>

        <h1>সদস্য হন<br><span>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ-এ</span></h1>
        <p>মাত্র কয়েক মিনিটে নিবন্ধন করুন এবং আপনার আর্থিক ভবিষ্যৎ সুরক্ষিত করুন।</p>

        <div class="steps">
            <div class="step">
                <div class="step-num">১</div>
                <div class="step-text">
                    <strong>ফর্ম পূরণ করুন</strong>
                    <span>আপনার ব্যক্তিগত তথ্য ও পাসওয়ার্ড দিন</span>
                </div>
            </div>
            <div class="step">
                <div class="step-num">২</div>
                <div class="step-text">
                    <strong>Manager অনুমোদন</strong>
                    <span>সমিতির অ্যাডমিন আপনার আবেদন যাচাই করবেন</span>
                </div>
            </div>
            <div class="step">
                <div class="step-num">৩</div>
                <div class="step-text">
                    <strong>পোর্টালে প্রবেশ করুন</strong>
                    <span>অনুমোদনের পর লগইন করে সব সুবিধা উপভোগ করুন</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Right Panel ── -->
<div class="right-panel">

    <!-- Mobile brand strip -->
    <div class="mobile-brand">
        <div class="brand-mark-sm"><img src="{{ $memberLogo }}" alt="সোসাইটি ওয়েলফেয়ার লোগো"></div>
        <div class="brand-text">
            <strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong>
            <span>সমিতি ম্যানেজমেন্ট সিস্টেম</span>
        </div>
    </div>

    <div class="form-header">
        <div class="eyebrow">নতুন সদস্য</div>
        <h2>নিবন্ধন করুন ✍️</h2>
        <p>নতুন অ্যাকাউন্ট তৈরি করতে নিচের ফর্মটি পূরণ করুন।</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <span class="alert-icon">⚠️</span>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="alert notice-box">
        <span class="alert-icon">ℹ️</span>
        <span>নিবন্ধনের পর Manager অনুমোদন না হওয়া পর্যন্ত লগইন করতে পারবেন না।</span>
    </div>

    <form method="POST" action="{{ route('member.register.post') }}" id="registerForm">
        @csrf

        {{-- ব্যক্তিগত তথ্য --}}
        <div class="section-label">ব্যক্তিগত তথ্য</div>

        <div class="form-row">
            <div class="form-group">
                <label>পুরো নাম <span class="req">*</span></label>
                <div class="input-wrap">
                    <span class="input-icon">👤</span>
                    <input type="text" name="name" placeholder="আপনার নাম"
                           value="{{ old('name') }}"
                           class="{{ $errors->has('name') ? 'is-invalid' : '' }}" required>
                </div>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>ফোন নম্বর <span class="req">*</span></label>
                <div class="input-wrap">
                    <span class="input-icon">📱</span>
                    <input type="text" name="phone" placeholder="01XXXXXXXXX"
                           value="{{ old('phone') }}"
                           class="{{ $errors->has('phone') ? 'is-invalid' : '' }}" required>
                </div>
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>ইমেইল</label>
                <div class="input-wrap">
                    <span class="input-icon">✉️</span>
                    <input type="email" name="email" placeholder="example@mail.com"
                           value="{{ old('email') }}"
                           class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                </div>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>জন্ম তারিখ</label>
                <div class="input-wrap">
                    <span class="input-icon">📅</span>
                    <input type="date" name="date_of_birth"
                           value="{{ old('date_of_birth') }}">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>ঠিকানা</label>
            <textarea name="address" placeholder="বিস্তারিত ঠিকানা লিখুন">{{ old('address') }}</textarea>
        </div>

        {{-- পাসওয়ার্ড --}}
        <div class="section-label">পাসওয়ার্ড</div>

        <div class="form-row">
            <div class="form-group">
                <label>পাসওয়ার্ড <span class="req">*</span></label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password" name="password"
                           placeholder="কমপক্ষে ৬ অক্ষর"
                           class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required>
                    <button type="button" class="toggle-pass" onclick="togglePass('password', this)" title="দেখুন">👁️</button>
                </div>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>নিশ্চিত করুন <span class="req">*</span></label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="পুনরায় লিখুন" required>
                    <button type="button" class="toggle-pass" onclick="togglePass('password_confirmation', this)" title="দেখুন">👁️</button>
                </div>
            </div>
        </div>

        {{-- নমিনি তথ্য --}}
        <div class="section-label">নমিনি তথ্য <span style="font-size:10px; color:var(--text3); text-transform:none; letter-spacing:0; font-weight:400;">(ঐচ্ছিক)</span></div>

        <div class="form-row">
            <div class="form-group">
                <label>নমিনির নাম</label>
                <div class="input-wrap">
                    <span class="input-icon">👤</span>
                    <input type="text" name="nominee_name" placeholder="নমিনির নাম"
                           value="{{ old('nominee_name') }}">
                </div>
            </div>

            <div class="form-group">
                <label>নমিনির ফোন</label>
                <div class="input-wrap">
                    <span class="input-icon">📱</span>
                    <input type="text" name="nominee_phone" placeholder="01XXXXXXXXX"
                           value="{{ old('nominee_phone') }}">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>সম্পর্ক</label>
            <div class="input-wrap">
                <span class="input-icon">🤝</span>
                <input type="text" name="nominee_relation" placeholder="যেমন: স্ত্রী, পুত্র, কন্যা"
                       value="{{ old('nominee_relation') }}">
            </div>
        </div>

        <button type="submit" class="btn-register" id="submitBtn">
            নিবন্ধন করুন →
        </button>
    </form>

    <div class="form-footer">
        <p>ইতোমধ্যে অ্যাকাউন্ট আছে?
            <a href="{{ route('member.login') }}">লগইন করুন →</a>
        </p>
    </div>

    <div class="copyright">© {{ date('Y') }} সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</div>
</div>

<script>
    function togglePass(id, btn) {
        const input = document.getElementById(id);
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = '🙈';
        } else {
            input.type = 'password';
            btn.textContent = '👁️';
        }
    }

    document.getElementById('registerForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.classList.add('loading');
        btn.textContent = 'অপেক্ষা করুন...';
    });
</script>
</body>
</html>
