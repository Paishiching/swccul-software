@extends('member.layouts.app')

@php $lang = session('lang', 'bn'); @endphp

@section('title',     $lang === 'en' ? 'Dashboard' : 'ড্যাশবোর্ড')
@section('page-title',$lang === 'en' ? 'Dashboard' : 'ড্যাশবোর্ড')
@section('page-sub',  $lang === 'en' ? 'Overview of your account' : 'আপনার অ্যাকাউন্টের সার্বিক অবস্থা')

@push('styles')
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-dashboard.css') }}">
@endpush

@section('content')

    <div class="portal-quick-actions">
        <a href="{{ route('member.requests') }}" class="portal-action deposit-action">
            <span class="portal-action-icon">⬆️</span>
            <span><strong>{{ $lang === 'en' ? 'Deposit money' : 'টাকা জমা দিন' }}</strong><small>{{ $lang === 'en' ? 'Submit a deposit for verification' : 'জমার অনুরোধ পাঠিয়ে রসিদ নিন' }}</small></span>
            <span class="portal-action-arrow">›</span>
        </a>
        <a href="{{ route('member.loans.apply') }}" class="portal-action loan-action">
            <span class="portal-action-icon">🏦</span>
            <span><strong>{{ $lang === 'en' ? 'Apply for a loan' : 'লোনের আবেদন করুন' }}</strong><small>{{ $lang === 'en' ? 'Apply and track approval status' : 'আবেদন করুন, অনুমোদনের অবস্থা দেখুন' }}</small></span>
            <span class="portal-action-arrow">›</span>
        </a>
    </div>

    {{-- Stat Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon green">💵</div>
            <div>
                <div class="stat-val">৳{{ number_format($member->savings_balance, 0) }}</div>
                <div class="stat-lbl">{{ $lang === 'en' ? 'Savings Balance' : 'সঞ্চয় ব্যালেন্স' }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue">⬆️</div>
            <div>
                <div class="stat-val">৳{{ number_format($totalDeposit, 0) }}</div>
                <div class="stat-lbl">{{ $lang === 'en' ? 'Total Deposit' : 'মোট জমা' }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">⬇️</div>
            <div>
                <div class="stat-val">৳{{ number_format($totalWithdraw, 0) }}</div>
                <div class="stat-lbl">{{ $lang === 'en' ? 'Total Withdraw' : 'মোট উত্তোলন' }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon yellow">🎁</div>
            <div>
                <div class="stat-val">৳{{ number_format($totalBonus, 0) }}</div>
                <div class="stat-lbl">{{ $lang === 'en' ? 'Total Bonus' : 'মোট বোনাস' }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">🤝</div>
            <div>
                <div class="stat-val">৳{{ number_format($referralBonusTotal, 0) }}</div>
                <div class="stat-lbl">{{ $lang === 'en' ? 'Referral Bonus' : 'রেফারেন্স বোনাস' }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">🏦</div>
            <div>
                <div class="stat-val">৳{{ number_format($availableBalance, 0) }}</div>
                <div class="stat-lbl">{{ $lang === 'en' ? 'Available Balance' : 'উত্তোলনযোগ্য ব্যালেন্স' }}</div>
            </div>
        </div>
    </div>

    {{-- Bottom Grid --}}
    <div class="bottom-grid">

        {{-- Left: Loan + Transactions --}}
        <div style="display:flex; flex-direction:column; gap:14px;">

            {{-- Active Loan --}}
            <div class="card">
                <div class="section-head">
                    <span class="title">💰 {{ $lang === 'en' ? 'Active Loan' : 'সক্রিয় ঋণ' }}</span>
                    <a href="{{ route('member.loans') }}">{{ $lang === 'en' ? 'View all →' : 'সব দেখুন →' }}</a>
                </div>

                @if($activeLoan)
                    <div class="loan-card">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                            <div>
                                <div class="loan-amount">৳{{ number_format($activeLoan->remaining_amount, 0) }}</div>
                                <div class="loan-meta">
                                    {{ $lang === 'en' ? 'Remaining • Total:' : 'বাকি পরিমাণ • মোট:' }}
                                    ৳{{ number_format($activeLoan->total_payable, 0) }}
                                </div>
                            </div>
                            <span class="badge badge-blue">{{ $lang === 'en' ? 'Active' : 'সক্রিয়' }}</span>
                        </div>
                        @php
                            $paid = $activeLoan->paid_amount;
                            $pct  = $activeLoan->total_payable > 0 ? round(($paid / $activeLoan->total_payable) * 100) : 0;
                        @endphp
                        <div class="progress-bar">
                            <div class="progress-fill" style="width:{{ $pct }}%"></div>
                        </div>
                        <div class="progress-labels">
                            <span>{{ $lang === 'en' ? 'Paid:' : 'পরিশোধ:' }} {{ $pct }}%</span>
                            <span>{{ $activeLoan->installment_count ?? '—' }} {{ $lang === 'en' ? 'installments' : 'কিস্তি' }}</span>
                        </div>
                    </div>
                @else
                    <div class="no-data">{{ $lang === 'en' ? 'No active loan' : 'কোনো সক্রিয় ঋণ নেই' }}</div>
                @endif
            </div>

            {{-- Latest Bonus --}}
            @if($latestBonus)
                <div class="card">
                    <div class="section-head">
                        <span class="title">🎁 {{ $lang === 'en' ? 'Latest Bonus' : 'সাম্প্রতিক বোনাস' }}</span>
                    </div>

                    <div class="loan-card" style="background: linear-gradient(135deg, rgba(251,191,36,0.08), rgba(217,119,6,0.04)); border-color: rgba(251,191,36,0.15);">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                            <div>
                                <div class="loan-amount" style="color:#fbbf24;">৳{{ number_format($latestBonus->total_profit, 0) }}</div>
                                <div class="loan-meta">
                                    {{ $latestBonus->distribution->year ?? '—' }}
                                    {{ $lang === 'en' ? 'distribution' : 'বন্টন' }}
                                </div>
                            </div>
                            <span class="badge badge-blue">
                {{ $lang === 'en' ? 'Received' : 'পেয়েছেন' }}
            </span>
                        </div>
                        <div class="progress-labels" style="margin-top:8px;">
                            <span>{{ $lang === 'en' ? 'Base:' : 'বেস:' }} ৳{{ number_format($latestBonus->base_profit, 0) }}</span>
                            <span>{{ $lang === 'en' ? 'Bonus:' : 'বোনাস:' }} ৳{{ number_format($latestBonus->bonus_amount, 0) }}</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Referral Bonus --}}
            <div class="card">
                <div class="section-head">
                    <span class="title">🤝 {{ $lang === 'en' ? 'Referral bonus' : 'রেফারেন্স বোনাস' }}</span>
                    <a href="{{ route('member.transactions', ['type' => 'referral_bonus']) }}">{{ $lang === 'en' ? 'View transactions →' : 'লেনদেন দেখুন →' }}</a>
                </div>
                <div class="loan-card" style="background:linear-gradient(135deg,rgba(52,211,153,.10),rgba(16,185,129,.04));border-color:rgba(52,211,153,.22)">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
                        <div>
                            <div class="loan-amount" style="color:var(--green)">৳{{ number_format($referralBonusTotal, 2) }}</div>
                            <div class="loan-meta">{{ $lang === 'en' ? 'Total credited referral bonus' : 'রেফারেন্স থেকে মোট জমা বোনাস' }}</div>
                        </div>
                        <span class="badge badge-green">{{ $lang === 'en' ? 'Credited' : 'জমা হয়েছে' }}</span>
                    </div>
                    @if($latestReferralBonus)
                        <div class="progress-labels" style="margin-top:10px;display:block;line-height:1.8">
                            <span>{{ $lang === 'en' ? 'Loan' : 'লোন' }}: {{ $latestReferralLoan?->loan_id ?? '—' }}</span><br>
                            <span>{{ $lang === 'en' ? 'Borrower' : 'লোনগ্রহীতা' }}: {{ $latestReferralLoan?->member?->name_bn ?: ($latestReferralLoan?->member?->name ?? '—') }}</span>
                            <span style="float:right">{{ $latestReferralBonus->transaction_date?->format('d M Y') }}</span><br>
                            <span>{{ $lang === 'en' ? 'Bonus received' : 'সর্বশেষ বোনাস' }}: ৳{{ number_format($latestReferralBonus->amount, 2) }}</span>
                            @if($latestReferralLoan)
                                <span> · {{ number_format((float) $latestReferralLoan->referral_bonus_rate, 2) }}% {{ $lang === 'en' ? 'of loan profit' : 'লোনের লাভের ওপর' }}</span>
                            @endif
                        </div>
                    @else
                        <div class="loan-meta" style="margin-top:8px">{{ $lang === 'en' ? 'No referral bonus has been credited yet. When a referred loan is approved, the bonus will appear here.' : 'এখনো কোনো রেফারেন্স বোনাস জমা হয়নি। রেফারেন্সের লোন অনুমোদিত হলে বোনাস এখানে দেখা যাবে।' }}</div>
                    @endif
                </div>
            </div>


            {{-- Recent Transactions --}}
            <div class="card">
                <div class="section-head">
                    <span class="title">📋 {{ $lang === 'en' ? 'Recent Transactions' : 'সাম্প্রতিক লেনদেন' }}</span>
                    <a href="{{ route('member.transactions') }}">{{ $lang === 'en' ? 'View all →' : 'সব দেখুন →' }}</a>
                </div>

                @forelse($recentTransactions as $tx)
                    @php
                        $isDeposit = in_array($tx->type, ['deposit', 'monthly_savings', 'referral_bonus']);
                        $iconBg    = $isDeposit ? 'rgba(52,211,153,0.12)' : 'rgba(248,113,113,0.12)';
                        $icon      = $isDeposit ? '⬆️' : '⬇️';
                        $amtColor  = $isDeposit ? 'var(--green)' : 'var(--red)';
                        $prefix    = $isDeposit ? '+' : '-';

                        $typeLabel = match($tx->type) {
                            'deposit'                  => ($lang === 'en' ? 'Deposit'          : 'জমা'),
                            'monthly_savings'          => ($lang === 'en' ? 'Monthly Savings'  : 'মাসিক সঞ্চয়'),
                            'referral_bonus'           => ($lang === 'en' ? 'Referral Bonus'   : 'রেফারেন্স বোনাস'),
                            'withdraw', 'withdrawal'   => ($lang === 'en' ? 'Withdrawal'       : 'উত্তোলন'),
                            'loan_installment'         => ($lang === 'en' ? 'Loan Installment' : 'ঋণ কিস্তি'),
                            default                    => $tx->type,
                        };
                    @endphp
                    <div class="tx-item">
                        <div class="tx-left">
                            <div class="tx-icon" style="background:{{ $iconBg }}">{{ $icon }}</div>
                            <div>
                                <div class="tx-type">{{ $typeLabel }}</div>
                                <div class="tx-date">{{ \Carbon\Carbon::parse($tx->transaction_date)->format('d M Y') }}</div>
                            </div>
                        </div>
                        <div style="text-align:right">
                            <div class="tx-amount" style="color:{{ $amtColor }}">{{ $prefix }}৳{{ number_format($tx->amount, 0) }}</div>
                            <a class="tx-receipt-link" href="{{ route('member.transactions.receipt', $tx) }}">{{ $lang === 'en' ? 'View receipt' : 'রসিদ দেখুন' }}</a>
                        </div>
                    </div>
                @empty
                    <div class="no-data">{{ $lang === 'en' ? 'No transactions' : 'কোনো লেনদেন নেই' }}</div>
                @endforelse
            </div>
        </div>

        {{-- Right: Notices + Member Info --}}
        <div style="display:flex; flex-direction:column; gap:14px;">

            {{-- Notices --}}
            <div class="card">
                <div class="section-head">
                    <span class="title">📢 {{ $lang === 'en' ? 'Recent Notices' : 'সাম্প্রতিক নোটিশ' }}</span>
                    <a href="{{ route('member.notices') }}">{{ $lang === 'en' ? 'View all →' : 'সব দেখুন →' }}</a>
                </div>

                @forelse($notices as $notice)
                    <div class="notice-item">
                        <div class="notice-dot"></div>
                        <div>
                            <div class="notice-title">{{ $notice->title }}</div>
                            <div class="notice-date">{{ $notice->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="no-data">{{ $lang === 'en' ? 'No notices' : 'কোনো নোটিশ নেই' }}</div>
                @endforelse
            </div>

            {{-- Member Card --}}
            <div class="card">
                <div class="section-head">
                    <span class="title">👤 {{ $lang === 'en' ? 'Member Info' : 'সদস্য তথ্য' }}</span>
                    <a href="{{ route('member.profile') }}">{{ $lang === 'en' ? 'Edit →' : 'সম্পাদনা →' }}</a>
                </div>

                <div style="display:flex; flex-direction:column; gap:10px;">
                    @foreach([
                        ['🪪', ($lang === 'en' ? 'Member ID' : 'সদস্য আইডি'), $member->member_id],
                        ['📱', ($lang === 'en' ? 'Phone'     : 'ফোন'),         $member->phone],
                        ['📅', ($lang === 'en' ? 'Joined'    : 'যোগদান'),      $member->joining_date?->format('d M Y') ?? '—'],
                        ['⚡', ($lang === 'en' ? 'Status'    : 'অবস্থা'),      '__badge__'],
                    ] as [$ico, $lbl, $val])
                        <div style="display:flex; align-items:center; justify-content:space-between;">
                            <span style="font-size:12px; color:var(--text2);">{{ $ico }} {{ $lbl }}</span>
                            @if($val === '__badge__')
                                <span class="badge badge-green">{{ $lang === 'en' ? 'Active' : 'সক্রিয়' }}</span>
                            @else
                                <span style="font-size:13px; font-weight:500;">{{ $val }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
@endsection
