@extends('backend.master')

@section('title', 'মাসিক কিস্তি')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-loans-installments-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 class="page-title" data-bn="মাসিক কিস্তি" data-en="Monthly Installments">মাসিক কিস্তি</h2>
                <p class="page-sub" data-bn="সক্রিয় ঋণের কিস্তি ট্র্যাকিং ও পরিশোধ" data-en="Active loan installment tracking & payment">সক্রিয় ঋণের কিস্তি ট্র্যাকিং ও পরিশোধ</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <button onclick="window.print()" class="btn-sm btn-ghost">
                    <i class="fas fa-print"></i>
                    <span data-bn="প্রিন্ট" data-en="Print">প্রিন্ট</span>
                </button>
                <a href="{{ route('backend.loans.create') }}" class="btn-sm btn-primary">
                    <i class="fas fa-plus"></i>
                    <span data-bn="নতুন ঋণ" data-en="New Loan">নতুন ঋণ</span>
                </a>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="sum-grid">
            <div class="sum-card blue">
                <div class="sum-icon blue"><i class="fas fa-calendar-check"></i></div>
                <div class="sum-val">{{ number_format($summary['total_loans']) }}</div>
                <div class="sum-lbl" data-bn="সক্রিয় ঋণ" data-en="Active Loans">সক্রিয় ঋণ</div>
            </div>
            <div class="sum-card green">
                <div class="sum-icon green"><i class="fas fa-check-circle"></i></div>
                <div class="sum-val">{{ number_format($summary['paid_this_month']) }}</div>
                <div class="sum-lbl" data-bn="এ মাসে পরিশোধ" data-en="Paid This Month">এ মাসে পরিশোধ</div>
            </div>
            <div class="sum-card yellow">
                <div class="sum-icon yellow"><i class="fas fa-clock"></i></div>
                <div class="sum-val">{{ number_format($summary['due_this_month']) }}</div>
                <div class="sum-lbl" data-bn="এ মাসে বাকি" data-en="Due This Month">এ মাসে বাকি</div>
            </div>
            <div class="sum-card red">
                <div class="sum-icon red"><i class="fas fa-exclamation-circle"></i></div>
                <div class="sum-val">{{ number_format($summary['overdue_count']) }}</div>
                <div class="sum-lbl" data-bn="মেয়াদোত্তীর্ণ" data-en="Overdue">মেয়াদোত্তীর্ণ</div>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div style="display:flex;align-items:center;gap:9px;padding:10px 14px;background:var(--green-bg,#0d2b1a);border:1px solid rgba(63,185,80,.25);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:var(--green)">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        {{-- Filter Bar --}}
        <div class="filter-bar">
            <div class="search-wrap">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" class="f-input" placeholder="সদস্যের নাম, ঋণ আইডি খুঁজুন..." oninput="filterTable()">
            </div>
            <select id="statusFilter" class="f-input f-select" style="min-width:130px" onchange="filterTable()">
                <option value="">সব স্ট্যাটাস</option>
                <option value="active">সক্রিয়</option>
                <option value="overdue">মেয়াদোত্তীর্ণ</option>
            </select>
            <select id="monthFilter" class="f-input f-select" style="min-width:130px" onchange="filterTable()">
                <option value="">সব মাস</option>
                @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ now()->month == $i ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <span id="filteredCount" style="font-size:11px;color:var(--text3);white-space:nowrap"></span>
        </div>

        {{-- Table Card --}}
        <div class="tbl-card">
            <div class="tbl-head">
                <div class="tbl-title">
                    <i class="fas fa-table" style="color:var(--blue)"></i>
                    <span data-bn="কিস্তির তালিকা" data-en="Installment List">কিস্তির তালিকা</span>
                </div>
                <span style="font-size:11px;color:var(--text3)">মোট: <strong style="color:var(--text)">{{ $loans->total() }}</strong> টি ঋণ</span>
            </div>

            {{-- Desktop Table --}}
            <div class="tbl-wrap">
                <table id="mainTable">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th data-bn="ঋণ আইডি" data-en="Loan ID">ঋণ আইডি</th>
                        <th data-bn="ঋণগ্রহীতা" data-en="Borrower">ঋণগ্রহীতা</th>
                        <th data-bn="মাসিক কিস্তি" data-en="Monthly Inst.">মাসিক কিস্তি</th>
                        <th data-bn="পরিশোধিত" data-en="Paid">পরিশোধিত</th>
                        <th data-bn="বাকি" data-en="Remaining">বাকি</th>
                        <th data-bn="অগ্রগতি" data-en="Progress">অগ্রগতি</th>
                        <th data-bn="শেষ তারিখ" data-en="Due Date">শেষ তারিখ</th>
                        <th data-bn="স্ট্যাটাস" data-en="Status">স্ট্যাটাস</th>
                        <th data-bn="কার্যক্রম" data-en="Action">কার্যক্রম</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($loans as $i => $loan)
                        @php
                            $isOverdue = $loan->status === 'overdue';
                            $dueSoon   = !$isOverdue && $loan->due_date && $loan->due_date->diffInDays(now()) <= 7 && $loan->due_date >= now();
                            $pct       = $loan->progress_percent;
                            $color     = $loan->progress_color;
                        @endphp
                        <tr class="{{ $isOverdue ? 'row-overdue' : ($dueSoon ? 'row-due-soon' : '') }}"
                            data-name="{{ strtolower($loan->borrower_name) }}"
                            data-id="{{ strtolower($loan->loan_id) }}"
                            data-status="{{ $loan->status }}"
                            data-month="{{ optional($loan->due_date)->month }}">
                            <td style="color:var(--text3);font-size:11px;font-family:var(--mono)">{{ $loans->firstItem() + $i }}</td>
                            <td>
                                <a href="{{ route('backend.loans.show', $loan) }}"
                                   style="font-family:var(--mono);font-size:12px;font-weight:700;color:var(--blue);text-decoration:none">
                                    {{ $loan->loan_id }}
                                </a>
                            </td>
                            <td>
                                <div style="font-weight:600;font-size:13px;color:var(--text)">{{ $loan->borrower_name }}</div>
                                @if($loan->borrower_type === 'member' && $loan->member)
                                    <div style="font-size:10px;color:var(--text3);font-family:var(--mono)">{{ $loan->member->member_id }}</div>
                                @else
                                    <span class="badge badge-gray" style="font-size:9px">বহিরাগত</span>
                                @endif
                            </td>
                            <td><span class="amt amt-blue">৳{{ number_format($loan->monthly_installment, 0) }}</span></td>
                            <td><span class="amt amt-green">৳{{ number_format($loan->paid_amount, 0) }}</span></td>
                            <td><span class="amt {{ $isOverdue ? 'amt-red' : 'amt-yellow' }}">৳{{ number_format($loan->remaining_amount, 0) }}</span></td>
                            <td>
                                <div class="prog-wrap">
                                    <div class="prog-txt">{{ $pct }}%</div>
                                    <div class="prog-bar">
                                        <div class="prog-fill" style="width:{{ $pct }}%;background:{{ $color }}"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($loan->due_date)
                                    <div style="font-size:12px;color:{{ $isOverdue ? 'var(--red)' : ($dueSoon ? 'var(--yellow)' : 'var(--text2)') }};font-family:var(--mono)">
                                        {{ $loan->due_date->format('d M Y') }}
                                    </div>
                                    @if($isOverdue)
                                        <div style="font-size:10px;color:var(--red)">{{ $loan->due_date->diffForHumans() }}</div>
                                    @endif
                                @else
                                    <span style="color:var(--text3)">—</span>
                                @endif
                            </td>
                            <td>
                                @if($loan->status === 'active')
                                    <span class="badge badge-blue"><i class="fas fa-circle" style="font-size:6px"></i> সক্রিয়</span>
                                @elseif($loan->status === 'overdue')
                                    <span class="badge badge-red"><i class="fas fa-exclamation" style="font-size:8px"></i> মেয়াদোত্তীর্ণ</span>
                                @elseif($loan->status === 'completed')
                                    <span class="badge badge-green"><i class="fas fa-check" style="font-size:8px"></i> সম্পন্ন</span>
                                @else
                                    <span class="badge badge-gray">{{ $loan->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:5px;align-items:center">
                                    <button class="btn-sm btn-primary"
                                            onclick="openPayModal({{ $loan->id }}, '{{ $loan->loan_id }}', '{{ $loan->borrower_name }}', {{ $loan->monthly_installment }}, {{ $loan->remaining_amount }})">
                                        <i class="fas fa-money-bill-wave"></i>
                                        <span data-bn="কিস্তি দিন" data-en="Pay">কিস্তি দিন</span>
                                    </button>
                                    <a href="{{ route('backend.loans.show', $loan) }}" class="btn-sm btn-ghost">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <i class="fas fa-calendar-times"></i>
                                    <p data-bn="কোনো সক্রিয় ঋণ পাওয়া যায়নি" data-en="No active loans found">কোনো সক্রিয় ঋণ পাওয়া যায়নি</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="mob-card">
                @forelse($loans as $loan)
                    @php
                        $isOverdue = $loan->status === 'overdue';
                        $pct = $loan->progress_percent;
                        $color = $loan->progress_color;
                    @endphp
                    <div class="mc-item">
                        <div class="mc-top">
                            <div>
                                <div class="mc-name">{{ $loan->borrower_name }}</div>
                                <div class="mc-id">{{ $loan->loan_id }}</div>
                            </div>
                            <div>
                                @if($loan->status === 'active')
                                    <span class="badge badge-blue">সক্রিয়</span>
                                @elseif($loan->status === 'overdue')
                                    <span class="badge badge-red">মেয়াদোত্তীর্ণ</span>
                                @else
                                    <span class="badge badge-green">সম্পন্ন</span>
                                @endif
                            </div>
                        </div>
                        <div class="mc-row">
                            <div class="mc-field">
                                <div class="mc-fl">মাসিক কিস্তি</div>
                                <div class="mc-fv amt-blue">৳{{ number_format($loan->monthly_installment, 0) }}</div>
                            </div>
                            <div class="mc-field">
                                <div class="mc-fl">পরিশোধিত</div>
                                <div class="mc-fv amt-green">৳{{ number_format($loan->paid_amount, 0) }}</div>
                            </div>
                            <div class="mc-field">
                                <div class="mc-fl">বাকি</div>
                                <div class="mc-fv {{ $isOverdue ? 'amt-red' : 'amt-yellow' }}">৳{{ number_format($loan->remaining_amount, 0) }}</div>
                            </div>
                        </div>
                        <div style="margin-bottom:6px">
                            <div style="display:flex;justify-content:space-between;font-size:10px;color:var(--text3);margin-bottom:3px">
                                <span>অগ্রগতি</span><span>{{ $pct }}%</span>
                            </div>
                            <div class="prog-bar" style="width:100%">
                                <div class="prog-fill" style="width:{{ $pct }}%;background:{{ $color }}"></div>
                            </div>
                        </div>
                        <div class="mc-actions">
                            <button class="btn-sm btn-primary" style="flex:1;justify-content:center"
                                    onclick="openPayModal({{ $loan->id }}, '{{ $loan->loan_id }}', '{{ $loan->borrower_name }}', {{ $loan->monthly_installment }}, {{ $loan->remaining_amount }})">
                                <i class="fas fa-money-bill-wave"></i> কিস্তি দিন
                            </button>
                            <a href="{{ route('backend.loans.show', $loan) }}" class="btn-sm btn-ghost">
                                <i class="fas fa-eye"></i> বিস্তারিত
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <p>কোনো সক্রিয় ঋণ পাওয়া যায়নি</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($loans->hasPages())
                <div class="pag-wrap">
                    <span class="pag-info">দেখাচ্ছে {{ $loans->firstItem() }}–{{ $loans->lastItem() }}, মোট {{ $loans->total() }} টি</span>
                    <div class="pag-links">
                        @if($loans->onFirstPage())
                            <span><i class="fas fa-chevron-left" style="font-size:10px"></i></span>
                        @else
                            <a href="{{ $loans->previousPageUrl() }}"><i class="fas fa-chevron-left" style="font-size:10px"></i></a>
                        @endif

                        @foreach($loans->getUrlRange(max(1, $loans->currentPage()-2), min($loans->lastPage(), $loans->currentPage()+2)) as $page => $url)
                            @if($page == $loans->currentPage())
                                <span class="active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($loans->hasMorePages())
                            <a href="{{ $loans->nextPageUrl() }}"><i class="fas fa-chevron-right" style="font-size:10px"></i></a>
                        @else
                            <span><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- ══ Pay Modal ══ --}}
        <div class="modal-overlay" id="payModal" style="display:none" onclick="if(event.target===this)closePayModal()">
            <div class="modal-box">
                <div class="modal-head">
                    <div class="modal-title">
                        <i class="fas fa-money-bill-wave" style="color:var(--blue)"></i>
                        <span data-bn="কিস্তি পরিশোধ" data-en="Pay Installment">কিস্তি পরিশোধ</span>
                    </div>
                    <button class="modal-close" onclick="closePayModal()"><i class="fas fa-times"></i></button>
                </div>
                <form method="POST" action="{{ route('backend.loans.pay') }}" id="payForm">
                    @csrf
                    <input type="hidden" name="loan_id" id="modalLoanId">
                    <div class="modal-body">
                        {{-- Loan Info Summary --}}
                        <div style="background:var(--bg3);border:1px solid var(--border);border-radius:var(--r);padding:10px 12px;margin-bottom:14px">
                            <div class="info-row">
                                <span class="lbl" data-bn="ঋণ আইডি" data-en="Loan ID">ঋণ আইডি</span>
                                <span class="val" id="modalLoanIdDisplay">—</span>
                            </div>
                            <div class="info-row">
                                <span class="lbl" data-bn="ঋণগ্রহীতা" data-en="Borrower">ঋণগ্রহীতা</span>
                                <span class="val" id="modalBorrowerName">—</span>
                            </div>
                            <div class="info-row">
                                <span class="lbl" data-bn="মাসিক কিস্তি" data-en="Monthly Inst.">মাসিক কিস্তি</span>
                                <span class="val amt-blue" id="modalMonthly">—</span>
                            </div>
                            <div class="info-row">
                                <span class="lbl" data-bn="মোট বাকি" data-en="Total Remaining">মোট বাকি</span>
                                <span class="val amt-yellow" id="modalRemaining">—</span>
                            </div>
                        </div>
                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">
                                    <span data-bn="পরিশোধের পরিমাণ (৳)" data-en="Payment Amount (৳)">পরিশোধের পরিমাণ (৳)</span>
                                    <span class="req"> *</span>
                                </label>
                                <input type="number" name="amount" id="modalAmount" class="f-input" required
                                       min="1" step="1" placeholder="পরিমাণ লিখুন" style="width:100%;box-sizing:border-box">
                            </div>
                            <div class="f-col">
                                <label class="f-label">
                                    <span data-bn="পরিশোধের তারিখ" data-en="Payment Date">পরিশোধের তারিখ</span>
                                    <span class="req"> *</span>
                                </label>
                                <input type="date" name="payment_date" class="f-input" required
                                       value="{{ now()->toDateString() }}" style="width:100%;box-sizing:border-box">
                            </div>
                        </div>
                        <div style="margin-bottom:0">
                            <label class="f-label" data-bn="পেমেন্ট পদ্ধতি" data-en="Payment Method">পেমেন্ট পদ্ধতি</label>
                            <select name="payment_method" class="f-input f-select" style="width:100%">
                                <option value="cash">নগদ (Cash)</option>
                                <option value="bkash">বিকাশ (bKash)</option>
                                <option value="bank">ব্যাংক ট্রান্সফার</option>
                                <option value="other">অন্যান্য</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-sm btn-ghost" onclick="closePayModal()">
                            <span data-bn="বাতিল" data-en="Cancel">বাতিল</span>
                        </button>
                        <button type="submit" class="btn-sm btn-primary">
                            <i class="fas fa-check"></i>
                            <span data-bn="পরিশোধ নিশ্চিত করুন" data-en="Confirm Payment">পরিশোধ নিশ্চিত করুন</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        // ── Filter ──
        function filterTable() {
            const s = document.getElementById('searchInput').value.toLowerCase();
            const st = document.getElementById('statusFilter').value;
            const mo = document.getElementById('monthFilter').value;
            const rows = document.querySelectorAll('#mainTable tbody tr[data-name]');
            let vis = 0;
            rows.forEach(r => {
                const nameMatch  = !s  || r.dataset.name.includes(s) || r.dataset.id.includes(s);
                const statMatch  = !st || r.dataset.status === st;
                const monMatch   = !mo || r.dataset.month === mo;
                const show = nameMatch && statMatch && monMatch;
                r.style.display = show ? '' : 'none';
                if (show) vis++;
            });
            const el = document.getElementById('filteredCount');
            if (s || st || mo) el.textContent = vis + ' টি ফলাফল';
            else el.textContent = '';
        }

        // ── Pay Modal ──
        function openPayModal(id, loanId, name, monthly, remaining) {
            document.getElementById('modalLoanId').value = id;
            document.getElementById('modalLoanIdDisplay').textContent = loanId;
            document.getElementById('modalBorrowerName').textContent  = name;
            document.getElementById('modalMonthly').textContent   = '৳' + Math.round(monthly).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            document.getElementById('modalRemaining').textContent = '৳' + Math.round(remaining).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            document.getElementById('modalAmount').value = Math.round(monthly);
            document.getElementById('payModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closePayModal() {
            document.getElementById('payModal').style.display = 'none';
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', e => { if(e.key === 'Escape') closePayModal(); });
    </script>
@endsection
