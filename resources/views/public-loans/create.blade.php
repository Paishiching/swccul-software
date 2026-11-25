<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>বহিরাগত লোন আবেদন</title>
    <link rel="stylesheet" href="{{ asset('resources/css/pages/public/public-loan-request.css') }}">
    @if($portalCustomer)<link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-portal.css') }}"><link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-shell.css') }}">@endif
</head>
<body>
@php
    $logoPath = \App\Models\Setting::get('logo_main');
    $logo = $logoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath)
        : asset('assets/logo/society-receipt-logo.jpg');
@endphp
@if($portalCustomer)
<div class="portal-layout">
    @include('public-loans.partials.sidebar', ['active' => 'dashboard'])
    <main class="portal-main"><div class="portal-shell"><header class="portal-header"><button class="mobile-menu-button" type="button" onclick="document.body.classList.toggle('sidebar-open')">☰</button><span class="top-title">নতুন লোনের আবেদন</span><a class="secondary-button" href="{{ route('external-loans.dashboard') }}">ড্যাশবোর্ড</a></header></div>
@endif
<main class="public-shell">
    <header class="public-brand">
        <img src="{{ $logo }}" alt="সমিতির লোগো">
        <div><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span></div>
    </header>

    <div class="public-heading">
        <div><span class="eyebrow">অনলাইন আবেদন</span><h1>বহিরাগত লোনের আবেদন</h1><p>তথ্য পূরণ করে আবেদন জমা দিন। আবেদনটি যাচাই ও অনুমোদনের জন্য সমিতিতে পাঠানো হবে।</p></div>
        <div class="step-pill"><b>১</b> তথ্য দিন <i>›</i> <b>২</b> রসিদ নিন</div>
    </div>

    <div class="notice"><b>জেনে রাখুন:</b> এই ফর্ম জমা দিলে আবেদন তৈরি হবে, লোন অনুমোদন বা টাকা বিতরণ হবে না। কমিটি অনুমোদনের পরই লোন চূড়ান্ত হবে।</div>

    <form class="request-card" method="POST" action="{{ route('public-loans.store') }}" enctype="multipart/form-data">
        @csrf
        <input class="honeypot" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

        <section class="form-section">
            <div class="section-title"><span class="section-icon">👤</span><div><h2>আবেদনকারীর তথ্য</h2><p>আপনার পরিচয় ও যোগাযোগের তথ্য দিন</p></div></div>
            <div class="field-grid">
                <label class="field"><span>NID / জন্ম নিবন্ধন অনুযায়ী পূর্ণ নাম <em>*</em></span><input name="external_name" value="{{ old('external_name', $portalCustomer?->name) }}" maxlength="100" required autocomplete="name" placeholder="পরিচয়পত্র অনুযায়ী আপনার পূর্ণ নাম">@error('external_name')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>মোবাইল নম্বর <em>*</em></span><input name="external_phone" value="{{ old('external_phone', $portalCustomer?->phone) }}" type="tel" inputmode="tel" maxlength="20" required autocomplete="tel" placeholder="01XXXXXXXXX">@error('external_phone')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>NID / জন্ম নিবন্ধন নম্বর <em>*</em></span><input name="external_nid" value="{{ old('external_nid') }}" maxlength="30" required placeholder="পরিচয়পত্রের নম্বর">@error('external_nid')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>বর্তমান ঠিকানা <em>*</em></span><input name="external_address" value="{{ old('external_address') }}" maxlength="500" required autocomplete="street-address" placeholder="গ্রাম/এলাকা, উপজেলা, জেলা">@error('external_address')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>পরিচয়পত্রের ধরন <em>*</em></span><select name="identity_document_type" required><option value="nid" @selected(old('identity_document_type', 'nid') === 'nid')>জাতীয় পরিচয়পত্র (NID)</option><option value="birth_certificate" @selected(old('identity_document_type') === 'birth_certificate')>জন্ম নিবন্ধন</option></select>@error('identity_document_type')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>NID / জন্ম নিবন্ধনের ছবি অথবা PDF <em>*</em> <small>(সর্বোচ্চ ১০ MB)</small></span><input type="file" name="identity_document" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required><small>JPG, PNG অথবা PDF গ্রহণযোগ্য।</small>@error('identity_document')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field field-wide"><span>আবেদনকারীর নিজের ছবি <em>*</em> <small>(JPG/PNG, সর্বোচ্চ ৫ MB)</small></span><input type="file" name="applicant_photo" accept="image/jpeg,image/png,.jpg,.jpeg,.png" required><small>সাম্প্রতিক পরিষ্কার ছবি আপলোড করুন।</small>@error('applicant_photo')<small class="error">{{ $message }}</small>@enderror</label>
            </div>
        </section>

        <section class="form-section">
            <div class="section-title"><span class="section-icon">৳</span><div><h2>লোনের তথ্য</h2><p>আবেদনের পরিমাণ ও পরিশোধের মেয়াদ দিন</p></div></div>
            <div class="field-grid">
                <label class="field"><span>কত টাকা লোন চান <em>*</em></span><div class="input-suffix"><span>৳</span><input id="principal" name="principal_amount" type="number" min="100" max="100000000" step="100" value="{{ old('principal_amount') }}" required placeholder="যেমন ৫০,০০০"></div>@error('principal_amount')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>পরিশোধের মেয়াদ <em>*</em></span><select id="months" name="duration_months" required><option value="">মেয়াদ নির্বাচন করুন</option>@foreach($termRates as $month => $rate)<option value="{{ $month }}" data-rate="{{ $rate }}" @selected(old('duration_months') == $month)>{{ $month }} মাস</option>@endforeach</select>@error('duration_months')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>এই মেয়াদের মুনাফার হার</span><input id="profitRateDisplay" value="—" readonly><small>সমিতি নির্ধারিত হার; আবেদনকারী পরিবর্তন করতে পারবেন না।</small></label>
                <label class="field"><span>লোন নেওয়ার কারণ <em>*</em></span><input name="purpose" value="{{ old('purpose') }}" maxlength="500" required placeholder="সংক্ষেপে কারণ লিখুন">@error('purpose')<small class="error">{{ $message }}</small>@enderror</label>
            </div>
            <div class="estimate-grid" aria-live="polite">
                <div><span>আনুমানিক মোট পরিশোধ</span><strong id="totalEstimate">৳০</strong></div>
                <div><span>আনুমানিক মাসিক কিস্তি</span><strong id="installmentEstimate">৳০</strong></div>
            </div>
            <p class="estimate-note">এটি প্রাথমিক হিসাব। অনুমোদনের সময় সমিতি চূড়ান্ত পরিমাণ ও শর্ত নিশ্চিত করবে।</p>
        </section>

        <section class="form-section">
            <div class="section-title"><span class="section-icon">🏦</span><div><h2>লোনের টাকা গ্রহণের তথ্য</h2><p>অনুমোদিত হলে কোন মাধ্যমে টাকা নিতে চান তা দিন</p></div></div>
            <div class="field-grid">
                <label class="field"><span>টাকা গ্রহণের মাধ্যম <em>*</em></span><select name="requested_disbursement_method" required><option value="">মাধ্যম নির্বাচন করুন</option><option value="bkash" @selected(old('requested_disbursement_method') === 'bkash')>bKash</option><option value="nagad" @selected(old('requested_disbursement_method') === 'nagad')>Nagad</option><option value="bank" @selected(old('requested_disbursement_method') === 'bank')>Bank</option></select>@error('requested_disbursement_method')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>মোবাইল / ব্যাংক অ্যাকাউন্ট নম্বর <em>*</em></span><input name="requested_disbursement_account" value="{{ old('requested_disbursement_account') }}" maxlength="80" required placeholder="যে নম্বর/অ্যাকাউন্টে টাকা নিতে চান">@error('requested_disbursement_account')<small class="error">{{ $message }}</small>@enderror</label>
            </div>
        </section>

        <section class="form-section">
            <div class="section-title"><span class="section-icon">🤝</span><div><h2>রেফারেন্স সদস্য</h2></div></div>
            <div class="field-grid">
                <label class="field"><span>রেফারেন্স সদস্য <em>*</em></span><select id="referrer" name="referrer_member_id" required><option value="">সদস্য নির্বাচন করুন</option>@foreach($members as $societyMember)<option value="{{ $societyMember->id }}" @selected(old('referrer_member_id') == $societyMember->id)>{{ $societyMember->name_bn ?: $societyMember->name }}</option>@endforeach</select>@error('referrer_member_id')<small class="error">{{ $message }}</small>@enderror</label>
            </div>
        </section>

        <label class="consent"><input type="checkbox" name="agree" value="1" @checked(old('agree')) required><span>আমি নিশ্চিত করছি যে দেওয়া তথ্য সঠিক। আবেদন জমা দিলে সমিতির কমিটি যাচাই করে সিদ্ধান্ত নেবে।</span></label>
        @error('agree')<small class="error consent-error">{{ $message }}</small>@enderror
        <button class="submit-button" type="submit">আবেদন জমা দিয়ে রসিদ দেখুন <span>→</span></button>
    </form>
    <footer>নিরাপদ অনলাইন আবেদন · আবেদন নম্বর ও রসিদ সংরক্ষণ করুন</footer>
</main>
@if($portalCustomer)</main></div>@endif
<script>
(() => {
    const principal = document.getElementById('principal');
    const months = document.getElementById('months');
    const referrer = document.getElementById('referrer');
    const format = n => '৳' + Math.round(n).toLocaleString('bn-BD');
    const update = () => {
        const amount = Number(principal.value) || 0;
        const term = Number(months.value) || 0;
        const rate = Number(months.selectedOptions[0]?.dataset.rate) || 0;
        document.getElementById('profitRateDisplay').value = term ? rate.toLocaleString('bn-BD') + '%' : '—';
        const total = amount + amount * rate / 100;
        document.getElementById('totalEstimate').textContent = format(total);
        document.getElementById('installmentEstimate').textContent = format(term ? total / term : 0);
    };
    principal.addEventListener('input', update);
    months.addEventListener('change', update);
    referrer.addEventListener('change', update);
    update();
})();
</script>
</body>
</html>
