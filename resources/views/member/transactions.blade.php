@extends('member.layouts.app')

@section('title', 'লেনদেন')
@section('page-title', 'লেনদেনের ইতিহাস')
@section('page-sub', 'আপনার সকল লেনদেনের বিবরণ')

@push('styles')
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-transactions.css') }}">
@endpush

@section('content')

    {{-- Type Filter --}}
    <div class="filter-row">
        <a href="{{ route('member.transactions', array_merge(request()->except('type','page'), [])) }}"
           class="filter-btn {{ !request('type') ? 'active' : '' }}">সব</a>
        <a href="{{ route('member.transactions', array_merge(request()->except('type','page'), ['type'=>'deposit'])) }}"
           class="filter-btn {{ request('type') === 'deposit' ? 'active' : '' }}">জমা</a>
        <a href="{{ route('member.transactions', array_merge(request()->except('type','page'), ['type'=>'monthly_savings'])) }}"
           class="filter-btn {{ request('type') === 'monthly_savings' ? 'active' : '' }}">মাসিক সঞ্চয়</a>
        <a href="{{ route('member.transactions', array_merge(request()->except('type','page'), ['type'=>'withdraw'])) }}"
           class="filter-btn {{ request('type') === 'withdraw' ? 'active' : '' }}">উত্তোলন</a>
        <a href="{{ route('member.transactions', array_merge(request()->except('type','page'), ['type'=>'loan_installment'])) }}"
           class="filter-btn {{ request('type') === 'loan_installment' ? 'active' : '' }}">ঋণ কিস্তি</a>
    </div>

    {{-- Date Filter --}}
    <form method="GET" action="{{ route('member.transactions') }}" id="dateForm">
        @if(request('type'))
            <input type="hidden" name="type" value="{{ request('type') }}">
        @endif
        <div class="date-bar">
            <div class="date-input-wrap">
                <i class="fas fa-calendar-alt"></i>
                <input type="date" name="from" id="fromDate"
                       value="{{ request('from') }}"
                       placeholder="শুরুর তারিখ"
                       max="{{ date('Y-m-d') }}">
            </div>
            <span class="date-sep">—</span>
            <div class="date-input-wrap">
                <i class="fas fa-calendar-check"></i>
                <input type="date" name="to" id="toDate"
                       value="{{ request('to') }}"
                       placeholder="শেষ তারিখ"
                       max="{{ date('Y-m-d') }}">
            </div>
            <button type="submit" class="btn-filter">
                <i class="fas fa-search" style="font-size:10px"></i>
                খুঁজুন
            </button>
            @if(request('from') || request('to'))
                <a href="{{ route('member.transactions', request()->except('from','to','page')) }}"
                   class="btn-clear">
                    <i class="fas fa-times" style="font-size:10px"></i>
                    মুছুন
                </a>
            @endif
        </div>
    </form>

    {{-- Active date badge --}}
    @if(request('from') || request('to'))
        <div style="margin-bottom:12px">
            <span class="date-active-badge">
                <i class="fas fa-filter" style="font-size:10px"></i>
                @if(request('from') && request('to'))
                    {{ \Carbon\Carbon::parse(request('from'))->format('d M Y') }}
                    &nbsp;→&nbsp;
                    {{ \Carbon\Carbon::parse(request('to'))->format('d M Y') }}
                @elseif(request('from'))
                    {{ \Carbon\Carbon::parse(request('from'))->format('d M Y') }} থেকে
                @else
                    {{ \Carbon\Carbon::parse(request('to'))->format('d M Y') }} পর্যন্ত
                @endif
            </span>
        </div>
    @endif

    {{-- Quick date shortcuts --}}
    <div style="display:flex;gap:6px;margin-bottom:14px;flex-wrap:wrap">
        @php
            $shortcuts = [
                'আজ'         => [now()->toDateString(), now()->toDateString()],
                'এই সপ্তাহ'  => [now()->startOfWeek()->toDateString(), now()->toDateString()],
                'এই মাস'     => [now()->startOfMonth()->toDateString(), now()->toDateString()],
                'গত মাস'     => [now()->subMonth()->startOfMonth()->toDateString(), now()->subMonth()->endOfMonth()->toDateString()],
                'এই বছর'     => [now()->startOfYear()->toDateString(), now()->toDateString()],
            ];
        @endphp
        @foreach($shortcuts as $label => [$from, $to])
            @php
                $isActive = request('from') === $from && request('to') === $to;
                $params   = array_merge(request()->except('from','to','page'), ['from'=>$from,'to'=>$to]);
            @endphp
            <a href="{{ route('member.transactions', $params) }}"
               style="padding:4px 11px;border-radius:20px;font-size:11px;text-decoration:none;border:1px solid {{ $isActive ? 'rgba(47,129,247,.4)' : 'var(--border)' }};background:{{ $isActive ? 'rgba(47,129,247,.12)' : 'var(--bg3)' }};color:{{ $isActive ? 'var(--blue)' : 'var(--text2)' }};transition:all .15s"
               onmouseover="this.style.borderColor='rgba(47,129,247,.4)';this.style.color='var(--blue)'"
               onmouseout="if(!{{ $isActive ? 'true' : 'false' }}){this.style.borderColor='var(--border)';this.style.color='var(--text2)'}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Transaction list --}}
    <div class="card">
        @forelse($transactions as $tx)
            @php
                $isCredit = in_array($tx->type, ['deposit', 'monthly_savings', 'loan_disburse', 'referral_bonus']);
                $iconBg   = $isCredit ? 'rgba(52,211,153,0.12)' : 'rgba(248,113,113,0.12)';
                $icon     = $isCredit ? '⬆️' : '⬇️';
                $amtColor = $isCredit ? 'var(--green)' : 'var(--red)';
                $prefix   = $isCredit ? '+' : '-';

                $typeLabel = match($tx->type) {
                    'deposit'                => 'জমা',
                    'monthly_savings'        => 'মাসিক সঞ্চয়',
                    'withdraw','withdrawal'  => 'উত্তোলন',
                    'loan_installment'       => 'ঋণ কিস্তি',
                    'loan_disburse'          => 'ঋণ বিতরণ',
                    'referral_bonus'         => 'রেফারেন্স বোনাস',
                    'admission_fee'          => 'ভর্তি ফি',
                    default                  => $tx->type,
                };

                $statusBadge = match($tx->status ?? '') {
                    'paid','completed' => ['badge-green',  'পরিশোধিত'],
                    'pending'          => ['badge-yellow', 'অপেক্ষমাণ'],
                    'overdue'          => ['badge-red',    'মেয়াদোত্তীর্ণ'],
                    default            => ['badge-blue',   $tx->status ?? ''],
                };
            @endphp
            <div class="tx-row">
                <div class="tx-left">
                    <div class="tx-icon" style="background:{{ $iconBg }}">{{ $icon }}</div>
                    <div>
                        <div class="tx-type">{{ $typeLabel }}</div>
                        <div class="tx-meta">
                            {{ \Carbon\Carbon::parse($tx->transaction_date)->format('d M Y') }}
                            @if($tx->reference) &nbsp;• {{ $tx->reference }} @endif
                            @if($tx->note) &nbsp;• {{ Str::limit($tx->note, 25) }} @endif
                        </div>
                    </div>
                </div>
                <div class="tx-right">
                    <div class="tx-amount" style="color:{{ $amtColor }}">
                        {{ $prefix }}৳{{ number_format($tx->amount, 0) }}
                    </div>
                    <div class="tx-status">
                        <span class="badge {{ $statusBadge[0] }}">{{ $statusBadge[1] }}</span>
                    </div>
                    <a class="tx-receipt-link" href="{{ route('member.transactions.receipt', $tx) }}">🧾 {{ session('lang', 'bn') === 'en' ? 'View receipt' : 'রসিদ দেখুন' }}</a>
                </div>
            </div>
        @empty
            <div class="empty-state">
                📭
                @if(request('from') || request('to') || request('type'))
                    এই সময়ে কোনো লেনদেন পাওয়া যায়নি
                @else
                    কোনো লেনদেন পাওয়া যায়নি
                @endif
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($transactions->hasPages())
        <div style="margin-top:16px;display:flex;justify-content:center;gap:6px;font-size:13px;">
            @if($transactions->onFirstPage())
                <span style="padding:6px 12px;border-radius:8px;background:var(--bg3);color:var(--text2);">← আগে</span>
            @else
                <a href="{{ $transactions->previousPageUrl() }}"
                   style="padding:6px 12px;border-radius:8px;background:var(--bg3);color:var(--text);text-decoration:none;border:1px solid var(--border);">← আগে</a>
            @endif
            <span style="padding:6px 12px;border-radius:8px;background:rgba(79,142,247,0.12);color:var(--blue);">
                {{ $transactions->currentPage() }} / {{ $transactions->lastPage() }}
            </span>
            @if($transactions->hasMorePages())
                <a href="{{ $transactions->nextPageUrl() }}"
                   style="padding:6px 12px;border-radius:8px;background:var(--bg3);color:var(--text);text-decoration:none;border:1px solid var(--border);">পরে →</a>
            @else
                <span style="padding:6px 12px;border-radius:8px;background:var(--bg3);color:var(--text2);">পরে →</span>
            @endif
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        // from date সেট হলে to-এর min সেট করো
        document.getElementById('fromDate')?.addEventListener('change', function () {
            const toDate = document.getElementById('toDate');
            if (toDate) toDate.min = this.value;
        });
        // to date সেট হলে from-এর max সেট করো
        document.getElementById('toDate')?.addEventListener('change', function () {
            const fromDate = document.getElementById('fromDate');
            if (fromDate) fromDate.max = this.value;
        });
    </script>
@endpush
