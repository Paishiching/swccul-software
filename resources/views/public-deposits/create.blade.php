<!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>সদস্য জমার অনুরোধ</title><link rel="stylesheet" href="{{ asset('resources/css/pages/public/public-member-deposit.css') }}"><style>
    .deposit-shell{width:min(100% - 28px,980px);margin:22px auto 36px}
    .deposit-brand{gap:13px;padding:14px 17px;border-color:#dde6f2;border-radius:16px;margin-bottom:14px;box-shadow:0 6px 20px rgba(23,32,51,.04);flex-wrap:wrap}
    .deposit-brand img{width:48px;height:48px;border-radius:11px;padding:3px}
    .deposit-brand .brand-block{display:grid;gap:3px;flex:1;min-width:190px}
    .deposit-brand strong{font-size:13px;line-height:1.45}
    .deposit-brand span{font-size:10px}
    .deposit-brand .brand-actions{display:flex;align-items:center;gap:7px;flex:0 0 auto;flex-wrap:wrap}
    .brand-login{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:8px 12px;border:1px solid #d5dfeb;border-radius:9px;color:#245b9d;font-size:11px;font-weight:700;text-decoration:none;white-space:nowrap;transition:background .15s,border-color .15s}
    .brand-login:hover{background:#f2f7ff;border-color:#bcd2ec}
    .deposit-brand .close-public-page{min-height:36px;padding:8px 11px;font-size:11px}
    .form-alert{padding:11px 13px;margin-bottom:12px;border-radius:11px;font-size:11px;box-shadow:0 4px 12px rgba(180,35,24,.05)}
    .deposit-form{display:grid;gap:13px;overflow:visible;background:transparent;border:0;border-radius:0;box-shadow:none}
    .form-section{padding:18px 20px;background:#fff;border:1px solid #dfe6ef;border-radius:16px;border-bottom:0;box-shadow:0 6px 20px rgba(23,32,51,.035)}
    .section-heading{gap:10px;margin-bottom:15px;align-items:flex-start}
    .section-heading>span{flex:0 0 32px;width:32px;height:32px;border-radius:10px;background:linear-gradient(135deg,#1264d8,#3f8ef0);color:#fff;font-size:13px;box-shadow:0 5px 12px rgba(18,100,216,.2)}
    .section-heading .heading-main{flex:1;min-width:0}
    .section-heading h2{font-size:15px;line-height:1.35}
    .section-heading p{margin-top:3px;font-size:10.5px;line-height:1.55;color:#8490a0}
    .head-info-link{display:inline-flex;align-items:center;gap:4px;margin-left:5px;padding:3px 8px;border:1px solid #cfe0f7;border-radius:7px;background:#f2f8ff;color:#1264d8;font:inherit;font-size:9.5px;font-weight:700;line-height:1.3;cursor:pointer;vertical-align:middle;transition:background .15s}
    .head-info-link:hover{background:#e0efff}
    .field-grid{gap:12px 15px}
    .field-grid label{font-size:11.5px;line-height:1.45;gap:6px}
    .field-grid input,.field-grid select,.field-grid textarea{min-height:43px;padding:9px 11px;border-color:#d7e0eb;border-radius:10px;background:#fcfdff;font-size:12.5px;transition:border-color .15s,box-shadow .15s,background .15s}
    .field-grid input:focus,.field-grid select:focus,.field-grid textarea:focus{border-color:#3980dd;background:#fff;box-shadow:0 0 0 3px #dceaff}
    .field-grid input[readonly]{background:#f5f8fc;color:#64748b}
    .field-grid .field-label{display:block;margin-bottom:7px;color:#445064;font-size:11.5px;font-weight:700;line-height:1.45}
    .field-grid .field-label em{color:#dc2626;font-style:normal}
    .field-grid .field-error{display:block;margin-top:5px;color:#c62828;font-size:10px;font-weight:700}
    .field-grid .field-hint{font-size:9.5px;line-height:1.55;color:#7a8798}
    .pair-row{grid-column:1/-1;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 15px;align-items:start}
    .pair-row>label{min-width:0}
    .field-grid .file-input{font-size:10px;padding:8px 8px;min-height:40px;line-height:1.3}
    .field-grid .file-input::file-selector-button{margin-right:6px;padding:4px 7px;border:1px solid #d5dfeb;border-radius:7px;background:#f4f8fd;color:#245b9d;font:inherit;font-size:9.5px;font-weight:700;cursor:pointer}
    .payment-choice-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(58px,1fr));gap:6px}
    .field-grid .pay-choice{position:relative;display:block;font-weight:400}
    .pay-choice input{position:absolute;opacity:0;width:1px;height:1px;min-height:0;padding:0}
    .pay-choice-box{position:relative;display:flex;align-items:center;justify-content:center;padding:8px 5px;border:1px solid #dbe5f1;border-radius:9px;background:#fff;cursor:pointer;transition:border-color .15s,background .15s,box-shadow .15s}
    .pay-choice-name{color:#334155;font-size:10.5px;font-weight:800;line-height:1.3;text-align:center;white-space:nowrap}
    .pay-choice-tick{position:absolute;top:2px;right:4px;display:none;color:#1264d8;font-size:8px;font-weight:900;line-height:1}
    .pay-choice input:checked + .pay-choice-box{border-color:#1264d8;background:#eef6ff;box-shadow:0 0 0 2px rgba(18,100,216,.12)}
    .pay-choice input:checked + .pay-choice-box .pay-choice-name{color:#1264d8}
    .pay-choice input:checked + .pay-choice-box .pay-choice-tick{display:block}
    .pay-choice input:focus-visible + .pay-choice-box{box-shadow:0 0 0 3px rgba(18,100,216,.24)}
    .payment-destination{grid-column:1/-1;display:none;margin-top:2px;padding:10px 12px;border:1px solid #cfe0f7;border-radius:10px;background:linear-gradient(135deg,#f7fbff,#fff);box-shadow:0 2px 8px rgba(18,100,216,.05)}
    .payment-destination.is-open{display:block}
    .destination-panel{display:none;gap:5px}
    .destination-panel.is-open{display:grid}
    .destination-head{display:flex;align-items:center;gap:6px;color:#14284a;font-size:10.5px;font-weight:800}
    .destination-head i{width:7px;height:7px;border-radius:50%;background:#e2136e}
    .destination-panel[data-pay-panel=nagad] .destination-head i{background:#f58220}
    .destination-panel[data-pay-panel=bank] .destination-head i{background:#16803a}
    .destination-panel[data-pay-panel=cash] .destination-head i{background:#1264d8}
    .destination-value{display:flex;align-items:center;flex-wrap:wrap;gap:7px}
    .destination-value code{padding:4px 8px;border:1px solid #dbe5f1;border-radius:7px;background:#fff;color:#14284a;font-family:inherit;font-size:14px;font-weight:800;letter-spacing:.02em}
    .destination-copy{padding:4px 8px;border:1px solid #cfe0f7;border-radius:7px;background:#fff;color:#1264d8;font:inherit;font-size:9px;font-weight:700;cursor:pointer;transition:background .15s}
    .destination-copy:hover{background:#eef6ff}
    .destination-note{margin:0;color:#7a8798;font-size:9.5px;line-height:1.55}
    .destination-bank{display:grid;gap:2px;color:#64748b;font-size:9.5px;line-height:1.5}
    .destination-bank div{display:flex;justify-content:space-between;gap:8px}
    .destination-bank strong{color:#172033;text-align:right}
    .form-foot{align-items:center;gap:14px;padding:14px 17px;background:#fff;border:1px solid #dfe6ef;border-radius:16px;box-shadow:0 6px 20px rgba(23,32,51,.035)}
    .form-foot>span{max-width:560px;color:#738095;font-size:10.5px;line-height:1.65}
    .form-foot>span b{color:#334155}
    .form-foot button{min-height:44px;padding:11px 20px;border-radius:10px;background:linear-gradient(135deg,#1264d8,#2f81f7);font-size:12px;box-shadow:0 8px 18px rgba(18,100,216,.22);transition:transform .15s,box-shadow .15s,background .15s}
    .form-foot button:hover{background:linear-gradient(135deg,#0e55bb,#1f6fe0);box-shadow:0 10px 22px rgba(18,100,216,.28)}
    .form-foot button b{font-size:15px;line-height:1}
    .deposit-footer{padding:18px 0 2px;font-size:9.5px}
    /* নির্দেশনা পপআপ */
    .guide-modal{position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:14px}
    .guide-modal[hidden]{display:none!important}
    .guide-backdrop{position:absolute;inset:0;background:rgba(15,23,42,.55);backdrop-filter:blur(3px)}
    .guide-dialog{position:relative;width:min(100%,580px);max-height:min(88vh,700px);overflow:auto;background:#fff;border-radius:18px;box-shadow:0 24px 60px rgba(15,23,42,.35)}
    .guide-head{position:sticky;top:0;z-index:2;display:flex;align-items:flex-start;gap:12px;padding:17px 19px;background:linear-gradient(120deg,#edf5ff,#fff 65%);border-bottom:1px solid #e2ebf5}
    .guide-icon{display:grid;place-items:center;flex:0 0 46px;width:46px;height:46px;border-radius:14px;background:linear-gradient(135deg,#1264d8,#3f8ef0);color:#fff;font-size:22px;box-shadow:0 8px 18px rgba(18,100,216,.24)}
    .guide-head>div{flex:1;min-width:0}
    .guide-eyebrow{display:block;color:#1264d8;font-size:8.5px;font-weight:800;letter-spacing:.07em;text-transform:uppercase}
    .guide-head h2{margin:2px 0 3px;font-size:19px;line-height:1.3;color:#172033}
    .guide-head p{margin:0;color:#6b7788;font-size:10.5px;line-height:1.6}
    .guide-close{flex:0 0 auto;display:grid;place-items:center;width:30px;height:30px;border:1px solid #d5dfeb;border-radius:9px;background:#fff;color:#64748b;font-size:13px;font-weight:700;cursor:pointer}
    .guide-close:hover{background:#f4f8fd;color:#172033}
    .guide-body{padding:15px 19px 16px;display:grid;gap:12px}
    .flow-strip{display:flex;flex-wrap:wrap;gap:5px}
    .flow-chip{display:inline-flex;align-items:center;gap:5px;padding:4px 8px;border:1px solid #d9e6f7;border-radius:999px;background:#fff;color:#475569;font-size:9px;font-weight:700}
    .flow-chip b{display:grid;place-items:center;width:14px;height:14px;border-radius:50%;background:#e8f1ff;color:#1264d8;font-size:8px;font-weight:800}
    .guide-section{padding:11px 12px;border:1px solid #e2ebf5;border-radius:11px;background:#fafcff}
    .guide-section h3{display:flex;align-items:center;gap:7px;margin:0 0 7px;font-size:11.5px;color:#172033}
    .guide-section h3 span{display:grid;place-items:center;width:19px;height:19px;border-radius:6px;background:#e8f1ff;color:#1264d8;font-size:9px;font-weight:800}
    .guide-section ol,.guide-section ul{margin:0;padding-left:15px;color:#5b6779;font-size:10px;line-height:1.7}
    .guide-section li{margin:2px 0}
    .guide-section li strong{color:#334155}
    .guide-pay-list{display:grid;gap:5px}
    .guide-pay-row{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:7px 9px;border:1px solid #dbe5f1;border-radius:8px;background:#fff;font-size:10px}
    .guide-pay-row b{color:#7a3d55;font-size:10px}
    .guide-pay-row.nagad b{color:#8a5b12}
    .guide-pay-row.bank b{color:#17613a}
    .guide-pay-row strong{color:#172033;font-size:12px;letter-spacing:.02em}
    .guide-pay-row small{color:#8490a0;font-size:8.5px}
    .guide-bank-lines{display:grid;gap:1px;color:#64748b;font-size:8.5px;line-height:1.5;text-align:right}
    .guide-section.warning{border-color:#f3dcbb;background:#fffaf2}
    .guide-section.warning h3 span{background:#fdf0dc;color:#b46a12}
    .guide-section.warning ul{color:#7b5a24}
    .guide-foot{position:sticky;bottom:0;z-index:2;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:12px 19px;background:#fff;border-top:1px solid #e2ebf5}
    .guide-login{padding:8px 11px;border:1px solid #d5dfeb;border-radius:8px;color:#245b9d;font-size:10px;font-weight:700;text-decoration:none;white-space:nowrap}
    .guide-login:hover{background:#f2f7ff}
    .guide-done{padding:9px 14px;border:0;border-radius:9px;background:linear-gradient(135deg,#1264d8,#2f81f7);color:#fff;font:inherit;font-size:10.5px;font-weight:700;cursor:pointer;box-shadow:0 6px 14px rgba(18,100,216,.2)}
    .guide-done:hover{background:linear-gradient(135deg,#0e55bb,#1f6fe0)}
    @media(max-width:640px){
        .deposit-shell{width:calc(100% - 20px);margin:12px auto 24px}
        .deposit-brand{padding:11px;gap:9px}
        .deposit-brand img{width:42px;height:42px}
        .deposit-brand .brand-actions{width:100%;justify-content:flex-end}
        .brand-login{min-height:33px;padding:7px 9px;font-size:10px}
        .deposit-brand .close-public-page{min-height:33px;padding:7px 9px;font-size:10px}
        .form-section{padding:14px 12px;border-radius:14px}
        .section-heading>span{flex-basis:29px;width:29px;height:29px}
        .section-heading h2{font-size:14px}
        .section-heading p{font-size:9.5px}
        .head-info-link{font-size:9px;padding:2px 6px}
        .field-grid{gap:11px}
        .pair-row{gap:8px;grid-template-columns:repeat(2,minmax(0,1fr))}
        .pair-row label{font-size:10px;gap:5px}
        .pair-row input,.pair-row select{min-height:40px;padding:8px 8px;font-size:11.5px;border-radius:9px}
        .pair-row .field-grid .file-input{font-size:9px;padding:6px}
        .field-grid .file-input{font-size:9px;padding:6px}
        .field-grid .file-input::file-selector-button{padding:3px 5px;font-size:8.5px;margin-right:4px}
        .payment-choice-grid{gap:5px}
        .pay-choice-box{padding:7px 3px}
        .pay-choice-name{font-size:9.5px}
        .form-foot{flex-direction:column;align-items:stretch;padding:13px;border-radius:14px}
        .form-foot>span{max-width:none}
        .form-foot button{width:100%}
        .guide-modal{padding:8px}
        .guide-dialog{max-height:92vh;border-radius:15px}
        .guide-head{padding:13px 14px;gap:10px}
        .guide-icon{flex-basis:40px;width:40px;height:40px;font-size:19px;border-radius:12px}
        .guide-head h2{font-size:16px}
        .guide-body{padding:12px 13px}
        .guide-foot{padding:10px 13px}
        .guide-done{width:100%;text-align:center}
    }
</style></head><body>
<main class="deposit-shell">
    <header class="deposit-brand">
        <img src="{{ $logo }}" alt="সমিতির লোগো">
        <div class="brand-block"><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span></div>
        <div class="brand-actions">
            <a class="brand-login" href="{{ route('member.login') }}">সদস্য লগইন</a>
            <button class="close-public-page" type="button" onclick="leaveDepositPage()" aria-label="পেজ বন্ধ করুন">× <span>বন্ধ করুন</span></button>
        </div>
    </header>

    @if($errors->any())<div class="form-alert">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('public-deposits.store') }}" enctype="multipart/form-data" class="deposit-form">
        @csrf<input class="honeypot" name="website" tabindex="-1" autocomplete="off">

        <section class="form-section">
            <div class="section-heading">
                <span>১</span>
                <div class="heading-main">
                    <h2>সদস্যের তথ্য</h2>
                    <p>নিবন্ধিত সদস্য খুঁজে নির্বাচন করুন <button type="button" class="head-info-link" data-guide-open>ⓘ নির্দেশনা</button></p>
                </div>
            </div>
            <div class="field-grid">
                <label class="wide member-picker-label">সদস্য খুঁজুন <em>*</em><input id="memberSearch" type="search" autocomplete="off" placeholder="সদস্যের নাম বা আইডি লিখে খুঁজুন" aria-controls="memberResults" aria-expanded="false"><div id="memberResults" class="member-results" role="listbox" hidden></div><small id="memberSearchHint" class="field-hint">নাম বা সদস্য আইডি লিখে তালিকা থেকে নির্বাচন করুন; ফোন নম্বর স্বয়ংক্রিয়ভাবে যুক্ত হবে।</small></label>
                <input type="hidden" name="member_id" id="memberId" value="{{ old('member_id') }}">
                <div class="pair-row">
                    <label>নির্বাচিত সদস্যের আইডি<select id="selectedMember" required><option value="">সদস্য নির্বাচন করুন</option></select>@error('member_id')<small>{{ $message }}</small>@enderror</label>
                    <label>রেজিস্টার্ড মোবাইল নম্বর<input name="phone" id="memberPhone" value="{{ old('phone') }}" readonly required type="tel" placeholder="সদস্য নির্বাচন করলে বসবে">@error('phone')<small>{{ $message }}</small>@enderror</label>
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="section-heading">
                <span>২</span>
                <div class="heading-main">
                    <h2>জমার তথ্য</h2>
                    <p>জমার খাত, পরিমাণ ও পেমেন্টের বিবরণ দিন</p>
                </div>
            </div>
            <div class="field-grid">
                <div class="pair-row">
                    <label>জমার খাত <em>*</em><select name="deposit_type" required><option value="">জমার খাত বেছে নিন</option><option value="share" @selected(old('deposit_type') === 'share')>শেয়ার জমা</option><option value="savings" @selected(old('deposit_type') === 'savings')>সঞ্চয় জমা</option></select>@error('deposit_type')<small>{{ $message }}</small>@enderror</label>
                    <label>জমার পরিমাণ (৳) <em>*</em><input name="amount" type="number" min="100" max="100000000" step="0.01" value="{{ old('amount') }}" required placeholder="সর্বনিম্ন ১০০ টাকা">@error('amount')<small>{{ $message }}</small>@enderror</label>
                </div>

                <div class="wide">
                    <span class="field-label">টাকা জমার মাধ্যম <em>*</em></span>
                    <div class="payment-choice-grid" role="radiogroup" aria-label="টাকা জমার মাধ্যম">
                        <label class="pay-choice"><input type="radio" name="payment_method" value="cash" required @checked(old('payment_method') === 'cash')><span class="pay-choice-box"><span class="pay-choice-name">নগদ</span><span class="pay-choice-tick" aria-hidden="true">✓</span></span></label>
                        <label class="pay-choice"><input type="radio" name="payment_method" value="bkash" @checked(old('payment_method') === 'bkash')><span class="pay-choice-box"><span class="pay-choice-name">bKash</span><span class="pay-choice-tick" aria-hidden="true">✓</span></span></label>
                        <label class="pay-choice"><input type="radio" name="payment_method" value="nagad" @checked(old('payment_method') === 'nagad')><span class="pay-choice-box"><span class="pay-choice-name">Nagad</span><span class="pay-choice-tick" aria-hidden="true">✓</span></span></label>
                        @if($payment['bank_enabled'])
                        <label class="pay-choice"><input type="radio" name="payment_method" value="bank" @checked(old('payment_method') === 'bank')><span class="pay-choice-box"><span class="pay-choice-name">ব্যাংক</span><span class="pay-choice-tick" aria-hidden="true">✓</span></span></label>
                        @endif
                    </div>
                    @error('payment_method')<small class="field-error">{{ $message }}</small>@enderror

                    <div class="payment-destination" id="paymentDestination" aria-live="polite">
                        <div class="destination-panel" data-pay-panel="cash">
                            <div class="destination-head"><i aria-hidden="true"></i> অফিসে নগদ জমা</div>
                            <p class="destination-note">সোসাইটির অফিসে সরাসরি টাকা জমা দিয়ে রসিদ সংগ্রহ করুন।</p>
                        </div>
                        <div class="destination-panel" data-pay-panel="bkash">
                            <div class="destination-head"><i aria-hidden="true"></i> bKash নম্বরে টাকা পাঠান</div>
                            <div class="destination-value"><code>{{ $payment['bkash'] }}</code><button type="button" class="destination-copy" data-copy="{{ $payment['bkash'] }}">কপি করুন</button></div>
                            <p class="destination-note">Send Money করে টাকা পাঠিয়ে ট্রানজেকশন আইডি সংরক্ষণ করুন।</p>
                        </div>
                        <div class="destination-panel" data-pay-panel="nagad">
                            <div class="destination-head"><i aria-hidden="true"></i> Nagad নম্বরে টাকা পাঠান</div>
                            <div class="destination-value"><code>{{ $payment['nagad'] }}</code><button type="button" class="destination-copy" data-copy="{{ $payment['nagad'] }}">কপি করুন</button></div>
                            <p class="destination-note">Send Money করে টাকা পাঠিয়ে ট্রানজেকশন আইডি সংরক্ষণ করুন।</p>
                        </div>
                        @if($payment['bank_enabled'])
                        <div class="destination-panel" data-pay-panel="bank">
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
                </div>

                <div class="pair-row">
                    <label>যে নম্বর / অ্যাকাউন্ট থেকে পাঠিয়েছেন<input name="sender_number" value="{{ old('sender_number') }}" maxlength="30" placeholder="মোবাইল বা অ্যাকাউন্ট নম্বর"></label>
                    <label>লেনদেন নম্বর / TxnID<input name="reference" value="{{ old('reference') }}" maxlength="100" placeholder="ডিজিটাল পেমেন্ট হলে লিখুন">@error('reference')<small>{{ $message }}</small>@enderror</label>
                </div>
                <div class="pair-row">
                    <label>জমার তারিখ <em>*</em><input name="transaction_date" type="date" value="{{ old('transaction_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>@error('transaction_date')<small>{{ $message }}</small>@enderror</label>
                    <label>পেমেন্টের প্রমাণের ছবি <span>(ঐচ্ছিক)</span><input class="file-input" type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp">@error('payment_proof')<small>{{ $message }}</small>@enderror</label>
                </div>
                <label class="wide">অতিরিক্ত মন্তব্য<textarea name="note" rows="2" maxlength="255" placeholder="প্রয়োজন হলে লিখুন">{{ old('note') }}</textarea></label>
            </div>
        </section>

        <div class="form-foot">
            <span><b>মনে রাখুন:</b> সদস্য আইডি ও রেজিস্টার্ড ফোন না মিললে অনুরোধ গ্রহণ হবে না। অনুরোধ পাঠালে নম্বরযুক্ত রসিদ তৈরি হবে—প্রিন্ট বা সংরক্ষণ করুন।</span>
            <button type="submit">জমার অনুরোধ পাঠান <b>→</b></button>
        </div>
    </form>

    <footer class="deposit-footer">© সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ · নিরাপদ সদস্য সেবা</footer>
</main>

<div class="guide-modal" id="depositGuideModal" role="dialog" aria-modal="true" aria-labelledby="depositGuideTitle" hidden>
    <div class="guide-backdrop" data-guide-close></div>
    <div class="guide-dialog" role="document">
        <div class="guide-head">
            <span class="guide-icon" aria-hidden="true">৳</span>
            <div>
                <span class="guide-eyebrow">সদস্য সেবা · অনলাইন জমা</span>
                <h2 id="depositGuideTitle">সদস্য জমার অনুরোধ</h2>
                <p>সদস্য আইডি ও রেজিস্টার্ড ফোন নম্বর দিয়ে জমার তথ্য পাঠান। কমিটি যাচাই ও অনুমোদন করলে টাকা সদস্যের হিসাবে যোগ হবে।</p>
            </div>
            <button type="button" class="guide-close" data-guide-close aria-label="বন্ধ করুন">✕</button>
        </div>
        <div class="guide-body">
            <div class="flow-strip" aria-label="জমা দেওয়ার ধাপ">
                <span class="flow-chip"><b>১</b> সদস্য যাচাই</span>
                <span class="flow-chip"><b>২</b> জমার তথ্য</span>
                <span class="flow-chip"><b>৩</b> পেমেন্ট সম্পন্ন</span>
                <span class="flow-chip"><b>৪</b> অনুরোধ জমা</span>
            </div>
            <section class="guide-section">
                <h3><span>১</span> যেভাবে অনুরোধ পাঠাবেন</h3>
                <ol>
                    <li><strong>সদস্য শনাক্ত করুন:</strong> সদস্যের নাম বা আইডি লিখে তালিকা থেকে নিবন্ধিত সদস্য নির্বাচন করুন।</li>
                    <li><strong>জমার বিবরণ দিন:</strong> জমার খাত (শেয়ার/সঞ্চয়), পরিমাণ ও জমার তারিখ নির্ভুলভাবে লিখুন।</li>
                    <li><strong>পেমেন্ট সম্পন্ন করুন:</strong> পছন্দের মাধ্যম বেছে নম্বর/অ্যাকাউন্ট কপি করে টাকা পাঠান; প্রেরকের নম্বর ও লেনদেন আইডি সংরক্ষণ করুন।</li>
                    <li><strong>অনুরোধ জমা দিন:</strong> তথ্য যাচাই করে “জমার অনুরোধ পাঠান” চাপুন এবং নম্বরযুক্ত রসিদ সংরক্ষণ করুন।</li>
                </ol>
            </section>
            <section class="guide-section">
                <h3><span>২</span> টাকা পাঠানোর ঠিকানা</h3>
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
                <h3><span>৩</span> যাচাই ও অনুমোদন</h3>
                <ul>
                    <li>কমিটি জমার অনুরোধ যাচাই করে অনুমোদন দেবে।</li>
                    <li>অনুমোদনের পরই টাকা সদস্যের হিসাবে যোগ হবে।</li>
                    <li>রসিদ নম্বর দিয়ে জমার অবস্থা যাচাই করা যাবে।</li>
                </ul>
            </section>
            <section class="guide-section warning">
                <h3><span>৪</span> সতর্কতা</h3>
                <ul>
                    <li>টাকা পাঠানোর আগে নম্বর ও পরিমাণ ভালো করে মিলিয়ে নিন।</li>
                    <li>ভুল নম্বরে পাঠানো টাকার দায় সমিতি বহন করে না।</li>
                    <li>একই লেনদেন নম্বর দিয়ে একাধিকবার অনুরোধ পাঠানো যাবে না।</li>
                </ul>
            </section>
        </div>
        <div class="guide-foot">
            <a class="guide-login" href="{{ route('member.login') }}">↪ সদস্য লগইন</a>
            <button type="button" class="guide-done" data-guide-close>বুঝেছি, শুরু করি →</button>
        </div>
    </div>
</div>

<script>
function leaveDepositPage() {
    window.close();
    window.setTimeout(() => {
        if (!window.closed) window.location.href = @json(route('member.login'));
    }, 120);
}

(() => {
    const search = document.getElementById('memberSearch');
    const results = document.getElementById('memberResults');
    const hiddenId = document.getElementById('memberId');
    const selected = document.getElementById('selectedMember');
    const phone = document.getElementById('memberPhone');
    const hint = document.getElementById('memberSearchHint');
    const memberList = new Map();
    let timer;
    let controller;

    const clearSelection = () => {
        hiddenId.value = '';
        selected.value = '';
        phone.value = '';
    };
    const closeResults = () => {
        results.hidden = true;
        search.setAttribute('aria-expanded', 'false');
    };
    const chooseMember = member => {
        hiddenId.value = member.member_id;
        memberList.set(member.member_id, member);
        addMemberOption(member);
        selected.value = member.member_id;
        phone.value = member.phone || '';
        search.value = `${member.member_id} — ${member.name}`;
        hint.textContent = 'সদস্য যাচাই সম্পন্ন — নিবন্ধিত নম্বর স্বয়ংক্রিয়ভাবে যুক্ত হয়েছে।';
        hint.classList.remove('field-error');
        closeResults();
    };
    function addMemberOption(member) {
        if (!selected.querySelector(`option[value="${CSS.escape(member.member_id)}"]`)) {
            const option = document.createElement('option');
            option.value = member.member_id;
            option.textContent = member.member_id;
            selected.append(option);
        }
    }
    const renderResults = members => {
        results.replaceChildren();
        if (!members.length) {
            const empty = document.createElement('div');
            empty.className = 'member-empty';
            empty.textContent = 'এই নামে বা আইডিতে সক্রিয় নিবন্ধিত সদস্য পাওয়া যায়নি।';
            results.append(empty);
            return;
        }
        members.forEach(member => {
            memberList.set(member.member_id, member);
            addMemberOption(member);
            const option = document.createElement('button');
            option.type = 'button';
            option.className = 'member-option';
            option.setAttribute('role', 'option');
            option.textContent = `${member.member_id} — ${member.name}`;
            option.addEventListener('click', () => chooseMember(member));
            results.append(option);
        });
    };
    const loadMembers = async (query = '') => {
        if (controller) controller.abort();
        controller = new AbortController();
        try {
            const response = await fetch(`{{ route('public-deposits.members') }}?q=${encodeURIComponent(query)}`, {
                headers: { Accept: 'application/json' }, signal: controller.signal
            });
            const data = await response.json();
            renderResults(data.members || []);
            results.hidden = false;
            search.setAttribute('aria-expanded', 'true');
        } catch (error) {
            if (error.name !== 'AbortError') hint.textContent = 'সদস্য খোঁজা যাচ্ছে না। আবার চেষ্টা করুন।';
        }
    };

    search.addEventListener('focus', () => { if (!results.children.length) loadMembers(); });
    search.addEventListener('click', () => {
        if (search.value.trim().length < 2 && !results.children.length) loadMembers();
    });

    selected.addEventListener('change', () => {
        const member = memberList.get(selected.value);
        if (member) chooseMember(member);
        else clearSelection();
    });

    search.addEventListener('input', () => {
        clearSelection();
        hint.textContent = 'নাম বা সদস্য আইডি লিখে তালিকা থেকে নির্বাচন করুন; ফোন নম্বর স্বয়ংক্রিয়ভাবে যুক্ত হবে।';
        hint.classList.remove('field-error');
        clearTimeout(timer);
        if (controller) controller.abort();
        const query = search.value.trim();
        if (query.length < 2) {
            closeResults();
            return;
        }
        timer = setTimeout(() => loadMembers(query), 250);
    });

    document.addEventListener('click', event => {
        if (!results.contains(event.target) && event.target !== search) closeResults();
    });

    /* পেমেন্ট মাধ্যম → নম্বর/অ্যাকাউন্ট দেখানো */
    const methodInputs = [...document.querySelectorAll('input[name="payment_method"]')];
    const destination = document.getElementById('paymentDestination');
    const syncDestination = () => {
        const active = methodInputs.find(input => input.checked);
        const panel = active ? destination.querySelector(`[data-pay-panel="${active.value}"]`) : null;
        destination.classList.toggle('is-open', !!panel);
        destination.querySelectorAll('.destination-panel').forEach(item => item.classList.toggle('is-open', item === panel));
    };
    methodInputs.forEach(input => input.addEventListener('change', syncDestination));
    syncDestination();

    /* কপি — clipboard না পারলে execCommand fallback */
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

    /* নির্দেশনা পপআপ */
    const guideModal = document.getElementById('depositGuideModal');
    let guideTrigger = null;
    const openGuide = trigger => {
        guideTrigger = trigger || null;
        guideModal.hidden = false;
        document.body.style.overflow = 'hidden';
        guideModal.querySelector('.guide-close')?.focus();
    };
    const closeGuide = () => {
        guideModal.hidden = true;
        document.body.style.overflow = '';
        if (guideTrigger) guideTrigger.focus();
        guideTrigger = null;
    };
    document.querySelectorAll('[data-guide-open]').forEach(trigger => trigger.addEventListener('click', () => openGuide(trigger)));
    if (guideModal) {
        guideModal.querySelectorAll('[data-guide-close]').forEach(element => element.addEventListener('click', closeGuide));
        document.addEventListener('keydown', event => { if (event.key === 'Escape' && !guideModal.hidden) closeGuide(); });
    }

    let depositSubmitting = false;
    const depositForm = document.querySelector('.deposit-form');
    depositForm.addEventListener('submit', event => {
        if (!hiddenId.value || !phone.value) {
            event.preventDefault();
            hint.textContent = 'অনুরোধ পাঠাতে তালিকা থেকে নিবন্ধিত সদস্য নির্বাচন করুন।';
            hint.classList.add('field-error');
            search.focus();
            return;
        }
        if (depositSubmitting) { event.preventDefault(); return; }
        depositSubmitting = true;
        const submitButton = depositForm.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.dataset.originalLabel = submitButton.innerHTML;
            submitButton.innerHTML = 'পাঠানো হচ্ছে… ⏳';
        }
    });
})();
</script>
</body></html>
