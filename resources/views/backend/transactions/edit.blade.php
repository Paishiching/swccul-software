@extends('backend.master')

@section('title', 'লেনদেন সম্পাদনা')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-transactions-edit-blade-.css') }}">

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
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="লেনদেন সম্পাদনা" data-en="Edit Transaction">লেনদেন সম্পাদনা</h2>
                    <p style="font-size:11px;color:var(--text3)">{{ $transaction->txn_id }}</p>
                </div>
            </div>
        </div>

        {{-- Warning: edit restriction notice --}}
        <div class="warn-box">
            <i class="fas fa-exclamation-triangle"></i>
            <span data-bn="শুধুমাত্র রেফারেন্স, মন্তব্য এবং পেমেন্ট মাধ্যম পরিবর্তন করা যাবে। পরিমাণ বা ধরন পরিবর্তন করতে হলে আগের লেনদেন বাতিল করে নতুন লেনদেন তৈরি করুন।"
                  data-en="Only reference, note and payment method can be changed. To change amount or type, cancel this transaction and create a new one.">
        শুধুমাত্র রেফারেন্স, মন্তব্য এবং পেমেন্ট মাধ্যম পরিবর্তন করা যাবে। পরিমাণ বা ধরন পরিবর্তন করতে হলে আগের লেনদেন বাতিল করে নতুন লেনদেন তৈরি করুন।
    </span>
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

        {{-- TXN Meta --}}
        <div class="meta-grid">
            <div class="meta-item">
                <div class="meta-item-label">TXN ID</div>
                <div class="meta-item-val" style="font-family:var(--mono);font-size:11px">{{ $transaction->txn_id }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-item-label" data-bn="সদস্য" data-en="Member">সদস্য</div>
                <div class="meta-item-val">{{ $transaction->member->name }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-item-label" data-bn="পরিমাণ" data-en="Amount">পরিমাণ</div>
                <div class="meta-item-val" style="font-family:var(--mono)">৳{{ number_format($transaction->amount, 0) }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-item-label" data-bn="তারিখ" data-en="Date">তারিখ</div>
                <div class="meta-item-val">{{ $transaction->transaction_date->format('d M Y') }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('backend.transactions.update', $transaction) }}">
            @csrf @method('PUT')

            {{-- লেনদেনের তথ্য --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-edit"></i>
                    <span data-bn="সম্পাদনাযোগ্য তথ্য" data-en="Editable Information">সম্পাদনাযোগ্য তথ্য</span>
                </div>
                <div class="section-body">

                    {{-- Read-only: সদস্য --}}
                    <div class="f-row">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="সদস্য" data-en="Member">সদস্য</span>
                            </label>
                            <input type="text"
                                   value="{{ $transaction->member->member_id }} — {{ $transaction->member->name }}"
                                   class="f-input" disabled>
                            <div class="balance-box" style="margin-top:8px">
                                <i class="fas fa-wallet"></i>
                                <span data-bn="বর্তমান সঞ্চয় ব্যালেন্স:" data-en="Current Savings Balance:">বর্তমান সঞ্চয় ব্যালেন্স:</span>
                                <strong>৳{{ number_format($transaction->member->savings_balance, 0) }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Read-only: ধরন + পরিমাণ + তারিখ --}}
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="লেনদেনের ধরন" data-en="Type">লেনদেনের ধরন</span>
                            </label>
                            <input type="text" value="{{ $transaction->type_label }}" class="f-input" disabled>
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="পরিমাণ" data-en="Amount">পরিমাণ</span>
                            </label>
                            <input type="text" value="৳{{ number_format($transaction->amount, 0) }}" class="f-input" disabled>
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="তারিখ" data-en="Date">তারিখ</span>
                            </label>
                            <input type="text" value="{{ $transaction->transaction_date->format('d M Y') }}" class="f-input" disabled>
                        </div>
                    </div>

                    {{-- Editable: পেমেন্ট মাধ্যম --}}
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="পেমেন্ট মাধ্যম" data-en="Payment Method">পেমেন্ট মাধ্যম</span>
                                <span class="req"> *</span>
                            </label>
                            <select name="payment_method" required class="f-input f-select">
                                <option value="cash"  {{ old('payment_method', $transaction->payment_method) === 'cash'  ? 'selected' : '' }}>💵 নগদ (Cash)</option>
                                <option value="bkash" {{ old('payment_method', $transaction->payment_method) === 'bkash' ? 'selected' : '' }}>📱 bKash</option>
                                <option value="nagad" {{ old('payment_method', $transaction->payment_method) === 'nagad' ? 'selected' : '' }}>📱 Nagad</option>
                                <option value="bank"  {{ old('payment_method', $transaction->payment_method) === 'bank'  ? 'selected' : '' }}>🏛️ ব্যাংক</option>
                            </select>
                        </div>

                        {{-- Editable: রেফারেন্স --}}
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="রেফারেন্স নম্বর" data-en="Reference Number">রেফারেন্স নম্বর</span>
                            </label>
                            <input type="text" name="reference"
                                   value="{{ old('reference', $transaction->reference) }}"
                                   class="f-input" placeholder="bKash/Nagad TxnID">
                        </div>
                    </div>

                    {{-- Editable: মন্তব্য --}}
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="মন্তব্য" data-en="Note">মন্তব্য</span>
                            </label>
                            <textarea name="note" rows="2" class="f-input f-textarea"
                                      placeholder="লেনদেন সম্পর্কে কোনো মন্তব্য...">{{ old('note', $transaction->note) }}</textarea>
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
                    <i class="fas fa-save" style="font-size:12px"></i>
                    <span data-bn="পরিবর্তন সংরক্ষণ করুন" data-en="Save Changes">পরিবর্তন সংরক্ষণ করুন</span>
                </button>
            </div>

        </form>

    </div>
@endsection
