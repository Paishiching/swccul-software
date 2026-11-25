@extends('member.layouts.app')
@php $lang = session('lang', 'bn'); @endphp

@section('title', $lang === 'en' ? 'Transaction Receipt' : 'লেনদেনের রসিদ')
@section('page-title', $lang === 'en' ? 'Transaction Receipt' : 'লেনদেনের রসিদ')
@section('page-sub', $lang === 'en' ? 'Receipt for your transaction' : 'আপনার লেনদেনের রসিদ')

@section('content')
    @php
        $logoPath = \App\Models\Setting::get('logo_main');
        $logo = $logoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath) ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) : asset('assets/logo/society-receipt-logo.jpg');
        $isPending = $transaction->status === 'pending';
        $typeLabel = match($transaction->type) {
            'deposit' => $lang === 'en' ? 'Deposit' : 'জমা',
            'monthly_savings' => $lang === 'en' ? 'Monthly savings' : 'মাসিক সঞ্চয়',
            'withdraw' => $lang === 'en' ? 'Withdrawal' : 'উত্তোলন',
            'loan_installment' => $lang === 'en' ? 'Loan installment' : 'লোনের কিস্তি',
            default => $transaction->type_label ?? $transaction->type,
        };
    @endphp
    <div class="member-receipt-wrap" id="memberReceipt">
        <header class="member-receipt-header"><img src="{{ $logo }}" alt="Society logo"><div><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><small>ওয়াপাড়া, কাপ্তাই, রাঙামাটি</small></div></header>
        <div class="member-receipt-title"><div><h2>{{ $lang === 'en' ? ($isPending ? 'Deposit Request Receipt' : 'Official Transaction Receipt') : ($isPending ? 'জমার অনুরোধের রসিদ' : 'লেনদেনের অফিসিয়াল রসিদ') }}</h2><span>{{ $transaction->receipt_number ?? $transaction->txn_id }}</span></div><span class="member-receipt-status {{ $isPending ? 'pending' : 'approved' }}">{{ $isPending ? ($lang === 'en' ? 'Awaiting verification' : 'যাচাইয়ের অপেক্ষায়') : ($lang === 'en' ? 'Verified' : 'যাচাইকৃত') }}</span></div>
        @if($isPending)<div class="member-receipt-notice">{{ $lang === 'en' ? 'This confirms your request was received. Your account balance will change only after the society verifies and approves the payment.' : 'আপনার অনুরোধটি জমা হয়েছে। সমিতি যাচাই ও অনুমোদন করার পরই অ্যাকাউন্টের ব্যালেন্স পরিবর্তন হবে।' }}</div>@endif
        <dl class="member-receipt-grid">
            <div><dt>{{ $lang === 'en' ? 'Member' : 'সদস্য' }}</dt><dd>{{ Auth::guard('member')->user()->name }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Member ID' : 'সদস্য আইডি' }}</dt><dd>{{ Auth::guard('member')->user()->member_id }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Transaction type' : 'লেনদেনের ধরন' }}</dt><dd>{{ $typeLabel }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Amount' : 'পরিমাণ' }}</dt><dd>৳{{ number_format($transaction->amount, 2) }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Payment method' : 'পেমেন্ট মাধ্যম' }}</dt><dd>{{ ucfirst($transaction->payment_method) }}</dd></div>
            <div><dt>{{ $lang === 'en' ? 'Date' : 'তারিখ' }}</dt><dd>{{ $transaction->transaction_date?->format('d M Y') }}</dd></div>
            @if($transaction->reference)<div><dt>{{ $lang === 'en' ? 'Reference' : 'রেফারেন্স' }}</dt><dd>{{ $transaction->reference }}</dd></div>@endif
            <div><dt>{{ $lang === 'en' ? 'Transaction ID' : 'লেনদেন ID' }}</dt><dd>{{ $transaction->txn_id }}</dd></div>
            @if($transaction->balance_after !== null)<div><dt>{{ $lang === 'en' ? 'Balance after transaction' : 'লেনদেনের পর ব্যালেন্স' }}</dt><dd>৳{{ number_format($transaction->balance_after, 2) }}</dd></div>@endif
        </dl>
        <div class="member-signatures"><span>{{ $lang === 'en' ? 'Member signature' : 'সদস্যের স্বাক্ষর' }}</span><span>{{ $lang === 'en' ? 'Authorized signature' : 'অনুমোদিত স্বাক্ষর' }}</span></div>
    </div>
    <div class="member-receipt-actions"><a href="{{ route('member.transactions') }}">← {{ $lang === 'en' ? 'Transaction history' : 'লেনদেনের ইতিহাস' }}</a><button type="button" onclick="window.print()">🖨️ {{ $lang === 'en' ? 'Print / Save PDF' : 'প্রিন্ট / PDF সংরক্ষণ' }}</button></div>
@endsection

@push('styles')
<style>
.member-receipt-wrap{max-width:780px;margin:0 auto;background:#fff;color:#172033;border:1px solid #d9e1ec;border-radius:14px;overflow:hidden;box-shadow:0 8px 30px #10254a12}.member-receipt-header{display:flex;align-items:center;gap:16px;padding:20px 24px;background:#1769d2;color:#fff}.member-receipt-header img{width:76px;height:76px;object-fit:contain;border-radius:50%;background:#fff}.member-receipt-header strong,.member-receipt-header small{display:block}.member-receipt-header strong{font-size:17px}.member-receipt-header small{font-size:12px;margin-top:5px;opacity:.85}.member-receipt-title{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:20px 24px;border-bottom:1px solid #e4eaf2}.member-receipt-title h2{font-size:17px;margin:0 0 5px}.member-receipt-title span{font-size:12px;color:#64748b}.member-receipt-status{padding:7px 11px;border-radius:30px;white-space:nowrap;background:#fff2c9;color:#8a5a00!important}.member-receipt-status.approved{background:#dcfce7;color:#15803d!important}.member-receipt-notice{margin:16px 24px 0;padding:11px 13px;background:#fff7df;border:1px solid #f2d27a;border-radius:9px;font-size:12px;line-height:1.6}.member-receipt-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;margin:0;padding:10px 24px}.member-receipt-grid div{padding:12px 8px;border-bottom:1px solid #edf1f6}.member-receipt-grid dt{font-size:10px;color:#738198;text-transform:uppercase;letter-spacing:.04em}.member-receipt-grid dd{margin:5px 0 0;font-size:14px;font-weight:700}.member-signatures{display:flex;justify-content:space-between;gap:30px;padding:22px 32px 28px;color:#42516a;font-size:11px}.member-signatures span{width:40%;border-top:1px solid #77849a;text-align:center;padding-top:8px}.member-receipt-actions{max-width:780px;margin:12px auto;display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap}.member-receipt-actions a,.member-receipt-actions button{border:1px solid #d3dce8;border-radius:8px;background:#fff;color:#334155;padding:10px 14px;text-decoration:none;font-weight:600;cursor:pointer}.member-receipt-actions button{background:#1769d2;color:#fff;border-color:#1769d2}@media(max-width:560px){.member-receipt-header{padding:16px}.member-receipt-header img{width:58px;height:58px}.member-receipt-header strong{font-size:14px}.member-receipt-title{padding:16px;align-items:flex-start;flex-direction:column}.member-receipt-grid{padding:8px 14px}.member-receipt-grid dd{font-size:12px}.member-receipt-notice{margin:14px 14px 0}.member-signatures{padding:18px 18px 24px}}@media print{body *{visibility:hidden!important}.member-receipt-wrap,.member-receipt-wrap *{visibility:visible!important}.member-receipt-wrap{position:absolute;left:0;top:0;width:100%;max-width:none;border:0;border-radius:0;box-shadow:none}.member-receipt-actions{display:none!important}}
</style>
@endpush
