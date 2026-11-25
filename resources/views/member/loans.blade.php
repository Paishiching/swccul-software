@extends('member.layouts.app')
@php $lang = session('lang', 'bn'); @endphp

@section('title', $lang === 'en' ? 'My Loans' : 'আমার লোন')
@section('page-title', $lang === 'en' ? 'My Loans' : 'আমার লোন')
@section('page-sub', $lang === 'en' ? 'Applications, repayments and receipts' : 'আবেদন, পরিশোধ ও রসিদ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-loans.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-loan-application.css') }}">
@endpush

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px">
        <div style="color:var(--text2);font-size:12px">{{ $lang === 'en' ? 'Check the status and open a receipt for each loan.' : 'প্রতিটি লোনের অবস্থা দেখুন এবং রসিদ খুলুন।' }}</div>
        <a class="loan-action-button" href="{{ route('member.loans.apply') }}">＋ {{ $lang === 'en' ? 'Apply for a loan' : 'নতুন লোন আবেদন' }}</a>
    </div>

    @forelse($loans as $loan)
        @php
            $paid = (float) $loan->paid_amount;
            $total = (float) $loan->total_payable;
            $pct = $total > 0 ? min(100, round(($paid / $total) * 100)) : 0;
            $status = match($loan->status) {
                'active' => [$lang === 'en' ? 'Active' : 'সক্রিয়', 'badge-blue'],
                'overdue' => [$lang === 'en' ? 'Overdue' : 'বকেয়া', 'badge-red'],
                'pending' => [$lang === 'en' ? 'Awaiting approval' : 'অনুমোদনের অপেক্ষায়', 'badge-yellow'],
                'completed' => [$lang === 'en' ? 'Completed' : 'সম্পন্ন', 'badge-green'],
                'rejected' => [$lang === 'en' ? 'Rejected' : 'বাতিল', 'badge-red'],
                default => [ucfirst($loan->status), 'badge-blue'],
            };
            $officialReceipt = $loan->disbursementTransaction?->receipt_number || $loan->receipt_number;
        @endphp
        <div class="loan-card">
            <div class="loan-top">
                <div>
                    <div class="loan-amount">৳{{ number_format($loan->principal_amount, 0) }}</div>
                    <div class="loan-id">{{ $loan->loan_id }} · {{ $lang === 'en' ? 'Requested' : 'আবেদন' }}: {{ $loan->created_at->format('d M Y') }}</div>
                </div>
                <span class="badge {{ $status[1] }}">{{ $status[0] }}</span>
            </div>
            <div class="loan-meta-grid">
                <div class="loan-meta-item"><div class="meta-lbl">{{ $lang === 'en' ? 'Total payable' : 'মোট পরিশোধযোগ্য' }}</div><div class="meta-val">৳{{ number_format($loan->total_payable, 0) }}</div></div>
                <div class="loan-meta-item"><div class="meta-lbl">{{ $lang === 'en' ? 'Paid' : 'জমা' }}</div><div class="meta-val" style="color:var(--green)">৳{{ number_format($loan->paid_amount, 0) }}</div></div>
                <div class="loan-meta-item"><div class="meta-lbl">{{ $lang === 'en' ? 'Remaining' : 'বাকি' }}</div><div class="meta-val" style="color:var(--red)">৳{{ number_format($loan->remaining_amount, 0) }}</div></div>
                <div class="loan-meta-item"><div class="meta-lbl">{{ $lang === 'en' ? 'Monthly installment' : 'মাসিক কিস্তি' }}</div><div class="meta-val">৳{{ number_format($loan->monthly_installment, 0) }}</div></div>
                <div class="loan-meta-item"><div class="meta-lbl">{{ $lang === 'en' ? 'Period' : 'মেয়াদ' }}</div><div class="meta-val">{{ $loan->duration_months }} {{ $lang === 'en' ? 'months' : 'মাস' }}</div></div>
                <div class="loan-meta-item"><div class="meta-lbl">{{ $lang === 'en' ? 'Profit rate' : 'মুনাফার হার' }}</div><div class="meta-val">{{ $loan->interest_rate }}%</div></div>
            </div>
            @if($loan->referrer)
                @php
                    $profitBase = max(0, (float) $loan->total_payable - (float) $loan->principal_amount);
                    $bonusAmount = $loan->referral_bonus_amount !== null
                        ? (float) $loan->referral_bonus_amount
                        : round($profitBase * (float) $loan->referral_bonus_rate / 100, 2);
                @endphp
                <div style="margin-top:14px;padding:14px 16px;border:1px solid #bfdbfe;border-radius:12px;background:linear-gradient(135deg,#eff6ff,#f8fbff);color:#1e3a5f">
                    <strong style="display:block;margin-bottom:8px">{{ $lang === 'en' ? 'Referral bonus details' : 'রেফারেন্স বোনাসের হিসাব' }}</strong>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:8px;font-size:12px">
                        <span>{{ $lang === 'en' ? 'Referring member' : 'রেফারেন্স সদস্য' }}: <b>{{ $loan->referrer->name_bn ?: $loan->referrer->name }}</b> ({{ $loan->referrer->member_id }})</span>
                        <span>{{ $lang === 'en' ? 'Profit amount' : 'লাভের পরিমাণ' }}: <b>৳{{ number_format($profitBase, 2) }}</b></span>
                        <span>{{ $lang === 'en' ? 'Bonus rate' : 'বোনাস হার' }}: <b>{{ number_format((float) $loan->referral_bonus_rate, 2) }}%</b></span>
                        <span>{{ $lang === 'en' ? 'Bonus' : 'বোনাস' }}: <b>৳{{ number_format($bonusAmount, 2) }}</b></span>
                    </div>
                    <small style="display:block;margin-top:8px;color:#52657d">{{ $lang === 'en' ? ($loan->referral_transaction_id ? 'Credited to the referring member after approval.' : 'Credited to the referring member when the loan is approved.') : ($loan->referral_transaction_id ? 'অনুমোদনের পর রেফারেন্স সদস্যের হিসাবে জমা হয়েছে।' : 'লোন অনুমোদিত হলে এই টাকা রেফারেন্স সদস্যের হিসাবে জমা হবে।') }}</small>
                </div>
            @endif
            @if(in_array($loan->status, ['active', 'overdue', 'completed']))
                <div class="progress-bar"><div class="progress-fill" style="width:{{ $pct }}%"></div></div>
                <div class="progress-labels"><span>{{ $lang === 'en' ? 'Paid' : 'জমা' }}: {{ $pct }}%</span><span>{{ $lang === 'en' ? 'Remaining' : 'বাকি' }}: {{ 100 - $pct }}%</span></div>
            @endif
            <div style="margin-top:14px;display:flex;justify-content:flex-end">
                <a class="loan-action-button" href="{{ route('member.loans.receipt', $loan) }}">🧾 {{ $officialReceipt ? ($lang === 'en' ? 'Open loan receipt' : 'লোনের রসিদ খুলুন') : ($lang === 'en' ? 'View application status' : 'আবেদনের অবস্থা দেখুন') }}</a>
            </div>
        </div>
    @empty
        <div class="card"><div class="empty-state"><div class="empty-icon">🏦</div><div class="empty-title">{{ $lang === 'en' ? 'No loan applications yet' : 'এখনো কোনো লোন আবেদন নেই' }}</div><div class="empty-sub">{{ $lang === 'en' ? 'Start a request and follow its status here.' : 'নতুন আবেদন করে এখানে অবস্থা দেখুন।' }}</div><a class="loan-action-button" href="{{ route('member.loans.apply') }}">＋ {{ $lang === 'en' ? 'Apply for a loan' : 'লোন আবেদন করুন' }}</a></div></div>
    @endforelse
@endsection
