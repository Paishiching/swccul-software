@extends('backend.master')

@section('title', 'লভ্যাংশ বিতরণ বিস্তারিত')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-profit-distributions-show-blade-.css') }}">

        <div class="page-header">
            <a href="{{ route('backend.profit-distributions.index') }}"
               style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap">
                <i class="fas fa-arrow-left" style="font-size:11px"></i>
                <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
            </a>
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)">
                    @if($profitDistribution->period_type === 'monthly')
                        {{ \Carbon\Carbon::create()->month($profitDistribution->month)->translatedFormat('F') }} {{ $profitDistribution->year }}
                    @else
                        {{ $profitDistribution->year }} (বার্ষিক)
                    @endif
                    সালের লভ্যাংশ বিতরণ
                </h2>
                <p style="font-size:11px;color:var(--text3)">
                    অনুমোদনকারী: {{ $profitDistribution->createdBy?->name ?? '—' }} ·
                    তারিখ: {{ $profitDistribution->approved_at?->format('d M Y, h:i A') ?? '—' }}
                </p>
            </div>
        </div>

        @if(session('success'))
            <div style="display:flex;gap:8px;padding:10px 14px;background:var(--green-bg);border:1px solid var(--green-dim);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:var(--green)">
                <i class="fas fa-check-circle" style="margin-top:1px;flex-shrink:0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Summary --}}
        <div class="summary-grid">

            <div class="sum-card">
                <div class="sum-icon blue"><i class="fas fa-percentage"></i></div>
                <div>
                    @if($profitDistribution->rate_mode === 'tenure')
                        <div class="sum-label" data-bn="মেয়াদভিত্তিক হার + বোনাস" data-en="Tenure Rate + Bonus">মেয়াদভিত্তিক হার + বোনাস</div>
                        <div class="sum-val" style="font-size:13px">
                            {{ number_format($profitDistribution->tenure_base_rate,1) }}%
                            → {{ number_format($profitDistribution->tenure_milestone_months) }}মাসে {{ number_format($profitDistribution->tenure_milestone_rate,1) }}%
                            (+{{ number_format($profitDistribution->tenure_increment_rate,1) }}%/মাইলস্টোন)
                            + {{ number_format($profitDistribution->bonus_rate,1) }}%
                        </div>
                    @else
                        <div class="sum-label" data-bn="লভ্যাংশ / বোনাস হার" data-en="Profit / Bonus Rate">লভ্যাংশ / বোনাস হার</div>
                        <div class="sum-val">{{ number_format($profitDistribution->profit_rate,1) }}% + {{ number_format($profitDistribution->bonus_rate,1) }}%</div>
                    @endif
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon green"><i class="fas fa-coins"></i></div>
                <div>
                    <div class="sum-label" data-bn="মোট বিতরণকৃত" data-en="Total Distributed">মোট বিতরণকৃত</div>
                    <div class="sum-val">৳{{ number_format($profitDistribution->total_distributed, 0) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon orange"><i class="fas fa-users"></i></div>
                <div>
                    <div class="sum-label" data-bn="উপকৃত সদস্য" data-en="Members Benefited">উপকৃত সদস্য</div>
                    <div class="sum-val">{{ $profitDistribution->items->count() }}</div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="table-card">
            <div class="table-head-row">
                <div class="table-title">
                    <i class="fas fa-table" style="font-size:12px;color:var(--blue)"></i>
                    <span data-bn="সদস্যভিত্তিক হিসাব" data-en="Per-Member Breakdown">সদস্যভিত্তিক হিসাব</span>
                    <span class="count-badge">{{ $profitDistribution->items->count() }}</span>
                </div>
                <span class="status-approved" data-bn="অনুমোদিত" data-en="Approved">অনুমোদিত</span>
            </div>

            {{-- Desktop --}}
            <div class="tbl-wrap">
                <table>
                    <thead>
                    <tr>
                        <th data-bn="সদস্য" data-en="Member">সদস্য</th>
                        <th data-bn="গড় ব্যালেন্স" data-en="Avg Balance">গড় ব্যালেন্স</th>
                        <th data-bn="নিয়মিত মাস" data-en="Regular Months">নিয়মিত মাস</th>
                        <th data-bn="রেট (%)" data-en="Rate (%)">রেট (%)</th>
                        <th data-bn="মূল লভ্যাংশ" data-en="Base Profit">মূল লভ্যাংশ</th>
                        <th data-bn="বোনাস" data-en="Bonus">বোনাস</th>
                        <th data-bn="মোট" data-en="Total">মোট</th>
                        <th data-bn="লেনদেন" data-en="Transaction">লেনদেন</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($profitDistribution->items as $item)
                        <tr>
                            <td>
                                <div style="font-size:12px;font-weight:600;color:var(--text)">{{ $item->member->name }}</div>
                                <div style="font-size:10px;color:var(--text3)">{{ $item->member->member_id }}</div>
                            </td>
                            <td><span class="amt-neutral">৳{{ number_format($item->avg_balance, 0) }}</span></td>
                            <td>{{ $item->regular_months }}/12</td>
                            <td><span class="amt-neutral">{{ number_format($item->profit_rate, 2) }}%</span></td>
                            <td><span class="amt-neutral">৳{{ number_format($item->base_profit, 0) }}</span></td>
                            <td><span class="amt-neutral">৳{{ number_format($item->bonus_amount, 0) }}</span></td>
                            <td><span class="amt-plus">৳{{ number_format($item->total_profit, 0) }}</span></td>
                            <td>
                                @if($item->transaction_id)
                                    <a href="{{ route('backend.transactions.show', $item->transaction_id) }}" class="btn-icon" title="লেনদেন দেখুন">
                                        <i class="fas fa-receipt"></i>
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile --}}
            <div class="mob-list">
                @foreach($profitDistribution->items as $item)
                    <div class="mob-item">
                        <div class="mob-top">
                            <div>
                                <div class="mob-name">{{ $item->member->name }}</div>
                                <div class="mob-meta">{{ $item->member->member_id }} · নিয়মিত {{ $item->regular_months }}/12 মাস</div>
                            </div>
                            <span class="amt-plus" style="font-size:14px">৳{{ number_format($item->total_profit, 0) }}</span>
                        </div>
                        <div class="mob-row">
                            <span class="mob-label">গড় ব্যালেন্স:</span>
                            <span class="mob-val">৳{{ number_format($item->avg_balance, 0) }}</span>
                        </div>
                        <div class="mob-row">
                            <span class="mob-label">রেট:</span>
                            <span class="mob-val">{{ number_format($item->profit_rate, 2) }}%</span>
                        </div>
                        <div class="mob-row">
                            <span class="mob-label">মূল + বোনাস:</span>
                            <span class="mob-val">৳{{ number_format($item->base_profit, 0) }} + ৳{{ number_format($item->bonus_amount, 0) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
@endsection
