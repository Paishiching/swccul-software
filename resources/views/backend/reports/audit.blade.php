@extends('backend.master')

@section('title', 'অডিট রিপোর্ট')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-reports-audit-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <a href="{{ route('backend.reports.monthly') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    ফিরে যান
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">
                        <i class="fas fa-history" style="color:var(--blue);margin-right:6px"></i>অডিট রিপোর্ট
                    </h2>
                    <p style="font-size:11px;color:var(--text3)">সকল লেনদেনের সম্পূর্ণ অডিট লগ</p>
                </div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="{{ route('backend.reports.export.pdf.page', ['type'=>'audit']) }}"
                   style="display:inline-flex;align-items:center;gap:5px;padding:7px 12px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);font-size:12px;font-weight:600;color:var(--red);text-decoration:none">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
                <a href="{{ route('backend.reports.export.excel', ['sheets[]'=>'transactions']) }}"
                   style="display:inline-flex;align-items:center;gap:5px;padding:7px 12px;background:var(--green-bg);border:1px solid var(--green-dim);border-radius:var(--r);font-size:12px;font-weight:600;color:var(--green);text-decoration:none">
                    <i class="fas fa-file-excel"></i> Excel
                </a>
            </div>
        </div>

        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-ico" style="background:var(--blue-bg);color:var(--blue)"><i class="fas fa-list"></i></div>
                <div class="stat-info">
                    <div class="stat-label">মোট রেকর্ড</div>
                    <div class="stat-val">{{ $transactions->total() }}</div>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-ico" style="background:var(--green-bg);color:var(--green)"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <div class="stat-label">সম্পন্ন</div>
                    <div class="stat-val">{{ $transactions->where('status','paid')->count() }}</div>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-ico" style="background:var(--yellow-bg);color:var(--yellow)"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <div class="stat-label">আজকের</div>
                    <div class="stat-val">{{ $transactions->filter(fn($t) => \Carbon\Carbon::parse($t->transaction_date)->isToday())->count() }}</div>
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-ico" style="background:var(--purple-bg);color:var(--purple)"><i class="fas fa-user-shield"></i></div>
                <div class="stat-info">
                    <div class="stat-label">এই পেজ</div>
                    <div class="stat-val">{{ $transactions->count() }}</div>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-filter"></i>
                <span>ফিল্টার</span>
                @if(request()->hasAny(['search','type','date_from','date_to','created_by']))
                    <a href="{{ route('backend.reports.audit') }}"
                       style="margin-left:auto;font-size:11px;color:var(--red);text-decoration:none;font-weight:600">
                        <i class="fas fa-times"></i> ক্লিয়ার
                    </a>
                @endif
            </div>
            <div class="section-body">
                <form method="GET" action="{{ route('backend.reports.audit') }}">
                    <div class="filter-bar">
                        <div class="f-col" style="max-width:200px">
                            <label class="f-label">খুঁজুন</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   class="f-input" placeholder="রশিদ নং / সদস্য...">
                        </div>
                        <div class="f-col" style="max-width:160px">
                            <label class="f-label">ধরন</label>
                            <select name="type" class="f-input f-select">
                                <option value="">সব ধরন</option>
                                <option value="deposit"          {{ request('type') === 'deposit'          ? 'selected' : '' }}>জমা</option>
                                <option value="withdraw"         {{ request('type') === 'withdraw'         ? 'selected' : '' }}>উত্তোলন</option>
                                <option value="loan_installment" {{ request('type') === 'loan_installment' ? 'selected' : '' }}>ঋণ কিস্তি</option>
                                <option value="loan_disburse"    {{ request('type') === 'loan_disburse'    ? 'selected' : '' }}>ঋণ বিতরণ</option>
                                <option value="monthly_savings"  {{ request('type') === 'monthly_savings'  ? 'selected' : '' }}>মাসিক সঞ্চয়</option>
                                <option value="admission_fee"    {{ request('type') === 'admission_fee'    ? 'selected' : '' }}>ভর্তি ফি</option>
                            </select>
                        </div>
                        <div class="f-col" style="max-width:150px">
                            <label class="f-label">শুরুর তারিখ</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="f-input">
                        </div>
                        <div class="f-col" style="max-width:150px">
                            <label class="f-label">শেষ তারিখ</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="f-input">
                        </div>
                        <div class="f-col" style="flex:0 0 auto">
                            <button type="submit"
                                    style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;background:var(--blue);border:none;border-radius:var(--r);font-size:13px;font-weight:600;color:#fff;cursor:pointer;font-family:var(--font);white-space:nowrap">
                                <i class="fas fa-search" style="font-size:11px"></i> ফিল্টার
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Audit Table --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-shield-alt"></i>
                <span>লেনদেনের অডিট লগ</span>
                <span style="margin-left:auto;font-size:11px;color:var(--text3)">
            {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} / {{ $transactions->total() }} টি
        </span>
            </div>
            <div class="tbl-wrap">
                @if($transactions->count())
                    <table class="audit-table">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>রশিদ নং</th>
                            <th>সদস্য</th>
                            <th>ধরন</th>
                            <th>পরিমাণ</th>
                            <th>ব্যালেন্স</th>
                            <th>মাধ্যম</th>
                            <th>তারিখ</th>
                            <th>এন্ট্রি দিয়েছেন</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $typeMap = [
                                'deposit'          => ['জমা',        'green'],
                                'withdraw'         => ['উত্তোলন',   'red'],
                                'loan_installment' => ['কিস্তি',    'purple'],
                                'loan_disburse'    => ['ঋণ বিতরণ', 'yellow'],
                                'monthly_savings'  => ['সঞ্চয়',    'blue'],
                                'admission_fee'    => ['ভর্তি ফি', 'yellow'],
                            ];
                            $methodMap = [
                                'cash'  => ['নগদ',   'gray'],
                                'bkash' => ['bKash', 'blue'],
                                'nagad' => ['Nagad', 'green'],
                                'bank'  => ['ব্যাংক','gray'],
                                'other' => ['অন্য',  'gray'],
                            ];
                        @endphp
                        @foreach($transactions as $i => $txn)
                            @php
                                $t  = $typeMap[$txn->type]            ?? [$txn->type, 'gray'];
                                $pm = $methodMap[$txn->payment_method] ?? [$txn->payment_method, 'gray'];
                                $isToday = \Carbon\Carbon::parse($txn->transaction_date)->isToday();
                            @endphp
                            <tr>
                                <td data-label="#">
                                    <span style="font-size:10px;color:var(--text3)">{{ $transactions->firstItem() + $i }}</span>
                                </td>
                                <td data-label="রশিদ নং">
                        <span style="font-family:var(--mono);font-size:11px;color:var(--blue);font-weight:600">
                            {{ $txn->receipt_number }}
                        </span>
                                </td>
                                <td data-label="সদস্য">
                                    @if($txn->member)
                                        <div style="font-weight:600;color:var(--text);font-size:12px">{{ $txn->member->name }}</div>
                                        <div style="font-size:10px;color:var(--text3)">{{ $txn->member->member_id }}</div>
                                    @else
                                        <span style="color:var(--text3);font-size:11px">—</span>
                                    @endif
                                </td>
                                <td data-label="ধরন">
                                    <span class="badge {{ $t[1] }}">{{ $t[0] }}</span>
                                </td>
                                <td data-label="পরিমাণ">
                        <span style="font-family:var(--mono);font-weight:700;color:var(--text)">
                            ৳{{ number_format($txn->amount) }}
                        </span>
                                </td>
                                <td data-label="ব্যালেন্স">
                        <span style="font-family:var(--mono);font-size:11px;color:var(--text3)">
                            ৳{{ number_format($txn->balance_after) }}
                        </span>
                                </td>
                                <td data-label="মাধ্যম">
                                    <span class="badge {{ $pm[1] }}">{{ $pm[0] }}</span>
                                </td>
                                <td data-label="তারিখ" style="white-space:nowrap">
                                    <div style="font-size:11px;color:var(--text2)">
                                        {{ \Carbon\Carbon::parse($txn->transaction_date)->format('d M Y') }}
                                    </div>
                                    @if($isToday)
                                        <div style="font-size:9px;color:var(--green);font-weight:700">● আজ</div>
                                    @endif
                                </td>
                                <td data-label="এন্ট্রি দিয়েছেন">
                                    @if($txn->creator)
                                        <div style="font-size:11px;color:var(--text2);font-weight:600">{{ $txn->creator->name }}</div>
                                        <div style="font-size:10px;color:var(--text3)">
                                            {{ \Carbon\Carbon::parse($txn->created_at)->format('d M, h:i A') }}
                                        </div>
                                    @else
                                        <span style="font-size:11px;color:var(--text3)">সিস্টেম</span>
                                    @endif
                                </td>
                                <td data-label=" ">
                                    <a href="{{ route('backend.transactions.show', $txn) }}" class="act-btn">
                                        <i class="fas fa-eye"></i> দেখুন
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    @if($transactions->hasPages())
                        <div class="pagi">
                            <div class="pagi-info">
                                মোট {{ $transactions->total() }} টি রেকর্ড · পেজ {{ $transactions->currentPage() }}/{{ $transactions->lastPage() }}
                            </div>
                            <div class="pagi-links">
                                <a href="{{ $transactions->previousPageUrl() }}" class="pagi-btn {{ $transactions->onFirstPage() ? 'disabled' : '' }}">
                                    <i class="fas fa-chevron-left" style="font-size:10px"></i>
                                </a>
                                @foreach($transactions->getUrlRange(max(1,$transactions->currentPage()-2), min($transactions->lastPage(),$transactions->currentPage()+2)) as $page => $url)
                                    <a href="{{ $url }}" class="pagi-btn {{ $page == $transactions->currentPage() ? 'active' : '' }}">
                                        {{ $page }}
                                    </a>
                                @endforeach
                                <a href="{{ $transactions->nextPageUrl() }}" class="pagi-btn {{ !$transactions->hasMorePages() ? 'disabled' : '' }}">
                                    <i class="fas fa-chevron-right" style="font-size:10px"></i>
                                </a>
                            </div>
                        </div>
                    @endif

                @else
                    <div style="text-align:center;padding:40px 20px">
                        <i class="fas fa-search" style="font-size:28px;color:var(--text3);opacity:.4;display:block;margin-bottom:10px"></i>
                        <p style="font-size:12px;color:var(--text3)">কোনো রেকর্ড পাওয়া যায়নি</p>
                        <a href="{{ route('backend.reports.audit') }}"
                           style="display:inline-block;margin-top:10px;font-size:12px;color:var(--blue);text-decoration:none">
                            ফিল্টার সরান
                        </a>
                    </div>
                @endif
            </div>
        </div>

    </div>
@endsection
