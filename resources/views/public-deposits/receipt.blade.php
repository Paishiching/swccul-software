<!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>লেনদেন রসিদ · {{ $transaction->receipt_number }}</title>
<style>
    *{box-sizing:border-box}
    body.deposit-receipt-page{margin:0;background:#eef2f7;color:#172033;font-family:'Noto Sans Bengali','Hind Siliguri','SolaimanLipi',system-ui,-apple-system,'Segoe UI',sans-serif;-webkit-font-smoothing:antialiased}
    .public-shell{width:100%;max-width:820px;margin:0 auto;padding:26px 18px 34px}
    .receipt-wrap{max-width:780px;margin:0 auto}
    .txn-invoice{background:#fff;border:1px solid #d9e1ec;border-radius:14px;overflow:hidden;box-shadow:0 8px 30px #10254a12}
    .txn-brand{display:flex;align-items:center;gap:16px;padding:20px 24px;background:#1769d2;color:#fff}
    .txn-brand img{width:70px;height:70px;object-fit:contain;border-radius:50%;background:#fff;flex:0 0 70px}
    .txn-brand strong,.txn-brand span{display:block;color:#fff}
    .txn-brand strong{font-size:17px;line-height:1.45}
    .txn-brand span{font-size:12px;margin-top:5px;opacity:.85}
    .txn-title{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:18px 24px;border-bottom:1px solid #e4eaf2}
    .txn-title h1{font-size:18px;margin:0 0 5px;color:#172033}
    .txn-title p{font-size:12px;margin:0;color:#64748b}
    .txn-status{padding:7px 11px;border-radius:30px;white-space:nowrap;background:#fff2c9;color:#8a5a00;font-size:11px;font-weight:700}
    .txn-status.approved{background:#dcfce7;color:#15803d}
    .txn-status.rejected{background:#fee2e2;color:#b91c1c}
    .txn-notice{margin:14px 24px 0;padding:11px 13px;background:#fff7df;border:1px solid #f2d27a;border-radius:9px;font-size:12px;line-height:1.6}
    .txn-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;margin:0;padding:10px 24px}
    .txn-grid>div{min-width:0;padding:11px 8px;border-bottom:1px solid #edf1f6}
    .txn-grid>div.full{grid-column:1/-1}
    .txn-grid dt{font-size:10px;color:#738198}
    .txn-grid dd{margin:5px 0 0;font-size:13px;font-weight:700;overflow-wrap:anywhere;color:#172033}
    .txn-summary{padding:14px 24px 8px}
    .txn-summary h2{margin:0 0 9px;font-size:13px;color:#172033}
    .txn-summary table{width:100%;border-collapse:collapse;font-size:11px}
    .txn-summary th,.txn-summary td{border:1px solid #ccd6e3;padding:9px 10px;text-align:left}
    .txn-summary th{background:#f0f3f7;font-weight:700}
    .txn-summary .amount{text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
    .txn-summary tfoot td{font-weight:800;background:#f4f6f9}
    .txn-signatures{display:flex;justify-content:space-between;gap:30px;padding:42px 32px 28px;color:#42516a;font-size:11px}
    .signature-item{position:relative;width:40%;text-align:center;padding-top:8px;border-top:1px solid #77849a}
    .signature-item img{position:absolute;width:min(112px,72%);height:48px;object-fit:contain;left:50%;bottom:calc(100% - 10px);transform:translateX(-50%);pointer-events:none}
    .txn-foot{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 24px;background:#f4f6f9;color:#8793a4;font-size:10px}
    .receipt-actions{display:flex;align-items:center;justify-content:center;gap:10px;margin-top:16px;flex-wrap:wrap}
    .receipt-actions .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:42px;padding:10px 16px;border-radius:9px;border:1px solid #ccd6e3;background:#fff;color:#334155;font:inherit;font-size:12px;font-weight:700;text-decoration:none;cursor:pointer}
    .receipt-actions .btn-primary{background:#1769d2;border-color:#1769d2;color:#fff}
    .receipt-actions .btn:hover{filter:brightness(.97)}
    .receipt-help{max-width:640px;margin:14px auto 0;text-align:center;font-size:11px;line-height:1.7;color:#64748b}
    .receipt-exporting-image .receipt-image-excluded{display:none!important}
    @media(max-width:560px){
        .public-shell{padding:14px 10px 24px}
        .txn-brand{padding:15px}
        .txn-brand img{width:56px;height:56px;flex-basis:56px}
        .txn-brand strong{font-size:13px}
        .txn-brand span{font-size:10px}
        .txn-title{padding:16px;align-items:flex-start;flex-direction:column}
        .txn-grid{padding:8px 14px}
        .txn-grid dd{font-size:11px}
        .txn-notice{margin:12px 14px 0}
        .txn-summary{padding:12px 14px 6px}
        .txn-summary th,.txn-summary td{padding:8px 6px;font-size:10px}
        .txn-signatures{padding:22px 18px 24px}
        .txn-foot{padding:12px 14px;align-items:flex-start;flex-direction:column}
        .receipt-actions .btn{flex:1 1 auto;padding:10px 12px}
    }
    @media print{
        body.deposit-receipt-page{background:#fff!important}
        .public-shell{width:100%;max-width:none;margin:0;padding:0}
        .receipt-wrap{max-width:none;margin:0}
        .txn-invoice{width:100%;border:0;border-radius:0;box-shadow:none}
        .txn-invoice .receipt-image-excluded{display:none!important}
        .no-print{display:none!important}
        .txn-brand,.txn-foot{-webkit-print-color-adjust:exact;print-color-adjust:exact}
        .txn-summary tr{break-inside:avoid}
    }
</style>
</head><body class="deposit-receipt-page">
@php
    $memberName = $transaction->member?->name_bn ?: ($transaction->member?->name ?: '—');
    $memberCode = $transaction->member?->member_id ?: '—';
    $methodMap = ['cash' => 'নগদ', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'ব্যাংক'];
    $methodLabel = $methodMap[$transaction->payment_method] ?? ($transaction->payment_method ?: '—');
    $typeLabels = [
        'deposit'         => 'জমা',
        'monthly_savings' => 'মাসিক সঞ্চয়',
    ];
    $typeLabel = $typeLabels[$transaction->type] ?? $transaction->type;
    $statusText = $transaction->status === 'pending'
        ? 'অনুমোদনের অপেক্ষায়'
        : ($transaction->status === 'paid' ? 'সম্পন্ন' : 'বাতিল');
    $statusClass = $transaction->status === 'paid' ? 'approved' : ($transaction->status === 'pending' ? '' : 'rejected');
    $noticeText = $transaction->status === 'pending'
        ? 'এই রসিদটি অনুমোদনের অপেক্ষায় আছে। অনুমোদনের পর এটি চূড়ান্ত রসিদ হিসেবে গণ্য হবে।'
        : ($transaction->status === 'paid'
            ? 'এই রসিদটি সিস্টেম-জেনারেটেড; লেনদেনের প্রমাণ হিসেবে সংরক্ষণ করুন।'
            : 'এই লেনদেনটি বাতিল/প্রত্যাখ্যাত হয়েছে। বিস্তারিত জানতে অফিসে যোগাযোগ করুন।');
    $transactionDate = \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y');
    $receiptNote = trim(str_replace(' | পাবলিক ফর্মের অনুরোধ', '', (string) $transaction->note), ' |');
@endphp
<main class="public-shell">
    <div id="printArea">
        <div class="receipt-wrap" id="depositReceipt">
            <article class="txn-invoice">

                <header class="txn-brand">
                    <img src="{{ $logo }}" alt="সমিতির লোগো">
                    <div>
                        <strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong>
                        <span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span>
                    </div>
                </header>

                <div class="txn-title">
                    <div>
                        <h1>লেনদেনের রসিদ</h1>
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
                    <div><dt>লেনদেন ID</dt><dd>{{ $transaction->txn_id ?? '—' }}</dd></div>
                    <div><dt>লেনদেনের তারিখ</dt><dd>{{ $transactionDate }}</dd></div>
                    @if($transaction->reference)
                        <div><dt>রেফারেন্স</dt><dd>{{ $transaction->reference }}</dd></div>
                    @endif
                    @if($transaction->balance_after !== null)
                        <div><dt>সঞ্চয় ব্যালেন্স</dt><dd>৳{{ number_format($transaction->balance_after, 2) }}</dd></div>
                    @endif
                    @if($receiptNote !== '')
                        <div class="full"><dt>মন্তব্য</dt><dd>{{ $receiptNote }}</dd></div>
                    @endif
                    <div><dt>রেকর্ড করেছেন</dt><dd>{{ optional($transaction->creator)->name ?? 'System' }} · {{ $transaction->created_at ? $transaction->created_at->format('d M Y, h:i A') : '—' }}</dd></div>
                </dl>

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
    </div>

    <div class="receipt-actions no-print">
        <a class="btn" href="{{ route('member.login') }}">সদস্য লগইন</a>
        <a class="btn" href="{{ route('public-deposits.create') }}">আরও জমা দিন</a>
        <button class="btn" type="button" onclick="saveDepositImage(event)">ছবি সংরক্ষণ</button>
        <button class="btn btn-primary" type="button" onclick="window.print()">রসিদ PDF / প্রিন্ট</button>
    </div>
    <p class="receipt-help no-print">অনুরোধের অবস্থা পরে দেখতে এই পৃষ্ঠার লিংকটি সংরক্ষণ করুন। সদস্য পোর্টালে লগইন করলে জমার ইতিহাসও দেখতে পারবেন।</p>
</main>
@include('public-loans.partials.receipt-success-popup')
<script src="{{ asset('assets/js/html2canvas.min.js') }}"></script>
<script>
    async function saveDepositImage(event) {
        const button = event.currentTarget;
        const original = button.innerHTML;
        const receipt = document.querySelector('.receipt-wrap');
        button.disabled = true;
        button.innerHTML = 'ছবি তৈরি হচ্ছে…';
        try {
            if (receipt) receipt.classList.add('receipt-exporting-image');
            if (document.fonts?.ready) await document.fonts.ready;
            const canvas = await html2canvas(receipt, { scale: 2, backgroundColor: '#ffffff', useCORS: true, logging: false });
            const link = document.createElement('a');
            link.download = 'deposit-receipt-{{ $transaction->receipt_number }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        } catch (error) {
            alert('ছবি তৈরি করা যায়নি। প্রিন্ট অপশন থেকে PDF সংরক্ষণ করুন।');
        } finally {
            if (receipt) receipt.classList.remove('receipt-exporting-image');
            button.disabled = false;
            button.innerHTML = original;
        }
    }
</script>
</body></html>
