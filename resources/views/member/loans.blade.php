@extends('member.layouts.app')
@php $lang = session('lang', 'bn'); @endphp

@section('title',      $lang === 'en' ? 'Loans' : 'ঋণ')
@section('page-title', $lang === 'en' ? 'Loans' : 'ঋণ')
@section('page-sub',   $lang === 'en' ? 'Your loan history' : 'আপনার ঋণের তালিকা')

@push('styles')
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-loans-blade-.css') }}">
@endpush

@section('content')

    @if($loans->isEmpty())
        <div class="card">
            <div class="empty-state">
                <div class="empty-icon">💰</div>
                <div class="empty-title">{{ $lang === 'en' ? 'No loans found' : 'কোনো ঋণ নেই' }}</div>
                <div class="empty-sub">{{ $lang === 'en' ? 'You have no loan history yet.' : 'আপনার কোনো ঋণের ইতিহাস নেই।' }}</div>
            </div>
        </div>
    @else
        @foreach($loans as $loan)
            @php
                $paid   = $loan->amount - $loan->remaining_amount;
                $pct    = $loan->amount > 0 ? round(($paid / $loan->amount) * 100) : 0;

                $statusMap = [
                    'active'    => ['label_en' => 'Active',    'label_bn' => 'সক্রিয়',   'badge' => 'badge-blue'],
                    'pending'   => ['label_en' => 'Pending',   'label_bn' => 'অপেক্ষমাণ','badge' => 'badge-yellow'],
                    'paid'      => ['label_en' => 'Paid',      'label_bn' => 'পরিশোধিত', 'badge' => 'badge-green'],
                    'rejected'  => ['label_en' => 'Rejected',  'label_bn' => 'প্রত্যাখ্যাত','badge' => 'badge-red'],
                ];
                $s = $statusMap[$loan->status] ?? ['label_en' => ucfirst($loan->status), 'label_bn' => $loan->status, 'badge' => 'badge-blue'];
            @endphp
            <div class="loan-card">
                <div class="loan-top">
                    <div>
                        <div class="loan-amount">৳{{ number_format($loan->amount, 0) }}</div>
                        <div class="loan-id">#{{ $loan->loan_number ?? $loan->id }}</div>
                    </div>
                    <span class="badge {{ $s['badge'] }}">{{ $lang === 'en' ? $s['label_en'] : $s['label_bn'] }}</span>
                </div>

                <div class="loan-meta-grid">
                    <div class="loan-meta-item">
                        <div class="meta-lbl">{{ $lang === 'en' ? 'Remaining' : 'বাকি' }}</div>
                        <div class="meta-val" style="color:var(--red)">৳{{ number_format($loan->remaining_amount, 0) }}</div>
                    </div>
                    <div class="loan-meta-item">
                        <div class="meta-lbl">{{ $lang === 'en' ? 'Paid' : 'পরিশোধ' }}</div>
                        <div class="meta-val" style="color:var(--green)">৳{{ number_format($paid, 0) }}</div>
                    </div>
                    <div class="loan-meta-item">
                        <div class="meta-lbl">{{ $lang === 'en' ? 'Installments' : 'কিস্তি' }}</div>
                        <div class="meta-val">{{ $loan->installment_count ?? '—' }}</div>
                    </div>
                    <div class="loan-meta-item">
                        <div class="meta-lbl">{{ $lang === 'en' ? 'Interest' : 'সুদ' }}</div>
                        <div class="meta-val">{{ $loan->interest_rate ?? '—' }}%</div>
                    </div>
                    <div class="loan-meta-item">
                        <div class="meta-lbl">{{ $lang === 'en' ? 'Approved' : 'অনুমোদন' }}</div>
                        <div class="meta-val">{{ $loan->approved_at ? \Carbon\Carbon::parse($loan->approved_at)->format('d M Y') : '—' }}</div>
                    </div>
                    <div class="loan-meta-item">
                        <div class="meta-lbl">{{ $lang === 'en' ? 'Applied' : 'আবেদন' }}</div>
                        <div class="meta-val">{{ $loan->created_at->format('d M Y') }}</div>
                    </div>
                </div>

                @if(in_array($loan->status, ['active', 'paid']))
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:{{ $pct }}%"></div>
                    </div>
                    <div class="progress-labels">
                        <span>{{ $lang === 'en' ? 'Paid' : 'পরিশোধ' }}: {{ $pct }}%</span>
                        <span>{{ $lang === 'en' ? 'Remaining' : 'বাকি' }}: {{ 100 - $pct }}%</span>
                    </div>
                @endif
            </div>
        @endforeach
    @endif

@endsection
