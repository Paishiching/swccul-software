<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>লোন আবেদন রসিদ — {{ $loan->loan_id }}</title>
    <link rel="stylesheet" href="{{ asset('resources/css/pages/public/public-loan-request.css') }}">
    @if($portalAccount)<link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-portal.css') }}"><link rel="stylesheet" href="{{ asset('resources/css/pages/public/external-loan-shell.css') }}">@endif
    <style>
        .loan-application-receipt{max-width:780px;margin:0 auto;background:#fff;color:#172033;border:1px solid #d9e1ec;border-radius:14px;overflow:hidden;box-shadow:0 8px 30px #10254a12}
        .loan-application-receipt .receipt-brand{display:flex;align-items:center;gap:16px;padding:20px 24px;background:#1769d2;color:#fff}
        .loan-application-receipt .receipt-brand img{width:70px;height:70px;object-fit:contain;border-radius:50%;background:#fff}
        .loan-application-receipt .receipt-brand strong,.loan-application-receipt .receipt-brand span{display:block;color:#fff}
        .loan-application-receipt .receipt-brand strong{font-size:17px}.loan-application-receipt .receipt-brand span{font-size:12px;margin-top:5px;opacity:.85}
        .loan-application-receipt .receipt-title{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:18px 24px;border-bottom:1px solid #e4eaf2}
        .loan-application-receipt .receipt-title h1{font-size:18px;margin:0 0 5px;color:#172033}.loan-application-receipt .receipt-title p{font-size:12px;margin:0;color:#64748b}
        .loan-application-receipt .status{padding:7px 11px;border-radius:30px;white-space:nowrap;background:#fff2c9;color:#8a5a00;font-size:11px;font-weight:700}
        .loan-application-receipt .status.approved{background:#dcfce7;color:#15803d}.loan-application-receipt .status.rejected{background:#fee2e2;color:#b91c1c}
        .loan-application-receipt .receipt-notice{margin:14px 24px 0;padding:11px 13px;background:#fff7df;border:1px solid #f2d27a;border-radius:9px;font-size:12px;line-height:1.6}
        .loan-application-receipt .receipt-info-table{width:calc(100% - 48px);margin:14px 24px 4px;border-collapse:collapse;font-size:12px;background:#fff}
        .loan-application-receipt .receipt-info-table th,.loan-application-receipt .receipt-info-table td{border:1px solid #ccd6e3;padding:8px 10px;text-align:left;vertical-align:top}
        .loan-application-receipt .receipt-info-table th{width:42%;background:#f0f3f7;font-weight:700;color:#42516a;font-size:11px}
        .loan-application-receipt .receipt-info-table td{font-weight:600;overflow-wrap:anywhere;color:#172033}
        .loan-application-receipt .receipt-info-table td.mono{font-variant-numeric:tabular-nums}
        .loan-application-receipt .receipt-info-table tr.highlight th{background:#e8f1fb;color:#0f4c9a}
        .loan-application-receipt .receipt-info-table tr.highlight td{color:#0f4c9a;font-weight:800}
        .loan-application-receipt .receipt-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;margin:0;padding:10px 24px}
        .loan-application-receipt .receipt-grid>div{min-width:0;padding:11px 8px;border-bottom:1px solid #edf1f6}
        .loan-application-receipt .receipt-grid dt{font-size:10px;color:#738198}.loan-application-receipt .receipt-grid dd{margin:5px 0 0;font-size:13px;font-weight:700;overflow-wrap:anywhere;color:#172033}
        .loan-application-receipt .receipt-inline-account{display:block;margin-top:4px;color:#1769d2;font-size:11px}
        .loan-application-receipt .loan-summary{padding:14px 24px 8px}.loan-application-receipt .loan-summary h2{margin:0 0 9px;font-size:13px;color:#172033}
        .loan-application-receipt .loan-summary table{width:100%;border-collapse:collapse;font-size:11px}
        .loan-application-receipt .loan-summary th,.loan-application-receipt .loan-summary td{border:1px solid #ccd6e3;padding:9px 10px;text-align:left}
        .loan-application-receipt .loan-summary th{background:#f0f3f7;font-weight:700}.loan-application-receipt .loan-summary .amount{text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
        .loan-application-receipt .loan-summary tfoot td{font-weight:800;background:#f4f6f9}
        .loan-application-receipt .member-signatures{display:flex;justify-content:space-between;gap:30px;padding:42px 32px 28px;color:#42516a;font-size:11px}
        .loan-application-receipt .signature-item{position:relative;width:40%;text-align:center;padding-top:8px;border-top:1px solid #77849a}
        .loan-application-receipt .signature-item img{position:absolute;width:min(112px,72%);height:48px;object-fit:contain;left:50%;bottom:calc(100% - 10px);transform:translateX(-50%);pointer-events:none}
        .loan-application-receipt .receipt-foot{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px 24px;background:#f4f6f9;color:#8793a4;font-size:10px}
        .receipt-image-excluded{display:block}.receipt-exporting-image .receipt-image-excluded{display:none!important}
        .receipt-actions .receipt-close-button{border-color:#fecaca;background:#fff1f2;color:#be123c}
        @media(max-width:560px){.loan-application-receipt .receipt-brand{padding:15px}.loan-application-receipt .receipt-brand img{width:56px;height:56px}.loan-application-receipt .receipt-brand strong{font-size:13px}.loan-application-receipt .receipt-brand span{font-size:10px}.loan-application-receipt .receipt-title{padding:16px;align-items:flex-start;flex-direction:column}.loan-application-receipt .receipt-grid{padding:8px 14px}.loan-application-receipt .receipt-grid dd{font-size:11px}.loan-application-receipt .receipt-notice{margin:12px 14px 0}.loan-application-receipt .receipt-info-table{width:calc(100% - 28px);margin:12px 14px 4px;font-size:10px}.loan-application-receipt .receipt-info-table th,.loan-application-receipt .receipt-info-table td{padding:7px 6px}.loan-application-receipt .receipt-info-table th{width:42%;font-size:9.5px}.loan-application-receipt .loan-summary{padding:12px 14px 6px}.loan-application-receipt .loan-summary th,.loan-application-receipt .loan-summary td{padding:8px 6px;font-size:10px}.loan-application-receipt .member-signatures{padding:22px 18px 24px}.loan-application-receipt .receipt-foot{padding:12px 14px;align-items:flex-start;flex-direction:column}.receipt-actions{justify-content:center}}
        @media print{body{background:#fff!important}.public-shell{width:100%;max-width:none;margin:0}.loan-application-receipt{width:100%;max-width:none;border:0;border-radius:0;box-shadow:none}.receipt-actions{display:none!important}.loan-application-receipt .receipt-info-table tr{break-inside:avoid}.loan-application-receipt .receipt-info-table th,.loan-application-receipt .receipt-info-table td{border:1px solid #666!important;color:#111!important}.loan-application-receipt .receipt-info-table th{background:#f2f2f2!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}.loan-application-receipt .receipt-info-table tr.highlight th{background:#e8f1fb!important;color:#111!important}.loan-application-receipt .receipt-info-table tr.highlight td{color:#111!important}.loan-application-receipt .receipt-brand,.loan-application-receipt .receipt-foot{-webkit-print-color-adjust:exact;print-color-adjust:exact}}
    </style>
</head>
<body class="receipt-page">
@php
    $identityNumber = $loan->borrower_type === 'external' ? $loan->external_nid : $loan->member?->nid;
    $maskedNid = $identityNumber ? str_repeat('•', max(0, strlen($identityNumber) - 4)) . substr($identityNumber, -4) : 'দেওয়া হয়নি';
    $logoPath = \App\Models\Setting::get('logo_main');
    $logo = $logoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath) ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) : asset('assets/logo/society-receipt-logo.jpg');
    $isDisbursed = in_array($loan->status, ['active', 'overdue', 'completed']);
    $statusText = $loan->status === 'rejected' ? 'আবেদন বাতিল' : ($isDisbursed ? 'লোন বিতরণ হয়েছে' : 'অনুমোদনের অপেক্ষায়');
    $methodLabel = ['bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'Bank'][$loan->requested_disbursement_method] ?? ($loan->requested_disbursement_method ?: '—');
    $applicantName = $loan->borrower_type === 'external' ? $loan->external_name : ($loan->member?->name_bn ?: $loan->member?->name ?: '—');
    $applicantPhone = $loan->borrower_type === 'external' ? $loan->external_phone : ($loan->member?->phone ?: '—');
    $loanProfit = max(0, (float) $loan->total_payable - (float) $loan->principal_amount);
@endphp
@if($portalAccount)
<div class="portal-layout">
    @include('public-loans.partials.sidebar', ['active' => 'dashboard', 'account' => $portalAccount])
    <main class="portal-main"><div class="portal-shell"><header class="portal-header"><button class="mobile-menu-button" type="button" onclick="document.body.classList.toggle('sidebar-open')">☰</button><span class="top-title">আবেদন রসিদ</span><a class="secondary-button" href="{{ route('external-loans.dashboard') }}">ড্যাশবোর্ড</a></header></div>
@endif
<main class="public-shell receipt-shell">
    <article class="public-receipt loan-application-receipt" id="publicReceipt">
        <header class="receipt-brand"><img src="{{ $logo }}" alt="সমিতির লোগো"><div><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span></div></header>
        <div class="receipt-title"><div><h1>{{ $isDisbursed ? 'লোন বিতরণের রসিদ' : 'লোন আবেদনের প্রাপ্তি স্বীকার' }}</h1><p>রসিদ নম্বর: <b>{{ $loan->receipt_number ?: $loan->loan_id }}</b></p></div><span class="status {{ $loan->status === 'rejected' ? 'rejected' : ($isDisbursed ? 'approved' : '') }}">{{ $statusText }}</span></div>
        <div class="receipt-notice receipt-image-excluded">{{ $loan->status === 'rejected' ? ($loan->remarks ?: 'আবেদনটি অনুমোদিত হয়নি। বিস্তারিত জানতে সমিতির সঙ্গে যোগাযোগ করুন।') : ($isDisbursed ? 'লোন আবেদন অনুমোদিত ও বিতরণ হয়েছে। এই রসিদটি আপনার লোনের তথ্য সংরক্ষণের জন্য।' : 'এই রসিদটি আপনার আবেদন জমার প্রমাণ। কমিটি যাচাই ও অনুমোদন না করা পর্যন্ত এটি লোন বিতরণের নিশ্চয়তা নয়।') }}</div>
        <table class="receipt-info-table" aria-label="লোন আবেদনের বিস্তারিত বিবরণ">
            <tbody>
                <tr>
                    <th>সদস্য আইডি</th>
                    <td>{{ $loan->borrower_type === 'external' ? 'বহিরাগত' : ($loan->member?->member_id ?: '—') }}</td>
                </tr>
                <tr>
                    <th>সদস্যের নাম</th>
                    <td>{{ $applicantName }}</td>
                </tr>
                @if($loan->borrower_type === 'external')
                    <tr>
                        <th>আবেদনকারীর মোবাইল</th>
                        <td class="mono">{{ $applicantPhone }}</td>
                    </tr>
                @endif
                <tr>
                    <th>পেমেন্ট মাধ্যম</th>
                    <td>{{ $methodLabel }}@if($loan->requested_disbursement_account) · <span class="mono">{{ $loan->requested_disbursement_account }}</span>@endif</td>
                </tr>
                <tr>
                    <th>লোন নম্বর</th>
                    <td class="mono">{{ $loan->loan_id }}</td>
                </tr>
                <tr>
                    <th>লেনদেন ID</th>
                    <td class="mono">{{ $loan->receipt_number ?: '—' }}</td>
                </tr>
                <tr class="highlight">
                    <th>লাভের পরিমাণ{{ $loan->referrer ? ' · বোনাস হার' : '' }}</th>
                    <td class="mono">৳{{ number_format($loanProfit, 2) }}@if($loan->referrer) · {{ number_format((float) $loan->referral_bonus_rate, 2) }}%@endif</td>
                </tr>
                <tr>
                    <th>আবেদনের ধরন</th>
                    <td>{{ $loan->borrower_type === 'external' ? 'বহিরাগত লোন' : 'সদস্য লোন' }}</td>
                </tr>
                @if($loan->referrer)
                    <tr>
                        <th>রেফারেন্স সদস্য</th>
                        <td>{{ $loan->referrer->name_bn ?: $loan->referrer->name }} ({{ $loan->referrer->member_id }})</td>
                    </tr>
                @endif
                <tr>
                    <th>পরিশোধের মেয়াদ</th>
                    <td>{{ $loan->duration_months }} মাস</td>
                </tr>
                <tr>
                    <th>আবেদনের তারিখ</th>
                    <td>{{ $loan->created_at?->format('d M Y') }}</td>
                </tr>
                <tr>
                    <th>জাতীয় পরিচয়পত্র</th>
                    <td>{{ $maskedNid }}</td>
                </tr>
                <tr>
                    <th>লোন নেওয়ার কারণ</th>
                    <td>{{ $loan->purpose ?: '—' }}</td>
                </tr>
            </tbody>
        </table>
        <section class="loan-summary"><h2>লোনের বিবরণ</h2><table>
            <thead><tr><th>বিবরণ</th><th>তথ্য</th><th class="amount">টাকা</th></tr></thead>
            <tbody>
                <tr><td>আবেদিত লোন</td><td>{{ $loan->created_at?->format('d/m/Y') }}</td><td class="amount">৳{{ number_format($loan->principal_amount, 2) }}</td></tr>
                <tr><td>আনুমানিক মুনাফা ({{ number_format($loan->interest_rate, 2) }}%)</td><td>{{ $loan->duration_months }} মাস</td><td class="amount">৳{{ number_format($loanProfit, 2) }}</td></tr>
                <tr><td>মাসিক কিস্তি</td><td>প্রতি মাসে</td><td class="amount">৳{{ number_format($loan->monthly_installment, 2) }}</td></tr>
            </tbody>
            <tfoot><tr><td colspan="2">মোট পরিশোধযোগ্য</td><td class="amount">৳{{ number_format($loan->total_payable, 2) }}</td></tr></tfoot>
        </table></section>
        <div class="member-signatures"><div class="signature-item">আবেদনকারীর স্বাক্ষর</div><div class="signature-item"><img src="{{ asset('assets/signatures/collector-signature.png') }}" alt="আদায়কারীর স্বাক্ষর">আদায়কারীর স্বাক্ষর</div></div>
        <footer class="receipt-foot"><span>এই রসিদটি সিস্টেমে তৈরি; আবেদন নম্বরটি সংরক্ষণ করুন।</span><b>{{ $loan->loan_id }}</b></footer>
    </article>
    <div class="receipt-actions">
        <a href="{{ $portalAccount ? route('external-loans.dashboard') : route('external-loans.login') }}">▦ ড্যাশবোর্ড</a>
        <button type="button" onclick="saveApplicationReceiptImage(event)">🖼️ ছবি সংরক্ষণ (PNG)</button>
        <button type="button" onclick="window.print()">🖨️ প্রিন্ট / PDF সংরক্ষণ</button>
        <button class="receipt-close-button" type="button" onclick="closeApplicationReceipt()">× বন্ধ</button>
    </div>
</main>
@if($portalAccount)</main></div>@endif
@include('public-loans.partials.receipt-success-popup')
<script src="{{ asset('assets/js/html2canvas.min.js') }}"></script>
<script>
async function saveApplicationReceiptImage(event) {
    const button = event.currentTarget;
    const originalText = button.innerHTML;
    const receipt = document.getElementById('publicReceipt');
    button.disabled = true;
    button.textContent = 'ছবি তৈরি হচ্ছে…';
    try {
        if (document.fonts?.ready) await document.fonts.ready;
        receipt.classList.add('receipt-exporting-image');
        const canvas = await html2canvas(receipt, {scale: Math.min(2, window.devicePixelRatio || 1), backgroundColor: '#fff', useCORS: true, logging: false});
        const link = document.createElement('a');
        link.download = 'loan-application-receipt-{{ $loan->loan_id }}.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    } catch (error) {
        console.error('Could not export the loan application receipt image:', error);
        alert('ছবি তৈরি করা যায়নি। প্রিন্ট / PDF অপশন থেকে সংরক্ষণ করুন।');
    } finally {
        receipt.classList.remove('receipt-exporting-image');
        button.innerHTML = originalText;
        button.disabled = false;
    }
}
function closeApplicationReceipt() {
    window.close();
    window.setTimeout(() => { if (!window.closed) window.location.href = @json($portalAccount ? route('external-loans.dashboard') : route('external-loans.login')); }, 120);
}
</script>
</body>
</html>
