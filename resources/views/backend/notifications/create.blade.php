@extends('backend.master')

@section('title', 'নতুন বার্তা পাঠান')

@section('content')
    <div class="content">
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-notifications-create-blade-.css') }}">

        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.notifications.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i> ফিরে যান
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">নতুন বার্তা পাঠান</h2>
                    <p style="font-size:11px;color:var(--text3)">SMS বা Email নোটিফিকেশন পাঠান</p>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;line-height:1.8;margin:0">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('backend.notifications.store') }}">
            @csrf

            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-paper-plane"></i>
                    <span>বার্তার ধরন</span>
                </div>
                <div class="section-body">
                    <input type="hidden" name="type" id="typeInput" value="{{ old('type', 'both') }}">
                    <div class="type-toggle">
                        <button type="button" class="type-opt {{ old('type','both') === 'sms' ? 'active' : '' }}" onclick="setType('sms')">
                            <i class="fas fa-sms"></i> SMS
                        </button>
                        <button type="button" class="type-opt {{ old('type','both') === 'email' ? 'active' : '' }}" onclick="setType('email')">
                            <i class="fas fa-envelope"></i> Email
                        </button>
                        <button type="button" class="type-opt {{ old('type','both') !== 'sms' && old('type','both') !== 'email' ? 'active' : '' }}" onclick="setType('both')">
                            <i class="fas fa-paper-plane"></i> উভয়
                        </button>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-bell"></i>
                    <span>বার্তার তথ্য</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col full">
                            <label class="f-label">শিরোনাম <span class="req">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   class="f-input" placeholder="বার্তার শিরোনাম লিখুন">
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">বার্তা <span class="req">*</span></label>
                            <textarea name="message" id="msgArea" rows="5" required
                                      class="f-input f-textarea"
                                      placeholder="বার্তার বিষয়বস্তু লিখুন..."
                                      oninput="countChars(this)">{{ old('message') }}</textarea>
                            <div class="char-count">অক্ষর: <span id="charCount">0</span> / SMS: <span id="smsCount">1</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <a href="{{ route('backend.notifications.index') }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">বাতিল করুন</a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-paper-plane" style="font-size:13px"></i>
                    বার্তা পাঠান
                </button>
            </div>
        </form>
    </div>

    <script>
        function setType(t) {
            document.getElementById('typeInput').value = t;
            document.querySelectorAll('.type-opt').forEach((el, i) => {
                const types = ['sms','email','both'];
                el.classList.toggle('active', types[i] === t);
            });
        }
        function countChars(el) {
            const len = el.value.length;
            document.getElementById('charCount').textContent = len;
            document.getElementById('smsCount').textContent = Math.ceil(len / 160) || 1;
        }
        // Init
        setType('{{ old('type','both') }}');
        countChars(document.getElementById('msgArea'));
    </script>
@endsection
