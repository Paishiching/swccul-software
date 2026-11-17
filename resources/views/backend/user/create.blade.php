@extends('backend.master')

@section('title', 'নতুন User তৈরি')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-user-create-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.users.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;transition:all .15s;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span>ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">নতুন User তৈরি</h2>
                    <p style="font-size:11px;color:var(--text3)">সকল তথ্য সঠিকভাবে পূরণ করুন</p>
                </div>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="err-list">
                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;line-height:1.8;margin:0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('backend.users.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- মূল তথ্য --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-user-circle"></i>
                    <span>User তথ্য</span>
                </div>
                <div class="section-body">

                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">নাম <span class="req">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="f-input" placeholder="পূর্ণ নাম লিখুন">
                        </div>
                        <div class="f-col">
                            <label class="f-label">ইমেইল <span class="req">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="f-input" placeholder="example@email.com">
                        </div>
                    </div>

                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label">পাসওয়ার্ড <span class="req">*</span></label>
                            <div class="pass-toggle" style="position:relative">
                                <input type="password" name="password" id="pass1" required
                                       class="f-input" placeholder="কমপক্ষে ৮ অক্ষর">
                                <button type="button" class="pass-eye" onclick="togglePass('pass1',this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="f-col">
                            <label class="f-label">পাসওয়ার্ড নিশ্চিত করুন <span class="req">*</span></label>
                            <div class="pass-toggle" style="position:relative">
                                <input type="password" name="password_confirmation" id="pass2" required
                                       class="f-input" placeholder="পুনরায় লিখুন">
                                <button type="button" class="pass-eye" onclick="togglePass('pass2',this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="f-col">
                            <label class="f-label">Role <span class="req">*</span></label>
                            <select name="role" required class="f-input">
                                <option value="">নির্বাচন করুন</option>
                                @foreach(\Spatie\Permission\Models\Role::all() as $r)
                                    <option value="{{ $r->name }}">{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            {{-- প্রোফাইল ছবি --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-camera"></i>
                    <span>প্রোফাইল ছবি</span>
                </div>
                <div class="section-body">
                    <div class="f-row" style="margin-bottom:0;align-items:flex-start">
                        <div class="f-col" style="max-width:260px">
                            <label class="upload-area" id="uploadLabel">
                                <i class="fas fa-cloud-upload-alt" id="uploadIcon"></i>
                                <p id="uploadText">ছবি আপলোড করুন</p>
                                <span>JPG, PNG, WebP — সর্বোচ্চ ২ MB</span>
                                <input type="file" name="photo" id="photoInput" accept="image/*"
                                       style="display:none" onchange="previewPhoto(this)">
                            </label>
                        </div>
                        <div class="photo-preview-wrap" id="previewWrap">
                            <img id="photoPreview" src="#" alt="Preview">
                            <p style="font-size:11px;color:var(--text3);margin-top:6px">প্রিভিউ</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <a href="{{ route('backend.users.index') }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                    বাতিল করুন
                </a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-check-circle" style="font-size:13px"></i>
                    User তৈরি করুন
                </button>
            </div>

        </form>

        <script>
            function previewPhoto(input) {
                const wrap = document.getElementById('previewWrap');
                const prev = document.getElementById('photoPreview');
                const txt  = document.getElementById('uploadText');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        prev.src = e.target.result;
                        wrap.style.display = 'block';
                    };
                    reader.readAsDataURL(input.files[0]);
                    txt.textContent = input.files[0].name;
                }
            }
            function togglePass(id, btn) {
                const inp = document.getElementById(id);
                const isText = inp.type === 'text';
                inp.type = isText ? 'password' : 'text';
                btn.querySelector('i').className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
            }
        </script>

    </div>
@endsection
