@extends('backend.master')

@section('title', 'লেনদেন রসিদ')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-receipt-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.transactions.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="লেনদেন রসিদ" data-en="Transaction Receipt">লেনদেন রসিদ</h2>
                    <p style="font-size:11px;color:var(--text3)" data-bn="রসিদ নম্বর দিয়ে লেনদেন খুঁজুন" data-en="Search transaction by receipt number">রসিদ নম্বর দিয়ে লেনদেন খুঁজুন</p>
                </div>
            </div>
            @if($transaction)
                <button onclick="window.print()" class="btn-print no-print">
                    <i class="fas fa-print" style="font-size:12px"></i>
                    <span data-bn="প্রিন্ট করুন" data-en="Print">প্রিন্ট করুন</span>
                </button>
            @endif
        </div>

        {{-- Search Form --}}
        <div class="section-card no-print">
            <div class="section-head">
                <i class="fas fa-search"></i>
                <span data-bn="রসিদ খুঁজুন" data-en="Search Receipt">রসিদ খুঁজুন</span>
            </div>
            <div class="section-body">
                <form method="GET" action="{{ route('backend.transactions.receipt') }}">
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col" style="flex:2;min-width:200px">
                            <label class="f-label">
                                <span data-bn="রসিদ নম্বর" data-en="Receipt Number">রসিদ নম্বর</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="text" name="receipt_number"
                                   value="{{ request('receipt_number') }}"
                                   class="f-input"
                                   placeholder="যেমন: RCP-20240601-0001"
                                   style="font-family:var(--mono);text-transform:uppercase"
                                   oninput="this.value=this.value.toUpperCase()"
                                   autofocus>
                        </div>
                        <div class="f-col" style="flex:0;min-width:auto;display:flex;align-items:flex-end">
                            <button type="submit" class="btn-search" style="width:100%">
                                <i class="fas fa-search" style="font-size:12px"></i>
                                <span data-bn="খুঁজুন" data-en="Search">খুঁজুন</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Receipt Result --}}
        @if(request()->filled('receipt_number'))
            @if($transaction)

                {{-- ✅ Found --}}
                <div id="printArea">
                    <div class="receipt-wrap">

                        {{-- Receipt Header --}}
                        <div class="receipt-header">
                            <div class="receipt-org">{{ config('app.name', 'সমিতি ব্যবস্থাপনা') }}</div>
                            <div class="receipt-org-sub" data-bn="লেনদেন রসিদ" data-en="Transaction Receipt">লেনদেন রসিদ</div>
                            <div class="receipt-title-row">
                                <span class="receipt-title" data-bn="অফিসিয়াল রসিদ" data-en="Official Receipt">অফিসিয়াল রসিদ</span>
                                <span class="receipt-number">{{ $transaction->receipt_number }}</span>
                            </div>
                        </div>

                        {{-- Receipt Body --}}
                        <div class="receipt-body">

                            {{-- Amount --}}
                            <div class="amount-strip">
                                <div>
                                    <div class="amount-lbl" data-bn="পরিমাণ" data-en="Amount">পরিমাণ</div>
                                    <div class="amount-val">৳{{ number_format($transaction->amount, 2) }}</div>
                                </div>
                                <div style="text-align:right">
                                    @php
                                        $typeLabels = [
                                            'deposit'          => ['bn' => 'জমা',          'cls' => 'badge-green'],
                                            'withdraw'         => ['bn' => 'উত্তোলন',      'cls' => 'badge-red'],
                                            'loan_installment' => ['bn' => 'ঋণ কিস্তি',    'cls' => 'badge-purple'],
                                            'monthly_savings'  => ['bn' => 'মাসিক সঞ্চয়', 'cls' => 'badge-teal'],
                                            'loan_disburse'    => ['bn' => 'ঋণ বিতরণ',     'cls' => 'badge-blue'],
                                            'admission_fee'    => ['bn' => 'ভর্তি ফি',      'cls' => 'badge-yellow'],
                                        ];
                                        $tl = $typeLabels[$transaction->type] ?? ['bn' => $transaction->type, 'cls' => 'badge-blue'];
                                    @endphp
                                    <span class="badge {{ $tl['cls'] }}">{{ $tl['bn'] }}</span>
                                    <div style="font-size:10px;color:var(--text3);margin-top:4px">
                                        {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                                    </div>
                                </div>
                            </div>

                            {{-- Detail Grid --}}
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <div class="dl" data-bn="সদস্য আইডি" data-en="Member ID">সদস্য আইডি</div>
                                    <div class="dv mono">{{ optional($transaction->member)->member_id ?? '—' }}</div>
                                </div>
                                <div class="detail-item">
                                    <div class="dl" data-bn="সদস্যের নাম" data-en="Member Name">সদস্যের নাম</div>
                                    <div class="dv">{{ optional($transaction->member)->name ?? '—' }}</div>
                                </div>
                                <div class="detail-item">
                                    <div class="dl" data-bn="পেমেন্ট মাধ্যম" data-en="Payment Method">পেমেন্ট মাধ্যম</div>
                                    <div class="dv">
                                        @php
                                            $methodMap = ['cash' => 'নগদ', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'ব্যাংক'];
                                        @endphp
                                        {{ $methodMap[$transaction->payment_method] ?? $transaction->payment_method }}
                                    </div>
                                </div>
                                <div class="detail-item">
                                    <div class="dl" data-bn="স্ট্যাটাস" data-en="Status">স্ট্যাটাস</div>
                                    <div class="dv">
                                        @if($transaction->status === 'paid')
                                            <span class="badge badge-green"><i class="fas fa-check" style="font-size:8px"></i> সম্পন্ন</span>
                                        @elseif($transaction->status === 'pending')
                                            <span class="badge badge-yellow">অপেক্ষমাণ</span>
                                        @else
                                            <span class="badge badge-red">বাতিল</span>
                                        @endif
                                    </div>
                                </div>
                                @if($transaction->reference)
                                    <div class="detail-item">
                                        <div class="dl" data-bn="রেফারেন্স" data-en="Reference">রেফারেন্স</div>
                                        <div class="dv mono">{{ $transaction->reference }}</div>
                                    </div>
                                @endif
                                <div class="detail-item">
                                    <div class="dl" data-bn="লেনদেন ID" data-en="Transaction ID">লেনদেন ID</div>
                                    <div class="dv mono" style="font-size:11px">{{ $transaction->txn_id ?? '—' }}</div>
                                </div>
                            </div>

                            <hr class="receipt-divider">

                            {{-- Balance After --}}
                            @if($transaction->balance_after !== null)
                                <div class="balance-after">
                                    <i class="fas fa-wallet"></i>
                                    <span data-bn="লেনদেনের পর সঞ্চয় ব্যালেন্স:" data-en="Savings balance after transaction:">লেনদেনের পর সঞ্চয় ব্যালেন্স:</span>
                                    <strong>৳{{ number_format($transaction->balance_after, 2) }}</strong>
                                </div>
                            @endif

                            {{-- Note --}}
                            @if($transaction->note)
                                <div class="note-box">
                                    <div class="nl" data-bn="মন্তব্য" data-en="Note">মন্তব্য</div>
                                    {{ $transaction->note }}
                                </div>
                            @endif

                            {{-- Created by --}}
                            <div style="display:flex;align-items:center;justify-content:space-between;font-size:11px;color:var(--text3);flex-wrap:wrap;gap:6px">
                                <span>
                                    <i class="fas fa-user-check" style="margin-right:4px"></i>
                                    {{ optional($transaction->creator)->name ?? 'System' }}
                                    <span data-bn="কর্তৃক রেকর্ড করা হয়েছে" data-en="recorded this transaction">কর্তৃক রেকর্ড করা হয়েছে</span>
                                </span>
                                <span>
                                    <i class="fas fa-clock" style="margin-right:4px"></i>
                                    {{ $transaction->created_at ? $transaction->created_at->format('d M Y, h:i A') : '—' }}
                                </span>
                            </div>

                        </div>

                        {{-- Receipt Footer --}}
                        <div class="receipt-footer">
                            <span class="receipt-footer-text">
                                <i class="fas fa-shield-alt" style="margin-right:4px"></i>
                                <span data-bn="এটি একটি সিস্টেম-জেনারেটেড রসিদ" data-en="This is a system-generated receipt">এটি একটি সিস্টেম-জেনারেটেড রসিদ</span>
                            </span>
                            <span class="receipt-footer-text receipt-number" style="font-family:var(--mono)">
                                {{ $transaction->receipt_number }}
                            </span>
                        </div>

                    </div>

                    {{-- Action row (no print) --}}
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:10px;margin-top:12px" class="no-print">
                        <a href="{{ route('backend.transactions.receipt') }}" class="btn-cancel"
                           onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                           onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                            <i class="fas fa-search" style="font-size:11px;margin-right:5px"></i>
                            <span data-bn="নতুন খুঁজুন" data-en="Search Again">নতুন খুঁজুন</span>
                        </a>
                        <button onclick="window.print()" class="btn-search">
                            <i class="fas fa-print" style="font-size:12px"></i>
                            <span data-bn="প্রিন্ট করুন" data-en="Print">প্রিন্ট করুন</span>
                        </button>
                    </div>
                </div>

            @else

                {{-- ❌ Not found --}}
                <div class="section-card">
                    <div class="section-body">
                        <div class="empty-receipt">
                            <i class="fas fa-receipt"></i>
                            <h3 data-bn="রসিদ পাওয়া যায়নি" data-en="Receipt Not Found">রসিদ পাওয়া যায়নি</h3>
                            <p>
                                <strong style="font-family:var(--mono)">{{ request('receipt_number') }}</strong>
                                <span data-bn="নম্বরে কোনো লেনদেন পাওয়া যায়নি।" data-en="— no transaction found with this number."> নম্বরে কোনো লেনদেন পাওয়া যায়নি।</span>
                            </p>
                            <p style="margin-top:6px;font-size:11px" data-bn="রসিদ নম্বর সঠিকভাবে লিখুন এবং আবার চেষ্টা করুন।" data-en="Please check the receipt number and try again.">রসিদ নম্বর সঠিকভাবে লিখুন এবং আবার চেষ্টা করুন।</p>
                        </div>
                    </div>
                </div>

            @endif

        @else

            {{-- Initial state — no search yet --}}
            <div class="section-card">
                <div class="section-body">
                    <div class="empty-receipt">
                        <i class="fas fa-search" style="font-size:30px"></i>
                        <h3 data-bn="রসিদ নম্বর লিখুন" data-en="Enter Receipt Number">রসিদ নম্বর লিখুন</h3>
                        <p data-bn="উপরের বক্সে রসিদ নম্বর দিয়ে লেনদেন খুঁজুন এবং প্রিন্ট করুন।" data-en="Enter a receipt number above to find and print the transaction.">উপরের বক্সে রসিদ নম্বর দিয়ে লেনদেন খুঁজুন এবং প্রিন্ট করুন।</p>
                    </div>
                </div>
            </div>

        @endif
    </div>
@endsection
