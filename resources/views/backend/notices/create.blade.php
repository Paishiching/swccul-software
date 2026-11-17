@extends('backend.master')

@section('title', 'নোটিশ তৈরি')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-notices-create-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.notices.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="নতুন নোটিশ" data-en="New Notice">নতুন নোটিশ</h2>
                    <p style="font-size:11px;color:var(--text3)" data-bn="সদস্যদের জন্য নোটিশ তৈরি ও প্রকাশ করুন" data-en="Create and publish a notice for members">সদস্যদের জন্য নোটিশ তৈরি ও প্রকাশ করুন</p>
                </div>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;line-height:1.8;margin:0">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('backend.notices.store') }}">
            @csrf

            {{-- ══ শিরোনাম ══ --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-heading"></i>
                    <span data-bn="শিরোনাম" data-en="Title">শিরোনাম</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="শিরোনাম (বাংলা)" data-en="Title (Bengali)">শিরোনাম (বাংলা)</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="text" name="title_bn" value="{{ old('title_bn') }}" required
                                   class="f-input"
                                   data-placeholder-bn="বাংলায় শিরোনাম লিখুন" data-placeholder-en="Write title in Bengali"
                                   placeholder="বাংলায় শিরোনাম লিখুন">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="শিরোনাম (ইংরেজি)" data-en="Title (English)">শিরোনাম (ইংরেজি)</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   class="f-input"
                                   data-placeholder-bn="ইংরেজিতে শিরোনাম লিখুন" data-placeholder-en="Write title in English"
                                   placeholder="ইংরেজিতে শিরোনাম লিখুন">
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="বিস্তারিত (বাংলা)" data-en="Details (Bengali)">বিস্তারিত (বাংলা)</span>
                                <span class="req"> *</span>
                            </label>
                            <textarea name="body_bn" rows="3" required
                                      class="f-input f-textarea"
                                      data-placeholder-bn="বাংলায় বিস্তারিত লিখুন..." data-placeholder-en="Write details in Bengali..."
                                      placeholder="বাংলায় বিস্তারিত লিখুন...">{{ old('body_bn') }}</textarea>
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0;margin-top:12px">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="বিস্তারিত (ইংরেজি)" data-en="Details (English)">বিস্তারিত (ইংরেজি)</span>
                                <span class="req"> *</span>
                            </label>
                            <textarea name="body" rows="3" required
                                      class="f-input f-textarea"
                                      data-placeholder-bn="ইংরেজিতে বিস্তারিত লিখুন..." data-placeholder-en="Write details in English..."
                                      placeholder="ইংরেজিতে বিস্তারিত লিখুন...">{{ old('body') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══ ধরন ও অগ্রাধিকার ══ --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-tags"></i>
                    <span data-bn="ধরন ও অগ্রাধিকার" data-en="Type & Priority">ধরন ও অগ্রাধিকার</span>
                </div>
                <div class="section-body">

                    {{-- Type --}}
                    <input type="hidden" name="type" id="typeInput" value="{{ old('type', 'general') }}">
                    <label class="f-label" style="margin-bottom:8px">
                        <span data-bn="নোটিশের ধরন" data-en="Notice Type">নোটিশের ধরন</span>
                        <span class="req"> *</span>
                    </label>
                    <div class="type-toggle" id="typeToggle">
                        <button type="button" class="type-opt" data-type="general" onclick="setType('general')">
                            <i class="fas fa-bell"></i>
                            <span data-bn="সাধারণ" data-en="General">সাধারণ</span>
                        </button>
                        <button type="button" class="type-opt" data-type="meeting" onclick="setType('meeting')">
                            <i class="fas fa-users"></i>
                            <span data-bn="সভা" data-en="Meeting">সভা</span>
                        </button>
                        <button type="button" class="type-opt" data-type="payment" onclick="setType('payment')">
                            <i class="fas fa-money-bill-wave"></i>
                            <span data-bn="পেমেন্ট" data-en="Payment">পেমেন্ট</span>
                        </button>
                        <button type="button" class="type-opt" data-type="urgent" onclick="setType('urgent')">
                            <i class="fas fa-exclamation-circle"></i>
                            <span data-bn="জরুরি" data-en="Urgent">জরুরি</span>
                        </button>
                    </div>

                    <div style="height:14px"></div>

                    {{-- Priority --}}
                    <input type="hidden" name="priority" id="priorityInput" value="{{ old('priority', 'medium') }}">
                    <label class="f-label" style="margin-bottom:8px">
                        <span data-bn="অগ্রাধিকার" data-en="Priority">অগ্রাধিকার</span>
                        <span class="req"> *</span>
                    </label>
                    <div class="prio-toggle" id="prioToggle">
                        <button type="button" class="prio-opt" data-prio="low" onclick="setPriority('low')">
                            <i class="fas fa-arrow-down" style="font-size:11px"></i>
                            <span data-bn="কম" data-en="Low">কম</span>
                        </button>
                        <button type="button" class="prio-opt" data-prio="medium" onclick="setPriority('medium')">
                            <i class="fas fa-minus" style="font-size:11px"></i>
                            <span data-bn="মাঝারি" data-en="Medium">মাঝারি</span>
                        </button>
                        <button type="button" class="prio-opt" data-prio="high" onclick="setPriority('high')">
                            <i class="fas fa-arrow-up" style="font-size:11px"></i>
                            <span data-bn="উচ্চ" data-en="High">উচ্চ</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ══ তারিখ ══ --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-calendar-alt"></i>
                    <span data-bn="তারিখ" data-en="Date">তারিখ</span>
                </div>
                <div class="section-body">
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="নোটিশের তারিখ" data-en="Notice Date">নোটিশের তারিখ</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="date" name="notice_date"
                                   value="{{ old('notice_date', now()->toDateString()) }}"
                                   required class="f-input">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="মেয়াদ শেষ তারিখ" data-en="Expiry Date">মেয়াদ শেষ তারিখ</span>
                            </label>
                            <input type="date" name="expiry_date"
                                   value="{{ old('expiry_date') }}"
                                   class="f-input">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══ প্রকাশনা ══ --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-paper-plane"></i>
                    <span data-bn="প্রকাশনা" data-en="Publication">প্রকাশনা</span>
                </div>
                <div class="section-body" style="padding-bottom:6px">
                    <input type="hidden" name="is_active" id="isActiveInput" value="{{ old('is_active', '1') ? '1' : '0' }}">
                    <div class="pub-toggle" id="pubToggle" onclick="togglePublish()">
                        <div class="pub-toggle-track {{ old('is_active', '1') ? 'on' : '' }}" id="pubTrack">
                            <div class="pub-toggle-thumb"></div>
                        </div>
                        <div>
                            <div class="pub-label-text" id="pubLabelText"
                                 data-bn-on="এখনই প্রকাশ করুন" data-en-on="Publish Immediately"
                                 data-bn-off="খসড়া হিসেবে সংরক্ষণ" data-en-off="Save as Draft">
                                {{ old('is_active', '1') ? 'এখনই প্রকাশ করুন' : 'খসড়া হিসেবে সংরক্ষণ' }}
                            </div>
                            <div class="pub-label-sub" id="pubLabelSub"
                                 data-bn-on="নোটিশটি তাৎক্ষণিকভাবে দৃশ্যমান হবে" data-en-on="Notice will be visible immediately"
                                 data-bn-off="পরে প্রকাশ করা যাবে" data-en-off="Can be published later">
                                {{ old('is_active', '1') ? 'নোটিশটি তাৎক্ষণিকভাবে দৃশ্যমান হবে' : 'পরে প্রকাশ করা যাবে' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <a href="{{ route('backend.notices.index') }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                    <span data-bn="বাতিল করুন" data-en="Cancel">বাতিল করুন</span>
                </a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-paper-plane" style="font-size:13px"></i>
                    <span data-bn="নোটিশ প্রকাশ করুন" data-en="Publish Notice">নোটিশ প্রকাশ করুন</span>
                </button>
            </div>

        </form>
    </div>

    <script>
        // ── Type Toggle ──
        function setType(type) {
            document.getElementById('typeInput').value = type;
            document.querySelectorAll('#typeToggle .type-opt').forEach(btn => {
                btn.className = 'type-opt';
                if (btn.dataset.type === type) {
                    btn.classList.add('active-' + type);
                }
            });
        }

        // ── Priority Toggle ──
        function setPriority(prio) {
            document.getElementById('priorityInput').value = prio;
            document.querySelectorAll('#prioToggle .prio-opt').forEach(btn => {
                btn.className = 'prio-opt';
                if (btn.dataset.prio === prio) {
                    btn.classList.add('active-' + prio);
                }
            });
        }

        // ── Publish Toggle ──
        function togglePublish() {
            const input = document.getElementById('isActiveInput');
            const track = document.getElementById('pubTrack');
            const labelText = document.getElementById('pubLabelText');
            const labelSub  = document.getElementById('pubLabelSub');
            const lang = localStorage.getItem('lang') || 'bn';

            const isOn = input.value === '1';
            input.value = isOn ? '0' : '1';
            track.classList.toggle('on', !isOn);

            const state = !isOn ? 'on' : 'off';
            labelText.textContent = labelText.dataset[lang + '-' + state] || labelText.dataset['bn-' + state];
            labelSub.textContent  = labelSub.dataset[lang + '-' + state]  || labelSub.dataset['bn-' + state];
        }

        // ── Language + Placeholder sync ──
        (function(){
            function syncAll(){
                const lang = localStorage.getItem('lang') || 'bn';
                document.querySelectorAll('[data-placeholder-bn]').forEach(el => {
                    el.placeholder = lang === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderBn;
                });
                // Sync publish label
                const input = document.getElementById('isActiveInput');
                const state = input.value === '1' ? 'on' : 'off';
                const labelText = document.getElementById('pubLabelText');
                const labelSub  = document.getElementById('pubLabelSub');
                if (labelText) labelText.textContent = labelText.dataset[lang + '-' + state] || labelText.dataset['bn-' + state];
                if (labelSub)  labelSub.textContent  = labelSub.dataset[lang + '-' + state]  || labelSub.dataset['bn-' + state];
            }
            syncAll();
            const orig = window.changeLanguage;
            window.changeLanguage = function(lang){ if(orig) orig(lang); syncAll(); };
        })();

        // ── Init ──
        setType('{{ old('type', 'general') }}');
        setPriority('{{ old('priority', 'medium') }}');
    </script>

@endsection
