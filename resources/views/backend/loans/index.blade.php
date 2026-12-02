@extends('backend.master')

@section('title', 'ঋণ তালিকা')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-loans-index.css') }}">

        {{-- Top Bar --}}
        <div class="page-topbar">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="ঋণ তালিকা" data-en="Loan List">ঋণ তালিকা</h2>
                <p style="font-size:11px;color:var(--text3)" data-bn="সকল ঋণ আবেদন ও সক্রিয় ঋণ" data-en="All loan applications and active loans">সকল ঋণ আবেদন ও সক্রিয় ঋণ</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="{{ route('backend.loans.collect') }}" class="btn-new"><i class="fas fa-money-check-alt" style="font-size:11px"></i> <span data-bn="লোন আদায় / রসিদ" data-en="Loan collection / receipts">লোন আদায় / রসিদ</span></a>
                <button type="button" class="btn-new" id="copyPublicLoanLink" data-url="{{ route('public-loans.create') }}"><i class="fas fa-link" style="font-size:11px"></i> <span data-bn="পাবলিক আবেদন লিংক কপি" data-en="Copy public application link">পাবলিক আবেদন লিংক কপি</span></button>
                <button type="button" class="btn-new" id="copyPublicLoanPaymentLink" data-url="{{ route('public-loan-payments.create') }}"><i class="fas fa-link" style="font-size:11px"></i> <span data-bn="বহিরাগত কিস্তি জমার লিংক কপি" data-en="Copy external installment payment link">বহিরাগত কিস্তি জমার লিংক কপি</span></button>
                <a href="{{ route('backend.loans.create') }}" class="btn-new"><i class="fas fa-plus" style="font-size:11px"></i> <span data-bn="নতুন ঋণ আবেদন" data-en="New loan application">নতুন ঋণ আবেদন</span></a>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon" style="background:var(--blue-bg)">
                    <i class="fas fa-hand-holding-usd" style="color:var(--blue)"></i>
                </div>
                <div>
                    <div class="summary-label" data-bn="মোট বিতরণ" data-en="Total disbursed">মোট বিতরণ</div>
                    <div class="summary-value">৳{{ number_format($summary['total_disbursed'], 0) }}</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon" style="background:var(--yellow-bg)">
                    <i class="fas fa-clock" style="color:var(--yellow)"></i>
                </div>
                <div>
                    <div class="summary-label" data-bn="পেন্ডিং আবেদন" data-en="Pending applications">পেন্ডিং আবেদন</div>
                    <div class="summary-value"><span data-bn="{{ $summary['total_pending_count'] }} টি" data-en="{{ $summary['total_pending_count'] }}">{{ $summary['total_pending_count'] }} টি</span></div>
                    <div class="summary-sub">৳{{ number_format($summary['total_pending_amount'], 0) }}</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon" style="background:var(--blue-bg)">
                    <i class="fas fa-money-bill-wave" style="color:var(--blue)"></i>
                </div>
                <div>
                    <div class="summary-label" data-bn="মোট জমা (কিস্তি)" data-en="Total collected (installments)">মোট জমা (কিস্তি)</div>
                    <div class="summary-value">৳{{ number_format($summary['total_collected'], 0) }}</div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="background:var(--red-bg)">
                    <i class="fas fa-exclamation-circle" style="color:var(--red)"></i>
                </div>
                <div>
                    <div class="summary-label" data-bn="মেয়াদোত্তীর্ণ" data-en="Overdue loans">মেয়াদোত্তীর্ণ</div>
                    <div class="summary-value"><span data-bn="{{ $summary['total_overdue'] }} টি" data-en="{{ $summary['total_overdue'] }}">{{ $summary['total_overdue'] }} টি</span></div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="background:var(--purple-bg,#1e0a33)">
                    <i class="fas fa-coins" style="color:var(--purple,#b47aff)"></i>
                </div>
                <div>
                    <div class="summary-label" data-bn="মোট মুনাফা" data-en="Total profit">মোট মুনাফা</div>
                    <div class="summary-value">৳{{ number_format($summary['total_profit'], 0) }}</div>
                </div>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:10px">
            <div class="summary-card">
                <div class="summary-icon" style="background:var(--green-bg)">
                    <i class="fas fa-check-circle" style="color:var(--green)"></i>
                </div>
                <div>
                    <div class="summary-label" data-bn="মোট বকেয়া" data-en="Total outstanding">মোট বকেয়া</div>
                    <div class="summary-value">৳{{ number_format($summary['total_active'], 0) }}</div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="background:var(--purple-bg,#1e0a33)">
                    <i class="fas fa-piggy-bank" style="color:var(--purple,#b47aff)"></i>
                </div>
                <div>
                    <div class="summary-label" data-bn="বকেয়া মুনাফা" data-en="Outstanding profit">বকেয়া মুনাফা</div>
                    <div class="summary-value">৳{{ number_format($summary['total_due_profit'], 0) }}</div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="background:var(--blue-bg)">
                    <i class="fas fa-wallet" style="color:var(--blue)"></i>
                </div>
                <div>
                    <div class="summary-label" data-bn="বকেয়া আসল" data-en="Outstanding principal">বকেয়া আসল</div>
                    <div class="summary-value">৳{{ number_format($summary['total_due_principal'], 0) }}</div>
                </div>
            </div>
        </div>

        <a href="{{ route('backend.loans.due-list') }}"
           style="display:inline-flex;align-items:center;gap:7px;padding:8px 14px;background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);font-size:12px;font-weight:600;color:var(--text2);text-decoration:none;margin-bottom:14px"
           onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
           onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
            <i class="fas fa-list-ul" style="font-size:11px"></i>
            <span data-bn="সব বকেয়া ঋণগ্রহীতার তালিকা দেখুন" data-en="View all borrowers with outstanding loans">সব বকেয়া ঋণগ্রহীতার তালিকা দেখুন</span>
        </a>
        {{-- Flash Messages --}}
        @if(session('success'))
            <div style="display:flex;gap:10px;padding:10px 13px;background:var(--green-bg);border:1px solid var(--green-dim);border-radius:var(--r);margin-bottom:12px;font-size:13px;color:var(--green)">
                <i class="fas fa-check-circle" style="margin-top:1px;flex-shrink:0"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="display:flex;gap:10px;padding:10px 13px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:12px;font-size:13px;color:var(--red)">
                <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Filter --}}
        <form method="GET" action="{{ route('backend.loans.index') }}">
            <div class="filter-bar">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="filter-input" data-placeholder-bn="সদস্য / ঋণ ID / নাম..." data-placeholder-en="Member / loan ID / name..." placeholder="সদস্য / ঋণ ID / নাম...">
                <select name="status" class="filter-select">
                    <option value="" data-bn="সব স্ট্যাটাস" data-en="All statuses">সব স্ট্যাটাস</option>
                    <option value="pending" {{ request('status')==='pending'?'selected':'' }} data-bn="অপেক্ষমাণ" data-en="Pending">অপেক্ষমাণ</option>
                    <option value="active" {{ request('status')==='active'?'selected':'' }} data-bn="সক্রিয়" data-en="Active">সক্রিয়</option>
                    <option value="overdue" {{ request('status')==='overdue'?'selected':'' }} data-bn="মেয়াদোত্তীর্ণ" data-en="Overdue">মেয়াদোত্তীর্ণ</option>
                    <option value="completed" {{ request('status')==='completed'?'selected':'' }} data-bn="সম্পন্ন" data-en="Completed">সম্পন্ন</option>
                    <option value="rejected" {{ request('status')==='rejected'?'selected':'' }} data-bn="প্রত্যাখ্যাত" data-en="Rejected">প্রত্যাখ্যাত</option>
                </select>
                <button type="submit" class="btn-filter"><i class="fas fa-search" style="font-size:11px"></i> <span data-bn="খুঁজুন" data-en="Search">খুঁজুন</span></button>
                @if(request('search') || request('status'))
                    <a href="{{ route('backend.loans.index') }}" class="btn-filter"><i class="fas fa-times" style="font-size:11px"></i> <span data-bn="রিসেট" data-en="Reset">রিসেট</span></a>
                @endif
            </div>
        </form>

        {{-- Table + Mobile Cards --}}
        <div class="table-card">

            @php
                $badgeMap = [
                    'pending'   => ['class'=>'badge-pending',   'icon'=>'fa-clock',             'bn'=>'অপেক্ষমাণ', 'en'=>'Pending'],
                    'active'    => ['class'=>'badge-active',    'icon'=>'fa-check-circle',       'bn'=>'সক্রিয়', 'en'=>'Active'],
                    'overdue'   => ['class'=>'badge-overdue',   'icon'=>'fa-exclamation-circle', 'bn'=>'মেয়াদোত্তীর্ণ', 'en'=>'Overdue'],
                    'completed' => ['class'=>'badge-completed', 'icon'=>'fa-flag-checkered',     'bn'=>'সম্পন্ন', 'en'=>'Completed'],
                    'rejected'  => ['class'=>'badge-rejected',  'icon'=>'fa-times-circle',       'bn'=>'প্রত্যাখ্যাত', 'en'=>'Rejected'],
                ];
            @endphp

            {{-- Desktop Table --}}
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th data-bn="ঋণ ID" data-en="Loan ID">ঋণ ID</th>
                        <th data-bn="ঋণগ্রহীতা" data-en="Borrower">ঋণগ্রহীতা</th>
                        <th data-bn="ধরন" data-en="Type">ধরন</th>
                        <th data-bn="মূল ঋণ" data-en="Principal">মূল ঋণ</th>
                        <th data-bn="কিস্তি" data-en="Installment">কিস্তি</th>
                        <th data-bn="বকেয়া" data-en="Due">বকেয়া</th>
                        <th data-bn="মেয়াদ" data-en="Term">মেয়াদ</th>
                        <th data-bn="স্ট্যাটাস" data-en="Status">স্ট্যাটাস</th>
                        <th data-bn="অ্যাকশন" data-en="Action">অ্যাকশন</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($loans as $loan)
                        @php $b = $badgeMap[$loan->status] ?? ['class'=>'badge-completed','icon'=>'fa-circle','bn'=>$loan->status,'en'=>ucfirst($loan->status)]; @endphp
                        <tr>
                            <td>
                                <span style="font-family:var(--mono);font-size:12px;font-weight:700;color:var(--blue)">{{ $loan->loan_id }}</span>
                                <div style="font-size:10px;color:var(--text3);margin-top:1px">{{ $loan->disburse_date?->format('d M Y') ?? '—' }}</div>
                            </td>
                            <td>
                                <div style="font-weight:600">{{ $loan->borrower_name }}</div>
                                <div style="font-size:11px;color:var(--text3)">{{ $loan->borrower_type==='member' ? optional($loan->member)->member_id : $loan->external_phone }}</div>
                                @if($loan->requested_disbursement_method)
                                    <div style="font-size:10px;color:var(--blue);margin-top:3px;line-height:1.4">
                                        <i class="fas fa-wallet" style="font-size:9px"></i>
                                        <span data-bn="টাকা নেওয়ার মাধ্যম" data-en="Disbursement">টাকা নেওয়ার মাধ্যম</span>:
                                        <strong>{{ ['bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'Bank'][$loan->requested_disbursement_method] ?? $loan->requested_disbursement_method }}</strong>
                                        @if($loan->requested_disbursement_account)<span> · {{ $loan->requested_disbursement_account }}</span>@endif
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($loan->borrower_type==='external')
                                    <span style="font-size:11px;color:var(--yellow);background:var(--yellow-bg);padding:2px 7px;border-radius:20px;font-weight:600" data-bn="বহিরাগত" data-en="External">বহিরাগত</span>
                                @else
                                    <span style="font-size:11px;color:var(--blue);background:var(--blue-bg);padding:2px 7px;border-radius:20px;font-weight:600" data-bn="সদস্য" data-en="Member">সদস্য</span>
                                @endif
                            </td>
                            <td>
                                <span style="font-family:var(--mono);font-weight:600">৳{{ number_format($loan->principal_amount,0) }}</span>
                                <div style="font-size:10px;color:var(--text3)" data-bn="{{ $loan->interest_rate }}% / {{ $loan->duration_months }} মাস" data-en="{{ $loan->interest_rate }}% / {{ $loan->duration_months }} months">{{ $loan->interest_rate }}% / {{ $loan->duration_months }} মাস</div>
                                @if($loan->status === 'completed')
                                    <div style="font-size:10px;color:var(--purple,#b47aff);margin-top:1px">
                                        <i class="fas fa-coins" style="font-size:8px"></i> <span data-bn="মুনাফা" data-en="Profit">মুনাফা</span>: ৳{{ number_format($loan->total_payable - $loan->principal_amount, 0) }}
                                    </div>
                                @endif
                            </td>
                            <td style="font-family:var(--mono);font-weight:600">৳{{ number_format($loan->monthly_installment,0) }}</td>
                            <td>
                                <span style="font-family:var(--mono);font-weight:600;color:{{ $loan->remaining_amount>0?'var(--red)':'var(--green)' }}">৳{{ number_format($loan->remaining_amount,0) }}</span>
                                <div style="font-size:10px;color:var(--green);margin-top:2px"><span data-bn="জমা" data-en="Paid">জমা</span>: ৳{{ number_format($loan->paid_amount,0) }}</div>
                                @if($loan->total_payable>0)
                                    <div style="margin-top:4px;height:3px;background:var(--border);border-radius:2px;width:70px">
                                        <div style="height:3px;border-radius:2px;background:{{ $loan->progress_color }};width:{{ $loan->progress_percent }}%"></div>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div style="font-size:12px;color:var(--text2)">{{ $loan->due_date?->format('d M Y') ?? '—' }}</div>
                                @if($loan->due_date && $loan->due_date->isPast() && !in_array($loan->status,['completed','rejected']))
                                    <div style="font-size:10px;color:var(--red);margin-top:1px" data-bn="{{ abs($loan->due_date->diffInDays(now())) }} দিন বিলম্ব" data-en="{{ abs($loan->due_date->diffInDays(now())) }} days overdue">{{ abs($loan->due_date->diffInDays(now())) }} দিন বিলম্ব</div>
                                @endif
                            </td>
                            <td><span class="badge {{ $b['class'] }}"><i class="fas {{ $b['icon'] }}" style="font-size:9px"></i> <span data-bn="{{ $b['bn'] }}" data-en="{{ $b['en'] }}">{{ $b['bn'] }}</span></span></td>
                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('backend.loans.show',$loan) }}" class="btn-sm btn-view" title="বিস্তারিত" data-title-bn="বিস্তারিত" data-title-en="Details"><i class="fas fa-eye"></i></a>
                                    @if($loan->status==='pending')
                                        <form method="POST" action="{{ route('backend.loans.approve',$loan) }}" style="display:inline" onsubmit="return confirm('অনুমোদন করবেন?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-sm btn-approve"><i class="fas fa-check"></i> <span data-bn="অনুমোদন" data-en="Approve">অনুমোদন</span></button>
                                        </form>
                                        <button type="button" class="btn-sm btn-reject" onclick="openReject({{ $loan->id }},'{{ route('backend.loans.reject',$loan) }}')" title="প্রত্যাখ্যান" data-title-bn="প্রত্যাখ্যান" data-title-en="Reject"><i class="fas fa-times"></i></button>
                                    @endif
                                    @if(in_array($loan->status, ['active','overdue']))
                                        <button type="button" class="btn-sm btn-pay" onclick="openPay({{ $loan->id }}, '{{ $loan->loan_id }}', {{ $loan->remaining_amount }}, {{ $loan->monthly_installment }})" title="কিস্তি জমা" data-title-bn="কিস্তি জমা" data-title-en="Collect installment"><i class="fas fa-money-bill-wave"></i></button>
                                    @endif
                                    <a href="{{ ($loan->disbursementTransaction?->receipt_number || $loan->receipt_number) ? route('backend.transactions.receipt', ['receipt_number' => $loan->disbursementTransaction?->receipt_number ?? $loan->receipt_number]) : route('backend.loans.show', $loan) . '#installment-history' }}" class="btn-sm btn-view btn-invoice" title="রসিদ / ইনভয়েস" data-title-bn="রসিদ / ইনভয়েস" data-title-en="Receipts / invoices" aria-label="রসিদ / ইনভয়েস"><i class="fas fa-file-invoice-dollar"></i></a>
                                    <a href="{{ route('backend.loans.edit',$loan) }}" class="btn-sm btn-edit" title="সম্পাদনা" data-title-bn="সম্পাদনা" data-title-en="Edit"><i class="fas fa-pen"></i></a>
                                    @if(in_array($loan->status, ['pending','rejected']) && !$loan->disbursementTransaction)
                                        <form method="POST" action="{{ route('backend.loans.destroy',$loan) }}" style="display:inline" onsubmit="return confirm('এই ঋণটি স্থায়ীভাবে মুছে ফেলবেন?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-sm btn-reject" title="মুছে ফেলুন" data-title-bn="মুছে ফেলুন" data-title-en="Delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9"><div class="empty-state"><i class="fas fa-file-invoice-dollar"></i><p data-bn="কোনো ঋণ পাওয়া যায়নি" data-en="No loans found">কোনো ঋণ পাওয়া যায়নি</p></div></td></tr>


                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="loan-cards">
                @forelse($loans as $loan)
                    @php $b = $badgeMap[$loan->status] ?? ['class'=>'badge-completed','icon'=>'fa-circle','bn'=>$loan->status,'en'=>ucfirst($loan->status)]; @endphp
                    <div class="loan-card">
                        <div class="loan-card-top">
                            <div>
                                <div class="loan-card-id">{{ $loan->loan_id }}</div>
                                <div class="loan-card-name">{{ $loan->borrower_name }}</div>
                                <div class="loan-card-sub">{{ $loan->disburse_date?->format('d M Y') ?? '—' }}</div>
                                @if($loan->requested_disbursement_method)
                                    <div class="loan-card-payment-method">
                                        <i class="fas fa-wallet"></i>
                                        <span data-bn="টাকা নেওয়ার মাধ্যম" data-en="Disbursement">টাকা নেওয়ার মাধ্যম</span>:
                                        <strong>{{ ['bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'Bank'][$loan->requested_disbursement_method] ?? $loan->requested_disbursement_method }}</strong>
                                        @if($loan->requested_disbursement_account)<span> · {{ $loan->requested_disbursement_account }}</span>@endif
                                    </div>
                                @endif
                            </div>
                            <span class="badge {{ $b['class'] }}"><i class="fas {{ $b['icon'] }}" style="font-size:9px"></i> <span data-bn="{{ $b['bn'] }}" data-en="{{ $b['en'] }}">{{ $b['bn'] }}</span></span>
                        </div>
                        <div class="loan-card-grid">
                            <div class="loan-card-item">
                                <div class="loan-card-item-label" data-bn="মূল ঋণ" data-en="Principal">মূল ঋণ</div>
                                <div class="loan-card-item-value">৳{{ number_format($loan->principal_amount,0) }}</div>
                            </div>
                            <div class="loan-card-item">
                                <div class="loan-card-item-label" data-bn="মাসিক কিস্তি" data-en="Monthly installment">মাসিক কিস্তি</div>
                                <div class="loan-card-item-value">৳{{ number_format($loan->monthly_installment,0) }}</div>
                            </div>
                            <div class="loan-card-item">
                                <div class="loan-card-item-label" data-bn="বকেয়া" data-en="Due">বকেয়া</div>
                                <div class="loan-card-item-value" style="color:{{ $loan->remaining_amount>0?'var(--red)':'var(--green)' }}">৳{{ number_format($loan->remaining_amount,0) }}</div>
                                <div style="font-size:9px;color:var(--green);margin-top:2px"><span data-bn="জমা" data-en="Paid">জমা</span>: ৳{{ number_format($loan->paid_amount,0) }}</div>
                            </div>
                            <div class="loan-card-item">
                                <div class="loan-card-item-label" data-bn="মেয়াদ শেষ" data-en="Due date">মেয়াদ শেষ</div>
                                <div class="loan-card-item-value" style="font-size:11px">{{ $loan->due_date?->format('d M Y') ?? '—' }}</div>
                            </div>
                            @if($loan->status === 'completed')
                                <div class="loan-card-item">
                                    <div class="loan-card-item-label" data-bn="মুনাফা" data-en="Profit">মুনাফা</div>
                                    <div class="loan-card-item-value" style="color:var(--purple,#b47aff)">৳{{ number_format($loan->total_payable - $loan->principal_amount,0) }}</div>
                                </div>
                            @endif
                        </div>
                        <div class="loan-card-actions">
                            <a href="{{ route('backend.loans.show',$loan) }}" class="btn-sm btn-view"><i class="fas fa-eye"></i> <span data-bn="বিস্তারিত" data-en="Details">বিস্তারিত</span></a>
                            @if($loan->status==='pending')
                                <form method="POST" action="{{ route('backend.loans.approve',$loan) }}" style="display:inline" onsubmit="return confirm('অনুমোদন করবেন?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-sm btn-approve" title="অনুমোদন" data-title-bn="অনুমোদন" data-title-en="Approve"><i class="fas fa-check"></i></button>
                                </form>
                                <button type="button" class="btn-sm btn-reject" onclick="openReject({{ $loan->id }},'{{ route('backend.loans.reject',$loan) }}')"><i class="fas fa-times"></i> <span data-bn="প্রত্যাখ্যান" data-en="Reject">প্রত্যাখ্যান</span></button>
                            @endif
                            @if(in_array($loan->status, ['active','overdue']))
                                <button type="button" class="btn-sm btn-pay" onclick="openPay({{ $loan->id }}, '{{ $loan->loan_id }}', {{ $loan->remaining_amount }}, {{ $loan->monthly_installment }})"><i class="fas fa-money-bill-wave"></i> <span data-bn="কিস্তি জমা" data-en="Collect installment">কিস্তি জমা</span></button>
                            @endif
                            <a href="{{ ($loan->disbursementTransaction?->receipt_number || $loan->receipt_number) ? route('backend.transactions.receipt', ['receipt_number' => $loan->disbursementTransaction?->receipt_number ?? $loan->receipt_number]) : route('backend.loans.show', $loan) . '#installment-history' }}" class="btn-sm btn-view btn-invoice"><i class="fas fa-file-invoice-dollar"></i> <span data-bn="ইনভয়েস" data-en="Invoices">ইনভয়েস</span></a>
                            <a href="{{ route('backend.loans.edit',$loan) }}" class="btn-sm btn-edit"><i class="fas fa-pen"></i> <span data-bn="সম্পাদনা" data-en="Edit">সম্পাদনা</span></a>
                            @if(in_array($loan->status, ['pending','rejected']) && !$loan->disbursementTransaction)
                                <form method="POST" action="{{ route('backend.loans.destroy',$loan) }}" style="display:inline" onsubmit="return confirm('এই ঋণটি স্থায়ীভাবে মুছে ফেলবেন?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-reject"><i class="fas fa-trash"></i> <span data-bn="মুছে ফেলুন" data-en="Delete">মুছে ফেলুন</span></button>
                                </form>
                            @endif

                        </div>
                    </div>
                @empty
                    <div class="empty-state"><i class="fas fa-file-invoice-dollar"></i><p data-bn="কোনো ঋণ পাওয়া যায়নি" data-en="No loans found">কোনো ঋণ পাওয়া যায়নি</p></div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($loans->hasPages())
                <div class="pagination-wrap">
                    <div class="pagination-info" data-bn="মোট {{ $loans->total() }} টি — পেজ {{ $loans->currentPage() }} / {{ $loans->lastPage() }}" data-en="{{ $loans->total() }} total — Page {{ $loans->currentPage() }} / {{ $loans->lastPage() }}">মোট {{ $loans->total() }} টি — পেজ {{ $loans->currentPage() }} / {{ $loans->lastPage() }}</div>
                    <div class="pagination-links">
                        @if($loans->onFirstPage())
                            <span style="opacity:.4"><i class="fas fa-chevron-left" style="font-size:10px"></i></span>
                        @else
                            <a href="{{ $loans->previousPageUrl() }}"><i class="fas fa-chevron-left" style="font-size:10px"></i></a>
                        @endif
                        @foreach($loans->getUrlRange(max(1,$loans->currentPage()-2),min($loans->lastPage(),$loans->currentPage()+2)) as $page=>$url)
                            @if($page==$loans->currentPage())
                                <span class="active-page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach
                        @if($loans->hasMorePages())
                            <a href="{{ $loans->nextPageUrl() }}"><i class="fas fa-chevron-right" style="font-size:10px"></i></a>
                        @else
                            <span style="opacity:.4"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- Reject Modal --}}
    <div class="modal-overlay" id="rejectModal">
        <div class="modal-box">
            <div class="modal-title"><i class="fas fa-times-circle" style="color:var(--red);margin-right:6px"></i><span data-bn="ঋণ প্রত্যাখ্যান" data-en="Reject loan">ঋণ প্রত্যাখ্যান</span></div>
            <form method="POST" id="rejectForm">
                @csrf
                @method('PATCH')
                <label style="font-size:12px;font-weight:600;color:var(--text2);display:block;margin-bottom:5px"><span data-bn="প্রত্যাখ্যানের কারণ" data-en="Reason for rejection">প্রত্যাখ্যানের কারণ</span> <span style="color:var(--red)">*</span></label>


                <textarea name="remarks" rows="3" class="modal-textarea" data-placeholder-bn="কারণ লিখুন..." data-placeholder-en="Enter the reason..." placeholder="কারণ লিখুন..." required></textarea>
                <div class="modal-actions">
                    <button type="button" class="btn-sm btn-edit" style="padding:7px 13px" onclick="closeReject()" data-bn="বাতিল" data-en="Cancel">বাতিল</button>
                    <button type="submit" class="btn-sm btn-reject" style="padding:7px 13px"><i class="fas fa-times"></i> <span data-bn="প্রত্যাখ্যান করুন" data-en="Reject">প্রত্যাখ্যান করুন</span></button>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('copyPublicLoanLink').addEventListener('click', async function () {
            const url = this.dataset.url;
            try {
                await navigator.clipboard.writeText(url);
                alert('পাবলিক লোন আবেদন লিংক কপি হয়েছে। এখন আবেদনকারীর সঙ্গে শেয়ার করুন।');
            } catch (error) {
                window.prompt('এই লিংকটি কপি করে শেয়ার করুন:', url);
            }
        });
        document.getElementById('copyPublicLoanPaymentLink').addEventListener('click', async function () {
            const url = this.dataset.url;
            try {
                await navigator.clipboard.writeText(url);
                alert('বহিরাগত লোন কিস্তি জমার লিংক কপি হয়েছে। আবেদনকারীর সঙ্গে শেয়ার করুন।');
            } catch (error) {
                window.prompt('এই লিংকটি কপি করে শেয়ার করুন:', url);
            }
        });

        function openReject(id, url) {
            document.getElementById('rejectForm').action = url;
            document.getElementById('rejectModal').classList.add('show');
        }
        function closeReject() {
            document.getElementById('rejectModal').classList.remove('show');
        }
        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) closeReject();
        });

        function openPay(loanId, loanCode, remaining, installment) {
            document.getElementById('payLoanId').value = loanId;
            document.getElementById('payLoanLabel').textContent = loanCode;
            document.getElementById('payAmount').max = remaining;
            document.getElementById('payAmount').value = installment > 0 ? installment : remaining;
            document.getElementById('payRemainingLabel').textContent = '৳' + Number(remaining).toLocaleString('en-US');
            document.getElementById('payModal').classList.add('show');
        }
        function closePay() {
            document.getElementById('payModal').classList.remove('show');
        }
        document.getElementById('payModal').addEventListener('click', function(e) {
            if (e.target === this) closePay();
        });
    </script>
    {{-- Pay Installment Modal --}}
    <div class="modal-overlay" id="payModal">
        <div class="modal-box">
            <div class="modal-title"><i class="fas fa-money-bill-wave" style="color:var(--blue);margin-right:6px"></i>কিস্তি জমা — <span id="payLoanLabel"></span></div>
            <p style="font-size:12px;color:var(--text3);margin-bottom:11px">বাকি আছে: <strong id="payRemainingLabel" style="color:var(--text)"></strong></p>
            <form method="POST" action="{{ route('backend.loans.pay') }}">
                @csrf
                <input type="hidden" name="loan_id" id="payLoanId">
                <input type="hidden" name="collection_type" value="loan_repayment">

                <label style="font-size:12px;font-weight:600;color:var(--text2);display:block;margin-bottom:5px">পরিমাণ (৳) <span style="color:var(--red)">*</span></label>
                <input type="number" name="amount" id="payAmount" step="0.01" min="1" required class="modal-textarea" style="margin-bottom:10px">

                <label style="font-size:12px;font-weight:600;color:var(--text2);display:block;margin-bottom:5px">তারিখ <span style="color:var(--red)">*</span></label>
                <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="modal-textarea" style="margin-bottom:10px">

                <label style="font-size:12px;font-weight:600;color:var(--text2);display:block;margin-bottom:5px">পদ্ধতি <span style="color:var(--red)">*</span></label>
                <select name="payment_method" required class="modal-textarea" style="margin-bottom:0">
                    <option value="cash">নগদ</option>
                    <option value="bkash">বিকাশ</option>
                    <option value="bank">ব্যাংক</option>
                    <option value="other">অন্যান্য</option>
                </select>

                <div class="modal-actions">
                    <button type="button" class="btn-sm btn-edit" style="padding:7px 13px" onclick="closePay()">বাতিল</button>
                    <button type="submit" class="btn-sm btn-pay" style="padding:7px 13px"><i class="fas fa-check"></i> জমা নিশ্চিত করুন</button>
                </div>
            </form>
        </div>
    </div>

@endsection
