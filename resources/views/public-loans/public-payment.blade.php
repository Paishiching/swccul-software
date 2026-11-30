<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>বহিরাগত লোন আদায়</title>
    <link rel="stylesheet" href="{{ asset('resources/css/pages/public/public-external-loan-collect.css') }}">
</head>
<body>
<main class="public-collect-page">
    <header class="public-brand">
        <img src="{{ $logo }}" alt="সমিতির লোগো">
        <div><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span></div>
    </header>

    <div class="page-header">
        <div><h1 class="page-title">লোন আদায়</h1><p class="page-sub">বহিরাগত ঋণগ্রহীতার কিস্তি ও বকেয়া জমার অনুরোধ পাঠান</p></div>
        <a href="{{ route('external-loans.login') }}" class="btn-cancel">গ্রাহক লগইন</a>
    </div>

    @if($errors->any())<div class="loan-collect-error"><strong>তথ্যগুলো ঠিক করে আবার চেষ্টা করুন:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="loan-collect-layout">
        <section class="section-card">
            <div class="section-head"><span class="section-icon">▣</span><span>আদায়ের তথ্য</span></div>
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
                        <div class="f-row"><div class="f-col"><label class="f-label" for="paymentPlan">কিস্তি জমার ধরন <span class="req">*</span></label><select name="payment_plan" id="paymentPlan" class="f-input f-select" required><option value="one_month">১ মাসের কিস্তি</option><option value="two_months">২ মাস একসাথে</option><option value="partial">আংশিক জমা</option></select></div><div class="f-col"><label class="f-label" for="partialAmount">জমার পরিমাণ (৳) <span class="req">*</span></label><input type="number" name="partial_amount" id="partialAmount" class="f-input amount-input" min="1" step="0.01" inputmode="decimal" placeholder="৳ পরিমাণ লিখুন" required readonly><small id="amountHelp" class="field-help">নির্বাচিত কিস্তির পরিমাণ স্বয়ংক্রিয়ভাবে বসবে।</small>@error('partial_amount')<small class="field-error">{{ $message }}</small>@enderror</div></div>
                        <div class="f-row"><div class="f-col"><label class="f-label" for="paymentMethod">পেমেন্ট মাধ্যম <span class="req">*</span></label><select name="payment_method" id="paymentMethod" class="f-input f-select" required><option value="">মাধ্যম বাছুন</option><option value="bkash" @selected(old('payment_method') === 'bkash')>bKash</option><option value="nagad" @selected(old('payment_method') === 'nagad')>Nagad</option><option value="bank" @selected(old('payment_method') === 'bank')>ব্যাংক</option><option value="cash" @selected(old('payment_method') === 'cash')>নগদ</option></select></div><div class="f-col"><label class="f-label" for="paymentDate">তারিখ <span class="req">*</span></label><input type="date" name="transaction_date" id="paymentDate" value="{{ old('transaction_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="f-input"></div></div>
                        <div class="f-row"><div class="f-col"><label class="f-label" for="senderNumber">যে নম্বর / অ্যাকাউন্ট থেকে পাঠিয়েছেন</label><input name="sender_number" id="senderNumber" value="{{ old('sender_number') }}" maxlength="30" class="f-input" placeholder="ঐচ্ছিক"></div><div class="f-col"><label class="f-label" for="reference">মন্তব্য / রেফারেন্স</label><input name="reference" id="reference" value="{{ old('reference') }}" maxlength="100" class="f-input" placeholder="TxnID বা মন্তব্য"></div></div>
                        <div class="f-row"><div class="f-col full"><label class="f-label" for="paymentProof">পেমেন্টের প্রমাণ <small>(ঐচ্ছিক, সর্বোচ্চ ৫ MB)</small></label><input name="payment_proof" id="paymentProof" type="file" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" class="f-input">@error('payment_proof')<small class="field-error">{{ $message }}</small>@enderror</div></div>
                        <small class="field-help approval-help">কমিটি যাচাই ও অনুমোদনের পরই কিস্তি লোনের হিসাবে যোগ হবে।</small>
                    </div>
                    <small id="submitHelp" class="field-help submit-help">জমার অনুরোধ পাঠাতে আগে তালিকা থেকে একটি লোন নির্বাচন করুন।</small>
                    <div class="loan-collect-actions"><a href="{{ route('external-loans.login') }}" class="btn-cancel">বাতিল</a><button type="submit" class="btn-submit" id="submitPayment" disabled><span aria-hidden="true">➤</span> যাচাইয়ের জন্য জমা দিন</button></div>
                </form>
            </div>
        </section>

        <aside class="loan-collect-help"><span class="help-icon">ⓘ</span><h3>রসিদ ও হিসাব</h3><p>১ মাস, ২ মাস একসাথে অথবা নিজের সামর্থ্য অনুযায়ী আংশিক টাকা জমা দিতে পারবেন।</p><p>আংশিক জমার অঙ্ক বর্তমান বকেয়ার বেশি হতে পারবে না।</p><p>অনুরোধ পাঠালে একটি নম্বরযুক্ত রসিদ তৈরি হবে। অনুমোদনের পর কিস্তির পরিশোধিত অঙ্ক ও বকেয়া আপডেট হবে।</p></aside>
    </div>
    <footer class="page-foot">অনুরোধ পাঠানোর পর রসিদ দেখা ও সংরক্ষণ করা যাবে।</footer>
</main>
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
    clearSelection();
})();
</script>
</body></html>
