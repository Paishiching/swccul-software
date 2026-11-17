@extends('backend.master')

@section('title', 'আয়-ব্যয় চার্ট')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-reports-chart-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <a href="{{ route('backend.dashboard') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span>ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">আয়-ব্যয় চার্ট</h2>
                    <p style="font-size:11px;color:var(--text3)">বার্ষিক আর্থিক চিত্র ও তুলনামূলক বিশ্লেষণ</p>
                </div>
            </div>
            {{-- Year filter --}}
            <form method="GET" action="{{ route('backend.reports.chart') }}" style="display:flex;align-items:center;gap:8px">
                <div class="year-nav">
                    <a href="{{ route('backend.reports.chart', ['year'=>$year-1]) }}" class="ynav-btn"><i class="fas fa-chevron-left"></i></a>
                    <span style="font-size:14px;font-weight:700;color:var(--text)">{{ $year }}</span>
                    @if($year < now()->year)
                        <a href="{{ route('backend.reports.chart', ['year'=>$year+1]) }}" class="ynav-btn"><i class="fas fa-chevron-right"></i></a>
                    @endif
                </div>
                <select name="year" class="f-input f-select" style="width:90px" onchange="this.form.submit()">
                    @foreach(range(now()->year - 4, now()->year) as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- Year Summary Cards --}}
        <div class="summary-grid">
            <div class="sum-card green">
                <div class="sum-icon"><i class="fas fa-arrow-circle-down"></i></div>
                <div class="sum-label">বার্ষিক মোট জমা</div>
                <div class="sum-value">৳{{ number_format($yearlyDeposit) }}</div>
                <div class="sum-sub">{{ $year }} সালের সকল জমা</div>
            </div>
            <div class="sum-card red">
                <div class="sum-icon"><i class="fas fa-arrow-circle-up"></i></div>
                <div class="sum-label">বার্ষিক মোট উত্তোলন</div>
                <div class="sum-value">৳{{ number_format($yearlyWithdraw) }}</div>
                <div class="sum-sub">{{ $year }} সালের সকল উত্তোলন</div>
            </div>
            <div class="sum-card blue">
                <div class="sum-icon"><i class="fas fa-balance-scale"></i></div>
                <div class="sum-label">নেট আয়</div>
                @php $yearNet = $yearlyDeposit - $yearlyWithdraw; @endphp
                <div class="sum-value" style="color:{{ $yearNet >= 0 ? 'var(--green)' : 'var(--red)' }}">
                    {{ $yearNet >= 0 ? '+' : '' }}৳{{ number_format(abs($yearNet)) }}
                </div>
                <div class="sum-sub">জমা বিয়োগ উত্তোলন</div>
            </div>
        </div>

        {{-- Tab Buttons --}}
        <div class="tab-row">
            <button class="tab-btn active" id="tabBar" onclick="switchTab('bar')">
                <i class="fas fa-chart-bar" style="margin-right:5px"></i>বার চার্ট
            </button>
            <button class="tab-btn" id="tabLine" onclick="switchTab('line')">
                <i class="fas fa-chart-line" style="margin-right:5px"></i>লাইন চার্ট
            </button>
            <button class="tab-btn" id="tabDonut" onclick="switchTab('donut')">
                <i class="fas fa-chart-pie" style="margin-right:5px"></i>ডোনাট চার্ট
            </button>
        </div>

        {{-- Bar / Line Chart --}}
        <div class="section-card" id="panelBar">
            <div class="section-head">
                <i class="fas fa-chart-bar"></i>
                <span>মাসভিত্তিক আয়-ব্যয় তুলনা ({{ $year }})</span>
            </div>
            <div class="section-body">
                <div class="chart-wrap">
                    <canvas id="barChart" class="chart-canvas"></canvas>
                </div>
                <div class="legend">
                    <div class="legend-item"><div class="legend-dot" style="background:#2f81f7"></div>জমা</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#f85149"></div>উত্তোলন</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#f0883e"></div>কিস্তি আদায়</div>
                </div>
            </div>
        </div>

        <div class="section-card" id="panelLine" style="display:none">
            <div class="section-head">
                <i class="fas fa-chart-line"></i>
                <span>মাসভিত্তিক প্রবণতা ({{ $year }})</span>
            </div>
            <div class="section-body">
                <div class="chart-wrap">
                    <canvas id="lineChart" class="chart-canvas"></canvas>
                </div>
                <div class="legend">
                    <div class="legend-item"><div class="legend-dot" style="background:#2f81f7"></div>জমা</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#f85149"></div>উত্তোলন</div>
                    <div class="legend-item"><div class="legend-dot" style="background:#f0883e"></div>কিস্তি আদায়</div>
                </div>
            </div>
        </div>

        {{-- Donut Chart --}}
        <div class="section-card" id="panelDonut" style="display:none">
            <div class="section-head">
                <i class="fas fa-chart-pie"></i>
                <span>লেনদেনের ধরন অনুযায়ী বিভাজন ({{ $year }})</span>
            </div>
            <div class="section-body">
                <div class="donut-wrap">
                    <canvas id="donutChart" class="donut-canvas"></canvas>
                    <div class="donut-legend">
                        <div class="donut-legend-item">
                            <div class="donut-dot" style="background:#2f81f7"></div>
                            <div>
                                <div class="donut-label">জমা (Deposit)</div>
                                <div class="donut-val">৳{{ number_format($yearlyDeposit) }}</div>
                            </div>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-dot" style="background:#f85149"></div>
                            <div>
                                <div class="donut-label">উত্তোলন (Withdraw)</div>
                                <div class="donut-val">৳{{ number_format($yearlyWithdraw) }}</div>
                            </div>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-dot" style="background:#f0883e"></div>
                            <div>
                                <div class="donut-label">কিস্তি আদায়</div>
                                <div class="donut-val">৳{{ number_format($yearlyInstallment) }}</div>
                            </div>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-dot" style="background:#3fb950"></div>
                            <div>
                                <div class="donut-label">ঋণ বিতরণ</div>
                                <div class="donut-val">৳{{ number_format($yearlyLoanDisburse) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Monthly Breakdown Table --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-table"></i>
                <span>মাসওয়ারি সারসংক্ষেপ</span>
            </div>
            <div class="tbl-wrap">
                <table class="report-table">
                    <thead>
                    <tr>
                        <th>মাস</th>
                        <th>জমা</th>
                        <th>উত্তোলন</th>
                        <th>কিস্তি</th>
                        <th>নেট</th>
                        <th style="min-width:80px">প্রবণতা</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $months = ['জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];
                        $maxDeposit = max(collect($monthlyData)->pluck('deposit')->max(), 1);
                    @endphp
                    @foreach($monthlyData as $i => $row)
                        @php $net = $row['deposit'] - $row['withdraw']; @endphp
                        <tr>
                            <td style="font-weight:600;color:var(--text);white-space:nowrap">{{ $months[$i] }}</td>
                            <td style="font-family:var(--mono);font-weight:600;color:var(--green)">৳{{ number_format($row['deposit']) }}</td>
                            <td style="font-family:var(--mono);font-weight:600;color:var(--red)">৳{{ number_format($row['withdraw']) }}</td>
                            <td style="font-family:var(--mono);color:var(--text2)">৳{{ number_format($row['installment'] ?? 0) }}</td>
                            <td style="font-family:var(--mono);font-weight:700;color:{{ $net >= 0 ? 'var(--green)' : 'var(--red)' }}">
                                {{ $net >= 0 ? '+' : '' }}৳{{ number_format(abs($net)) }}
                            </td>
                            <td>
                                <div class="mini-bar">
                                    <div class="mini-fill" style="width:{{ min(100, ($row['deposit']/$maxDeposit)*100) }}px;background:var(--green)"></div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr style="background:var(--bg3)">
                        <td style="font-weight:700;color:var(--text);padding:10px">মোট</td>
                        <td style="font-weight:700;font-family:var(--mono);color:var(--green)">৳{{ number_format($yearlyDeposit) }}</td>
                        <td style="font-weight:700;font-family:var(--mono);color:var(--red)">৳{{ number_format($yearlyWithdraw) }}</td>
                        <td style="font-weight:700;font-family:var(--mono);color:var(--text2)">৳{{ number_format($yearlyInstallment) }}</td>
                        <td style="font-weight:700;font-family:var(--mono);color:{{ $yearNet >= 0 ? 'var(--green)' : 'var(--red)' }}">
                            {{ $yearNet >= 0 ? '+' : '' }}৳{{ number_format(abs($yearNet)) }}
                        </td>
                        <td></td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

    {{-- Chart.js CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        // ── Data from PHP ──
        const labels = ['জানু','ফেব','মার্চ','এপ্রি','মে','জুন','জুলা','আগ','সেপ্ট','অক্টো','নভে','ডিসে'];

        const depositData     = @json(collect($monthlyData)->pluck('deposit'));
        const withdrawData    = @json(collect($monthlyData)->pluck('withdraw'));
        const installmentData = @json(collect($monthlyData)->pluck('installment'));

        // ── Detect theme ──
        function getCssVar(v){ return getComputedStyle(document.documentElement).getPropertyValue(v).trim() }

        const gridColor  = 'rgba(139,148,158,0.1)';
        const textColor  = getCssVar('--text3') || '#8b949e';
        const fontFamily = getCssVar('--font') || 'sans-serif';

        Chart.defaults.font.family = fontFamily;
        Chart.defaults.color = textColor;

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: getCssVar('--bg2') || '#161b22',
                    borderColor: getCssVar('--border') || '#30363d',
                    borderWidth: 1,
                    titleColor: getCssVar('--text') || '#e6edf3',
                    bodyColor: getCssVar('--text2') || '#8b949e',
                    padding: 10,
                    callbacks: {
                        label: ctx => ' ৳' + ctx.parsed.y.toLocaleString()
                    }
                }
            },
            scales: {
                x: { grid:{ color: gridColor }, ticks:{ font:{size:10} } },
                y: {
                    grid:{ color: gridColor },
                    ticks:{
                        font:{size:10},
                        callback: v => '৳' + (v >= 1000 ? (v/1000).toFixed(0)+'k' : v)
                    }
                }
            }
        };

        // ── Bar Chart ──
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label:'জমা',       data: depositData,     backgroundColor:'rgba(47,129,247,.75)',  borderRadius:4, borderSkipped:false },
                    { label:'উত্তোলন',  data: withdrawData,    backgroundColor:'rgba(248,81,73,.75)',   borderRadius:4, borderSkipped:false },
                    { label:'কিস্তি',   data: installmentData, backgroundColor:'rgba(240,136,62,.75)',  borderRadius:4, borderSkipped:false },
                ]
            },
            options: { ...commonOptions, barPercentage:.7, categoryPercentage:.75 }
        });

        // ── Line Chart ──
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    { label:'জমা',      data: depositData,     borderColor:'#2f81f7', backgroundColor:'rgba(47,129,247,.1)',  fill:true, tension:.4, pointRadius:3, pointHoverRadius:5 },
                    { label:'উত্তোলন', data: withdrawData,    borderColor:'#f85149', backgroundColor:'rgba(248,81,73,.08)', fill:true, tension:.4, pointRadius:3, pointHoverRadius:5 },
                    { label:'কিস্তি',  data: installmentData, borderColor:'#f0883e', backgroundColor:'rgba(240,136,62,.08)', fill:true, tension:.4, pointRadius:3, pointHoverRadius:5 },
                ]
            },
            options: commonOptions
        });

        // ── Donut Chart ──
        const donutCtx = document.getElementById('donutChart').getContext('2d');
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['জমা','উত্তোলন','কিস্তি','ঋণ বিতরণ'],
                datasets: [{
                    data: [
                        {{ $yearlyDeposit }},
                        {{ $yearlyWithdraw }},
                        {{ $yearlyInstallment }},
                        {{ $yearlyLoanDisburse }}
                    ],
                    backgroundColor: ['#2f81f7','#f85149','#f0883e','#3fb950'],
                    borderColor: getCssVar('--bg2') || '#161b22',
                    borderWidth: 3,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: { label: ctx => ' ৳' + ctx.parsed.toLocaleString() }
                    }
                }
            }
        });

        // ── Tab switch ──
        function switchTab(tab) {
            ['bar','line','donut'].forEach(t => {
                document.getElementById('panel' + t.charAt(0).toUpperCase() + t.slice(1)).style.display = t === tab ? '' : 'none';
                document.getElementById('tab' + t.charAt(0).toUpperCase() + t.slice(1)).classList.toggle('active', t === tab);
            });
        }
    </script>

@endsection
