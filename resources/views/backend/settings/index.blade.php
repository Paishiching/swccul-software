@extends('backend.master')

@section('title', 'সেটিংস')

@section('content')
    <div class="content">
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-settings-index-blade-.css') }}">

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
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-hand-holding-usd"></i>
                        <span>ঋণের ডিফল্ট সেটিংস</span>
                    </div>
                    <div class="section-body">
                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">ডিফল্ট সুদের হার (%)</label>
                                <input type="number" name="default_interest_rate" step="0.5"
                                       value="{{ \App\Models\Setting::get('default_interest_rate', '10') }}"
                                       class="f-input" placeholder="10">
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
                                       value="{{ \App\Models\Setting::get('max_loan_duration', '60') }}"
                                       class="f-input" placeholder="60">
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
    </script>
@endsection
