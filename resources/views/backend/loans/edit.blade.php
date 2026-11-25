@extends('backend.master')

@section('title', 'ঋণ সম্পাদনা')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-loans-edit.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <a href="{{ route('backend.loans.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="ঋণ সম্পাদনা" data-en="Edit Loan">ঋণ সম্পাদনা</h2>
                        {{-- Status Badge --}}
                        @php
                            $statusClass = match($loan->status ?? 'pending') {
                                'approved' => 'status-approved',
                                'rejected' => 'status-rejected',
                                'active'   => 'status-active',
                                default    => 'status-pending',
                            };
                            $statusLabel = match($loan->status ?? 'pending') {
                                'approved' => 'অনুমোদিত',
                                'rejected' => 'বাতিল',
                                'active'   => 'সক্রিয়',
                                default    => 'অপেক্ষমাণ',
                            };
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            <i class="fas fa-circle" style="font-size:6px"></i>
                            {{ $statusLabel }}
                        </span>
                    </div>
                    <p style="font-size:11px;color:var(--text3)">
                        <span data-bn="ঋণ নং:" data-en="Loan #:">ঋণ নং:</span>
                        <strong>{{ $loan->loan_number ?? '#' . $loan->id }}</strong>
                    </p>
                </div>
            </div>
            <div class="prog-steps">
                <div class="step-item">
                    <div class="step-num" style="background:var(--blue);color:#fff">1</div>
                    <span class="step-label" style="font-weight:600;color:var(--blue)" data-bn="ঋণের তথ্য" data-en="Loan Info">ঋণের তথ্য</span>
                </div>
                <div class="step-line"></div>
                <div class="step-item">
                    <div class="step-num" style="background:var(--blue-bg);border:1.5px solid var(--blue);color:var(--blue)">2</div>
                    <span class="step-label" style="color:var(--blue)" data-bn="জামানত" data-en="Guarantor">জামানত</span>
                </div>
                <div class="step-line"></div>
                <div class="step-item">
                    <div class="step-num" style="background:var(--bg3);border:1px solid var(--border);color:var(--text3)">3</div>
                    <span class="step-label" style="color:var(--text3)" data-bn="নিশ্চিত" data-en="Confirm">নিশ্চিত</span>
                </div>
            </div>
        </div>

        {{-- Edit Notice --}}
        <div class="edit-notice">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong data-bn="সম্পাদনা মোড:" data-en="Edit Mode:">সম্পাদনা মোড:</strong>
                <span data-bn=" আপনি বিদ্যমান ঋণের তথ্য পরিবর্তন করছেন। পরিবর্তন সংরক্ষণ করলে আগের তথ্য আপডেট হয়ে যাবে।" data-en=" You are editing an existing loan record. Saving changes will update the previous information."> আপনি বিদ্যমান ঋণের তথ্য পরিবর্তন করছেন। পরিবর্তন সংরক্ষণ করলে আগের তথ্য আপডেট হয়ে যাবে।</span>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;line-height:1.8;margin:0">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('backend.loans.update', $loan->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- ══ BORROWER TYPE TOGGLE ══ --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-user-tag"></i>
                    <span data-bn="ঋণগ্রহীতার ধরন" data-en="Borrower Type">ঋণগ্রহীতার ধরন</span>
                </div>
                <div class="section-body" style="padding-bottom:6px">
                    @php
                        $borrowerType = old('borrower_type', $loan->borrower_type ?? 'member');
                    @endphp
                    <input type="hidden" name="borrower_type" id="borrowerTypeInput" value="{{ $borrowerType }}">

                    <div class="btype-toggle">
                        <button type="button" class="btype-opt {{ $borrowerType === 'member' ? 'active' : '' }}"
                                id="btnMember" onclick="setBorrowerType('member')">
                            <i class="fas fa-id-card"></i>
                            <span data-bn="সদস্য (Member)" data-en="Member">সদস্য (Member)</span>
                        </button>
                        <button type="button" class="btype-opt {{ $borrowerType === 'external' ? 'active' : '' }}"
                                id="btnExternal" onclick="setBorrowerType('external')">
                            <i class="fas fa-user-alt"></i>
                            <span data-bn="বহিরাগত (External)" data-en="External">বহিরাগত (External)</span>
                        </button>
                    </div>

                    {{-- External notice --}}
                    <div class="ext-notice" id="extNotice" style="{{ $borrowerType === 'external' ? '' : 'display:none' }}">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div>
                            <strong data-bn="সতর্কতা:" data-en="Warning:">সতর্কতা:</strong>
                            <span data-bn=" বহিরাগত ঋণগ্রহীতার কোনো সদস্যপদ থাকবে না। ঋণ অনুমোদনের আগে পরিচয় যাচাই করুন।" data-en=" External borrower has no membership. Verify identity before approving the loan."> বহিরাগত ঋণগ্রহীতার কোনো সদস্যপদ থাকবে না। ঋণ অনুমোদনের আগে পরিচয় যাচাই করুন।</span>
                        </div>
                    </div>

                    {{-- Member section --}}
                    <div id="memberSection" style="{{ $borrowerType === 'external' ? 'display:none' : '' }}">
                        <div class="f-row" style="margin-bottom:0">
                            <div class="f-col full">
                                <label class="f-label">
                                    <span data-bn="সদস্য নির্বাচন করুন" data-en="Select Member">সদস্য নির্বাচন করুন</span>
                                    <span class="req"> *</span>
                                </label>
                                <select name="member_id" id="memberSelect" class="f-input f-select">
                                    <option value="">-- সদস্য বেছে নিন --</option>
                                    @foreach($members as $m)
                                        <option value="{{ $m->id }}"
                                            {{ old('member_id', $loan->member_id) == $m->id ? 'selected' : '' }}>
                                            {{ $m->member_id }} — {{ $m->name }}
                                            @if($m->name_bn)({{ $m->name_bn }})@endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- External section --}}
                    <div id="externalSection" style="{{ $borrowerType === 'external' ? '' : 'display:none' }}">
                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">
                                    <span data-bn="পূর্ণ নাম" data-en="Full Name">পূর্ণ নাম</span>
                                    <span class="req"> *</span>
                                </label>
                                <input type="text" name="external_name"
                                       value="{{ old('external_name', $loan->external_name) }}"
                                       class="f-input"
                                       data-placeholder-bn="ঋণগ্রহীতার পূর্ণ নাম" data-placeholder-en="Borrower's full name"
                                       placeholder="ঋণগ্রহীতার পূর্ণ নাম">
                            </div>
                            <div class="f-col">
                                <label class="f-label">
                                    <span data-bn="মোবাইল নম্বর" data-en="Mobile Number">মোবাইল নম্বর</span>
                                    <span class="req"> *</span>
                                </label>
                                <input type="tel" name="external_phone"
                                       value="{{ old('external_phone', $loan->external_phone) }}"
                                       class="f-input" placeholder="01X-XXXXXXXX">
                            </div>
                        </div>
                        <div class="f-row" style="margin-bottom:0">
                            <div class="f-col full">
                                <label class="f-label"><span data-bn="ঠিকানা" data-en="Address">ঠিকানা</span></label>
                                <input type="text" name="external_address"
                                       value="{{ old('external_address', $loan->external_address) }}"
                                       class="f-input"
                                       data-placeholder-bn="পূর্ণ ঠিকানা" data-placeholder-en="Full address"
                                       placeholder="পূর্ণ ঠিকানা">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-head"><i class="fas fa-file-upload"></i><span>লোনের ডকুমেন্ট</span></div>
                <div class="section-body">
                    <p style="color:var(--text3);font-size:12px;margin-bottom:12px">সদস্য বা বহিরাগত—দুই ধরনের লোনের পরিচয়পত্র/কাগজ এখানে সংযুক্ত করুন।</p>
                    @if($loan->identity_document_path)
                        <p style="margin-bottom:10px"><a href="{{ route('backend.loans.identity-document', $loan) }}" target="_blank" rel="noopener">বর্তমান ডকুমেন্ট দেখুন / ডাউনলোড</a></p>
                    @endif
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">ডকুমেন্টের ধরন</label>
                            <select name="identity_document_type" class="f-input f-select">
                                <option value="nid" {{ old('identity_document_type', $loan->identity_document_type ?? 'nid') === 'nid' ? 'selected' : '' }}>জাতীয় পরিচয়পত্র (NID)</option>
                                <option value="birth_certificate" {{ old('identity_document_type', $loan->identity_document_type) === 'birth_certificate' ? 'selected' : '' }}>জন্ম নিবন্ধন</option>
                                <option value="other" {{ old('identity_document_type', $loan->identity_document_type) === 'other' ? 'selected' : '' }}>অন্যান্য ডকুমেন্ট</option>
                            </select>
                        </div>
                        <div class="f-col">
                            <label class="f-label">ছবি অথবা PDF আপলোড</label>
                            <input type="file" name="identity_document" class="f-input" accept="image/jpeg,image/png,application/pdf,.jpg,.jpeg,.png,.pdf">
                            <small style="color:var(--text3)">JPG, PNG অথবা PDF; সর্বোচ্চ ১০ MB।</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-head"><i class="fas fa-user-friends"></i><span>রেফারেন্স ও বোনাস</span></div>
                <div class="section-body">
                    <p style="color:var(--text3);font-size:12px;margin-bottom:12px">লোন অনুমোদনের সময় মোট লাভ থেকে নির্ধারিত শতাংশ রেফারেন্স সদস্যের হিসাবে জমা হবে।</p>
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">রেফারেন্স সদস্য</label>
                            <select name="referrer_member_id" class="f-input f-select">
                                <option value="">রেফারেন্স নেই</option>
                                @foreach($referrers as $referrer)
                                    <option value="{{ $referrer->id }}" {{ old('referrer_member_id', $loan->referrer_member_id) == $referrer->id ? 'selected' : '' }}>{{ $referrer->member_id }} — {{ $referrer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="f-col">
                            <label class="f-label">লাভের ওপর বোনাস (%)</label>
                            <input type="number" name="referral_bonus_rate" value="{{ old('referral_bonus_rate', $loan->referral_bonus_rate ?? 2) }}" min="0" max="100" step="0.01" class="f-input">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ঋণের তথ্য --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span data-bn="ঋণের তথ্য" data-en="Loan Information">ঋণের তথ্য</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="মূল ঋণের পরিমাণ (৳)" data-en="Principal Amount (৳)">মূল ঋণের পরিমাণ (৳)</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="number" name="principal_amount" id="principal"
                                   value="{{ old('principal_amount', $loan->principal_amount) }}"
                                   min="100" step="1" required
                                   class="f-input" placeholder="যেমন: 50000"
                                   oninput="calculate()">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="{{ $loan->profit_rate_basis === 'term' ? 'এই মেয়াদের মুনাফার হার (%)' : 'মুনাফার হার (% বার্ষিক)' }}" data-en="{{ $loan->profit_rate_basis === 'term' ? 'Profit rate for this term (%)' : 'Profit Rate (% Yearly)' }}">{{ $loan->profit_rate_basis === 'term' ? 'এই মেয়াদের মুনাফার হার (%)' : 'মুনাফার হার (% বার্ষিক)' }}</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="number" name="interest_rate" id="rate"
                                   value="{{ old('interest_rate', $loan->interest_rate ?? 10) }}"
                                   min="0" max="50" step="0.01" required
                                   class="f-input" placeholder="10"
                                   oninput="calculate()">
                        </div>
                    </div>
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="মেয়াদ" data-en="Duration">মেয়াদ</span>
                                <span class="req"> *</span>
                            </label>
                            <div style="display:flex;gap:6px">
                                <input type="number" name="duration_months" id="months"
                                       value="{{ old('duration_months', $loan->duration_months ?? 12) }}"
                                       min="1" max="120" required
                                       class="f-input" placeholder="12"
                                       oninput="calculate()" style="flex:1">
                                <select id="durationUnit" class="f-input f-select" style="flex:0 0 90px" onchange="convertDuration(this.value)">
                                    <option value="month">মাস</option>
                                    <option value="year">বছর</option>
                                </select>
                            </div>
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="বিতরণের তারিখ" data-en="Disburse Date">বিতরণের তারিখ</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="date" name="disburse_date"
                                   value="{{ old('disburse_date', optional($loan->disburse_date)->toDateString() ?? now()->toDateString()) }}"
                                   required class="f-input">
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="ঋণের উদ্দেশ্য" data-en="Loan Purpose">ঋণের উদ্দেশ্য</span>
                            </label>
                            <input type="text" name="purpose"
                                   value="{{ old('purpose', $loan->purpose) }}"
                                   class="f-input"
                                   data-placeholder-bn="যেমন: ব্যবসা, শিক্ষা, চিকিৎসা"
                                   data-placeholder-en="e.g. Business, Education, Medical"
                                   placeholder="যেমন: ব্যবসা, শিক্ষা, চিকিৎসা">
                        </div>
                    </div>

                    {{-- Calculator Result --}}
                    <div class="calc-box" id="calcResult">
                        <div class="calc-item">
                            <div class="calc-label" data-bn="মোট সুদ" data-en="Total Interest">মোট সুদ</div>
                            <div class="calc-value" id="resInterest" style="color:var(--yellow)">—</div>
                        </div>
                        <div class="calc-item">
                            <div class="calc-label" data-bn="মোট পরিশোধযোগ্য" data-en="Total Payable">মোট পরিশোধযোগ্য</div>
                            <div class="calc-value" id="resTotal" style="color:var(--blue)">—</div>
                        </div>
                        <div class="calc-item">
                            <div class="calc-label" data-bn="মাসিক কিস্তি" data-en="Monthly Installment">মাসিক কিস্তি</div>
                            <div class="calc-value" id="resMonthly" style="color:var(--green)">—</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- জামানতকারীর তথ্য --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-user-shield"></i>
                    <span data-bn="জামানতকারীর তথ্য" data-en="Guarantor Information">জামানতকারীর তথ্য</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="জামানতকারীর নাম" data-en="Guarantor Name">জামানতকারীর নাম</span>
                            </label>
                            <input type="text" name="guarantor_name"
                                   value="{{ old('guarantor_name', $loan->guarantor_name) }}"
                                   class="f-input"
                                   data-placeholder-bn="পূর্ণ নাম" data-placeholder-en="Full name"
                                   placeholder="পূর্ণ নাম">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="জামানতকারীর ফোন" data-en="Guarantor Phone">জামানতকারীর ফোন</span>
                            </label>
                            <input type="tel" name="guarantor_phone"
                                   value="{{ old('guarantor_phone', $loan->guarantor_phone) }}"
                                   class="f-input" placeholder="01X-XXXXXXXX">
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="মন্তব্য" data-en="Remarks">মন্তব্য</span>
                            </label>
                            <textarea name="remarks" rows="2"
                                      class="f-input f-textarea"
                                      data-placeholder-bn="ঋণ সম্পর্কে কোনো মন্তব্য..." data-placeholder-en="Any remarks about this loan..."
                                      placeholder="ঋণ সম্পর্কে কোনো মন্তব্য...">{{ old('remarks', $loan->remarks) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- জরিমানা ক্যালকুলেটর --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span data-bn="বিলম্ব জরিমানা" data-en="Late Penalty">বিলম্ব জরিমানা</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span>মাসিক কিস্তির পরিমাণ (৳)</span>
                            </label>
                            <input type="number" id="penaltyInstallment" class="f-input"
                                   placeholder="যেমন: 1100"
                                   oninput="this.dataset.manualEdit='true'; calcPenalty()">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span>জরিমানার হার (% প্রতিদিন)</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="number" id="penaltyRate" name="penalty_rate"
                                   value="{{ old('penalty_rate', $loan->penalty_rate ?? 1) }}"
                                   min="0" max="10" step="0.1"
                                   class="f-input" placeholder="0.24"
                                   oninput="calcPenalty()">
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label">
                                <span>নির্ধারিত পরিশোধের তারিখ</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="date" id="penaltyDueDate" class="f-input"
                                   oninput="calcPenalty()">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span>আজকের তারিখ / পরিশোধের তারিখ</span>
                            </label>
                            <input type="date" id="penaltyPayDate" class="f-input"
                                   value="{{ now()->toDateString() }}"
                                   oninput="calcPenalty()">
                        </div>
                    </div>

                    {{-- Penalty Result --}}
                    <div class="calc-box" id="penaltyResult" style="margin-top:12px">
                        <div class="calc-item">
                            <div class="calc-label">বিলম্বের দিন</div>
                            <div class="calc-value" id="resDays" style="color:var(--red)">—</div>
                        </div>
                        <div class="calc-item">
                            <div class="calc-label">জরিমানার পরিমাণ</div>
                            <div class="calc-value" id="resPenalty" style="color:var(--yellow)">—</div>
                        </div>
                        <div class="calc-item">
                            <div class="calc-label">মোট পরিশোধযোগ্য</div>
                            <div class="calc-value" id="resPenaltyTotal" style="color:var(--blue)">—</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <a href="{{ route('backend.loans.index') }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                    <span data-bn="বাতিল করুন" data-en="Cancel">বাতিল করুন</span>
                </a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-save" style="font-size:13px"></i>
                    <span data-bn="পরিবর্তন সংরক্ষণ করুন" data-en="Save Changes">পরিবর্তন সংরক্ষণ করুন</span>
                </button>
            </div>

        </form>
    </div>

    <script>
        // ── Borrower Type Toggle ──
        function setBorrowerType(type) {
            document.getElementById('borrowerTypeInput').value = type;

            const isMember = type === 'member';

            document.getElementById('btnMember').classList.toggle('active', isMember);
            document.getElementById('btnExternal').classList.toggle('active', !isMember);

            document.getElementById('memberSection').style.display   = isMember ? '' : 'none';
            document.getElementById('externalSection').style.display = isMember ? 'none' : '';
            document.getElementById('extNotice').style.display       = isMember ? 'none' : '';

            // required toggle
            const memberSel = document.getElementById('memberSelect');
            const extName   = document.querySelector('[name="external_name"]');
            const extPhone  = document.querySelector('[name="external_phone"]');

            memberSel.required = isMember;
            extName.required   = !isMember;
            extPhone.required  = !isMember;
        }

        // ── Duration Unit Converter ──
        let lastUnit = 'month';
        function convertDuration(unit) {
            const input = document.getElementById('months');
            const val = parseFloat(input.value) || 0;
            if (lastUnit === 'month' && unit === 'year') {
                input.value = val ? +(val / 12).toFixed(2) : 1;
                input.placeholder = 'যেমন: 1, 1.5, 2';
            } else if (lastUnit === 'year' && unit === 'month') {
                input.value = val ? Math.round(val * 12) : 12;
                input.placeholder = 'যেমন: 6, 12, 24';
            }
            lastUnit = unit;
            calculate();
        }

        // ── Calculator ──
        function fmt(n) {
            return '৳' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
        function calculate() {
            const p = parseFloat(document.getElementById('principal').value) || 0;
            const r = parseFloat(document.getElementById('rate').value) || 0;
            const unit = document.getElementById('durationUnit').value;
            const rawM = parseFloat(document.getElementById('months').value) || 0;
            const m = unit === 'year' ? Math.round(rawM * 12) : parseInt(rawM);
            const box = document.getElementById('calcResult');
            if (!p || !m) { box.classList.remove('show'); return; }
            const termBased = @json($loan->profit_rate_basis === 'term');
            const interest = termBased ? (p * r) / 100 : (p * r * m) / 100;
            const total    = p + interest;
            const monthly  = total / m;
            document.getElementById('resInterest').textContent = fmt(interest);
            document.getElementById('resTotal').textContent    = fmt(total);
            document.getElementById('resMonthly').textContent  = fmt(monthly);
            box.classList.add('show');

            // ── Auto fill penalty installment ──
            const penaltyInput = document.getElementById('penaltyInstallment');
            if (!penaltyInput.dataset.manualEdit) {
                penaltyInput.value = Math.round(monthly);
                calcPenalty();
            }
        }

        // ── Language + Placeholder sync ──
        (function(){
            function syncPH(){
                const lang = localStorage.getItem('lang') || 'bn';
                document.querySelectorAll('[data-placeholder-bn]').forEach(el => {
                    el.placeholder = lang === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderBn;
                });
            }
            syncPH();
            const orig = window.changeLanguage;
            window.changeLanguage = function(lang){ if(orig) orig(lang); syncPH(); };
        })();

        // ── Init ──
        setBorrowerType('{{ $borrowerType }}');
        calculate();

        // ── Penalty Calculator ──
        function calcPenalty() {
            const installment = parseFloat(document.getElementById('penaltyInstallment').value) || 0;
            const rate        = parseFloat(document.getElementById('penaltyRate').value) || 0;
            const dueDate     = document.getElementById('penaltyDueDate').value;
            const payDate     = document.getElementById('penaltyPayDate').value;
            const box         = document.getElementById('penaltyResult');

            if (!installment || !dueDate || !payDate) { box.classList.remove('show'); return; }

            const due = new Date(dueDate);
            const pay = new Date(payDate);
            const diffMs   = pay - due;
            const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));

            if (diffDays <= 0) { box.classList.remove('show'); return; }

            const penalty = (installment * rate * diffDays) / 100;
            const total   = installment + penalty;

            document.getElementById('resDays').textContent         = diffDays + ' দিন';
            document.getElementById('resPenalty').textContent      = fmt(penalty);
            document.getElementById('resPenaltyTotal').textContent = fmt(total);
            box.classList.add('show');
        }
    </script>
@endsection
