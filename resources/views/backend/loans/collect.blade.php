@extends('backend.master')

@section('title', 'লোন আদায়')

@section('content')
<div class="content">
    <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-create.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-loans-collect.css') }}">

    <div class="page-header">
        <div>
            <h2 class="page-title">লোন আদায়</h2>
            <p class="page-sub">সদস্য বা বহিরাগত ঋণগ্রহীতার কিস্তি, বকেয়া এবং জরিমানা গ্রহণ করুন</p>
        </div>
        <a href="{{ route('backend.loans.index') }}" class="btn-cancel"><i class="fas fa-arrow-left"></i> লোন তালিকা</a>
    </div>

    @if($errors->any())
        <div class="loan-collect-error"><strong>তথ্যগুলো ঠিক করে আবার চেষ্টা করুন:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="loan-collect-layout">
        <section class="section-card">
            <div class="section-head"><i class="fas fa-money-check-alt"></i><span>আদায়ের তথ্য</span></div>
            <div class="section-body">
                <form method="POST" action="{{ route('backend.loans.pay') }}" id="loanCollectionForm">
                    @csrf
                    <div class="f-row">
                        <div class="f-col full">
                            <label class="f-label" for="collectionType">আদায়ের ধরন <span class="req">*</span></label>
                            <select name="collection_type" id="collectionType" class="f-input f-select" required>
                                <option value="loan_repayment" {{ old('collection_type', 'loan_repayment') === 'loan_repayment' ? 'selected' : '' }}>কিস্তি / বকেয়া জমা</option>
                                <option value="loan_penalty" {{ old('collection_type') === 'loan_penalty' ? 'selected' : '' }}>লোনের জরিমানা</option>
                            </select>
                            <small class="field-help">সুপারঅ্যাডমিন/কমিটি যাচাই করে অনুমোদন করলে কিস্তির হিসাব আপডেট হবে। জরিমানা আলাদা থাকবে।</small>
                        </div>
                    </div>

                    <div class="f-row">
                        <div class="f-col full">
                            <label class="f-label" for="loanSelect">ঋণগ্রহীতার লোন নির্বাচন করুন <span class="req">*</span></label>
                            <input type="search" id="loanSearch" class="f-input" placeholder="লোন নম্বর, সদস্য বা গ্রাহকের নাম লিখে খুঁজুন" autocomplete="off">
                            <select name="loan_id" id="loanSelect" class="f-input f-select" required style="margin-top:8px">
                                <option value="">-- লোন বেছে নিন --</option>
                                @foreach($loans as $loan)
                                    <option value="{{ $loan->id }}" data-search="{{ strtolower($loan->loan_id . ' ' . $loan->borrower_name . ' ' . $loan->borrower_phone) }}" data-name="{{ $loan->borrower_name }}" data-phone="{{ $loan->borrower_phone }}" data-type="{{ $loan->borrower_type }}" data-principal="{{ $loan->principal_amount }}" data-payable="{{ $loan->total_payable }}" data-paid="{{ $loan->paid_amount }}" data-remaining="{{ $loan->remaining_amount }}" data-monthly="{{ $loan->monthly_installment }}" {{ old('loan_id') == $loan->id ? 'selected' : '' }}>
                                        {{ $loan->loan_id }} — {{ $loan->borrower_name }} — বাকি ৳{{ number_format($loan->remaining_amount, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('loan_id')<small class="field-error">{{ $message }}</small>@enderror
                        </div>
                    </div>

                    <div id="loanSummary" class="loan-summary" hidden>
                        <div><span>ঋণগ্রহীতা</span><strong id="borrowerValue"></strong></div>
                        <div><span>মূল লোন</span><strong id="principalValue"></strong></div>
                        <div><span>মোট পরিশোধযোগ্য</span><strong id="payableValue"></strong></div>
                        <div><span>এ পর্যন্ত জমা</span><strong id="paidValue"></strong></div>
                        <div class="loan-summary-due"><span>বর্তমান বকেয়া</span><strong id="remainingValue"></strong></div>
                    </div>

                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label" for="amount">আদায়ের পরিমাণ (৳) <span class="req">*</span></label>
                            <input type="number" name="amount" id="amount" value="{{ old('amount') }}" min="0.01" step="0.01" required class="f-input" placeholder="যেমন: ৫,০০০">
                            <small id="amountHelp" class="field-help">নির্বাচিত লোনের বকেয়ার বেশি নেওয়া যাবে না।</small>
                            @error('amount')<small class="field-error">{{ $message }}</small>@enderror
                        </div>
                        <div class="f-col">
                            <label class="f-label" for="paymentDate">তারিখ <span class="req">*</span></label>
                            <input type="date" name="payment_date" id="paymentDate" value="{{ old('payment_date', now()->toDateString()) }}" required class="f-input">
                        </div>
                    </div>

                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label" for="paymentMethod">পেমেন্ট মাধ্যম <span class="req">*</span></label>
                            <select name="payment_method" id="paymentMethod" class="f-input f-select" required>
                                <option value="cash">নগদ</option><option value="bkash">bKash</option><option value="nagad">Nagad</option><option value="bank">ব্যাংক</option><option value="other">অন্যান্য</option>
                            </select>
                        </div>
                        <div class="f-col">
                            <label class="f-label" for="note">মন্তব্য / রেফারেন্স</label>
                            <input type="text" name="note" id="note" value="{{ old('note') }}" class="f-input" maxlength="500" placeholder="ঐচ্ছিক">
                        </div>
                    </div>

                    <div class="loan-collect-actions">
                        <a href="{{ route('backend.loans.index') }}" class="btn-cancel">বাতিল</a>
                        <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> যাচাইয়ের জন্য জমা দিন</button>
                    </div>
                </form>
            </div>
        </section>

        <aside class="loan-collect-help">
            <i class="fas fa-info-circle"></i>
            <h3>রসিদ ও হিসাব</h3>
            <p>অনুরোধ পাঠালে একটি নম্বরযুক্ত রসিদ/স্লিপ তৈরি হবে। অনুমোদনের আগে এটি চূড়ান্ত জমা হিসেবে গণ্য হবে না।</p>
            <p>অনুমোদনের পর কিস্তির পরিশোধিত অঙ্ক ও বকেয়া আপডেট হবে। জরিমানা লোনের কিস্তির হিসাব থেকে আলাদা থাকবে।</p>
        </aside>
    </div>
</div>

<script>
    const loanSelect = document.getElementById('loanSelect');
    const loanSearch = document.getElementById('loanSearch');
    const collectionType = document.getElementById('collectionType');
    const loanSummary = document.getElementById('loanSummary');
    const amountInput = document.getElementById('amount');
    const savedLoans = Array.from(loanSelect.options).slice(1).map(option => ({ value: option.value, text: option.text, search: option.dataset.search, data: { ...option.dataset } }));
    const money = value => '৳' + Number(value || 0).toLocaleString('en-BD', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function filterLoans() {
        const query = loanSearch.value.trim().toLocaleLowerCase();
        const current = loanSelect.value;
        loanSelect.replaceChildren(new Option('-- লোন বেছে নিন --', ''));
        savedLoans.filter(loan => loan.search.includes(query)).forEach(loan => {
            const option = new Option(loan.text, loan.value);
            Object.entries(loan.data).forEach(([key, value]) => option.dataset[key] = value);
            loanSelect.add(option);
        });
        if (savedLoans.some(loan => loan.value === current && loan.search.includes(query))) loanSelect.value = current;
        updateLoanDetails();
    }

    function updateLoanDetails() {
        const loan = loanSelect.selectedOptions[0];
        if (!loan?.value) { loanSummary.hidden = true; return; }
        loanSummary.hidden = false;
        document.getElementById('borrowerValue').textContent = `${loan.dataset.name} (${loan.dataset.type === 'external' ? 'বহিরাগত' : 'সদস্য'})`;
        document.getElementById('principalValue').textContent = money(loan.dataset.principal);
        document.getElementById('payableValue').textContent = money(loan.dataset.payable);
        document.getElementById('paidValue').textContent = money(loan.dataset.paid);
        document.getElementById('remainingValue').textContent = money(loan.dataset.remaining);
        amountInput.max = collectionType.value === 'loan_repayment' ? loan.dataset.remaining : '';
        document.getElementById('amountHelp').textContent = collectionType.value === 'loan_penalty'
            ? 'জরিমানার সম্পূর্ণ অঙ্ক লিখুন; এটি লোনের বকেয়া থেকে কমবে না।'
            : `সর্বোচ্চ জমা ${money(loan.dataset.remaining)}।`;
    }

    loanSearch.addEventListener('input', filterLoans);
    loanSelect.addEventListener('change', updateLoanDetails);
    collectionType.addEventListener('change', updateLoanDetails);
    updateLoanDetails();
</script>
@endsection
