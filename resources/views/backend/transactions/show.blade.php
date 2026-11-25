@extends('backend.master')

@section('title', 'লেনদেন বিবরণ')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-show.css') }}">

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
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="লেনদেন বিবরণ" data-en="Transaction Details">লেনদেন বিবরণ</h2>
                    <p style="font-size:11px;color:var(--text3);font-family:var(--mono)">
                        {{ $transaction->txn_id }}
                        @if($transaction->receipt_number)
                            &nbsp;·&nbsp;
                            <span style="color:var(--blue)">
            <i class="fas fa-receipt" style="font-size:9px"></i>
            {{ $transaction->receipt_number }}
        </span>
                        @endif
                    </p>

                </div>
            </div>

            {{-- Edit button (top-right) --}}
            <a href="{{ route('backend.transactions.edit', $transaction) }}" class="btn-edit">
                <i class="fas fa-edit" style="font-size:12px"></i>
                <span data-bn="সম্পাদনা করুন" data-en="Edit">সম্পাদনা করুন</span>
            </a>
        </div>

        {{-- TXN Meta summary --}}
        <div class="meta-grid">
            <div class="meta-item">
                <div class="meta-item-label">TXN ID</div>
                <div class="meta-item-val mono" style="font-size:11px">{{ $transaction->txn_id }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-item-label" data-bn="সদস্য" data-en="Member">সদস্য</div>
                <div class="meta-item-val">{{ $transaction->member?->name ?? $transaction->loan?->external_name ?? '—' }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-item-label" data-bn="পরিমাণ" data-en="Amount">পরিমাণ</div>
                <div class="meta-item-val mono">৳{{ number_format($transaction->amount, 0) }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-item-label" data-bn="তারিখ" data-en="Date">তারিখ</div>
                <div class="meta-item-val">{{ $transaction->transaction_date->format('d M Y') }}</div>
            </div>
        </div>

        {{-- Amount + Type highlight --}}
        <div class="section-card">
            <div class="section-body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
                <div>
                    <div style="font-size:10px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px">
                        পরিমাণ
                    </div>
                    <div class="amount-display {{ $transaction->type }}">
                        {{ in_array($transaction->type, ['withdraw']) ? '−' : '+' }}৳{{ number_format($transaction->amount, 0) }}
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px">
                    {{-- Type badge --}}
                    @php
                        $typeLabels = [
                            'deposit'          => ['label' => 'জমা', 'icon' => 'fa-arrow-down'],
                            'withdraw'         => ['label' => 'উত্তোলন', 'icon' => 'fa-arrow-up'],
                            'loan_installment' => ['label' => 'ঋণের কিস্তি', 'icon' => 'fa-credit-card'],
                            'monthly_savings'  => ['label' => 'মাসিক সঞ্চয়', 'icon' => 'fa-piggy-bank'],
                        ];
                        $tInfo = $typeLabels[$transaction->type] ?? ['label' => $transaction->type_label ?? $transaction->type, 'icon' => 'fa-circle'];
                    @endphp
                    <span class="badge badge-{{ $transaction->type }}">
                    <i class="fas {{ $tInfo['icon'] }}" style="font-size:9px"></i>
                    {{ $tInfo['label'] }}
                </span>

                    {{-- Status badge --}}
                    @php
                        $statusMap = [
                            'active'    => ['cls' => 'status-active',    'label' => 'সক্রিয়', 'icon' => 'fa-check-circle'],
                            'cancelled' => ['cls' => 'status-cancelled', 'label' => 'বাতিল', 'icon' => 'fa-times-circle'],
                            'pending'   => ['cls' => 'status-pending',   'label' => 'অপেক্ষমাণ', 'icon' => 'fa-clock'],
                        ];
                        $st = $statusMap[$transaction->status] ?? ['cls' => 'status-active', 'label' => $transaction->status, 'icon' => 'fa-circle'];
                    @endphp
                    <span class="status-badge {{ $st['cls'] }}">
                    <i class="fas {{ $st['icon'] }}" style="font-size:9px"></i>
                    {{ $st['label'] }}
                </span>
                </div>
            </div>
        </div>

        {{-- Member Info --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-user"></i>
                <span data-bn="সদস্যের তথ্য" data-en="Member Information">সদস্যের তথ্য</span>
            </div>
            <div class="section-body">
                <div class="info-row">
                    <span class="info-row-label">সদস্য আইডি</span>
                    <span class="info-row-val mono">{{ $transaction->member?->member_id ?? $transaction->loan?->loan_id ?? '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">নাম</span>
                    <span class="info-row-val">{{ $transaction->member?->name ?? $transaction->loan?->external_name ?? '—' }}</span>
                </div>
                @if($transaction->member?->phone || $transaction->loan?->external_phone)
                    <div class="info-row">
                        <span class="info-row-label">ফোন</span>
                        <span class="info-row-val mono">{{ $transaction->member?->phone ?? $transaction->loan?->external_phone }}</span>
                    </div>
                @endif
                @if($transaction->member)
                    <div class="balance-box" style="margin-top:10px">
                        <i class="fas fa-wallet"></i>
                        <span data-bn="বর্তমান সঞ্চয় ব্যালেন্স:" data-en="Current Savings Balance:">বর্তমান সঞ্চয় ব্যালেন্স:</span>
                        <strong>৳{{ number_format($transaction->member->savings_balance, 0) }}</strong>
                    </div>
                @endif
            </div>
        </div>

        {{-- Transaction Details --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-receipt"></i>
                <span data-bn="লেনদেনের বিস্তারিত" data-en="Transaction Details">লেনদেনের বিস্তারিত</span>
            </div>
            <div class="section-body">
                <div class="info-row">
                    <span class="info-row-label">TXN ID</span>
                    <span class="info-row-val mono" style="font-size:11px">{{ $transaction->txn_id }}</span>
                </div>
                @if($transaction->receipt_number)
                    <div class="info-row">
                        <span class="info-row-label">রশিদ নম্বর</span>
                        <span class="info-row-val">
                        <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;
                                     background:var(--blue-bg);border:1px solid var(--blue-dim);
                                     border-radius:var(--r);font-family:var(--mono);font-size:12px;
                                     color:var(--blue);font-weight:700">
                            <i class="fas fa-receipt" style="font-size:10px"></i>
                            {{ $transaction->receipt_number }}
                        </span>
                      </span>
                    </div>
                @endif
                <div class="info-row">
                    <span class="info-row-label">ধরন</span>
                    <span class="info-row-val">
                    <span class="badge badge-{{ $transaction->type }}">
                        <i class="fas {{ $tInfo['icon'] }}" style="font-size:9px"></i>
                        {{ $tInfo['label'] }}
                    </span>
                </span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">পরিমাণ</span>
                    <span class="info-row-val mono">৳{{ number_format($transaction->amount, 0) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">তারিখ</span>
                    <span class="info-row-val">{{ $transaction->transaction_date->format('d M Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">পেমেন্ট মাধ্যম</span>
                    <span class="info-row-val">
                    @php
                        $pmMap = [
                            'cash'  => '💵 নগদ (Cash)',
                            'bkash' => '📱 bKash',
                            'nagad' => '📱 Nagad',
                            'bank'  => '🏛️ ব্যাংক',
                        ];
                    @endphp
                        {{ $pmMap[$transaction->payment_method] ?? $transaction->payment_method }}
                </span>
                </div>
                @if($transaction->reference)
                    <div class="info-row">
                        <span class="info-row-label">রেফারেন্স</span>
                        <span class="info-row-val mono">{{ $transaction->reference }}</span>
                    </div>
                @endif
                @if($transaction->approved_by && $transaction->approver)
                    <div class="info-row">
                        <span class="info-row-label">অনুমোদন করেছেন</span>
                        <span class="info-row-val">{{ $transaction->approver->name }} · {{ $transaction->approved_at?->format('d M Y, h:i A') }}</span>
                    </div>
                @endif
                <div class="info-row">
                    <span class="info-row-label">স্ট্যাটাস</span>
                    <span class="info-row-val">
                    <span class="status-badge {{ $st['cls'] }}">
                        <i class="fas {{ $st['icon'] }}" style="font-size:9px"></i>
                        {{ $st['label'] }}
                    </span>
                </span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">তৈরির সময়</span>
                    <span class="info-row-val">{{ $transaction->created_at->format('d M Y, h:i A') }}</span>
                </div>
                @if($transaction->updated_at && $transaction->updated_at->ne($transaction->created_at))
                    <div class="info-row">
                        <span class="info-row-label">আপডেট</span>
                        <span class="info-row-val">{{ $transaction->updated_at->format('d M Y, h:i A') }}</span>
                    </div>
                @endif
            </div>
        </div>

        @if($transaction->payment_proof)
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-image"></i>
                    <span>পেমেন্টের প্রমাণ</span>
                </div>
                <div class="section-body">
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->payment_proof) }}" target="_blank" rel="noopener">
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->payment_proof) }}" alt="পেমেন্টের প্রমাণ" style="display:block;max-width:100%;max-height:520px;object-fit:contain;border:1px solid var(--border);border-radius:var(--r)">
                    </a>
                </div>
            </div>
        @endif

        {{-- Note --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-comment-alt"></i>
                <span data-bn="মন্তব্য" data-en="Note">মন্তব্য</span>
            </div>
            <div class="section-body" style="padding-bottom:14px">
                @if($transaction->note)
                    <div class="note-box">{{ $transaction->note }}</div>
                @else
                    <div class="note-box empty">কোনো মন্তব্য নেই।</div>
                @endif
            </div>
        </div>

        {{-- Creator Info --}}
        @if($transaction->creator)
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-user-shield"></i>
                    <span data-bn="পরিচালনাকারী" data-en="Created By">পরিচালনাকারী</span>
                </div>
                <div class="section-body">
                    <div class="info-row" style="border-bottom:none;padding-bottom:0">
                        <span class="info-row-label">তৈরি করেছেন</span>
                        <span class="info-row-val">
                    <span class="creator-chip">
                        <i class="fas fa-user-circle" style="font-size:13px;color:var(--blue)"></i>
                        <strong>{{ $transaction->creator->name }}</strong>
                    </span>
                </span>
                    </div>
                </div>
            </div>
        @endif

        {{-- Action Buttons --}}
        <div class="action-row">
            <a href="{{ route('backend.transactions.index') }}" class="btn-back">
                <i class="fas fa-list" style="font-size:11px"></i>
                <span data-bn="তালিকায় ফিরুন" data-en="Back to List">তালিকায় ফিরুন</span>
            </a>
            <a href="{{ route('backend.transactions.edit', $transaction) }}" class="btn-edit">
                <i class="fas fa-edit" style="font-size:12px"></i>
                <span data-bn="সম্পাদনা করুন" data-en="Edit">সম্পাদনা করুন</span>
            </a>
        </div>

    </div>
@endsection
