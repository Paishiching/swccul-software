@extends('backend.master')

@section('title', 'Nagad পেমেন্ট')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-nagad-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 class="page-title" data-bn="Nagad পেমেন্ট" data-en="Nagad Payment">Nagad পেমেন্ট</h2>
                <p class="page-sub" data-bn="নগদের মাধ্যমে জমা ও কিস্তি পরিশোধ" data-en="Deposit & installment payment via Nagad">নগদের মাধ্যমে জমা ও কিস্তি পরিশোধ</p>
            </div>
            <a href="{{ route('backend.transactions.index') }}" class="btn-ghost">
                <i class="fas fa-arrow-left" style="font-size:10px"></i>
                <span data-bn="লেনদেনে ফিরুন" data-en="Back to Transactions">লেনদেনে ফিরুন</span>
            </a>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div style="display:flex;align-items:center;gap:9px;padding:10px 14px;background:rgba(242,101,34,.1);border:1px solid rgba(242,101,34,.25);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:#f26522">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="display:flex;align-items:center;gap:9px;padding:10px 14px;background:var(--red-bg);border:1px solid rgba(248,81,73,.25);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:var(--red)">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="two-col">

            {{-- LEFT: Payment Form --}}
            <div>
                {{-- Nagad Hero --}}
                <div class="nagad-hero">
                    <div class="nagad-logo-wrap">
                        <div class="nagad-logo-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div>
                            <div class="nagad-logo-text">Nagad</div>
                            <div class="nagad-logo-sub">ডিজিটাল ফিনান্সিয়াল সার্ভিস</div>
                        </div>
                    </div>
                    <div style="font-size:11px;opacity:.8;margin-bottom:8px">প্রতিষ্ঠানের Nagad নম্বর</div>
                    <div class="nagad-number-display">
                        <span class="nagad-number" id="nagadNumber">{{ config('app.nagad_number', '01XXXXXXXXX') }}</span>
                        <button class="nagad-copy-btn" onclick="copyNagad()">
                            <i class="fas fa-copy" id="copyIcon"></i>
                            <span id="copyText">কপি করুন</span>
                        </button>
                    </div>
                    <div class="charge-strip">
                        <div class="charge-item">
                            <div class="charge-val">১.৫%</div>
                            <div class="charge-lbl">SEND MONEY চার্জ</div>
                        </div>
                        <div class="charge-item">
                            <div class="charge-val">১.০%</div>
                            <div class="charge-lbl">CASH OUT চার্জ</div>
                        </div>
                        <div class="charge-item">
                            <div class="charge-val">বিনামূল্যে</div>
                            <div class="charge-lbl">ADD MONEY</div>
                        </div>
                    </div>
                </div>

                {{-- Payment Form --}}
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-paper-plane" style="color:#f26522"></i>
                        <span data-bn="পেমেন্ট রেকর্ড করুন" data-en="Record Payment">পেমেন্ট রেকর্ড করুন</span>
                    </div>
                    <div class="section-body">
                        <div class="notice-box notice-info">
                            <i class="fas fa-info-circle"></i>
                            <span data-bn="সদস্য Nagad-এ পেমেন্ট পাঠানোর পর এখানে ট্রানজেকশন আইডি দিয়ে নিশ্চিত করুন।" data-en="After member sends payment via Nagad, confirm here with the transaction ID.">সদস্য Nagad-এ পেমেন্ট পাঠানোর পর এখানে ট্রানজেকশন আইডি দিয়ে নিশ্চিত করুন।</span>
                        </div>

                        @if($errors->any())
                            <div style="display:flex;gap:9px;padding:10px 12px;background:var(--red-bg);border:1px solid rgba(248,81,73,.2);border-radius:var(--r);margin-bottom:12px">
                                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;margin:0;line-height:1.8">
                                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('backend.transactions.store') }}" id="nagadForm">
                            @csrf
                            <input type="hidden" name="payment_method" value="nagad">

                            <div class="f-row">
                                <div class="f-col full">
                                    <label class="f-label">
                                        <span data-bn="পেমেন্টের ধরন" data-en="Payment Type">পেমেন্টের ধরন</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <select name="type" class="f-input f-select">
                                        <option value="deposit">জমা (Deposit)</option>
                                        <option value="loan_installment">ঋণ কিস্তি (Loan Installment)</option>
                                        <option value="withdrawal">উত্তোলন (Withdrawal)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="f-row">
                                <div class="f-col full">
                                    <label class="f-label">
                                        <span data-bn="সদস্য নির্বাচন করুন" data-en="Select Member">সদস্য নির্বাচন করুন</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <select name="member_id" class="f-input f-select" required>
                                        <option value="">-- সদস্য বেছে নিন --</option>
                                        @foreach($members as $m)
                                            <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>
                                                {{ $m->member_id }} — {{ $m->name }}
                                                @if($m->name_bn)({{ $m->name_bn }})@endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="f-row">
                                <div class="f-col">
                                    <label class="f-label">
                                        <span data-bn="পরিমাণ (৳)" data-en="Amount (৳)">পরিমাণ (৳)</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <input type="number" name="amount" id="amountInput"
                                           value="{{ old('amount') }}"
                                           min="1" step="1" required
                                           class="f-input" placeholder="যেমন: 500"
                                           oninput="updateAmountPreview(this.value)">
                                </div>
                                <div class="f-col">
                                    <label class="f-label">
                                        <span data-bn="তারিখ" data-en="Date">তারিখ</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <input type="date" name="transaction_date" required
                                           value="{{ old('transaction_date', now()->toDateString()) }}"
                                           class="f-input">
                                </div>
                            </div>

                            {{-- Amount Preview with charge calc --}}
                            <div class="amount-preview" id="amountPreview">
                                <div>
                                    <div class="amt-lbl">পরিমাণ</div>
                                    <div class="amt-val" id="amountDisplay">৳০</div>
                                </div>
                                <div class="charge-calc">
                                    Nagad চার্জ (১.৫%): <span id="chargeDisplay">৳০</span><br>
                                    <span style="color:var(--text)">সর্বমোট: <strong id="totalDisplay">৳০</strong></span>
                                </div>
                            </div>

                            <div class="f-row">
                                <div class="f-col full">
                                    <label class="f-label">
                                        <span data-bn="Nagad ট্রানজেকশন আইডি" data-en="Nagad Transaction ID">Nagad ট্রানজেকশন আইডি</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <input type="text" name="nagad_txn_id" value="{{ old('nagad_txn_id') }}"
                                           class="f-input" placeholder="যেমন: MGXXXXXXXXXXXXX"
                                           style="font-family:var(--mono);text-transform:uppercase"
                                           oninput="this.value=this.value.toUpperCase()">
                                </div>
                            </div>

                            <div class="f-row">
                                <div class="f-col full">
                                    <label class="f-label">
                                        <span data-bn="প্রেরকের Nagad নম্বর" data-en="Sender Nagad Number">প্রেরকের Nagad নম্বর</span>
                                    </label>
                                    <input type="tel" name="nagad_sender" value="{{ old('nagad_sender') }}"
                                           class="f-input" placeholder="01X-XXXXXXXX"
                                           inputmode="numeric">
                                </div>
                            </div>

                            <div class="f-row" style="margin-bottom:14px">
                                <div class="f-col full">
                                    <label class="f-label" data-bn="মন্তব্য" data-en="Note">মন্তব্য</label>
                                    <input type="text" name="note" value="{{ old('note') }}"
                                           class="f-input" placeholder="ঐচ্ছিক মন্তব্য...">
                                </div>
                            </div>

                            <button type="submit" class="btn-nagad">
                                <i class="fas fa-check-circle"></i>
                                <span data-bn="Nagad পেমেন্ট নিশ্চিত করুন" data-en="Confirm Nagad Payment">Nagad পেমেন্ট নিশ্চিত করুন</span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- bKash vs Nagad Comparison --}}
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-balance-scale" style="color:#f26522"></i>
                        <span data-bn="Nagad বনাম bKash" data-en="Nagad vs bKash">Nagad বনাম bKash</span>
                    </div>
                    <div class="section-body">
                        <div class="compare-strip">
                            <div class="compare-card nagad">
                                <div class="compare-title nagad">Nagad</div>
                                <div class="compare-val">
                                    Send Money: ১.৫%<br>
                                    Cash Out: ১.০%<br>
                                    Add Money: বিনামূল্যে
                                </div>
                            </div>
                            <div class="compare-card bkash">
                                <div class="compare-title bkash">bKash</div>
                                <div class="compare-val">
                                    Send Money: ১.৮৫%<br>
                                    Cash Out: ১.৮৫%<br>
                                    Add Money: বিনামূল্যে
                                </div>
                            </div>
                        </div>
                        <div style="font-size:11px;color:var(--text3);text-align:center">* চার্জ পরিবর্তনযোগ্য, আপডেটের জন্য অফিসিয়াল ওয়েবসাইট দেখুন</div>
                    </div>
                </div>

                {{-- Steps --}}
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-list-ol" style="color:#f26522"></i>
                        <span data-bn="সদস্যকে পেমেন্ট নির্দেশনা" data-en="Payment Instructions for Member">সদস্যকে পেমেন্ট নির্দেশনা</span>
                    </div>
                    <div class="section-body" style="padding-bottom:8px">
                        <ol class="steps-list">
                            <li>
                                <span class="step-num">১</span>
                                <span>Nagad অ্যাপ বা *167# ডায়াল করুন এবং <strong>'Send Money'</strong> নির্বাচন করুন</span>
                            </li>
                            <li>
                                <span class="step-num">২</span>
                                <span>প্রতিষ্ঠানের নম্বর <strong id="stepNumber">{{ config('app.nagad_number', '01XXXXXXXXX') }}</strong> দিন</span>
                            </li>
                            <li>
                                <span class="step-num">৩</span>
                                <span>পরিমাণ দিন। রেফারেন্সে <strong>সদস্য আইডি</strong> উল্লেখ করুন</span>
                            </li>
                            <li>
                                <span class="step-num">৪</span>
                                <span>PIN দিয়ে নিশ্চিত করুন এবং <strong>ট্রানজেকশন আইডি</strong> (MG দিয়ে শুরু) সংরক্ষণ করুন</span>
                            </li>
                            <li>
                                <span class="step-num">৫</span>
                                <span>উপরের ফর্মে ট্রানজেকশন আইডি দিয়ে জমা করুন</span>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Recent Nagad Transactions --}}
            <div>
                <div class="tbl-card">
                    <div class="tbl-head">
                        <div class="tbl-title">
                            <i class="fas fa-history" style="color:#f26522"></i>
                            <span data-bn="সাম্প্রতিক Nagad লেনদেন" data-en="Recent Nagad Transactions">সাম্প্রতিক Nagad লেনদেন</span>
                        </div>
                        <span style="font-size:11px;color:var(--text3)">সর্বশেষ ৩০টি</span>
                    </div>

                    {{-- Desktop Table --}}
                    <div class="tbl-wrap">
                        <table>
                            <thead>
                            <tr>
                                <th>তারিখ</th>
                                <th>সদস্য</th>
                                <th>ধরন</th>
                                <th>পরিমাণ</th>
                                <th>ট্রানজেকশন আইডি</th>
                                <th>স্ট্যাটাস</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($recentTransactions as $txn)
                                <tr>
                                    <td style="font-size:11px;color:var(--text2);white-space:nowrap">
                                        {{ \Carbon\Carbon::parse($txn->transaction_date)->format('d M Y') }}
                                    </td>
                                    <td>
                                        <div style="font-weight:600;font-size:12px">{{ optional($txn->member)->name ?? '—' }}</div>
                                        <div style="font-size:10px;color:var(--text3);font-family:var(--mono)">{{ optional($txn->member)->member_id ?? '' }}</div>
                                    </td>
                                    <td>
                                        @if($txn->type === 'deposit')
                                            <span class="badge badge-green">জমা</span>
                                        @elseif($txn->type === 'loan_installment')
                                            <span class="badge badge-orange">কিস্তি</span>
                                        @elseif($txn->type === 'withdrawal')
                                            <span class="badge badge-yellow">উত্তোলন</span>
                                        @else
                                            <span class="badge badge-gray">{{ $txn->type }}</span>
                                        @endif
                                    </td>
                                    <td style="font-family:var(--mono);font-size:12px;font-weight:600;color:#f26522">
                                        ৳{{ number_format($txn->amount, 0) }}
                                    </td>
                                    <td style="font-family:var(--mono);font-size:11px;color:var(--text2)">
                                        {{ $txn->nagad_txn_id ?? '—' }}
                                    </td>
                                    <td>
                                        @if($txn->status === 'paid')
                                            <span class="badge badge-green"><i class="fas fa-check" style="font-size:8px"></i> সম্পন্ন</span>
                                        @elseif($txn->status === 'pending')
                                            <span class="badge badge-yellow">অপেক্ষমাণ</span>
                                        @else
                                            <span class="badge badge-red">বাতিল</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class="fas fa-mobile-alt"></i>
                                            <p>কোনো Nagad লেনদেন নেই</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile Cards --}}
                    <div class="mob-card">
                        @forelse($recentTransactions as $txn)
                            <div class="mc-item">
                                <div class="mc-top">
                                    <div>
                                        <div class="mc-name">{{ optional($txn->member)->name ?? '—' }}</div>
                                        <div class="mc-id">{{ optional($txn->member)->member_id ?? '' }}</div>
                                    </div>
                                    @if($txn->status === 'paid')
                                        <span class="badge badge-green">সম্পন্ন</span>
                                    @else
                                        <span class="badge badge-yellow">অপেক্ষমাণ</span>
                                    @endif
                                </div>
                                <div class="mc-row">
                                    <div class="mc-field">
                                        <div class="mc-fl">তারিখ</div>
                                        <div class="mc-fv">{{ \Carbon\Carbon::parse($txn->transaction_date)->format('d M Y') }}</div>
                                    </div>
                                    <div class="mc-field">
                                        <div class="mc-fl">পরিমাণ</div>
                                        <div class="mc-fv" style="color:#f26522">৳{{ number_format($txn->amount, 0) }}</div>
                                    </div>
                                    <div class="mc-field">
                                        <div class="mc-fl">Txn ID</div>
                                        <div class="mc-fv" style="font-family:var(--mono);font-size:11px">{{ $txn->nagad_txn_id ?? '—' }}</div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state"><i class="fas fa-mobile-alt"></i><p>কোনো Nagad লেনদেন নেই</p></div>
                        @endforelse
                    </div>

                    @if(isset($recentTransactions) && method_exists($recentTransactions, 'hasPages') && $recentTransactions->hasPages())
                        <div style="padding:10px 14px;border-top:1px solid var(--border);text-align:center">
                            <a href="{{ route('backend.transactions.index') }}?payment_method=nagad" style="font-size:12px;color:var(--blue);text-decoration:none">
                                সব Nagad লেনদেন দেখুন <i class="fas fa-arrow-right" style="font-size:10px"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <script>
        // ── Copy Nagad number ──
        function copyNagad() {
            const num = document.getElementById('nagadNumber').textContent.trim();
            navigator.clipboard.writeText(num).then(() => {
                document.getElementById('copyText').textContent = 'কপি হয়েছে!';
                document.getElementById('copyIcon').className = 'fas fa-check';
                setTimeout(() => {
                    document.getElementById('copyText').textContent = 'কপি করুন';
                    document.getElementById('copyIcon').className = 'fas fa-copy';
                }, 2000);
            });
        }

        // ── Amount preview with charge calc ──
        function updateAmountPreview(val) {
            const n = parseFloat(val) || 0;
            const box = document.getElementById('amountPreview');
            if (n > 0) {
                const charge = n * 0.015;
                const total  = n + charge;
                const fmt = v => '৳' + Math.round(v).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                document.getElementById('amountDisplay').textContent  = fmt(n);
                document.getElementById('chargeDisplay').textContent  = fmt(charge);
                document.getElementById('totalDisplay').textContent   = fmt(total);
                box.classList.add('show');
            } else {
                box.classList.remove('show');
            }
        }

        // ── Init ──
        const initAmt = document.getElementById('amountInput').value;
        if (initAmt) updateAmountPreview(initAmt);
    </script>
@endsection
