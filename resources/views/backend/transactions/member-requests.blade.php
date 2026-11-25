@extends('backend.master')

@section('title', 'লেনদেন অনুরোধ')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-member-requests.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 class="page-title" data-bn="লেনদেন অনুরোধ" data-en="Transaction Requests">লেনদেন অনুরোধ</h2>
                <p class="page-sub" data-bn="জমা, লোন কিস্তি ও উত্তোলনের অনুরোধ যাচাই করুন" data-en="Verify deposits, loan payments and withdrawal requests">জমা, লোন কিস্তি ও উত্তোলনের অনুরোধ যাচাই করুন</p>
            </div>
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
                    <i class="fas fa-clipboard-check" style="font-size:12px;color:var(--blue)"></i>
                    <span data-bn="সকল অনুরোধ" data-en="All Requests">সকল অনুরোধ</span>
                    <span class="count-badge">{{ $requests->total() }}</span>
                </div>
            </div>

            @if($requests->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p data-bn="কোনো অনুরোধ পাওয়া যায়নি।" data-en="No requests found.">কোনো অনুরোধ পাওয়া যায়নি।</p>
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
                            <th data-bn="মাধ্যম" data-en="Method">মাধ্যম</th>
                            <th data-bn="স্ট্যাটাস" data-en="Status">স্ট্যাটাস</th>
                            <th data-bn="তারিখ" data-en="Date">তারিখ</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($requests as $txn)
                            @php
                                $isPlus = $txn->type !== 'withdraw';
                                $borrowerName = $txn->member?->name ?? $txn->loan?->external_name ?? '—';
                                $borrowerId = $txn->member?->member_id ?? $txn->loan?->loan_id ?? '—';
                                $requestType = [
                                    'deposit' => 'শেয়ার জমা',
                                    'monthly_savings' => 'সঞ্চয় জমা',
                                    'withdraw' => 'উত্তোলন',
                                    'loan_installment' => 'লোন কিস্তি',
                                    'loan_penalty' => 'লোন জরিমানা',
                                    'share_penalty' => 'শেয়ার জরিমানা',
                                ][$txn->type] ?? $txn->type_label;
                            @endphp
                            <tr>
                                <td>
                                    <span style="font-family:var(--mono);font-size:11px;color:var(--text3)">{{ $txn->txn_id }}</span>
                                </td>
                                <td>
                                    <div style="font-size:12px;font-weight:600;color:var(--text)">{{ $borrowerName }}</div>
                                    <div style="font-size:10px;color:var(--text3)">{{ $borrowerId }}</div>
                                </td>
                                <td>
                                    <span class="tx-type {{ $isPlus ? 'deposit' : 'withdraw' }}">
                                        {{ $requestType }}
                                    </span>
                                </td>
                                <td>
                                    <span class="{{ $isPlus ? 'amt-plus' : 'amt-minus' }}">
                                        {{ $isPlus ? '+' : '-' }}৳{{ number_format($txn->amount, 0) }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size:11px;color:var(--text2);text-transform:uppercase">{{ $txn->payment_method }}</span>
                                </td>
                                <td>
                                    @if($txn->status === 'paid')
                                        <span class="status-paid">পরিশোধিত</span>
                                    @elseif($txn->status === 'rejected')
                                        <span class="status-overdue">বাতিল</span>
                                    @else
                                        <span class="status-pending">অপেক্ষমান</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size:11px;color:var(--text3);white-space:nowrap">
                                        {{ $txn->transaction_date->format('d M Y') }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:5px">
                                        <a href="{{ route('backend.transactions.show', $txn) }}" class="btn-icon" title="বিস্তারিত">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($txn->status === 'pending')
                                            <form method="POST" action="{{ route('backend.transactions.approve', $txn) }}"
                                                  onsubmit="return confirm('এই অনুরোধ অনুমোদন করবেন?')">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn-icon" title="অনুমোদন করুন"
                                                        style="background:var(--green-bg);color:var(--green);border-color:var(--green)">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('backend.transactions.reject', $txn) }}"
                                                  onsubmit="return confirm('এই অনুরোধ বাতিল করবেন?')">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn-icon danger" title="বাতিল করুন">
                                                    <i class="fas fa-times"></i>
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
                    @foreach($requests as $txn)
                        @php
                            $isPlus = $txn->type !== 'withdraw';
                            $borrowerName = $txn->member?->name ?? $txn->loan?->external_name ?? '—';
                            $requestType = [
                                'deposit' => 'শেয়ার জমা',
                                'monthly_savings' => 'সঞ্চয় জমা',
                                'withdraw' => 'উত্তোলন',
                                'loan_installment' => 'লোন কিস্তি',
                                'loan_penalty' => 'লোন জরিমানা',
                                'share_penalty' => 'শেয়ার জরিমানা',
                            ][$txn->type] ?? $txn->type_label;
                        @endphp
                        <div class="mob-item">
                            <div class="mob-top">
                                <div>
                                    <div class="mob-name">{{ $borrowerName }}</div>
                                    <div class="mob-meta">
                                        {{ $txn->txn_id }} · {{ $txn->transaction_date->format('d M Y') }}
                                    </div>
                                </div>
                                <span class="{{ $isPlus ? 'amt-plus' : 'amt-minus' }}" style="font-size:15px">
                                    {{ $isPlus ? '+' : '-' }}৳{{ number_format($txn->amount, 0) }}
                                </span>
                            </div>
                            <div class="mob-row">
                                <div style="display:flex;align-items:center;gap:6px">
                                    <span class="tx-type {{ $isPlus ? 'deposit' : 'withdraw' }}">
                                        {{ $requestType }}
                                    </span>
                                    @if($txn->status === 'paid')
                                        <span class="status-paid">পরিশোধিত</span>
                                    @elseif($txn->status === 'rejected')
                                        <span class="status-overdue">বাতিল</span>
                                    @else
                                        <span class="status-pending">অপেক্ষমান</span>
                                    @endif
                                </div>
                                <div style="display:flex;gap:5px">
                                    <a href="{{ route('backend.transactions.show', $txn) }}" class="btn-icon">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($txn->status === 'pending')
                                        <form method="POST" action="{{ route('backend.transactions.approve', $txn) }}"
                                              onsubmit="return confirm('এই অনুরোধ অনুমোদন করবেন?')">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn-icon" style="background:var(--green-bg);color:var(--green);border-color:var(--green)">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('backend.transactions.reject', $txn) }}"
                                              onsubmit="return confirm('এই অনুরোধ বাতিল করবেন?')">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn-icon danger">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            @endif
        </div>

        {{-- Pagination --}}
        @if($requests->hasPages())
            <div class="pagination-wrap">
                <span>মোট {{ $requests->total() }} টি · পৃষ্ঠা {{ $requests->currentPage() }}/{{ $requests->lastPage() }}</span>
                <div class="page-links">
                    @if($requests->onFirstPage())
                        <span class="disabled"><i class="fas fa-chevron-left" style="font-size:10px"></i></span>
                    @else
                        <a href="{{ $requests->previousPageUrl() }}"><i class="fas fa-chevron-left" style="font-size:10px"></i></a>
                    @endif

                    @foreach($requests->getUrlRange(max(1,$requests->currentPage()-2), min($requests->lastPage(),$requests->currentPage()+2)) as $page => $url)
                        @if($page == $requests->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($requests->hasMorePages())
                        <a href="{{ $requests->nextPageUrl() }}"><i class="fas fa-chevron-right" style="font-size:10px"></i></a>
                    @else
                        <span class="disabled"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
                    @endif
                </div>
            </div>
        @endif

    </div>
@endsection
