@extends('member.layouts.app')
@php $lang = session('lang', 'bn'); @endphp

@section('title', $lang === 'en' ? 'Loan Application' : 'লোন আবেদন')
@section('page-title', $lang === 'en' ? 'Apply for a Loan' : 'লোনের আবেদন')
@section('page-sub', $lang === 'en' ? 'Apply online and track the decision' : 'অনলাইনে আবেদন করুন এবং সিদ্ধান্ত দেখুন')

@push('styles')
    <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-loan-application.css') }}">
@endpush

@section('content')
    <a class="loan-back-link" href="{{ route('member.loans') }}">← {{ $lang === 'en' ? 'Back to my loans' : 'আমার লোনে ফিরে যান' }}</a>
    <div class="loan-apply-layout">
        <div class="loan-apply-card">
            <h3>🏦 {{ $lang === 'en' ? 'Loan request' : 'লোনের আবেদন' }}</h3>
            <p class="loan-apply-help">{{ $lang === 'en' ? 'Your request stays pending until the committee reviews it. No loan amount is recorded as disbursed before approval.' : 'কমিটি যাচাই না করা পর্যন্ত আবেদন অপেক্ষমাণ থাকবে। অনুমোদনের আগে লোন বিতরণ বা হিসাব চূড়ান্ত হবে না।' }}</p>

            <form method="POST" action="{{ route('member.loans.apply.submit') }}">
                @csrf
                <div class="loan-field">
                    <label for="principal_amount">{{ $lang === 'en' ? 'Requested amount (BDT)' : 'কত টাকা লোন চান (টাকা)' }} *</label>
                    <input id="principal_amount" type="number" name="principal_amount" min="100" max="100000000" step="100" value="{{ old('principal_amount') }}" placeholder="{{ $lang === 'en' ? 'e.g. 50000' : 'যেমন: ৫০০০০' }}" required>
                    @error('principal_amount') <div class="loan-field-error">{{ $message }}</div> @enderror
                </div>
                <div class="loan-field">
                    <label for="duration_months">{{ $lang === 'en' ? 'Repayment period' : 'কিস্তির মেয়াদ' }} *</label>
                    <select id="duration_months" name="duration_months" required>
                        <option value="">{{ $lang === 'en' ? 'Choose months' : 'মাস নির্বাচন করুন' }}</option>
                        @foreach($termRates as $month => $rate)
                            <option value="{{ $month }}" data-rate="{{ $rate }}" {{ old('duration_months') == $month ? 'selected' : '' }}>{{ $month }} {{ $lang === 'en' ? 'months' : 'মাস' }}</option>
                        @endforeach
                    </select>
                    @error('duration_months') <div class="loan-field-error">{{ $message }}</div> @enderror
                </div>
                <div class="loan-field">
                    <label>{{ $lang === 'en' ? 'Profit rate for this term' : 'এই মেয়াদের মুনাফার হার' }}</label>
                    <input id="profitRateDisplay" type="text" value="—" readonly>
                    <small class="loan-apply-help">{{ $lang === 'en' ? 'Rate is set by the society and applies to the whole selected term.' : 'সমিতি নির্ধারিত হার; এটি নির্বাচিত পুরো মেয়াদের জন্য প্রযোজ্য।' }}</small>
                </div>
                <div class="loan-preview" aria-live="polite">
                    <div>{{ $lang === 'en' ? 'Estimated total payable' : 'আনুমানিক মোট পরিশোধ' }}<strong id="totalPreview">৳০</strong></div>
                    <div>{{ $lang === 'en' ? 'Estimated monthly installment' : 'আনুমানিক মাসিক কিস্তি' }}<strong id="installmentPreview">৳০</strong></div>
                </div>
                <div class="loan-field">
                    <label for="purpose">{{ $lang === 'en' ? 'Reason for the loan' : 'লোন নেওয়ার কারণ' }} *</label>
                    <textarea id="purpose" name="purpose" maxlength="200" required placeholder="{{ $lang === 'en' ? 'Briefly explain why you need the loan' : 'কেন লোন প্রয়োজন সংক্ষেপে লিখুন' }}">{{ old('purpose') }}</textarea>
                    @error('purpose') <div class="loan-field-error">{{ $message }}</div> @enderror
                </div>
                <div class="loan-field">
                    <label for="referrer_member_id">{{ $lang === 'en' ? 'Referring member (optional)' : 'রেফারেন্স সদস্য (ঐচ্ছিক)' }}</label>
                    <select id="referrer_member_id" name="referrer_member_id">
                        <option value="">{{ $lang === 'en' ? 'No referrer' : 'রেফারেন্স নেই' }}</option>
                        @foreach($referrers as $referrer)
                            <option value="{{ $referrer->id }}" {{ old('referrer_member_id') == $referrer->id ? 'selected' : '' }}>{{ $referrer->member_id }} — {{ $lang === 'en' ? ($referrer->name ?: $referrer->name_bn) : ($referrer->name_bn ?: $referrer->name) }}</option>
                        @endforeach
                    </select>
                    <small class="loan-apply-help">{{ $lang === 'en' ? 'The society will verify the referral and confirm any bonus.' : 'সমিতি রেফারেন্স যাচাই করে প্রযোজ্য বোনাস নিশ্চিত করবে।' }}</small>
                    @error('referrer_member_id') <div class="loan-field-error">{{ $message }}</div> @enderror
                </div>
                <div class="loan-referral-preview" id="referralPreview" hidden>
                    <strong>{{ $lang === 'en' ? 'Referral bonus estimate' : 'রেফারেন্স বোনাসের আনুমানিক হিসাব' }}</strong>
                    <span>{{ $lang === 'en' ? 'Profit amount' : 'লাভের পরিমাণ' }}: <b id="referralProfitPreview">৳০</b></span>
                    <span>{{ $lang === 'en' ? 'Bonus rate' : 'বোনাস হার' }}: <b>{{ number_format((float) $referralBonusRate, 2) }}%</b></span>
                    <span>{{ $lang === 'en' ? 'Referrer receives' : 'রেফারেন্স সদস্য পাবেন' }}: <b id="referralAmountPreview">৳০</b></span>
                    <small>{{ $lang === 'en' ? 'Calculated on loan profit and credited to the selected referring member after committee approval.' : 'লোনের লাভের ওপর হিসাব হবে এবং কমিটি অনুমোদনের পর নির্বাচিত রেফারেন্স সদস্যের হিসাবে জমা হবে।' }}</small>
                </div>
                <div class="loan-field">
                    <label for="guarantor_name">{{ $lang === 'en' ? 'Guarantor name (optional)' : 'জামিনদারের নাম (ঐচ্ছিক)' }}</label>
                    <input id="guarantor_name" name="guarantor_name" maxlength="100" value="{{ old('guarantor_name') }}">
                    @error('guarantor_name') <div class="loan-field-error">{{ $message }}</div> @enderror
                </div>
                <div class="loan-field">
                    <label for="guarantor_phone">{{ $lang === 'en' ? 'Guarantor phone (optional)' : 'জামিনদারের ফোন (ঐচ্ছিক)' }}</label>
                    <input id="guarantor_phone" name="guarantor_phone" maxlength="15" inputmode="tel" value="{{ old('guarantor_phone') }}">
                    @error('guarantor_phone') <div class="loan-field-error">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="loan-submit">✅ {{ $lang === 'en' ? 'Submit application' : 'আবেদন জমা দিন' }}</button>
            </form>
        </div>
        <aside class="loan-steps-card">
            <h3>{{ $lang === 'en' ? 'How it works' : 'ধাপে ধাপে' }}</h3>
            <ol class="loan-steps">
                <li><b>1</b><span>{{ $lang === 'en' ? 'Enter the amount and repayment period.' : 'লোনের পরিমাণ ও কিস্তির মেয়াদ দিন।' }}</span></li>
                <li><b>2</b><span>{{ $lang === 'en' ? 'Review the estimated installment and submit.' : 'আনুমানিক কিস্তি দেখে আবেদন জমা দিন।' }}</span></li>
                <li><b>3</b><span>{{ $lang === 'en' ? 'Track pending, approved or rejected status under My Loans.' : 'আমার লোন পাতায় অপেক্ষমাণ, অনুমোদিত বা বাতিল অবস্থা দেখুন।' }}</span></li>
                <li><b>4</b><span>{{ $lang === 'en' ? 'After approval and disbursement, open and print the official receipt.' : 'অনুমোদন ও টাকা বিতরণের পর অফিসিয়াল রসিদ খুলে প্রিন্ট করুন।' }}</span></li>
            </ol>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
(() => {
    const amountInput = document.getElementById('principal_amount');
    const monthsInput = document.getElementById('duration_months');
    const referrerInput = document.getElementById('referrer_member_id');
    const bonusRate = {{ (float) $referralBonusRate }};
    const total = document.getElementById('totalPreview');
    const installment = document.getElementById('installmentPreview');
    const referralBox = document.getElementById('referralPreview');
    const referralProfit = document.getElementById('referralProfitPreview');
    const referralAmount = document.getElementById('referralAmountPreview');
    const money = value => '৳' + Math.round(value).toLocaleString('{{ $lang === 'en' ? 'en-US' : 'bn-BD' }}');
    const update = () => {
        const principal = Number(amountInput.value) || 0;
        const months = Number(monthsInput.value) || 0;
        const rate = Number(monthsInput.selectedOptions[0]?.dataset.rate) || 0;
        document.getElementById('profitRateDisplay').value = months ? rate.toLocaleString('{{ $lang === 'en' ? 'en-US' : 'bn-BD' }}') + '%' : '—';
        const payable = principal + (principal * rate / 100);
        total.textContent = money(payable);
        installment.textContent = money(months ? payable / months : 0);
        const hasReferrer = Boolean(referrerInput.value);
        const profit = Math.max(0, payable - principal);
        referralBox.hidden = !(hasReferrer && principal > 0 && months > 0 && profit > 0);
        referralProfit.textContent = money(profit);
        referralAmount.textContent = money(profit * bonusRate / 100);
    };
    amountInput.addEventListener('input', update);
    monthsInput.addEventListener('change', update);
    referrerInput.addEventListener('change', update);
    update();
})();
</script>
@endpush
