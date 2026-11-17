@extends('backend.master')

@section('title', 'বকেয়া তালিকা')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-loans-due-list-blade-.css') }}">

        <a href="{{ route('backend.loans.index') }}" class="btn-back">
            <i class="fas fa-arrow-left" style="font-size:11px"></i> ফিরে যান
        </a>

        <h2 style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:14px">সকল বকেয়া ঋণগ্রহীতার তালিকা</h2>
        <div class="due-summary-grid">
            <div class="due-summary-card">
                <div class="due-summary-label">মোট ঋণগ্রহীতা</div>
                <div class="due-summary-value">{{ $summary['total_borrowers'] }} জন</div>
            </div>
            <div class="due-summary-card">
                <div class="due-summary-label">মোট সক্রিয় ঋণ</div>
                <div class="due-summary-value">{{ $summary['total_loans'] }} টি</div>
            </div>
            <div class="due-summary-card">
                <div class="due-summary-label">মোট বকেয়া</div>
                <div class="due-summary-value" style="color:var(--red)">৳{{ number_format($summary['total_due'], 0) }}</div>
            </div>
            <div class="due-summary-card">
                <div class="due-summary-label">মোট বকেয়া মুনাফা</div>
                <div class="due-summary-value" style="color:var(--purple,#b47aff)">৳{{ number_format($summary['total_due_profit'], 0) }}</div>
            </div>
            <div class="due-summary-card">
                <div class="due-summary-label">মোট বকেয়া আসল (মুনাফা বাদে)</div>
                <div class="due-summary-value" style="color:var(--green)">৳{{ number_format($summary['total_due_principal'], 0) }}</div>
            </div>
        </div>

        <div class="due-table-card">
            <table>
                <thead>
                <tr>
                    <th>ঋণ ID</th>
                    <th>ঋণগ্রহীতার নাম</th>
                    <th>ধরন</th>
                    <th>মোট ঋণ সংখ্যা</th>
                    <th>মোট বকেয়া (৳)</th>
                    <th>বকেয়া মুনাফা (৳)</th>
                    <th>বকেয়া আসল (৳)</th>
                </tr>
                </thead>
                <tbody>
                @forelse($grouped as $row)
                    <tr>
                        <td style="font-family:var(--mono);font-size:12px;font-weight:700;color:var(--blue)">{{ $row['loan_ids'] }}</td>
                        <td>
                            <div class="due-name">{{ $row['name'] }}</div>
                            @if($row['phone'])
                                <div class="due-phone">{{ $row['phone'] }}</div>
                            @endif
                        </td>
                        <td>
                            @if($row['borrower_type']==='external')
                                <span style="font-size:11px;color:var(--yellow);background:var(--yellow-bg);padding:2px 7px;border-radius:20px;font-weight:600">বহিরাগত</span>
                            @else
                                <span style="font-size:11px;color:var(--blue);background:var(--blue-bg);padding:2px 7px;border-radius:20px;font-weight:600">সদস্য</span>
                            @endif
                        </td>
                        <td>{{ $row['loan_count'] }} টি</td>
                        <td class="due-amount">৳{{ number_format($row['total_due'], 0) }}</td>
                        <td style="font-family:var(--mono);font-weight:700;color:var(--purple,#b47aff)">৳{{ number_format($row['due_profit'], 0) }}</td>
                        <td style="font-family:var(--mono);font-weight:700;color:var(--green)">৳{{ number_format($row['due_principal'], 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;padding:30px;color:var(--text3)">কোনো বকেয়া ঋণ নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
