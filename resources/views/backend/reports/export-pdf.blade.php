@extends('backend.master')

@section('title', 'PDF exports')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-reports-export-pdf-blade-.css') }}">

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
                        <i class="fas fa-file-pdf" style="color:var(--red);margin-right:6px"></i>PDF এক্সপোর্ট
                    </h2>
                    <p style="font-size:11px;color:var(--text3)">রিপোর্ট কাস্টমাইজ করে PDF ডাউনলোড করুন</p>
                </div>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('info'))
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--blue-bg);border:1px solid var(--blue-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-info-circle" style="color:var(--blue);flex-shrink:0;margin-top:1px"></i>
                <span style="font-size:12px;color:var(--text2)">{{ session('info') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--green-bg);border:1px solid var(--green-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-check-circle" style="color:var(--green);flex-shrink:0;margin-top:1px"></i>
                <span style="font-size:12px;color:var(--text2)">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Step Indicator --}}
        <div class="steps">
            <div class="step active">
                <span class="step-num"><i class="fas fa-sliders-h"></i></span>
                ধরন নির্বাচন
            </div>
            <div class="step">
                <span class="step-num"><i class="fas fa-calendar"></i></span>
                সময়সীমা
            </div>
            <div class="step">
                <span class="step-num"><i class="fas fa-download"></i></span>
                ডাউনলোড
            </div>
        </div>
        <form method="GET" action="{{ route('backend.reports.export.pdf.download') }}" id="pdfForm">


            {{-- Report Type Selection --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-th-large"></i>
                    <span>রিপোর্টের ধরন নির্বাচন করুন</span>
                </div>
                <div class="section-body">
                    <div class="rtype-grid">

                        <label class="rtype-card selected" id="card_monthly" onclick="selectType('monthly')">
                            <input type="radio" name="report_type" value="monthly" checked>
                            <div class="rtype-icon" style="background:var(--blue-bg);color:var(--blue)">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="rtype-title">মাসিক রিপোর্ট</div>
                            <div class="rtype-desc">নির্দিষ্ট মাসের সকল জমা, উত্তোলন, ঋণ ও কিস্তির বিবরণ</div>
                        </label>

                        <label class="rtype-card" id="card_member" onclick="selectType('member')">
                            <input type="radio" name="report_type" value="member">
                            <div class="rtype-icon" style="background:var(--green-bg);color:var(--green)">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="rtype-title">সদস্য রিপোর্ট</div>
                            <div class="rtype-desc">সদস্যওয়ারি সঞ্চয়, ঋণ ও লেনদেনের সম্পূর্ণ বিবরণ</div>
                        </label>

                        <label class="rtype-card" id="card_loan" onclick="selectType('loan')">
                            <input type="radio" name="report_type" value="loan">
                            <div class="rtype-icon" style="background:var(--yellow-bg);color:var(--yellow)">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <div class="rtype-title">ঋণ রিপোর্ট</div>
                            <div class="rtype-desc">সক্রিয়, মেয়াদোত্তীর্ণ ও সম্পন্ন ঋণের বিস্তারিত তথ্য</div>
                        </label>

                    </div>
                </div>
            </div>

            {{-- Date Range --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-calendar-week"></i>
                    <span>সময়সীমা নির্ধারণ</span>
                </div>
                <div class="section-body">
                    <div class="f-row" id="monthYearRow">
                        <div class="f-col" style="max-width:160px">
                            <label class="f-label">মাস</label>
                            <select name="month" class="f-input f-select">
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}" {{ request('month', now()->month) == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->locale('bn')->isoFormat('MMMM') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="f-col" style="max-width:120px">
                            <label class="f-label">বছর</label>
                            <select name="year" class="f-input f-select">
                                @foreach(range(now()->year - 3, now()->year) as $y)
                                    <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="f-row" id="dateRangeRow" style="display:none;margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label">শুরুর তারিখ</label>
                            <input type="date" name="date_from" value="{{ request('date_from', now()->startOfMonth()->toDateString()) }}" class="f-input">
                        </div>
                        <div class="f-col">
                            <label class="f-label">শেষ তারিখ</label>
                            <input type="date" name="date_to" value="{{ request('date_to', now()->toDateString()) }}" class="f-input">
                        </div>
                    </div>
                </div>
            </div>

            {{-- PDF Options --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-cog"></i>
                    <span>PDF কনফিগারেশন</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">পেজ সাইজ</label>
                            <select name="page_size" class="f-input f-select">
                                <option value="A4" selected>A4 (210 × 297 mm)</option>
                                <option value="A3">A3 (297 × 420 mm)</option>
                                <option value="Letter">Letter (215 × 279 mm)</option>
                            </select>
                        </div>
                        <div class="f-col">
                            <label class="f-label">ওরিয়েন্টেশন</label>
                            <select name="orientation" class="f-input f-select">
                                <option value="portrait" selected>Portrait (লম্বা)</option>
                                <option value="landscape">Landscape (আড়া)</option>
                            </select>
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">অন্তর্ভুক্ত করুন</label>
                            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:4px">
                                <label style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text2);cursor:pointer">
                                    <input type="checkbox" name="include_summary" value="1" checked style="accent-color:var(--blue)"> সারসংক্ষেপ
                                </label>
                                <label style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text2);cursor:pointer">
                                    <input type="checkbox" name="include_transactions" value="1" checked style="accent-color:var(--blue)"> লেনদেন তালিকা
                                </label>
                                <label style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text2);cursor:pointer">
                                    <input type="checkbox" name="include_loans" value="1" checked style="accent-color:var(--blue)"> ঋণ তালিকা
                                </label>
                                <label style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text2);cursor:pointer">
                                    <input type="checkbox" name="include_overdue" value="1" style="accent-color:var(--blue)"> মেয়াদোত্তীর্ণ ঋণ
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Preview + Actions --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-eye"></i>
                    <span>প্রিভিউ ও ডাউনলোড</span>
                </div>
                <div class="section-body">
                    <div class="preview-box" id="previewBox">
                        <i class="fas fa-file-pdf"></i>
                        <p>রিপোর্টের ধরন ও তারিখ নির্বাচন করলে<br>এখানে প্রিভিউ দেখা যাবে</p>
                    </div>
                    <div style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap;justify-content:flex-end">
                        <a href="{{ route('backend.reports.monthly') }}" class="btn-secondary">
                            <i class="fas fa-times"></i> বাতিল
                        </a>
                        <button type="button" onclick="previewPdf()" class="btn-secondary">
                            <i class="fas fa-eye"></i> প্রিভিউ
                        </button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-download"></i> PDF ডাউনলোড
                        </button>
                    </div>
                </div>
            </div>

        </form>


    </div>


    <script>
        let currentType = 'monthly';

        function selectType(type) {
            currentType = type;
            ['monthly','member','loan'].forEach(t => {
                document.getElementById('card_' + t).classList.toggle('selected', t === type);
            });
            // Show/hide date range vs month/year
            const isMonthly = (type === 'monthly');
            document.getElementById('monthYearRow').style.display  = isMonthly ? '' : 'none';
            document.getElementById('dateRangeRow').style.display  = isMonthly ? 'none' : '';
            updatePreview();
        }

        function updatePreview() {
            const box = document.getElementById('previewBox');
            const typeLabels = {monthly:'মাসিক রিপোর্ট', member:'সদস্য রিপোর্ট', loan:'ঋণ রিপোর্ট'};
            const icons      = {monthly:'fa-calendar-alt', member:'fa-users', loan:'fa-hand-holding-usd'};
            const colors     = {monthly:'var(--blue)', member:'var(--green)', loan:'var(--yellow)'};

            box.innerHTML = `
            <i class="fas ${icons[currentType]}" style="font-size:32px;color:${colors[currentType]};opacity:1"></i>
            <div style="font-size:13px;font-weight:700;color:var(--text)">${typeLabels[currentType]}</div>
            <div style="font-size:11px;color:var(--text3)">PDF রেডি হবে ডাউনলোড বাটনে ক্লিক করলে</div>
            <div style="display:flex;gap:6px;margin-top:4px;flex-wrap:wrap;justify-content:center">
                <span style="font-size:10px;background:var(--bg3);border:1px solid var(--border);border-radius:20px;padding:2px 8px;color:var(--text3)"><i class="fas fa-file-pdf" style="margin-right:3px"></i>PDF</span>
                <span style="font-size:10px;background:var(--bg3);border:1px solid var(--border);border-radius:20px;padding:2px 8px;color:var(--text3)"><i class="fas fa-print" style="margin-right:3px"></i>প্রিন্টেবল</span>
            </div>`;
        }

        function previewPdf() {
            window.open(document.getElementById('pdfForm').action + '?' + new URLSearchParams(new FormData(document.getElementById('pdfForm'))).toString() + '&preview=1', '_blank');
        }

        // Init
        updatePreview();
    </script>

@endsection
