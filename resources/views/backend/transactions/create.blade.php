@extends('backend.master')

@section('title', 'নতুন লেনদেন')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-create-blade-.css') }}">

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
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="নতুন লেনদেন" data-en="New Transaction">নতুন লেনদেন</h2>
                    <p style="font-size:11px;color:var(--text3)" data-bn="সকল তথ্য সঠিকভাবে পূরণ করুন" data-en="Fill all information correctly">সকল তথ্য সঠিকভাবে পূরণ করুন</p>
                </div>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;line-height:1.8;margin:0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('backend.transactions.store') }}">
            @csrf

            {{-- লেনদেনের তথ্য --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-exchange-alt"></i>
                    <span data-bn="লেনদেনের তথ্য" data-en="Transaction Details">লেনদেনের তথ্য</span>
                </div>
                <div class="section-body">

                    {{-- সদস্য নির্বাচন --}}
                    <div class="f-row">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="সদস্য নির্বাচন করুন" data-en="Select Member">সদস্য নির্বাচন করুন</span>
                                <span class="req"> *</span>
                            </label>
                            <select name="member_id" required id="memberSelect"
                                    class="f-input f-select @error('member_id') border-red-400 @enderror">
                                <option value="">-- সদস্য বেছে নিন --</option>
                                @foreach($members as $m)
                                    <option value="{{ $m->id }}"
                                            data-balance="{{ $m->savings_balance }}"
                                        {{ old('member_id') == $m->id ? 'selected' : '' }}>
                                        {{ $m->member_id }} — {{ $m->name }}
                                        @if($m->name_bn) ({{ $m->name_bn }}) @endif
                                        · ৳{{ number_format($m->savings_balance) }}
                                    </option>
                                @endforeach
                            </select>
                            {{-- Balance Info --}}
                            <div class="balance-box" id="balanceBox">
                                <i class="fas fa-wallet"></i>
                                <span data-bn="বর্তমান সঞ্চয় ব্যালেন্স:" data-en="Current Savings Balance:">বর্তমান সঞ্চয় ব্যালেন্স:</span>
                                <strong id="balanceVal"></strong>
                            </div>
                            <div id="admissionNotice" style="display:none;align-items:flex-start;gap:8px;
     padding:10px 12px;background:var(--yellow-bg);border:1px solid #5a3d00;
     border-radius:var(--r);margin-top:8px;font-size:12px;color:var(--yellow);line-height:1.6">
                                <i class="fas fa-info-circle" style="flex-shrink:0;margin-top:1px"></i>
                                <div>
                                    <strong>ভর্তি ফি প্রযোজ্য:</strong>
                                    এই সদস্যের প্রথম লেনদেন — স্বয়ংক্রিয়ভাবে <strong>৳১০০ ভর্তি ফি</strong> আলাদা রশিদে রেকর্ড হবে।
                                    মোট জমা = আপনার দেওয়া পরিমাণ + ১০০ টাকা ভর্তি ফি (ব্যালেন্সে যোগ হবে না)।
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- লেনদেনের ধরন --}}
                    <div class="f-row">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="লেনদেনের ধরন" data-en="Transaction Type">লেনদেনের ধরন</span>
                                <span class="req"> *</span>
                            </label>
                            <select name="type" required id="typeSelect" class="f-input f-select" onchange="onTypeChange(this)">
                                <option value="">-- ধরন বেছে নিন --</option>
                                <option value="deposit"          {{ old('type', request('type')) === 'deposit'          ? 'selected' : '' }}>💰 জমা (Deposit)</option>
                                <option value="withdraw"         {{ old('type', request('type')) === 'withdraw'         ? 'selected' : '' }}>💸 উত্তোলন (Withdrawal)</option>
                                <option value="loan_installment" {{ old('type') === 'loan_installment'                  ? 'selected' : '' }}>🏦 ঋণ কিস্তি (Loan Installment)</option>
                                <option value="monthly_savings"  {{ old('type') === 'monthly_savings'                   ? 'selected' : '' }}>🐷 মাসিক সঞ্চয় (Monthly Savings)</option>
                            </select>
                            {{-- Type hint --}}
                            <div class="type-hint" id="typeHint">
                                <i class="fas fa-info-circle"></i>
                                <span id="typeHintText"></span>
                            </div>
                        </div>
                    </div>

                    {{-- পরিমাণ + তারিখ --}}
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="পরিমাণ (টাকা)" data-en="Amount (BDT)">পরিমাণ (টাকা)</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="number" name="amount" value="{{ old('amount') }}"
                                   min="1" step="1" required
                                   class="f-input @error('amount') border-red-400 @enderror"
                                   placeholder="০">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="তারিখ" data-en="Date">তারিখ</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="date" name="transaction_date"
                                   value="{{ old('transaction_date', now()->toDateString()) }}"
                                   required class="f-input">
                        </div>
                    </div>

                    {{-- পেমেন্ট মাধ্যম + রেফারেন্স --}}
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="পেমেন্ট মাধ্যম" data-en="Payment Method">পেমেন্ট মাধ্যম</span>
                                <span class="req"> *</span>
                            </label>
                            <select name="payment_method" required class="f-input f-select">
                                <option value="cash"  {{ old('payment_method','cash') === 'cash'  ? 'selected' : '' }}>💵 নগদ (Cash)</option>
                                <option value="bkash" {{ old('payment_method') === 'bkash' ? 'selected' : '' }}>📱 bKash</option>
                                <option value="nagad" {{ old('payment_method') === 'nagad' ? 'selected' : '' }}>📱 Nagad</option>
                                <option value="bank"  {{ old('payment_method') === 'bank'  ? 'selected' : '' }}>🏛️ ব্যাংক</option>
                            </select>
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="রেফারেন্স নম্বর" data-en="Reference Number">রেফারেন্স নম্বর</span>
                            </label>
                            <input type="text" name="reference" value="{{ old('reference') }}"
                                   class="f-input"
                                   data-placeholder-bn="bKash/Nagad TxnID"
                                   data-placeholder-en="bKash/Nagad TxnID"
                                   placeholder="bKash/Nagad TxnID">
                        </div>
                    </div>

                    {{-- মন্তব্য --}}
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="মন্তব্য" data-en="Note">মন্তব্য</span>
                            </label>
                            <textarea name="note" rows="2"
                                      class="f-input f-textarea"
                                      data-placeholder-bn="লেনদেন সম্পর্কে কোনো মন্তব্য..."
                                      data-placeholder-en="Any note about this transaction..."
                                      placeholder="লেনদেন সম্পর্কে কোনো মন্তব্য...">{{ old('note') }}</textarea>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <a href="{{ route('backend.transactions.index') }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                    <span data-bn="বাতিল করুন" data-en="Cancel">বাতিল করুন</span>
                </a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-check-circle" style="font-size:13px"></i>
                    <span data-bn="লেনদেন সম্পন্ন করুন" data-en="Complete Transaction">লেনদেন সম্পন্ন করুন</span>
                </button>
            </div>

        </form>

    </div>

    <script>
        // Member select → show balance
        document.getElementById('memberSelect').addEventListener('change', function () {
            const opt     = this.selectedOptions[0];
            const balance = opt?.dataset?.balance;
            const box     = document.getElementById('balanceBox');
            if (balance !== undefined && balance !== '') {
                document.getElementById('balanceVal').textContent = '৳' + parseFloat(balance).toLocaleString('en-BD');
                box.classList.add('show');
            } else {
                box.classList.remove('show');
            }
        });

        // Type select → show hint
        const typeHints = {
            deposit:          { bn: 'সদস্যের অ্যাকাউন্টে টাকা জমা হবে।',         en: 'Money will be deposited to member account.',     cls: 'deposit' },
            withdraw:         { bn: 'সদস্যের অ্যাকাউন্ট থেকে টাকা উত্তোলন হবে।', en: 'Money will be withdrawn from member account.',   cls: 'withdraw' },
            loan_installment: { bn: 'ঋণের বিপরীতে কিস্তি পরিশোধ হবে।',           en: 'Installment will be paid against the loan.',    cls: 'loan_installment' },
            monthly_savings:  { bn: 'মাসিক সঞ্চয় হিসেবে যোগ হবে।',              en: 'Will be added as monthly savings.',             cls: 'monthly_savings' },
        };

        function onTypeChange(sel) {
            const hint    = document.getElementById('typeHint');
            const hintTxt = document.getElementById('typeHintText');
            const val     = sel.value;
            const lang    = localStorage.getItem('lang') || 'bn';

            if (typeHints[val]) {
                hint.className = 'type-hint show ' + typeHints[val].cls;
                hintTxt.textContent = typeHints[val][lang] || typeHints[val].bn;
            } else {
                hint.className = 'type-hint';
            }
        }
        // আগের code replace করুন
        document.getElementById('memberSelect').addEventListener('change', function () {
            const opt     = this.selectedOptions[0];
            const balance = opt?.dataset?.balance;
            const memberId = this.value;
            const box     = document.getElementById('balanceBox');
            const notice  = document.getElementById('admissionNotice');

            // Balance box
            if (balance !== undefined && balance !== '') {
                document.getElementById('balanceVal').textContent = '৳' + parseFloat(balance).toLocaleString('en-BD');
                box.classList.add('show');
            } else {
                box.classList.remove('show');
                notice.style.display = 'none';
                return;
            }

            // Admission fee check
            if (memberId) {
                fetch(`/backend/members/${memberId}/admission-fee-status`)
                    .then(r => r.json())
                    .then(d => {
                        notice.style.display = d.has_paid ? 'none' : 'flex';
                    })
                    .catch(() => { notice.style.display = 'none'; });
            } else {
                notice.style.display = 'none';
            }
        });

        // Placeholder + type hint language sync
        (function(){
            function syncPH(){
                const lang = localStorage.getItem('lang') || 'bn';
                document.querySelectorAll('[data-placeholder-bn]').forEach(el => {
                    el.placeholder = lang === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderBn;
                });
                // re-render type hint if visible
                const sel = document.getElementById('typeSelect');
                if (sel.value) onTypeChange(sel);
            }
            syncPH();
            const orig = window.changeLanguage;
            window.changeLanguage = function(lang){ if(orig) orig(lang); syncPH(); };
        })();

        // On load — trigger for old values
        (function(){
            const ms = document.getElementById('memberSelect');
            if (ms.value) ms.dispatchEvent(new Event('change'));
            const ts = document.getElementById('typeSelect');
            if (ts.value) onTypeChange(ts);
        })();
    </script>

@endsection
