<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>লোন আবেদন</title>
    <link rel="stylesheet" href="{{ asset('resources/css/pages/public/public-loan-request.css') }}?v={{ @filemtime(public_path('resources/css/pages/public/public-loan-request.css')) ?: '1' }}">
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
    @include('public-loans.partials.sidebar', ['active' => 'dashboard', 'account' => $portalCustomer])
    <main class="portal-main"><div class="portal-shell"><header class="portal-header"><button class="mobile-menu-button" type="button" onclick="document.body.classList.toggle('sidebar-open')">☰</button><span class="top-title">নতুন লোনের আবেদন</span><a class="secondary-button" href="{{ route('external-loans.dashboard') }}">ড্যাশবোর্ড</a></header></div>
@endif
<main class="public-shell">
    <header class="public-brand">
        <img src="{{ $logo }}" alt="সমিতির লোগো">
        <div><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span></div>
    </header>

    <div class="public-heading" id="instructionHeading" hidden>
        <div><span class="eyebrow">অনলাইন আবেদন</span><h1>লোনের আবেদন</h1><p>সদস্য অথবা বহিরাগত হিসেবে আবেদন জমা দিন। আবেদনটি যাচাই ও অনুমোদনের জন্য সমিতিতে পাঠানো হবে।</p></div>
        <div class="step-pill"><span><b>১</b> তথ্য দিন</span><i>›</i><span><b>২</b> রসিদ নিন</span></div>
    </div>

    <form class="request-card" method="POST" action="{{ route('public-loans.store') }}" enctype="multipart/form-data">
        @csrf
        <input class="honeypot" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <style>
            .form-alert{display:block;margin:0 0 16px;padding:11px 14px;border-radius:10px;background:#fff1f0;border:1px solid #ffc9c4;color:#b42318;font-size:13px;font-weight:600;line-height:1.6}
            .form-alert[hidden]{display:none}
            .public-heading[hidden]{display:none}
            .instruction-trigger{margin-left:auto;flex:0 0 auto;display:inline-flex;align-items:center;gap:5px;padding:7px 11px;border:1px solid #cfe0f7;border-radius:9px;background:#f2f8ff;color:#1769d2;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap}
            .instruction-trigger:hover{background:#e3f0ff}
            .pair-grid{grid-column:1/-1;display:grid;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:12px 14px!important}
            .nid-pair .field span,.amount-pair .field span{font-size:11px;line-height:1.5}
            .nid-pair .field small:not(.error),.amount-pair .field small:not(.error){font-size:9px}
            @media(max-width:650px){.instruction-trigger{padding:6px 8px;font-size:10px}.pair-grid{gap:10px 8px!important}.nid-pair .field input[type=file]{padding:7px 5px;font-size:10px}.nid-pair .field span,.amount-pair .field span{font-size:10px}}
            .step-pill{display:inline-flex!important;flex-direction:row!important;flex-wrap:nowrap!important;align-items:center;white-space:nowrap}
            .step-pill>span{display:inline-flex;align-items:center;gap:8px}
            @media(max-width:650px){.step-pill{gap:6px;padding:8px 10px;font-size:11px}.step-pill>span{gap:5px}}
            .radio-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
            .radio-card{position:relative;display:flex;align-items:center;gap:6px;min-height:44px;padding:8px 10px;border:1px solid #d4deea;border-radius:9px;background:#fbfcfe;cursor:pointer;font-size:12px;font-weight:700;color:#334155}
            .radio-card input{position:absolute;opacity:0;width:1px;height:1px;min-height:0;padding:0;border:0}
            .radio-mark{display:grid;place-items:center;width:18px;height:18px;flex:0 0 18px;border:1.5px solid #cbd5e1;border-radius:50%;color:transparent;font-size:11px;background:#fff}
            .radio-card input:checked+.radio-mark{background:#1769d2;border-color:#1769d2;color:#fff}
            .radio-card:has(input:checked){border-color:#1769d2;background:#eef6ff;color:#1769d2}
            .radio-card input:focus-visible+.radio-mark{box-shadow:0 0 0 3px rgba(59,130,246,.2)}
            @media(max-width:650px){.radio-cards{gap:6px}.radio-card{min-height:42px;padding:7px 6px;font-size:11px;gap:4px}.radio-mark{width:15px;height:15px;flex-basis:15px;font-size:9px}}
            .instruction-modal{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;padding:18px}
            .instruction-modal[hidden]{display:none}
            .instruction-backdrop{position:absolute;inset:0;background:rgba(10,25,45,.58);backdrop-filter:blur(2px)}
            .instruction-dialog{position:relative;width:min(100%,640px);max-height:90vh;display:flex;flex-direction:column;background:#fff;border-radius:16px;box-shadow:0 24px 70px rgba(10,25,45,.32);overflow:hidden}
            .instruction-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:18px 20px 14px;border-bottom:1px solid #edf1f6;background:linear-gradient(135deg,#f2f8ff,#fff)}
            .instruction-head .eyebrow{display:inline-block;color:#1769d2;font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
            .instruction-head h2{margin:4px 0 0;color:#14284a;font-size:18px;line-height:1.4}
            .instruction-close{flex:0 0 auto;display:grid;place-items:center;width:34px;height:34px;border:1px solid #dbe5f1;border-radius:9px;background:#fff;color:#475569;font-size:15px;cursor:pointer}
            .instruction-close:hover{background:#f1f5f9;color:#14284a}
            .instruction-body{overflow-y:auto;padding:4px 20px 10px}
            .instruction-block{padding:14px 0;border-bottom:1px dashed #e2e8f0}
            .instruction-block:last-child{border-bottom:0}
            .instruction-block h3{display:flex;align-items:center;gap:9px;margin:0 0 9px;color:#14284a;font-size:14px}
            .instruction-block h3 span{display:grid;place-items:center;flex:0 0 24px;width:24px;height:24px;border-radius:50%;background:#1769d2;color:#fff;font-size:12px;font-weight:800}
            .instruction-block ul{margin:0;padding-left:21px;color:#475569;font-size:12px;line-height:1.8}
            .instruction-block li+li{margin-top:4px}
            .instruction-block.warning{margin:12px 0;padding:12px 14px;border:1px solid #ffd9c2;border-radius:11px;background:#fff8f3}
            .instruction-block.warning h3 span{background:#d97706}
            .instruction-block a{color:#1769d2;font-weight:800;text-decoration:none}
            .instruction-block a:hover{text-decoration:underline}
            .instruction-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 20px 16px;border-top:1px solid #edf1f6;background:#fbfdff}
            .instruction-login{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:42px;padding:9px 14px;border:1px solid #cfe0f7;border-radius:9px;background:#eef6ff;color:#1769d2;font-size:12px;font-weight:800;text-decoration:none;white-space:nowrap}
            .instruction-login:hover{background:#e0efff}
            .instruction-done{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:42px;margin-left:auto;padding:10px 18px;border:0;border-radius:9px;background:#1769d2;color:#fff;font-size:12px;font-weight:800;cursor:pointer}
            .instruction-done:hover{background:#1259ad}
            @media(max-width:520px){.instruction-modal{padding:10px}.instruction-dialog{max-height:92vh;border-radius:12px}.instruction-head{padding:14px}.instruction-head h2{font-size:16px}.instruction-body{padding:2px 14px 8px}.instruction-block h3{font-size:13px}.instruction-block ul{font-size:11px;line-height:1.7;padding-left:18px}.instruction-foot{padding:10px 14px 12px;gap:7px}.instruction-login,.instruction-done{flex:1 1 0;min-width:0;padding:9px 8px;font-size:10px;white-space:normal;text-align:center}}
        </style>
        <div id="formAlert" class="form-alert" role="alert" hidden></div>

        <section class="form-section borrower-picker">
            <div class="section-title"><span class="section-icon">👥</span><div><h2>আবেদনকারীর ধরন</h2><p>বহিরাগত অথবা সমিতির সদস্য নির্বাচন করুন</p></div><button type="button" class="instruction-trigger" id="instructionBtn" aria-expanded="false">ⓘ নির্দেশনা দেখুন</button></div>
            <div class="borrower-options" role="group" aria-label="আবেদনকারীর ধরন">
                <button type="button" class="borrower-option is-selected" data-borrower="external" aria-pressed="true">● বহিরাগত</button>
                <button type="button" class="borrower-option" data-borrower="member" aria-pressed="false">▣ সমিতির সদস্য</button>
            </div>
            <input type="hidden" name="borrower_type" id="borrowerType" value="{{ old('borrower_type', 'external') }}">
            <div id="memberApplicantFields" class="member-applicant-fields" hidden>
                <label class="field"><span>সদস্য খুঁজুন <em>*</em></span><input id="memberSearch" type="search" autocomplete="off" placeholder="সদস্যের নাম, সদস্য আইডি বা মোবাইল নম্বর লিখুন">
                    <div id="memberResults" class="member-search-results" role="listbox" hidden></div>
                    @error('member_id')<small class="error">{{ $message }}</small>@enderror
                </label>
                <input type="hidden" name="member_id" id="selectedMemberId" value="{{ old('member_id') }}" disabled>
                <div id="selectedMemberCard" class="selected-member-card" hidden></div>
            </div>
        </section>

        <section class="form-section" id="externalApplicantFields">
            <div class="section-title"><span class="section-icon">👤</span><div><h2>আবেদনকারীর তথ্য</h2><p>আপনার পরিচয় ও যোগাযোগের তথ্য দিন</p></div></div>
            <div class="field-grid">
                <label class="field"><span>NID / জন্ম নিবন্ধন অনুযায়ী পূর্ণ নাম <em>*</em></span><input name="external_name" value="{{ old('external_name', $portalCustomer?->name) }}" maxlength="100" required autocomplete="name" placeholder="পরিচয়পত্র অনুযায়ী আপনার পূর্ণ নাম">@error('external_name')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>মোবাইল নম্বর <em>*</em></span><input name="external_phone" value="{{ old('external_phone', $portalCustomer?->phone) }}" type="tel" inputmode="tel" maxlength="20" required autocomplete="tel" placeholder="01XXXXXXXXX">@error('external_phone')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>NID / জন্ম নিবন্ধন নম্বর <em>*</em></span><input name="external_nid" value="{{ old('external_nid') }}" maxlength="30" required placeholder="পরিচয়পত্রের নম্বর">@error('external_nid')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>বর্তমান ঠিকানা <em>*</em></span><input name="external_address" value="{{ old('external_address') }}" maxlength="500" required autocomplete="street-address" placeholder="গ্রাম/এলাকা, উপজেলা, জেলা">@error('external_address')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="field"><span>পরিচয়পত্রের ধরন <em>*</em></span><select name="identity_document_type" required><option value="nid" @selected(old('identity_document_type', 'nid') === 'nid')>জাতীয় পরিচয়পত্র (NID)</option><option value="birth_certificate" @selected(old('identity_document_type') === 'birth_certificate')>জন্ম নিবন্ধন</option></select>@error('identity_document_type')<small class="error">{{ $message }}</small>@enderror</label>
                <div class="field-grid pair-grid nid-pair">
                    <label class="field"><span>NID / জন্ম নিবন্ধনের <strong>সামনের</strong> ছবি অথবা PDF <em>*</em> <small>(সর্বোচ্চ ১.৮ MB · বড় ছবি স্বয়ংক্রিয়ভাবে কমানো হবে)</small></span><input type="file" name="identity_document" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required><small>JPG, PNG অথবা PDF গ্রহণযোগ্য।</small>@error('identity_document')<small class="error">{{ $message }}</small>@enderror</label>
                    <label class="field"><span>NID / জন্ম নিবন্ধনের <strong>পেছনের</strong> ছবি <small>(ঐচ্ছিক · সর্বোচ্চ ১.৮ MB)</small></span><input type="file" name="identity_document_back" accept=".jpg,.jpeg,.png,image/jpeg,image/png"><small>পেছনের ছবি দিলে যাচাই সহজ হবে। বড় ছবি স্বয়ংক্রিয়ভাবে কমানো হবে।</small>@error('identity_document_back')<small class="error">{{ $message }}</small>@enderror</label>
                </div>
                <label class="field field-wide"><span>আবেদনকারীর নিজের ছবি <em>*</em> <small>(JPG/PNG, সর্বোচ্চ ১.৮ MB · বড় ছবি স্বয়ংক্রিয়ভাবে কমানো হবে)</small></span><input type="file" name="applicant_photo" accept="image/jpeg,image/png,.jpg,.jpeg,.png" required><small>সাম্প্রতিক পরিষ্কার ছবি আপলোড করুন।</small>@error('applicant_photo')<small class="error">{{ $message }}</small>@enderror</label>
            </div>
        </section>

        <section class="form-section">
            <div class="section-title"><span class="section-icon">৳</span><div><h2>লোনের তথ্য</h2><p>আবেদনের পরিমাণ ও পরিশোধের মেয়াদ দিন</p></div></div>
            <div class="field-grid">
                <div class="field-grid pair-grid amount-pair">
                    <label class="field"><span>কত টাকা লোন চান <em>*</em></span><div class="input-suffix"><span>৳</span><input id="principal" name="principal_amount" type="number" min="100" max="100000000" step="1" value="{{ old('principal_amount') }}" required placeholder="যেমন ৫০,০০০"></div>@error('principal_amount')<small class="error">{{ $message }}</small>@enderror</label>
                    <label class="field"><span>পরিশোধের মেয়াদ <em>*</em></span><select id="months" name="duration_months" required><option value="">মেয়াদ নির্বাচন করুন</option>@foreach($termRates as $month => $rate)<option value="{{ $month }}" data-rate="{{ $rate }}" @selected(old('duration_months') == $month)>{{ $month }} মাস</option>@endforeach</select>@error('duration_months')<small class="error">{{ $message }}</small>@enderror</label>
                </div>
                <label class="field"><span>এই মেয়াদের মুনাফার হার</span><input id="profitRateDisplay" value="—" readonly><small>সমিতি নির্ধারিত হার; আবেদনকারী পরিবর্তন করতে পারবেন না।</small></label>
                <label class="field"><span>লোন নেওয়ার কারণ <em>*</em></span><input name="purpose" value="{{ old('purpose') }}" maxlength="500" required placeholder="সংক্ষেপে কারণ লিখুন">@error('purpose')<small class="error">{{ $message }}</small>@enderror</label>
            </div>
            <div class="estimate-grid" aria-live="polite">
                <div><span>আনুমানিক মোট পরিশোধ</span><strong id="totalEstimate">৳০</strong></div>
                <div><span>আনুমানিক মাসিক কিস্তি</span><strong id="installmentEstimate">৳০</strong></div>
            </div>
            <p class="estimate-note">এটি প্রাথমিক হিসাব। অনুমোদনের সময় সমিতি চূড়ান্ত পরিমাণ ও শর্ত নিশ্চিত করবে।</p>
        </section>

        <section class="form-section" id="referrerSection">
            <div class="section-title"><span class="section-icon">🏦</span><div><h2>লোনের টাকা গ্রহণের তথ্য</h2><p>অনুমোদিত হলে কোন মাধ্যমে টাকা নিতে চান তা দিন</p></div></div>
            <div class="field-grid">
                <div class="field-grid pair-grid disbursement-pair">
                    <div class="field"><span>টাকা গ্রহণের মাধ্যম <em>*</em></span>
                        <div class="radio-cards" role="radiogroup" aria-label="টাকা গ্রহণের মাধ্যম">
                            <label class="radio-card"><input type="radio" name="requested_disbursement_method" value="bkash" @checked(old('requested_disbursement_method') === 'bkash') required><span class="radio-mark">✓</span><span>bKash</span></label>
                            <label class="radio-card"><input type="radio" name="requested_disbursement_method" value="nagad" @checked(old('requested_disbursement_method') === 'nagad') required><span class="radio-mark">✓</span><span>Nagad</span></label>
                            <label class="radio-card"><input type="radio" name="requested_disbursement_method" value="bank" @checked(old('requested_disbursement_method') === 'bank') required><span class="radio-mark">✓</span><span>Bank</span></label>
                        </div>
                        @error('requested_disbursement_method')<small class="error">{{ $message }}</small>@enderror
                    </div>
                    <label class="field"><span>মোবাইল / ব্যাংক অ্যাকাউন্ট নম্বর <em>*</em></span><input name="requested_disbursement_account" value="{{ old('requested_disbursement_account') }}" maxlength="80" required placeholder="যে নম্বর/অ্যাকাউন্টে টাকা নিতে চান">@error('requested_disbursement_account')<small class="error">{{ $message }}</small>@enderror</label>
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="section-title"><span class="section-icon">🤝</span><div><h2>রেফারেন্স সদস্য</h2></div></div>
            <div class="field-grid">
                <label class="field"><span>রেফারেন্স সদস্য <em id="referrerRequiredMark">*</em></span><select id="referrer" name="referrer_member_id" required><option value="">সদস্য নির্বাচন করুন</option>@foreach($members as $societyMember)<option value="{{ $societyMember->id }}" @selected(old('referrer_member_id') == $societyMember->id)>{{ $societyMember->name_bn ?: $societyMember->name }}</option>@endforeach</select><small>বহিরাগত আবেদনকারীর জন্য একজন সক্রিয় সদস্যের রেফারেন্স আবশ্যক।</small>@error('referrer_member_id')<small class="error">{{ $message }}</small>@enderror</label>
            </div>
        </section>

        <label class="consent"><input type="checkbox" name="agree" value="1" @checked(old('agree')) required><span>আমি নিশ্চিত করছি যে দেওয়া তথ্য সঠিক। আবেদন জমা দিলে সমিতির কমিটি যাচাই করে সিদ্ধান্ত নেবে।</span></label>
        @error('agree')<small class="error consent-error">{{ $message }}</small>@enderror
        <button class="submit-button" type="submit">আবেদন জমা দিয়ে রসিদ দেখুন <span>→</span></button>
    </form>

    <div class="instruction-modal" id="instructionModal" role="dialog" aria-modal="true" aria-labelledby="instructionModalTitle" hidden>
        <div class="instruction-backdrop" data-close-instruction></div>
        <div class="instruction-dialog" role="document">
            <div class="instruction-head">
                <div>
                    <span class="eyebrow">অনলাইন আবেদন · নির্দেশনা</span>
                    <h2 id="instructionModalTitle">লোনের আবেদনের আগে জেনে নিন</h2>
                    <div class="step-pill" style="margin-top:10px"><span><b>১</b> তথ্য দিন</span><i>›</i><span><b>২</b> রসিদ নিন</span></div>
                </div>
                <button type="button" class="instruction-close" data-close-instruction aria-label="বন্ধ করুন">✕</button>
            </div>
            <div class="instruction-body">
                <section class="instruction-block">
                    <h3><span>১</span> কে আবেদন করতে পারবেন</h3>
                    <ul>
                        <li>সমিতির সদস্যরা আবেদন করতে পারবেন।</li>
                        <li>বহিরাগতরা নিজের তথ্য দিয়ে আবেদন করতে পারবেন।</li>
                    </ul>
                </section>
                <section class="instruction-block">
                    <h3><span>২</span> যা প্রস্তুত রাখবেন</h3>
                    <ul>
                        <li>NID কার্ডের সামনের ও পেছনের ছবি (না থাকলে জন্ম নিবন্ধনের ছবি)</li>
                        <li>সচল মোবাইল নম্বর</li>
                        <li>বর্তমান ও স্থায়ী ঠিকানা</li>
                        <li>পাসপোর্ট সাইজের ছবি</li>
                        <li>জামিনদারের তথ্য (প্রযোজ্য হলে)</li>
                    </ul>
                </section>
                <section class="instruction-block">
                    <h3><span>৩</span> আবেদনের ধাপ</h3>
                    <ul>
                        <li><strong>তথ্য দিন:</strong> ফর্মের সব ঘর সঠিকভাবে পূরণ করুন।</li>
                        <li><strong>রসিদ নিন:</strong> জমা দেওয়ার পর রসিদ সংরক্ষণ করুন।</li>
                        <li><strong>যাচাই ও অনুমোদন:</strong> সমিতি আবেদন যাচাই করে সিদ্ধান্ত জানাবে।</li>
                        <li><strong>বিতরণ:</strong> অনুমোদনের পর bKash / Nagad / ব্যাংকে টাকা পাঠানো হবে।</li>
                    </ul>
                </section>
                <section class="instruction-block warning">
                    <h3><span>৪</span> সতর্কতা</h3>
                    <ul>
                        <li>অ্যাকাউন্ট নম্বর ভালো করে মিলিয়ে দিন। ভুল নম্বরে পাঠানো টাকার দায় সমিতির নয়।</li>
                        <li>ভুল বা অসম্পূর্ণ তথ্য দিলে আবেদন বাতিল হতে পারে।</li>
                        <li>আগে লোন নিয়ে থাকলে <a href="{{ route('external-loans.login') }}">লগইন করে ড্যাশবোর্ড</a> থেকে আবেদন করুন।</li>
                    </ul>
                </section>
            </div>
            <div class="instruction-foot">
                @if(!$portalCustomer)
                <a class="instruction-login" href="{{ route('external-loans.login') }}">↪ লগইন করুন</a>
                @endif
                <button type="button" class="instruction-done" data-close-instruction>বুঝেছি, ফর্ম পূরণ করুন →</button>
            </div>
        </div>
    </div>

    <footer>নিরাপদ অনলাইন আবেদন · আবেদন নম্বর ও রসিদ সংরক্ষণ করুন</footer>
</main>
@if($portalCustomer)</main></div>@endif
<script>
(() => {
    const principal = document.getElementById('principal');
    const months = document.getElementById('months');
    const referrer = document.getElementById('referrer');
    const typeInput = document.getElementById('borrowerType');
    const memberBox = document.getElementById('memberApplicantFields');
    const externalBox = document.getElementById('externalApplicantFields');
    const memberId = document.getElementById('selectedMemberId');
    const memberSearch = document.getElementById('memberSearch');
    const memberResults = document.getElementById('memberResults');
    const selectedCard = document.getElementById('selectedMemberCard');
    const form = document.querySelector('.request-card');
    const externalRates = @json($termRates);
    const memberRates = @json($memberTermRates);
    const termOptions = @json(old('duration_months'));
    let searchTimer;
    let selectedMember = null;
    const format = n => '৳' + Math.round(n).toLocaleString('bn-BD');
    const setType = type => {
        const isMember = type === 'member';
        typeInput.value = isMember ? 'member' : 'external';
        document.querySelectorAll('.borrower-option').forEach(button => {
            const selected = button.dataset.borrower === typeInput.value;
            button.classList.toggle('is-selected', selected);
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });
        memberBox.hidden = !isMember;
        externalBox.hidden = isMember;
        externalBox.querySelectorAll('input,select').forEach(input => input.disabled = isMember);
        memberId.disabled = !isMember;
        memberId.required = isMember;
        referrer.required = !isMember;
        document.getElementById('referrerRequiredMark').hidden = isMember;
        if (isMember && referrer.value && selectedMember && Number(referrer.value) === Number(selectedMember.id)) referrer.value = '';
        rebuildTerms(isMember ? memberRates : externalRates);
    };
    const rebuildTerms = rates => {
        const previous = months.value || termOptions;
        months.innerHTML = '<option value="">মেয়াদ নির্বাচন করুন</option>';
        Object.entries(rates).forEach(([month, rate]) => {
            const option = document.createElement('option');
            option.value = month;
            option.dataset.rate = rate;
            option.textContent = `${Number(month).toLocaleString('bn-BD')} মাস`;
            if (String(previous) === String(month)) option.selected = true;
            months.appendChild(option);
        });
        update();
    };
    const chooseMember = member => {
        clearTimeout(searchTimer);
        selectedMember = member;
        memberId.value = member.id;
        memberSearch.value = `${member.member_id} — ${member.name}`;
        memberResults.hidden = true;
        selectedCard.textContent = `নির্বাচিত সদস্য: ${member.name} · ${member.member_id}`;
        selectedCard.hidden = false;
    };
    memberSearch.addEventListener('input', () => {
        clearTimeout(searchTimer);
        selectedMember = null; memberId.value = ''; selectedCard.hidden = true;
        const q = memberSearch.value.trim();
        if (q.length < 2) { memberResults.hidden = true; memberResults.replaceChildren(); return; }
        searchTimer = setTimeout(async () => {
            try {
                const response = await fetch(`{{ route('public-loans.members') }}?q=${encodeURIComponent(q)}`, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) throw new Error(`Member search failed with status ${response.status}`);
                const data = await response.json();
                if (!Array.isArray(data.members)) throw new Error('Member search response is invalid');
                memberResults.replaceChildren();
                data.members.forEach(member => {
                    const option = document.createElement('button');
                    option.type = 'button'; option.className = 'member-result'; option.setAttribute('role', 'option');
                    option.textContent = `${member.member_id} — ${member.name}`;
                    option.addEventListener('click', () => chooseMember(member));
                    memberResults.appendChild(option);
                });
                if (!data.members.length) {
                    const empty = document.createElement('div'); empty.className = 'member-result-empty'; empty.textContent = 'কোনো সক্রিয় সদস্য পাওয়া যায়নি।'; memberResults.appendChild(empty);
                }
                memberResults.hidden = false;
            } catch (error) {
                console.error('Member search failed:', error);
                const message = document.createElement('div');
                message.className = 'member-result-empty';
                message.textContent = 'সদস্য খোঁজা যাচ্ছে না। আবার চেষ্টা করুন।';
                memberResults.replaceChildren(message);
                memberResults.hidden = false;
            }
        }, 220);
    });
    memberSearch.addEventListener('focus', () => { if (memberSearch.value.trim().length >= 2) memberSearch.dispatchEvent(new Event('input')); });
    document.querySelectorAll('.borrower-option[data-borrower]').forEach(button => button.addEventListener('click', () => setType(button.dataset.borrower)));
    const instructionBtn = document.getElementById('instructionBtn');
    const instructionModal = document.getElementById('instructionModal');
    const closeInstruction = () => {
        if (!instructionModal || instructionModal.hidden) return;
        instructionModal.hidden = true;
        document.body.style.overflow = '';
        if (instructionBtn) {
            instructionBtn.setAttribute('aria-expanded', 'false');
            instructionBtn.focus();
        }
    };
    if (instructionBtn && instructionModal) {
        instructionBtn.addEventListener('click', () => {
            instructionModal.hidden = false;
            document.body.style.overflow = 'hidden';
            instructionBtn.setAttribute('aria-expanded', 'true');
            const closeButton = instructionModal.querySelector('.instruction-close');
            if (closeButton) closeButton.focus();
        });
        instructionModal.querySelectorAll('[data-close-instruction]').forEach(element => {
            element.addEventListener('click', closeInstruction);
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeInstruction();
        });
    }
    // Upload safety: server accepts max 2 MB per file / 8 MB per request.
    const MAX_FILE = 1800 * 1024;
    const MAX_TOTAL = 6.5 * 1024 * 1024;
    const formAlert = document.getElementById('formAlert');
    const submitButton = form.querySelector('.submit-button');
    function showFormAlert(message) {
        if (!formAlert) { window.alert(message); return; }
        formAlert.textContent = message;
        formAlert.hidden = false;
        formAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    function clearFormAlert() {
        if (!formAlert) return;
        formAlert.hidden = true;
        formAlert.textContent = '';
    }
    function compressImage(file, maxDim, quality) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onerror = () => reject(new Error('read'));
            reader.onload = () => {
                const img = new Image();
                img.onerror = () => reject(new Error('decode'));
                img.onload = () => {
                    const scale = Math.min(1, maxDim / Math.max(img.width, img.height));
                    const canvas = document.createElement('canvas');
                    canvas.width = Math.max(1, Math.round(img.width * scale));
                    canvas.height = Math.max(1, Math.round(img.height * scale));
                    canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob(blob => {
                        if (!blob) { reject(new Error('encode')); return; }
                        const name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                        resolve(new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() }));
                    }, 'image/jpeg', quality);
                };
                img.src = reader.result;
            };
            reader.readAsDataURL(file);
        });
    }
    [['identity_document', 'NID/জন্ম নিবন্ধনের সামনের ছবি'], ['identity_document_back', 'NID/জন্ম নিবন্ধনের পেছনের ছবি'], ['applicant_photo', 'আবেদনকারীর ছবি']].forEach(([name, label]) => {
        const input = form.querySelector('input[name="' + name + '"]');
        if (!input) return;
        input.addEventListener('change', async () => {
            clearFormAlert();
            let file = input.files && input.files[0];
            if (!file || file.size <= MAX_FILE) return;
            if (file.type === 'application/pdf' || !file.type.startsWith('image/')) {
                showFormAlert(label + ' সর্বোচ্চ ১.৮ MB হতে পারে। দয়া করে ছোট ফাইল আপলোড করুন।');
                input.value = '';
                return;
            }
            if (submitButton) submitButton.disabled = true;
            try {
                let quality = 0.82;
                let maxDim = 2000;
                let attempts = 0;
                while (file.size > MAX_FILE && attempts < 8) {
                    file = await compressImage(file, maxDim, quality);
                    attempts++;
                    quality = Math.max(0.32, quality - 0.1);
                    maxDim = Math.max(480, Math.round(maxDim * 0.8));
                }
                if (file.size > MAX_FILE) {
                    showFormAlert(label + ' অনেক বড় — স্বয়ংক্রিয়ভাবে ১.৮ MB-এ নামানো যাচ্ছে না। দয়া করে ছবিটি ক্রপ করে আবার আপলোড করুন।');
                    input.value = '';
                    return;
                }
                const transfer = new DataTransfer();
                transfer.items.add(file);
                input.files = transfer.files;
            } catch (error) {
                showFormAlert(label + ' প্রক্রিয়া করা যায়নি। দয়া করে অন্য ছবি আপলোড করুন।');
                input.value = '';
            } finally {
                if (submitButton) submitButton.disabled = false;
            }
        });
    });
    let submitting = false;
    form.addEventListener('submit', event => {
        if (typeInput.value === 'member' && !memberId.value) {
            event.preventDefault(); memberSearch.focus(); memberResults.hidden = false;
            return;
        }
        const files = ['identity_document', 'identity_document_back', 'applicant_photo']
            .map(name => form.querySelector('input[name="' + name + '"]'))
            .filter(Boolean)
            .map(input => input.files && input.files[0])
            .filter(Boolean);
        const oversized = files.find(file => file.size > MAX_FILE);
        if (oversized) {
            event.preventDefault();
            showFormAlert('আপলোড করা ফাইল সার্ভারের সীমার (১.৮ MB) চেয়ে বড়। দয়া করে ছোট ছবি/PDF দিয়ে আবার চেষ্টা করুন।');
            return;
        }
        const totalSize = files.reduce((sum, file) => sum + file.size, 0);
        if (totalSize > MAX_TOTAL) {
            event.preventDefault();
            showFormAlert('মোট আপলোডের আকার বেশি। দয়া করে ছোট ফাইল ব্যবহার করুন।');
            return;
        }
        clearFormAlert();
        if (submitting) { event.preventDefault(); return; }
        submitting = true;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.dataset.originalLabel = submitButton.innerHTML;
            submitButton.innerHTML = 'পাঠানো হচ্ছে… <span>⏳</span>';
        }
    });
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
    setType(typeInput.value === 'member' ? 'member' : 'external');
})();
</script>
</body>
</html>
