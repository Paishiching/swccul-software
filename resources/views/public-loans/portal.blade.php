<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>আমার লোন ড্যাশবোর্ড</title>
    <link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-portal.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-shell.css') }}">
</head>
<body>
<div class="portal-layout">
    @include('public-loans.partials.sidebar', ['active' => 'dashboard'])
    <main class="portal-main"><div class="portal-shell">
    <header class="portal-header">
        <button class="mobile-menu-button" type="button" onclick="document.body.classList.toggle('sidebar-open')">☰</button>
        <span class="top-title">আমার ড্যাশবোর্ড</span>
        <a class="primary-button" href="{{ route('public-loans.create') }}">＋ নতুন লোনের আবেদন</a>
    </header>

    <section class="welcome"><div><span class="eyebrow">ব্যক্তিগত লোন ড্যাশবোর্ড</span><h1>স্বাগতম, {{ $account->name }}</h1><p>মোবাইল: {{ $account->phone }} · আপনার আবেদন ও পরিশোধের তথ্য এখানে দেখতে পারবেন।</p></div>@if($loans->first()?->public_application_token)<a class="secondary-button" href="{{ route('public-loans.receipt', $loans->first()->public_application_token) }}">সর্বশেষ আবেদন রসিদ</a>@endif</section>

    @if(session('success'))<div class="alert success">✓ {{ session('success') }} @if(session('payment_transaction_id'))<a href="{{ route('external-loans.payment-receipt', session('payment_transaction_id')) }}">রসিদ দেখুন</a>@endif</div>@endif
    @if(session('initial_password'))<div class="alert credential-alert"><b>আপনার লগইন তথ্য</b><span>মোবাইল: {{ $account->phone }}</span><span>প্রথম পাসওয়ার্ড: <strong>{{ session('initial_password') }}</strong> · এটি নিরাপদে লিখে রাখুন এবং পরে পাসওয়ার্ড বদলে নিন।</span></div>@endif
    @if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif

    @php
        $approvedLoans = $loans->whereIn('status', ['active', 'overdue', 'completed']);
        $principalTotal = $approvedLoans->sum('principal_amount');
        $paidTotal = $approvedLoans->sum('paid_amount');
        $dueTotal = $approvedLoans->sum('remaining_amount');
    @endphp
    <section class="summary-grid">
        <article><span>অনুমোদিত মোট লোন</span><b>৳{{ number_format($principalTotal, 2) }}</b></article>
        <article class="positive"><span>মোট জমা</span><b>৳{{ number_format($paidTotal, 2) }}</b></article>
        <article class="due"><span>মোট বাকি</span><b>৳{{ number_format($dueTotal, 2) }}</b></article>
        <article><span>মোট আবেদন</span><b>{{ $loans->count() }}টি</b></article>
    </section>

    <div class="content-grid">
        <section class="panel">
            <div class="panel-heading"><div><h2>আমার লোন ও আবেদন</h2><p>আবেদন, অনুমোদন এবং বকেয়ার অবস্থা</p></div><span class="count">{{ $loans->count() }}</span></div>
            @forelse($loans as $loan)
                <article class="loan-card">
                    <div class="loan-top"><div><span class="loan-number">{{ $loan->loan_id }}</span><small>{{ $loan->created_at?->format('d M Y') }}</small></div><span class="status {{ in_array($loan->status, ['active','overdue','completed']) ? 'approved' : ($loan->status === 'pending' ? 'pending' : 'rejected') }}">{{ ['pending' => 'যাচাই চলছে', 'active' => 'চলমান', 'overdue' => 'বকেয়া', 'completed' => 'পরিশোধ সম্পন্ন', 'rejected' => 'অনুমোদিত হয়নি'][$loan->status] ?? $loan->status }}</span></div>
                    <div class="loan-values"><div><small>লোনের পরিমাণ</small><b>৳{{ number_format($loan->principal_amount, 2) }}</b></div><div><small>মোট পরিশোধযোগ্য</small><b>৳{{ number_format($loan->total_payable, 2) }}</b></div><div><small>জমা হয়েছে</small><b class="green">৳{{ number_format($loan->paid_amount, 2) }}</b></div><div><small>এখনো বাকি</small><b class="red">৳{{ number_format($loan->remaining_amount, 2) }}</b></div><div><small>মেয়াদ</small><b>{{ $loan->duration_months }} মাস</b></div><div><small>মাসিক কিস্তি</small><b>৳{{ number_format($loan->monthly_installment, 2) }}</b></div></div>
                    <div class="loan-actions"><a class="secondary-button" href="{{ route('external-loans.loan-receipt', $loan->id) }}">লোন হিসাব / রসিদ</a>@if($loan->public_application_token)<a class="secondary-button" href="{{ route('public-loans.receipt', $loan->public_application_token) }}">আবেদন রসিদ</a>@endif @if(in_array($loan->status, ['active','overdue']))<button class="primary-button pay-select" type="button" data-loan="{{ $loan->id }}" data-due="{{ max(0, (float) $loan->remaining_amount - (float) $transactions->where('loan_id', $loan->id)->where('type', 'loan_installment')->where('status', 'pending')->sum('amount')) }}">কিস্তি জমার অনুরোধ</button>@endif</div>
                </article>
            @empty
                <div class="empty">এখনো কোনো লোন আবেদন পাওয়া যায়নি।</div>
            @endforelse
        </section>

        <aside class="side-column">
            <section class="panel payment-panel" id="paymentFormPanel">
                <div class="panel-heading"><div><h2>লোনের টাকা জমা দিন</h2><p>অনুরোধ অনুমোদনের পর হিসাব আপডেট হবে</p></div></div>
                <form method="POST" action="{{ route('external-loans.payments') }}" class="payment-form">
                    @csrf
                    <label>লোন নির্বাচন করুন<select name="loan_id" id="paymentLoan" required><option value="">চলমান লোন বাছাই করুন</option>@foreach($loans->whereIn('status', ['active','overdue']) as $loan)<option value="{{ $loan->id }}" data-due="{{ max(0, (float) $loan->remaining_amount - (float) $transactions->where('loan_id', $loan->id)->where('type', 'loan_installment')->where('status', 'pending')->sum('amount')) }}" data-installment="{{ $loan->monthly_installment }}">{{ $loan->loan_id }} · বাকি ৳{{ number_format($loan->remaining_amount, 2) }}</option>@endforeach</select></label>
                    <label>কিস্তি দেওয়ার ধরন<select name="installment_months" id="installmentMonths" required><option value="1">প্রতি মাসের ১টি কিস্তি</option><option value="2">২ মাসের কিস্তি একসাথে</option></select></label>
                    <label>জমার পরিমাণ<input id="paymentAmount" type="text" readonly placeholder="লোন ও কিস্তি বাছাই করুন"><small>নির্বাচিত কিস্তির ভিত্তিতে পরিমাণ হিসাব হবে।</small></label>
                    <label>যে মাধ্যমে পাঠিয়েছেন<select name="payment_method" required><option value="">মাধ্যম বাছাই করুন</option><option value="bkash">bKash</option><option value="nagad">Nagad</option><option value="bank">Bank</option><option value="cash">Cash</option></select></label>
                    <label>লেনদেন / রেফারেন্স নম্বর <small>(ঐচ্ছিক)</small><input name="reference" maxlength="100" placeholder="TxnID বা রেফারেন্স"></label>
                    <button class="primary-button wide-button" type="submit">জমার অনুরোধ পাঠান</button>
                    <p class="fine-print">অনুরোধ যাচাই হওয়ার পর অনুমোদন দেওয়া হবে। অনুমোদনের আগে বকেয়া কমবে না।</p>
                </form>
            </section>
            <section class="panel">
                <div class="panel-heading"><div><h2>জমার অনুরোধ ও রসিদ</h2><p>আপনার লোন লেনদেনের তালিকা</p></div></div>
                <div class="transactions">
                    @forelse($transactions as $transaction)
                        <div class="transaction-row"><span class="tx-icon">৳</span><div class="tx-info"><b>{{ $transaction->type === 'loan_disburse' ? 'লোন বিতরণ' : 'লোন কিস্তি জমা' }}</b><small>{{ $transaction->transaction_date?->format('d M Y') }} · {{ $transaction->loan?->loan_id }}</small></div><div class="tx-amount"><b>৳{{ number_format($transaction->amount, 2) }}</b><span class="{{ $transaction->status === 'paid' ? 'green' : ($transaction->status === 'pending' ? 'amber' : 'red') }}">{{ $transaction->status === 'paid' ? 'অনুমোদিত' : ($transaction->status === 'pending' ? 'যাচাই চলছে' : 'বাতিল') }}</span>@if($transaction->receipt_number)<a href="{{ route('external-loans.payment-receipt', $transaction->id) }}">রসিদ দেখুন</a>@endif</div></div>
                    @empty<div class="empty small-empty">এখনো কোনো জমা নেই।</div>@endforelse
                </div>
            </section>
            <div class="link-note"><b>আপনার লগইন তথ্য নিরাপদে রাখুন</b><span>ফোন নম্বর ও পাসওয়ার্ড দিয়ে পরে আবার লগইন করতে পারবেন।</span></div>
        </aside>
    </div>
    <footer>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ · নিরাপদ আবেদন পোর্টাল</footer>
</div></main></div>
<script>
document.querySelectorAll('.pay-select').forEach(button => button.addEventListener('click', () => {
    const select = document.getElementById('paymentLoan');
    select.value = button.dataset.loan;
    document.getElementById('installmentMonths').value = '1';
    updatePaymentAmount();
    document.getElementById('paymentFormPanel').scrollIntoView({behavior: 'smooth', block: 'center'});
}));
function updatePaymentAmount() {
    const loan = document.getElementById('paymentLoan')?.selectedOptions[0];
    const due = Number(loan?.dataset.due) || 0;
    const installment = Number(loan?.dataset.installment) || 0;
    const months = Number(document.getElementById('installmentMonths')?.value) || 1;
    const amount = Math.min(installment * months, due);
    document.getElementById('paymentAmount').value = amount > 0 ? '৳' + amount.toLocaleString('bn-BD', {minimumFractionDigits: 2, maximumFractionDigits: 2}) : '';
}
document.getElementById('paymentLoan')?.addEventListener('change', updatePaymentAmount);
document.getElementById('installmentMonths')?.addEventListener('change', updatePaymentAmount);
</script>
</body>
</html>
