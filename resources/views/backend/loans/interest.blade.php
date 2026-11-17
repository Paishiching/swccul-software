@extends('backend.master')

@section('title', 'সুদ হিসাব')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-loans-interest-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 class="page-title" data-bn="সুদ হিসাব" data-en="Interest Calculation">সুদ হিসাব</h2>
                <p class="page-sub" data-bn="ঋণের সুদ ক্যালকুলেটর ও বিদ্যমান ঋণের সুদ বিশ্লেষণ" data-en="Loan interest calculator & existing loan interest analysis">ঋণের সুদ ক্যালকুলেটর ও বিদ্যমান ঋণের সুদ বিশ্লেষণ</p>
            </div>
            <button onclick="window.print()" class="btn-sm btn-ghost">
                <i class="fas fa-print"></i>
                <span data-bn="প্রিন্ট" data-en="Print">প্রিন্ট</span>
            </button>
        </div>

        {{-- Summary Cards --}}
        <div class="sum-grid">
            <div class="sum-card blue">
                <div class="sum-icon blue"><i class="fas fa-hand-holding-usd"></i></div>
                <div class="sum-val">৳{{ number_format($summary['total_principal'], 0) }}</div>
                <div class="sum-lbl" data-bn="মোট মূলধন" data-en="Total Principal">মোট মূলধন</div>
            </div>
            <div class="sum-card yellow">
                <div class="sum-icon yellow"><i class="fas fa-percentage"></i></div>
                <div class="sum-val">৳{{ number_format($summary['total_interest'], 0) }}</div>
                <div class="sum-lbl" data-bn="মোট সুদ" data-en="Total Interest">মোট সুদ</div>
            </div>
            <div class="sum-card green">
                <div class="sum-icon green"><i class="fas fa-coins"></i></div>
                <div class="sum-val">৳{{ number_format($summary['collected_interest'], 0) }}</div>
                <div class="sum-lbl" data-bn="আদায়কৃত সুদ" data-en="Collected Interest">আদায়কৃত সুদ</div>
            </div>
            <div class="sum-card purple">
                <div class="sum-icon purple"><i class="fas fa-chart-line"></i></div>
                <div class="sum-val">{{ number_format($summary['avg_rate'], 1) }}%</div>
                <div class="sum-lbl" data-bn="গড় সুদের হার" data-en="Avg. Interest Rate">গড় সুদের হার</div>
            </div>
        </div>

        {{-- Main 2-column layout --}}
        <div class="two-col">

            {{-- LEFT: Calculator --}}
            <div>
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-calculator"></i>
                        <span data-bn="সুদ ক্যালকুলেটর" data-en="Interest Calculator">সুদ ক্যালকুলেটর</span>
                    </div>
                    <div class="section-body">

                        {{-- Calc Type Toggle --}}
                        <div class="calc-type-toggle">
                            <button class="ctype-btn active" id="btnFlat" onclick="setCalcType('flat')">
                                সরল (Flat Rate)
                            </button>
                            <button class="ctype-btn" id="btnReducing" onclick="setCalcType('reducing')">
                                ক্রমহ্রাস (Reducing)
                            </button>
                        </div>

                        <div class="info-note" id="calcTypeNote">
                            <i class="fas fa-info-circle"></i>
                            <span id="calcTypeNoteText">সরল পদ্ধতিতে পুরো মেয়াদজুড়ে মূল ঋণের উপর সুদ গণনা হয়।</span>
                        </div>

                        <div class="f-row">
                            <div class="f-col">
                                <label class="f-label">
                                    <span data-bn="মূল ঋণ (৳)" data-en="Principal (৳)">মূল ঋণ (৳)</span>
                                    <span class="req"> *</span>
                                </label>
                                <input type="number" id="cPrincipal" class="f-input" placeholder="যেমন: 50000"
                                       min="0" step="500" oninput="calcInterest()">
                            </div>
                            <div class="f-col">
                                <label class="f-label">
                                    <span data-bn="বার্ষিক সুদের হার (%)" data-en="Annual Rate (%)">বার্ষিক সুদের হার (%)</span>
                                    <span class="req"> *</span>
                                </label>
                                <input type="number" id="cRate" class="f-input" placeholder="যেমন: 10"
                                       value="10" min="0" max="50" step="0.5" oninput="calcInterest()">
                            </div>
                        </div>
                        <div class="f-row" style="margin-bottom:0">
                            <div class="f-col">
                                <label class="f-label">
                                    <span data-bn="মেয়াদ (মাস)" data-en="Duration (months)">মেয়াদ (মাস)</span>
                                    <span class="req"> *</span>
                                </label>
                                <input type="number" id="cMonths" class="f-input" placeholder="যেমন: 12"
                                       value="12" min="1" max="120" oninput="calcInterest()">
                            </div>
                            <div class="f-col">
                                <label class="f-label" data-bn="শুরুর তারিখ (ঐচ্ছিক)" data-en="Start Date (optional)">শুরুর তারিখ (ঐচ্ছিক)</label>
                                <input type="date" id="cStartDate" class="f-input"
                                       value="{{ now()->toDateString() }}" oninput="calcInterest()">
                            </div>
                        </div>

                        {{-- Result Box --}}
                        <div id="calcResultBox" style="display:none;margin-top:14px">
                            <div class="divider" style="margin-top:0"></div>
                            <div class="res-grid">
                                <div class="res-item">
                                    <div class="res-label" data-bn="মোট সুদ" data-en="Total Interest">মোট সুদ</div>
                                    <div class="res-value" id="rInterest" style="color:var(--yellow)">—</div>
                                </div>
                                <div class="res-item">
                                    <div class="res-label" data-bn="মোট পরিশোধযোগ্য" data-en="Total Payable">মোট পরিশোধযোগ্য</div>
                                    <div class="res-value" id="rTotal" style="color:var(--blue)">—</div>
                                </div>
                                <div class="res-item">
                                    <div class="res-label" data-bn="মাসিক কিস্তি" data-en="Monthly Inst.">মাসিক কিস্তি</div>
                                    <div class="res-value" id="rMonthly" style="color:var(--green)">—</div>
                                </div>
                                <div class="res-item">
                                    <div class="res-label" data-bn="কার্যকর বার্ষিক হার" data-en="Effective Rate">কার্যকর বার্ষিক হার</div>
                                    <div class="res-value" id="rEffective" style="color:#8b5cf6">—</div>
                                </div>
                                <div class="res-item res-full" id="rEndDateWrap" style="display:none">
                                    <div class="res-label">ঋণ শেষের তারিখ</div>
                                    <div class="res-value" id="rEndDate" style="color:var(--text2);font-size:13px">—</div>
                                </div>
                            </div>

                            {{-- Tab: Schedule --}}
                            <div class="tab-bar">
                                <button class="tab-btn active" id="tabBtnSummary" onclick="showTab('summary')">
                                    <i class="fas fa-chart-pie"></i> সারাংশ
                                </button>
                                <button class="tab-btn" id="tabBtnSchedule" onclick="showTab('schedule')">
                                    <i class="fas fa-table"></i> কিস্তির সময়সূচি
                                </button>
                            </div>

                            {{-- Summary Tab --}}
                            <div id="tabSummary" class="tab-content show">
                                <div style="background:var(--bg3);border:1px solid var(--border);border-radius:var(--r);padding:12px">
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                                        <span style="font-size:11px;color:var(--text3)">মূলধন বনাম সুদ</span>
                                        <span style="font-size:11px;color:var(--text3)" id="summaryRatio">—</span>
                                    </div>
                                    <div style="height:8px;background:var(--border);border-radius:4px;overflow:hidden;margin-bottom:6px">
                                        <div id="principalBar" style="height:100%;background:var(--blue);border-radius:4px;transition:width .4s"></div>
                                    </div>
                                    <div style="display:flex;gap:12px;font-size:11px">
                                <span style="display:flex;align-items:center;gap:5px;color:var(--text2)">
                                    <span style="width:8px;height:8px;background:var(--blue);border-radius:2px;display:inline-block"></span>
                                    মূলধন: <strong id="sPrincipal" style="font-family:var(--mono)">—</strong>
                                </span>
                                        <span style="display:flex;align-items:center;gap:5px;color:var(--text2)">
                                    <span style="width:8px;height:8px;background:var(--yellow);border-radius:2px;display:inline-block"></span>
                                    সুদ: <strong id="sInterest" style="font-family:var(--mono)">—</strong>
                                </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Schedule Tab --}}
                            <div id="tabSchedule" class="tab-content">
                                <div class="sch-wrap">
                                    <table id="scheduleTable">
                                        <thead>
                                        <tr>
                                            <th>কিস্তি</th>
                                            <th>তারিখ</th>
                                            <th>মূলধন</th>
                                            <th>সুদ</th>
                                            <th>কিস্তি</th>
                                            <th>বাকি</th>
                                        </tr>
                                        </thead>
                                        <tbody id="scheduleBody"></tbody>
                                        <tfoot id="scheduleFoot"></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- Empty state --}}
                        <div id="calcEmpty" style="text-align:center;padding:24px 0;color:var(--text3)">
                            <i class="fas fa-calculator" style="font-size:24px;margin-bottom:8px;display:block;opacity:.4"></i>
                            <p style="font-size:12px">পরিমাণ, হার এবং মেয়াদ দিন</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Existing Loans Interest Analysis --}}
            <div>
                <div class="tbl-card">
                    <div class="tbl-head">
                        <div class="tbl-title">
                            <i class="fas fa-percentage" style="color:var(--yellow)"></i>
                            <span data-bn="বিদ্যমান ঋণের সুদ বিশ্লেষণ" data-en="Active Loans Interest Analysis">বিদ্যমান ঋণের সুদ বিশ্লেষণ</span>
                        </div>
                        <span style="font-size:11px;color:var(--text3)">{{ $loans->count() }} টি ঋণ</span>
                    </div>

                    {{-- Search --}}
                    <div style="padding:10px 14px;border-bottom:1px solid var(--border)">
                        <div class="filter-bar" style="margin-bottom:0">
                            <div class="search-wrap">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchLoans" class="f-input" placeholder="ঋণ বা সদস্য খুঁজুন..." oninput="filterLoans()" style="font-size:12px">
                            </div>
                            <select id="rateFilter" class="f-input f-select" style="min-width:110px;font-size:12px" onchange="filterLoans()">
                                <option value="">সব হার</option>
                                <option value="low">কম (≤8%)</option>
                                <option value="mid">মাঝারি (8-15%)</option>
                                <option value="high">বেশি (>15%)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Desktop Table --}}
                    <div class="tbl-wrap">
                        <table id="loansTable">
                            <thead>
                            <tr>
                                <th>ঋণগ্রহীতা</th>
                                <th>মূলধন</th>
                                <th>হার%</th>
                                <th>মোট সুদ</th>
                                <th>আদায়</th>
                                <th>বাকি সুদ</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($loans as $loan)
                                @php
                                    $totalInterest = $loan->total_payable - $loan->principal_amount;
                                    $paidRatio     = $loan->total_payable > 0 ? $loan->paid_amount / $loan->total_payable : 0;
                                    $paidInterest  = round($totalInterest * $paidRatio, 2);
                                    $pendInterest  = $totalInterest - $paidInterest;
                                @endphp
                                <tr data-name="{{ strtolower($loan->borrower_name) }}"
                                    data-id="{{ strtolower($loan->loan_id) }}"
                                    data-rate="{{ $loan->interest_rate }}">
                                    <td>
                                        <div style="font-weight:600;font-size:12px;color:var(--text)">{{ Str::limit($loan->borrower_name, 18) }}</div>
                                        <div style="font-size:10px;color:var(--text3);font-family:var(--mono)">{{ $loan->loan_id }}</div>
                                    </td>
                                    <td style="font-family:var(--mono);font-size:12px;font-weight:600;color:var(--blue)">৳{{ number_format($loan->principal_amount, 0) }}</td>
                                    <td>
                                <span class="badge {{ $loan->interest_rate <= 8 ? 'badge-green' : ($loan->interest_rate <= 15 ? 'badge-yellow' : 'badge-red') }}">
                                    {{ $loan->interest_rate }}%
                                </span>
                                    </td>
                                    <td style="font-family:var(--mono);font-size:12px;color:var(--yellow)">৳{{ number_format($totalInterest, 0) }}</td>
                                    <td style="font-family:var(--mono);font-size:12px;color:var(--green)">৳{{ number_format($paidInterest, 0) }}</td>
                                    <td>
                                        <div style="font-family:var(--mono);font-size:12px;color:var(--red);font-weight:600">৳{{ number_format($pendInterest, 0) }}</div>
                                        <div class="prog-bar" style="width:60px">
                                            <div class="prog-fill" style="width:{{ round($paidRatio*100) }}%;background:var(--green)"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('backend.loans.show', $loan) }}" class="btn-sm btn-ghost">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fas fa-percentage"></i>
                                            <p>কোনো সক্রিয় ঋণ নেই</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                            @if($loans->count() > 0)
                                <tfoot>
                                <tr>
                                    <td colspan="3" style="color:var(--text3)">মোট</td>
                                    <td style="font-family:var(--mono);color:var(--yellow)">৳{{ number_format($summary['total_interest'], 0) }}</td>
                                    <td style="font-family:var(--mono);color:var(--green)">৳{{ number_format($summary['collected_interest'], 0) }}</td>
                                    <td style="font-family:var(--mono);color:var(--red)">৳{{ number_format($summary['total_interest'] - $summary['collected_interest'], 0) }}</td>
                                    <td></td>
                                </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>

                    {{-- Mobile Cards --}}
                    <div class="mob-card">
                        @forelse($loans as $loan)
                            @php
                                $totalInterest = $loan->total_payable - $loan->principal_amount;
                                $paidRatio = $loan->total_payable > 0 ? $loan->paid_amount / $loan->total_payable : 0;
                                $paidInterest = round($totalInterest * $paidRatio, 2);
                            @endphp
                            <div class="mc-item">
                                <div class="mc-top">
                                    <div>
                                        <div class="mc-name">{{ $loan->borrower_name }}</div>
                                        <div class="mc-id">{{ $loan->loan_id }}</div>
                                    </div>
                                    <span class="badge {{ $loan->interest_rate <= 8 ? 'badge-green' : ($loan->interest_rate <= 15 ? 'badge-yellow' : 'badge-red') }}">
                            {{ $loan->interest_rate }}%
                        </span>
                                </div>
                                <div class="mc-row">
                                    <div class="mc-field">
                                        <div class="mc-fl">মূলধন</div>
                                        <div class="mc-fv" style="color:var(--blue)">৳{{ number_format($loan->principal_amount, 0) }}</div>
                                    </div>
                                    <div class="mc-field">
                                        <div class="mc-fl">মোট সুদ</div>
                                        <div class="mc-fv" style="color:var(--yellow)">৳{{ number_format($totalInterest, 0) }}</div>
                                    </div>
                                    <div class="mc-field">
                                        <div class="mc-fl">আদায়</div>
                                        <div class="mc-fv" style="color:var(--green)">৳{{ number_format($paidInterest, 0) }}</div>
                                    </div>
                                </div>
                                <div style="margin-top:8px">
                                    <div class="prog-bar">
                                        <div class="prog-fill" style="width:{{ round($paidRatio*100) }}%;background:var(--green)"></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state"><i class="fas fa-percentage"></i><p>কোনো সক্রিয় ঋণ নেই</p></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        // ── Calc Type ──
        let calcType = 'flat';
        function setCalcType(type) {
            calcType = type;
            document.getElementById('btnFlat').classList.toggle('active', type === 'flat');
            document.getElementById('btnReducing').classList.toggle('active', type === 'reducing');
            document.getElementById('calcTypeNoteText').textContent = type === 'flat'
                ? 'সরল পদ্ধতিতে পুরো মেয়াদজুড়ে মূল ঋণের উপর সুদ গণনা হয়।'
                : 'ক্রমহ্রাস পদ্ধতিতে প্রতি মাসে বাকি ঋণের উপর সুদ গণনা হয়, ফলে সুদ কম হয়।';
            calcInterest();
        }

        // ── Tab ──
        function showTab(tab) {
            document.getElementById('tabSummary').classList.toggle('show', tab === 'summary');
            document.getElementById('tabSchedule').classList.toggle('show', tab === 'schedule');
            document.getElementById('tabBtnSummary').classList.toggle('active', tab === 'summary');
            document.getElementById('tabBtnSchedule').classList.toggle('active', tab === 'schedule');
        }

        // ── Format ──
        function fmt(n) { return '৳' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
        function fmtD(d) {
            const months = ['জানু','ফেব','মার্চ','এপ্রি','মে','জুন','জুলা','আগ','সেপ','অক্টো','নভে','ডিসে'];
            return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
        }

        // ── Main Calc ──
        function calcInterest() {
            const p = parseFloat(document.getElementById('cPrincipal').value) || 0;
            const r = parseFloat(document.getElementById('cRate').value) || 0;
            const m = parseInt(document.getElementById('cMonths').value) || 0;
            const startVal = document.getElementById('cStartDate').value;

            const box   = document.getElementById('calcResultBox');
            const empty = document.getElementById('calcEmpty');

            if (!p || !m) { box.style.display = 'none'; empty.style.display = ''; return; }
            box.style.display = ''; empty.style.display = 'none';

            let interest, total, monthly, schedule = [];

            if (calcType === 'flat') {
                interest = (p * r * m) / 100;
                total    = p + interest;
                monthly  = total / m;

                // Flat schedule
                const mPrincipal = p / m;
                const mInterest  = interest / m;
                let balance = p;
                for (let i = 1; i <= m; i++) {
                    balance -= mPrincipal;
                    schedule.push({ n: i, principal: mPrincipal, interest: mInterest, installment: monthly, balance: Math.max(0, balance) });
                }
            } else {
                // Reducing balance
                const monthlyRate = r / 100 / 12;
                if (monthlyRate === 0) {
                    monthly = p / m;
                    interest = 0;
                } else {
                    monthly = p * monthlyRate * Math.pow(1 + monthlyRate, m) / (Math.pow(1 + monthlyRate, m) - 1);
                }
                let balance = p;
                interest = 0;
                for (let i = 1; i <= m; i++) {
                    const iAmt = balance * monthlyRate;
                    const pAmt = monthly - iAmt;
                    balance = Math.max(0, balance - pAmt);
                    interest += iAmt;
                    schedule.push({ n: i, principal: pAmt, interest: iAmt, installment: monthly, balance });
                }
                total = p + interest;
            }

            const effectiveRate = m > 0 ? ((interest / p) / (m / 12)) * 100 : 0;

            document.getElementById('rInterest').textContent  = fmt(interest);
            document.getElementById('rTotal').textContent     = fmt(total);
            document.getElementById('rMonthly').textContent   = fmt(monthly);
            document.getElementById('rEffective').textContent = effectiveRate.toFixed(2) + '%';

            // End date
            if (startVal) {
                const end = new Date(startVal);
                end.setMonth(end.getMonth() + m);
                document.getElementById('rEndDate').textContent   = fmtD(end);
                document.getElementById('rEndDateWrap').style.display = '';
            } else {
                document.getElementById('rEndDateWrap').style.display = 'none';
            }

            // Summary tab
            const pRatio = (p / total) * 100;
            document.getElementById('principalBar').style.width = pRatio + '%';
            document.getElementById('summaryRatio').textContent = Math.round(pRatio) + '% মূলধন / ' + Math.round(100 - pRatio) + '% সুদ';
            document.getElementById('sPrincipal').textContent = fmt(p);
            document.getElementById('sInterest').textContent  = fmt(interest);

            // Schedule tab
            const body = document.getElementById('scheduleBody');
            const foot = document.getElementById('scheduleFoot');
            body.innerHTML = '';
            let totP = 0, totI = 0, totInst = 0;
            schedule.forEach((row, idx) => {
                let dateStr = '—';
                if (startVal) {
                    const d = new Date(startVal);
                    d.setMonth(d.getMonth() + idx + 1);
                    dateStr = fmtD(d);
                }
                totP += row.principal; totI += row.interest; totInst += row.installment;
                body.innerHTML += `<tr>
            <td style="color:var(--text3);font-family:var(--mono)">${row.n}</td>
            <td style="font-size:11px;color:var(--text2)">${dateStr}</td>
            <td style="font-family:var(--mono);color:var(--blue)">${fmt(row.principal)}</td>
            <td style="font-family:var(--mono);color:var(--yellow)">${fmt(row.interest)}</td>
            <td style="font-family:var(--mono);font-weight:600">${fmt(row.installment)}</td>
            <td style="font-family:var(--mono);color:var(--text3)">${fmt(row.balance)}</td>
        </tr>`;
            });
            foot.innerHTML = `<tr>
        <td colspan="2" style="color:var(--text3)">মোট</td>
        <td style="font-family:var(--mono);color:var(--blue)">${fmt(totP)}</td>
        <td style="font-family:var(--mono);color:var(--yellow)">${fmt(totI)}</td>
        <td style="font-family:var(--mono);font-weight:700">${fmt(totInst)}</td>
        <td>—</td>
    </tr>`;
        }

        // ── Loan Table Filter ──
        function filterLoans() {
            const s  = document.getElementById('searchLoans').value.toLowerCase();
            const rf = document.getElementById('rateFilter').value;
            document.querySelectorAll('#loansTable tbody tr[data-name]').forEach(r => {
                const nameOk = !s  || r.dataset.name.includes(s) || r.dataset.id.includes(s);
                const rate   = parseFloat(r.dataset.rate) || 0;
                const rateOk = !rf
                    || (rf === 'low'  && rate <= 8)
                    || (rf === 'mid'  && rate > 8 && rate <= 15)
                    || (rf === 'high' && rate > 15);
                r.style.display = nameOk && rateOk ? '' : 'none';
            });
        }

        // ── Init ──
        calcInterest();
    </script>
@endsection
