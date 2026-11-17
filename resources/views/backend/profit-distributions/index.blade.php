@extends('backend.master')

@section('title', 'লভ্যাংশ বিতরণ')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-profit-distributions-index-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 class="page-title" data-bn="লভ্যাংশ বিতরণ" data-en="Profit Distribution">লভ্যাংশ বিতরণ</h2>
                <p class="page-sub" data-bn="বছরভিত্তিক সদস্য লভ্যাংশ হিসাব ও বিতরণ" data-en="Yearly member profit calculation & distribution">বছরভিত্তিক সদস্য লভ্যাংশ হিসাব ও বিতরণ</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="{{ route('backend.profit-distributions.member-summary') }}" class="btn-new" style="background:var(--bg2);border:1px solid var(--border);color:var(--text2)">
                    <i class="fas fa-user-friends" style="font-size:11px"></i>
                    <span data-bn="সদস্যভিত্তিক সারাংশ" data-en="Member Summary">সদস্যভিত্তিক সারাংশ</span>
                </a>
                <a href="{{ route('backend.profit-distributions.create') }}" class="btn-new">
                    <i class="fas fa-plus" style="font-size:11px"></i>
                    <span data-bn="নতুন হিসাব" data-en="New Calculation">নতুন হিসাব</span>
                </a>
            </div>
        </div>
        {{-- Summary Cards --}}
        <div class="summary-grid">
            <div class="sum-card">
                <div class="sum-icon green"><i class="fas fa-coins"></i></div>
                <div>
                    <div class="sum-label" data-bn="মোট বিতরণকৃত লভ্যাংশ" data-en="Total Distributed">মোট বিতরণকৃত লভ্যাংশ</div>
                    <div class="sum-val">৳{{ number_format($stats['total_distributed'], 0) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon blue"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <div class="sum-label" data-bn="এই বছরের বিতরণ ({{ now()->year }})" data-en="This Year">এই বছরের বিতরণ ({{ now()->year }})</div>
                    <div class="sum-val">৳{{ number_format($stats['this_year_distributed'], 0) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon orange"><i class="fas fa-piggy-bank"></i></div>
                <div>
                    <div class="sum-label" data-bn="সর্বমোট সদস্য জমা" data-en="Total Member Deposit">সর্বমোট সদস্য জমা</div>
                    <div class="sum-val">৳{{ number_format($stats['total_deposit'], 0) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon purple"><i class="fas fa-users"></i></div>
                <div>
                    <div class="sum-label" data-bn="উপকৃত সদস্য সংখ্যা" data-en="Members Paid">উপকৃত সদস্য সংখ্যা</div>
                    <div class="sum-val">{{ number_format($stats['total_members_paid']) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon blue"><i class="fas fa-list-ol"></i></div>
                <div>
                    <div class="sum-label" data-bn="মোট বিতরণ সংখ্যা" data-en="Total Distributions">মোট বিতরণ সংখ্যা</div>
                    <div class="sum-val">{{ number_format($stats['total_distributions']) }}</div>
                </div>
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
                    <i class="fas fa-coins" style="font-size:12px;color:var(--blue)"></i>
                    <span data-bn="বার্ষিক লভ্যাংশ তালিকা" data-en="Yearly Distributions">বার্ষিক লভ্যাংশ তালিকা</span>
                    <span class="count-badge">{{ $distributions->total() }}</span>
                </div>
            </div>

            @if($distributions->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p data-bn="এখনো কোনো লভ্যাংশ বিতরণ করা হয়নি।" data-en="No profit distribution yet.">এখনো কোনো লভ্যাংশ বিতরণ করা হয়নি।</p>
                </div>
            @else
                {{-- Desktop Table --}}
                <div class="tbl-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th data-bn="সময়কাল" data-en="Period">সময়কাল</th>
                            <th data-bn="লভ্যাংশ হার" data-en="Profit Rate">লভ্যাংশ হার</th>
                            <th data-bn="বোনাস হার" data-en="Bonus Rate">বোনাস হার</th>
                            <th data-bn="মোট বিতরণ" data-en="Total Distributed">মোট বিতরণ</th>
                            <th data-bn="সদস্য সংখ্যা" data-en="Members">সদস্য সংখ্যা</th>
                            <th data-bn="স্ট্যাটাস" data-en="Status">স্ট্যাটাস</th>
                            <th data-bn="অনুমোদনের তারিখ" data-en="Approved At">অনুমোদনের তারিখ</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($distributions as $dist)
                            <tr>
                                <td>
    <span style="font-weight:700;color:var(--text)">
        @if($dist->period_type === 'monthly')
            {{ \Carbon\Carbon::create()->month($dist->month)->translatedFormat('F') }} {{ $dist->year }}
        @else
            {{ $dist->year }} (বার্ষিক)
        @endif
    </span>
                                </td>

                                <td><span style="font-family:var(--mono)">{{ number_format($dist->profit_rate, 2) }}%</span></td>
                                <td><span style="font-family:var(--mono)">{{ number_format($dist->bonus_rate, 2) }}%</span></td>
                                <td><span class="amt-plus">৳{{ number_format($dist->total_distributed, 0) }}</span></td>
                                <td>{{ $dist->items()->count() }}</td>
                                <td>
                                    @if($dist->status === 'approved')
                                        <span class="status-approved" data-bn="অনুমোদিত" data-en="Approved">অনুমোদিত</span>
                                    @else
                                        <span class="status-draft" data-bn="খসড়া" data-en="Draft">খসড়া</span>
                                    @endif
                                </td>
                                <td>
                                <span style="font-size:11px;color:var(--text3);white-space:nowrap">
                                    {{ $dist->approved_at?->format('d M Y') ?? '—' }}
                                </span>
                                </td>
                                <td>
                                    <a href="{{ route('backend.profit-distributions.show', $dist) }}" class="btn-icon" title="বিস্তারিত">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card List --}}
                <div class="mob-list">
                    @foreach($distributions as $dist)
                        <div class="mob-item">
                            <div class="mob-top">
                                <div>
                                    <div class="mob-name">
                                        @if($dist->period_type === 'monthly')
                                            {{ \Carbon\Carbon::create()->month($dist->month)->translatedFormat('F') }} {{ $dist->year }}
                                        @else
                                            {{ $dist->year }} সাল (বার্ষিক)
                                        @endif
                                    </div>
                                    <div class="mob-meta">লভ্যাংশ {{ number_format($dist->profit_rate,2) }}% · বোনাস {{ number_format($dist->bonus_rate,2) }}%</div>
                                </div>
                                <a href="{{ route('backend.profit-distributions.show', $dist) }}" class="btn-icon">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            <div class="mob-row">
                                @if($dist->status === 'approved')
                                    <span class="status-approved">অনুমোদিত</span>
                                @else
                                    <span class="status-draft">খসড়া</span>
                                @endif
                                <span class="amt-plus">৳{{ number_format($dist->total_distributed, 0) }}</span>
                            </div>
                            <div class="mob-row">
                                <span class="mob-label">সদস্য:</span>
                                <span class="mob-val">{{ $dist->items()->count() }} জন</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Pagination --}}
        @if($distributions->hasPages())
            <div class="pagination-wrap">
                <span>মোট {{ $distributions->total() }} টি · পৃষ্ঠা {{ $distributions->currentPage() }}/{{ $distributions->lastPage() }}</span>
                <div class="page-links">
                    @if($distributions->onFirstPage())
                        <span class="disabled"><i class="fas fa-chevron-left" style="font-size:10px"></i></span>
                    @else
                        <a href="{{ $distributions->previousPageUrl() }}"><i class="fas fa-chevron-left" style="font-size:10px"></i></a>
                    @endif
                    @foreach($distributions->getUrlRange(max(1,$distributions->currentPage()-2), min($distributions->lastPage(),$distributions->currentPage()+2)) as $page => $url)
                        @if($page == $distributions->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($distributions->hasMorePages())
                        <a href="{{ $distributions->nextPageUrl() }}"><i class="fas fa-chevron-right" style="font-size:10px"></i></a>
                    @else
                        <span class="disabled"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
                    @endif
                </div>
            </div>
        @endif

    </div>
@endsection
