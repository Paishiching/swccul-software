@extends('backend.master')

@section('title', 'সদস্য তথ্য সম্পাদনা')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-members-edit-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.members.show', $member) }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;transition:all .15s;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="সদস্য তথ্য সম্পাদনা" data-en="Edit Member">সদস্য তথ্য সম্পাদনা</h2>
                        <span class="member-id-badge">
                            <i class="fas fa-id-card" style="font-size:10px"></i>
                            {{ $member->member_id }}
                        </span>
                    </div>
                    <p style="font-size:11px;color:var(--text3)" data-bn="তথ্য পরিবর্তন করে সংরক্ষণ করুন" data-en="Modify and save the information">তথ্য পরিবর্তন করে সংরক্ষণ করুন</p>
                </div>
            </div>

            {{-- Password Change Button --}}
            <button type="button" class="btn-pwd" id="openPwdModal"
                    data-bn="পাসওয়ার্ড পরিবর্তন" data-en="Change Password">
                <i class="fas fa-key" style="font-size:11px"></i>
                <span data-bn="পাসওয়ার্ড পরিবর্তন" data-en="Change Password">পাসওয়ার্ড পরিবর্তন</span>
            </button>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;line-height:1.8;margin:0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Success flash (password changed) --}}
        @if(session('success'))
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--green-bg,rgba(34,197,94,.1));border:1px solid rgba(34,197,94,.25);border-radius:var(--r);margin-bottom:14px;align-items:center">
                <i class="fas fa-check-circle" style="color:#22c55e;flex-shrink:0"></i>
                <span style="font-size:13px;color:#22c55e">{{ session('success') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('backend.members.update', $member) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- ব্যক্তিগত তথ্য --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-user-circle"></i>
                    <span data-bn="ব্যক্তিগত তথ্য" data-en="Personal Information">ব্যক্তিগত তথ্য</span>
                </div>
                <div class="section-body">

                    {{-- সদস্য আইডি --}}
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="সদস্য আইডি" data-en="Member ID">সদস্য আইডি</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="text" name="member_id"
                                   value="{{ old('member_id', $member->member_id) }}"
                                   required class="f-input"
                                   style="font-family:var(--mono);font-weight:700;letter-spacing:.05em"
                                   placeholder="TWSC-0001">
                            <span style="font-size:10px;color:var(--text3);margin-top:4px;display:block">
                                পরিবর্তন করলে unique হতে হবে
                            </span>
                        </div>
                        <div class="f-col" style="visibility:hidden"></div>
                    </div>

                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="নাম (ইংরেজি)" data-en="Name (English)">নাম (ইংরেজি)</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $member->name) }}" required
                                   class="f-input" placeholder="Full name in English">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="নাম (বাংলা)" data-en="Name (Bangla)">নাম (বাংলা)</span>
                            </label>
                            <input type="text" name="name_bn" value="{{ old('name_bn', $member->name_bn) }}"
                                   class="f-input"
                                   data-placeholder-bn="পূর্ণ নাম বাংলায়" data-placeholder-en="Full name in Bangla"
                                   placeholder="পূর্ণ নাম বাংলায়">
                        </div>
                    </div>

                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="মোবাইল নম্বর" data-en="Mobile Number">মোবাইল নম্বর</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="tel" name="phone" value="{{ old('phone', $member->phone) }}" required
                                   class="f-input" placeholder="01X-XXXXXXXX">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="ইমেইল ঠিকানা" data-en="Email Address">ইমেইল ঠিকানা</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $member->email) }}"
                                   class="f-input" placeholder="example@email.com">
                        </div>
                    </div>

                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="জাতীয় পরিচয়পত্র নম্বর" data-en="National ID Number">জাতীয় পরিচয়পত্র নম্বর</span>
                            </label>
                            <input type="text" name="nid" value="{{ old('nid', $member->nid) }}"
                                   class="f-input" inputmode="numeric"
                                   data-placeholder-bn="NID নম্বর লিখুন" data-placeholder-en="Enter NID number"
                                   placeholder="NID নম্বর লিখুন">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="জন্ম তারিখ" data-en="Date of Birth">জন্ম তারিখ</span>
                            </label>
                            <input type="date" name="date_of_birth"
                                   value="{{ old('date_of_birth', optional($member->date_of_birth)->toDateString()) }}"
                                   class="f-input">
                        </div>
                    </div>

                    <div class="f-row">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="ঠিকানা" data-en="Address">ঠিকানা</span>
                            </label>
                            <textarea name="address" rows="2"
                                      class="f-input f-textarea"
                                      data-placeholder-bn="পূর্ণ ঠিকানা লিখুন..." data-placeholder-en="Enter full address..."
                                      placeholder="পূর্ণ ঠিকানা লিখুন...">{{ old('address', $member->address) }}</textarea>
                        </div>
                    </div>

                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="যোগদানের তারিখ" data-en="Joining Date">যোগদানের তারিখ</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="date" name="joining_date"
                                   value="{{ old('joining_date', optional($member->joining_date)->toDateString()) }}"
                                   required class="f-input">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="প্রোফাইল ছবি" data-en="Profile Photo">প্রোফাইল ছবি</span>
                            </label>
                            <div class="photo-preview-wrap">
                                @if($member->photo)
                                    <img src="{{ Storage::url($member->photo) }}"
                                         alt="Current photo"
                                         class="current-photo"
                                         id="photo-preview">
                                @else
                                    <div style="width:64px;height:64px;border-radius:var(--r);background:var(--bg3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="fas fa-user" style="font-size:22px;color:var(--text3)"></i>
                                    </div>
                                @endif
                                <label class="upload-area" style="padding:12px">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p id="photo-label" data-bn="নতুন ছবি আপলোড করুন" data-en="Upload New Photo">নতুন ছবি আপলোড করুন</p>
                                    <span data-bn="JPG, PNG — সর্বোচ্চ ২ MB" data-en="JPG, PNG — Max 2 MB">JPG, PNG — সর্বোচ্চ ২ MB</span>
                                    <input type="file" name="photo" accept="image/*" style="display:none"
                                           id="photo-input">
                                </label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- অবস্থা --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-toggle-on"></i>
                    <span data-bn="সদস্যের অবস্থা" data-en="Member Status">সদস্যের অবস্থা</span>
                </div>
                <div class="section-body" style="padding-bottom:16px">
                    <div class="status-opts">

                        <input type="radio" name="status" id="s-active" value="active" class="status-opt"
                            {{ old('status', $member->status) === 'active' ? 'checked' : '' }}>
                        <label for="s-active" class="status-lbl">
                            <span class="status-dot status-dot-active"></span>
                            <span data-bn="সক্রিয়" data-en="Active">সক্রিয়</span>
                        </label>

                        <input type="radio" name="status" id="s-inactive" value="inactive" class="status-opt"
                            {{ old('status', $member->status) === 'inactive' ? 'checked' : '' }}>
                        <label for="s-inactive" class="status-lbl">
                            <span class="status-dot status-dot-inactive"></span>
                            <span data-bn="নিষ্ক্রিয়" data-en="Inactive">নিষ্ক্রিয়</span>
                        </label>

                        <input type="radio" name="status" id="s-pending" value="pending" class="status-opt"
                            {{ old('status', $member->status) === 'pending' ? 'checked' : '' }}>
                        <label for="s-pending" class="status-lbl">
                            <span class="status-dot status-dot-pending"></span>
                            <span data-bn="অপেক্ষমাণ" data-en="Pending">অপেক্ষমাণ</span>
                        </label>

                    </div>
                </div>
            </div>

            {{-- নমিনির তথ্য --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-user-check"></i>
                    <span data-bn="নমিনির তথ্য" data-en="Nominee Information">নমিনির তথ্য</span>
                </div>
                <div class="section-body">
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="নমিনির নাম" data-en="Nominee Name">নমিনির নাম</span>
                            </label>
                            <input type="text" name="nominee_name" value="{{ old('nominee_name', $member->nominee_name) }}"
                                   class="f-input"
                                   data-placeholder-bn="পূর্ণ নাম" data-placeholder-en="Full name"
                                   placeholder="পূর্ণ নাম">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="নমিনির ফোন" data-en="Nominee Phone">নমিনির ফোন</span>
                            </label>
                            <input type="tel" name="nominee_phone" value="{{ old('nominee_phone', $member->nominee_phone) }}"
                                   class="f-input" placeholder="01X-XXXXXXXX">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="সম্পর্ক" data-en="Relationship">সম্পর্ক</span>
                            </label>
                            <input type="text" name="nominee_relation" value="{{ old('nominee_relation', $member->nominee_relation) }}"
                                   class="f-input"
                                   data-placeholder-bn="যেমন: স্বামী, পিতা" data-placeholder-en="e.g. Husband, Father"
                                   placeholder="যেমন: স্বামী, পিতা">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <a href="{{ route('backend.members.show', $member) }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                    <span data-bn="বাতিল করুন" data-en="Cancel">বাতিল করুন</span>
                </a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-save" style="font-size:13px"></i>
                    <span data-bn="পরিবর্তন সংরক্ষণ করুন" data-en="Save Changes">পরিবর্তন সংরক্ষণ করুন</span>
                </button>
            </div>

        </form>


        {{-- ══════════════════════════════════════════════
             Password Change Modal
        ══════════════════════════════════════════════ --}}
        <div class="pwd-backdrop" id="pwdBackdrop" role="dialog" aria-modal="true" aria-labelledby="pwdModalTitle">

            <div class="pwd-modal" id="pwdModal">

                {{-- Header --}}
                <div class="pwd-modal-head">
                    <div class="pwd-modal-head-left">
                        <div class="pwd-modal-icon">
                            <i class="fas fa-key"></i>
                        </div>
                        <div>
                            <div class="pwd-modal-title" id="pwdModalTitle"
                                 data-bn="পাসওয়ার্ড পরিবর্তন" data-en="Change Password">পাসওয়ার্ড পরিবর্তন</div>
                            <div class="pwd-modal-sub">
                                <span style="font-weight:600;color:var(--text2)">{{ $member->name }}</span>
                                &nbsp;·&nbsp;{{ $member->member_id }}
                            </div>
                        </div>
                    </div>
                    <button type="button" class="pwd-modal-close" id="closePwdModal" aria-label="Close">
                        <i class="fas fa-times" style="font-size:13px"></i>
                    </button>
                </div>

                {{-- Body --}}
                <div class="pwd-modal-body">

                    {{-- Alert area --}}
                    <div class="pwd-alert" id="pwdAlert"></div>

                    <form method="POST"
                          action="{{ route('backend.members.update-password', $member) }}"
                          id="pwdForm"
                          autocomplete="off">
                        @csrf
                        @method('PATCH')

                        {{-- New Password --}}
                        <div style="margin-bottom:14px">
                            <label class="f-label" for="new_password">
                                <span data-bn="নতুন পাসওয়ার্ড" data-en="New Password">নতুন পাসওয়ার্ড</span>
                                <span class="req"> *</span>
                            </label>
                            <div class="pwd-field-wrap">
                                <input type="password" name="new_password" id="new_password"
                                       class="f-input"
                                       autocomplete="new-password"
                                       data-placeholder-bn="কমপক্ষে ৬ অক্ষর" data-placeholder-en="Minimum 6 characters"
                                       placeholder="কমপক্ষে ৬ অক্ষর"
                                       minlength="6" required>
                                <button type="button" class="pwd-eye" data-target="new_password" tabindex="-1">
                                    <i class="fas fa-eye" style="font-size:13px"></i>
                                </button>
                            </div>
                            {{-- Strength bar --}}
                            <div class="strength-wrap">
                                <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                                <div class="strength-text" id="strengthText"></div>
                            </div>
                        </div>

                        {{-- Confirm Password --}}
                        <div style="margin-bottom:4px">
                            <label class="f-label" for="new_password_confirmation">
                                <span data-bn="পাসওয়ার্ড নিশ্চিত করুন" data-en="Confirm Password">পাসওয়ার্ড নিশ্চিত করুন</span>
                                <span class="req"> *</span>
                            </label>
                            <div class="pwd-field-wrap">
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                       class="f-input"
                                       autocomplete="new-password"
                                       data-placeholder-bn="আবার পাসওয়ার্ড লিখুন" data-placeholder-en="Re-enter password"
                                       placeholder="আবার পাসওয়ার্ড লিখুন"
                                       required>
                                <button type="button" class="pwd-eye" data-target="new_password_confirmation" tabindex="-1">
                                    <i class="fas fa-eye" style="font-size:13px"></i>
                                </button>
                            </div>
                            <div class="match-hint" id="matchHint"></div>
                        </div>

                        {{-- Info note --}}
                        <div style="display:flex;align-items:flex-start;gap:7px;padding:9px 11px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--r);margin-top:12px">
                            <i class="fas fa-info-circle" style="font-size:11px;color:var(--text3);margin-top:1px;flex-shrink:0"></i>
                            <span style="font-size:11px;color:var(--text3);line-height:1.6"
                                  data-bn="পরিবর্তনের পর সদস্যকে নতুন পাসওয়ার্ড জানাতে ভুলবেন না।"
                                  data-en="After changing, make sure to inform the member of their new password.">
                                পরিবর্তনের পর সদস্যকে নতুন পাসওয়ার্ড জানাতে ভুলবেন না।
                            </span>
                        </div>

                    </form>
                </div>

                {{-- Footer --}}
                <div class="pwd-modal-footer">
                    <button type="button" id="cancelPwdBtn"
                            style="padding:8px 16px;background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);font-size:13px;font-weight:600;color:var(--text2);cursor:pointer;font-family:var(--font);transition:all .15s"
                            onmouseover="this.style.background='var(--bg3)'"
                            onmouseout="this.style.background='var(--bg2)'">
                        <span data-bn="বাতিল" data-en="Cancel">বাতিল</span>
                    </button>
                    <button type="button" id="submitPwdBtn"
                            style="display:inline-flex;align-items:center;gap:7px;padding:8px 18px;background:var(--orange,#f97316);border:none;border-radius:var(--r);font-size:13px;font-weight:600;color:#fff;cursor:pointer;font-family:var(--font);transition:all .15s"
                            onmouseover="this.style.background='#e06010'"
                            onmouseout="this.style.background='var(--orange,#f97316)'">
                        <i class="fas fa-save" style="font-size:12px" id="pwdBtnIcon"></i>
                        <span data-bn="পাসওয়ার্ড পরিবর্তন করুন" data-en="Change Password" id="pwdBtnText">পাসওয়ার্ড পরিবর্তন করুন</span>
                    </button>
                </div>

            </div>
        </div>{{-- /.pwd-backdrop --}}


        <script>
            (function () {

                /* ── Photo preview ─────────────────────────── */
                const photoInput = document.getElementById('photo-input');
                const photoLabel = document.getElementById('photo-label');
                const photoPreview = document.getElementById('photo-preview');

                if (photoInput) {
                    photoInput.addEventListener('change', function () {
                        const file = this.files[0];
                        if (!file) return;
                        if (photoLabel) photoLabel.textContent = file.name;
                        if (photoPreview) {
                            const reader = new FileReader();
                            reader.onload = e => { photoPreview.src = e.target.result; };
                            reader.readAsDataURL(file);
                        }
                    });
                }

                /* ── Language placeholders ─────────────────── */
                function syncPlaceholders() {
                    const lang = localStorage.getItem('lang') || 'bn';
                    document.querySelectorAll('[data-placeholder-bn]').forEach(el => {
                        el.placeholder = lang === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderBn;
                    });
                    if (photoLabel) {
                        const defaultText = lang === 'en' ? 'Upload New Photo' : 'নতুন ছবি আপলোড করুন';
                        if (!photoInput || !photoInput.files.length) {
                            photoLabel.textContent = defaultText;
                        }
                    }
                }
                syncPlaceholders();
                const orig = window.changeLanguage;
                window.changeLanguage = function (lang) {
                    if (orig) orig(lang);
                    syncPlaceholders();
                };

                /* ══════════════════════════════════════════════
                   Password Modal Logic
                ══════════════════════════════════════════════ */
                const backdrop    = document.getElementById('pwdBackdrop');
                const openBtn     = document.getElementById('openPwdModal');
                const closeBtn    = document.getElementById('closePwdModal');
                const cancelBtn   = document.getElementById('cancelPwdBtn');
                const submitBtn   = document.getElementById('submitPwdBtn');
                const pwdForm     = document.getElementById('pwdForm');
                const pwdAlert    = document.getElementById('pwdAlert');
                const newPwd      = document.getElementById('new_password');
                const confirmPwd  = document.getElementById('new_password_confirmation');
                const strengthFill= document.getElementById('strengthFill');
                const strengthText= document.getElementById('strengthText');
                const matchHint   = document.getElementById('matchHint');
                const pwdBtnIcon  = document.getElementById('pwdBtnIcon');
                const pwdBtnText  = document.getElementById('pwdBtnText');

                /* Open / Close */
                function openModal() {
                    backdrop.classList.add('open');
                    newPwd.focus();
                }
                function closeModal() {
                    backdrop.classList.remove('open');
                    pwdForm.reset();
                    resetStrength();
                    matchHint.style.display = 'none';
                    pwdAlert.className = 'pwd-alert';
                    pwdAlert.innerHTML = '';
                }

                openBtn.addEventListener('click', openModal);
                closeBtn.addEventListener('click', closeModal);
                cancelBtn.addEventListener('click', closeModal);
                backdrop.addEventListener('click', e => { if (e.target === backdrop) closeModal(); });
                document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

                /* ── Strength meter ──────────────────────── */
                function calcStrength(val) {
                    let score = 0;
                    if (val.length >= 6)  score++;
                    if (val.length >= 10) score++;
                    if (/[A-Z]/.test(val)) score++;
                    if (/[0-9]/.test(val)) score++;
                    if (/[^A-Za-z0-9]/.test(val)) score++;
                    return score;
                }

                function resetStrength() {
                    strengthFill.style.width = '0';
                    strengthFill.style.background = 'transparent';
                    strengthText.textContent = '';
                }

                newPwd.addEventListener('input', function () {
                    const val = this.value;
                    if (!val) { resetStrength(); return; }
                    const score = calcStrength(val);
                    const pct   = Math.min(score * 20, 100);
                    const lang  = localStorage.getItem('lang') || 'bn';

                    let color, label;
                    if (score <= 1)      { color='#f87171'; label = lang==='en'?'Weak':'দুর্বল' }
                    else if (score <= 2) { color='#fb923c'; label = lang==='en'?'Fair':'মোটামুটি' }
                    else if (score <= 3) { color='#facc15'; label = lang==='en'?'Good':'ভালো' }
                    else if (score <= 4) { color='#4ade80'; label = lang==='en'?'Strong':'শক্তিশালী' }
                    else                 { color='#22c55e'; label = lang==='en'?'Very Strong':'অত্যন্ত শক্তিশালী' }

                    strengthFill.style.width     = pct + '%';
                    strengthFill.style.background= color;
                    strengthText.textContent      = label;
                    strengthText.style.color      = color;

                    checkMatch();
                });

                /* ── Match indicator ─────────────────────── */
                function checkMatch() {
                    const a = newPwd.value, b = confirmPwd.value;
                    if (!b) { matchHint.style.display='none'; return; }
                    const lang = localStorage.getItem('lang') || 'bn';
                    matchHint.style.display = 'flex';
                    if (a === b) {
                        matchHint.className = 'match-hint match-ok';
                        matchHint.innerHTML = `<i class="fas fa-check-circle" style="font-size:10px"></i>${lang==='en'?'Passwords match':'পাসওয়ার্ড মিলেছে'}`;
                    } else {
                        matchHint.className = 'match-hint match-no';
                        matchHint.innerHTML = `<i class="fas fa-times-circle" style="font-size:10px"></i>${lang==='en'?'Passwords do not match':'পাসওয়ার্ড মেলেনি'}`;
                    }
                }
                confirmPwd.addEventListener('input', checkMatch);

                /* ── Eye toggle ──────────────────────────── */
                document.querySelectorAll('.pwd-eye').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const target = document.getElementById(this.dataset.target);
                        const icon   = this.querySelector('i');
                        if (target.type === 'password') {
                            target.type = 'text';
                            icon.classList.replace('fa-eye', 'fa-eye-slash');
                        } else {
                            target.type = 'password';
                            icon.classList.replace('fa-eye-slash', 'fa-eye');
                        }
                    });
                });

                /* ── Submit ──────────────────────────────── */
                function showAlert(type, msg) {
                    pwdAlert.className = 'pwd-alert ' + type;
                    pwdAlert.innerHTML = `<i class="fas fa-${type==='success'?'check-circle':'exclamation-circle'}" style="font-size:13px;flex-shrink:0"></i><span>${msg}</span>`;
                }

                function setLoading(on) {
                    submitBtn.disabled = on;
                    pwdBtnIcon.className = on ? 'fas fa-spinner fa-spin' : 'fas fa-save';
                    const lang = localStorage.getItem('lang') || 'bn';
                    pwdBtnText.textContent = on
                        ? (lang==='en' ? 'Saving...' : 'সংরক্ষণ হচ্ছে...')
                        : (lang==='en' ? 'Change Password' : 'পাসওয়ার্ড পরিবর্তন করুন');
                    pwdBtnIcon.style.fontSize = '12px';
                }

                submitBtn.addEventListener('click', function () {
                    const lang = localStorage.getItem('lang') || 'bn';
                    pwdAlert.className = 'pwd-alert';

                    if (!newPwd.value || newPwd.value.length < 6) {
                        showAlert('error', lang==='en'?'Password must be at least 6 characters.':'পাসওয়ার্ড কমপক্ষে ৬ অক্ষর হতে হবে।');
                        newPwd.focus(); return;
                    }
                    if (newPwd.value !== confirmPwd.value) {
                        showAlert('error', lang==='en'?'Passwords do not match.':'পাসওয়ার্ড দুটি মেলেনি।');
                        confirmPwd.focus(); return;
                    }

                    setLoading(true);

                    const formData = new FormData(pwdForm);

                    fetch(pwdForm.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: formData,
                    })
                        .then(async res => {
                            setLoading(false);
                            if (res.ok || res.redirected) {
                                showAlert('success', lang==='en'?'Password changed successfully!':'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে!');
                                pwdForm.reset();
                                resetStrength();
                                matchHint.style.display='none';
                                setTimeout(closeModal, 1800);
                            } else {
                                const data = await res.json().catch(() => null);
                                const msg  = data?.errors?.new_password?.[0]
                                    || (lang==='en'?'Something went wrong. Please try again.':'কিছু একটা ভুল হয়েছে। আবার চেষ্টা করুন।');
                                showAlert('error', msg);
                            }
                        })
                        .catch(() => {
                            setLoading(false);
                            const lang2 = localStorage.getItem('lang') || 'bn';
                            showAlert('error', lang2==='en'?'Network error. Please try again.':'নেটওয়ার্ক সমস্যা। আবার চেষ্টা করুন।');
                        });
                });

                /* Enter key in modal submits */
                [newPwd, confirmPwd].forEach(el => {
                    el.addEventListener('keydown', e => {
                        if (e.key === 'Enter') { e.preventDefault(); submitBtn.click(); }
                    });
                });

            })();
        </script>

    </div>

@endsection
