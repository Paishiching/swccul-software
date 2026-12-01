@extends('backend.master')

@section('title', 'সেটিংস')

@section('content')
    <div class="content">
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-settings-index.css') }}">
            <style>
                .payment-switch{display:flex;align-items:flex-start;gap:11px;margin:2px 0 16px;padding:13px 14px;border:1px solid var(--border);border-radius:var(--r);background:var(--bg3);cursor:pointer}
                .payment-switch input[type=checkbox]{position:absolute;opacity:0;width:1px;height:1px}
                .payment-switch-ui{position:relative;flex:0 0 42px;width:42px;height:24px;margin-top:1px;border-radius:999px;background:#b8c4d2;transition:background .18s}
                .payment-switch-ui::after{content:"";position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(15,31,51,.28);transition:transform .18s}
                .payment-switch input:checked + .payment-switch-ui{background:var(--blue)}
                .payment-switch input:checked + .payment-switch-ui::after{transform:translateX(18px)}
                .payment-switch input:focus-visible + .payment-switch-ui{box-shadow:0 0 0 3px rgba(47,129,247,.22)}
                .payment-switch-text{display:grid;gap:3px;min-width:0}
                .payment-switch-text strong{font-size:12px;color:var(--text)}
                .payment-switch-text small{font-size:10px;line-height:1.55;color:var(--text3)}
                .payment-bank-fields{transition:opacity .18s}
                .payment-bank-fields.is-off{opacity:.55}
            </style>

        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        <div class="page-header">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)">সেটিংস</h2>
                <p style="font-size:11px;color:var(--text3);margin-top:2px">সিস্টেমের সকল সেটিংস পরিচালনা করুন</p>
            </div>
        </div>

        {{-- Tab Navigation --}}
        <div class="tab-nav">
            <button class="tab-btn active" onclick="switchTab('general', this)">
                <i class="fas fa-cog"></i> সাধারণ
            </button>
            <button class="tab-btn" onclick="switchTab('logo', this)">
                <i class="fas fa-image"></i> লোগো
            </button>
            <button class="tab-btn" onclick="switchTab('sms', this)">
                <i class="fas fa-sms"></i> SMS
            </button>
            <button class="tab-btn" onclick="switchTab('email', this)">
                <i class="fas fa-envelope"></i> Email
            </button>
            <button class="tab-btn" onclick="switchTab('loan', this)">
                <i class="fas fa-hand-holding-usd"></i> ঋণ
            </button>
            <button class="tab-btn" onclick="switchTab('payment', this)">
                <i class="fas fa-wallet"></i> পেমেন্ট
            </button>
        </div>

        <form method="POST" action="{{ route('backend.settings.update') }}" enctype="multipart/form-data">
            @csrf

            {{-- General Settings --}}
            <div class="tab-pane active" id="tab-general">
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-building"></i>
                        <span>প্রতিষ্ঠানের তথ্য</span>
                    </div>
                    <div class="section-body">
                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">প্রতিষ্ঠানের নাম</label>
                                <input type="text" name="org_name" value="{{ \App\Models\Setting::get('org_name') }}"
                                       class="f-input" placeholder="যেমন: সমবায় সমিতি">
                            </div>
                            <div class="f-col">
                                <label class="f-label">ফোন নম্বর</label>
                                <input type="text" name="org_phone" value="{{ \App\Models\Setting::get('org_phone') }}"
                                       class="f-input" placeholder="01X-XXXXXXXX">
                            </div>
                        </div>
                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">ইমেইল</label>
                                <input type="email" name="org_email" value="{{ \App\Models\Setting::get('org_email') }}"
                                       class="f-input" placeholder="info@example.com">
                            </div>
                            <div class="f-col">
                                <label class="f-label">ওয়েবসাইট</label>
                                <input type="text" name="org_website" value="{{ \App\Models\Setting::get('org_website') }}"
                                       class="f-input" placeholder="https://example.com">
                            </div>
                        </div>
                        <div class="f-row" style="margin-bottom:0">
                            <div class="f-col full">
                                <label class="f-label">ঠিকানা</label>
                                <input type="text" name="org_address" value="{{ \App\Models\Setting::get('org_address') }}"
                                       class="f-input" placeholder="পূর্ণ ঠিকানা লিখুন">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-sliders-h"></i>
                        <span>সিস্টেম সেটিংস</span>
                    </div>
                    <div class="section-body">
                        <div class="f-row" style="margin-bottom:0">
                            <div class="f-col">
                                <label class="f-label">মুদ্রা</label>
                                <select name="currency" class="f-input f-select">
                                    <option value="BDT" {{ \App\Models\Setting::get('currency','BDT') === 'BDT' ? 'selected' : '' }}>BDT (৳)</option>
                                    <option value="USD" {{ \App\Models\Setting::get('currency') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                                </select>
                            </div>
                            <div class="f-col">
                                <label class="f-label">ডিফল্ট ভাষা</label>
                                <select name="default_lang" class="f-input f-select">
                                    <option value="bn" {{ \App\Models\Setting::get('default_lang','bn') === 'bn' ? 'selected' : '' }}>বাংলা</option>
                                    <option value="en" {{ \App\Models\Setting::get('default_lang') === 'en' ? 'selected' : '' }}>English</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Logo Settings --}}
            <div class="tab-pane" id="tab-logo">
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-image"></i>
                        <span>লোগো ও আইকন</span>
                    </div>
                    <div class="section-body">
                        <div class="logo-upload-grid">

                            {{-- Main Logo --}}
                            <div class="logo-box">
                                <div class="logo-box-title"><i class="fas fa-building" style="color:var(--blue)"></i> মেইন লোগো</div>
                                <div class="logo-box-hint">সাইটের হেডার/টপবারে ব্যবহৃত হবে। প্রস্তাবিত: PNG/SVG, স্বচ্ছ ব্যাকগ্রাউন্ড</div>
                                <div class="logo-preview">
                                    @if($logoMain = \App\Models\Setting::get('logo_main'))
                                        <img src="{{ asset('storage/' . $logoMain) }}" alt="Main Logo">
                                    @else
                                        <span class="no-logo">কোনো লোগো আপলোড করা হয়নি</span>
                                    @endif
                                </div>
                                <input type="file" name="logo_main" accept="image/*" class="logo-file-input" onchange="previewLogo(this,'preview-main')">
                            </div>

                            {{-- Login Logo --}}
                            <div class="logo-box">
                                <div class="logo-box-title"><i class="fas fa-sign-in-alt" style="color:var(--green)"></i> লগইন পেজ লোগো</div>
                                <div class="logo-box-hint">সদস্য/অ্যাডমিন লগইন পেজে দেখানো হবে</div>
                                <div class="logo-preview">
                                    @if($logoLogin = \App\Models\Setting::get('logo_login'))
                                        <img src="{{ asset('storage/' . $logoLogin) }}" alt="Login Logo">
                                    @else
                                        <span class="no-logo">কোনো লোগো আপলোড করা হয়নি</span>
                                    @endif
                                </div>
                                <input type="file" name="logo_login" accept="image/*" class="logo-file-input">
                            </div>

                            {{-- Favicon --}}
                            <div class="logo-box">
                                <div class="logo-box-title"><i class="fas fa-star" style="color:var(--yellow)"></i> ফেভিকন</div>
                                <div class="logo-box-hint">ব্রাউজার ট্যাব আইকন। প্রস্তাবিত: 32x32 বা 64x64 PNG/ICO</div>
                                <div class="logo-preview" style="height:64px">
                                    @if($logoFavicon = \App\Models\Setting::get('logo_favicon'))
                                        <img src="{{ asset('storage/' . $logoFavicon) }}" alt="Favicon" style="max-width:48px;max-height:48px">
                                    @else
                                        <span class="no-logo">কোনো ফেভিকন আপলোড করা হয়নি</span>
                                    @endif
                                </div>
                                <input type="file" name="logo_favicon" accept="image/png,image/x-icon,image/svg+xml" class="logo-file-input">
                            </div>

                            {{-- Dark / Black background matching logo --}}
                            <div class="logo-box">
                                <div class="logo-box-title"><i class="fas fa-moon" style="color:var(--purple,#b47aff)"></i> ডার্ক লোগো (কালো ব্যাকগ্রাউন্ড)</div>
                                <div class="logo-box-hint">কালো/ডার্ক ব্যাকগ্রাউন্ডে ব্যবহারের জন্য — সাধারণত সাদা বা হালকা রঙের ভার্সন</div>
                                <div class="logo-preview dark-bg">
                                    @if($logoDark = \App\Models\Setting::get('logo_dark'))
                                        <img src="{{ asset('storage/' . $logoDark) }}" alt="Dark Logo">
                                    @else
                                        <span class="no-logo" style="color:#666">কোনো লোগো আপলোড করা হয়নি</span>
                                    @endif
                                </div>
                                <input type="file" name="logo_dark" accept="image/*" class="logo-file-input">
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- SMS Settings --}}
            <div class="tab-pane" id="tab-sms">
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-sms"></i>
                        <span>SMS গেটওয়ে সেটিংস</span>
                    </div>
                    <div class="section-body">
                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">SMS প্রোভাইডার</label>
                                <select name="sms_provider" class="f-input f-select">
                                    <option value="ssl" {{ \App\Models\Setting::get('sms_provider') === 'ssl' ? 'selected' : '' }}>SSL Wireless</option>
                                    <option value="twilio" {{ \App\Models\Setting::get('sms_provider') === 'twilio' ? 'selected' : '' }}>Twilio</option>
                                    <option value="custom" {{ \App\Models\Setting::get('sms_provider') === 'custom' ? 'selected' : '' }}>Custom API</option>
                                </select>
                            </div>
                            <div class="f-col">
                                <label class="f-label">API Key</label>
                                <input type="text" name="sms_api_key" value="{{ \App\Models\Setting::get('sms_api_key') }}"
                                       class="f-input" placeholder="API Key">
                            </div>
                        </div>
                        <div class="f-row" style="margin-bottom:0">
                            <div class="f-col">
                                <label class="f-label">প্রেরকের নাম (Sender ID)</label>
                                <input type="text" name="sms_sender" value="{{ \App\Models\Setting::get('sms_sender') }}"
                                       class="f-input" placeholder="যেমন: SAMABAY">
                                <div class="f-hint">সর্বোচ্চ ১১ অক্ষর</div>
                            </div>
                            <div class="f-col">
                                <label class="f-label">SMS স্ট্যাটাস</label>
                                <select name="sms_enabled" class="f-input f-select">
                                    <option value="1" {{ \App\Models\Setting::get('sms_enabled','0') === '1' ? 'selected' : '' }}>সক্রিয়</option>
                                    <option value="0" {{ \App\Models\Setting::get('sms_enabled','0') !== '1' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Email Settings --}}
            <div class="tab-pane" id="tab-email">
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-envelope"></i>
                        <span>Email SMTP সেটিংস</span>
                    </div>
                    <div class="section-body">
                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">SMTP Host</label>
                                <input type="text" name="mail_host" value="{{ \App\Models\Setting::get('mail_host') }}"
                                       class="f-input" placeholder="smtp.gmail.com">
                            </div>
                            <div class="f-col">
                                <label class="f-label">SMTP Port</label>
                                <input type="number" name="mail_port" value="{{ \App\Models\Setting::get('mail_port', '587') }}"
                                       class="f-input" placeholder="587">
                            </div>
                        </div>
                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">Username</label>
                                <input type="text" name="mail_username" value="{{ \App\Models\Setting::get('mail_username') }}"
                                       class="f-input" placeholder="your@email.com">
                            </div>
                            <div class="f-col">
                                <label class="f-label">Password</label>
                                <input type="password" name="mail_password" value="{{ \App\Models\Setting::get('mail_password') }}"
                                       class="f-input" placeholder="••••••••">
                            </div>
                        </div>
                        <div class="f-row" style="margin-bottom:0">
                            <div class="f-col">
                                <label class="f-label">From Name</label>
                                <input type="text" name="mail_from_name" value="{{ \App\Models\Setting::get('mail_from_name') }}"
                                       class="f-input" placeholder="প্রতিষ্ঠানের নাম">
                            </div>
                            <div class="f-col">
                                <label class="f-label">Encryption</label>
                                <select name="mail_encryption" class="f-input f-select">
                                    <option value="tls" {{ \App\Models\Setting::get('mail_encryption','tls') === 'tls' ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ \App\Models\Setting::get('mail_encryption') === 'ssl' ? 'selected' : '' }}>SSL</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Loan Settings --}}
            <div class="tab-pane" id="tab-loan">
                @php
                    $memberTermRates = \App\Models\Setting::loanTermRates('member');
                    $externalTermRates = \App\Models\Setting::loanTermRates('external');
                    $memberTermRows = old('member_loan_term_rates') ?: collect($memberTermRates)->map(fn ($rate, $months) => ['months' => $months, 'rate' => $rate])->values()->all();
                    $externalTermRows = old('external_loan_term_rates') ?: collect($externalTermRates)->map(fn ($rate, $months) => ['months' => $months, 'rate' => $rate])->values()->all();
                @endphp
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-hand-holding-usd"></i>
                        <span>মাসভিত্তিক ঋণ মুনাফার সেটিংস</span>
                    </div>
                    <div class="section-body">
                        <p style="font-size:12px;color:var(--text3);margin:0 0 14px;line-height:1.7">প্রতিটি হার নির্বাচিত পুরো মেয়াদের জন্য প্রযোজ্য। মেয়াদ মাসে লিখুন—যেমন ১, ৩, ১২, ২৪ বা ৩৬ মাস। ১২ মাস মানে ১ বছর; তবে ফর্মে সব মেয়াদ মাস হিসেবেই দেখানো হবে।</p>
                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">সদস্য লোন · মাসভিত্তিক মুনাফা</label>
                                <div class="term-rate-list" id="memberTermRateList" data-next-index="{{ count($memberTermRows) }}">
                                    @foreach($memberTermRows as $index => $row)
                                        <div class="term-rate-row">
                                            <label class="term-rate-field"><span>মেয়াদ (মাস)</span><input type="number" name="member_loan_term_rates[{{ $index }}][months]" min="1" max="120" step="1" value="{{ $row['months'] ?? '' }}" required class="f-input"></label>
                                            <label class="term-rate-field"><span>এই মেয়াদের হার (%)</span><input type="number" name="member_loan_term_rates[{{ $index }}][rate]" min="0" max="100" step="0.01" value="{{ $row['rate'] ?? '' }}" required class="f-input"></label>
                                            <button type="button" class="term-rate-remove" onclick="removeTermRateRow(this)" aria-label="এই হার মুছুন">×</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="term-rate-add" onclick="addTermRateRow('memberTermRateList','member_loan_term_rates')">＋ মেয়াদ ও হার যোগ করুন</button>
                                @error('member_loan_term_rates.*.months')<small style="color:var(--red)">{{ $message }}</small>@enderror
                            </div>
                            <div class="f-col">
                                <label class="f-label">বহিরাগত লোন · মাসভিত্তিক মুনাফা</label>
                                <div class="term-rate-list" id="externalTermRateList" data-next-index="{{ count($externalTermRows) }}">
                                    @foreach($externalTermRows as $index => $row)
                                        <div class="term-rate-row">
                                            <label class="term-rate-field"><span>মেয়াদ (মাস)</span><input type="number" name="external_loan_term_rates[{{ $index }}][months]" min="1" max="120" step="1" value="{{ $row['months'] ?? '' }}" required class="f-input"></label>
                                            <label class="term-rate-field"><span>এই মেয়াদের হার (%)</span><input type="number" name="external_loan_term_rates[{{ $index }}][rate]" min="0" max="100" step="0.01" value="{{ $row['rate'] ?? '' }}" required class="f-input"></label>
                                            <button type="button" class="term-rate-remove" onclick="removeTermRateRow(this)" aria-label="এই হার মুছুন">×</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="term-rate-add" onclick="addTermRateRow('externalTermRateList','external_loan_term_rates')">＋ মেয়াদ ও হার যোগ করুন</button>
                                @error('external_loan_term_rates.*.months')<small style="color:var(--red)">{{ $message }}</small>@enderror
                            </div>
                            <div class="f-col">
                                <label class="f-label">রেফারেন্স বোনাস (লোনের লাভের ওপর %)</label>
                                <input type="number" name="loan_referral_bonus_rate" min="0" max="100" step="0.01"
                                       value="{{ \App\Models\Setting::get('loan_referral_bonus_rate', '2') }}"
                                       class="f-input" placeholder="2">
                                <small style="color:var(--text3)">এই হার নতুন সদস্য ও বহিরাগত লোন আবেদনে প্রয়োগ হবে।</small>
                            </div>
                            <div class="f-col">
                                <label class="f-label">সর্বোচ্চ ঋণের পরিমাণ (৳)</label>
                                <input type="number" name="max_loan_amount"
                                       value="{{ \App\Models\Setting::get('max_loan_amount', '500000') }}"
                                       class="f-input" placeholder="500000">
                            </div>
                        </div>
                        <div class="f-row" style="margin-bottom:0">
                            <div class="f-col">
                                <label class="f-label">ডিফল্ট বিলম্ব জরিমানা (%/দিন)</label>
                                <input type="number" name="default_penalty_rate" step="0.1"
                                       value="{{ \App\Models\Setting::get('default_penalty_rate', '1') }}"
                                       class="f-input" placeholder="1">
                            </div>
                            <div class="f-col">
                                <label class="f-label">সর্বোচ্চ মেয়াদ (মাস)</label>
                                <input type="number" name="max_loan_duration"
                                       value="{{ \App\Models\Setting::get('max_loan_duration', '72') }}"
                                       class="f-input" placeholder="60">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment Settings --}}
            <div class="tab-pane" id="tab-payment">
                @php
                    $paymentBkash = old('payment_bkash_number', \App\Models\Setting::get('payment_bkash_number', '01617763027'));
                    $paymentNagad = old('payment_nagad_number', \App\Models\Setting::get('payment_nagad_number', '01690068136'));
                    $paymentBankEnabled = old('payment_bank_enabled', \App\Models\Setting::get('payment_bank_enabled', '0')) === '1';
                    $paymentBankAccountName = old('payment_bank_account_name', \App\Models\Setting::get('payment_bank_account_name', 'Pashiching Marma'));
                    $paymentBankName = old('payment_bank_name', \App\Models\Setting::get('payment_bank_name', 'IFIC BANK'));
                    $paymentBankBranch = old('payment_bank_branch', \App\Models\Setting::get('payment_bank_branch', 'Motijheel'));
                    $paymentBankDivision = old('payment_bank_division', \App\Models\Setting::get('payment_bank_division', 'Dhaka'));
                    $paymentBankAccountNumber = old('payment_bank_account_number', \App\Models\Setting::get('payment_bank_account_number', '0124323242'));
                @endphp
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-wallet"></i>
                        <span>লোন আদায়ের পেমেন্ট তথ্য</span>
                    </div>
                    <div class="section-body">
                        <p style="font-size:12px;color:var(--text3);margin:0 0 14px;line-height:1.7">পাবলিক “লোন আদায়” পেজে গ্রাহককে টাকা পাঠানোর জন্য এই তথ্যগুলো দেখানো হবে। bKash ও Nagad সবসময় দেখা যাবে; ব্যাংক তথ্য শুধু নিচের সুইচ চালু থাকলে দেখা যাবে।</p>

                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">bKash নম্বর</label>
                                <input type="text" name="payment_bkash_number" value="{{ $paymentBkash }}" class="f-input" placeholder="01XXXXXXXXX" inputmode="tel">
                            </div>
                            <div class="f-col">
                                <label class="f-label">Nagad নম্বর</label>
                                <input type="text" name="payment_nagad_number" value="{{ $paymentNagad }}" class="f-input" placeholder="01XXXXXXXXX" inputmode="tel">
                            </div>
                        </div>

                        <label class="payment-switch">
                            <input type="hidden" name="payment_bank_enabled" value="0">
                            <input type="checkbox" id="paymentBankEnabled" name="payment_bank_enabled" value="1" @checked($paymentBankEnabled)>
                            <span class="payment-switch-ui" aria-hidden="true"></span>
                            <span class="payment-switch-text">
                                <strong>পাবলিক পেজে ব্যাংক তথ্য দেখান</strong>
                                <small>চালু থাকলে ব্যাংকের তথ্যও দেখা যাবে। বন্ধ থাকলে শুধু bKash ও Nagad দেখাবে।</small>
                            </span>
                        </label>

                        <div class="payment-bank-fields {{ $paymentBankEnabled ? '' : 'is-off' }}" id="paymentBankFields">
                            <div class="f-row">
                                <div class="f-col">
                                    <label class="f-label">হিসাবের নাম</label>
                                    <input type="text" name="payment_bank_account_name" value="{{ $paymentBankAccountName }}" class="f-input" placeholder="যেমন: Pashiching Marma">
                                </div>
                                <div class="f-col">
                                    <label class="f-label">ব্যাংকের নাম</label>
                                    <input type="text" name="payment_bank_name" value="{{ $paymentBankName }}" class="f-input" placeholder="যেমন: IFIC BANK">
                                </div>
                            </div>
                            <div class="f-row">
                                <div class="f-col">
                                    <label class="f-label">শাখা</label>
                                    <input type="text" name="payment_bank_branch" value="{{ $paymentBankBranch }}" class="f-input" placeholder="যেমন: Motijheel">
                                </div>
                                <div class="f-col">
                                    <label class="f-label">বিভাগ</label>
                                    <input type="text" name="payment_bank_division" value="{{ $paymentBankDivision }}" class="f-input" placeholder="যেমন: Dhaka">
                                </div>
                                <div class="f-col">
                                    <label class="f-label">হিসাব নম্বর</label>
                                    <input type="text" name="payment_bank_account_number" value="{{ $paymentBankAccountNumber }}" class="f-input" placeholder="অ্যাকাউন্ট নম্বর" inputmode="numeric">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Save Button --}}
            <div style="display:flex;justify-content:flex-end;padding-top:4px">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save" style="font-size:13px"></i>
                    সেটিংস সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>

    <script>
        function switchTab(tab, btn) {
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('tab-' + tab).classList.add('active');
            btn.classList.add('active');
        }

        function previewLogo(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    const box = input.previousElementSibling;
                    box.innerHTML = `<img src="${e.target.result}" alt="preview">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function addTermRateRow(listId, inputName) {
            const list = document.getElementById(listId);
            const index = Number(list.dataset.nextIndex || 0);
            list.dataset.nextIndex = index + 1;
            const row = document.createElement('div');
            row.className = 'term-rate-row';
            row.innerHTML = `<label class="term-rate-field"><span>মেয়াদ (মাস)</span><input type="number" name="${inputName}[${index}][months]" min="1" max="120" step="1" required class="f-input" placeholder="যেমন ৬"></label><label class="term-rate-field"><span>এই মেয়াদের হার (%)</span><input type="number" name="${inputName}[${index}][rate]" min="0" max="100" step="0.01" required class="f-input" placeholder="যেমন ৫"></label><button type="button" class="term-rate-remove" onclick="removeTermRateRow(this)" aria-label="এই হার মুছুন">×</button>`;
            list.appendChild(row);
        }

        function removeTermRateRow(button) {
            button.closest('.term-rate-row').remove();
        }

        const paymentBankEnabled = document.getElementById('paymentBankEnabled');
        const paymentBankFields = document.getElementById('paymentBankFields');
        if (paymentBankEnabled && paymentBankFields) {
            const syncPaymentBankFields = () => paymentBankFields.classList.toggle('is-off', !paymentBankEnabled.checked);
            paymentBankEnabled.addEventListener('change', syncPaymentBankFields);
            syncPaymentBankFields();
        }
    </script>
@endsection
