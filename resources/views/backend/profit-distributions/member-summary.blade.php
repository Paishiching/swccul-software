@extends('backend.master')

@section('title', 'সদস্যভিত্তিক লভ্যাংশ সারাংশ')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-profit-distributions-member-summary-blade-.css') }}">

        <div class="page-header">
            <div>
                <h2 class="page-title" data-bn="সদস্যভিত্তিক লভ্যাংশ সারাংশ" data-en="Member Profit Summary">সদস্যভিত্তিক লভ্যাংশ সারাংশ</h2>
                <p class="page-sub" data-bn="প্রতিটি সদস্যের মোট জমা ও এখন পর্যন্ত পাওয়া মোট লভ্যাংশ" data-en="Each member's total deposit and total profit received so far">প্রতিটি সদস্যের মোট জমা ও এখন পর্যন্ত পাওয়া মোট লভ্যাংশ</p>
            </div>
            <a href="{{ route('backend.profit-distributions.index') }}" class="btn-back">
                <i class="fas fa-arrow-left" style="font-size:11px"></i>
                <span data-bn="লভ্যাংশ বিতরণে ফিরুন" data-en="Back to Distributions">লভ্যাংশ বিতরণে ফিরুন</span>
            </a>
        </div>

        {{-- Grand Total Summary --}}
        <div class="summary-grid">
            <div class="sum-card">
                <div class="sum-icon blue"><i class="fas fa-piggy-bank"></i></div>
                <div>
                    <div class="sum-label" data-bn="সর্বমোট জমা (সব সদস্য)" data-en="Total Deposit (All Members)">সর্বমোট জমা (সব সদস্য)</div>
                    <div class="sum-val">৳{{ number_format($grandTotals['deposit'], 0) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon green"><i class="fas fa-coins"></i></div>
                <div>
                    <div class="sum-label" data-bn="সর্বমোট প্রফিট (সব সময়ের)" data-en="Total Profit (All-Time)">সর্বমোট প্রফিট (সব সময়ের)</div>
                    <div class="sum-val">৳{{ number_format($grandTotals['profit'], 0) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon orange"><i class="fas fa-wallet"></i></div>
                <div>
                    <div class="sum-label" data-bn="সর্বমোট (জমা + প্রফিট)" data-en="Grand Total (Deposit + Profit)">সর্বমোট (জমা + প্রফিট)</div>
                    <div class="sum-val">৳{{ number_format($grandTotals['deposit'] + $grandTotals['profit'], 0) }}</div>
                </div>
            </div>
        </div>

        {{-- Search --}}
        <div class="search-row">
            <form method="GET" action="{{ route('backend.profit-distributions.member-summary') }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="সদস্যের নাম বা আইডি দিয়ে খুঁজুন...">
                <button type="submit"><i class="fas fa-search"></i> খুঁজুন</button>
            </form>
        </div>

        {{-- Table --}}
        <div class="table-card">
            <div class="table-head-row">
                <div class="table-title">
                    <i class="fas fa-users" style="font-size:12px;color:var(--blue)"></i>
                    <span data-bn="সদস্যভিত্তিক হিসাব" data-en="Per-Member Breakdown">সদস্যভিত্তিক হিসাব</span>
                    <span class="count-badge">{{ $members->total() }}</span>
                </div>
            </div>

            @if($members->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p data-bn="কোনো সদস্য পাওয়া যায়নি।" data-en="No members found.">কোনো সদস্য পাওয়া যায়নি।</p>
                </div>
            @else
                {{-- Desktop --}}
                <div class="tbl-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th data-bn="সদস্য" data-en="Member">সদস্য</th>
                            <th data-bn="মোট জমা" data-en="Total Deposit">মোট জমা</th>
                            <th data-bn="মোট প্রফিট" data-en="Total Profit">মোট প্রফিট</th>
                            <th data-bn="সর্বমোট (জমা+প্রফিট)" data-en="Total (Deposit+Profit)">সর্বমোট (জমা+প্রফিট)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($members as $member)
                            <tr>
                                <td>
                                    <div style="font-size:12px;font-weight:600;color:var(--text)">{{ $member->name }}</div>
                                    <div style="font-size:10px;color:var(--text3)">{{ $member->member_id }}</div>
                                </td>
                                <td><span class="amt-neutral">৳{{ number_format($member->total_deposit, 0) }}</span></td>
                                <td><span class="amt-plus">৳{{ number_format($member->total_profit, 0) }}</span></td>
                                <td><span class="amt-total">৳{{ number_format($member->total_deposit + $member->total_profit, 0) }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile --}}
                <div class="mob-list">
                    @foreach($members as $member)
                        <div class="mob-item">
                            <div class="mob-name">{{ $member->name }}</div>
                            <div class="mob-meta">{{ $member->member_id }}</div>
                            <div class="mob-row">
                                <span class="mob-label">মোট জমা:</span>
                                <span class="mob-val">৳{{ number_format($member->total_deposit, 0) }}</span>
                            </div>
                            <div class="mob-row">
                                <span class="mob-label">মোট প্রফিট:</span>
                                <span class="mob-val" style="color:var(--green)">৳{{ number_format($member->total_profit, 0) }}</span>
                            </div>
                            <div class="mob-row">
                                <span class="mob-label">সর্বমোট:</span>
                                <span class="mob-val" style="color:var(--blue);font-weight:700">৳{{ number_format($member->total_deposit + $member->total_profit, 0) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Pagination --}}
        @if($members->hasPages())
            <div class="pagination-wrap">
                <span>মোট {{ $members->total() }} জন · পৃষ্ঠা {{ $members->currentPage() }}/{{ $members->lastPage() }}</span>
                <div class="page-links">
                    @if($members->onFirstPage())
                        <span class="disabled"><i class="fas fa-chevron-left" style="font-size:10px"></i></span>
                    @else
                        <a href="{{ $members->previousPageUrl() }}"><i class="fas fa-chevron-left" style="font-size:10px"></i></a>
                    @endif
                    @foreach($members->getUrlRange(max(1,$members->currentPage()-2), min($members->lastPage(),$members->currentPage()+2)) as $page => $url)
                        @if($page == $members->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($members->hasMorePages())
                        <a href="{{ $members->nextPageUrl() }}"><i class="fas fa-chevron-right" style="font-size:10px"></i></a>
                    @else
                        <span class="disabled"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
                    @endif
                </div>
            </div>
        @endif

    </div>
@endsection
