<!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>আমার প্রোফাইল</title><link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-portal.css') }}"><link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-shell.css') }}"></head><body>
<div class="portal-layout">@include('public-loans.partials.sidebar', ['active' => 'profile'])<main class="portal-main"><div class="portal-shell"><header class="portal-header"><button class="mobile-menu-button" type="button" onclick="document.body.classList.toggle('sidebar-open')">☰</button><span class="top-title">আমার প্রোফাইল</span><a class="secondary-button" href="{{ route('external-loans.dashboard') }}">ড্যাশবোর্ডে ফিরুন</a></header>
@if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif @if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
<section class="profile-hero panel"><div class="profile-photo-frame">@if($latestLoan?->applicant_photo_path)<img src="{{ route('external-loans.profile-photo') }}" alt="আবেদনকারীর ছবি">@else<span>{{ mb_substr($account->name, 0, 1) }}</span>@endif</div><div class="profile-hero-text"><span class="eyebrow">লোন গ্রাহক প্রোফাইল</span><h1>{{ $account->name }}</h1><p>{{ $account->phone }}</p></div><a class="secondary-button" href="{{ route('external-loans.password') }}">পাসওয়ার্ড পরিবর্তন</a></section>

<div class="profile-content-grid">
    <section class="panel"><div class="panel-heading"><div><h2>ব্যক্তিগত তথ্য</h2><p>সর্বশেষ আবেদনে দেওয়া তথ্য</p></div></div>
        <div class="profile-detail-grid">
            <div><small>পূর্ণ নাম</small><b>{{ $account->name }}</b></div><div><small>মোবাইল নম্বর</small><b>{{ $account->phone }}</b></div>
            @if($latestLoan)<div><small>পরিচয়পত্রের ধরন</small><b>{{ $latestLoan->identity_document_type === 'birth_certificate' ? 'জন্ম নিবন্ধন' : 'জাতীয় পরিচয়পত্র (NID)' }}</b></div><div><small>NID / জন্ম নিবন্ধন নম্বর</small><b>{{ $latestLoan->external_nid ?: '—' }}</b></div>
            <div class="profile-detail-wide"><small>বর্তমান ঠিকানা</small><b>{{ $latestLoan->external_address ?: '—' }}</b></div><div><small>সর্বশেষ আবেদন</small><b>{{ $latestLoan->loan_id }} · {{ $latestLoan->created_at?->format('d M Y') }}</b></div>
            @if($latestLoan->requested_disbursement_method)<div><small>টাকা গ্রহণের মাধ্যম</small><b>{{ ['bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'Bank'][$latestLoan->requested_disbursement_method] ?? $latestLoan->requested_disbursement_method }}</b></div><div><small>টাকা গ্রহণের অ্যাকাউন্ট</small><b>{{ $latestLoan->requested_disbursement_account ?: '—' }}</b></div>@endif
            @if($latestLoan->referrer)<div><small>রেফারেন্স সদস্য</small><b>{{ $latestLoan->referrer->name_bn ?: $latestLoan->referrer->name }}</b></div>@endif
            @if($latestLoan->guarantorMember)<div><small>জামিনদার সদস্য</small><b>{{ $latestLoan->guarantorMember->name_bn ?: $latestLoan->guarantorMember->name }}</b></div>@elseif($latestLoan->guarantor_name)<div><small>জামিনদার</small><b>{{ $latestLoan->guarantor_name }}</b></div>@endif
            <div class="profile-detail-wide"><small>লোন নেওয়ার কারণ</small><b>{{ $latestLoan->purpose ?: '—' }}</b></div>@endif
        </div>
    </section>

    <aside class="profile-side-column">
        <section class="panel"><div class="panel-heading"><div><h2>প্রোফাইল হালনাগাদ</h2><p>আপনার নাম পরিবর্তন করতে পারবেন</p></div></div><form method="POST" action="{{ route('external-loans.profile.update') }}" class="payment-form">@csrf<label>পূর্ণ নাম<input name="name" value="{{ old('name', $account->name) }}" required maxlength="100"></label><label>মোবাইল নম্বর<input value="{{ $account->phone }}" readonly><small>এই নম্বরটি আপনার লোনের সঙ্গে যুক্ত।</small></label><button class="primary-button" type="submit">তথ্য সংরক্ষণ করুন</button></form></section>
        <section class="panel profile-document-panel"><div class="panel-heading"><div><h2>পরিচয়পত্র ও ছবি</h2><p>আবেদনের সময় জমা দেওয়া নথি</p></div></div>@if($latestLoan?->identity_document_path)<a class="secondary-button" target="_blank" rel="noopener" href="{{ route('external-loans.identity-document') }}">পরিচয়পত্র দেখুন</a>@else<p class="fine-print">পরিচয়পত্রের ফাইল পাওয়া যায়নি।</p>@endif @if($latestLoan?->applicant_photo_path)<span class="document-status">✓ আবেদনকারীর ছবি সংরক্ষিত</span>@endif</section>
    </aside>
</div>
</div></main></div></body></html>
