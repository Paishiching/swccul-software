@extends('backend.master')

@section('title', 'QR কোড পেমেন্ট')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-qr-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 class="page-title" data-bn="QR কোড পেমেন্ট" data-en="QR Code Payment">QR কোড পেমেন্ট</h2>
                <p class="page-sub" data-bn="যেকোনো মোবাইল ব্যাংকিং অ্যাপ দিয়ে স্ক্যান করে পেমেন্ট করুন" data-en="Scan with any mobile banking app to pay">যেকোনো মোবাইল ব্যাংকিং অ্যাপ দিয়ে স্ক্যান করে পেমেন্ট করুন</p>
            </div>
            <a href="{{ route('backend.transactions.index') }}" class="btn-ghost">
                <i class="fas fa-arrow-left" style="font-size:10px"></i>
                <span data-bn="লেনদেনে ফিরুন" data-en="Back to Transactions">লেনদেনে ফিরুন</span>
            </a>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div style="display:flex;align-items:center;gap:9px;padding:10px 14px;background:rgba(26,86,219,.1);border:1px solid rgba(26,86,219,.25);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:#1a56db">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="display:flex;align-items:center;gap:9px;padding:10px 14px;background:var(--red-bg);border:1px solid rgba(248,81,73,.25);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:var(--red)">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="two-col">

            {{-- LEFT: QR Display + Form --}}
            <div>

                {{-- QR Hero --}}
                <div class="qr-hero">
                    <div class="qr-logo-wrap">
                        <div class="qr-logo-icon">
                            {{-- QR Icon SVG --}}
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="3" width="7" height="7" rx="1" stroke="#1a56db" stroke-width="2"/>
                                <rect x="5" y="5" width="3" height="3" fill="#1a56db"/>
                                <rect x="14" y="3" width="7" height="7" rx="1" stroke="#1a56db" stroke-width="2"/>
                                <rect x="16" y="5" width="3" height="3" fill="#1a56db"/>
                                <rect x="3" y="14" width="7" height="7" rx="1" stroke="#1a56db" stroke-width="2"/>
                                <rect x="5" y="16" width="3" height="3" fill="#1a56db"/>
                                <path d="M14 14h2v2h-2zM18 14h3v2h-3zM14 18h2v3h-2zM18 18h1v1h-1zM20 20h1v1h-1z" fill="#1a56db"/>
                            </svg>
                        </div>
                        <div>
                            <div class="qr-logo-text">QR পেমেন্ট</div>
                            <div class="qr-logo-sub">স্ক্যান করে তাৎক্ষণিক পেমেন্ট</div>
                        </div>
                    </div>

                    <div class="qr-display-wrap">
                        <div class="qr-code-box">
                            @if(config('app.qr_code_url'))
                                <img src="{{ config('app.qr_code_url') }}" alt="QR Code">
                            @else
                                {{-- Placeholder QR pattern --}}
                                <div class="qr-code-placeholder">
                                    <svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="2" y="2" width="22" height="22" rx="2" fill="none" stroke="#1a56db" stroke-width="2"/>
                                        <rect x="7" y="7" width="12" height="12" fill="#1a56db"/>
                                        <rect x="36" y="2" width="22" height="22" rx="2" fill="none" stroke="#1a56db" stroke-width="2"/>
                                        <rect x="41" y="7" width="12" height="12" fill="#1a56db"/>
                                        <rect x="2" y="36" width="22" height="22" rx="2" fill="none" stroke="#1a56db" stroke-width="2"/>
                                        <rect x="7" y="41" width="12" height="12" fill="#1a56db"/>
                                        <rect x="28" y="28" width="4" height="4" fill="#1a56db"/>
                                        <rect x="34" y="28" width="4" height="4" fill="#1a56db"/>
                                        <rect x="40" y="28" width="4" height="4" fill="#1a56db"/>
                                        <rect x="28" y="34" width="4" height="4" fill="#1a56db"/>
                                        <rect x="34" y="40" width="4" height="4" fill="#1a56db"/>
                                        <rect x="40" y="34" width="4" height="4" fill="#1a56db"/>
                                        <rect x="46" y="34" width="4" height="4" fill="#1a56db"/>
                                        <rect x="46" y="40" width="4" height="4" fill="#1a56db"/>
                                        <rect x="52" y="28" width="4" height="4" fill="#1a56db"/>
                                        <rect x="28" y="46" width="4" height="4" fill="#1a56db"/>
                                        <rect x="34" y="52" width="4" height="4" fill="#1a56db"/>
                                        <rect x="46" y="52" width="4" height="4" fill="#1a56db"/>
                                        <rect x="52" y="46" width="4" height="4" fill="#1a56db"/>
                                        <rect x="52" y="52" width="4" height="4" fill="#1a56db"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="qr-info">
                            <div class="qr-info-label" data-bn="মার্চেন্ট আইডি" data-en="Merchant ID">মার্চেন্ট আইডি</div>
                            <div class="qr-info-id">{{ config('app.qr_merchant_id', 'MERCHANT-XXXXXX') }}</div>
                        </div>
                        @if(config('app.qr_code_url'))
                            <a href="{{ config('app.qr_code_url') }}" download="qr-code.png" class="qr-download-btn">
                                <i class="fas fa-download"></i>
                                <span>ডাউনলোড</span>
                            </a>
                        @endif
                    </div>

                    <div style="margin-top:10px">
                        <div style="font-size:10px;opacity:.7;margin-bottom:6px" data-bn="সমর্থিত অ্যাপ" data-en="Supported Apps">সমর্থিত অ্যাপ</div>
                        <div class="app-chips">
                            <span class="app-chip chip-bkash"><i class="fas fa-circle" style="font-size:6px"></i> bKash</span>
                            <span class="app-chip chip-nagad"><i class="fas fa-circle" style="font-size:6px"></i> Nagad</span>
                            <span class="app-chip chip-rocket"><i class="fas fa-circle" style="font-size:6px"></i> Rocket</span>
                            <span class="app-chip chip-upay"><i class="fas fa-circle" style="font-size:6px"></i> Upay</span>
                        </div>
                    </div>
                </div>

                {{-- Payment Form --}}
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-paper-plane" style="color:#1a56db"></i>
                        <span data-bn="পেমেন্ট রেকর্ড করুন" data-en="Record Payment">পেমেন্ট রেকর্ড করুন</span>
                    </div>
                    <div class="section-body">
                        <div class="notice-box notice-info">
                            <i class="fas fa-info-circle"></i>
                            <span data-bn="সদস্য QR স্ক্যান করে পেমেন্ট পাঠানোর পর এখানে ট্রানজেকশন আইডি দিয়ে নিশ্চিত করুন।" data-en="After member pays via QR scan, confirm here with the transaction ID.">সদস্য QR স্ক্যান করে পেমেন্ট পাঠানোর পর এখানে ট্রানজেকশন আইডি দিয়ে নিশ্চিত করুন।</span>
                        </div>

                        @if($errors->any())
                            <div style="display:flex;gap:9px;padding:10px 12px;background:var(--red-bg);border:1px solid rgba(248,81,73,.2);border-radius:var(--r);margin-bottom:12px">
                                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;margin:0;line-height:1.8">
                                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('backend.transactions.store') }}" id="qrForm">
                            @csrf
                            <input type="hidden" name="payment_method" value="bank">

                            <div class="f-row">
                                <div class="f-col full">
                                    <label class="f-label">
                                        <span data-bn="পেমেন্টের ধরন" data-en="Payment Type">পেমেন্টের ধরন</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <select name="type" class="f-input f-select" required>
                                        <option value="deposit" {{ old('type') === 'deposit' ? 'selected' : '' }}>জমা (Deposit)</option>
                                        <option value="loan_installment" {{ old('type') === 'loan_installment' ? 'selected' : '' }}>ঋণ কিস্তি (Loan Installment)</option>
                                        <option value="withdraw" {{ old('type') === 'withdraw' ? 'selected' : '' }}>উত্তোলন (Withdrawal)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="f-row">
                                <div class="f-col full">
                                    <label class="f-label">
                                        <span data-bn="অ্যাপ নির্বাচন করুন" data-en="Select App">অ্যাপ নির্বাচন করুন</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <select name="qr_app" id="qrApp" class="f-input f-select" required>
                                        <option value="">-- অ্যাপ বেছে নিন --</option>
                                        <option value="bkash" {{ old('qr_app') === 'bkash' ? 'selected' : '' }}>bKash</option>
                                        <option value="nagad" {{ old('qr_app') === 'nagad' ? 'selected' : '' }}>Nagad</option>
                                        <option value="rocket" {{ old('qr_app') === 'rocket' ? 'selected' : '' }}>Rocket (Dutch-Bangla)</option>
                                        <option value="upay" {{ old('qr_app') === 'upay' ? 'selected' : '' }}>Upay</option>
                                        <option value="other" {{ old('qr_app') === 'other' ? 'selected' : '' }}>অন্যান্য</option>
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
                                                @if(isset($m->name_bn) && $m->name_bn)({{ $m->name_bn }})@endif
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
                                        <span data-bn="ট্রানজেকশন আইডি" data-en="Transaction ID">ট্রানজেকশন আইডি</span>
                                        <span class="req"> *</span>
                                    </label>
                                    <input type="text" name="reference"
                                           value="{{ old('reference') }}"
                                           class="f-input"
                                           placeholder="যেমন: TXN123456789"
                                           style="font-family:var(--mono);text-transform:uppercase"
                                           oninput="this.value=this.value.toUpperCase()">
                                </div>
                            </div>

                            <div class="f-row" style="margin-bottom:14px">
                                <div class="f-col full">
                                    <label class="f-label" data-bn="মন্তব্য" data-en="Note">মন্তব্য</label>
                                    <input type="text" name="note" value="{{ old('note') }}"
                                           class="f-input" placeholder="ঐচ্ছিক মন্তব্য...">
                                </div>
                            </div>

                            <button type="submit" class="btn-qr" id="submitBtn">
                                <i class="fas fa-qrcode"></i>
                                <span data-bn="QR পেমেন্ট নিশ্চিত করুন" data-en="Confirm QR Payment">QR পেমেন্ট নিশ্চিত করুন</span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- How to Pay Steps --}}
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-list-ol" style="color:#1a56db"></i>
                        <span data-bn="সদস্যকে পেমেন্ট নির্দেশনা" data-en="Payment Instructions for Member">সদস্যকে পেমেন্ট নির্দেশনা</span>
                    </div>
                    <div class="section-body" style="padding-bottom:8px">
                        <ol class="steps-list">
                            <li>
                                <span class="step-num">১</span>
                                <span data-bn="মোবাইল ব্যাংকিং অ্যাপ খুলুন (bKash / Nagad / Rocket)" data-en="Open your mobile banking app (bKash / Nagad / Rocket)">মোবাইল ব্যাংকিং অ্যাপ খুলুন <strong>(bKash / Nagad / Rocket)</strong></span>
                            </li>
                            <li>
                                <span class="step-num">২</span>
                                <span data-bn="'QR স্ক্যান' বা 'Pay' অপশন নির্বাচন করুন" data-en="Select 'QR Scan' or 'Pay' option"><strong>'QR স্ক্যান'</strong> বা <strong>'Pay'</strong> অপশন নির্বাচন করুন</span>
                            </li>
                            <li>
                                <span class="step-num">৩</span>
                                <span data-bn="উপরের QR কোড স্ক্যান করুন" data-en="Scan the QR code above">উপরের <strong>QR কোড</strong> স্ক্যান করুন</span>
                            </li>
                            <li>
                                <span class="step-num">৪</span>
                                <span data-bn="পরিমাণ দিন এবং রেফারেন্সে সদস্য আইডি লিখুন" data-en="Enter amount and write member ID in reference">পরিমাণ দিন এবং রেফারেন্সে <strong>সদস্য আইডি</strong> লিখুন</span>
                            </li>
                            <li>
                                <span class="step-num">৫</span>
                                <span data-bn="PIN দিয়ে নিশ্চিত করুন এবং ট্রানজেকশন আইডি সংরক্ষণ করুন" data-en="Confirm with PIN and save the transaction ID">PIN দিয়ে নিশ্চিত করুন এবং <strong>ট্রানজেকশন আইডি</strong> সংরক্ষণ করুন</span>
                            </li>
                            <li>
                                <span class="step-num">৬</span>
                                <span data-bn="উপরের ফর্মে ট্রানজেকশন আইডি দিয়ে জমা করুন" data-en="Submit the transaction ID in the form above">উপরের ফর্মে ট্রানজেকশন আইডি দিয়ে জমা করুন</span>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Recent QR Transactions --}}
            <div>
                <div class="tbl-card">
                    <div class="tbl-head">
                        <div class="tbl-title">
                            <i class="fas fa-history" style="color:#1a56db"></i>
                            <span data-bn="সাম্প্রতিক QR লেনদেন" data-en="Recent QR Transactions">সাম্প্রতিক QR লেনদেন</span>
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
                                <th data-bn="অ্যাপ" data-en="App">অ্যাপ</th>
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
                                            <span class="badge badge-blue">কিস্তি</span>
                                        @elseif($txn->type === 'withdraw')
                                            <span class="badge badge-yellow">উত্তোলন</span>
                                        @else
                                            <span class="badge" style="background:var(--bg3);color:var(--text2);border:1px solid var(--border)">{{ $txn->type }}</span>
                                        @endif
                                    </td>
                                    <td style="font-family:var(--mono);font-size:12px;font-weight:600;color:#1a56db">
                                        ৳{{ number_format($txn->amount, 0) }}
                                    </td>
                                    <td>
                                        @php $app = $txn->reference ?? null; @endphp
                                        @if($app === 'bkash')
                                            <span class="method-badge method-bkash">bKash</span>
                                        @elseif($app === 'nagad')
                                            <span class="method-badge method-nagad">Nagad</span>
                                        @elseif($app === 'rocket')
                                            <span class="method-badge method-rocket">Rocket</span>
                                        @else
                                            <span class="method-badge method-other">QR</span>
                                        @endif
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
                                            <i class="fas fa-qrcode"></i>
                                            <p data-bn="কোনো QR লেনদেন নেই" data-en="No QR transactions yet">কোনো QR লেনদেন নেই</p>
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
                                        <div class="mc-fv" style="color:#1a56db">৳{{ number_format($txn->amount, 0) }}</div>
                                    </div>
                                    <div class="mc-field">
                                        <div class="mc-fl">অ্যাপ</div>
                                        <div class="mc-fv" style="font-size:11px">{{ strtoupper($txn->reference ?? 'QR') }}</div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state"><i class="fas fa-qrcode"></i><p>কোনো QR লেনদেন নেই</p></div>
                        @endforelse
                    </div>

                    @if(isset($recentTransactions) && method_exists($recentTransactions, 'hasPages') && $recentTransactions->hasPages())
                        <div style="padding:10px 14px;border-top:1px solid var(--border);text-align:center">
                            <a href="{{ route('backend.transactions.index') }}?payment_method=bank" style="font-size:12px;color:var(--blue);text-decoration:none">
                                সব QR লেনদেন দেখুন <i class="fas fa-arrow-right" style="font-size:10px"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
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

        // ── Init ──
        const initAmt = document.getElementById('amountInput').value;
        if (initAmt) updateAmountPreview(initAmt);
    </script>
@endsection
