@extends('backend.master')

@section('title', 'মাসিক রিপোর্ট')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-reports-monthly-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header no-print">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <a href="{{ route('backend.dashboard') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span>ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">মাসিক রিপোর্ট</h2>
                    <p style="font-size:11px;color:var(--text3)">সকল আর্থিক কার্যক্রমের মাসভিত্তিক বিশ্লেষণ</p>
                </div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="{{ route('backend.reports.export.pdf', ['month'=>$month,'year'=>$year]) }}" class="export-btn pdf">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
                <a href="{{ route('backend.reports.export.excel', ['month'=>$month,'year'=>$year]) }}" class="export-btn excel">
                    <i class="fas fa-file-excel"></i> Excel
                </a>
                <button onclick="window.print()" class="export-btn">
                    <i class="fas fa-print"></i> প্রিন্ট
                </button>
            </div>
        </div>

        {{-- Month Filter --}}
        <div class="section-card no-print">
            <div class="section-head">
                <i class="fas fa-filter"></i>
                <span>মাস নির্বাচন</span>
            </div>
            <div class="section-body">
                <form method="GET" action="{{ route('backend.reports.monthly') }}">
                    <div class="f-row" style="margin-bottom:0;align-items:flex-end">
                        <div class="f-col" style="max-width:160px">
                            <label class="f-label">মাস</label>
                            <select name="month" class="f-input f-select">
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->locale('bn')->isoFormat('MMMM') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="f-col" style="max-width:120px">
                            <label class="f-label">বছর</label>
                            <select name="year" class="f-input f-select">
                                @foreach(range(now()->year - 3, now()->year) as $y)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="f-col" style="flex:0 0 auto">
                            <button type="submit"
                                    style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;background:var(--blue);border:none;border-radius:var(--r);font-size:13px;font-weight:600;color:#fff;cursor:pointer;font-family:var(--font)">
                                <i class="fas fa-search" style="font-size:11px"></i> দেখুন
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Month Navigation --}}
        @php
            $prevMonth = \Carbon\Carbon::create($year, $month)->subMonth();
            $nextMonth = \Carbon\Carbon::create($year, $month)->addMonth();
            $isCurrentMonth = ($month == now()->month && $year == now()->year);
            $monthLabel = \Carbon\Carbon::create($year, $month)->locale('bn')->isoFormat('MMMM YYYY');
        @endphp

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px">
            <div class="month-nav">
                <a href="{{ route('backend.reports.monthly', ['month'=>$prevMonth->month,'year'=>$prevMonth->year]) }}" class="mnav-btn">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <span class="mnav-label">{{ $monthLabel }}</span>
                @if(!$isCurrentMonth)
                    <a href="{{ route('backend.reports.monthly', ['month'=>$nextMonth->month,'year'=>$nextMonth->year]) }}" class="mnav-btn">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @endif
            </div>
            <span style="font-size:11px;color:var(--text3)">
        <i class="fas fa-clock" style="margin-right:4px"></i>
        সর্বশেষ আপডেট: {{ now()->format('d M Y, h:i A') }}
    </span>
        </div>

        {{-- Summary Cards --}}
        <div class="summary-grid">
            <div class="sum-card green">
                <div class="sum-icon"><i class="fas fa-arrow-down"></i></div>
                <div class="sum-label">মোট জমা</div>
                <div class="sum-value">৳{{ number_format($deposits) }}</div>
                <div class="sum-sub">{{ $depositCount ?? 0 }} টি লেনদেন</div>
                <div class="prog-bar"><div class="prog-fill" style="width:{{ $depositPercent ?? 60 }}%;background:var(--green)"></div></div>
            </div>
            <div class="sum-card red">
                <div class="sum-icon"><i class="fas fa-arrow-up"></i></div>
                <div class="sum-label">মোট উত্তোলন</div>
                <div class="sum-value">৳{{ number_format($withdrawals) }}</div>
                <div class="sum-sub">{{ $withdrawCount ?? 0 }} টি লেনদেন</div>
                <div class="prog-bar"><div class="prog-fill" style="width:{{ $withdrawPercent ?? 30 }}%;background:var(--red)"></div></div>
            </div>
            <div class="sum-card blue">
                <div class="sum-icon"><i class="fas fa-hand-holding-usd"></i></div>
                <div class="sum-label">ঋণ বিতরণ</div>
                <div class="sum-value">৳{{ number_format($newLoans) }}</div>
                <div class="sum-sub">{{ $newLoanCount ?? 0 }} টি ঋণ</div>
                <div class="prog-bar"><div class="prog-fill" style="width:{{ $loanPercent ?? 50 }}%;background:var(--blue)"></div></div>
            </div>
            <div class="sum-card yellow">
                <div class="sum-icon"><i class="fas fa-receipt"></i></div>
                <div class="sum-label">কিস্তি আদায়</div>
                <div class="sum-value">৳{{ number_format($installments) }}</div>
                <div class="sum-sub">{{ $installmentCount ?? 0 }} টি কিস্তি</div>
                <div class="prog-bar"><div class="prog-fill" style="width:{{ $installmentPercent ?? 70 }}%;background:var(--yellow)"></div></div>
            </div>
        </div>

        {{-- Net Balance --}}
        @php $net = $deposits - $withdrawals; @endphp
        <div class="net-box" style="margin-bottom:14px">
            <div>
                <div class="net-label">নেট ব্যালেন্স (জমা − উত্তোলন)</div>
                <div style="font-size:11px;color:var(--text3);margin-top:2px">{{ $monthLabel }} মাসের সারসংক্ষেপ</div>
            </div>
            <div class="net-value" style="color:{{ $net >= 0 ? 'var(--green)' : 'var(--red)' }}">
                {{ $net >= 0 ? '+' : '' }}৳{{ number_format(abs($net)) }}
            </div>
        </div>

        {{-- নতুন সদস্য ও ঋণ --}}
        <div class="f-row">
            <div class="f-col" style="min-width:0">
                <div class="section-card" style="margin-bottom:0;height:100%">
                    <div class="section-head">
                        <i class="fas fa-user-plus"></i>
                        <span>নতুন সদস্য</span>
                        <span style="margin-left:auto;font-size:11px;background:var(--blue-bg);color:var(--blue);padding:2px 8px;border-radius:20px;font-weight:700">{{ $newMembers }}</span>
                    </div>
                    <div class="section-body" style="padding:0">
                        @if(isset($newMembersList) && $newMembersList->count())
                            <div class="tbl-wrap">
                                <table class="report-table">
                                    <thead>
                                    <tr>
                                        <th>সদস্য আইডি</th>
                                        <th>নাম</th>
                                        <th>যোগদানের তারিখ</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($newMembersList as $mem)
                                        <tr>
                                            <td><span style="font-family:var(--mono);font-size:11px;color:var(--blue)">{{ $mem->member_id }}</span></td>
                                            <td style="font-weight:600;color:var(--text)">{{ $mem->name }}</td>
                                            <td style="color:var(--text3)">{{ \Carbon\Carbon::parse($mem->joining_date)->format('d M') }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state"><i class="fas fa-user-slash"></i><p>এই মাসে নতুন সদস্য নেই</p></div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="f-col" style="min-width:0">
                <div class="section-card" style="margin-bottom:0;height:100%">
                    <div class="section-head">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span>নতুন ঋণ অনুমোদন</span>
                        <span style="margin-left:auto;font-size:11px;background:var(--yellow-bg);color:var(--yellow);padding:2px 8px;border-radius:20px;font-weight:700">{{ $newLoanCount ?? 0 }}</span>
                    </div>
                    <div class="section-body" style="padding:0">
                        @if(isset($newLoansList) && $newLoansList->count())
                            <div class="tbl-wrap">
                                <table class="report-table">
                                    <thead>
                                    <tr>
                                        <th>ঋণ আইডি</th>
                                        <th>পরিমাণ</th>
                                        <th>মেয়াদ</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($newLoansList as $loan)
                                        <tr>
                                            <td><span style="font-family:var(--mono);font-size:11px;color:var(--blue)">{{ $loan->loan_id }}</span></td>
                                            <td style="font-weight:700;color:var(--text);font-family:var(--mono)">৳{{ number_format($loan->principal_amount) }}</td>
                                            <td style="color:var(--text3)">{{ $loan->duration_months }} মাস</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state"><i class="fas fa-ban"></i><p>এই মাসে কোনো ঋণ নেই</p></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- লেনদেন বিস্তারিত --}}
        <div class="section-card" style="margin-top:14px">
            <div class="section-head">
                <i class="fas fa-list-alt"></i>
                <span>লেনদেনের বিস্তারিত</span>
                <span style="margin-left:auto;font-size:11px;color:var(--text3)">{{ $monthLabel }}</span>
            </div>
            <div class="section-body" style="padding:0">
                @if(isset($transactions) && $transactions->count())
                    <div class="tbl-wrap">
                        <table class="report-table">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>রশিদ নং</th>
                                <th>সদস্য</th>
                                <th>ধরন</th>
                                <th>পরিমাণ</th>
                                <th>মাধ্যম</th>
                                <th>তারিখ</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($transactions as $i => $txn)
                                <tr>
                                    <td style="color:var(--text3)">{{ $i + 1 }}</td>
                                    <td><span style="font-family:var(--mono);font-size:11px;color:var(--blue)">{{ $txn->receipt_number }}</span></td>
                                    <td>
                                        <div style="font-weight:600;color:var(--text);font-size:12px">{{ $txn->member->name ?? 'N/A' }}</div>
                                        <div style="font-size:10px;color:var(--text3)">{{ $txn->member->member_id ?? '' }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $typeMap = [
                                                'deposit'          => ['label'=>'জমা',       'cls'=>'green'],
                                                'withdraw'         => ['label'=>'উত্তোলন',   'cls'=>'red'],
                                                'loan_installment' => ['label'=>'কিস্তি',    'cls'=>'purple'],
                                                'monthly_savings'  => ['label'=>'সঞ্চয়',    'cls'=>'blue'],
                                                'loan_disburse'    => ['label'=>'ঋণ বিতরণ', 'cls'=>'yellow'],
                                                'admission_fee'    => ['label'=>'ভর্তি ফি', 'cls'=>'yellow'],
                                            ];
                                            $t = $typeMap[$txn->type] ?? ['label'=>$txn->type,'cls'=>'blue'];
                                        @endphp
                                        <span class="badge {{ $t['cls'] }}">{{ $t['label'] }}</span>
                                    </td>
                                    <td style="font-weight:700;font-family:var(--mono);color:var(--text)">৳{{ number_format($txn->amount) }}</td>
                                    <td style="color:var(--text3);font-size:11px">{{ strtoupper($txn->payment_method) }}</td>
                                    <td style="color:var(--text3);white-space:nowrap">{{ \Carbon\Carbon::parse($txn->transaction_date)->format('d M') }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                            <tr style="background:var(--bg3)">
                                <td colspan="4" style="font-weight:700;color:var(--text);font-size:12px;padding:10px">মোট</td>
                                <td style="font-weight:700;font-family:var(--mono);color:var(--blue);font-size:13px">৳{{ number_format($transactions->sum('amount')) }}</td>
                                <td colspan="2"></td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>এই মাসে কোনো লেনদেন পাওয়া যায়নি</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- মেয়াদোত্তীর্ণ ঋণ --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-exclamation-triangle" style="color:var(--red)"></i>
                <span>মেয়াদোত্তীর্ণ ঋণ</span>
                @if(isset($overdueLoans))
                    <span style="margin-left:auto;font-size:11px;background:var(--red-bg);color:var(--red);padding:2px 8px;border-radius:20px;font-weight:700">{{ $overdueLoans->count() }}</span>
                @endif
            </div>
            <div class="section-body" style="padding:0">
                @if(isset($overdueLoans) && $overdueLoans->count())
                    <div class="tbl-wrap">
                        <table class="report-table">
                            <thead>
                            <tr>
                                <th>ঋণ আইডি</th>
                                <th>সদস্য / ঋণগ্রহীতা</th>
                                <th>মূল ঋণ</th>
                                <th>বাকি</th>
                                <th>শেষ তারিখ</th>
                                <th>বিলম্ব</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($overdueLoans as $loan)
                                @php $days = now()->diffInDays(\Carbon\Carbon::parse($loan->due_date)); @endphp
                                <tr>
                                    <td><span style="font-family:var(--mono);font-size:11px;color:var(--blue)">{{ $loan->loan_id }}</span></td>
                                    <td>
                                        <div style="font-weight:600;color:var(--text);font-size:12px">
                                            {{ $loan->member->name ?? $loan->external_name ?? 'N/A' }}
                                        </div>
                                        <div style="font-size:10px;color:var(--text3)">{{ $loan->member->member_id ?? 'External' }}</div>
                                    </td>
                                    <td style="font-family:var(--mono);font-weight:600">৳{{ number_format($loan->principal_amount) }}</td>
                                    <td style="font-family:var(--mono);font-weight:700;color:var(--red)">৳{{ number_format($loan->remaining_amount) }}</td>
                                    <td style="color:var(--text3);white-space:nowrap">{{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}</td>
                                    <td><span class="badge red"><i class="fas fa-clock"></i> {{ $days }} দিন</span></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-check-circle" style="color:var(--green);opacity:1"></i>
                        <p style="color:var(--green)">কোনো মেয়াদোত্তীর্ণ ঋণ নেই</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
@endsection
