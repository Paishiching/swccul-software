<!doctype html>
<html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>লোন গ্রাহক লগইন</title><link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-portal.css') }}"><link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-shell.css') }}"></head>
<body class="login-body"><main class="login-card">
    <div class="login-logo"><img src="{{ $logo }}" alt="সমিতির লোগো"></div>
    <span class="eyebrow">গ্রাহক পোর্টাল</span><h1>আপনার অ্যাকাউন্টে লগইন করুন</h1><p>লোন, জমার অনুরোধ ও রসিদ দেখতে ফোন নম্বর এবং পাসওয়ার্ড দিন।</p>
    @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('external-loans.login.post') }}" class="payment-form">@csrf
        <label>মোবাইল নম্বর<input name="phone" type="tel" inputmode="tel" autocomplete="username" value="{{ old('phone') }}" required placeholder="আবেদনে দেওয়া মোবাইল নম্বর"></label>
        <label>পাসওয়ার্ড<div class="password-input-wrap"><input id="loginPassword" name="password" type="password" autocomplete="current-password" required placeholder="আপনার পাসওয়ার্ড"><button type="button" class="password-toggle" onclick="togglePassword('loginPassword',this)" aria-label="পাসওয়ার্ড দেখান"><svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 3 18 18M10.6 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.2 4.1M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.4 0 2.7-.3 3.8-.8"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg></button></div></label>
        <button class="primary-button wide-button" type="submit">লগইন করুন</button>
    </form>
    <div class="login-help">প্রাথমিক পাসওয়ার্ড আপনার আবেদনকালে দেওয়া ফোন নম্বরের শেষ ৬ সংখ্যা। লগইনের পর নিরাপত্তার জন্য পাসওয়ার্ড বদলে নিন।</div>
    <a class="back-apply" href="{{ route('public-loans.create') }}">← লোন আবেদনে ফিরুন</a>
</main><script>function togglePassword(id,button){const input=document.getElementById(id);const show=input.type==='password';input.type=show?'text':'password';button.setAttribute('aria-label',show?'পাসওয়ার্ড লুকান':'পাসওয়ার্ড দেখান');button.classList.toggle('visible',show)}</script></body></html>
