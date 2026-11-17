@extends('backend.master')

@section('title', 'লভ্যাংশ প্রিভিউ')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-profit-distributions-preview-blade-.css') }}">

        <div class="page-header">
            <a href="{{ route('backend.profit-distributions.create') }}"
               style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap">
                <i class="fas fa-arrow-left" style="font-size:11px"></i>
                <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
            </a>
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)">{{ $form['year'] }} সালের লভ্যাংশ প্রিভিউ</h2>
                <p style="font-size:11px;color:var(--text3)" data-bn="এখনো কিছু সেভ হয়নি — নিচে দেখে অনুমোদন করুন" data-en="Nothing saved yet — review and approve below">এখনো কিছু সেভ হয়নি — নিচে দেখে অনুমোদন করুন</p>
            </div>
        </div>

        {{-- Summary --}}
        <div class="summary-grid">
            <div class="sum-card">
                <div class="sum-icon blue"><i class="fas fa-percentage"></i></div>
                <div>
                    <div class="sum-label" data-bn="লভ্যাংশ / বোনাস হার" data-en="Profit / Bonus Rate">লভ্যাংশ / বোনাস হার</div>
                    <div class="sum-val">{{ number_format($form['profit_rate'],1) }}% + {{ number_format($form['bonus_rate'],1) }}%</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon green"><i class="fas fa-coins"></i></div>
                <div>
                    <div class="sum-label" data-bn="মোট বিতরণযোগ্য" data-en="Total Distributable">মোট বিতরণযোগ্য</div>
                    <div class="sum-val">৳{{ number_format($preview['total'], 0) }}</div>
                </div>
            </div>
            <div class="sum-card">
                <div class="sum-icon orange"><i class="fas fa-users"></i></div>
                <div>
                    <div class="sum-label" data-bn="উপকৃত সদস্য" data-en="Members Benefiting">উপকৃত সদস্য</div>
                    <div class="sum-val">{{ count($preview['items']) }}</div>
                </div>
            </div>
        </div>

        <div class="warn-note">
            <i class="fas fa-exclamation-triangle"></i>
            <span data-bn="'অনুমোদন করুন' চাপলে প্রতিটি সদস্যের ব্যালেন্সে লভ্যাংশ যোগ হয়ে যাবে এবং এটি আর ফেরানো যাবে না।"
                  data-en="Clicking 'Approve' will add profit to each member's balance and this cannot be undone.">
            'অনুমোদন করুন' চাপলে প্রতিটি সদস্যের ব্যালেন্সে লভ্যাংশ যোগ হয়ে যাবে এবং এটি আর ফেরানো যাবে না।
        </span>
        </div>
        {{-- Approve Form (নিচের পুরো টেবিল সহ একই ফর্মের ভেতরে — এডিট করা ভ্যালু যাতে submit হয়) --}}
        <form method="POST" action="{{ route('backend.profit-distributions.approve') }}"
              onsubmit="return confirm('আপনি কি নিশ্চিত? এটি সম্পন্ন হলে ফেরানো যাবে না।')">
            @csrf
            <input type="hidden" name="year" value="{{ $form['year'] }}">
            <input type="hidden" name="rate_mode" value="{{ $form['rate_mode'] }}">
            <input type="hidden" name="profit_rate" value="{{ $form['profit_rate'] }}">
            <input type="hidden" name="bonus_rate" value="{{ $form['bonus_rate'] }}">
            <input type="hidden" name="bonus_min_months" value="{{ $form['bonus_min_months'] }}">
            <input type="hidden" name="period_type" value="{{ $form['period_type'] }}">
            <input type="hidden" name="month" value="{{ $form['month'] }}">
            <input type="hidden" name="tenure_base_rate" value="{{ $form['tenure_base_rate'] ?? '' }}">
            <input type="hidden" name="tenure_milestone_months" value="{{ $form['tenure_milestone_months'] ?? '' }}">
            <input type="hidden" name="tenure_milestone_rate" value="{{ $form['tenure_milestone_rate'] ?? '' }}">
            <input type="hidden" name="tenure_increment_rate" value="{{ $form['tenure_increment_rate'] ?? '' }}">

            <div class="action-row">

                <a href="{{ route('backend.profit-distributions.create') }}" class="btn-cancel">
                    <span data-bn="সংশোধন করুন" data-en="Edit Settings">সংশোধন করুন</span>
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-check-circle" style="font-size:13px"></i>
                    <span data-bn="অনুমোদন করুন ও বিতরণ করুন" data-en="Approve & Distribute">অনুমোদন করুন ও বিতরণ করুন</span>
                </button>
            </div>

            {{-- Table (এখন ফর্মের ভেতরে) --}}
            <div class="table-card">
            <div class="table-head-row">
                <div class="table-title">
                    <i class="fas fa-table" style="font-size:12px;color:var(--blue)"></i>
                    <span data-bn="সদস্যভিত্তিক হিসাব" data-en="Per-Member Breakdown">সদস্যভিত্তিক হিসাব</span>
                    <span class="count-badge">{{ count($preview['items']) }}</span>
                </div>
            </div>

            @if(empty($preview['items']))
                <div style="padding:40px 20px;text-align:center">
                    <i class="fas fa-inbox" style="font-size:28px;color:var(--text3);margin-bottom:10px;display:block"></i>
                    <p style="font-size:13px;color:var(--text3)" data-bn="কোনো সদস্য এই বছরের জন্য যোগ্য নয়।" data-en="No members eligible for this year.">কোনো সদস্য এই বছরের জন্য যোগ্য নয়।</p>
                </div>
            @else
                <div class="tbl-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th data-bn="সদস্য" data-en="Member">সদস্য</th>
                            <th data-bn="গড় ব্যালেন্স" data-en="Avg Balance">গড় ব্যালেন্স</th>
                            <th data-bn="নিয়মিত মাস" data-en="Regular Months">নিয়মিত মাস</th>
                            <th data-bn="রেট (%)" data-en="Rate (%)">রেট (%)</th>
                            <th data-bn="মূল লভ্যাংশ" data-en="Base Profit">মূল লভ্যাংশ</th>
                            <th data-bn="বোনাস" data-en="Bonus">বোনাস</th>
                            <th data-bn="মোট" data-en="Total">মোট</th>
                        </tr>
                        </thead>

                        <tbody>
                        @foreach($preview['items'] as $i => $item)
                            <tr>
                                <td>
                                    <div style="font-size:12px;font-weight:600;color:var(--text)">{{ $item['member_name'] }}</div>
                                    <div style="font-size:10px;color:var(--text3)">{{ $item['member_code'] }}</div>
                                    <input type="hidden" name="items[{{ $i }}][member_id]" value="{{ $item['member_id'] }}">
                                    <input type="hidden" name="items[{{ $i }}][avg_balance]" value="{{ $item['avg_balance'] }}">
                                    <input type="hidden" name="items[{{ $i }}][regular_months]" value="{{ $item['regular_months'] }}">
                                </td>
                                <td><span class="amt-neutral">৳{{ number_format($item['avg_balance'], 0) }}</span></td>
                                <td>
                                    {{ $item['regular_months'] }}/12
                                    @if($item['bonus_amount'] > 0)
                                        <span class="bonus-tag" style="margin-left:4px"><i class="fas fa-star" style="font-size:8px"></i> বোনাস</span>
                                    @else
                                        <span class="no-bonus-tag" style="margin-left:4px">নেই</span>
                                    @endif
                                </td>
                                <td style="min-width:85px">
                                    <input type="number" step="0.01" min="0" max="100"
                                           class="f-input item-rate" style="padding:5px 7px;font-size:12px"
                                           name="items[{{ $i }}][profit_rate]"
                                           value="{{ $item['profit_rate'] }}"
                                           data-balance="{{ $item['avg_balance'] }}"
                                           data-row="{{ $i }}">
                                </td>
                                <td style="min-width:105px">
                                    <input type="number" step="0.01" min="0"
                                           class="f-input item-base" style="padding:5px 7px;font-size:12px"
                                           name="items[{{ $i }}][base_profit]"
                                           value="{{ $item['base_profit'] }}"
                                           data-row="{{ $i }}">
                                </td>
                                <td style="min-width:105px">
                                    <input type="number" step="0.01" min="0"
                                           class="f-input item-bonus" style="padding:5px 7px;font-size:12px"
                                           name="items[{{ $i }}][bonus_amount]"
                                           value="{{ $item['bonus_amount'] }}"
                                           data-row="{{ $i }}">
                                </td>
                                <td>
                                    <span class="amt-plus item-total" data-row="{{ $i }}">৳{{ number_format($item['total_profit'], 0) }}</span>
                                    <input type="hidden" class="item-total-input" name="items[{{ $i }}][total_profit]"
                                           value="{{ $item['total_profit'] }}" data-row="{{ $i }}">
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </form>

        <script>
            function round2(n) {
                return Math.round((n + Number.EPSILON) * 100) / 100;
            }

            function refreshTotal(row) {
                const baseInput   = document.querySelector('.item-base[data-row="' + row + '"]');
                const bonusInput  = document.querySelector('.item-bonus[data-row="' + row + '"]');
                const totalSpan   = document.querySelector('.item-total[data-row="' + row + '"]');
                const totalHidden = document.querySelector('.item-total-input[data-row="' + row + '"]');

                const base  = parseFloat(baseInput.value) || 0;
                const bonus = parseFloat(bonusInput.value) || 0;
                const total = round2(base + bonus);

                totalHidden.value = total;
                totalSpan.textContent = '৳' + Math.round(total).toLocaleString('en-US');
            }

            // রেট বদলালে base_profit স্বয়ংক্রিয়ভাবে recalculate হবে (avg_balance অনুযায়ী)
            document.querySelectorAll('.item-rate').forEach(rateInput => {
                rateInput.addEventListener('input', () => {
                    const row = rateInput.dataset.row;
                    const balance = parseFloat(rateInput.dataset.balance) || 0;
                    const rate = parseFloat(rateInput.value) || 0;

                    const baseInput = document.querySelector('.item-base[data-row="' + row + '"]');
                    baseInput.value = round2(balance * (rate / 100));

                    refreshTotal(row);
                });
            });

            // base_profit বা bonus_amount সরাসরি হাতে বদলালেও মোট আপডেট হবে
            document.querySelectorAll('.item-base, .item-bonus').forEach(input => {
                input.addEventListener('input', () => refreshTotal(input.dataset.row));
            });
        </script>

    </div>
@endsection
