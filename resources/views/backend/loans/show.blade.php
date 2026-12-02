@extends('backend.master')

@section('title', 'ঋণ বিবরণ — ' . ($loan->loan_id ?? '#' . $loan->id))

@section('content')
    <div class="content">

            @php $loansShowCss = public_path('resources/css/pages/backend/backend-loans-show.css'); @endphp
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-loans-show.css') }}?v={{ file_exists($loansShowCss) ? filemtime($loansShowCss) : '1' }}">

        {{-- ═══════════════════════════════════════════════
             PAGE HEADER
        ════════════════════════════════════════════════ --}}
        <div class="page-header">
            <div class="header-left">
                <a href="{{ route('backend.loans.index') }}" class="btn btn-back">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h2 style="font-size:15px;font-weight:700;color:var(--text)">
                            {{ $loan->loan_id ?? 'ঋণ #' . $loan->id }}
                        </h2>
                        @php
                            $st = $loan->status ?? 'pending';
                            $badgeClass = match($st) {
                                'active'   => 'badge-active',
                                'approved' => 'badge-approved',
                                'overdue'  => 'badge-overdue',
                                'rejected' => 'badge-rejected',
                                'closed'   => 'badge-closed',
                                default    => 'badge-pending',
                            };
                            $badgeLabel = match($st) {
                                'active'   => 'সক্রিয়',
                                'approved' => 'অনুমোদিত',
                                'overdue'  => 'মেয়াদোত্তীর্ণ',
                                'rejected' => 'বাতিল',
                                'closed'   => 'পরিশোধিত',
                                default    => 'অপেক্ষমাণ',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                    <i class="fas fa-circle"></i> {{ $badgeLabel }}
                </span>
                    </div>
                    <p style="font-size:11px;color:var(--text3);margin-top:2px">
                        {{ $loan->borrower_type === 'external' ? ($loan->external_name ?? '—') : optional($loan->member)->name ?? '—' }}
                        &nbsp;·&nbsp;
                        <span data-bn="আবেদন:" data-en="Applied:">আবেদন:</span>
                        {{ \Carbon\Carbon::parse($loan->created_at)->format('d M Y') }}
                    </p>
                </div>
            </div>

            <div class="header-actions">
                @if($loan->status === 'pending')
                    <a href="{{ route('backend.loans.edit', $loan->id) }}" class="btn btn-edit">
                        <i class="fas fa-pen" style="font-size:11px"></i>
                        <span data-bn="সম্পাদনা" data-en="Edit">সম্পাদনা</span>
                    </a>
                    <form method="POST" action="{{ route('backend.loans.approve', $loan->id) }}" style="display:inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-approve"
                                onclick="return confirm('এই ঋণ অনুমোদন করবেন?')">
                            <i class="fas fa-check" style="font-size:11px"></i>
                            <span data-bn="অনুমোদন" data-en="Approve">অনুমোদন</span>
                        </button>
                    </form>

                    <button type="button" class="btn btn-reject" onclick="openRejectModal()">
                        <i class="fas fa-times" style="font-size:11px"></i>
                        <span data-bn="প্রত্যাখ্যান" data-en="Reject">প্রত্যাখ্যান</span>
                    </button>
                @elseif(in_array($loan->status, ['active','overdue']))
                    <button type="button" class="btn btn-approve" onclick="openPayModal()">
                        <i class="fas fa-money-bill-wave" style="font-size:11px"></i>
                        <span data-bn="কিস্তি জমা দিন" data-en="Pay Installment">কিস্তি জমা দিন</span>
                    </button>
                    <a href="{{ route('backend.loans.edit', $loan->id) }}" class="btn btn-edit">
                        <i class="fas fa-pen" style="font-size:11px"></i>
                        <span data-bn="সম্পাদনা" data-en="Edit">সম্পাদনা</span>
                    </a>
                @endif
                @if(in_array($loan->status, ['pending','rejected']) && !$loan->disbursementTransaction)
                    <form method="POST" action="{{ route('backend.loans.destroy', $loan->id) }}" style="display:inline" onsubmit="return confirm('এই ঋণটি স্থায়ীভাবে মুছে ফেলবেন?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-reject">
                            <i class="fas fa-trash" style="font-size:11px"></i>
                            <span data-bn="মুছে ফেলুন" data-en="Delete">মুছে ফেলুন</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════
             SUMMARY STAT BOXES
        ════════════════════════════════════════════════ --}}
        @php
            $principal  = $loan->principal_amount ?? 0;
            $totalPay   = $loan->total_payable ?? 0;
            $paid       = $loan->paid_amount ?? 0;
            $remaining  = $loan->remaining_amount ?? $totalPay;
            $paidPct    = $totalPay > 0 ? min(100, round(($paid / $totalPay) * 100)) : 0;
            $progColor  = $paidPct >= 100 ? 'var(--green)' : ($loan->status === 'overdue' ? 'var(--red)' : 'var(--blue)');
        @endphp

        <div class="stat-grid">
            <div class="stat-box">
                <div class="stat-label" data-bn="মূল ঋণ" data-en="Principal">মূল ঋণ</div>
                <div class="stat-value" style="color:var(--text)">৳{{ number_format($principal) }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label" data-bn="মোট পরিশোধযোগ্য" data-en="Total Payable">মোট পরিশোধযোগ্য</div>
                <div class="stat-value" style="color:var(--blue)">৳{{ number_format($totalPay) }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label" data-bn="পরিশোধিত" data-en="Paid">পরিশোধিত</div>
                <div class="stat-value" style="color:var(--green)">৳{{ number_format($paid) }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label" data-bn="বাকি আছে" data-en="Remaining">বাকি আছে</div>
                <div class="stat-value" style="color:{{ $loan->status === 'overdue' ? 'var(--red)' : 'var(--yellow)' }}">৳{{ number_format($remaining) }}</div>
                <div class="stat-sub">{{ $paidPct }}% পরিশোধিত</div>
            </div>
        </div>

        {{-- Repayment Progress --}}
        <div class="section-card">
            <div class="section-body" style="padding-bottom:16px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;flex-wrap:wrap;gap:6px">
                    <span style="font-size:12px;font-weight:700;color:var(--text)" data-bn="পরিশোধের অগ্রগতি" data-en="Repayment Progress">পরিশোধের অগ্রগতি</span>
                    <span style="font-size:12px;font-weight:700;color:{{ $progColor }}">{{ $paidPct }}%</span>
                </div>
                <div class="prog-track">
                    <div class="prog-fill" style="width:{{ $paidPct }}%;background:{{ $progColor }}"></div>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:10px;color:var(--text3);margin-top:6px">
                    <span>৳{{ number_format($paid) }} পরিশোধিত</span>
                    <span>৳{{ number_format($remaining) }} বাকি</span>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════
             TWO-COLUMN INFO SECTIONS
        ════════════════════════════════════════════════ --}}
        <div class="two-col">

            {{-- Borrower Info --}}
            <div class="section-card" style="margin-bottom:0">
                <div class="section-head">
                    <i class="fas fa-user"></i>
                    <span data-bn="ঋণগ্রহীতার তথ্য" data-en="Borrower Info">ঋণগ্রহীতার তথ্য</span>
                </div>
                <div class="section-body">
                    <div class="info-list">
                        @if($loan->borrower_type === 'member' && $loan->member)
                            <div class="info-row">
                                <span class="info-key">সদস্য আইডি</span>
                                <span class="info-val">
                            <a href="{{ route('backend.members.show', $loan->member->id) }}"
                               style="color:var(--blue);text-decoration:none;font-weight:600">
                                {{ $loan->member->member_id }}
                            </a>
                        </span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">নাম</span>
                                <span class="info-val">{{ $loan->member->name }}</span>
                            </div>
                            @if($loan->member->name_bn)
                                <div class="info-row">
                                    <span class="info-key">বাংলা নাম</span>
                                    <span class="info-val">{{ $loan->member->name_bn }}</span>
                                </div>
                            @endif
                            @if($loan->member->phone)
                                <div class="info-row">
                                    <span class="info-key">ফোন</span>
                                    <span class="info-val">{{ $loan->member->phone }}</span>
                                </div>
                            @endif
                            <div class="info-row">
                                <span class="info-key">ধরন</span>
                                <span class="info-val">
                            <span class="badge badge-active" style="font-size:10px;padding:2px 8px">
                                <i class="fas fa-id-card" style="font-size:8px"></i> সদস্য
                            </span>
                        </span>
                            </div>
                        @else
                            <div class="info-row">
                                <span class="info-key">নাম</span>
                                <span class="info-val">{{ $loan->external_name ?? '—' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">ফোন</span>
                                <span class="info-val">{{ $loan->external_phone ?? '—' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">পরিচয়পত্র নম্বর</span>
                                <span class="info-val">{{ $loan->external_nid ?? '—' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">ঠিকানা</span>
                                <span class="info-val">{{ $loan->external_address ?? '—' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">ধরন</span>
                                <span class="info-val">
                            <span class="badge badge-pending" style="font-size:10px;padding:2px 8px">
                                <i class="fas fa-user-alt" style="font-size:8px"></i> বহিরাগত
                            </span>
                        </span>
                            </div>
                        @endif
                        @if($loan->identity_document_path)
                            @php
                                $docExt = strtolower(pathinfo($loan->identity_document_path, PATHINFO_EXTENSION));
                                $docIsImage = in_array($docExt, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
                            @endphp
                            <div class="info-row">
                                <span class="info-key">{{ match($loan->identity_document_type) { 'nid' => 'NID', 'birth_certificate' => 'জন্ম নিবন্ধন', default => 'লোন ডকুমেন্ট' } }}</span>
                                <span class="info-val">
                                    <a class="doc-link" href="{{ route('backend.loans.identity-document', $loan) }}" target="_blank" rel="noopener">
                                        @if($docIsImage)
                                            <img class="doc-thumb" src="{{ route('backend.loans.identity-document', $loan) }}" alt="পরিচয়পত্র / ডকুমেন্ট" loading="lazy">
                                        @endif
                                        <span>ছবি / ডকুমেন্ট দেখুন</span>
                                    </a>
                                </span>
                            </div>
                        @endif
                        @if($loan->identity_document_back_path)
                            @php
                                $docBackExt = strtolower(pathinfo($loan->identity_document_back_path, PATHINFO_EXTENSION));
                                $docBackIsImage = in_array($docBackExt, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
                            @endphp
                            <div class="info-row">
                                <span class="info-key">পরিচয়পত্র (পেছন)</span>
                                <span class="info-val">
                                    <a class="doc-link" href="{{ route('backend.loans.identity-document-back', $loan) }}" target="_blank" rel="noopener">
                                        @if($docBackIsImage)
                                            <img class="doc-thumb" src="{{ route('backend.loans.identity-document-back', $loan) }}" alt="পরিচয়পত্রের পেছনের ছবি" loading="lazy">
                                        @endif
                                        <span>পেছনের ছবি দেখুন</span>
                                    </a>
                                </span>
                            </div>
                        @endif
                        @if($loan->applicant_photo_path)
                            <div class="info-row">
                                <span class="info-key">আবেদনকারীর ছবি</span>
                                <span class="info-val">
                                    <a class="doc-link" href="{{ route('backend.loans.applicant-photo', $loan) }}" target="_blank" rel="noopener">
                                        <img class="doc-thumb doc-thumb-photo" src="{{ route('backend.loans.applicant-photo', $loan) }}" alt="আবেদনকারীর ছবি" loading="lazy">
                                        <span>ছবি দেখুন</span>
                                    </a>
                                </span>
                            </div>
                        @endif
                        @if($loan->requested_disbursement_method)
                            <div class="info-row">
                                <span class="info-key">টাকা গ্রহণের মাধ্যম</span>
                                <span class="info-val">{{ ['bkash' => 'bKash', 'nagad' => 'Nagad', 'bank' => 'Bank'][$loan->requested_disbursement_method] ?? $loan->requested_disbursement_method }} · {{ $loan->requested_disbursement_account }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Loan Details --}}
            <div class="section-card" style="margin-bottom:0">
                <div class="section-head">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span data-bn="ঋণের বিবরণ" data-en="Loan Details">ঋণের বিবরণ</span>
                </div>
                <div class="section-body">
                    <div class="info-list">
                        <div class="info-row">
                            <span class="info-key">মুনাফার হার</span>
                            <span class="info-val">{{ $loan->interest_rate ?? '—' }}% {{ $loan->profit_rate_basis === 'term' ? '(পুরো মেয়াদের)' : '(বার্ষিক)' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">মেয়াদ</span>
                            <span class="info-val">{{ $loan->duration_months ?? '—' }} মাস</span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">মাসিক কিস্তি</span>
                            <span class="info-val" style="color:var(--blue);font-weight:700">
                        ৳{{ number_format($loan->monthly_installment ?? 0) }}
                    </span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">বিতরণের তারিখ</span>
                            <span class="info-val">
                        {{ $loan->disburse_date ? \Carbon\Carbon::parse($loan->disburse_date)->format('d M Y') : '—' }}
                    </span>
                        </div>
                        <div class="info-row">
                            <span class="info-key">শেষ তারিখ</span>
                            <span class="info-val" style="{{ $loan->status === 'overdue' ? 'color:var(--red);font-weight:700' : '' }}">
                        {{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d M Y') : '—' }}
                    </span>
                        </div>
                        @if($loan->purpose)
                            <div class="info-row">
                                <span class="info-key">উদ্দেশ্য</span>
                                <span class="info-val">{{ $loan->purpose }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <div style="height:10px"></div>

        {{-- ═══════════════════════════════════════════════
             GUARANTOR + APPROVAL  (two-col)
        ════════════════════════════════════════════════ --}}
        <div class="two-col">

            {{-- Guarantor --}}
            <div class="section-card" style="margin-bottom:0">
                <div class="section-head">
                    <i class="fas fa-user-shield"></i>
                    <span data-bn="জামানতকারী" data-en="Guarantor">জামানতকারী</span>
                </div>
                <div class="section-body">
                    @if($loan->guarantor_name)
                        <div class="info-list">
                            <div class="info-row">
                                <span class="info-key">নাম</span>
                                <span class="info-val">{{ $loan->guarantor_name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">ফোন</span>
                                <span class="info-val">{{ $loan->guarantor_phone ?? '—' }}</span>
                            </div>
                        </div>
                    @else
                        <div class="empty-state" style="padding:20px">
                            <i class="fas fa-user-slash"></i>
                            <p>কোনো জামানতকারী নেই</p>
                        </div>
                    @endif
                    @if($loan->referrer)
                        <div class="info-row">
                            <span class="info-key">রেফারেন্স সদস্য</span>
                            <span class="info-val">{{ $loan->referrer->name_bn ?: $loan->referrer->name }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Approval Info --}}
            <div class="section-card" style="margin-bottom:0">
                <div class="section-head">
                    <i class="fas fa-clipboard-check"></i>
                    <span data-bn="অনুমোদনের তথ্য" data-en="Approval Info">অনুমোদনের তথ্য</span>
                </div>
                <div class="section-body">
                    <div class="info-list">
                        <div class="info-row">
                            <span class="info-key">অবস্থা</span>
                            <span class="info-val">
                        <span class="badge {{ $badgeClass }}">
                            <i class="fas fa-circle"></i> {{ $badgeLabel }}
                        </span>
                    </span>
                        </div>
                        @if($loan->approved_date)
                            <div class="info-row">
                                <span class="info-key">অনুমোদনের তারিখ</span>
                                <span class="info-val">{{ \Carbon\Carbon::parse($loan->approved_date)->format('d M Y') }}</span>
                            </div>
                        @endif
                        @if($loan->approvedBy)
                            <div class="info-row">
                                <span class="info-key">অনুমোদনকারী</span>
                                <span class="info-val">{{ $loan->approvedBy->name }}</span>
                            </div>
                        @endif
                        @if($loan->penalty_rate)
                            <div class="info-row">
                                <span class="info-key">জরিমানার হার</span>
                                <span class="info-val">{{ $loan->penalty_rate }}% / দিন</span>
                            </div>
                        @endif
                        @if($loan->remarks)
                            <div class="info-row">
                                <span class="info-key">মন্তব্য</span>
                                <span class="info-val" style="color:var(--text2)">{{ $loan->remarks }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <div style="height:10px"></div>


        {{-- ═══════════════════════════════════════════════
     INSTALLMENT SCHEDULE
════════════════════════════════════════════════ --}}
        @if($loan->installments->count() > 0)
            <div class="section-card">
                <div class="section-head" style="justify-content:space-between">
                    <div style="display:flex;align-items:center;gap:8px">
                        <i class="fas fa-calendar-alt"></i>
                        <span data-bn="কিস্তির সময়সূচি" data-en="Installment Schedule">কিস্তির সময়সূচি</span>
                    </div>
                    <span style="font-size:11px;color:var(--text3);font-weight:600">
            মোট {{ $loan->installments->count() }} টি কিস্তি
        </span>
                </div>
                <div class="section-body" style="padding:0">
                    <div class="table-wrap">
                        <table class="inst-table">
                            <thead>
                            <tr>
                                <th data-bn="নং" data-en="No.">নং</th>
                                <th data-bn="শেষ তারিখ" data-en="Due Date">শেষ তারিখ</th>
                                <th data-bn="পরিমাণ" data-en="Amount">পরিমাণ</th>
                                <th data-bn="পরিশোধিত" data-en="Paid">পরিশোধিত</th>
                                <th data-bn="বাকি" data-en="Remaining">বাকি</th>
                                <th data-bn="অবস্থা" data-en="Status">অবস্থা</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($loan->installments as $inst)
                                @php
                                    $iBadge = match($inst->status) {
                                        'paid'    => 'badge-approved',
                                        'partial' => 'badge-pending',
                                        'overdue' => 'badge-overdue',
                                        default   => 'badge-closed',
                                    };
                                    $iLabel = match($inst->status) {
                                        'paid'    => 'পরিশোধিত',
                                        'partial' => 'আংশিক',
                                        'overdue' => 'মেয়াদোত্তীর্ণ',
                                        default   => 'বাকি',
                                    };
                                @endphp
                                <tr>
                                    <td style="font-family:var(--mono);color:var(--text3);font-size:12px">{{ $inst->installment_no }}</td>
                                    <td style="white-space:nowrap;font-size:12px;color:{{ $inst->status === 'overdue' ? 'var(--red)' : 'var(--text2)' }}">
                                        {{ $inst->due_date->format('d M Y') }}
                                    </td>
                                    <td style="font-weight:600;font-family:var(--mono)">৳{{ number_format($inst->amount, 0) }}</td>
                                    <td style="font-family:var(--mono);color:var(--green)">৳{{ number_format($inst->paid_amount, 0) }}</td>
                                    <td style="font-family:var(--mono);color:var(--yellow)">৳{{ number_format($inst->remaining, 0) }}</td>
                                    <td><span class="badge {{ $iBadge }}" style="font-size:10px;padding:2px 7px">{{ $iLabel }}</span></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════
             INSTALLMENT HISTORY
        ════════════════════════════════════════════════ --}}
        <div class="section-card" id="installment-history">
            <div class="section-head" style="justify-content:space-between">
                <div style="display:flex;align-items:center;gap:8px">
                    <i class="fas fa-history"></i>
                    <span data-bn="কিস্তির ইতিহাস" data-en="Installment History">কিস্তির ইতিহাস</span>
                </div>
                <span style="font-size:11px;color:var(--text3);font-weight:600" data-bn="মোট {{ $transactions->count() }} টি লেনদেন" data-en="{{ $transactions->count() }} total transactions">
                    মোট {{ $transactions->count() }} টি লেনদেন
           </span>
            </div>
            <div class="section-body" style="padding:0">
                @if($transactions->count() > 0)
                    <div class="table-wrap">
                        <table class="inst-table">
                            <thead>
                            <tr>
                                <th data-bn="তারিখ" data-en="Date">তারিখ</th>
                                <th data-bn="পরিমাণ" data-en="Amount">পরিমাণ</th>
                                <th data-bn="পদ্ধতি" data-en="Method">পদ্ধতি</th>
                                <th data-bn="অবস্থা" data-en="Status">অবস্থা</th>
                                <th data-bn="নোট" data-en="Note">নোট</th>
                                <th data-bn="রসিদ" data-en="Receipt">রসিদ</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($transactions as $txn)
                                <tr>
                                    <td style="white-space:nowrap;color:var(--text3);font-size:12px">
                                        {{ \Carbon\Carbon::parse($txn->transaction_date)->format('d M Y') }}
                                    </td>
                                    <td style="font-weight:700;font-family:var(--mono);color:var(--green)">
                                        ৳{{ number_format($txn->amount) }}
                                    </td>
                                    <td style="font-size:12px;color:var(--text2)">
                                        {{ $txn->payment_method ?? '—' }}
                                    </td>
                                    <td>
                                        @php
                                            $txSt = $txn->status ?? 'paid';
                                            $txBadge = match($txSt) {
                                                'paid'    => 'badge-approved',
                                                'partial' => 'badge-pending',
                                                'late'    => 'badge-overdue',
                                                default   => 'badge-closed',
                                            };
                                            $txLabel = match($txSt) {
                                                'paid'    => 'পরিশোধিত',
                                                'partial' => 'আংশিক',
                                                'late'    => 'দেরি',
                                                default   => $txSt,
                                            };
                                            $txLabelEn = match($txSt) {
                                                'paid' => 'Paid',
                                                'partial' => 'Partial',
                                                'late' => 'Late',
                                                default => ucfirst($txSt),
                                            };
                                        @endphp
                                        <span class="badge {{ $txBadge }}" style="font-size:10px;padding:2px 7px" data-bn="{{ $txLabel }}" data-en="{{ $txLabelEn }}">{{ $txLabel }}</span>
                                    </td>
                                    <td style="font-size:12px;color:var(--text3);max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                        {{ $txn->type === 'loan_disburse' ? 'লোন বিতরণ' : ($txn->note ?? '—') }}
                                    </td>
                                    <td>
                                        @if($txn->receipt_number)
                                            <a href="{{ route('backend.transactions.receipt', ['receipt_number' => $txn->receipt_number]) }}" class="btn-sm btn-view" title="রসিদ দেখুন" data-title-bn="রসিদ দেখুন" data-title-en="View receipt" aria-label="রসিদ দেখুন">
                                                <i class="fas fa-receipt"></i>
                                            </a>
                                        @else
                                            <span style="color:var(--text3)">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-receipt"></i>
                        <p data-bn="এখনো কোনো কিস্তি পরিশোধ হয়নি" data-en="No installments paid yet">এখনো কোনো কিস্তি পরিশোধ হয়নি</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════
             TIMELINE / ACTIVITY
        ════════════════════════════════════════════════ --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-stream"></i>
                <span data-bn="কার্যক্রমের সারসংক্ষেপ" data-en="Activity Timeline">কার্যক্রমের সারসংক্ষেপ</span>
            </div>
            <div class="section-body">
                <div class="timeline">
                    {{-- Application --}}
                    <div class="tl-item">
                        <div class="tl-dot" style="background:var(--blue-bg);color:var(--blue)">
                            <i class="fas fa-file-alt" style="font-size:11px"></i>
                        </div>
                        <div class="tl-body">
                            <div class="tl-title">ঋণ আবেদন জমা দেওয়া হয়েছে</div>
                            <div class="tl-meta">{{ \Carbon\Carbon::parse($loan->created_at)->format('d M Y, h:i A') }}</div>
                        </div>
                    </div>

                    @if($loan->approved_date)
                        <div class="tl-item">
                            <div class="tl-dot" style="background:var(--green-bg);color:var(--green)">
                                <i class="fas fa-check" style="font-size:11px"></i>
                            </div>
                            <div class="tl-body">
                                <div class="tl-title">ঋণ অনুমোদিত ও বিতরণ হয়েছে</div>
                                <div class="tl-meta">
                                    {{ \Carbon\Carbon::parse($loan->approved_date)->format('d M Y') }}
                                    @if($loan->approvedBy) · {{ $loan->approvedBy->name }}@endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($loan->status === 'rejected')
                        <div class="tl-item">
                            <div class="tl-dot" style="background:var(--red-bg);color:var(--red)">
                                <i class="fas fa-times" style="font-size:11px"></i>
                            </div>
                            <div class="tl-body">
                                <div class="tl-title">ঋণ আবেদন প্রত্যাখ্যান করা হয়েছে</div>
                                @if($loan->remarks)
                                    <div class="tl-meta">কারণ: {{ $loan->remarks }}</div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($loan->status === 'closed')
                        <div class="tl-item">
                            <div class="tl-dot" style="background:var(--green-bg);color:var(--green)">
                                <i class="fas fa-flag-checkered" style="font-size:11px"></i>
                            </div>
                            <div class="tl-body">
                                <div class="tl-title">ঋণ সম্পূর্ণ পরিশোধিত হয়েছে</div>
                                <div class="tl-meta">মোট পরিশোধ: ৳{{ number_format($paid) }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════
             REJECT MODAL
        ════════════════════════════════════════════════ --}}
        @if($loan->status === 'pending')
            <div class="modal-overlay" id="rejectModal">
                <div class="modal-box">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
                        <div>
                            <div class="modal-title">ঋণ প্রত্যাখ্যান করুন</div>
                            <div class="modal-sub" style="margin-bottom:0">প্রত্যাখ্যানের কারণ উল্লেখ করুন। এটি রেকর্ডে সংরক্ষিত হবে।</div>
                        </div>
                        <button type="button" onclick="closeRejectModal()"
                                style="background:none;border:none;color:var(--text3);font-size:18px;cursor:pointer;padding:4px;line-height:1">
                            &times;
                        </button>
                    </div>
                    <form method="POST" action="{{ route('backend.loans.reject', $loan->id) }}">
                        @csrf
                        <textarea name="remarks" rows="4" required
                                  class="modal-textarea"
                                  placeholder="যেমন: অপর্যাপ্ত জামানত, ভুল তথ্য..."></textarea>
                        <div class="modal-actions">
                            <button type="button" onclick="closeRejectModal()"
                                    class="btn btn-edit">বাতিল</button>
                            <button type="submit" class="btn btn-reject">
                                <i class="fas fa-times" style="font-size:11px"></i> প্রত্যাখ্যান নিশ্চিত করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════
             PAYMENT MODAL
        ════════════════════════════════════════════════ --}}
        @if(in_array($loan->status, ['active','overdue']))
            <div class="modal-overlay" id="payModal">
                <div class="modal-box">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
                        <div>
                            <div class="modal-title">কিস্তি জমা নিন</div>
                            <div class="modal-sub" style="margin-bottom:0">বর্তমান বাকি আছে: <strong>৳{{ number_format($remaining) }}</strong></div>
                        </div>
                        <button type="button" onclick="closePayModal()"
                                style="background:none;border:none;color:var(--text3);font-size:18px;cursor:pointer;padding:4px;line-height:1">
                            &times;
                        </button>
                    </div>
                    <form method="POST" action="{{ route('backend.loans.pay') }}">
                        @csrf
                        <input type="hidden" name="loan_id" value="{{ $loan->id }}">
                        <input type="hidden" name="collection_type" value="loan_repayment">

                        <label style="font-size:12px;font-weight:600;color:var(--text2);display:block;margin-bottom:5px">পরিমাণ (৳) <span style="color:var(--red)">*</span></label>
                        <input type="number" name="amount" step="0.01" min="1" max="{{ $remaining }}" required
                               class="modal-textarea" style="margin-bottom:10px" placeholder="যেমন: {{ number_format($loan->monthly_installment ?? 0) }}">

                        <label style="font-size:12px;font-weight:600;color:var(--text2);display:block;margin-bottom:5px">তারিখ <span style="color:var(--red)">*</span></label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required
                               class="modal-textarea" style="margin-bottom:10px">

                        <label style="font-size:12px;font-weight:600;color:var(--text2);display:block;margin-bottom:5px">পদ্ধতি <span style="color:var(--red)">*</span></label>
                        <select name="payment_method" required class="modal-textarea" style="margin-bottom:0">
                            <option value="cash">নগদ</option>
                            <option value="bkash">বিকাশ</option>
                            <option value="bank">ব্যাংক</option>
                            <option value="other">অন্যান্য</option>
                        </select>

                        <div class="modal-actions">
                            <button type="button" onclick="closePayModal()" class="btn btn-edit">বাতিল</button>
                            <button type="submit" class="btn btn-approve">
                                <i class="fas fa-check" style="font-size:11px"></i> জমা নিশ্চিত করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Image viewer --}}
        <div class="modal-overlay img-viewer-overlay" id="imgViewer">
            <div class="img-viewer">
                <button type="button" class="img-viewer-close" aria-label="বন্ধ করুন" onclick="closeImgViewer()">
                    <i class="fas fa-times"></i>
                </button>
                <img id="imgViewerImg" src="" alt="">
                <a class="img-viewer-open" id="imgViewerLink" href="#" target="_blank" rel="noopener">মূল ফাইল নতুন ট্যাবে খুলুন</a>
            </div>
        </div>

    </div>

    <script>
        function openPayModal() {
            document.getElementById('payModal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closePayModal() {
            const el = document.getElementById('payModal');
            if (!el) return;
            el.classList.remove('open');
            document.body.style.overflow = '';
        }
        document.getElementById('payModal')?.addEventListener('click', function(e){
            if (e.target === this) closePayModal();
        });
        function openRejectModal() {

            document.getElementById('rejectModal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeRejectModal() {
            const el = document.getElementById('rejectModal');
            if (!el) return;
            el.classList.remove('open');
            document.body.style.overflow = '';
        }
        // Close on overlay click
        document.getElementById('rejectModal')?.addEventListener('click', function(e){
            if (e.target === this) closeRejectModal();
        });
        // Image viewer
        function openImgViewer(src, alt) {
            const modal = document.getElementById('imgViewer');
            if (!modal) return;
            const img = document.getElementById('imgViewerImg');
            img.src = src;
            img.alt = alt || '';
            document.getElementById('imgViewerLink').href = src;
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeImgViewer() {
            const modal = document.getElementById('imgViewer');
            if (!modal) return;
            modal.classList.remove('open');
            document.getElementById('imgViewerImg').src = '';
            document.body.style.overflow = '';
        }
        document.getElementById('imgViewer')?.addEventListener('click', function(e){
            if (e.target === this) closeImgViewer();
        });
        document.querySelectorAll('.doc-link').forEach(function(link){
            link.addEventListener('click', function(e){
                const thumb = link.querySelector('img');
                if (!thumb) return;
                e.preventDefault();
                openImgViewer(link.getAttribute('href'), thumb.alt);
            });
        });
        // Close on Escape
        document.addEventListener('keydown', function(e){
            if (e.key === 'Escape') { closeRejectModal(); closePayModal(); closeImgViewer(); }
        });
    </script>

@endsection
