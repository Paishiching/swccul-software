@extends('backend.master')

@section('title', 'নতুন সদস্য নিবন্ধন')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-members-create-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.members.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;transition:all .15s;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="নতুন সদস্য নিবন্ধন" data-en="New Member Registration">নতুন সদস্য নিবন্ধন</h2>
                    <p style="font-size:11px;color:var(--text3)" data-bn="সকল তথ্য সঠিকভাবে পূরণ করুন" data-en="Fill all information correctly">সকল তথ্য সঠিকভাবে পূরণ করুন</p>
                </div>
            </div>

            {{-- Progress Steps --}}
            <div class="prog-steps">
                <div class="step-item">
                    <div class="step-num" style="background:var(--blue);color:#fff">1</div>
                    <span class="step-label" style="font-weight:600;color:var(--blue)" data-bn="ব্যক্তিগত" data-en="Personal">ব্যক্তিগত</span>
                </div>
                <div class="step-line"></div>
                <div class="step-item">
                    <div class="step-num" style="background:var(--blue-bg);border:1.5px solid var(--blue);color:var(--blue)">2</div>
                    <span class="step-label" style="color:var(--blue)" data-bn="নমিনি" data-en="Nominee">নমিনি</span>
                </div>
                <div class="step-line"></div>
                <div class="step-item">
                    <div class="step-num" style="background:var(--bg3);border:1px solid var(--border);color:var(--text3)">3</div>
                    <span class="step-label" style="color:var(--text3)" data-bn="নিশ্চিত" data-en="Confirm">নিশ্চিত</span>
                </div>
            </div>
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

        <form method="POST" action="{{ route('backend.members.store') }}" enctype="multipart/form-data">
            @csrf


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
                            <div style="display:flex;gap:6px">
                                <input type="text" name="member_id" id="memberIdField"
                                       value="{{ old('member_id', $nextMemberId) }}"
                                       required class="f-input"
                                       style="font-family:var(--mono);font-weight:700;letter-spacing:.05em"
                                       placeholder="MEM-0001">
                                <button type="button" onclick="regenerateId()"
                                        style="flex-shrink:0;padding:9px 12px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--r);color:var(--text2);cursor:pointer;font-size:12px;white-space:nowrap;transition:all .15s"
                                        onmouseover="this.style.background='var(--bg4)';this.style.color='var(--text)'"
                                        onmouseout="this.style.background='var(--bg3)';this.style.color='var(--text2)'"
                                        title="পুনরায় তৈরি করুন">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            <span style="font-size:10px;color:var(--text3);margin-top:4px;display:block">
            স্বয়ংক্রিয়ভাবে তৈরি হয়েছে — প্রয়োজনে পরিবর্তন করুন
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
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="f-input" placeholder="Full name in English">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="নাম (বাংলা)" data-en="Name (Bangla)">নাম (বাংলা)</span>
                            </label>
                            <input type="text" name="name_bn" value="{{ old('name_bn') }}"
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
                            <input type="tel" name="phone" value="{{ old('phone') }}" required
                                   class="f-input" placeholder="01X-XXXXXXXX">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="ইমেইল ঠিকানা" data-en="Email Address">ইমেইল ঠিকানা</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="f-input" placeholder="example@email.com">
                        </div>
                    </div>

                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="জাতীয় পরিচয়পত্র নম্বর" data-en="National ID Number">জাতীয় পরিচয়পত্র নম্বর</span>
                            </label>
                            <input type="text" name="nid" value="{{ old('nid') }}"
                                   class="f-input" inputmode="numeric"
                                   data-placeholder-bn="NID নম্বর লিখুন" data-placeholder-en="Enter NID number"
                                   placeholder="NID নম্বর লিখুন">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="জন্ম তারিখ" data-en="Date of Birth">জন্ম তারিখ</span>
                            </label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="f-input">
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
                                      placeholder="পূর্ণ ঠিকানা লিখুন...">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="যোগদানের তারিখ" data-en="Joining Date">যোগদানের তারিখ</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="date" name="joining_date"
                                   value="{{ old('joining_date', now()->toDateString()) }}" required class="f-input">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="প্রোফাইল ছবি" data-en="Profile Photo">প্রোফাইল ছবি</span>
                            </label>
                            <label class="upload-area">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p data-bn="ছবি আপলোড করুন" data-en="Upload Photo">ছবি আপলোড করুন</p>
                                <span data-bn="JPG, PNG — সর্বোচ্চ ২ MB" data-en="JPG, PNG — Max 2 MB">JPG, PNG — সর্বোচ্চ ২ MB</span>
                                <input type="file" name="photo" accept="image/*" style="display:none"
                                       onchange="this.parentElement.querySelector('p').textContent=this.files[0]?.name||'ছবি আপলোড করুন'">
                            </label>
                        </div>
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
                            <input type="text" name="nominee_name" value="{{ old('nominee_name') }}"
                                   class="f-input"
                                   data-placeholder-bn="পূর্ণ নাম" data-placeholder-en="Full name"
                                   placeholder="পূর্ণ নাম">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="নমিনির ফোন" data-en="Nominee Phone">নমিনির ফোন</span>
                            </label>
                            <input type="tel" name="nominee_phone" value="{{ old('nominee_phone') }}"
                                   class="f-input" placeholder="01X-XXXXXXXX">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="সম্পর্ক" data-en="Relationship">সম্পর্ক</span>
                            </label>
                            <input type="text" name="nominee_relation" value="{{ old('nominee_relation') }}"
                                   class="f-input"
                                   data-placeholder-bn="যেমন: স্বামী, পিতা" data-placeholder-en="e.g. Husband, Father"
                                   placeholder="যেমন: স্বামী, পিতা">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <a href="{{ route('backend.members.index') }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                    <span data-bn="বাতিল করুন" data-en="Cancel">বাতিল করুন</span>
                </a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-check-circle" style="font-size:13px"></i>
                    <span data-bn="সদস্য নিবন্ধন করুন" data-en="Register Member">সদস্য নিবন্ধন করুন</span>
                </button>
            </div>

        </form>

        <script>
            function regenerateId() {
                fetch('{{ route("backend.members.nextId") }}')
                    .then(r => r.json())
                    .then(d => {
                        document.getElementById('memberIdField').value = d.member_id;
                    });
            }
            (function() {
                function syncPlaceholders() {
                    const lang = localStorage.getItem('lang') || 'bn';
                    document.querySelectorAll('[data-placeholder-bn]').forEach(el => {
                        el.placeholder = lang === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderBn;
                    });
                }
                syncPlaceholders();
                const orig = window.changeLanguage;
                window.changeLanguage = function(lang) {
                    if (orig) orig(lang);
                    syncPlaceholders();
                };
            })();
        </script>

    </div>

@endsection
