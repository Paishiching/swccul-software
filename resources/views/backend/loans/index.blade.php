@extends('backend.master')

@section('title', 'ঋণ তালিকা')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-loans-index-blade-.css') }}">

        {{-- Top Bar --}}
        <div class="page-topbar">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)">ঋণ তালিকা</h2>
                <p style="font-size:11px;color:var(--text3)">সকল ঋণ আবেদন ও সক্রিয় ঋণ</p>
            </div>
            <a href="{{ route('backend.loans.create') }}" class="btn-new">
                <i class="fas fa-plus" style="font-size:11px"></i>
                নতুন ঋণ আবেদন
            </a>
        </div>

        {{-- Summary Cards --}}
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon" style="background:var(--blue-bg)">
                    <i class="fas fa-hand-holding-usd" style="color:var(--blue)"></i>
                </div>
                <div>
                    <div class="summary-label">মোট বিতরণ</div>
                    <div class="summary-value">৳{{ number_format($summary['total_disbursed'], 0) }}</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon" style="background:var(--yellow-bg)">
                    <i class="fas fa-clock" style="color:var(--yellow)"></i>
                </div>
                <div>
                    <div class="summary-label">পেন্ডিং আবেদন</div>
                    <div class="summary-value">{{ $summary['total_pending_count'] }} টি</div>
                    <div class="summary-sub">৳{{ number_format($summary['total_pending_amount'], 0) }}</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon" style="background:var(--blue-bg)">
                    <i class="fas fa-money-bill-wave" style="color:var(--blue)"></i>
                </div>
                <div>
                    <div class="summary-label">মোট জমা (কিস্তি)</div>
                    <div class="summary-value">৳{{ number_format($summary['total_collected'], 0) }}</div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="background:var(--red-bg)">
                    <i class="fas fa-exclamation-circle" style="color:var(--red)"></i>
                </div>
                <div>
                    <div class="summary-label">মেয়াদোত্তীর্ণ</div>
                    <div class="summary-value">{{ $summary['total_overdue'] }} টি</div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="background:var(--purple-bg,#1e0a33)">
                    <i class="fas fa-coins" style="color:var(--purple,#b47aff)"></i>
                </div>
                <div>
                    <div class="summary-label">মোট মুনাফা</div>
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
                    <div class="summary-label">মোট বকেয়া</div>
                    <div class="summary-value">৳{{ number_format($summary['total_active'], 0) }}</div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="background:var(--purple-bg,#1e0a33)">
                    <i class="fas fa-piggy-bank" style="color:var(--purple,#b47aff)"></i>
                </div>
                <div>
                    <div class="summary-label">বকেয়া মুনাফা</div>
                    <div class="summary-value">৳{{ number_format($summary['total_due_profit'], 0) }}</div>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon" style="background:var(--blue-bg)">
                    <i class="fas fa-wallet" style="color:var(--blue)"></i>
                </div>
                <div>
                    <div class="summary-label">বকেয়া আসল</div>
                    <div class="summary-value">৳{{ number_format($summary['total_due_principal'], 0) }}</div>
                </div>
            </div>
        </div>

        <a href="{{ route('backend.loans.due-list') }}"
           style="display:inline-flex;align-items:center;gap:7px;padding:8px 14px;background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);font-size:12px;font-weight:600;color:var(--text2);text-decoration:none;margin-bottom:14px"
           onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
           onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
            <i class="fas fa-list-ul" style="font-size:11px"></i>
            সব বকেয়া ঋণগ্রহীতার তালিকা দেখুন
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
                       class="filter-input" placeholder="সদস্য / ঋণ ID / নাম...">
                <select name="status" class="filter-select">
                    <option value="">সব স্ট্যাটাস</option>
                    <option value="pending"   {{ request('status')==='pending'   ?'selected':'' }}>Pending</option>
                    <option value="active"    {{ request('status')==='active'    ?'selected':'' }}>Active</option>
                    <option value="overdue"   {{ request('status')==='overdue'   ?'selected':'' }}>Overdue</option>
                    <option value="completed" {{ request('status')==='completed' ?'selected':'' }}>Completed</option>
                    <option value="rejected"  {{ request('status')==='rejected'  ?'selected':'' }}>Rejected</option>
                </select>
                <button type="submit" class="btn-filter"><i class="fas fa-search" style="font-size:11px"></i> খুঁজুন</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('backend.loans.index') }}" class="btn-filter"><i class="fas fa-times" style="font-size:11px"></i> রিসেট</a>
                @endif
            </div>
        </form>

        {{-- Table + Mobile Cards --}}
        <div class="table-card">

            @php
                $badgeMap = [
                    'pending'   => ['class'=>'badge-pending',   'icon'=>'fa-clock',              'label'=>'Pending'],
                    'active'    => ['class'=>'badge-active',    'icon'=>'fa-check-circle',        'label'=>'Active'],
                    'overdue'   => ['class'=>'badge-overdue',   'icon'=>'fa-exclamation-circle',  'label'=>'Overdue'],
                    'completed' => ['class'=>'badge-completed', 'icon'=>'fa-flag-checkered',      'label'=>'Completed'],
                    'rejected'  => ['class'=>'badge-rejected',  'icon'=>'fa-times-circle',        'label'=>'Rejected'],
                ];
            @endphp

            {{-- Desktop Table --}}
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>ঋণ ID</th>
                        <th>ঋণগ্রহীতা</th>
                        <th>ধরন</th>
                        <th>মূল ঋণ</th>
                        <th>কিস্তি</th>
                        <th>বকেয়া</th>
                        <th>মেয়াদ</th>
                        <th>স্ট্যাটাস</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($loans as $loan)
                        @php $b = $badgeMap[$loan->status] ?? ['class'=>'badge-completed','icon'=>'fa-circle','label'=>$loan->status]; @endphp
                        <tr>
                            <td>
                                <span style="font-family:var(--mono);font-size:12px;font-weight:700;color:var(--blue)">{{ $loan->loan_id }}</span>
                                <div style="font-size:10px;color:var(--text3);margin-top:1px">{{ $loan->disburse_date?->format('d M Y') ?? '—' }}</div>
                            </td>
                            <td>
                                <div style="font-weight:600">{{ $loan->borrower_name }}</div>
                                <div style="font-size:11px;color:var(--text3)">{{ $loan->borrower_type==='member' ? optional($loan->member)->member_id : $loan->external_phone }}</div>
                            </td>
                            <td>
                                @if($loan->borrower_type==='external')
                                    <span style="font-size:11px;color:var(--yellow);background:var(--yellow-bg);padding:2px 7px;border-radius:20px;font-weight:600">বহিরাগত</span>
                                @else
                                    <span style="font-size:11px;color:var(--blue);background:var(--blue-bg);padding:2px 7px;border-radius:20px;font-weight:600">সদস্য</span>
                                @endif
                            </td>
                            <td>
                                <span style="font-family:var(--mono);font-weight:600">৳{{ number_format($loan->principal_amount,0) }}</span>
                                <div style="font-size:10px;color:var(--text3)">{{ $loan->interest_rate }}% / {{ $loan->duration_months }} মাস</div>
                                @if($loan->status === 'completed')
                                    <div style="font-size:10px;color:var(--purple,#b47aff);margin-top:1px">
                                        <i class="fas fa-coins" style="font-size:8px"></i> মুনাফা: ৳{{ number_format($loan->total_payable - $loan->principal_amount, 0) }}
                                    </div>
                                @endif
                            </td>
                            <td style="font-family:var(--mono);font-weight:600">৳{{ number_format($loan->monthly_installment,0) }}</td>
                            <td>
                                <span style="font-family:var(--mono);font-weight:600;color:{{ $loan->remaining_amount>0?'var(--red)':'var(--green)' }}">৳{{ number_format($loan->remaining_amount,0) }}</span>
                                <div style="font-size:10px;color:var(--green);margin-top:2px">জমা: ৳{{ number_format($loan->paid_amount,0) }}</div>
                                @if($loan->total_payable>0)
                                    <div style="margin-top:4px;height:3px;background:var(--border);border-radius:2px;width:70px">
                                        <div style="height:3px;border-radius:2px;background:{{ $loan->progress_color }};width:{{ $loan->progress_percent }}%"></div>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div style="font-size:12px;color:var(--text2)">{{ $loan->due_date?->format('d M Y') ?? '—' }}</div>
                                @if($loan->due_date && $loan->due_date->isPast() && !in_array($loan->status,['completed','rejected']))
                                    <div style="font-size:10px;color:var(--red);margin-top:1px">{{ abs($loan->due_date->diffInDays(now())) }} দিন বিলম্ব</div>
                                @endif
                            </td>
                            <td><span class="badge {{ $b['class'] }}"><i class="fas {{ $b['icon'] }}" style="font-size:9px"></i> {{ $b['label'] }}</span></td>
                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('backend.loans.show',$loan) }}" class="btn-sm btn-view" title="বিস্তারিত"><i class="fas fa-eye"></i></a>
                                    @if($loan->status==='pending')
                                        <form method="POST" action="{{ route('backend.loans.approve',$loan) }}" style="display:inline" onsubmit="return confirm('অনুমোদন করবেন?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-sm btn-approve"><i class="fas fa-check"></i> অনুমোদন</button>
                                        </form>
                                        <button type="button" class="btn-sm btn-reject" onclick="openReject({{ $loan->id }},'{{ route('backend.loans.reject',$loan) }}')" title="প্রত্যাখ্যান"><i class="fas fa-times"></i></button>
                                    @endif
                                    @if(in_array($loan->status, ['active','overdue']))
                                        <button type="button" class="btn-sm btn-pay" onclick="openPay({{ $loan->id }}, '{{ $loan->loan_id }}', {{ $loan->remaining_amount }}, {{ $loan->monthly_installment }})" title="কিস্তি জমা"><i class="fas fa-money-bill-wave"></i></button>
                                    @endif
                                    <a href="{{ route('backend.loans.edit',$loan) }}" class="btn-sm btn-edit" title="সম্পাদনা"><i class="fas fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9"><div class="empty-state"><i class="fas fa-file-invoice-dollar"></i><p>কোনো ঋণ পাওয়া যায়নি</p></div></td></tr>


                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="loan-cards">
                @forelse($loans as $loan)
                    @php $b = $badgeMap[$loan->status] ?? ['class'=>'badge-completed','icon'=>'fa-circle','label'=>$loan->status]; @endphp
                    <div class="loan-card">
                        <div class="loan-card-top">
                            <div>
                                <div class="loan-card-id">{{ $loan->loan_id }}</div>
                                <div class="loan-card-name">{{ $loan->borrower_name }}</div>
                                <div class="loan-card-sub">{{ $loan->disburse_date?->format('d M Y') ?? '—' }}</div>
                            </div>
                            <span class="badge {{ $b['class'] }}"><i class="fas {{ $b['icon'] }}" style="font-size:9px"></i> {{ $b['label'] }}</span>
                        </div>
                        <div class="loan-card-grid">
                            <div class="loan-card-item">
                                <div class="loan-card-item-label">মূল ঋণ</div>
                                <div class="loan-card-item-value">৳{{ number_format($loan->principal_amount,0) }}</div>
                            </div>
                            <div class="loan-card-item">
                                <div class="loan-card-item-label">মাসিক কিস্তি</div>
                                <div class="loan-card-item-value">৳{{ number_format($loan->monthly_installment,0) }}</div>
                            </div>
                            <div class="loan-card-item">
                                <div class="loan-card-item-label">বকেয়া</div>
                                <div class="loan-card-item-value" style="color:{{ $loan->remaining_amount>0?'var(--red)':'var(--green)' }}">৳{{ number_format($loan->remaining_amount,0) }}</div>
                                <div style="font-size:9px;color:var(--green);margin-top:2px">জমা: ৳{{ number_format($loan->paid_amount,0) }}</div>
                            </div>
                            <div class="loan-card-item">
                                <div class="loan-card-item-label">মেয়াদ শেষ</div>
                                <div class="loan-card-item-value" style="font-size:11px">{{ $loan->due_date?->format('d M Y') ?? '—' }}</div>
                            </div>
                            @if($loan->status === 'completed')
                                <div class="loan-card-item">
                                    <div class="loan-card-item-label">মুনাফা</div>
                                    <div class="loan-card-item-value" style="color:var(--purple,#b47aff)">৳{{ number_format($loan->total_payable - $loan->principal_amount,0) }}</div>
                                </div>
                            @endif
                        </div>
                        <div class="loan-card-actions">
                            <a href="{{ route('backend.loans.show',$loan) }}" class="btn-sm btn-view"><i class="fas fa-eye"></i> বিস্তারিত</a>
                            @if($loan->status==='pending')
                                <form method="POST" action="{{ route('backend.loans.approve',$loan) }}" style="display:inline" onsubmit="return confirm('অনুমোদন করবেন?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-sm btn-approve" title="অনুমোদন"><i class="fas fa-check"></i></button>
                                </form>
                                <button type="button" class="btn-sm btn-reject" onclick="openReject({{ $loan->id }},'{{ route('backend.loans.reject',$loan) }}')"><i class="fas fa-times"></i> প্রত্যাখ্যান</button>
                            @endif
                            @if(in_array($loan->status, ['active','overdue']))
                                <button type="button" class="btn-sm btn-pay" onclick="openPay({{ $loan->id }}, '{{ $loan->loan_id }}', {{ $loan->remaining_amount }}, {{ $loan->monthly_installment }})"><i class="fas fa-money-bill-wave"></i> কিস্তি জমা</button>
                            @endif
                            <a href="{{ route('backend.loans.edit',$loan) }}" class="btn-sm btn-edit"><i class="fas fa-pen"></i> সম্পাদনা</a>

                        </div>
                    </div>
                @empty
                    <div class="empty-state"><i class="fas fa-file-invoice-dollar"></i><p>কোনো ঋণ পাওয়া যায়নি</p></div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($loans->hasPages())
                <div class="pagination-wrap">
                    <div class="pagination-info">মোট {{ $loans->total() }} টি — পেজ {{ $loans->currentPage() }} / {{ $loans->lastPage() }}</div>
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
            <div class="modal-title"><i class="fas fa-times-circle" style="color:var(--red);margin-right:6px"></i>ঋণ প্রত্যাখ্যান</div>
            <form method="POST" id="rejectForm">
                @csrf
                @method('PATCH')
                <label style="font-size:12px;font-weight:600;color:var(--text2);display:block;margin-bottom:5px">প্রত্যাখ্যানের কারণ <span style="color:var(--red)">*</span></label>


                <textarea name="remarks" rows="3" class="modal-textarea" placeholder="কারণ লিখুন..." required></textarea>
                <div class="modal-actions">
                    <button type="button" class="btn-sm btn-edit" style="padding:7px 13px" onclick="closeReject()">বাতিল</button>
                    <button type="submit" class="btn-sm btn-reject" style="padding:7px 13px"><i class="fas fa-times"></i> প্রত্যাখ্যান করুন</button>
                </div>
            </form>
        </div>
    </div>
    <script>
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
