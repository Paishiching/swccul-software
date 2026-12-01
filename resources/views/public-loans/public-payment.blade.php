<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>বহিরাগত লোন আদায়</title>
    <link rel="stylesheet" href="{{ asset('resources/css/pages/public/public-external-loan-collect.css') }}">
    <style>
        .page-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
        .btn-info{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:9px 14px;border:1px solid #bcd5f5;border-radius:var(--r);background:#eef6ff;color:var(--blue);font:inherit;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;transition:background .15s,border-color .15s}
        .btn-info:hover{background:#e0efff;border-color:#9dc3ee}
        .payment-address-card{margin-bottom:16px;padding:16px;border:1px solid var(--border);border-radius:var(--rl);background:linear-gradient(135deg,#fff,#f7fbff);box-shadow:0 4px 14px rgba(23,32,51,.035)}
        .payment-address-head{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;margin-bottom:13px}
        .payment-address-head h2{margin:2px 0 4px;font-size:15px;color:var(--text)}
        .payment-address-head p{margin:0;max-width:620px;font-size:11px;line-height:1.6;color:var(--text3)}
        .address-eyebrow{display:inline-block;color:var(--blue);font-size:9px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
        .payment-channel-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
        .payment-channel-grid.has-bank{grid-template-columns:repeat(3,minmax(0,1fr))}
        .payment-channel{display:flex;flex-direction:column;gap:4px;min-width:0;padding:12px 13px;border:1px solid #dbe5f1;border-radius:11px;background:#fff}
        .payment-channel.bkash{border-color:#f3c6d8;background:linear-gradient(135deg,#fff,#fff5f9)}
        .payment-channel.nagad{border-color:#f2d8ad;background:linear-gradient(135deg,#fff,#fff9ed)}
        .payment-channel.bank{border-color:#bcd9c8;background:linear-gradient(135deg,#fff,#f3fbf6)}
        .channel-top{display:flex;align-items:center;justify-content:space-between;gap:8px}
        .channel-name{font-size:11px;font-weight:800;letter-spacing:.02em;color:#7a3d55}
        .nagad .channel-name{color:#8a5b12}
        .bank .channel-name{color:#17613a}
        .channel-type{padding:2px 7px;border-radius:999px;background:#f3f6fa;color:#7b8797;font-size:9px;font-weight:700}
        .payment-channel strong{color:var(--text);font-size:17px;letter-spacing:.02em;overflow-wrap:anywhere}
        .payment-channel small{color:var(--text3);font-size:9px}
        .copy-number{align-self:flex-start;margin-top:4px;padding:4px 9px;border:1px solid #dbe5f1;border-radius:7px;background:#fff;color:var(--text2);font:inherit;font-size:9px;font-weight:700;cursor:pointer}
        .copy-number:hover{background:#f1f5f9;color:var(--text)}
        .bank-details{display:grid;gap:3px;margin:2px 0 0;padding:0;color:var(--text2);font-size:9px;line-height:1.5}
        .bank-details div{display:flex;justify-content:space-between;gap:6px}
        .bank-details dt{color:var(--text3);white-space:nowrap}
        .bank-details dd{margin:0;color:var(--text);font-weight:700;text-align:right}
        .payment-address-note{margin:11px 0 0;padding:7px 9px;border-left:3px solid #f0b46a;border-radius:0 7px 7px 0;background:#fff8ed;color:#7b5a24;font-size:10px;line-height:1.6}
        .section-head .section-icon + span{font-size:13px;font-weight:700;color:var(--text)}
        .section-head .head-info-link{margin-left:auto;padding:4px 8px;border:1px solid #cfe0f7;border-radius:7px;background:#fff;color:var(--blue);font:inherit;font-size:9px;font-weight:700;cursor:pointer;white-space:nowrap}
        .section-head .head-info-link:hover{background:#eef6ff}
        .help-list{display:grid;gap:7px;margin:8px 0 11px;padding:0;list-style:none}
        .help-list li{position:relative;padding-left:14px;color:var(--text2);font-size:10px;line-height:1.65}
        .help-list li::before{content:"•";position:absolute;left:2px;top:-1px;color:var(--blue);font-size:14px}
        .help-link{display:inline-flex;align-items:center;gap:5px;padding:6px 9px;border:1px solid #cfe0f7;border-radius:7px;background:#f2f8ff;color:var(--blue);font:inherit;font-size:10px;font-weight:700;cursor:pointer}
        .help-link:hover{background:#e0efff}
        .loan-collect-layout.single-column{grid-template-columns:minmax(0,1fr)}
        .payment-destination{margin:-2px 0 12px;padding:12px 13px;border:1px solid #cfe0f7;border-radius:10px;background:linear-gradient(135deg,#f7fbff,#fff);box-shadow:0 2px 8px rgba(18,100,216,.06)}
        .payment-destination[hidden],.payment-destination-panel[hidden]{display:none!important}
        .payment-destination-panel{display:grid;gap:6px}
        .destination-head{display:flex;align-items:center;gap:7px;color:#14284a;font-size:11px;font-weight:800}
        .destination-head i{width:8px;height:8px;border-radius:50%;background:#e2136e}
        .payment-destination-panel[data-pay-panel=nagad] .destination-head i{background:#f58220}
        .payment-destination-panel[data-pay-panel=bank] .destination-head i{background:#16803a}
        .destination-value{display:flex;align-items:center;flex-wrap:wrap;gap:8px}
        .destination-value code{padding:5px 9px;border:1px solid #dbe5f1;border-radius:7px;background:#fff;color:#14284a;font-family:inherit;font-size:15px;font-weight:800;letter-spacing:.02em}
        .destination-copy{padding:5px 9px;border:1px solid #cfe0f7;border-radius:7px;background:#fff;color:var(--blue);font:inherit;font-size:9px;font-weight:700;cursor:pointer}
        .destination-copy:hover{background:#eef6ff}
        .destination-note{margin:0;color:var(--text3);font-size:10px;line-height:1.6}
        .destination-bank{display:grid;gap:3px;color:var(--text2);font-size:10px;line-height:1.55}
        .destination-bank div{display:flex;justify-content:space-between;gap:8px}
        .destination-bank span:first-child{color:var(--text3)}
        .destination-bank strong{color:var(--text);text-align:right}
        .pay-method-options{display:flex;flex-wrap:wrap;gap:6px;margin-top:1px}
        .pay-method-option{position:relative;flex:1 1 70px;min-width:0}
        .pay-method-option input{position:absolute;opacity:0;width:1px;height:1px}
        .pay-method-box{display:flex;align-items:center;justify-content:center;gap:4px;min-height:40px;padding:8px;border:1px solid #dbe5f1;border-radius:9px;background:#fff;color:#475569;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap;transition:border-color .15s,background .15s,color .15s,box-shadow .15s}
        .pay-method-option input:checked + .pay-method-box{border-color:var(--blue);background:#eef6ff;color:var(--blue);box-shadow:0 0 0 2px rgba(47,129,247,.14)}
        .pay-method-option input:focus-visible + .pay-method-box{box-shadow:0 0 0 3px rgba(47,129,247,.28)}
        .pay-method-check{display:none;font-size:10px;font-weight:900}
        .pay-method-option input:checked + .pay-method-box .pay-method-check{display:inline}
        .collection-modal{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;padding:18px}
        .collection-modal[hidden]{display:none}
        .collection-modal-backdrop{position:absolute;inset:0;background:rgba(10,25,45,.58);backdrop-filter:blur(2px)}
        .collection-modal-dialog{position:relative;display:flex;flex-direction:column;width:min(100%,680px);max-height:90vh;overflow:hidden;border-radius:16px;background:#fff;box-shadow:0 24px 70px rgba(10,25,45,.32)}
        .collection-modal-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:18px 20px 14px;border-bottom:1px solid #edf1f6;background:linear-gradient(135deg,#f2f8ff,#fff)}
        .modal-eyebrow{display:inline-block;color:var(--blue);font-size:9px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
        .collection-modal-head h2{margin:4px 0 0;color:#14284a;font-size:18px;line-height:1.4}
        .collection-modal-head p{margin:4px 0 0;color:var(--text3);font-size:10px;line-height:1.55}
        .collection-modal-close{flex:0 0 auto;display:grid;place-items:center;width:34px;height:34px;border:1px solid #dbe5f1;border-radius:9px;background:#fff;color:#475569;font-size:15px;cursor:pointer}
        .collection-modal-close:hover{background:#f1f5f9;color:#14284a}
        .collection-modal-body{overflow-y:auto;padding:4px 20px 10px}
        .guide-section{padding:14px 0;border-bottom:1px dashed #e2e8f0}
        .guide-section:last-child{border-bottom:0}
        .guide-section h3{display:flex;align-items:center;gap:9px;margin:0 0 9px;color:#14284a;font-size:14px}
        .guide-section h3 span{display:grid;place-items:center;flex:0 0 24px;width:24px;height:24px;border-radius:50%;background:var(--blue);color:#fff;font-size:12px;font-weight:800}
        .guide-section ul,.guide-section ol{margin:0;padding-left:21px;color:#475569;font-size:12px;line-height:1.8}
        .guide-section li+li{margin-top:4px}
        .guide-section.warning{margin:12px 0;padding:12px 14px;border:1px solid #ffd9c2;border-radius:11px;background:#fff8f3}
        .guide-section.warning h3 span{background:#d97706}
        .guide-section a{color:var(--blue);font-weight:800;text-decoration:none}
        .guide-section a:hover{text-decoration:underline}
        .guide-pay-list{display:grid;gap:7px}
        .guide-pay-row{display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:9px 11px;border:1px solid #e2e8f0;border-radius:9px;background:#fbfcfe}
        .guide-pay-row b{min-width:52px;color:#7a3d55;font-size:11px}
        .guide-pay-row.nagad b{color:#8a5b12}
        .guide-pay-row.bank b{color:#17613a}
        .guide-pay-row strong{color:var(--text);font-size:12px;letter-spacing:.02em}
        .guide-pay-row small{color:var(--text3);font-size:9px}
        .guide-pay-row.bank{align-items:flex-start;flex-direction:column;gap:4px}
        .guide-bank-lines{display:grid;gap:2px;color:var(--text2);font-size:10px;line-height:1.55}
        .collection-modal-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 20px 16px;border-top:1px solid #edf1f6;background:#fbfdff}
        .collection-modal-login{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:42px;padding:9px 14px;border:1px solid #cfe0f7;border-radius:9px;background:#eef6ff;color:var(--blue);font-size:12px;font-weight:800;text-decoration:none;white-space:nowrap}
        .collection-modal-login:hover{background:#e0efff}
        .collection-modal-done{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:42px;margin-left:auto;padding:10px 18px;border:0;border-radius:9px;background:var(--blue);color:#fff;font-size:12px;font-weight:800;cursor:pointer}
        .collection-modal-done:hover{background:#0b56c2}
        @media(max-width:900px){.payment-channel-grid.has-bank{grid-template-columns:repeat(2,minmax(0,1fr))}.payment-channel.bank{grid-column:1/-1}}
        @media(max-width:560px){.page-actions{width:100%}.page-actions .btn-info,.page-actions .btn-cancel{flex:1 1 0;padding:8px 8px;font-size:10px}.payment-address-card{padding:12px}.payment-address-head{flex-direction:column;gap:9px}.payment-address-head .btn-info{width:100%}.payment-channel-grid,.payment-channel-grid.has-bank{grid-template-columns:1fr}.payment-channel.bank{grid-column:auto}.collection-modal{padding:10px}.collection-modal-dialog{max-height:92vh;border-radius:12px}.collection-modal-head{padding:14px}.collection-modal-head h2{font-size:16px}.collection-modal-body{padding:2px 14px 8px}.guide-section h3{font-size:13px}.guide-section ul,.guide-section ol{padding-left:18px;font-size:11px;line-height:1.7}.collection-modal-foot{padding:10px 14px 12px;gap:7px}.collection-modal-login,.collection-modal-done{flex:1 1 0;min-width:0;padding:9px 8px;font-size:10px;white-space:normal;text-align:center}.f-row.pair-keep{flex-wrap:nowrap}.f-row.pair-keep>.f-col{min-width:0;flex:1 1 0}.f-row.pair-keep .f-label{font-size:10px;line-height:1.45}.pay-method-box{min-height:38px;padding:7px 4px;font-size:10px}}
    </style>
</head>
<body>
<main class="public-collect-page">
    <header class="public-brand">
        <img src="{{ $logo }}" alt="সমিতির লোগো">
        <div><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span></div>
    </header>

    <div class="page-header">
        <div><h1 class="page-title">লোন আদায়</h1><p class="page-sub">বহিরাগত ঋণগ্রহীতার কিস্তি ও বকেয়া জমার অনুরোধ পাঠান</p></div>
    </div>

    @if($errors->any())<div class="loan-collect-error"><strong>তথ্যগুলো ঠিক করে আবার চেষ্টা করুন:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="loan-collect-layout single-column">
        <section class="section-card">
            <div class="section-head"><span class="section-icon">▣</span><span>আদায়ের তথ্য</span><button type="button" class="head-info-link" data-collection-info>নির্দেশনা দেখুন</button></div>
            <div class="section-body">
                <form method="POST" action="{{ route('public-loan-payments.store') }}" enctype="multipart/form-data" id="publicPaymentForm">
                    @csrf<input class="payment-honeypot" name="website" tabindex="-1" autocomplete="off">
                    <div class="f-row"><div class="f-col full">
                        <label class="f-label" for="collectionType">আদায়ের ধরন <span class="req">*</span></label>
                        <select id="collectionType" class="f-input f-select" disabled><option>কিস্তি / বকেয়া জমা</option></select>
                        <small class="field-help">যাচাই ও অনুমোদনের পর কিস্তির হিসাব আপডেট হবে।</small>
                    </div></div>

                    <div class="f-row"><div class="f-col full"><label class="f-label" for="loanSearch">ঋণগ্রহীতার লোন নির্বাচন করুন <span class="req">*</span></label><div class="loan-search-wrap"><input type="search" id="loanSearch" class="f-input" placeholder="লোন নম্বর, আবেদনকারীর নাম বা মোবাইল নম্বর লিখে খুঁজুন" autocomplete="off" aria-controls="loanSuggestions" aria-expanded="false"><div id="loanSuggestions" class="loan-suggestions" role="listbox" hidden></div></div><select id="loanResults" class="f-input f-select loan-select" required><option value="">-- লোন বেছে নিন --</option></select><small id="searchMessage" class="field-help" role="status">লোন নম্বর, নাম বা মোবাইল নম্বর লিখলে মিল থাকা নাম এখানে দেখাবে।</small></div></div>
                    <input type="hidden" name="loan_id" id="loanId"><input type="hidden" name="name" id="borrowerName"><input type="hidden" name="phone" id="borrowerPhone">

                    <div id="paymentDetails" hidden>
                        <div id="selectedLoan" class="loan-summary" hidden></div>
                        <div class="f-row pair-keep"><div class="f-col"><label class="f-label" for="paymentPlan">কিস্তি জমার ধরন <span class="req">*</span></label><select name="payment_plan" id="paymentPlan" class="f-input f-select" required><option value="one_month">১ মাসের কিস্তি</option><option value="two_months">২ মাস একসাথে</option><option value="partial">আংশিক জমা</option></select></div><div class="f-col"><label class="f-label" for="partialAmount">জমার পরিমাণ (৳) <span class="req">*</span></label><input type="number" name="partial_amount" id="partialAmount" class="f-input amount-input" min="1" step="0.01" inputmode="decimal" placeholder="৳ পরিমাণ লিখুন" required readonly><small id="amountHelp" class="field-help">নির্বাচিত কিস্তির পরিমাণ স্বয়ংক্রিয়ভাবে বসবে।</small>@error('partial_amount')<small class="field-error">{{ $message }}</small>@enderror</div></div>
                        <div class="f-row pair-keep"><div class="f-col"><span class="f-label">পেমেন্ট মাধ্যম <span class="req">*</span></span><div class="pay-method-options" id="paymentMethod" role="radiogroup" aria-label="পেমেন্ট মাধ্যম"><label class="pay-method-option"><input type="radio" name="payment_method" value="bkash" required @checked(old('payment_method') === 'bkash')><span class="pay-method-box">bKash <span class="pay-method-check" aria-hidden="true">✓</span></span></label><label class="pay-method-option"><input type="radio" name="payment_method" value="nagad" @checked(old('payment_method') === 'nagad')><span class="pay-method-box">Nagad <span class="pay-method-check" aria-hidden="true">✓</span></span></label>@if($payment['bank_enabled'])<label class="pay-method-option"><input type="radio" name="payment_method" value="bank" @checked(old('payment_method') === 'bank')><span class="pay-method-box">ব্যাংক <span class="pay-method-check" aria-hidden="true">✓</span></span></label>@endif</div>@error('payment_method')<small class="field-error">{{ $message }}</small>@enderror</div><div class="f-col"><label class="f-label" for="paymentDate">তারিখ <span class="req">*</span></label><input type="date" name="transaction_date" id="paymentDate" value="{{ old('transaction_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="f-input"></div></div>

                        <div class="payment-destination" id="paymentDestination" aria-live="polite" hidden>
                            <div class="payment-destination-panel" data-pay-panel="bkash" hidden>
                                <div class="destination-head"><i aria-hidden="true"></i> bKash নম্বরে টাকা পাঠান</div>
                                <div class="destination-value"><code>{{ $payment['bkash'] }}</code><button type="button" class="destination-copy" data-copy="{{ $payment['bkash'] }}">কপি করুন</button></div>
                                <p class="destination-note">Send Money করে টাকা পাঠিয়ে ট্রানজেকশন আইডি সংরক্ষণ করুন।</p>
                            </div>
                            <div class="payment-destination-panel" data-pay-panel="nagad" hidden>
                                <div class="destination-head"><i aria-hidden="true"></i> Nagad নম্বরে টাকা পাঠান</div>
                                <div class="destination-value"><code>{{ $payment['nagad'] }}</code><button type="button" class="destination-copy" data-copy="{{ $payment['nagad'] }}">কপি করুন</button></div>
                                <p class="destination-note">Send Money করে টাকা পাঠিয়ে ট্রানজেকশন আইডি সংরক্ষণ করুন।</p>
                            </div>
                            @if($payment['bank_enabled'])
                            <div class="payment-destination-panel" data-pay-panel="bank" hidden>
                                <div class="destination-head"><i aria-hidden="true"></i> ব্যাংক অ্যাকাউন্টে টাকা পাঠান</div>
                                <div class="destination-bank">
                                    <div><span>ব্যাংক</span><strong>{{ $payment['bank_name'] }}</strong></div>
                                    <div><span>হিসাবের নাম</span><strong>{{ $payment['bank_account_name'] }}</strong></div>
                                    <div><span>শাখা</span><strong>{{ $payment['bank_branch'] }}, {{ $payment['bank_division'] }}</strong></div>
                                    <div><span>হিসাব নম্বর</span><strong>{{ $payment['bank_account_number'] }}</strong></div>
                                </div>
                                <div class="destination-value"><code>{{ $payment['bank_account_number'] }}</code><button type="button" class="destination-copy" data-copy="{{ $payment['bank_account_number'] }}">অ্যাকাউন্ট নম্বর কপি</button></div>
                            </div>
                            @endif
                        </div>
                        <div class="f-row pair-keep"><div class="f-col"><label class="f-label" for="senderNumber">যে নম্বর / অ্যাকাউন্ট থেকে পাঠিয়েছেন</label><input name="sender_number" id="senderNumber" value="{{ old('sender_number') }}" maxlength="30" class="f-input" placeholder="ঐচ্ছিক"></div><div class="f-col"><label class="f-label" for="reference">মন্তব্য / রেফারেন্স</label><input name="reference" id="reference" value="{{ old('reference') }}" maxlength="100" class="f-input" placeholder="TxnID বা মন্তব্য"></div></div>
                        <div class="f-row"><div class="f-col full"><label class="f-label" for="paymentProof">পেমেন্টের প্রমাণ <small>(ঐচ্ছিক, সর্বোচ্চ ৫ MB)</small></label><input name="payment_proof" id="paymentProof" type="file" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" class="f-input">@error('payment_proof')<small class="field-error">{{ $message }}</small>@enderror</div></div>
                        <small class="field-help approval-help">কমিটি যাচাই ও অনুমোদনের পরই কিস্তি লোনের হিসাবে যোগ হবে।</small>
                    </div>
                    <small id="submitHelp" class="field-help submit-help">জমার অনুরোধ পাঠাতে আগে তালিকা থেকে একটি লোন নির্বাচন করুন।</small>
                    <div class="loan-collect-actions"><a href="{{ route('external-loans.login') }}" class="btn-cancel">বাতিল</a><button type="submit" class="btn-submit" id="submitPayment" disabled><span aria-hidden="true">➤</span> যাচাইয়ের জন্য জমা দিন</button></div>
                </form>
            </div>
        </section>
    </div>
    <footer class="page-foot">অনুরোধ পাঠানোর পর রসিদ দেখা ও সংরক্ষণ করা যাবে।</footer>
</main>

<div class="collection-modal" id="collectionInfoModal" role="dialog" aria-modal="true" aria-labelledby="collectionInfoTitle" hidden>
    <div class="collection-modal-backdrop" data-close-collection-info></div>
    <div class="collection-modal-dialog" role="document">
        <div class="collection-modal-head">
            <div>
                <span class="modal-eyebrow">লোন আদায় · নির্দেশনা</span>
                <h2 id="collectionInfoTitle">আদায়ের তথ্য ও রসিদ</h2>
                <p>টাকা পাঠানো, অনুরোধ জমা দেওয়া ও রসিদ সংরক্ষণের নিয়ম এক জায়গায় দেখে নিন।</p>
            </div>
            <button type="button" class="collection-modal-close" data-close-collection-info aria-label="বন্ধ করুন">✕</button>
        </div>
        <div class="collection-modal-body">
            <section class="guide-section">
                <h3><span>১</span> টাকা পাঠানোর ঠিকানা</h3>
                <div class="guide-pay-list">
                    <div class="guide-pay-row"><b>bKash</b><strong>{{ $payment['bkash'] }}</strong><small>পার্সোনাল নম্বর</small></div>
                    <div class="guide-pay-row nagad"><b>Nagad</b><strong>{{ $payment['nagad'] }}</strong><small>পার্সোনাল নম্বর</small></div>
                    @if($payment['bank_enabled'])
                    <div class="guide-pay-row bank">
                        <b>ব্যাংক</b>
                        <strong>{{ $payment['bank_name'] }}</strong>
                        <div class="guide-bank-lines">
                            <span>হিসাবের নাম: {{ $payment['bank_account_name'] }}</span>
                            <span>শাখা: {{ $payment['bank_branch'] }}, {{ $payment['bank_division'] }}</span>
                            <span>হিসাব নম্বর: {{ $payment['bank_account_number'] }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </section>
            <section class="guide-section">
                <h3><span>২</span> রসিদ ও হিসাব</h3>
                <ul>
                    <li><strong>কিস্তি:</strong> ১ মাস অথবা ২ মাস একসাথে জমা দিতে পারবেন।</li>
                    <li><strong>আংশিক জমা:</strong> নিজের সামর্থ্য অনুযায়ী টাকা দিতে পারবেন; তবে বর্তমান বকেয়ার বেশি নয়।</li>
                    <li>অনুরোধ পাঠালে একটি <strong>নম্বরযুক্ত রসিদ</strong> তৈরি হবে—সেটি সংরক্ষণ করুন।</li>
                    <li>কমিটি যাচাই ও অনুমোদনের পর কিস্তির পরিশোধিত অঙ্ক ও বকেয়া স্বয়ংক্রিয়ভাবে আপডেট হবে।</li>
                    <li>পুরনো লোন ও রসিদ দেখতে <a href="{{ route('external-loans.login') }}">লগইন করে ড্যাশবোর্ডে</a> যান।</li>
                </ul>
            </section>
            <section class="guide-section">
                <h3><span>৩</span> যেভাবে অনুরোধ জমা দেবেন</h3>
                <ol>
                    <li>ফর্মে লোন নম্বর, নাম বা মোবাইল নম্বর দিয়ে আপনার লোন খুঁজুন।</li>
                    <li>লোন নির্বাচন করে কিস্তির ধরন ও জমার পরিমাণ নিশ্চিত করুন।</li>
                    <li><strong>পেমেন্ট মাধ্যম</strong> বেছে নিন—নম্বর/অ্যাকাউন্ট পাশে দেখাবে, কপি করে টাকা পাঠান।</li>
                    <li>তারিখ, প্রেরকের নম্বর ও <strong>ট্রানজেকশন আইডি / রেফারেন্স</strong> দিন; চাইলে পেমেন্টের প্রমাণ যোগ করুন।</li>
                    <li><strong>“যাচাইয়ের জন্য জমা দিন”</strong> চাপুন এবং রসিদ সংরক্ষণ করুন।</li>
                </ol>
            </section>
            <section class="guide-section warning">
                <h3><span>৪</span> সতর্কতা</h3>
                <ul>
                    <li>টাকা পাঠানোর আগে নম্বর ও পরিমাণ ভালো করে মিলিয়ে নিন।</li>
                    <li>ভুল নম্বরে পাঠানো টাকার দায় সমিতির নয়; এমন হলে দ্রুত অফিসে জানান।</li>
                    <li>একই ট্রানজেকশন নম্বর দিয়ে একাধিকবার অনুরোধ পাঠানো যাবে না।</li>
                    <li>অনুমোদনের আগে কিস্তি পরিশোধ হিসেবে চূড়ান্ত হবে না।</li>
                </ul>
            </section>
        </div>
        <div class="collection-modal-foot">
            <a class="collection-modal-login" href="{{ route('external-loans.login') }}">↪ গ্রাহক লগইন</a>
            <button type="button" class="collection-modal-done" data-close-collection-info>বুঝেছি, ফর্মে ফিরে যাই →</button>
        </div>
    </div>
</div>
<script>
(() => {
    const loanSearch = document.getElementById('loanSearch');
    const message = document.getElementById('searchMessage');
    const results = document.getElementById('loanResults');
    const suggestions = document.getElementById('loanSuggestions');
    const details = document.getElementById('paymentDetails');
    const selectedLoan = document.getElementById('selectedLoan');
    const loanId = document.getElementById('loanId');
    const borrowerName = document.getElementById('borrowerName');
    const borrowerPhone = document.getElementById('borrowerPhone');
    const paymentPlan = document.getElementById('paymentPlan');
    const partialAmount = document.getElementById('partialAmount');
    const amountHelp = document.getElementById('amountHelp');
    const submitButton = document.getElementById('submitPayment');
    const submitHelp = document.getElementById('submitHelp');
    let currentLoan = null;
    let searchTimer;
    let activeSearch;
    const money = value => '৳' + Number(value || 0).toLocaleString('en-BD', {minimumFractionDigits:2, maximumFractionDigits:2});
    const escapeHtml = value => String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
    const clearSelection = () => { currentLoan = null; loanId.value = ''; borrowerName.value = ''; borrowerPhone.value = ''; details.hidden = true; results.value = ''; selectedLoan.hidden = true; submitButton.disabled = true; submitHelp.hidden = false; };
    const resetResults = () => { results.replaceChildren(new Option('-- লোন বেছে নিন --', '')); };
    const closeSuggestions = () => { suggestions.hidden = true; suggestions.replaceChildren(); loanSearch.setAttribute('aria-expanded', 'false'); };
    const updateAmount = () => {
        if (!currentLoan) return;
        partialAmount.max = Number(currentLoan.remaining).toFixed(2);
        if (paymentPlan.value === 'partial') {
            partialAmount.readOnly = false;
            partialAmount.value = '';
            amountHelp.textContent = `নিজের সামর্থ্য অনুযায়ী টাকা লিখুন। বর্তমান বকেয়ার বেশি দেওয়া যাবে না (সর্বোচ্চ ${money(currentLoan.remaining)})।`;
            return;
        }
        partialAmount.readOnly = true;
        const months = paymentPlan.value === 'two_months' ? 2 : 1;
        const amount = Math.min(currentLoan.monthly_installment * months, currentLoan.remaining);
        partialAmount.value = amount.toFixed(2);
        amountHelp.textContent = `নির্বাচিত কিস্তির পরিমাণ স্বয়ংক্রিয়ভাবে বসেছে: ${money(amount)}।`;
    };
    const selectLoan = loan => {
        currentLoan = loan;
        loanId.value = loan.id;
        borrowerName.value = loan.name;
        borrowerPhone.value = loan.phone;
        results.value = String(loan.id);
        loanSearch.value = `${loan.loan_id} — ${loan.name}`;
        closeSuggestions();
        selectedLoan.innerHTML = `<div><span>ঋণগ্রহীতা</span><strong>${escapeHtml(loan.name)}</strong></div><div><span>মূল লোন</span><strong>${money(loan.principal)}</strong></div><div><span>মোট পরিশোধযোগ্য</span><strong>${money(loan.total_payable)}</strong></div><div><span>এ পর্যন্ত জমা</span><strong>${money(loan.paid)}</strong></div><div class="loan-summary-due"><span>বর্তমান বকেয়া</span><strong>${money(loan.remaining)}</strong></div>`;
        selectedLoan.hidden = false;
        details.hidden = false;
        submitButton.disabled = false;
        submitHelp.hidden = true;
        updateAmount();
        message.textContent = 'লোন নির্বাচন হয়েছে। কিস্তির তথ্য দিয়ে অনুরোধ পাঠান।';
        message.className = 'field-help search-message success';
        selectedLoan.scrollIntoView({behavior:'smooth', block:'nearest'});
    };

    loanSearch.addEventListener('input', () => {
        clearTimeout(searchTimer);
        if (activeSearch) activeSearch.abort();
        clearSelection();
        resetResults();
        closeSuggestions();
        const query = loanSearch.value.trim();
        if (query.length < 2) {
            message.textContent = 'কমপক্ষে ২টি অক্ষর লিখুন।';
            message.className = 'field-help search-message';
            return;
        }
        message.textContent = 'লোন খোঁজা হচ্ছে…';
        searchTimer = setTimeout(async () => {
            activeSearch = new AbortController();
            try {
                const params = new URLSearchParams({q: query});
                const response = await fetch(`{{ route('public-loan-payments.search') }}?${params}`, {headers:{Accept:'application/json'}, signal:activeSearch.signal});
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || Object.values(data.errors || {})[0]?.[0] || 'তথ্য যাচাই করা যায়নি।');
                if (!data.loans.length) {
                    message.textContent = 'এই নামে, নম্বরে বা লোন আইডিতে বকেয়া লোন পাওয়া যায়নি।';
                    message.className = 'field-help search-message error';
                    return;
                }
                data.loans.forEach(loan => {
                    const option = new Option(`${loan.loan_id} — ${loan.name} — বাকি ${money(loan.remaining)}`, String(loan.id));
                    option.dataset.loan = JSON.stringify(loan);
                    results.add(option);
                    const suggestion = document.createElement('button');
                    suggestion.type = 'button';
                    suggestion.className = 'loan-suggestion';
                    suggestion.setAttribute('role', 'option');
                    suggestion.innerHTML = `<span><b>${escapeHtml(loan.name)}</b><small>${escapeHtml(loan.loan_id)} · ${loan.borrower_type === 'member' ? 'সদস্য' : 'বহিরাগত'}</small></span><strong>বাকি ${money(loan.remaining)}</strong>`;
                    suggestion.addEventListener('click', () => selectLoan(loan));
                    suggestions.append(suggestion);
                });
                suggestions.hidden = false;
                loanSearch.setAttribute('aria-expanded', 'true');
                message.textContent = `${data.loans.length}টি লোন পাওয়া গেছে। নামটিতে চাপ দিয়ে নির্বাচন করুন, অথবা নিচের তালিকা ব্যবহার করুন।`;
                message.className = 'field-help search-message success';
            } catch (error) {
                if (error.name !== 'AbortError') {
                    message.textContent = error.message;
                    message.className = 'field-help search-message error';
                }
            }
        }, 250);
    });
    results.addEventListener('change', () => {
        const option = results.selectedOptions[0];
        if (!option?.dataset.loan) { clearSelection(); return; }
        selectLoan(JSON.parse(option.dataset.loan));
    });
    document.addEventListener('click', event => {
        if (!suggestions.contains(event.target) && event.target !== loanSearch) closeSuggestions();
    });
    paymentPlan.addEventListener('change', updateAmount);
    partialAmount.addEventListener('input', () => {
        if (currentLoan && Number(partialAmount.value) > Number(currentLoan.remaining)) {
            partialAmount.setCustomValidity('জমার পরিমাণ বর্তমান বকেয়ার চেয়ে বেশি হতে পারবে না।');
        } else {
            partialAmount.setCustomValidity('');
        }
    });
    let paymentSubmitting = false;
    const submitPaymentButton = document.getElementById('submitPayment');
    document.getElementById('publicPaymentForm').addEventListener('submit', event => {
        if (!loanId.value || !borrowerName.value || !borrowerPhone.value) {
            event.preventDefault();
            message.textContent = 'আগে সার্চ করে তালিকা থেকে আপনার লোন নির্বাচন করুন।';
            message.className = 'field-help search-message error';
            loanSearch.focus();
            return;
        }
        if (paymentSubmitting) { event.preventDefault(); return; }
        paymentSubmitting = true;
        if (submitPaymentButton) {
            submitPaymentButton.disabled = true;
            submitPaymentButton.dataset.originalLabel = submitPaymentButton.innerHTML;
            submitPaymentButton.innerHTML = '<span aria-hidden="true">⏳</span> পাঠানো হচ্ছে…';
        }
    });
    const infoModal = document.getElementById('collectionInfoModal');
    const infoTriggers = [...document.querySelectorAll('[data-collection-info]')];
    let lastInfoTrigger = null;
    const openInfo = trigger => {
        if (!infoModal) return;
        lastInfoTrigger = trigger || null;
        infoModal.hidden = false;
        document.body.style.overflow = 'hidden';
        const closeButton = infoModal.querySelector('.collection-modal-close');
        if (closeButton) closeButton.focus();
    };
    const closeInfo = () => {
        if (!infoModal || infoModal.hidden) return;
        infoModal.hidden = true;
        document.body.style.overflow = '';
        if (lastInfoTrigger) lastInfoTrigger.focus();
    };
    infoTriggers.forEach(trigger => trigger.addEventListener('click', () => openInfo(trigger)));
    if (infoModal) {
        infoModal.querySelectorAll('[data-close-collection-info]').forEach(element => element.addEventListener('click', closeInfo));
        document.addEventListener('keydown', event => { if (event.key === 'Escape') closeInfo(); });
    }

    const copyText = async text => {
        if (window.isSecureContext && navigator.clipboard && navigator.clipboard.writeText) {
            try {
                await navigator.clipboard.writeText(text);
                return true;
            } catch (error) {
                // Permission denied or unfocused document: fall back to execCommand.
            }
        }
        const area = document.createElement('textarea');
        area.value = text;
        area.setAttribute('readonly', '');
        area.style.cssText = 'position:fixed;top:0;left:0;width:1px;height:1px;padding:0;border:0;opacity:0;';
        document.body.appendChild(area);
        const selection = document.getSelection();
        const previousRange = selection && selection.rangeCount ? selection.getRangeAt(0) : null;
        area.focus();
        area.select();
        area.setSelectionRange(0, text.length);
        let copied = false;
        try {
            copied = document.execCommand('copy');
        } catch (error) {
            copied = false;
        }
        area.remove();
        if (previousRange && selection) {
            selection.removeAllRanges();
            selection.addRange(previousRange);
        }
        if (!copied) throw new Error('copy failed');
        return true;
    };
    document.querySelectorAll('[data-copy]').forEach(button => {
        button.addEventListener('click', async () => {
            const original = button.textContent;
            try {
                await copyText(button.dataset.copy || '');
                button.textContent = 'কপি হয়েছে ✓';
            } catch (error) {
                // Last resort: select the number so the user can press Ctrl+C.
                const code = button.parentElement.querySelector('code');
                if (code) {
                    const range = document.createRange();
                    range.selectNodeContents(code);
                    const selection = window.getSelection();
                    selection.removeAllRanges();
                    selection.addRange(range);
                }
                button.textContent = 'সিলেক্ট হয়েছে — Ctrl+C';
            }
            setTimeout(() => { button.textContent = original; }, 2400);
        });
    });

    const paymentMethodFields = [...document.querySelectorAll('input[name="payment_method"]')];
    const paymentDestination = document.getElementById('paymentDestination');
    const destinationPanels = [...document.querySelectorAll('[data-pay-panel]')];
    const selectedPaymentMethod = () => (paymentMethodFields.find(field => field.checked) || {}).value || '';
    const syncPaymentDestination = () => {
        const method = selectedPaymentMethod();
        destinationPanels.forEach(panel => { panel.hidden = panel.dataset.payPanel !== method; });
        if (paymentDestination) paymentDestination.hidden = !method;
    };
    paymentMethodFields.forEach(field => field.addEventListener('change', syncPaymentDestination));
    syncPaymentDestination();

    clearSelection();
})();
</script>
</body></html>
