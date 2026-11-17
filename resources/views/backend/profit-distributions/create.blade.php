@extends('backend.master')

@section('title', 'নতুন লভ্যাংশ হিসাব')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-profit-distributions-create-blade-.css') }}">

        <div class="page-header">
            <a href="{{ route('backend.profit-distributions.index') }}"
               style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap">
                <i class="fas fa-arrow-left" style="font-size:11px"></i>
                <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
            </a>
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="নতুন লভ্যাংশ হিসাব" data-en="New Profit Calculation">নতুন লভ্যাংশ হিসাব</h2>
                <p style="font-size:11px;color:var(--text3)" data-bn="বছর ও হার দিয়ে প্রিভিউ দেখুন, তারপর অনুমোদন করুন" data-en="Preview with year & rate, then approve">বছর ও হার দিয়ে প্রিভিউ দেখুন, তারপর অনুমোদন করুন</p>
            </div>
        </div>

        <div class="info-note">
            <i class="fas fa-info-circle"></i>
            <span data-bn="প্রতিটি সদস্যের বছরব্যাপী গড় ব্যালেন্সের উপর ভিত্তি করে লভ্যাংশ হিসাব হবে। যারা নিয়মিত জমা দিয়েছেন তারা অতিরিক্ত বোনাস পাবেন। এই পেজে শুধু প্রিভিউ দেখাবে — অনুমোদন না করা পর্যন্ত কোনো পরিবর্তন সেভ হবে না।"
                  data-en="Profit is calculated on each member's yearly average balance. Regular depositors receive an extra bonus. This page only previews — nothing is saved until approved.">
            প্রতিটি সদস্যের বছরব্যাপী গড় ব্যালেন্সের উপর ভিত্তি করে লভ্যাংশ হিসাব হবে। যারা নিয়মিত জমা দিয়েছেন তারা অতিরিক্ত বোনাস পাবেন। এই পেজে শুধু প্রিভিউ দেখাবে — অনুমোদন না করা পর্যন্ত কোনো পরিবর্তন সেভ হবে না।
        </span>
        </div>

        @if($errors->any())
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;line-height:1.8;margin:0">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        @if(count($usedPeriods))
            <div style="font-size:11px;color:var(--text3);margin-bottom:10px">
                <span data-bn="ইতিমধ্যে বিতরণকৃত সময়কাল:" data-en="Already distributed periods:">ইতিমধ্যে বিতরণকৃত সময়কাল:</span>
                <strong style="color:var(--text2)">{{ implode(', ', $usedPeriods) }}</strong>
            </div>
        @endif

        <form method="POST" action="{{ route('backend.profit-distributions.calculate') }}">
            @csrf


            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-calendar-alt"></i>
                    <span data-bn="সময়কাল" data-en="Period">সময়কাল</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label"><span data-bn="ধরন" data-en="Type">ধরন</span><span class="req"> *</span></label>
                            <select name="period_type" id="period_type" class="f-input" onchange="toggleMonthField()">
                                <option value="yearly" {{ old('period_type', 'yearly') === 'yearly' ? 'selected' : '' }}>সম্পূর্ণ বছর</option>
                                <option value="monthly" {{ old('period_type') === 'monthly' ? 'selected' : '' }}>নির্দিষ্ট মাস</option>
                            </select>
                        </div>
                        <div class="f-col" id="month_field" style="display:{{ old('period_type') === 'monthly' ? 'block' : 'none' }}">
                            <label class="f-label"><span data-bn="মাস" data-en="Month">মাস</span><span class="req"> *</span></label>
                            <select name="month" class="f-input">
                                @foreach(['১:জানুয়ারি','২:ফেব্রুয়ারি','৩:মার্চ','৪:এপ্রিল','৫:মে','৬:জুন','৭:জুলাই','৮:আগস্ট','৯:সেপ্টেম্বর','১০:অক্টোবর','১১:নভেম্বর','১২:ডিসেম্বর'] as $i => $label)
                                    <option value="{{ $i + 1 }}" {{ (int) old('month') === $i + 1 ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-users"></i>
                    <span data-bn="সদস্য নির্বাচন" data-en="Select Members">সদস্য নির্বাচন</span>
                </div>
                <div class="section-body">
                    <label style="display:flex; align-items:center; gap:8px; margin-bottom:10px; font-size:12px; font-weight:600;">
                        <input type="checkbox" id="select_all_members" checked onchange="toggleAllMembers(this)">
                        <span data-bn="সব সদস্য (ডিফল্ট)" data-en="All Members (default)">সব সদস্য (ডিফল্ট)</span>
                    </label>

                    <div id="member_list" style="display:none; max-height:260px; overflow-y:auto; border:1px solid var(--border); border-radius:var(--r); padding:8px;">
                        @foreach($members as $m)
                            <label style="display:flex; align-items:center; gap:8px; padding:6px 4px; font-size:12px;">
                                <input type="checkbox" name="member_ids[]" value="{{ $m->id }}" class="member-checkbox">
                                <span>
    {{ $m->name }} ({{ $m->member_id }})
    @if($m->joining_date)@php
                                        $join = \Carbon\Carbon::parse($m->joining_date);
                                        $years = (int) $join->diffInYears(now());
                                        $months = (int) $join->copy()->addYears($years)->diffInMonths(now());
                                    @endphp
                                        <span style="color:var(--text3); font-size:10px; margin-left:4px;">
            ·
            @if($years > 0) {{ $years }} বছর @endif
                                            @if($months > 0) {{ $months }} মাস @endif
                                            @if($years == 0 && $months == 0) কম @endif
            সদস্য
        </span>
                                    @endif
</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="f-hint" data-bn="নির্দিষ্ট সদস্য বাছতে চাইলে উপরের 'সব সদস্য' আনচেক করুন" data-en="Uncheck 'All Members' to pick specific ones">নির্দিষ্ট সদস্য বাছতে চাইলে উপরের 'সব সদস্য' আনচেক করুন</div>
                </div>
            </div>
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-calculator"></i>
                    <span data-bn="হিসাবের শর্ত" data-en="Calculation Settings">হিসাবের শর্ত</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label"><span data-bn="সাল" data-en="Year">সাল</span><span class="req"> *</span></label>
                            <input type="number" name="year" value="{{ old('year', now()->year) }}"
                                   min="2000" max="{{ now()->year }}" required class="f-input">
                        </div>
                    </div>

                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label"><span data-bn="লভ্যাংশ হার নির্ধারণের ধরন" data-en="Rate Mode">লভ্যাংশ হার নির্ধারণের ধরন</span><span class="req"> *</span></label>
                            <div class="rate-mode-toggle">
                                <label class="rate-mode-opt">
                                    <input type="radio" name="rate_mode" value="flat" onchange="toggleRateMode()"
                                        {{ old('rate_mode', 'flat') === 'flat' ? 'checked' : '' }}>
                                    <span data-bn="একই হার সবার জন্য (Flat)" data-en="Same rate for all (Flat)">একই হার সবার জন্য (Flat)</span>
                                </label>
                                <label class="rate-mode-opt">
                                    <input type="radio" name="rate_mode" value="tenure" onchange="toggleRateMode()"
                                        {{ old('rate_mode') === 'tenure' ? 'checked' : '' }}>
                                    <span data-bn="মেয়াদ অনুযায়ী স্বয়ংক্রিয় (Tenure-based)" data-en="Auto by tenure (Tenure-based)">মেয়াদ অনুযায়ী স্বয়ংক্রিয় (Tenure-based)</span>
                                </label>
                            </div>
                            <div class="f-hint" data-bn="Tenure-based বেছে নিলে প্রতিটি সদস্যের যোগদানের তারিখ অনুযায়ী রেট আলাদা আলাদা হিসাব হবে" data-en="With Tenure-based, each member's rate is computed from their joining date">Tenure-based বেছে নিলে প্রতিটি সদস্যের যোগদানের তারিখ অনুযায়ী রেট আলাদা আলাদা হিসাব হবে</div>
                        </div>
                    </div>

                    <div class="f-row" id="flat_rate_field">
                        <div class="f-col">
                            <label class="f-label"><span data-bn="লভ্যাংশ হার (% বার্ষিক)" data-en="Profit Rate (% Yearly)">লভ্যাংশ হার (% বার্ষিক)</span><span class="req"> *</span></label>
                            <input type="number" name="profit_rate" id="profit_rate_input" value="{{ old('profit_rate', 2) }}"
                                   min="0" max="100" step="0.1" class="f-input">
                            <div class="f-hint" data-bn="গড় ব্যালেন্সের উপর প্রয়োগ হবে" data-en="Applied on average balance">গড় ব্যালেন্সের উপর প্রয়োগ হবে</div>
                        </div>
                    </div>

                    <div class="f-row" id="tenure_rate_fields" style="display:none">
                        <div class="f-col">
                            <label class="f-label"><span data-bn="শুরুর হার (%)" data-en="Base Rate (%)">শুরুর হার (%)</span><span class="req"> *</span></label>
                            <input type="number" name="tenure_base_rate" value="{{ old('tenure_base_rate', 2) }}"
                                   min="0" max="100" step="0.1" class="f-input">
                            <div class="f-hint" data-bn="মাইলস্টোন পার হওয়ার আগ পর্যন্ত এই হার প্রযোজ্য" data-en="Applies before the milestone is reached">মাইলস্টোন পার হওয়ার আগ পর্যন্ত এই হার প্রযোজ্য</div>
                        </div>
                        <div class="f-col">
                            <label class="f-label"><span data-bn="মাইলস্টোন (মাস)" data-en="Milestone (Months)">মাইলস্টোন (মাস)</span><span class="req"> *</span></label>
                            <input type="number" name="tenure_milestone_months" value="{{ old('tenure_milestone_months', 24) }}"
                                   min="1" max="600" class="f-input">
                            <div class="f-hint" data-bn="যেমন ২৪ মাস = ২ বছর" data-en="e.g. 24 months = 2 years">যেমন ২৪ মাস = ২ বছর</div>
                        </div>
                        <div class="f-col">
                            <label class="f-label"><span data-bn="মাইলস্টোন হার (%)" data-en="Milestone Rate (%)">মাইলস্টোন হার (%)</span><span class="req"> *</span></label>
                            <input type="number" name="tenure_milestone_rate" value="{{ old('tenure_milestone_rate', 3) }}"
                                   min="0" max="100" step="0.1" class="f-input">
                            <div class="f-hint" data-bn="মাইলস্টোন পার হওয়ার সাথে সাথেই এই হার শুরু হবে" data-en="Rate applied right after the milestone">মাইলস্টোন পার হওয়ার সাথে সাথেই এই হার শুরু হবে</div>
                        </div>
                        <div class="f-col">
                            <label class="f-label"><span data-bn="পরবর্তী প্রতি মাইলস্টোনে বৃদ্ধি (%)" data-en="Increment per further milestone (%)">পরবর্তী প্রতি মাইলস্টোনে বৃদ্ধি (%)</span><span class="req"> *</span></label>
                            <input type="number" name="tenure_increment_rate" value="{{ old('tenure_increment_rate', 1) }}"
                                   min="0" max="100" step="0.1" class="f-input">
                            <div class="f-hint" data-bn="প্রতি অতিরিক্ত মাইলস্টোন ব্লকে এই হার যোগ হবে" data-en="Added for every further milestone block">প্রতি অতিরিক্ত মাইলস্টোন ব্লকে এই হার যোগ হবে</div>
                        </div>
                    </div>

                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label"><span data-bn="নিয়মিততা বোনাস হার (%)" data-en="Regularity Bonus Rate (%)">নিয়মিততা বোনাস হার (%)</span></label>
                            <input type="number" name="bonus_rate" value="{{ old('bonus_rate', 1) }}"
                                   min="0" max="100" step="0.1" required class="f-input">
                        </div>
                        <div class="f-col">
                            <label class="f-label"><span data-bn="বোনাস পেতে ন্যূনতম নিয়মিত মাস" data-en="Min Regular Months for Bonus">বোনাস পেতে ন্যূনতম নিয়মিত মাস</span></label>
                            <input type="number" name="bonus_min_months" value="{{ old('bonus_min_months', 10) }}"
                                   min="1" max="12" required class="f-input">
                            <div class="f-hint" data-bn="১২ মাসের মধ্যে কমপক্ষে এই কয়েক মাস জমা দিতে হবে" data-en="Must have deposits in at least this many months out of 12">১২ মাসের মধ্যে কমপক্ষে এই কয়েক মাস জমা দিতে হবে</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <a href="{{ route('backend.profit-distributions.index') }}" class="btn-cancel">
                    <span data-bn="বাতিল করুন" data-en="Cancel">বাতিল করুন</span>
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-eye" style="font-size:13px"></i>
                    <span data-bn="প্রিভিউ দেখুন" data-en="Preview">প্রিভিউ দেখুন</span>
                </button>
            </div>
        </form>

    </div>
    <script>
        function toggleMonthField() {
            document.getElementById('month_field').style.display =
                document.getElementById('period_type').value === 'monthly' ? 'block' : 'none';
        }
        function toggleAllMembers(cb) {
            document.getElementById('member_list').style.display = cb.checked ? 'none' : 'block';
            if (cb.checked) {
                document.querySelectorAll('.member-checkbox').forEach(c => c.checked = false);
            }
        }
        function toggleRateMode() {
            const isTenure = document.querySelector('input[name="rate_mode"]:checked').value === 'tenure';

            document.getElementById('flat_rate_field').style.display = isTenure ? 'none' : 'flex';
            document.getElementById('tenure_rate_fields').style.display = isTenure ? 'flex' : 'none';

            document.getElementById('profit_rate_input').required = !isTenure;
            document.querySelectorAll('#tenure_rate_fields input').forEach(el => el.required = isTenure);
        }

        document.addEventListener('DOMContentLoaded', toggleRateMode);
    </script>
@endsection
