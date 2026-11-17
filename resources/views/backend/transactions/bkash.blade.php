@extends('backend.master')

@section('title', 'bKash পেমেন্ট')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-bkash-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 class="page-title" data-bn="bKash পেমেন্ট" data-en="bKash Payment">bKash পেমেন্ট</h2>
                <p class="page-sub" data-bn="বিকাশের মাধ্যমে জমা ও কিস্তি পরিশোধ" data-en="Deposit & installment payment via bKash">বিকাশের মাধ্যমে জমা ও কিস্তি পরিশোধ</p>
            </div>
            <a href="{{ route('backend.transactions.index') }}" class="btn-ghost">
                <i class="fas fa-arrow-left" style="font-size:10px"></i>
                <span data-bn="লেনদেনে ফিরুন" data-en="Back to Transactions">লেনদেনে ফিরুন</span>
            </a>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div style="display:flex;align-items:center;gap:9px;padding:10px 14px;background:rgba(226,19,110,.1);border:1px solid rgba(226,19,110,.25);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:#e2136e">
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
                {{-- bKash Hero --}}
                <div class="bkash-hero">
                    <div class="bkash-logo-wrap">
                        <div class="bkash-logo-icon">b</div>
                        <div>
                            <div class="bkash-logo-text">bKash</div>
                            <div class="bkash-logo-sub">মোবাইল ব্যাংকিং সার্ভিস</div>
                        </div>
                    </div>
                    <div style="font-size:11px;opacity:.8;margin-bottom:8px" data-bn="প্রতিষ্ঠানের bKash নম্বর" data-en="Organization bKash Number">প্রতিষ্ঠানের bKash নম্বর</div>
                    <div class="bkash-number-display">
                        <span class="bkash-number" id="bkashNumber">{{ config('app.bkash_number', '01XXXXXXXXX') }}</span>
                        <button class="bkash-copy-btn" onclick="copyBkash()">
                            <i class="fas fa-copy" id="copyIcon"></i>
                            <span id="copyText">কপি করুন</span>
                        </button>
                    </div>
                </div>

                {{-- Payment Form --}}
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-paper-plane" style="color:#e2136e"></i>
                        <span data-bn="পেমেন্ট রেকর্ড করুন" data-en="Record Payment">পেমেন্ট রেকর্ড করুন</span>
                    </div>
                    <div class="section-body">
                        <div class="notice-box notice-info">
                            <i class="fas fa-info-circle"></i>
                            <span data-bn="সদস্য bKash-এ পেমেন্ট পাঠানোর পর এখানে লেনদেন নম্বর দিয়ে নিশ্চিত করুন।" data-en="After member sends payment via bKash, confirm here with the transaction ID.">সদস্য bKash-এ পেমেন্ট পাঠানোর পর এখানে লেনদেন নম্বর দিয়ে নিশ্চিত করুন।</span>
                        </div>

                        @if($errors->any())
                            <div style="display:flex;gap:9px;padding:10px 12px;background:var(--red-bg);border:1px solid rgba(248,81,73,.2);border-radius:var(--r);margin-bottom:12px">
                                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;margin:0;line-height:1.8">
                                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('backend.transactions.store') }}" id="bkashForm">
                            @csrf
                            <input type="hidden" name="payment_method" value="bkash">
                            <input type="hidden" name="type" id="txnTypeHidden" value="deposit">

                            <div class="f-row">
                                <div class="f-col full">
                                    <label class="f-label">
                                        <span data-bn="পেমেন্টের ধরন" data-en="Payment Type">পেমেন্টের ধরন</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <select name="type" id="txnType" class="f-input f-select" onchange="onTypeChange(this.value)">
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

                            {{-- Amount Preview --}}
                            <div class="amount-preview" id="amountPreview">
                                <span class="amt-lbl" data-bn="পরিমাণ" data-en="Amount">পরিমাণ</span>
                                <span class="amt-val" id="amountDisplay">৳০</span>
                            </div>

                            <div class="f-row">
                                <div class="f-col full">
                                    <label class="f-label">
                                        <span data-bn="bKash ট্রানজেকশন আইডি" data-en="bKash Transaction ID">bKash ট্রানজেকশন আইডি</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <input type="text" name="bkash_txn_id" value="{{ old('bkash_txn_id') }}"
                                           class="f-input" placeholder="যেমন: 8N6B7XXXXXX"
                                           style="font-family:var(--mono);text-transform:uppercase"
                                           oninput="this.value=this.value.toUpperCase()">
                                </div>
                            </div>

                            <div class="f-row">
                                <div class="f-col full">
                                    <label class="f-label">
                                        <span data-bn="প্রেরকের bKash নম্বর" data-en="Sender bKash Number">প্রেরকের bKash নম্বর</span>
                                    </label>
                                    <input type="tel" name="bkash_sender" value="{{ old('bkash_sender') }}"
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

                            <button type="submit" class="btn-bkash" id="submitBtn">
                                <i class="fas fa-check-circle"></i>
                                <span data-bn="bKash পেমেন্ট নিশ্চিত করুন" data-en="Confirm bKash Payment">bKash পেমেন্ট নিশ্চিত করুন</span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- How to Pay Steps --}}
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-list-ol" style="color:#e2136e"></i>
                        <span data-bn="সদস্যকে পেমেন্ট নির্দেশনা" data-en="Payment Instructions for Member">সদস্যকে পেমেন্ট নির্দেশনা</span>
                    </div>
                    <div class="section-body" style="padding-bottom:8px">
                        <ol class="steps-list">
                            <li>
                                <span class="step-num">১</span>
                                <span data-bn="bKash অ্যাপ খুলুন এবং 'Send Money' নির্বাচন করুন" data-en="Open bKash app and select 'Send Money'">bKash অ্যাপ খুলুন এবং <strong>'Send Money'</strong> নির্বাচন করুন</span>
                            </li>
                            <li>
                                <span class="step-num">২</span>
                                <span>প্রতিষ্ঠানের নম্বর <strong id="stepNumber">{{ config('app.bkash_number', '01XXXXXXXXX') }}</strong> দিন</span>
                            </li>
                            <li>
                                <span class="step-num">৩</span>
                                <span data-bn="পরিমাণ দিন এবং রেফারেন্সে সদস্য আইডি লিখুন" data-en="Enter amount and write member ID in reference">পরিমাণ দিন এবং রেফারেন্সে <strong>সদস্য আইডি</strong> লিখুন</span>
                            </li>
                            <li>
                                <span class="step-num">৪</span>
                                <span data-bn="PIN দিয়ে নিশ্চিত করুন এবং ট্রানজেকশন আইডি সংরক্ষণ করুন" data-en="Confirm with PIN and save the transaction ID">PIN দিয়ে নিশ্চিত করুন এবং <strong>ট্রানজেকশন আইডি</strong> সংরক্ষণ করুন</span>
                            </li>
                            <li>
                                <span class="step-num">৫</span>
                                <span data-bn="উপরের ফর্মে ট্রানজেকশন আইডি দিয়ে জমা করুন" data-en="Submit the transaction ID in the form above">উপরের ফর্মে ট্রানজেকশন আইডি দিয়ে জমা করুন</span>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Recent bKash Transactions --}}
            <div>
                <div class="tbl-card">
                    <div class="tbl-head">
                        <div class="tbl-title">
                            <i class="fas fa-history" style="color:#e2136e"></i>
                            <span data-bn="সাম্প্রতিক bKash লেনদেন" data-en="Recent bKash Transactions">সাম্প্রতিক bKash লেনদেন</span>
                        </div>
                        <span style="font-size:11px;color:var(--text3)">সর্বশেষ ৩০টি</span>
                    </div>

                    {{-- Desktop Table --}}
                    <div class="tbl-wrap">
                        <table>
                            <thead>
                            <tr>
                                <th data-bn="তারিখ" data-en="Date">তারিখ</th>
                                <th data-bn="সদস্য" data-en="Member">সদস্য</th>
                                <th data-bn="ধরন" data-en="Type">ধরন</th>
                                <th data-bn="পরিমাণ" data-en="Amount">পরিমাণ</th>
                                <th data-bn="ট্রানজেকশন আইডি" data-en="Txn ID">ট্রানজেকশন আইডি</th>
                                <th data-bn="স্ট্যাটাস" data-en="Status">স্ট্যাটাস</th>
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
                                            <span class="badge badge-pink">কিস্তি</span>
                                        @elseif($txn->type === 'withdrawal')
                                            <span class="badge badge-yellow">উত্তোলন</span>
                                        @else
                                            <span class="badge" style="background:var(--bg3);color:var(--text2);border:1px solid var(--border)">{{ $txn->type }}</span>
                                        @endif
                                    </td>
                                    <td style="font-family:var(--mono);font-size:12px;font-weight:600;color:#e2136e">
                                        ৳{{ number_format($txn->amount, 0) }}
                                    </td>
                                    <td style="font-family:var(--mono);font-size:11px;color:var(--text2)">
                                        {{ $txn->bkash_txn_id ?? '—' }}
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
                                            <p data-bn="কোনো bKash লেনদেন নেই" data-en="No bKash transactions yet">কোনো bKash লেনদেন নেই</p>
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
                                        <div class="mc-fv" style="color:#e2136e">৳{{ number_format($txn->amount, 0) }}</div>
                                    </div>
                                    <div class="mc-field">
                                        <div class="mc-fl">Txn ID</div>
                                        <div class="mc-fv" style="font-family:var(--mono);font-size:11px">{{ $txn->bkash_txn_id ?? '—' }}</div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state"><i class="fas fa-mobile-alt"></i><p>কোনো bKash লেনদেন নেই</p></div>
                        @endforelse
                    </div>

                    @if(isset($recentTransactions) && method_exists($recentTransactions, 'hasPages') && $recentTransactions->hasPages())
                        <div style="padding:10px 14px;border-top:1px solid var(--border);text-align:center">
                            <a href="{{ route('backend.transactions.index') }}?payment_method=bkash" style="font-size:12px;color:var(--blue);text-decoration:none">
                                সব bKash লেনদেন দেখুন <i class="fas fa-arrow-right" style="font-size:10px"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <script>
        // ── Copy bKash number ──
        function copyBkash() {
            const num = document.getElementById('bkashNumber').textContent.trim();
            navigator.clipboard.writeText(num).then(() => {
                document.getElementById('copyText').textContent = 'কপি হয়েছে!';
                document.getElementById('copyIcon').className = 'fas fa-check';
                setTimeout(() => {
                    document.getElementById('copyText').textContent = 'কপি করুন';
                    document.getElementById('copyIcon').className = 'fas fa-copy';
                }, 2000);
            });
        }

        // ── Amount preview ──
        function updateAmountPreview(val) {
            const n = parseFloat(val) || 0;
            const box = document.getElementById('amountPreview');
            const disp = document.getElementById('amountDisplay');
            if (n > 0) {
                disp.textContent = '৳' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                box.classList.add('show');
            } else {
                box.classList.remove('show');
            }
        }

        // ── Type change ──
        function onTypeChange(val) {
            // Can extend to show/hide loan-specific fields
        }

        // ── Init ──
        const initAmt = document.getElementById('amountInput').value;
        if (initAmt) updateAmountPreview(initAmt);
    </script>
@endsection
