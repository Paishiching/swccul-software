<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>লোন আবেদন রসিদ — {{ $loan->loan_id }}</title>
    <link rel="stylesheet" href="{{ asset('resources/css/pages/public/public-loan-request.css') }}">
    @if($portalAccount)<link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-portal.css') }}"><link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-shell.css') }}">@endif
</head>
<body class="receipt-page">
@php
    $maskedNid = $loan->external_nid
        ? str_repeat('•', max(0, strlen($loan->external_nid) - 4)) . substr($loan->external_nid, -4)
        : 'দেওয়া হয়নি';
    $referralProfit = max(0, (float) $loan->total_payable - (float) $loan->principal_amount);
    $referralAmount = round($referralProfit * (float) $loan->referral_bonus_rate / 100, 2);
    $loanMonths = (int) $loan->duration_months;
    $durationText = $loanMonths . ' মাস';
@endphp
@if($portalAccount)
<div class="portal-layout">
    @include('public-loans.partials.sidebar', ['active' => 'dashboard'])
    <main class="portal-main"><div class="portal-shell"><header class="portal-header"><button class="mobile-menu-button" type="button" onclick="document.body.classList.toggle('sidebar-open')">☰</button><span class="top-title">আবেদন রসিদ</span><a class="secondary-button" href="{{ route('external-loans.dashboard') }}">ড্যাশবোর্ড</a></header></div>
@endif
<main class="public-shell receipt-shell">
    <article class="public-receipt" id="publicReceipt">
        <header class="receipt-brand"><img src="{{ $logo }}" alt="সমিতির লোগো"><div><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span></div></header>
        <div class="receipt-title"><div><span class="eyebrow">আবেদন জমার প্রমাণ</span><h1>লোন আবেদন রসিদ</h1><p>আবেদন নম্বর: <b>{{ $loan->loan_id }}</b></p></div>
            @if($loan->status === 'pending')<span class="status pending">যাচাইয়ের অপেক্ষায়</span>@elseif(in_array($loan->status, ['active','overdue','completed']))<span class="status approved">অনুমোদিত</span>@else<span class="status rejected">{{ $loan->status === 'rejected' ? 'অনুমোদিত হয়নি' : ucfirst($loan->status) }}</span>@endif
        </div>
        <div class="receipt-notice">
            @if($loan->status === 'pending')এই রসিদটি আপনার আবেদন জমা হওয়ার প্রমাণ। কমিটি যাচাই ও অনুমোদন না করা পর্যন্ত এটি লোন বিতরণের নিশ্চয়তা নয়।
            @elseif(in_array($loan->status, ['active','overdue','completed']))আপনার আবেদন অনুমোদিত হয়েছে। লোন বিতরণ ও পরিশোধের চূড়ান্ত রসিদের জন্য সমিতির সঙ্গে যোগাযোগ করুন।
            @elseআবেদনটি অনুমোদিত হয়নি। বিস্তারিত জানতে সমিতির সঙ্গে যোগাযোগ করুন।@endif
        </div>
        <section class="receipt-section"><h2>আবেদনকারীর তথ্য</h2><dl class="receipt-grid">
            <div><dt>আবেদনকারীর নাম</dt><dd>{{ $loan->external_name }}</dd></div><div><dt>মোবাইল নম্বর</dt><dd>{{ $loan->external_phone }}</dd></div>
            <div><dt>জাতীয় পরিচয়পত্র</dt><dd>{{ $maskedNid }}</dd></div><div><dt>আবেদনের তারিখ</dt><dd>{{ $loan->created_at?->format('d M Y, h:i A') }}</dd></div>
            <div><dt>পরিচয়পত্রের ধরন</dt><dd>{{ $loan->identity_document_type === 'birth_certificate' ? 'জন্ম নিবন্ধন' : 'জাতীয় পরিচয়পত্র (NID)' }}</dd></div><div><dt>ডকুমেন্ট</dt><dd>{{ $loan->identity_document_path ? 'আপলোড সম্পন্ন' : 'আপলোড নেই' }}</dd></div>
            <div><dt>আবেদনকারীর ছবি</dt><dd>{{ $loan->applicant_photo_path ? 'আপলোড সম্পন্ন' : 'আপলোড নেই' }}</dd></div>
            <div class="wide"><dt>ঠিকানা</dt><dd>{{ $loan->external_address ?: '—' }}</dd></div><div class="wide"><dt>লোন নেওয়ার কারণ</dt><dd>{{ $loan->purpose ?: '—' }}</dd></div>
        </dl></section>
        <section class="receipt-section"><h2>লোনের হিসাব</h2><dl class="receipt-grid">
            <div><dt>আবেদিত লোন</dt><dd>৳{{ number_format($loan->principal_amount, 2) }}</dd></div><div><dt>এই মেয়াদের মুনাফার হার</dt><dd>{{ number_format($loan->interest_rate, 2) }}%</dd></div>
            <div><dt>মেয়াদ</dt><dd>{{ $durationText }}</dd></div><div><dt>মাসিক কিস্তি</dt><dd>৳{{ number_format($loan->monthly_installment, 2) }}</dd></div>
            <div><dt>মোট পরিশোধযোগ্য</dt><dd class="emphasis">৳{{ number_format($loan->total_payable, 2) }}</dd></div><div><dt>আবেদনের অবস্থা</dt><dd>@if($loan->status === 'pending')আবেদন জমা হয়েছে · যাচাইয়ের অপেক্ষায় @elseif(in_array($loan->status, ['active','overdue','completed']))অনুমোদিত · {{ $loan->status === 'completed' ? 'পরিশোধ সম্পন্ন' : 'লোন চলমান' }}@elseঅনুমোদিত হয়নি@endif</dd></div>
            @if($loan->requested_disbursement_method)<div><dt>টাকা গ্রহণের মাধ্যম</dt><dd>{{ ['bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'Bank'][$loan->requested_disbursement_method] ?? $loan->requested_disbursement_method }} · {{ $loan->requested_disbursement_account }}</dd></div>@endif
            @if($loan->referrer)<div><dt>রেফারেন্স সদস্য</dt><dd>{{ $loan->referrer->name_bn ?: $loan->referrer->name }}</dd></div>@endif
        </dl></section>
        <footer class="receipt-foot"><span>এটি সিস্টেমে তৈরি আবেদন রসিদ; মূল আবেদন নম্বরটি সংরক্ষণ করুন।</span><b>{{ $loan->loan_id }}</b></footer>
    </article>
    <div class="receipt-actions"><a href="{{ route('public-loans.create') }}">← নতুন আবেদন</a><button type="button" onclick="window.print()">🖨️ প্রিন্ট / PDF সংরক্ষণ</button></div>
</main>
@if($portalAccount)</main></div>@endif
</body>
</html>
