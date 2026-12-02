@extends(($memberPortalReceipt ?? false) ? 'member.layouts.app' : 'backend.master')

@section('title', 'লেনদেন রসিদ')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-receipt.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ ($memberPortalReceipt ?? false) ? ($memberReceiptBackUrl ?? route('member.transactions')) : route('backend.transactions.index') }}"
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

        @if(session('success'))
            <div class="section-card no-print" style="padding:12px 14px;color:var(--green);border-color:var(--green);font-size:12px"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        {{-- Admin receipt lookup; member receipts are always owner-scoped. --}}
        @unless($memberPortalReceipt ?? false)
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
                                   value="{{ $transaction?->receipt_number ?? request('receipt_number') }}"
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
        @endunless

        {{-- Receipt Result --}}
        @if((($memberPortalReceipt ?? false) && $transaction) || request()->filled('receipt_number') || request()->filled('transaction_id'))
            @if($transaction)

                {{-- ✅ Found --}}
                <div id="printArea">
                    <div class="receipt-wrap">

                        @php
                            $configuredLogo = \App\Models\Setting::get('logo_main');
                            $receiptLogo = $configuredLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($configuredLogo)
                                ? \Illuminate\Support\Facades\Storage::disk('public')->url($configuredLogo)
                                : asset('assets/logo/society-receipt-logo.jpg');
                        @endphp

                        {{-- Receipt Header --}}
                        <div class="receipt-header">
                            <div class="receipt-brand">
                                <img class="receipt-logo" src="{{ $receiptLogo }}" alt="সমিতির লোগো">
                                <div>
                                    <div class="receipt-org">সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</div>
                                    <div class="receipt-org-sub">ওয়াপাড়া, কাপ্তাই, রাঙামাটি</div>
                                </div>
                            </div>
                            <div class="receipt-title-row">
                                <span class="receipt-title">
                                    <i class="fas {{ $transaction->status === 'pending' ? 'fa-clock' : 'fa-circle-check' }}"></i>
                                    <span>{{ $transaction->status === 'pending' ? 'অনুমোদনের অপেক্ষায়' : 'অফিসিয়াল রসিদ' }}</span>
                                </span>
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
                                            'referral_bonus'   => ['bn' => 'রেফারেন্স বোনাস', 'cls' => 'badge-green'],
                                            'admission_fee'    => ['bn' => 'ভর্তি ফি',      'cls' => 'badge-yellow'],
                                            'loan_penalty'     => ['bn' => 'লোনের জরিমানা', 'cls' => 'badge-red'],
                                            'share_penalty'    => ['bn' => 'শেয়ারের জরিমানা', 'cls' => 'badge-yellow'],
                                        ];
                                        $tl = $typeLabels[$transaction->type] ?? ['bn' => $transaction->type, 'cls' => 'badge-blue'];
                                    @endphp
                                    <span class="badge {{ $tl['cls'] }}">{{ $tl['bn'] }}</span>
                                    <div style="font-size:10px;color:var(--text3);margin-top:4px">
                                        {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                                    </div>
                                </div>
                            </div>

                            @php
                                $receiptLoan = $transaction->loan;
                                $profitAmount = $receiptLoan ? max(0, (float) $receiptLoan->total_payable - (float) $receiptLoan->principal_amount) : null;
                                $memberName = optional($transaction->member)->name_bn
                                    ?: optional($transaction->member)->name
                                    ?: ($receiptLoan?->borrower_type === 'external' ? $receiptLoan?->external_name : null);
                                $methodMap = ['cash' => 'নগদ', 'bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'ব্যাংক'];
                            @endphp

                            @if($receiptLoan)
                                <div class="loan-summary" aria-label="লোনের হিসাব">
                                    <div class="loan-summary-item">
                                        <span>মূল লোন</span>
                                        <strong>৳{{ number_format($receiptLoan->principal_amount, 2) }}</strong>
                                    </div>
                                    <div class="loan-summary-item">
                                        <span>মোট পরিশোধযোগ্য</span>
                                        <strong>৳{{ number_format($receiptLoan->total_payable, 2) }}</strong>
                                    </div>
                                    <div class="loan-summary-item loan-paid">
                                        <span>এ পর্যন্ত জমা</span>
                                        <strong>৳{{ number_format($receiptLoan->paid_amount, 2) }}</strong>
                                    </div>
                                    <div class="loan-summary-item loan-remaining">
                                        <span>এখনো বাকি</span>
                                        <strong>৳{{ number_format($receiptLoan->remaining_amount, 2) }}</strong>
                                    </div>
                                </div>
                            @endif

                            {{-- বিস্তারিত বিবরণ টেবিল (প্রিন্টেও আসবে) --}}
                            <table class="receipt-info-table" aria-label="লেনদেনের বিস্তারিত বিবরণ">
                                <tbody>
                                    <tr>
                                        <th data-bn="সদস্য আইডি" data-en="Member ID">সদস্য আইডি</th>
                                        <td class="mono">{{ optional($transaction->member)->member_id ?? ($receiptLoan?->borrower_type === 'external' ? 'বহিরাগত' : '—') }}</td>
                                    </tr>
                                    <tr>
                                        <th data-bn="সদস্যের নাম" data-en="Member Name">সদস্যের নাম</th>
                                        <td>{{ $memberName ?: '—' }}</td>
                                    </tr>
                                    @if($receiptLoan)
                                        <tr>
                                            <th>লোন নম্বর</th>
                                            <td class="mono">{{ $receiptLoan->loan_id }}</td>
                                        </tr>
                                        @if($receiptLoan->referrer)
                                            <tr>
                                                <th>ঋণগ্রহীতা</th>
                                                <td>{{ $receiptLoan->borrower_type === 'external' ? $receiptLoan->external_name : ($receiptLoan->member?->name_bn ?: $receiptLoan->member?->name) }}</td>
                                            </tr>
                                            <tr>
                                                <th>রেফারেন্স সদস্য</th>
                                                <td>{{ $receiptLoan->referrer->name_bn ?: $receiptLoan->referrer->name }} ({{ $receiptLoan->referrer->member_id }})</td>
                                            </tr>
                                        @endif
                                    @endif
                                    <tr>
                                        <th data-bn="পেমেন্ট মাধ্যম" data-en="Payment Method">পেমেন্ট মাধ্যম</th>
                                        <td>{{ $methodMap[$transaction->payment_method] ?? $transaction->payment_method }}</td>
                                    </tr>
                                    <tr>
                                        <th data-bn="স্ট্যাটাস" data-en="Status">স্ট্যাটাস</th>
                                        <td>
                                            @if($transaction->status === 'paid')
                                                <span class="badge badge-green"><i class="fas fa-check" style="font-size:8px"></i> সম্পন্ন</span>
                                            @elseif($transaction->status === 'pending')
                                                <span class="badge badge-yellow">অপেক্ষমাণ</span>
                                            @else
                                                <span class="badge badge-red">বাতিল</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if($transaction->reference)
                                        <tr>
                                            <th data-bn="রেফারেন্স" data-en="Reference">রেফারেন্স</th>
                                            <td class="mono">{{ $transaction->reference }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th data-bn="লেনদেন ID" data-en="Transaction ID">লেনদেন ID</th>
                                        <td class="mono">{{ $transaction->txn_id ?? '—' }}</td>
                                    </tr>
                                    @if($receiptLoan)
                                        <tr class="highlight">
                                            <th>লাভের পরিমাণ{{ $receiptLoan->referrer ? ' · বোনাস হার' : '' }}</th>
                                            <td class="mono">৳{{ number_format($profitAmount, 2) }}@if($receiptLoan->referrer) · {{ number_format((float) $receiptLoan->referral_bonus_rate, 2) }}%@endif</td>
                                        </tr>
                                        @if($receiptLoan->referrer)
                                            <tr class="highlight">
                                                <th>রেফারেন্স বোনাস</th>
                                                <td class="mono">৳{{ number_format((float) $receiptLoan->referral_bonus_amount, 2) }}</td>
                                            </tr>
                                        @endif
                                    @endif
                                </tbody>
                            </table>

                            <table class="offline-receipt-table">
                                <thead><tr><th>বিবরণ</th><th>তারিখ</th><th>টাকা</th></tr></thead>
                                <tbody><tr>
                                    <td>{{ $tl['bn'] }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                                    <td>৳ {{ number_format($transaction->amount, 2) }}</td>
                                </tr></tbody>
                                <tfoot><tr><th colspan="2">মোট</th><th>৳ {{ number_format($transaction->amount, 2) }}</th></tr></tfoot>
                            </table>

                            @php
                                $receiptAmount = (int) floor((float) $transaction->amount);
                                $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
                                $teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
                                $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
                                $underThousand = function ($n) use (&$underThousand, $ones, $teens, $tens) {
                                    $out = '';
                                    if ($n >= 100) { $out .= $ones[intdiv($n, 100)] . ' Hundred '; $n %= 100; }
                                    if ($n >= 20) { $out .= $tens[intdiv($n, 10)] . ' '; $n %= 10; }
                                    if ($n >= 10) { $out .= $teens[$n - 10] . ' '; $n = 0; }
                                    if ($n > 0) { $out .= $ones[$n] . ' '; }
                                    return trim($out);
                                };
                                $words = '';
                                foreach ([10000000 => 'Crore', 100000 => 'Lakh', 1000 => 'Thousand', 1 => ''] as $unit => $label) {
                                    if ($receiptAmount >= $unit) {
                                        $part = intdiv($receiptAmount, $unit);
                                        $words .= $underThousand($part) . ($label ? ' ' . $label : '') . ' ';
                                        $receiptAmount %= $unit;
                                    }
                                }
                            @endphp
                            <div class="amount-words"><strong>টাকা কথায়:</strong> {{ trim($words) ?: 'Zero' }} Taka Only</div>

                            <div class="receipt-signatures">
                                <span>প্রদানকারীর স্বাক্ষর</span>
                                <span class="collector-signature">
                                    <img src="{{ asset('assets/signatures/collector-signature.png') }}" alt="আদায়কারীর স্বাক্ষর">
                                    আদায়কারীর স্বাক্ষর
                                </span>
                            </div>

                            <hr class="receipt-divider">

                            {{-- Balance After --}}
                            @if($transaction->balance_after !== null && !$transaction->loan)
                                <div class="balance-after">
                                    <i class="fas fa-wallet"></i>
                                    <span>লেনদেনের পর সঞ্চয় ব্যালেন্স:</span>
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
                            @if($transaction->approved_by && $transaction->approver)
                                <div class="approval-stamp">
                                    <i class="fas fa-user-check"></i>
                                    যাচাই ও অনুমোদন করেছেন: <strong>{{ $transaction->approver->name }}</strong>
                                    <span>· {{ $transaction->approved_at?->format('d M Y, h:i A') }}</span>
                                </div>
                            @endif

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
                    <div class="receipt-actions no-print">
                        <a href="{{ ($memberPortalReceipt ?? false) ? ($memberReceiptBackUrl ?? route('member.transactions')) : route('backend.transactions.receipt') }}" class="btn-cancel"
                           onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                           onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                            <i class="fas fa-search" style="font-size:11px;margin-right:5px"></i>
                            <span>{{ ($memberPortalReceipt ?? false) ? ($memberReceiptBackLabel ?? 'লেনদেনের ইতিহাস') : 'নতুন খুঁজুন' }}</span>
                        </a>
                        <button onclick="window.print()" class="btn-search"><i class="fas fa-file-pdf"></i> PDF / প্রিন্ট</button>
                        <button type="button" onclick="saveReceiptImage(event)" class="btn-print"><i class="fas fa-image"></i> ছবি সংরক্ষণ</button>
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

@push('scripts')
<script src="{{ asset('assets/js/html2canvas.min.js') }}"></script>
<script>
    async function saveReceiptImage(event) {
        const button = event.currentTarget;
        button.disabled = true;
        try {
            const canvas = await html2canvas(document.querySelector('.receipt-wrap'), { scale: 2, backgroundColor: '#ffffff', useCORS: true });
            const link = document.createElement('a');
            link.download = 'receipt-{{ $transaction?->receipt_number ?? 'receipt' }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        } catch (error) {
            alert('ছবি তৈরি করা যায়নি। প্রিন্ট অপশন থেকে PDF হিসেবে সংরক্ষণ করুন।');
        } finally {
            button.disabled = false;
        }
    }
</script>
@endpush
