@extends(($memberPortalReceipt ?? false) ? 'member.layouts.app' : 'backend.master')

@section('title', 'লেনদেন রসিদ')

@section('content')

    <div class="content">

        <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-receipt.css') }}">

        <style>
            .txn-invoice-wrap{max-width:820px;margin:0 auto}
            .txn-invoice{max-width:780px;margin:0 auto;background:#fff;color:#172033;border:1px solid #d9e1ec;border-radius:14px;overflow:hidden;box-shadow:0 8px 30px #10254a12}
            .txn-invoice .txn-brand{display:flex;align-items:center;gap:16px;padding:20px 24px;background:#1769d2;color:#fff}
            .txn-invoice .txn-brand img{width:70px;height:70px;object-fit:contain;border-radius:50%;background:#fff;flex:0 0 70px}
            .txn-invoice .txn-brand strong,.txn-invoice .txn-brand span{display:block;color:#fff}
            .txn-invoice .txn-brand strong{font-size:17px;line-height:1.45}
            .txn-invoice .txn-brand span{font-size:12px;margin-top:5px;opacity:.85}
            .txn-invoice .txn-title{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:18px 24px;border-bottom:1px solid #e4eaf2}
            .txn-invoice .txn-title h1{font-size:18px;margin:0 0 5px;color:#172033}
            .txn-invoice .txn-title p{font-size:12px;margin:0;color:#64748b}
            .txn-invoice .txn-status{padding:7px 11px;border-radius:30px;white-space:nowrap;background:#fff2c9;color:#8a5a00;font-size:11px;font-weight:700}
            .txn-invoice .txn-status.approved{background:#dcfce7;color:#15803d}
            .txn-invoice .txn-status.rejected{background:#fee2e2;color:#b91c1c}
            .txn-invoice .txn-notice{margin:14px 24px 0;padding:11px 13px;background:#fff7df;border:1px solid #f2d27a;border-radius:9px;font-size:12px;line-height:1.6}
            .txn-invoice .txn-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;margin:0;padding:10px 24px}
            .txn-invoice .txn-grid>div{min-width:0;padding:11px 8px;border-bottom:1px solid #edf1f6}
            .txn-invoice .txn-grid>div.full{grid-column:1/-1}
            .txn-invoice .txn-grid dt{font-size:10px;color:#738198}
            .txn-invoice .txn-grid dd{margin:5px 0 0;font-size:13px;font-weight:700;overflow-wrap:anywhere;color:#172033}
            .txn-invoice .txn-summary{padding:14px 24px 8px}
            .txn-invoice .txn-summary h2{margin:0 0 9px;font-size:13px;color:#172033}
            .txn-invoice .txn-summary table{width:100%;border-collapse:collapse;font-size:11px}
            .txn-invoice .txn-summary th,.txn-invoice .txn-summary td{border:1px solid #ccd6e3;padding:9px 10px;text-align:left}
            .txn-invoice .txn-summary th{background:#f0f3f7;font-weight:700}
            .txn-invoice .txn-summary .amount{text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
            .txn-invoice .txn-summary tfoot td{font-weight:800;background:#f4f6f9}
            .txn-invoice .txn-signatures{display:flex;justify-content:space-between;gap:30px;padding:42px 32px 28px;color:#42516a;font-size:11px}
            .txn-invoice .signature-item{position:relative;width:40%;text-align:center;padding-top:8px;border-top:1px solid #77849a}
            .txn-invoice .signature-item img{position:absolute;width:min(112px,72%);height:48px;object-fit:contain;left:50%;bottom:calc(100% - 10px);transform:translateX(-50%);pointer-events:none}
            .txn-invoice .txn-foot{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 24px;background:#f4f6f9;color:#8793a4;font-size:10px}
            .receipt-wrap{background:transparent;border:0;border-radius:0;box-shadow:none;overflow:visible}
            .receipt-exporting-image .receipt-image-excluded{display:none!important}
            .receipt-exporting-image .receipt-actions{display:none!important}
            @media(max-width:560px){
                .txn-invoice .txn-brand{padding:15px}
                .txn-invoice .txn-brand img{width:56px;height:56px;flex-basis:56px}
                .txn-invoice .txn-brand strong{font-size:13px}
                .txn-invoice .txn-brand span{font-size:10px}
                .txn-invoice .txn-title{padding:16px;align-items:flex-start;flex-direction:column}
                .txn-invoice .txn-grid{padding:8px 14px}
                .txn-invoice .txn-grid dd{font-size:11px}
                .txn-invoice .txn-notice{margin:12px 14px 0}
                .txn-invoice .txn-summary{padding:12px 14px 6px}
                .txn-invoice .txn-summary th,.txn-invoice .txn-summary td{padding:8px 6px;font-size:10px}
                .txn-invoice .txn-signatures{padding:22px 18px 24px}
                .txn-invoice .txn-foot{padding:12px 14px;align-items:flex-start;flex-direction:column}
            }
            @media print{
                .txn-invoice{width:100%;max-width:none;border:0;border-radius:0;box-shadow:none}
                .txn-invoice .receipt-image-excluded{display:none!important}
                .txn-invoice .txn-brand,.txn-invoice .txn-foot{-webkit-print-color-adjust:exact;print-color-adjust:exact}
                .txn-invoice .txn-summary tr{break-inside:avoid}
                .receipt-wrap{border:0!important;background:#fff!important;box-shadow:none!important;border-radius:0!important}
            }
        </style>

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ ($memberPortalReceipt ?? false) ? ($memberReceiptBackUrl ?? route('member.transactions')) : route('backend.transactions.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="লেনদেন রসিদ" data-en="Transaction Receipt">লেনদেন রসিদ</h2>
                    <p style="font-size:11px;color:var(--text3)" data-bn="রসিদ নম্বর দিয়ে লেনদেন খুঁজুন" data-en="Search transaction by receipt number">রসিদ নম্বর দিয়ে লেনদেন খুঁজুন</p>
                </div>
            </div>
            @if($transaction)
                <button onclick="window.print()" class="btn-print no-print">
                    <i class="fas fa-print" style="font-size:12px"></i>
                    <span data-bn="প্রিন্ট করুন" data-en="Print">প্রিন্ট করুন</span>
                </button>
            @endif
        </div>

        @if(session('success'))
            <div class="section-card no-print" style="padding:12px 14px;color:var(--green);border-color:var(--green);font-size:12px"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        {{-- Admin receipt lookup; member receipts are always owner-scoped. --}}
        @unless($memberPortalReceipt ?? false)
        <div class="section-card no-print">
            <div class="section-head">
                <i class="fas fa-search"></i>
                <span data-bn="রসিদ খুঁজুন" data-en="Search Receipt">রসিদ খুঁজুন</span>
            </div>
            <div class="section-body">
                <form method="GET" action="{{ route('backend.transactions.receipt') }}">
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col" style="flex:2;min-width:200px">
                            <label class="f-label">
                                <span data-bn="রসিদ নম্বর" data-en="Receipt Number">রসিদ নম্বর</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="text" name="receipt_number"
                                   value="{{ $transaction?->receipt_number ?? request('receipt_number') }}"
                                   class="f-input"
                                   placeholder="যেমন: RCP-20240601-0001"
                                   style="font-family:var(--mono);text-transform:uppercase"
                                   oninput="this.value=this.value.toUpperCase()"
                                   autofocus>
                        </div>
                        <div class="f-col" style="flex:0;min-width:auto;display:flex;align-items:flex-end">
                            <button type="submit" class="btn-search" style="width:100%">
                                <i class="fas fa-search" style="font-size:12px"></i>
                                <span data-bn="খুঁজুন" data-en="Search">খুঁজুন</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endunless

        {{-- Receipt Result --}}
        @if((($memberPortalReceipt ?? false) && $transaction) || request()->filled('receipt_number') || request()->filled('transaction_id'))
            @if($transaction)

                @php
                    $configuredLogo = \App\Models\Setting::get('logo_main');
                    $receiptLogo = $configuredLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($configuredLogo)
                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($configuredLogo)
                        : asset('assets/logo/society-receipt-logo.jpg');

                    $receiptLoan = $transaction->loan;
                    $profitAmount = $receiptLoan ? max(0, (float) $receiptLoan->total_payable - (float) $receiptLoan->principal_amount) : null;
                    $memberName = optional($transaction->member)->name_bn
                        ?: optional($transaction->member)->name
                        ?: ($receiptLoan?->borrower_type === 'external' ? $receiptLoan?->external_name : null);
                    $memberName = $memberName ?: '—';
                    $memberCode = optional($transaction->member)->member_id
                        ?? ($receiptLoan?->borrower_type === 'external' ? 'বহিরাগত' : '—');
                    $methodMap = ['cash' => 'নগদ', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'ব্যাংক'];
                    $methodLabel = $methodMap[$transaction->payment_method] ?? ($transaction->payment_method ?: '—');
                    $typeLabels = [
                        'deposit'          => 'জমা',
                        'withdraw'         => 'উত্তোলন',
                        'loan_installment' => 'ঋণ কিস্তি',
                        'monthly_savings'  => 'মাসিক সঞ্চয়',
                        'loan_disburse'    => 'ঋণ বিতরণ',
                        'referral_bonus'   => 'রেফারেন্স বোনাস',
                        'admission_fee'    => 'ভর্তি ফি',
                        'loan_penalty'     => 'লোনের জরিমানা',
                        'share_penalty'    => 'শেয়ারের জরিমানা',
                    ];
                    $typeLabel = $typeLabels[$transaction->type] ?? $transaction->type;
                    $statusText = $transaction->status === 'pending'
                        ? 'অনুমোদনের অপেক্ষায়'
                        : ($transaction->status === 'paid' ? 'সম্পন্ন' : 'বাতিল');
                    $statusClass = $transaction->status === 'paid' ? 'approved' : ($transaction->status === 'pending' ? '' : 'rejected');
                    $titleText = $receiptLoan
                        ? ($transaction->type === 'loan_disburse' ? 'লোন বিতরণের রসিদ' : 'লোনের লেনদেন রসিদ')
                        : 'লেনদেনের রসিদ';
                    $noticeText = $transaction->status === 'pending'
                        ? 'এই রসিদটি অনুমোদনের অপেক্ষায় আছে। অনুমোদনের পর এটি চূড়ান্ত রসিদ হিসেবে গণ্য হবে।'
                        : ($transaction->status === 'paid'
                            ? 'এই রসিদটি সিস্টেম-জেনারেটেড; লেনদেনের প্রমাণ হিসেবে সংরক্ষণ করুন।'
                            : 'এই লেনদেনটি বাতিল/প্রত্যাখ্যাত হয়েছে। বিস্তারিত জানতে অফিসে যোগাযোগ করুন।');
                    $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y');
                    $identityNumber = $receiptLoan
                        ? ($receiptLoan->borrower_type === 'external' ? $receiptLoan->external_nid : $receiptLoan->member?->nid)
                        : null;
                    $maskedNid = $identityNumber
                        ? str_repeat('•', max(0, strlen($identityNumber) - 4)) . substr($identityNumber, -4)
                        : 'দেওয়া হয়নি';
                @endphp

                <div id="printArea">
                    <div class="receipt-wrap">

                        <div class="txn-invoice-wrap">
                            <article class="txn-invoice" id="txnInvoice">

                                <header class="txn-brand">
                                    <img src="{{ $receiptLogo }}" alt="সমিতির লোগো">
                                    <div>
                                        <strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong>
                                        <span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span>
                                    </div>
                                </header>

                                <div class="txn-title">
                                    <div>
                                        <h1>{{ $titleText }}</h1>
                                        <p>রসিদ নম্বর: <b>{{ $transaction->receipt_number }}</b></p>
                                    </div>
                                    <span class="txn-status receipt-image-excluded {{ $statusClass }}">{{ $statusText }}</span>
                                </div>

                                <div class="txn-notice receipt-image-excluded">{{ $noticeText }}</div>

                                <dl class="txn-grid receipt-image-excluded">
                                    <div><dt>সদস্য আইডি</dt><dd>{{ $memberCode }}</dd></div>
                                    <div><dt>সদস্যের নাম</dt><dd>{{ $memberName }}</dd></div>
                                    <div><dt>লেনদেনের ধরন</dt><dd>{{ $typeLabel }}</dd></div>
                                    <div><dt>পেমেন্ট মাধ্যম</dt><dd>{{ $methodLabel }}</dd></div>
                                    @if($receiptLoan)
                                        <div><dt>লোন নম্বর</dt><dd>{{ $receiptLoan->loan_id }}</dd></div>
                                        <div><dt>পরিশোধের মেয়াদ</dt><dd>{{ $receiptLoan->duration_months }} মাস</dd></div>
                                        <div><dt>ঋণগ্রহীতা</dt><dd>{{ $receiptLoan->borrower_type === 'external' ? ($receiptLoan->external_name ?: '—') : ($receiptLoan->member?->name_bn ?: $receiptLoan->member?->name ?: '—') }}</dd></div>
                                        @if($receiptLoan->referrer)
                                            <div><dt>রেফারেন্স সদস্য</dt><dd>{{ $receiptLoan->referrer->name_bn ?: $receiptLoan->referrer->name }} ({{ $receiptLoan->referrer->member_id }})</dd></div>
                                        @endif
                                    @endif
                                    <div><dt>লেনদেন ID</dt><dd>{{ $transaction->txn_id ?? '—' }}</dd></div>
                                    <div><dt>লেনদেনের তারিখ</dt><dd>{{ $transactionDate }}</dd></div>
                                    @if($receiptLoan)
                                        <div><dt>জাতীয় পরিচয়পত্র</dt><dd>{{ $maskedNid }}</dd></div>
                                        <div><dt>লোন নেওয়ার কারণ</dt><dd>{{ $receiptLoan->purpose ?: '—' }}</dd></div>
                                    @endif
                                    @if($transaction->reference)
                                        <div><dt>রেফারেন্স</dt><dd>{{ $transaction->reference }}</dd></div>
                                    @endif
                                    @if($transaction->balance_after !== null && !$receiptLoan)
                                        <div><dt>সঞ্চয় ব্যালেন্স</dt><dd>৳{{ number_format($transaction->balance_after, 2) }}</dd></div>
                                    @endif
                                    @if($transaction->note)
                                        <div class="full"><dt>মন্তব্য</dt><dd>{{ $transaction->note }}</dd></div>
                                    @endif
                                    <div><dt>রেকর্ড করেছেন</dt><dd>{{ optional($transaction->creator)->name ?? 'System' }} · {{ $transaction->created_at ? $transaction->created_at->format('d M Y, h:i A') : '—' }}</dd></div>
                                    @if($transaction->approver)
                                        <div><dt>অনুমোদন করেছেন</dt><dd>{{ $transaction->approver->name }} · {{ $transaction->approved_at?->format('d M Y, h:i A') }}</dd></div>
                                    @endif
                                </dl>

                                @if($receiptLoan)
                                    <section class="txn-summary">
                                        <h2>লোনের বিবরণ</h2>
                                        <table>
                                            <thead><tr><th>বিবরণ</th><th>তথ্য</th><th class="amount">টাকা</th></tr></thead>
                                            <tbody>
                                                <tr><td>আবেদনকারীর নাম</td><td colspan="2">{{ $memberName }}</td></tr>
                                                <tr>
                                                    <td>{{ $transaction->type === 'loan_disburse' ? 'বিতরণকৃত লোন' : 'মূল লোন' }}</td>
                                                    <td>{{ $transactionDate }}</td>
                                                    <td class="amount">৳{{ number_format($receiptLoan->principal_amount, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>আনুমানিক মুনাফা ({{ number_format((float) $receiptLoan->interest_rate, 2) }}%)</td>
                                                    <td>{{ $receiptLoan->duration_months }} মাস</td>
                                                    <td class="amount">৳{{ number_format($profitAmount, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>মাসিক কিস্তি</td>
                                                    <td>প্রতি মাসে</td>
                                                    <td class="amount">৳{{ number_format($receiptLoan->monthly_installment, 2) }}</td>
                                                </tr>
                                                @if((float) $receiptLoan->paid_amount > 0)
                                                    <tr>
                                                        <td>এ পর্যন্ত জমা</td>
                                                        <td>—</td>
                                                        <td class="amount">৳{{ number_format($receiptLoan->paid_amount, 2) }}</td>
                                                    </tr>
                                                @endif
                                                @if((float) $receiptLoan->remaining_amount > 0 && (float) $receiptLoan->paid_amount > 0)
                                                    <tr>
                                                        <td>এখনো বাকি</td>
                                                        <td>—</td>
                                                        <td class="amount">৳{{ number_format($receiptLoan->remaining_amount, 2) }}</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                            <tfoot><tr><td colspan="2">মোট পরিশোধযোগ্য</td><td class="amount">৳{{ number_format($receiptLoan->total_payable, 2) }}</td></tr></tfoot>
                                        </table>
                                    </section>
                                @else
                                    <section class="txn-summary">
                                        <h2>লেনদেনের বিবরণ</h2>
                                        <table>
                                            <thead><tr><th>বিবরণ</th><th>তারিখ</th><th class="amount">টাকা</th></tr></thead>
                                            <tbody>
                                                <tr><td>সদস্যের নাম</td><td colspan="2">{{ $memberName }}</td></tr>
                                                <tr>
                                                    <td>{{ $typeLabel }}</td>
                                                    <td>{{ $transactionDate }}</td>
                                                    <td class="amount">৳{{ number_format($transaction->amount, 2) }}</td>
                                                </tr>
                                            </tbody>
                                            <tfoot><tr><td colspan="2">মোট</td><td class="amount">৳{{ number_format($transaction->amount, 2) }}</td></tr></tfoot>
                                        </table>
                                    </section>
                                @endif

                                <div class="txn-signatures">
                                    <div class="signature-item">আবেদনকারীর স্বাক্ষর</div>
                                    <div class="signature-item">
                                        <img src="{{ asset('assets/signatures/collector-signature.png') }}" alt="আদায়কারীর স্বাক্ষর">
                                        আদায়কারীর স্বাক্ষর
                                    </div>
                                </div>

                                <footer class="txn-foot receipt-image-excluded">
                                    <span>এই রসিদটি সিস্টেমে তৈরি; রসিদ নম্বরটি সংরক্ষণ করুন।</span>
                                    <b>{{ $transaction->receipt_number }}</b>
                                </footer>

                            </article>
                        </div>

                        {{-- Action row (no print) --}}
                        <div class="receipt-actions no-print">
                            <a href="{{ ($memberPortalReceipt ?? false) ? ($memberReceiptBackUrl ?? route('member.transactions')) : route('backend.transactions.receipt') }}" class="btn-cancel"
                               onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                               onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                                <i class="fas fa-search" style="font-size:11px;margin-right:5px"></i>
                                <span>{{ ($memberPortalReceipt ?? false) ? ($memberReceiptBackLabel ?? 'লেনদেনের ইতিহাস') : 'নতুন খুঁজুন' }}</span>
                            </a>
                            <button onclick="window.print()" class="btn-search"><i class="fas fa-file-pdf"></i> PDF / প্রিন্ট</button>
                            <button type="button" onclick="saveReceiptImage(event)" class="btn-print"><i class="fas fa-image"></i> ছবি সংরক্ষণ</button>
                        </div>
                    </div>
                </div>

            @else

                {{-- ❌ Not found --}}
                <div class="section-card">
                    <div class="section-body">
                        <div class="empty-receipt">
                            <i class="fas fa-receipt"></i>
                            <h3 data-bn="রসিদ পাওয়া যায়নি" data-en="Receipt Not Found">রসিদ পাওয়া যায়নি</h3>
                            <p>
                                <strong style="font-family:var(--mono)">{{ request('receipt_number') }}</strong>
                                <span data-bn="নম্বরে কোনো লেনদেন পাওয়া যায়নি।" data-en="— no transaction found with this number."> নম্বরে কোনো লেনদেন পাওয়া যায়নি।</span>
                            </p>
                            <p style="margin-top:6px;font-size:11px" data-bn="রসিদ নম্বর সঠিকভাবে লিখুন এবং আবার চেষ্টা করুন।" data-en="Please check the receipt number and try again.">রসিদ নম্বর সঠিকভাবে লিখুন এবং আবার চেষ্টা করুন।</p>
                        </div>
                    </div>
                </div>

            @endif

        @else

            {{-- Initial state — no search yet --}}
            <div class="section-card">
                <div class="section-body">
                    <div class="empty-receipt">
                        <i class="fas fa-search" style="font-size:30px"></i>
                        <h3 data-bn="রসিদ নম্বর লিখুন" data-en="Enter Receipt Number">রসিদ নম্বর লিখুন</h3>
                        <p data-bn="উপরের বক্সে রসিদ নম্বর দিয়ে লেনদেন খুঁজুন এবং প্রিন্ট করুন।" data-en="Enter a receipt number above to find and print the transaction.">উপরের বক্সে রসিদ নম্বর দিয়ে লেনদেন খুঁজুন এবং প্রিন্ট করুন।</p>
                    </div>
                </div>
            </div>

        @endif
    </div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/html2canvas.min.js') }}"></script>
<script>
    async function saveReceiptImage(event) {
        const button = event.currentTarget;
        const original = button.innerHTML;
        const receipt = document.querySelector('.receipt-wrap');
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ছবি তৈরি হচ্ছে…';
        try {
            if (receipt) receipt.classList.add('receipt-exporting-image');
            if (document.fonts?.ready) await document.fonts.ready;
            const canvas = await html2canvas(receipt, { scale: Math.min(2, window.devicePixelRatio || 1), backgroundColor: '#ffffff', useCORS: true, logging: false });
            const link = document.createElement('a');
            link.download = 'receipt-{{ $transaction?->receipt_number ?? 'receipt' }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        } catch (error) {
            alert('ছবি তৈরি করা যায়নি। প্রিন্ট অপশন থেকে PDF হিসেবে সংরক্ষণ করুন।');
        } finally {
            if (receipt) receipt.classList.remove('receipt-exporting-image');
            button.disabled = false;
            button.innerHTML = original;
        }
    }
</script>
@endpush
