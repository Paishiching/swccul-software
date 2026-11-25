@extends('member.layouts.app')
@php $lang = session('lang', 'bn'); @endphp

@section('title',      $lang === 'en' ? 'Deposit / Withdraw' : 'জমা / উত্তোলন')
@section('page-title', $lang === 'en' ? 'Deposit / Withdraw' : 'জমা / উত্তোলন')
@section('page-sub',   $lang === 'en' ? 'Send a request to admin' : 'অ্যাডমিনের কাছে অনুরোধ পাঠান')

@push('styles')
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-request.css') }}">
@endpush

@section('content')

    {{-- Balance Box --}}
    <div class="balance-box">
        <div>
            <div class="balance-label">{{ $lang === 'en' ? 'Available for Withdraw' : 'উত্তোলনযোগ্য ব্যালেন্স' }}</div>
            <div class="balance-value">৳{{ number_format($availableBalance, 0) }}</div>
        </div>
        <div style="font-size:28px">💰</div>
    </div>

    {{-- Tab Bar --}}
    <div class="tab-bar">
        <button class="tab-btn active" onclick="switchTab('deposit', this)">
            ⬆️ {{ $lang === 'en' ? 'Deposit Request' : 'জমার অনুরোধ' }}
        </button>
        <button class="tab-btn" onclick="switchTab('withdraw', this)">
            ⬇️ {{ $lang === 'en' ? 'Withdraw Request' : 'উত্তোলনের অনুরোধ' }}
        </button>
    </div>

    {{-- ── Deposit Form ── --}}
    <div class="form-section active" id="tab-deposit">
        <div class="card">
            <div class="info-note">
                <b>{{ $lang === 'en' ? 'How to deposit:' : 'কিভাবে জমা করবেন:' }}</b><br>
                {{ $lang === 'en'
                    ? '1. Send money to our bKash/Nagad/Bank account. 2. Enter the transaction ID below. 3. Admin will verify and add to your balance.'
                    : '১. আমাদের bKash/Nagad/Bank নম্বরে টাকা পাঠান। ২. নিচে ট্রানজেকশন আইডি দিন। ৩. অ্যাডমিন যাচাই করলে ব্যালেন্সে যোগ হবে।'
                }}
            </div>

            <form method="POST" action="{{ route('member.requests.deposit') }}" enctype="multipart/form-data">
                @csrf

                {{-- Payment Method --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Payment Method' : 'পেমেন্ট পদ্ধতি' }}</label>
                    <div class="method-grid">
                        @foreach([
                            ['bkash', '💗', 'bKash'],
                            ['nagad', '🟠', 'Nagad'],
                            ['bank',  '🏦', $lang === 'en' ? 'Bank' : 'ব্যাংক'],
                            ['cash',  '💵', $lang === 'en' ? 'Cash' : 'নগদ'],
                        ] as [$val, $icon, $name])
                            <label class="method-card">
                                <input type="radio" name="payment_method" value="{{ $val }}"
                                    {{ old('payment_method') === $val ? 'checked' : '' }}
                                    {{ $val === 'bkash' && !old('payment_method') ? 'checked' : '' }}>
                                <div class="method-icon">{{ $icon }}</div>
                                <div class="method-name">{{ $name }}</div>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method') <div class="field-error">⚠ {{ $message }}</div> @enderror
                </div>

                {{-- Amount --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Amount (৳)' : 'পরিমাণ (৳)' }}</label>
                    <input type="number" name="amount" class="form-input {{ $errors->has('amount') ? 'is-error' : '' }}"
                           value="{{ old('amount') }}" min="100" step="1"
                           placeholder="{{ $lang === 'en' ? 'Minimum 100' : 'সর্বনিম্ন ১০০' }}">
                    @error('amount') <div class="field-error">⚠ {{ $message }}</div> @enderror
                </div>

                {{-- Transaction Date --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Transaction Date' : 'লেনদেনের তারিখ' }}</label>
                    <input type="date" name="transaction_date"
                           class="form-input {{ $errors->has('transaction_date') ? 'is-error' : '' }}"
                           value="{{ old('transaction_date', date('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}">
                    @error('transaction_date') <div class="field-error">⚠ {{ $message }}</div> @enderror
                </div>

                {{-- Sender Number --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Sender Number' : 'যে নম্বর থেকে পাঠিয়েছেন' }}</label>
                    <input type="text" name="sender_number" id="sender_number"
                           class="form-input {{ $errors->has('sender_number') ? 'is-error' : '' }}"
                           value="{{ old('sender_number') }}"
                           placeholder="{{ $lang === 'en' ? 'e.g. 01712345678' : 'last number: 027' }}"
                           oninput="autoFillReference()">
                    @error('sender_number') <div class="field-error">⚠ {{ $message }}</div> @enderror
                </div>

                {{-- Transaction ID --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $lang === 'en' ? 'Transaction ID' : 'ট্রানজেকশন আইডি' }}
                        <span style="font-weight:400; color:var(--text2); text-transform:none; letter-spacing:0; font-size:11px;">
                            ({{ $lang === 'en' ? 'optional' : 'না দিলে auto হবে' }})
                        </span>
                    </label>
                    <input type="text" name="reference" id="reference_input"
                           class="form-input {{ $errors->has('reference') ? 'is-error' : '' }}"
                           value="{{ old('reference') }}"
                           placeholder="{{ $lang === 'en' ? 'Leave blank to auto-generate' : 'খালি রাখলে স্বয়ংক্রিয় তৈরি হবে' }}">
                    @error('reference') <div class="field-error">⚠ {{ $message }}</div> @enderror
                </div>

                {{-- Payment Proof --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Payment Screenshot (optional)' : 'পেমেন্টের স্ক্রিনশট (ঐচ্ছিক)' }}</label>
                    <div class="file-upload-wrap" onclick="document.getElementById('proof_file').click()">
                        <input type="file" name="payment_proof" id="proof_file"
                               accept="image/*" onchange="previewProof(this)" style="display:none">
                        <div class="file-upload-icon">📎</div>
                        <div class="file-upload-text">
                            {{ $lang === 'en' ? 'Tap to upload image (max 2MB)' : 'ছবি আপলোড করতে ট্যাপ করুন (সর্বোচ্চ ২ MB)' }}
                        </div>
                        <div class="file-preview" id="proofPreview">
                            <img id="proofImg" src="" alt="preview">
                        </div>
                    </div>
                    @error('payment_proof') <div class="field-error">⚠ {{ $message }}</div> @enderror
                </div>

                {{-- Note --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Note (optional)' : 'মন্তব্য (ঐচ্ছিক)' }}</label>
                    <input type="text" name="note" class="form-input"
                           value="{{ old('note') }}"
                           placeholder="{{ $lang === 'en' ? 'Any additional info' : 'অতিরিক্ত তথ্য' }}">
                </div>

                <button type="submit" class="btn-submit btn-deposit">
                    ⬆️ {{ $lang === 'en' ? 'Submit Deposit Request' : 'জমার অনুরোধ পাঠান' }}
                </button>
            </form>
        </div>
    </div>

    {{-- ── Withdraw Form ── --}}
    <div class="form-section" id="tab-withdraw">
        <div class="card">
            <div class="info-note">
                <b>{{ $lang === 'en' ? 'Withdrawal info:' : 'উত্তোলনের তথ্য:' }}</b><br>
                {{ $lang === 'en'
                    ? 'Enter your bKash/Nagad/Bank number. Admin will send the money after verification. Available balance: ৳' . number_format($availableBalance, 0)
                    : 'আপনার bKash/Nagad/Bank নম্বর দিন। অ্যাডমিন যাচাই করে টাকা পাঠাবে। উত্তোলনযোগ্য ব্যালেন্স: ৳' . number_format($availableBalance, 0)
                }}
            </div>

            <form method="POST" action="{{ route('member.requests.withdraw') }}">
                @csrf

                {{-- Payment Method --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Receive Via' : 'কোথায় পাবেন' }}</label>
                    <div class="method-grid" style="grid-template-columns: repeat(3,1fr)">
                        @foreach([
                            ['bkash', '💗', 'bKash'],
                            ['nagad', '🟠', 'Nagad'],
                            ['bank',  '🏦', $lang === 'en' ? 'Bank' : 'ব্যাংক'],
                        ] as [$val, $icon, $name])
                            <label class="method-card">
                                <input type="radio" name="payment_method" value="{{ $val }}"
                                    {{ $val === 'bkash' ? 'checked' : '' }}>
                                <div class="method-icon">{{ $icon }}</div>
                                <div class="method-name">{{ $name }}</div>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method') <div class="field-error">⚠ {{ $message }}</div> @enderror
                </div>

                {{-- Amount --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Amount (৳)' : 'পরিমাণ (৳)' }}</label>
                    <input type="number" name="amount" id="withdraw_amount"
                           class="form-input {{ $errors->has('amount') ? 'is-error' : '' }}"
                           value="{{ old('amount') }}" min="100" max="{{ $availableBalance }}" step="1"
                           placeholder="{{ $lang === 'en' ? 'Max: ৳' . number_format($availableBalance,0) : 'সর্বোচ্চ: ৳' . number_format($availableBalance,0) }}"
                           oninput="checkWithdrawAmount()">
                    <div class="field-error" id="withdraw_amount_error" style="display:none"></div>
                    @error('amount') <div class="field-error">⚠ {{ $message }}</div> @enderror
                </div>

                {{-- Account Number --}}
                <div class="form-group">
                    <label class="form-label" id="refLabel">{{ $lang === 'en' ? 'bKash / Nagad / Bank Number' : 'bKash / Nagad / ব্যাংক নম্বর' }}</label>
                    <input type="text" name="reference" class="form-input {{ $errors->has('reference') ? 'is-error' : '' }}"
                           value="{{ old('reference') }}"
                           placeholder="{{ $lang === 'en' ? 'Your account number' : 'আপনার অ্যাকাউন্ট নম্বর' }}">
                    @error('reference') <div class="field-error">⚠ {{ $message }}</div> @enderror
                </div>

                {{-- Note --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Note (optional)' : 'মন্তব্য (ঐচ্ছিক)' }}</label>
                    <input type="text" name="note" class="form-input"
                           value="{{ old('note') }}"
                           placeholder="{{ $lang === 'en' ? 'Any additional info' : 'অতিরিক্ত তথ্য' }}">
                </div>

                <button type="submit" class="btn-submit btn-withdraw" id="withdraw_submit_btn"
                        onclick="return confirm('{{ $lang === 'en' ? 'Confirm withdrawal request?' : 'উত্তোলনের অনুরোধ নিশ্চিত করবেন?' }}')">
                    ⬇️ {{ $lang === 'en' ? 'Submit Withdraw Request' : 'উত্তোলনের অনুরোধ পাঠান' }}
                </button>
            </form>
        </div>
    </div>

    {{-- ── Request History ── --}}
    <div class="history-section">
        <div class="section-title">
            📋 {{ $lang === 'en' ? 'Request History' : 'অনুরোধের ইতিহাস' }}
        </div>

        @forelse($pendingRequests as $req)
            @php
                $isDeposit = $req->type === 'deposit';
                $iconBg    = $isDeposit ? 'rgba(52,211,153,0.12)' : 'rgba(248,113,113,0.12)';
                $icon      = $isDeposit ? '⬆️' : '⬇️';
                $amtColor  = $isDeposit ? 'var(--green)' : 'var(--red)';
                $prefix    = $isDeposit ? '+' : '-';

                [$badgeClass, $badgeLabel] = match($req->status) {
                    'completed', 'paid' => ['badge-green',  $lang === 'en' ? 'Approved' : 'অনুমোদিত'],
                    'rejected'  => ['badge-red',    $lang === 'en' ? 'Rejected' : 'বাতিল'],
                    default     => ['badge-yellow', $lang === 'en' ? 'Pending'  : 'অপেক্ষমাণ'],
                };

                $methodLabel = match($req->payment_method) {
                    'bkash' => 'bKash', 'nagad' => 'Nagad',
                    'bank'  => ($lang === 'en' ? 'Bank' : 'ব্যাংক'),
                    'cash'  => ($lang === 'en' ? 'Cash' : 'নগদ'),
                    default => $req->payment_method,
                };

                // deposit note field stores sender_number + note combined as "sender | note"
                $senderNumber = '';
                $noteOnly = $req->note;
                if ($isDeposit && $req->note) {
                    [$senderNumber, $noteOnly] = array_pad(explode(' | ', $req->note, 2), 2, '');
                }
            @endphp
            <div class="req-item">
                <div class="req-left">
                    <div class="req-icon" style="background:{{ $iconBg }}">{{ $icon }}</div>
                    <div>
                        <div class="req-type">
                            {{ $isDeposit ? ($lang === 'en' ? 'Deposit' : 'জমা') : ($lang === 'en' ? 'Withdraw' : 'উত্তোলন') }}
                            <span style="font-size:11px; color:var(--text2); font-weight:400">· {{ $methodLabel }}</span>
                        </div>
                        <div class="req-meta">
                            {{ \Carbon\Carbon::parse($req->transaction_date)->format('d M Y') }}
                            @if($req->reference) · Ref: {{ $req->reference }} @endif
                        </div>
                        @if($req->status === 'rejected' && $req->reject_reason)
                            <div class="reject-reason">⚠ {{ $req->reject_reason }}</div>
                        @endif
                    </div>
                </div>
                <div class="req-right">
                    <div class="req-amount" style="color:{{ $amtColor }}">
                        {{ $prefix }}৳{{ number_format($req->amount, 0) }}
                    </div>
                    <div class="req-status">
                        <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                    </div>
                    <a class="req-edit-btn" href="{{ route('member.transactions.receipt', $req) }}">🧾 {{ $lang === 'en' ? 'Receipt' : 'রসিদ' }}</a>

                    @if($req->status === 'pending')
                        <button type="button" class="req-edit-btn"
                                data-id="{{ $req->id }}"
                                data-type="{{ $req->type }}"
                                data-amount="{{ $req->amount }}"
                                data-payment_method="{{ $req->payment_method }}"
                                data-reference="{{ $req->reference }}"
                                data-transaction_date="{{ \Carbon\Carbon::parse($req->transaction_date)->format('Y-m-d') }}"
                                data-sender_number="{{ $senderNumber }}"
                                data-note="{{ $noteOnly }}"
                                data-update-url="{{ route('member.requests.update', $req) }}"
                                onclick="openEditModal(this)">
                            ✏️ {{ $lang === 'en' ? 'Edit' : 'এডিট' }}
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="card" style="text-align:center; color:var(--text2); padding:32px; font-size:13px;">
                {{ $lang === 'en' ? 'No requests yet' : 'কোনো অনুরোধ নেই' }}
            </div>
        @endforelse

        {{-- Pagination --}}
        @if($pendingRequests->hasPages())
            <div style="margin-top:14px; display:flex; justify-content:center; gap:6px; flex-wrap:wrap;">
                @if($pendingRequests->onFirstPage())
                    <span style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text2);">‹</span>
                @else
                    <a href="{{ $pendingRequests->previousPageUrl() }}" style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none;">‹</a>
                @endif

                @foreach($pendingRequests->getUrlRange(1, $pendingRequests->lastPage()) as $page => $url)
                    @if($page == $pendingRequests->currentPage())
                        <span style="padding:6px 14px; border-radius:8px; font-size:13px; background:rgba(79,142,247,0.15); border:1px solid rgba(79,142,247,0.3); color:var(--blue); font-weight:600;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none;">{{ $page }}</a>
                    @endif
                @endforeach

                @if($pendingRequests->hasMorePages())
                    <a href="{{ $pendingRequests->nextPageUrl() }}" style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none;">›</a>
                @else
                    <span style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text2);">›</span>
                @endif
            </div>
        @endif
    </div>

    {{-- ── Edit Request Modal ── --}}
    <div class="modal-overlay" id="editModal">
        <div class="modal-box">
            <div class="modal-title">
                <span>{{ $lang === 'en' ? 'Edit Request' : 'অনুরোধ এডিট করুন' }}</span>
                <button type="button" class="modal-close" onclick="closeEditModal()">✕</button>
            </div>

            <div class="modal-msg" id="editModalMsg"></div>

            <form id="editForm" enctype="multipart/form-data">
                @csrf

                {{-- Payment Method --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Payment Method' : 'পেমেন্ট পদ্ধতি' }}</label>
                    <select name="payment_method" id="edit_payment_method" class="form-select">
                        <option value="bkash">bKash</option>
                        <option value="nagad">Nagad</option>
                        <option value="bank">{{ $lang === 'en' ? 'Bank' : 'ব্যাংক' }}</option>
                        <option value="cash" id="edit_cash_option">{{ $lang === 'en' ? 'Cash' : 'নগদ' }}</option>
                    </select>
                </div>

                {{-- Amount --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Amount (৳)' : 'পরিমাণ (৳)' }}</label>
                    <input type="number" name="amount" id="edit_amount" class="form-input" min="100" step="1">
                </div>

                {{-- Deposit-only fields --}}
                <div id="edit_deposit_fields">
                    <div class="form-group">
                        <label class="form-label">{{ $lang === 'en' ? 'Transaction Date' : 'লেনদেনের তারিখ' }}</label>
                        <input type="date" name="transaction_date" id="edit_transaction_date" class="form-input" max="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ $lang === 'en' ? 'Sender Number' : 'যে নম্বর থেকে পাঠিয়েছেন' }}</label>
                        <input type="text" name="sender_number" id="edit_sender_number" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            {{ $lang === 'en' ? 'Payment Screenshot' : 'পেমেন্টের স্ক্রিনশট' }}
                            <span style="font-weight:400;color:var(--text2);font-size:11px;">
                                ({{ $lang === 'en' ? 'leave blank to keep current' : 'না দিলে আগেরটাই থাকবে' }})
                            </span>
                        </label>
                        <input type="file" name="payment_proof" id="edit_payment_proof" class="form-input" accept="image/*">
                    </div>
                </div>

                {{-- Reference --}}
                <div class="form-group">
                    <label class="form-label" id="edit_reference_label">{{ $lang === 'en' ? 'Transaction ID' : 'ট্রানজেকশন আইডি' }}</label>
                    <input type="text" name="reference" id="edit_reference" class="form-input">
                </div>

                {{-- Note --}}
                <div class="form-group">
                    <label class="form-label">{{ $lang === 'en' ? 'Note (optional)' : 'মন্তব্য (ঐচ্ছিক)' }}</label>
                    <input type="text" name="note" id="edit_note" class="form-input">
                </div>

                <button type="submit" class="btn-submit btn-deposit" id="editSubmitBtn">
                    💾 {{ $lang === 'en' ? 'Save Changes' : 'পরিবর্তন সংরক্ষণ করুন' }}
                </button>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function autoFillReference() {
            const sender = document.getElementById('sender_number').value.trim();
            const refInput = document.getElementById('reference_input');
            if (!refInput.dataset.userTyped) {
                if (sender.length >= 3) {
                    const last3 = sender.slice(-3);
                    const today = new Date().toISOString().slice(0,10).replace(/-/g,'');
                    refInput.value = 'TXN' + today + '-' + last3;
                } else {
                    refInput.value = '';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const refInput = document.getElementById('reference_input');
            if (refInput) {
                refInput.addEventListener('input', function () {
                    if (this.value === '') {
                        delete this.dataset.userTyped;
                        autoFillReference();
                    } else {
                        this.dataset.userTyped = '1';
                    }
                });
            }
        });

        function switchTab(tab, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('tab-' + tab).classList.add('active');
        }

        // ── Real-time Withdraw Amount Validation ──────────────
        const AVAILABLE_BALANCE = {{ $availableBalance }};

        function checkWithdrawAmount() {
            const input  = document.getElementById('withdraw_amount');
            const errBox = document.getElementById('withdraw_amount_error');
            const btn    = document.getElementById('withdraw_submit_btn');
            const value  = parseFloat(input.value);

            if (input.value === '') {
                input.classList.remove('is-error');
                errBox.style.display = 'none';
                btn.disabled = false;
                btn.style.opacity = '1';
                return;
            }

            if (value > AVAILABLE_BALANCE) {
                input.classList.add('is-error');
                errBox.textContent = '{{ $lang === "en" ? "Amount exceeds available balance (৳" . number_format($availableBalance,0) . ")" : "উত্তোলনযোগ্য ব্যালেন্সের বেশি (৳" . number_format($availableBalance,0) . ")" }}';
                errBox.style.display = 'block';
                btn.disabled = true;
                btn.style.opacity = '0.5';
            } else if (value < 100) {
                input.classList.add('is-error');
                errBox.textContent = '{{ $lang === "en" ? "Minimum ৳100 required" : "সর্বনিম্ন ১০০ টাকা প্রয়োজন" }}';
                errBox.style.display = 'block';
                btn.disabled = true;
                btn.style.opacity = '0.5';
            } else {
                input.classList.remove('is-error');
                errBox.style.display = 'none';
                btn.disabled = false;
                btn.style.opacity = '1';
            }
        }

        function previewProof(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('proofImg').src = e.target.result;
                    document.getElementById('proofPreview').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        @if($errors->any() && old('_tab') === 'withdraw')
        switchTab('withdraw', document.querySelectorAll('.tab-btn')[1]);
        @endif

        function openEditModal(btn) {
            const d = btn.dataset;
            const isDeposit = d.type === 'deposit';

            document.getElementById('editForm').dataset.updateUrl = d.updateUrl;
            document.getElementById('edit_payment_method').value = d.payment_method;
            document.getElementById('edit_amount').value = d.amount;
            document.getElementById('edit_reference').value = d.reference;
            document.getElementById('edit_note').value = d.note;
            document.getElementById('edit_deposit_fields').style.display = isDeposit ? 'block' : 'none';
            document.getElementById('edit_cash_option').style.display = isDeposit ? 'block' : 'none';
            document.getElementById('edit_payment_proof').value = '';

            document.getElementById('edit_reference_label').textContent = isDeposit
                ? "{{ $lang === 'en' ? 'Transaction ID' : 'ট্রানজেকশন আইডি' }}"
                : "{{ $lang === 'en' ? 'bKash / Nagad / Bank Number' : 'bKash / Nagad / ব্যাংক নম্বর' }}";

            if (isDeposit) {
                document.getElementById('edit_transaction_date').value = d.transaction_date;
                document.getElementById('edit_sender_number').value = d.sender_number;
            }

            document.getElementById('editModalMsg').className = 'modal-msg';
            document.getElementById('editModalMsg').style.display = 'none';
            document.getElementById('editModal').classList.add('open');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('open');
        }

        document.getElementById('editForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const msgBox = document.getElementById('editModalMsg');
            const btn = document.getElementById('editSubmitBtn');
            const updateUrl = this.dataset.updateUrl;

            const formData = new FormData(this);
            formData.delete('_method');

            const csrfToken = document.querySelector('meta[name="csrf-token"]')
                ? document.querySelector('meta[name="csrf-token"]').content
                : formData.get('_token');

            btn.disabled = true;
            btn.style.opacity = '0.6';
            msgBox.className = 'modal-msg';
            msgBox.style.display = 'none';

            fetch(updateUrl, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: formData,
            })
                .then(res => res.text().then(text => ({ status: res.status, text })))
                .then(({ status, text }) => {
                    let data;
                    try {
                        data = JSON.parse(text);
                    } catch (err) {
                        msgBox.className = 'modal-msg error';
                        msgBox.textContent = 'Server error: ' + text.substring(0, 300);
                        msgBox.style.display = 'block';
                        return;
                    }

                    if (status === 200 && data.success) {
                        msgBox.className = 'modal-msg success';
                        msgBox.textContent = data.message;
                        msgBox.style.display = 'block';
                        setTimeout(() => location.reload(), 900);
                    } else {
                        const firstError = data.errors
                            ? Object.values(data.errors)[0][0]
                            : (data.message || 'ত্রুটি হয়েছে।');
                        msgBox.className = 'modal-msg error';
                        msgBox.textContent = firstError;
                        msgBox.style.display = 'block';
                    }
                })
                .catch(err => {
                    msgBox.className = 'modal-msg error';
                    msgBox.textContent = 'Network error: ' + err.message;
                    msgBox.style.display = 'block';
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.style.opacity = '1';
                });
        });
    </script>
@endpush
