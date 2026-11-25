@extends('member.layouts.app')
@php $lang = session('lang', 'bn'); @endphp

@section('title', $lang === 'en' ? 'Loan Receipt' : 'লোন রসিদ')
@section('page-title', $lang === 'en' ? 'Loan Receipt' : 'লোন রসিদ')
@section('page-sub', $lang === 'en' ? 'Application and disbursement details' : 'আবেদন ও বিতরণের বিবরণ')

@section('content')
    @php
        $txn = $loan->disbursementTransaction;
        $logoPath = \App\Models\Setting::get('logo_main');
        $logo = $logoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath)
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath)
            : asset('assets/logo/society-receipt-logo.jpg');
        $isDisbursed = in_array($loan->status, ['active', 'overdue', 'completed']);
    @endphp
    <div class="member-receipt-wrap" id="loanReceipt">
        <header class="member-receipt-header">
            <img src="{{ $logo }}" alt="Society logo">
            <div><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><small>ওয়াপাড়া, কাপ্তাই, রাঙামাটি</small></div>
        </header>
        <div class="member-receipt-title">
            <div><h2>{{ $lang === 'en' ? ($isDisbursed ? 'Loan Disbursement Receipt' : 'Loan Application Acknowledgement') : ($isDisbursed ? 'লোন বিতরণের রসিদ' : 'লোন আবেদনের প্রাপ্তি স্বীকার') }}</h2><span>{{ $loan->loan_id }}</span></div>
            <span class="member-receipt-status {{ $isDisbursed ? 'approved' : ($loan->status === 'rejected' ? 'rejected' : 'pending') }}">{{ $isDisbursed ? ($lang === 'en' ? 'Disbursed' : 'বিতরণ হয়েছে') : ($loan->status === 'rejected' ? ($lang === 'en' ? 'Rejected' : 'বাতিল') : ($lang === 'en' ? 'Awaiting approval' : 'অনুমোদনের অপেক্ষায়')) }}</span>
        </div>
        @if(!$isDisbursed)
            <div class="member-receipt-notice">{{ $loan->status === 'rejected' ? ($loan->remarks ?: ($lang === 'en' ? 'The application was not approved.' : 'আবেদনটি অনুমোদিত হয়নি।')) : ($lang === 'en' ? 'This confirms receipt of your application only. The loan will be counted as disbursed after committee approval.' : 'এটি শুধু আবেদন জমার প্রমাণ। কমিটি অনুমোদনের পর টাকা বিতরণ হলে চূড়ান্ত রসিদ তৈরি হবে।') }}</div>
        @endif
        <dl class="member-receipt-grid">
            <div><dt>{{ $lang === 'en' ? 'Member' : 'সদস্য' }}</dt><dd>{{ Auth::guard('member')->user()->name }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Member ID' : 'সদস্য আইডি' }}</dt><dd>{{ Auth::guard('member')->user()->member_id }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Requested amount' : 'আবেদিত টাকা' }}</dt><dd>৳{{ number_format($loan->principal_amount, 2) }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Profit rate' : ($loan->profit_rate_basis === 'term' ? 'এই মেয়াদের মুনাফার হার' : 'বার্ষিক মুনাফার হার') }}</dt><dd>{{ number_format($loan->interest_rate, 2) }}%</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Total payable' : 'মোট পরিশোধযোগ্য' }}</dt><dd>৳{{ number_format($loan->total_payable, 2) }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Monthly installment' : 'মাসিক কিস্তি' }}</dt><dd>৳{{ number_format($loan->monthly_installment, 2) }} × {{ $loan->duration_months }} {{ $lang === 'en' ? 'months' : 'মাস' }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Paid so far' : 'এ পর্যন্ত জমা' }}</dt><dd>৳{{ number_format($loan->paid_amount, 2) }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Remaining' : 'এখনো বাকি' }}</dt><dd>৳{{ number_format($loan->remaining_amount, 2) }}</dd></div>
            @if($loan->referrer)
                @php
                    $referralProfit = max(0, (float) $loan->total_payable - (float) $loan->principal_amount);
                    $referralBonus = $loan->referral_bonus_amount !== null ? (float) $loan->referral_bonus_amount : round($referralProfit * (float) $loan->referral_bonus_rate / 100, 2);
                @endphp
                <div><dt>{{ $lang === 'en' ? 'Referring member' : 'রেফারেন্স সদস্য' }}</dt><dd>{{ $loan->referrer->name_bn ?: $loan->referrer->name }} ({{ $loan->referrer->member_id }})</dd></div>
                <div><dt>{{ $lang === 'en' ? 'Profit used for bonus' : 'বোনাস হিসাবের লাভ' }}</dt><dd>৳{{ number_format($referralProfit, 2) }}</dd></div>
                <div><dt>{{ $lang === 'en' ? 'Referral bonus rate' : 'রেফারেন্স বোনাস হার' }}</dt><dd>{{ number_format((float) $loan->referral_bonus_rate, 2) }}%</dd></div>
                <div><dt>{{ $lang === 'en' ? 'Referral bonus' : 'রেফারেন্স বোনাস' }}</dt><dd>৳{{ number_format($referralBonus, 2) }} · {{ $loan->referral_transaction_id ? ($lang === 'en' ? 'Credited' : 'জমা হয়েছে') : ($lang === 'en' ? 'After approval' : 'অনুমোদনের পর জমা হবে') }}</dd></div>
            @endif
            <div><dt>{{ $lang === 'en' ? 'Application date' : 'আবেদনের তারিখ' }}</dt><dd>{{ $loan->created_at?->format('d M Y') }}</dd></div>
            @if($isDisbursed)<div><dt>{{ $lang === 'en' ? 'Receipt number' : 'রসিদ নম্বর' }}</dt><dd>{{ $txn?->receipt_number ?? $loan->receipt_number ?? '—' }}</dd></div>@endif
        </dl>
        <div class="member-signatures"><span>{{ $lang === 'en' ? 'Member signature' : 'সদস্যের স্বাক্ষর' }}</span><span>{{ $lang === 'en' ? 'Authorized signature' : 'অনুমোদিত স্বাক্ষর' }}</span></div>
    </div>
    <div class="member-receipt-actions"><a href="{{ route('member.loans') }}">← {{ $lang === 'en' ? 'Back to my loans' : 'আমার লোনে ফিরুন' }}</a><button type="button" onclick="window.print()">🖨️ {{ $lang === 'en' ? 'Print / Save PDF' : 'প্রিন্ট / PDF সংরক্ষণ' }}</button></div>
@endsection

@push('styles')
<style>
.member-receipt-wrap{max-width:780px;margin:0 auto;background:#fff;color:#172033;border:1px solid #d9e1ec;border-radius:14px;overflow:hidden;box-shadow:0 8px 30px #10254a12}.member-receipt-header{display:flex;align-items:center;gap:16px;padding:20px 24px;background:#1769d2;color:#fff}.member-receipt-header img{width:76px;height:76px;object-fit:contain;border-radius:50%;background:#fff}.member-receipt-header strong,.member-receipt-header small{display:block}.member-receipt-header strong{font-size:17px}.member-receipt-header small{font-size:12px;margin-top:5px;opacity:.85}.member-receipt-title{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:20px 24px;border-bottom:1px solid #e4eaf2}.member-receipt-title h2{font-size:17px;margin:0 0 5px}.member-receipt-title span{font-size:12px;color:#64748b}.member-receipt-status{padding:7px 11px;border-radius:30px;white-space:nowrap;background:#fff2c9;color:#8a5a00!important}.member-receipt-status.approved{background:#dcfce7;color:#15803d!important}.member-receipt-status.rejected{background:#fee2e2;color:#b91c1c!important}.member-receipt-notice{margin:16px 24px 0;padding:11px 13px;background:#fff7df;border:1px solid #f2d27a;border-radius:9px;font-size:12px;line-height:1.6}.member-receipt-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;margin:0;padding:10px 24px}.member-receipt-grid div{padding:12px 8px;border-bottom:1px solid #edf1f6}.member-receipt-grid dt{font-size:10px;color:#738198;text-transform:uppercase;letter-spacing:.04em}.member-receipt-grid dd{margin:5px 0 0;font-size:14px;font-weight:700}.member-signatures{display:flex;justify-content:space-between;gap:30px;padding:22px 32px 28px;color:#42516a;font-size:11px}.member-signatures span{width:40%;border-top:1px solid #77849a;text-align:center;padding-top:8px}.member-receipt-actions{max-width:780px;margin:12px auto;display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap}.member-receipt-actions a,.member-receipt-actions button{border:1px solid #d3dce8;border-radius:8px;background:#fff;color:#334155;padding:10px 14px;text-decoration:none;font-weight:600;cursor:pointer}.member-receipt-actions button{background:#1769d2;color:#fff;border-color:#1769d2}@media(max-width:560px){.member-receipt-header{padding:16px}.member-receipt-header img{width:58px;height:58px}.member-receipt-header strong{font-size:14px}.member-receipt-title{padding:16px;align-items:flex-start;flex-direction:column}.member-receipt-grid{padding:8px 14px}.member-receipt-grid dd{font-size:12px}.member-receipt-notice{margin:14px 14px 0}.member-signatures{padding:18px 18px 24px}}@media print{body *{visibility:hidden!important}.member-receipt-wrap,.member-receipt-wrap *{visibility:visible!important}.member-receipt-wrap{position:absolute;left:0;top:0;width:100%;max-width:none;border:0;border-radius:0;box-shadow:none}.member-receipt-actions{display:none!important}}
</style>
@endpush
