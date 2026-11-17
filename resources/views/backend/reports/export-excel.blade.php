@extends('backend.master')

@section('title', 'Excel এক্সপোর্ট')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-reports-export-excel-blade-.css') }}">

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
                        <i class="fas fa-file-excel" style="color:var(--green);margin-right:6px"></i>Excel এক্সপোর্ট
                    </h2>
                    <p style="font-size:11px;color:var(--text3)">কাস্টম শিট সহ .xlsx ফাইল ডাউনলোড করুন</p>
                </div>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('info'))
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--blue-bg);border:1px solid var(--blue-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-info-circle" style="color:var(--blue);flex-shrink:0"></i>
                <span style="font-size:12px;color:var(--text2)">{{ session('info') }}</span>
            </div>
        @endif

        <form method="GET" action="{{ route('backend.reports.export.excel') }}" id="excelForm">

            {{-- Date Range --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-calendar-week"></i>
                    <span>সময়সীমা নির্ধারণ</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">শুরুর তারিখ</label>
                            <input type="date" name="date_from"
                                   value="{{ request('date_from', now()->startOfMonth()->toDateString()) }}"
                                   class="f-input">
                        </div>
                        <div class="f-col">
                            <label class="f-label">শেষ তারিখ</label>
                            <input type="date" name="date_to"
                                   value="{{ request('date_to', now()->toDateString()) }}"
                                   class="f-input">
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">দ্রুত নির্বাচন</label>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:4px">
                                @php
                                    $ranges = [
                                        'এই মাস'      => [now()->startOfMonth()->toDateString(), now()->toDateString()],
                                        'গত মাস'      => [now()->subMonth()->startOfMonth()->toDateString(), now()->subMonth()->endOfMonth()->toDateString()],
                                        'এই বছর'     => [now()->startOfYear()->toDateString(), now()->toDateString()],
                                        'গত ৩ মাস'  => [now()->subMonths(3)->toDateString(), now()->toDateString()],
                                        'গত ৬ মাস'  => [now()->subMonths(6)->toDateString(), now()->toDateString()],
                                    ];
                                @endphp
                                @foreach($ranges as $label => [$from, $to])
                                    <button type="button" onclick="setRange('{{ $from }}','{{ $to }}')"
                                            style="padding:5px 10px;font-size:11px;font-weight:600;border:1px solid var(--border);border-radius:20px;background:var(--bg3);color:var(--text2);cursor:pointer;font-family:var(--font);transition:all .15s"
                                            onmouseover="this.style.borderColor='var(--green)';this.style.color='var(--green)'"
                                            onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text2)'">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sheet Selection --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-table"></i>
                    <span>শিট নির্বাচন করুন (একাধিক হতে পারে)</span>
                </div>
                <div class="section-body">
                    <div class="sheet-grid">

                        <label class="sheet-card selected" id="sl_transactions" onclick="toggleSheet(this, 'transactions')">
                            <input type="checkbox" name="sheets[]" value="transactions" checked>
                            <div>
                                <div class="sheet-icon" style="background:var(--blue-bg);color:var(--blue)"><i class="fas fa-exchange-alt"></i></div>
                            </div>
                            <div>
                                <div class="sheet-title">লেনদেন (Transactions)</div>
                                <div class="sheet-desc">সকল জমা, উত্তোলন ও কিস্তির সম্পূর্ণ তালিকা</div>
                                <div class="sheet-cols">কলাম: <span>রশিদ নং</span><span>সদস্য</span><span>ধরন</span><span>পরিমাণ</span><span>তারিখ</span></div>
                            </div>
                        </label>

                        <label class="sheet-card selected" id="sl_members" onclick="toggleSheet(this, 'members')">
                            <input type="checkbox" name="sheets[]" value="members" checked>
                            <div>
                                <div class="sheet-icon" style="background:var(--green-bg);color:var(--green)"><i class="fas fa-users"></i></div>
                            </div>
                            <div>
                                <div class="sheet-title">সদস্য (Members)</div>
                                <div class="sheet-desc">সকল সক্রিয় ও নিষ্ক্রিয় সদস্যের তথ্য</div>
                                <div class="sheet-cols">কলাম: <span>আইডি</span><span>নাম</span><span>ফোন</span><span>ব্যালেন্স</span><span>স্ট্যাটাস</span></div>
                            </div>
                        </label>

                        <label class="sheet-card selected" id="sl_loans" onclick="toggleSheet(this, 'loans')">
                            <input type="checkbox" name="sheets[]" value="loans" checked>
                            <div>
                                <div class="sheet-icon" style="background:var(--yellow-bg);color:var(--yellow)"><i class="fas fa-hand-holding-usd"></i></div>
                            </div>
                            <div>
                                <div class="sheet-title">ঋণ (Loans)</div>
                                <div class="sheet-desc">সক্রিয় ও সম্পন্ন সকল ঋণের বিস্তারিত</div>
                                <div class="sheet-cols">কলাম: <span>ঋণ আইডি</span><span>সদস্য</span><span>মূল</span><span>বাকি</span><span>স্ট্যাটাস</span></div>
                            </div>
                        </label>

                        <label class="sheet-card" id="sl_summary" onclick="toggleSheet(this, 'summary')">
                            <input type="checkbox" name="sheets[]" value="summary">
                            <div>
                                <div class="sheet-icon" style="background:var(--purple-bg);color:var(--purple)"><i class="fas fa-chart-pie"></i></div>
                            </div>
                            <div>
                                <div class="sheet-title">সারসংক্ষেপ (Summary)</div>
                                <div class="sheet-desc">মাসভিত্তিক আয়-ব্যয়ের সংক্ষিপ্ত চিত্র</div>
                                <div class="sheet-cols">কলাম: <span>মাস</span><span>জমা</span><span>উত্তোলন</span><span>নেট</span></div>
                            </div>
                        </label>

                    </div>
                </div>
            </div>

            {{-- Preview ── Simulated Sheet Tabs --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-eye"></i>
                    <span>শিট প্রিভিউ (নমুনা)</span>
                </div>
                <div class="section-body" style="padding:0">
                    <div class="xlsx-preview">
                        <div class="xlsx-tab-row" id="xlsxTabs">
                            <div class="xlsx-tab active" onclick="switchXlsxTab(this,'tab_transactions')">লেনদেন</div>
                            <div class="xlsx-tab" onclick="switchXlsxTab(this,'tab_members')">সদস্য</div>
                            <div class="xlsx-tab" onclick="switchXlsxTab(this,'tab_loans')">ঋণ</div>
                        </div>
                        {{-- Transactions Tab --}}
                        <div id="tab_transactions">
                            <div class="xlsx-cell-row">
                                <div class="xlsx-cell header" style="max-width:80px">রশিদ নং</div>
                                <div class="xlsx-cell header">সদস্য</div>
                                <div class="xlsx-cell header" style="max-width:70px">ধরন</div>
                                <div class="xlsx-cell header" style="max-width:80px">পরিমাণ</div>
                                <div class="xlsx-cell header" style="max-width:80px">তারিখ</div>
                            </div>
                            <div class="xlsx-cell-row">
                                <div class="xlsx-cell" style="max-width:80px;color:var(--blue)">TXN-0001</div>
                                <div class="xlsx-cell">রহিম উদ্দিন (MEM-001)</div>
                                <div class="xlsx-cell" style="max-width:70px;color:var(--green)">জমা</div>
                                <div class="xlsx-cell" style="max-width:80px;font-weight:600">৳5,000</div>
                                <div class="xlsx-cell" style="max-width:80px">01 Jun 2026</div>
                            </div>
                            <div class="xlsx-cell-row">
                                <div class="xlsx-cell" style="max-width:80px;color:var(--blue)">TXN-0002</div>
                                <div class="xlsx-cell">করিম মিয়া (MEM-002)</div>
                                <div class="xlsx-cell" style="max-width:70px;color:var(--yellow)">কিস্তি</div>
                                <div class="xlsx-cell" style="max-width:80px;font-weight:600">৳1,200</div>
                                <div class="xlsx-cell" style="max-width:80px">02 Jun 2026</div>
                            </div>
                            <div style="padding:8px 10px;font-size:10px;color:var(--text3)">... আরও রেকর্ড থাকবে</div>
                        </div>
                        {{-- Members Tab --}}
                        <div id="tab_members" style="display:none">
                            <div class="xlsx-cell-row">
                                <div class="xlsx-cell header" style="max-width:70px">আইডি</div>
                                <div class="xlsx-cell header">নাম</div>
                                <div class="xlsx-cell header" style="max-width:90px">ফোন</div>
                                <div class="xlsx-cell header" style="max-width:80px">ব্যালেন্স</div>
                                <div class="xlsx-cell header" style="max-width:70px">স্ট্যাটাস</div>
                            </div>
                            <div class="xlsx-cell-row">
                                <div class="xlsx-cell" style="max-width:70px;color:var(--blue)">MEM-001</div>
                                <div class="xlsx-cell">রহিম উদ্দিন</div>
                                <div class="xlsx-cell" style="max-width:90px">01712-000001</div>
                                <div class="xlsx-cell" style="max-width:80px;font-weight:600;color:var(--green)">৳25,000</div>
                                <div class="xlsx-cell" style="max-width:70px;color:var(--green)">Active</div>
                            </div>
                            <div style="padding:8px 10px;font-size:10px;color:var(--text3)">... আরও রেকর্ড থাকবে</div>
                        </div>
                        {{-- Loans Tab --}}
                        <div id="tab_loans" style="display:none">
                            <div class="xlsx-cell-row">
                                <div class="xlsx-cell header" style="max-width:80px">ঋণ আইডি</div>
                                <div class="xlsx-cell header">সদস্য</div>
                                <div class="xlsx-cell header" style="max-width:70px">মূল ঋণ</div>
                                <div class="xlsx-cell header" style="max-width:70px">বাকি</div>
                                <div class="xlsx-cell header" style="max-width:70px">স্ট্যাটাস</div>
                            </div>
                            <div class="xlsx-cell-row">
                                <div class="xlsx-cell" style="max-width:80px;color:var(--blue)">LN-0001</div>
                                <div class="xlsx-cell">রহিম উদ্দিন</div>
                                <div class="xlsx-cell" style="max-width:70px;font-weight:600">৳50,000</div>
                                <div class="xlsx-cell" style="max-width:70px;color:var(--red)">৳32,000</div>
                                <div class="xlsx-cell" style="max-width:70px;color:var(--green)">Active</div>
                            </div>
                            <div style="padding:8px 10px;font-size:10px;color:var(--text3)">... আরও রেকর্ড থাকবে</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Package Notice --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-terminal"></i>
                    <span>প্যাকেজ ইনস্টলেশন (এক বার)</span>
                </div>
                <div class="section-body">
                    <div class="info-notice" style="margin-bottom:10px">
                        <i class="fas fa-info-circle"></i>
                        <div>Excel এক্সপোর্টের জন্য <strong>maatwebsite/excel</strong> প্যাকেজ প্রয়োজন।</div>
                    </div>
                    <div class="pkg-box">$ composer require maatwebsite/excel</div>
                    <div class="checklist">
                        <div class="check-item">
                            <i class="fas fa-check-circle ok"></i>
                            <span><code style="font-family:var(--mono);font-size:11px;background:var(--bg3);padding:1px 5px;border-radius:3px">app/Exports/MonthlyReportExport.php</code> তৈরি করুন</span>
                        </div>
                        <div class="check-item">
                            <i class="fas fa-check-circle ok"></i>
                            <span>Controller এ <code style="font-family:var(--mono);font-size:11px;background:var(--bg3);padding:1px 5px;border-radius:3px">use Maatwebsite\Excel\Facades\Excel;</code> যোগ করুন</span>
                        </div>
                        <div class="check-item">
                            <i class="fas fa-exclamation-triangle warn"></i>
                            <span>Multiple sheets এর জন্য <code style="font-family:var(--mono);font-size:11px;background:var(--bg3);padding:1px 5px;border-radius:3px">WithMultipleSheets</code> interface implement করুন</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;padding-bottom:4px">
                <a href="{{ route('backend.reports.monthly') }}" class="btn-secondary">
                    <i class="fas fa-times"></i> বাতিল
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-file-excel"></i> Excel ডাউনলোড
                </button>
            </div>

        </form>
    </div>

    <script>
        function toggleSheet(label, key) {
            label.classList.toggle('selected');
            const cb = label.querySelector('input[type=checkbox]');
            cb.checked = !cb.checked;
        }

        function setRange(from, to) {
            document.querySelector('[name=date_from]').value = from;
            document.querySelector('[name=date_to]').value   = to;
        }

        function switchXlsxTab(btn, tabId) {
            document.querySelectorAll('.xlsx-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            ['tab_transactions','tab_members','tab_loans'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.display = id === tabId ? '' : 'none';
            });
        }
    </script>

@endsection
