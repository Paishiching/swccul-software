@extends('backend.master')

@section('title', 'ড্যাশবোর্ড')

@section('content')

    @php
        use Carbon\Carbon;

        function bnNum($n) {
            $map = ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯'];
            return strtr((string)$n, $map);
        }
        function fmtBDT($amount) {
            if ($amount >= 1000000) return '৳' . bnNum(number_format($amount / 100000, 2)) . 'L';
            return '৳' . bnNum(number_format($amount, 0));
        }
    @endphp

        <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-dashboard-index-blade-.css') }}">

    <div class="dash-wrap">

        {{-- STAT CARDS --}}
        <div class="stat-grid">
            <div class="stat-card blue">
                <div class="stat-label"><i class="fas fa-users"></i> <span data-bn="মোট সদস্য" data-en="Total Members">মোট সদস্য</span></div>
                <div class="stat-value">{{ bnNum(number_format($totalMembers)) }}</div>
                <div class="stat-change {{ $membersThisMonth > 0 ? 'up' : 'neutral' }}">
                    <i class="fas fa-{{ $membersThisMonth > 0 ? 'arrow-up' : 'minus' }}"></i>
                    <span data-bn="+{{ bnNum($membersThisMonth) }} জন এই মাসে"
                          data-en="+{{ $membersThisMonth }} this month">
                    +{{ bnNum($membersThisMonth) }} জন এই মাসে
                </span>
                </div>
                <div class="stat-icon"><i class="fas fa-users"></i></div>
            </div>

            <div class="stat-card green">
                <div class="stat-label"><i class="fas fa-piggy-bank"></i> <span data-bn="মোট সঞ্চয়" data-en="Total Savings">মোট সঞ্চয়</span></div>
                <div class="stat-value">{{ fmtBDT($totalSavings) }}</div>
                <div class="stat-change {{ $savingsGrowth >= 0 ? 'up' : 'down' }}">
                    <i class="fas fa-arrow-{{ $savingsGrowth >= 0 ? 'up' : 'down' }}"></i>
                    <span data-bn="{{ $savingsGrowth >= 0 ? '+' : '' }}{{ bnNum(abs($savingsGrowth)) }}% বৃদ্ধি"
                          data-en="{{ $savingsGrowth >= 0 ? '+' : '' }}{{ abs($savingsGrowth) }}% growth">
                    {{ $savingsGrowth >= 0 ? '+' : '' }}{{ bnNum(abs($savingsGrowth)) }}% বৃদ্ধি
                </span>
                </div>
                <div class="stat-icon"><i class="fas fa-piggy-bank"></i></div>
            </div>

            <div class="stat-card yellow">
                <div class="stat-label"><i class="fas fa-calendar-check"></i> <span data-bn="মাসিক কালেকশন" data-en="Monthly Collection">মাসিক কালেকশন</span></div>
                <div class="stat-value">{{ fmtBDT($thisMonthDeposit) }}</div>
                <div class="stat-change neutral">
                    <i class="fas fa-calendar-alt"></i>
                    <span data-bn="{{ bnNum(now()->translatedFormat('F')) }}"
                          data-en="{{ now()->format('F') }}">
                    {{ now()->translatedFormat('F') }}
                </span>
                </div>
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            </div>

            <div class="stat-card red">
                <div class="stat-label"><i class="fas fa-hand-holding-usd"></i> <span data-bn="সক্রিয় ঋণ" data-en="Active Loans">সক্রিয় ঋণ</span></div>
                <div class="stat-value">{{ fmtBDT($activeLoansSum) }}</div>
                <div class="stat-change neutral">
                    <i class="fas fa-users"></i>
                    <span data-bn="{{ bnNum($activeLoansCount) }} জন সদস্য"
                          data-en="{{ $activeLoansCount }} members">
                    {{ bnNum($activeLoansCount) }} জন সদস্য
                </span>
                </div>
                <div class="stat-icon"><i class="fas fa-file-invoice-dollar"></i></div>
            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="qa-grid">
            <a href="{{ route('backend.transactions.create') }}?type=deposit" class="qa-btn">
                <div class="qa-icon c-green">💰</div>
                <div class="qa-label" data-bn="নতুন জমা" data-en="New Deposit">নতুন জমা</div>
            </a>
            <a href="{{ route('backend.transactions.create') }}?type=withdraw" class="qa-btn">
                <div class="qa-icon c-red">📤</div>
                <div class="qa-label" data-bn="উত্তোলন" data-en="Withdrawal">উত্তোলন</div>
            </a>
            <a href="{{ route('backend.loans.index') }}?status=pending" class="qa-btn">
                <div class="qa-icon c-purple">📋</div>
                <div class="qa-label" data-bn="ঋণ অনুমোদন" data-en="Loan Approval">ঋণ অনুমোদন</div>
            </a>
            <a href="{{ route('backend.members.create') }}" class="qa-btn">
                <div class="qa-icon c-blue">👤</div>
                <div class="qa-label" data-bn="নতুন সদস্য" data-en="New Member">নতুন সদস্য</div>
            </a>
        </div>

        {{-- PROFIT BREAKDOWN --}}
        <div class="panel">
            <div class="panel-head">
                <div class="panel-title">
                    <i class="fas fa-coins"></i>
                    <span data-bn="মুনাফা বিশ্লেষণ" data-en="Profit Breakdown">মুনাফা বিশ্লেষণ</span>
                </div>
            </div>
            <div class="panel-body">
                <div class="mini-grid" style="grid-template-columns: repeat(3, 1fr);">
                    <div class="mini-stat">
                        <div class="mini-stat-label" data-bn="মূল আসল ফেরত" data-en="Principal Recovered">মূল আসল ফেরত</div>
                        <div class="mini-stat-value c-blue">{{ fmtBDT($totalPrincipalRecovered) }}</div>
                    </div>
                    <div class="mini-stat">
                        <div class="mini-stat-label" data-bn="সুদ আয় (মুনাফা)" data-en="Interest Earned">সুদ আয় (মুনাফা)</div>
                        <div class="mini-stat-value c-green">{{ fmtBDT($totalInterestEarned) }}</div>
                    </div>
                    <div class="mini-stat">
                        <div class="mini-stat-label" data-bn="মোট বিতরণ" data-en="Total Disbursed">মোট বিতরণ</div>
                        <div class="mini-stat-value" style="color:#a371f7">{{ fmtBDT($totalDisbursed) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CHARTS --}}
        <div class="row-chart">
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">
                        <i class="fas fa-chart-line"></i>
                        <span data-bn="মাসিক আয়-ব্যয় — {{ bnNum($year) }}" data-en="Monthly Income-Expense — {{ $year }}">
                        মাসিক আয়-ব্যয় — {{ bnNum($year) }}
                    </span>
                    </div>
                    <a href="{{ route('backend.reports.monthly') }}" class="panel-action">
                        <span data-bn="বিস্তারিত" data-en="Details">বিস্তারিত</span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <div class="panel-body">
                    <div class="chart-legend">
                        <span><span class="leg-dot" style="background:rgba(47,129,247,.8)"></span><span data-bn="জমা" data-en="Deposit">জমা</span></span>
                        <span><span class="leg-dot" style="background:rgba(248,81,73,.7)"></span><span data-bn="উত্তোলন" data-en="Withdrawal">উত্তোলন</span></span>
                        <span><span class="leg-dot" style="background:rgba(163,113,247,.7)"></span><span data-bn="ঋণ বিতরণ" data-en="Loan Disburse">ঋণ বিতরণ</span></span>
                    </div>
                    <div style="position:relative;height:200px">
                        <canvas id="incomeChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">
                        <i class="fas fa-chart-pie"></i>
                        <span data-bn="সদস্য বিভাগ" data-en="Member Categories">সদস্য বিভাগ</span>
                    </div>
                </div>
                <div class="panel-body">
                    <div style="position:relative;height:150px">
                        <canvas id="memberPie"></canvas>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:5px;margin-top:12px">
                        @php $total = array_sum($memberStats) ?: 1; @endphp
                        <div style="display:flex;align-items:center;justify-content:space-between;font-size:11px">
                        <span style="display:flex;align-items:center;gap:5px">
                            <span style="width:9px;height:9px;border-radius:2px;background:#2f81f7;display:inline-block"></span>
                            <span data-bn="সক্রিয়" data-en="Active">সক্রিয়</span>
                        </span>
                            <span class="c-blue" style="font-family:var(--mono);font-weight:700">
                            {{ bnNum($memberStats['active']) }} ({{ bnNum(round($memberStats['active']/$total*100)) }}%)
                        </span>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;font-size:11px">
                        <span style="display:flex;align-items:center;gap:5px">
                            <span style="width:9px;height:9px;border-radius:2px;background:#3fb950;display:inline-block"></span>
                            <span data-bn="নিষ্ক্রিয়" data-en="Inactive">নিষ্ক্রিয়</span>
                        </span>
                            <span class="c-red" style="font-family:var(--mono);font-weight:700">
                            {{ bnNum($memberStats['inactive']) }} ({{ bnNum(round($memberStats['inactive']/$total*100)) }}%)
                        </span>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;font-size:11px">
                        <span style="display:flex;align-items:center;gap:5px">
                            <span style="width:9px;height:9px;border-radius:2px;background:#a371f7;display:inline-block"></span>
                            <span data-bn="যাচাই বাকি" data-en="Pending">যাচাই বাকি</span>
                        </span>
                            <span style="font-family:var(--mono);font-weight:700;color:#a371f7">
                            {{ bnNum($memberStats['pending']) }} ({{ bnNum(round($memberStats['pending']/$total*100)) }}%)
                        </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TRANSACTIONS + NOTICES --}}
        <div class="row-2">
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">
                        <i class="fas fa-exchange-alt"></i>
                        <span data-bn="সাম্প্রতিক লেনদেন" data-en="Recent Transactions">সাম্প্রতিক লেনদেন</span>
                    </div>
                    <a href="{{ route('backend.transactions.index') }}" class="panel-action">
                        <span data-bn="সব দেখুন" data-en="View All">সব দেখুন</span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <div class="table-scroll">
                    <table class="data-table" style="min-width:460px">
                        <thead>
                        <tr>
                            <th><span data-bn="সদস্য" data-en="Member">সদস্য</span></th>
                            <th><span data-bn="ধরন" data-en="Type">ধরন</span></th>
                            <th><span data-bn="পরিমাণ" data-en="Amount">পরিমাণ</span></th>
                            <th><span data-bn="তারিখ" data-en="Date">তারিখ</span></th>
                            <th><span data-bn="অবস্থা" data-en="Status">অবস্থা</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($recentTransactions as $txn)
                            @php
                                $name   = optional($txn->member)->name ?? 'বাইরের';
                                $avatar = mb_substr($name, 0, 1);
                                $colors = [
                                    ['background:#1f4a8a;color:#2f81f7'],
                                    ['background:#2a1f00;color:#d29922'],
                                    ['background:#1a1040;color:#a371f7'],
                                    ['background:#1a6130;color:#3fb950'],
                                    ['background:#220d0c;color:#f85149'],
                                ];
                                $ci = $txn->id % 5;
                            @endphp
                            <tr>
                                <td>
                                    <div class="m-wrap">
                                        <div class="m-av" style="{{ $colors[$ci][0] }}">{{ $avatar }}</div>
                                        <div>
                                            <div>{{ $name }}</div>
                                            <div class="m-id">{{ optional($txn->member)->member_id ?? '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{!! $txn->type_badge !!}</td>
                                <td>
                                    @if(in_array($txn->type, ['deposit','loan_installment','monthly_savings','admission_fee']))
                                        <span class="amount-pos">+৳{{ bnNum(number_format($txn->amount, 0)) }}</span>
                                    @elseif($txn->type === 'withdraw')
                                        <span class="amount-neg">-৳{{ bnNum(number_format($txn->amount, 0)) }}</span>
                                    @else
                                        <span class="amount-due">৳{{ bnNum(number_format($txn->amount, 0)) }}</span>
                                    @endif
                                </td>
                                <td style="color:var(--text3);font-size:11px;white-space:nowrap">
                                    {{ bnNum($txn->transaction_date?->format('d M') ?? '—') }}
                                </td>
                                <td>
                                    @if($txn->status === 'paid')
                                        <span class="badge paid"><i class="fas fa-check"></i> <span data-bn="পরিশোধিত" data-en="Paid">পরিশোধিত</span></span>
                                    @elseif($txn->status === 'overdue')
                                        <span class="badge overdue"><i class="fas fa-exclamation-triangle"></i> <span data-bn="মেয়াদোত্তীর্ণ" data-en="Overdue">মেয়াদোত্তীর্ণ</span></span>
                                    @else
                                        <span class="badge due"><i class="fas fa-clock"></i> <span data-bn="বকেয়া" data-en="Due">বকেয়া</span></span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:20px;color:var(--text3)">
                                    কোনো লেনদেন নেই
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:12px">
                {{-- NOTICES --}}
                <div class="panel">
                    <div class="panel-head">
                        <div class="panel-title">
                            <i class="fas fa-bullhorn"></i>
                            <span data-bn="নোটিশ বোর্ড" data-en="Notice Board">নোটিশ বোর্ড</span>
                        </div>
                        <a href="{{ route('backend.notices.create') }}" class="panel-action">
                            <span data-bn="+ নতুন" data-en="+ New">+ নতুন</span>
                        </a>
                    </div>
                    <div class="panel-body" style="padding-top:6px">
                        @forelse($notices as $notice)
                            <div class="notice-item">
                                <div class="nd nd-{{ match($notice->priority) { 'high'=>'red','medium'=>'yellow','low'=>'green',default=>'blue' } }}"></div>
                                <div>
                                    <div class="notice-text">{{ $notice->title_bn ?? $notice->title }}</div>
                                    <div class="notice-meta">
                                        <i class="fas fa-calendar"></i>
                                        {{ bnNum($notice->notice_date?->format('d M Y') ?? '') }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div style="text-align:center;padding:16px;color:var(--text3);font-size:12px">কোনো নোটিশ নেই</div>
                        @endforelse
                    </div>
                </div>

                {{-- TODAY SUMMARY --}}
                <div class="panel">
                    <div class="panel-head">
                        <div class="panel-title">
                            <i class="fas fa-chart-bar"></i>
                            <span data-bn="আজকের সারসংক্ষেপ" data-en="Today's Summary">আজকের সারসংক্ষেপ</span>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="mini-grid">
                            <div class="mini-stat">
                                <div class="mini-stat-label" data-bn="আজকের জমা" data-en="Today's Deposit">আজকের জমা</div>
                                <div class="mini-stat-value c-green">{{ fmtBDT($todayDeposit) }}</div>
                            </div>
                            <div class="mini-stat">
                                <div class="mini-stat-label" data-bn="আজকের উত্তোলন" data-en="Today's Withdrawal">আজকের উত্তোলন</div>
                                <div class="mini-stat-value c-red">{{ fmtBDT($todayWithdraw) }}</div>
                            </div>
                            <div class="mini-stat">
                                <div class="mini-stat-label" data-bn="নতুন আবেদন" data-en="New Applications">নতুন আবেদন</div>
                                <div class="mini-stat-value c-blue">{{ bnNum($newApplications) }}টি</div>
                            </div>
                            <div class="mini-stat">
                                <div class="mini-stat-label" data-bn="বকেয়া ঋণ" data-en="Overdue Loans">বকেয়া ঋণ</div>
                                <div class="mini-stat-value c-yellow">{{ bnNum($overdueNotices) }}টি</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- LOANS + MEMBERS + DUE --}}
        <div class="row-3">
            {{-- ACTIVE LOANS --}}
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">
                        <i class="fas fa-hand-holding-usd"></i>
                        <span data-bn="সক্রিয় ঋণ" data-en="Active Loans">সক্রিয় ঋণ</span>
                    </div>
                    <a href="{{ route('backend.loans.index') }}" class="panel-action">
                        <span data-bn="সব দেখুন" data-en="View All">সব দেখুন</span>
                    </a>
                </div>
                <div class="panel-body" style="padding-top:4px">
                    @forelse($activeLoans as $loan)
                        <div class="loan-item">
                            <div class="loan-row">
                                <span class="loan-name">{{ $loan->borrower_name }}</span>
                                <span class="loan-amount">৳{{ bnNum(number_format($loan->principal_amount, 0)) }}</span>
                            </div>
                            <div class="prog">
                                <div class="prog-fill" style="width:{{ $loan->progress_percent }}%;background:{{ $loan->progress_color }}"></div>
                            </div>
                            <div class="loan-meta">
                        <span @if($loan->status==='overdue') style="color:var(--red)" @endif>
                            {{ $loan->status === 'overdue' ? 'বকেয়া — সতর্কতা' : bnNum($loan->progress_percent).'% পরিশোধিত' }}
                        </span>
                                <span>বাকি ৳{{ bnNum(number_format($loan->remaining_amount, 0)) }}</span>
                            </div>
                        </div>
                    @empty
                        <div style="text-align:center;padding:20px;color:var(--text3);font-size:12px">কোনো সক্রিয় ঋণ নেই</div>
                    @endforelse
                </div>
            </div>

            {{-- RECENT MEMBERS --}}
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">
                        <i class="fas fa-user-plus"></i>
                        <span data-bn="সদ্য যোগদানকারী" data-en="Recent Joiners">সদ্য যোগদানকারী</span>
                    </div>
                    <a href="{{ route('backend.members.index') }}" class="panel-action">
                        <span data-bn="সব দেখুন" data-en="View All">সব দেখুন</span>
                    </a>
                </div>
                <div class="table-scroll">
                    <table class="data-table" style="min-width:260px">
                        <thead>
                        <tr>
                            <th><span data-bn="সদস্য" data-en="Member">সদস্য</span></th>
                            <th><span data-bn="তারিখ" data-en="Date">তারিখ</span></th>
                            <th><span data-bn="অবস্থা" data-en="Status">অবস্থা</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($recentMembers as $member)
                            @php
                                $avatarColors = [
                                    'background:#1f4a8a;color:#2f81f7',
                                    'background:#1a1040;color:#a371f7',
                                    'background:#1a6130;color:#3fb950',
                                    'background:#2a1f00;color:#d29922',
                                    'background:#220d0c;color:#f85149',
                                ];
                                $ac = $member->id % 5;
                            @endphp
                            <tr>
                                <td>
                                    <div class="m-wrap">
                                        <div class="m-av" style="{{ $avatarColors[$ac] }}">{{ $member->avatar_text }}</div>
                                        <div>
                                            <div style="font-size:12px">{{ $member->name }}</div>
                                            <div class="m-id">{{ $member->member_id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:11px;color:var(--text3);white-space:nowrap">
                                    {{ bnNum($member->joining_date?->format('d M') ?? '—') }}
                                </td>
                                <td>
                                    @if($member->status === 'active')
                                        <span class="badge active" data-bn="সক্রিয়" data-en="Active">সক্রিয়</span>
                                    @elseif($member->status === 'pending')
                                        <span class="badge pending" data-bn="যাচাই বাকি" data-en="Pending">যাচাই বাকি</span>
                                    @else
                                        <span class="badge overdue" data-bn="নিষ্ক্রিয়" data-en="Inactive">নিষ্ক্রিয়</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align:center;padding:16px;color:var(--text3)">কোনো তথ্য নেই</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- OVERDUE WARNINGS --}}
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">
                        <i class="fas fa-exclamation-triangle" style="color:var(--red)"></i>
                        <span data-bn="বকেয়া সতর্কতা" data-en="Overdue Warnings">বকেয়া সতর্কতা</span>
                    </div>
                    <a href="{{ route('backend.loans.index') }}?status=overdue" class="panel-action">
                        <span data-bn="SMS পাঠান" data-en="Send SMS">SMS পাঠান</span>
                    </a>
                </div>
                <div class="table-scroll">
                    <table class="data-table" style="min-width:240px">
                        <thead>
                        <tr>
                            <th><span data-bn="সদস্য" data-en="Member">সদস্য</span></th>
                            <th><span data-bn="বকেয়া" data-en="Due">বকেয়া</span></th>
                            <th><span data-bn="দিন" data-en="Days">দিন</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($overdueList as $loan)
                            <tr>
                                <td>
                                    <div style="font-size:12px">{{ $loan->borrower_name }}</div>
                                    <div class="m-id">{{ optional($loan->member)->member_id ?? '—' }}</div>
                                </td>
                                <td>
                                    <span class="amount-neg">৳{{ bnNum(number_format($loan->remaining_amount, 0)) }}</span>
                                </td>
                                <td>
                                    @if($loan->overdue_days > 30)
                                        <span class="badge overdue">{{ bnNum($loan->overdue_days) }} দিন</span>
                                    @else
                                        <span class="badge due">{{ bnNum($loan->overdue_days) }} দিন</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align:center;padding:16px;color:var(--text3)">কোনো বকেয়া নেই ✓</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
        <script>
            (function () {
                const isDark = document.documentElement.getAttribute('data-theme') !== 'light';
                const textColor  = isDark ? 'rgba(200,200,200,.6)' : 'rgba(80,80,80,.7)';
                const gridColor  = isDark ? 'rgba(255,255,255,.07)' : 'rgba(0,0,0,.07)';

                // ── Monthly Bar Chart ──────────────────────────────────
                const months = ['জান','ফেব','মার','এপ্র','মে','জুন','জুল','আগ','সেপ','অক্ট','নভ','ডিস'];

                const deposits     = @json(array_values($chartData['deposits']));
                const withdrawals  = @json(array_values($chartData['withdrawals']));
                const loanDisburse = @json(array_values($chartData['loan_disburse']));

                new Chart(document.getElementById('incomeChart'), {
                    type: 'bar',
                    data: {
                        labels: months,
                        datasets: [
                            {
                                label: 'জমা',
                                data: deposits,
                                backgroundColor: 'rgba(47,129,247,.75)',
                                borderRadius: 4,
                                borderSkipped: false,
                            },
                            {
                                label: 'উত্তোলন',
                                data: withdrawals,
                                backgroundColor: 'rgba(248,81,73,.65)',
                                borderRadius: 4,
                                borderSkipped: false,
                            },
                            {
                                label: 'ঋণ বিতরণ',
                                data: loanDisburse,
                                backgroundColor: 'rgba(163,113,247,.65)',
                                borderRadius: 4,
                                borderSkipped: false,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: {
                                callbacks: {
                                    label: ctx => ' ৳' + ctx.parsed.y.toLocaleString('en-IN')
                                }
                            }},
                        scales: {
                            x: { ticks: { color: textColor, font: { size: 10 } }, grid: { display: false } },
                            y: { ticks: { color: textColor, font: { size: 10 }, callback: v => '৳' + (v >= 100000 ? (v/100000).toFixed(1)+'L' : v >= 1000 ? (v/1000).toFixed(0)+'K' : v) }, grid: { color: gridColor } }
                        }
                    }
                });

                // ── Member Pie Chart ──────────────────────────────────
                const memberStats = @json($memberStats);

                new Chart(document.getElementById('memberPie'), {
                    type: 'doughnut',
                    data: {
                        labels: ['সক্রিয়', 'নিষ্ক্রিয়', 'যাচাই বাকি'],
                        datasets: [{
                            data: [memberStats.active, memberStats.inactive, memberStats.pending],
                            backgroundColor: ['#2f81f7', '#f85149', '#a371f7'],
                            borderColor: isDark ? '#161b22' : '#ffffff',
                            borderWidth: 3,
                            hoverOffset: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.parsed } }
                        }
                    }
                });
            })();
        </script>
    @endpush

@endsection
