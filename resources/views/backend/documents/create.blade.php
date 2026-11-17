@extends('backend.master')

@section('title', 'ডকুমেন্ট আপলোড')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-documents-create-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.documents.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="নতুন ডকুমেন্ট" data-en="New Document">নতুন ডকুমেন্ট</h2>
                    <p style="font-size:11px;color:var(--text3)" data-bn="সংবিধান / গঠনতন্ত্র PDF আপলোড করুন" data-en="Upload constitution / bylaw PDF">সংবিধান / গঠনতন্ত্র PDF আপলোড করুন</p>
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

        <form method="POST" action="{{ route('backend.documents.store') }}" enctype="multipart/form-data">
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
                                <span data-bn="শিরোনাম (ইংরেজি)" data-en="Title (English)">শিরোনাম (ইংরেজি)</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   class="f-input"
                                   data-placeholder-bn="ইংরেজিতে শিরোনাম লিখুন" data-placeholder-en="Write title in English"
                                   placeholder="ইংরেজিতে শিরোনাম লিখুন">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="শিরোনাম (বাংলা)" data-en="Title (Bengali)">শিরোনাম (বাংলা)</span>
                            </label>
                            <input type="text" name="title_bn" value="{{ old('title_bn') }}"
                                   class="f-input"
                                   data-placeholder-bn="বাংলায় শিরোনাম লিখুন" data-placeholder-en="Write title in Bengali"
                                   placeholder="বাংলায় শিরোনাম লিখুন">
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="বিবরণ" data-en="Description">বিবরণ</span>
                            </label>
                            <textarea name="description" rows="3"
                                      class="f-input f-textarea"
                                      data-placeholder-bn="সংক্ষিপ্ত বিবরণ লিখুন..." data-placeholder-en="Write a short description..."
                                      placeholder="সংক্ষিপ্ত বিবরণ লিখুন...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══ ধরন ══ --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-tags"></i>
                    <span data-bn="ধরন" data-en="Type">ধরন</span>
                </div>
                <div class="section-body">
                    <input type="hidden" name="type" id="typeInput" value="{{ old('type', 'constitution') }}">
                    <label class="f-label" style="margin-bottom:8px">
                        <span data-bn="ডকুমেন্টের ধরন" data-en="Document Type">ডকুমেন্টের ধরন</span>
                        <span class="req"> *</span>
                    </label>
                    <div class="type-toggle" id="typeToggle">
                        <button type="button" class="type-opt" data-type="constitution" onclick="setType('constitution')">
                            <i class="fas fa-scroll"></i>
                            <span data-bn="সংবিধান" data-en="Constitution">সংবিধান</span>
                        </button>
                        <button type="button" class="type-opt" data-type="bylaw" onclick="setType('bylaw')">
                            <i class="fas fa-gavel"></i>
                            <span data-bn="গঠনতন্ত্র" data-en="Bylaw">গঠনতন্ত্র</span>
                        </button>
                        <button type="button" class="type-opt" data-type="notice" onclick="setType('notice')">
                            <i class="fas fa-bullhorn"></i>
                            <span data-bn="নোটিশ" data-en="Notice">নোটিশ</span>
                        </button>
                        <button type="button" class="type-opt" data-type="other" onclick="setType('other')">
                            <i class="fas fa-file"></i>
                            <span data-bn="অন্যান্য" data-en="Other">অন্যান্য</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ══ ফাইল ══ --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-file-pdf"></i>
                    <span data-bn="PDF ফাইল" data-en="PDF File">PDF ফাইল</span>
                </div>
                <div class="section-body">
                    <label class="f-label">
                        <span data-bn="ফাইল নির্বাচন করুন" data-en="Select File">ফাইল নির্বাচন করুন</span>
                        <span class="req"> *</span>
                    </label>
                    <div class="file-drop" id="fileDrop">
                        <input type="file" name="file" id="fileInput" accept="application/pdf" required onchange="showFile(this)">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <div class="fd-text" data-bn="PDF ফাইল আপলোড করতে ক্লিক করুন" data-en="Click to upload PDF">PDF ফাইল আপলোড করতে ক্লিক করুন</div>
                        <div class="fd-sub" data-bn="সর্বোচ্চ সাইজ 10MB" data-en="Max size 10MB">সর্বোচ্চ সাইজ 10MB</div>
                    </div>
                    <div class="file-picked" id="filePicked">
                        <i class="fas fa-check-circle"></i>
                        <span id="fileName"></span>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <a href="{{ route('backend.documents.index') }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                    <span data-bn="বাতিল করুন" data-en="Cancel">বাতিল করুন</span>
                </a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-cloud-upload-alt" style="font-size:13px"></i>
                    <span data-bn="আপলোড করুন" data-en="Upload">আপলোড করুন</span>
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

        // ── File Picked Preview ──
        function showFile(input) {
            const picked = document.getElementById('filePicked');
            const nameEl = document.getElementById('fileName');
            if (input.files && input.files.length > 0) {
                nameEl.textContent = input.files[0].name + ' (' + (input.files[0].size / 1024 / 1024).toFixed(2) + ' MB)';
                picked.classList.add('show');
            } else {
                picked.classList.remove('show');
            }
        }

        // ── Placeholder sync ──
        (function(){
            function syncAll(){
                const lang = localStorage.getItem('lang') || 'bn';
                document.querySelectorAll('[data-placeholder-bn]').forEach(el => {
                    el.placeholder = lang === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderBn;
                });
            }
            syncAll();
            const orig = window.changeLanguage;
            window.changeLanguage = function(lang){ if(orig) orig(lang); syncAll(); };
        })();

        // ── Init ──
        setType('{{ old('type', 'constitution') }}');
    </script>

@endsection
