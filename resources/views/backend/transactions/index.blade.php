@extends('backend.master')

@section('title', 'লেনদেন তালিকা')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-index.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 class="page-title" data-bn="লেনদেন তালিকা" data-en="Transaction List">লেনদেন তালিকা</h2>
                <p class="page-sub" data-bn="সকল লেনদেনের সংক্ষিপ্ত বিবরণ" data-en="Overview of all transactions">সকল লেনদেনের সংক্ষিপ্ত বিবরণ</p>
            </div>
            <a href="{{ route('backend.transactions.create') }}" class="btn-new">
                <i class="fas fa-plus" style="font-size:11px"></i>
                <span data-bn="নতুন লেনদেন" data-en="New Transaction">নতুন লেনদেন</span>
            </a>
        </div>

        {{-- Summary Cards --}}
        <div class="summary-grid">
            <div class="sum-card">
                <div class="sum-icon green"><i class="fas fa-arrow-circle-down"></i></div>
                <div>
                    <div class="sum-label" data-bn="মোট জমা" data-en="Total Deposit">মোট জমা</div>
                    <div class="sum-val">৳{{ number_format($summary['total_deposit'], 0) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon red"><i class="fas fa-arrow-circle-up"></i></div>
                <div>
                    <div class="sum-label" data-bn="মোট উত্তোলন" data-en="Total Withdrawal">মোট উত্তোলন</div>
                    <div class="sum-val">৳{{ number_format($summary['total_withdraw'], 0) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon orange"><i class="fas fa-exclamation-triangle"></i></div>
                <div>
                    <div class="sum-label" data-bn="মেয়াদোত্তীর্ণ" data-en="Overdue">মেয়াদোত্তীর্ণ</div>
                    <div class="sum-val">{{ $summary['total_overdue'] }}</div>
                </div>
            </div>
        </div>

        {{-- Filter Bar --}}
        <div class="filter-bar">
            <form method="GET" action="{{ route('backend.transactions.index') }}">
                <div class="filter-grid">
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="f-input" placeholder="সদস্য / TXN ID / রশিদ নং খুঁজুন...">

                    <select name="type" class="f-input f-select">
                        <option value="">সব ধরন</option>
                        <option value="deposit"          {{ request('type') === 'deposit'          ? 'selected' : '' }}>💰 জমা</option>
                        <option value="withdraw"         {{ request('type') === 'withdraw'         ? 'selected' : '' }}>💸 উত্তোলন</option>
                        <option value="loan_installment" {{ request('type') === 'loan_installment' ? 'selected' : '' }}>🏦 ঋণ কিস্তি</option>
                        <option value="monthly_savings"  {{ request('type') === 'monthly_savings'  ? 'selected' : '' }}>🐷 মাসিক সঞ্চয়</option>
                        <option value="loan_disburse"    {{ request('type') === 'loan_disburse'    ? 'selected' : '' }}>💳 ঋণ বিতরণ</option>
                    </select>

                    <select name="status" class="f-input f-select">
                        <option value="">সব স্ট্যাটাস</option>
                        <option value="paid"    {{ request('status') === 'paid'    ? 'selected' : '' }}>✅ পরিশোধিত</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>⏳ অপেক্ষমান</option>
                        <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>❌ মেয়াদোত্তীর্ণ</option>
                    </select>

                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="f-input" title="শুরুর তারিখ">
                    <input type="date" name="date_to"   value="{{ request('date_to') }}"   class="f-input" title="শেষ তারিখ">

                    <button type="submit" class="btn-filter">
                        <i class="fas fa-search" style="font-size:11px"></i>
                        <span data-bn="খুঁজুন" data-en="Search">খুঁজুন</span>
                    </button>
                </div>

                @if(request()->hasAny(['search','type','status','date_from','date_to']))
                    <div style="margin-top:8px">
                        <a href="{{ route('backend.transactions.index') }}"
                           style="font-size:11px;color:var(--text3);text-decoration:none;display:inline-flex;align-items:center;gap:4px">
                            <i class="fas fa-times-circle"></i>
                            <span data-bn="ফিল্টার মুছুন" data-en="Clear Filters">ফিল্টার মুছুন</span>
                        </a>
                    </div>
                @endif
            </form>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div style="display:flex;gap:8px;padding:10px 14px;background:var(--green-bg);border:1px solid var(--green-dim);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:var(--green)">
                <i class="fas fa-check-circle" style="margin-top:1px;flex-shrink:0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div style="display:flex;gap:8px;padding:10px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:var(--red)">
                <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Table Card --}}
        <div class="table-card">
            <div class="table-head-row">
                <div class="table-title">
                    <i class="fas fa-exchange-alt" style="font-size:12px;color:var(--blue)"></i>
                    <span data-bn="লেনদেন সমূহ" data-en="Transactions">লেনদেন সমূহ</span>
                    <span class="count-badge">{{ $transactions->total() }}</span>
                </div>
            </div>

            @if($transactions->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p data-bn="কোনো লেনদেন পাওয়া যায়নি।" data-en="No transactions found.">কোনো লেনদেন পাওয়া যায়নি।</p>
                </div>
            @else

                {{-- Desktop Table --}}
                <div class="tbl-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th data-bn="TXN ID" data-en="TXN ID">TXN ID</th>
                            <th data-bn="সদস্য" data-en="Member">সদস্য</th>
                            <th data-bn="ধরন" data-en="Type">ধরন</th>
                            <th data-bn="পরিমাণ" data-en="Amount">পরিমাণ</th>
                            <th data-bn="বকেয়া / ব্যালেন্স" data-en="Due / Balance">বকেয়া / ব্যালেন্স</th>
                            <th data-bn="মাধ্যম" data-en="Method">মাধ্যম</th>
                            <th data-bn="স্ট্যাটাস" data-en="Status">স্ট্যাটাস</th>
                            <th data-bn="তারিখ" data-en="Date">তারিখ</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($transactions as $txn)
                            @php
                                $isPlus  = in_array($txn->type, ['deposit','monthly_savings']);
                                $isMinus = in_array($txn->type, ['withdraw','loan_disburse']);
                                $amtCls  = $isPlus ? 'amt-plus' : ($isMinus ? 'amt-minus' : 'amt-neutral');
                                $amtPfx  = $isPlus ? '+' : ($isMinus ? '-' : '');
                                $isLoanBalanceRow = $txn->loan && in_array($txn->type, ['loan_disburse', 'loan_installment'], true);
                                $loanDueAmount = $isLoanBalanceRow
                                    ? max(0, (float) ($txn->loan->remaining_amount ?? ((float) $txn->loan->total_payable - (float) $txn->loan->paid_amount)))
                                    : null;
                                $loanPaidAmount = $isLoanBalanceRow ? max(0, (float) $txn->loan->paid_amount) : null;
                                $senderNumber = null;
                                if ($txn->note && preg_match('/প্রেরকের নম্বর:\s*([^|]+)/u', $txn->note, $senderMatch)) {
                                    $senderNumber = trim($senderMatch[1]);
                                }
                                $methodLabel = ['bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'ব্যাংক', 'cash' => 'নগদ'][$txn->payment_method] ?? strtoupper((string) $txn->payment_method);
                            @endphp
                            <tr>
                                <td>
                                    <span style="font-family:var(--mono);font-size:11px;color:var(--text3)">{{ $txn->txn_id }}</span>
                                    @if($txn->receipt_number)
                                        <div style="font-family:var(--mono);font-size:10px;color:var(--blue);margin-top:2px">
                                            <i class="fas fa-receipt" style="font-size:9px"></i> {{ $txn->receipt_number }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($txn->member)
                                        <div style="font-size:12px;font-weight:600;color:var(--text)">{{ $txn->member->name }}</div>
                                        <div style="font-size:10px;color:var(--text3)">{{ $txn->member->member_id }}</div>
                                        <div style="font-size:10px;color:var(--text2);margin-top:2px">{{ $senderNumber ? 'প্রেরক: '.$senderNumber.' · ' : '' }}{{ $methodLabel }}</div>
                                    @else
                                        <div style="font-size:12px;font-weight:600;color:var(--red)">
                                            @if($txn->loan?->external_name)
                                                {{ $txn->loan->external_name }}
                                            @else
                                                <i class="fas fa-exclamation-triangle" style="font-size:10px"></i> সদস্য পাওয়া যায়নি
                                            @endif
                                        </div>
                                        <div style="font-size:10px;color:var(--text3)">ID: {{ $txn->member?->member_id ?? $txn->loan?->loan_id ?? 'N/A' }}</div>
                                        <div style="font-size:10px;color:var(--text2);margin-top:2px">{{ $senderNumber ? 'প্রেরক: '.$senderNumber.' · ' : '' }}{{ $methodLabel }}</div>
                                    @endif
                                </td>
                                <td>{!! $txn->type_badge !!}</td>
                                <td>
                                    <span class="{{ $amtCls }}">{{ $amtPfx }}৳{{ number_format($txn->amount, 0) }}</span>
                                </td>
                                <td>
                                    <span style="font-family:var(--mono);font-size:12px;color:var(--text2)">
                                        @if($txn->status === 'pending') অনুমোদনের পর
                                        @elseif($isLoanBalanceRow) <span style="font-weight:700"><span style="color:var(--green)">জমা ৳{{ number_format($loanPaidAmount, 0) }}</span><br><span style="color:{{ $loanDueAmount <= 0 ? 'var(--green)' : 'var(--red)' }}">বকেয়া ৳{{ number_format($loanDueAmount, 0) }}{{ $loanDueAmount <= 0 ? ' · সম্পূর্ণ' : '' }}</span></span>
                                        @elseif($txn->balance_after !== null) ৳{{ number_format($txn->balance_after, 0) }} @else — @endif
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size:11px;color:var(--text2);text-transform:uppercase">{{ $txn->payment_method }}</span>
                                </td>
                                <td>
                                    @if($txn->status === 'paid')
                                        <span class="status-paid" data-bn="পরিশোধিত" data-en="Paid">পরিশোধিত</span>
                                    @elseif($txn->status === 'overdue')
                                        <span class="status-overdue" data-bn="মেয়াদোত্তীর্ণ" data-en="Overdue">মেয়াদোত্তীর্ণ</span>
                                    @elseif($txn->status === 'rejected')
                                        <span class="status-overdue" data-bn="বাতিল" data-en="Rejected">বাতিল</span>
                                    @else
                                        <span class="status-pending" data-bn="অপেক্ষমান" data-en="Pending">অপেক্ষমান</span>
                                    @endif
                                </td>
                                <td>
                            <span style="font-size:11px;color:var(--text3);white-space:nowrap">
                                {{ $txn->transaction_date->format('d M Y') }}
                            </span>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:5px">
                                        <a href="{{ route('backend.transactions.show', $txn) }}"
                                           class="btn-icon" title="বিস্তারিত">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('backend.transactions.receipt', $txn->receipt_number ? ['receipt_number' => $txn->receipt_number] : ['transaction_id' => $txn->id]) }}"
                                           class="btn-icon" title="রসিদ / ইনভয়েস" aria-label="রসিদ / ইনভয়েস">
                                            <i class="fas fa-receipt"></i>
                                        </a>
                                        @if($txn->status === 'pending' && (auth()->user()->hasRole('super-admin') || auth()->user()->can('backend.transactions.approve')))
                                            <form method="POST"
                                                  action="{{ route('backend.transactions.approve', $txn) }}"
                                                  onsubmit="return confirm('এই অনুরোধ অনুমোদন করবেন?')">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn-icon" title="অনুমোদন করুন"
                                                        style="background:var(--green-bg);color:var(--green);border-color:var(--green)">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            @if(auth()->user()->hasRole('super-admin') || auth()->user()->can('backend.transactions.reject'))
                                            <form method="POST"
                                                  action="{{ route('backend.transactions.reject', $txn) }}"
                                                  onsubmit="return confirm('এই অনুরোধ বাতিল করবেন?')">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn-icon danger" title="বাতিল করুন">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                            @endif
                                        @endif
                                        @if($txn->transaction_date->isToday() && $txn->status === 'paid' && !$txn->loan_id && !in_array($txn->type, ['loan_disburse', 'referral_bonus'], true))
                                            <form method="POST"
                                                  action="{{ route('backend.transactions.destroy', $txn) }}"
                                                  onsubmit="return confirm('এই লেনদেন বাতিল করবেন?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-icon danger" title="বাতিল করুন">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card List --}}
                <div class="mob-list">
                    @foreach($transactions as $txn)
                        @php
                            $isPlus  = in_array($txn->type, ['deposit','monthly_savings']);
                            $isMinus = in_array($txn->type, ['withdraw','loan_disburse']);
                            $amtCls  = $isPlus ? 'amt-plus' : ($isMinus ? 'amt-minus' : 'amt-neutral');
                            $amtPfx  = $isPlus ? '+' : ($isMinus ? '-' : '');
                        @endphp
                        <div class="mob-item">
                            <div class="mob-top">
                                <div>
                                    <div class="mob-name">
                                        @if($txn->member)
                                            {{ $txn->member->name }}
                                        @else
                                            {{ $txn->loan?->external_name ?? 'সদস্য পাওয়া যায়নি' }}
                                        @endif
                                    </div>
                                    <div class="mob-meta">
                                        {{ $txn->txn_id }}
                                        @if($txn->receipt_number)
                                            · <i class="fas fa-receipt" style="font-size:9px;color:var(--blue)"></i> {{ $txn->receipt_number }}
                                        @endif
                                        · {{ $txn->transaction_date->format('d M Y') }}
                                    </div>
                                    <div class="mob-meta" style="margin-top:2px">{{ $senderNumber ? 'প্রেরক: '.$senderNumber.' · ' : '' }}{{ $methodLabel }}</div>
                                </div>
                                <span class="{{ $amtCls }}" style="font-size:15px">{{ $amtPfx }}৳{{ number_format($txn->amount, 0) }}</span>
                            </div>
                            <div class="mob-row">
                                <div style="display:flex;align-items:center;gap:6px">
                                    {!! $txn->type_badge !!}
                                    @if($txn->status === 'paid')
                                        <span class="status-paid">পরিশোধিত</span>
                                    @elseif($txn->status === 'overdue')
                                        <span class="status-overdue">মেয়াদোত্তীর্ণ</span>
                                    @else
                                        <span class="status-pending">অপেক্ষমান</span>
                                    @endif
                                </div>
                                <div style="display:flex;gap:5px">
                                    <a href="{{ route('backend.transactions.show', $txn) }}" class="btn-icon">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('backend.transactions.receipt', $txn->receipt_number ? ['receipt_number' => $txn->receipt_number] : ['transaction_id' => $txn->id]) }}"
                                       class="btn-icon" title="রসিদ / ইনভয়েস" aria-label="রসিদ / ইনভয়েস">
                                        <i class="fas fa-receipt"></i>
                                    </a>
                                    @if($txn->status === 'pending' && (auth()->user()->hasRole('super-admin') || auth()->user()->can('backend.transactions.approve')))
                                        <form method="POST" action="{{ route('backend.transactions.approve', $txn) }}"
                                              onsubmit="return confirm('এই অনুরোধ অনুমোদন করবেন?')">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn-icon" style="background:var(--green-bg);color:var(--green);border-color:var(--green)">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        @if(auth()->user()->hasRole('super-admin') || auth()->user()->can('backend.transactions.reject'))
                                        <form method="POST" action="{{ route('backend.transactions.reject', $txn) }}"
                                              onsubmit="return confirm('এই অনুরোধ বাতিল করবেন?')">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn-icon danger">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        @endif
                                    @endif
                                    @if($txn->transaction_date->isToday() && $txn->status === 'paid' && !$txn->loan_id && !in_array($txn->type, ['loan_disburse', 'referral_bonus'], true))
                                        <form method="POST" action="{{ route('backend.transactions.destroy', $txn) }}"
                                              onsubmit="return confirm('এই লেনদেন বাতিল করবেন?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-icon danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            <div class="mob-row" style="margin-top:2px">
                                <span class="mob-label">বকেয়া / ব্যালেন্স:</span>
                                <span class="mob-val">@if($txn->status === 'pending') অনুমোদনের পর
                                @elseif($isLoanBalanceRow) <span style="font-weight:700"><span style="color:var(--green)">জমা ৳{{ number_format($loanPaidAmount, 0) }}</span><br><span style="color:{{ $loanDueAmount <= 0 ? 'var(--green)' : 'var(--red)' }}">বকেয়া ৳{{ number_format($loanDueAmount, 0) }}{{ $loanDueAmount <= 0 ? ' · সম্পূর্ণ' : '' }}</span></span>
                                @elseif($txn->balance_after !== null) ৳{{ number_format($txn->balance_after, 0) }} @else — @endif</span>
                            </div>
                        </div>
                    @endforeach
                </div>

            @endif
        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())
            <div class="pagination-wrap">
                <span>মোট {{ $transactions->total() }} টি · পৃষ্ঠা {{ $transactions->currentPage() }}/{{ $transactions->lastPage() }}</span>
                <div class="page-links">
                    {{-- Previous --}}
                    @if($transactions->onFirstPage())
                        <span class="disabled"><i class="fas fa-chevron-left" style="font-size:10px"></i></span>
                    @else
                        <a href="{{ $transactions->previousPageUrl() }}"><i class="fas fa-chevron-left" style="font-size:10px"></i></a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach($transactions->getUrlRange(max(1,$transactions->currentPage()-2), min($transactions->lastPage(),$transactions->currentPage()+2)) as $page => $url)
                        @if($page == $transactions->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if($transactions->hasMorePages())
                        <a href="{{ $transactions->nextPageUrl() }}"><i class="fas fa-chevron-right" style="font-size:10px"></i></a>
                    @else
                        <span class="disabled"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
                    @endif
                </div>
            </div>
        @endif

    </div>
@endsection
