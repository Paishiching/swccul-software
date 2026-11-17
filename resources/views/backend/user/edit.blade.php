@extends('backend.master')

@section('title', 'User সম্পাদনা')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-user-edit-blade-.css') }}">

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
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">User সম্পাদনা</h2>
                    <p style="font-size:11px;color:var(--text3)">{{ $user->name }} — তথ্য পরিবর্তন করুন</p>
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

        <form method="POST" action="{{ route('backend.users.update', $user) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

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
                            <input type="text" name="name"
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   class="f-input {{ $errors->has('name') ? 'is-err' : '' }}"
                                   placeholder="পূর্ণ নাম লিখুন">
                        </div>
                        <div class="f-col">
                            <label class="f-label">ইমেইল <span class="req">*</span></label>
                            <input type="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   required
                                   class="f-input {{ $errors->has('email') ? 'is-err' : '' }}"
                                   placeholder="example@email.com">
                        </div>
                    </div>

                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">Role <span class="req">*</span></label>
                            <select name="role" required class="f-input {{ $errors->has('role') ? 'is-err' : '' }}">
                                <option value="">নির্বাচন করুন</option>
                                @foreach(\Spatie\Permission\Models\Role::all() as $r)
                                    <option value="{{ $r->name }}"
                                        {{ old('role', $user->roles->first()->name ?? '') === $r->name ? 'selected' : '' }}>
                                        {{ $r->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            {{-- পাসওয়ার্ড --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-lock"></i>
                    <span>পাসওয়ার্ড</span>
                </div>
                <div class="section-body">
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label">
                                নতুন পাসওয়ার্ড
                                <span class="opt-badge">ঐচ্ছিক</span>
                            </label>
                            <div class="pass-toggle">
                                <input type="password" name="password" id="pass1"
                                       class="f-input {{ $errors->has('password') ? 'is-err' : '' }}"
                                       placeholder="পরিবর্তন না করলে ফাঁকা রাখুন">
                                <button type="button" class="pass-eye" onclick="togglePass('pass1',this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <p class="f-hint">কমপক্ষে ৮ অক্ষর হতে হবে</p>
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                পাসওয়ার্ড নিশ্চিত করুন
                                <span class="opt-badge">ঐচ্ছিক</span>
                            </label>
                            <div class="pass-toggle">
                                <input type="password" name="password_confirmation" id="pass2"
                                       class="f-input"
                                       placeholder="পুনরায় লিখুন">
                                <button type="button" class="pass-eye" onclick="togglePass('pass2',this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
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
                    <div class="photo-block">

                        {{-- বর্তমান ছবি --}}
                        <div class="photo-current">
                            @if($user->profile_photo_path)
                                <img src="{{ Storage::url($user->profile_photo_path) }}"
                                     id="currentPhoto" alt="বর্তমান ছবি">
                                <p style="font-size:10px;color:var(--text3);margin:4px 0 0;text-align:center">বর্তমান</p>
                            @else
                                <div class="photo-placeholder" id="currentPhoto">
                                    <i class="fas fa-user"></i>
                                </div>
                                <p style="font-size:10px;color:var(--text3);margin:4px 0 0;text-align:center">কোনো ছবি নেই</p>
                            @endif
                        </div>

                        {{-- নতুন ছবি আপলোড --}}
                        <div class="photo-upload-col">
                            <label class="upload-area" id="uploadLabel">
                                <i class="fas fa-cloud-upload-alt" id="uploadIcon"></i>
                                <p id="uploadText">নতুন ছবি আপলোড করুন</p>
                                <span>JPG, PNG, WebP — সর্বোচ্চ ২ MB</span>
                                <input type="file" name="photo" id="photoInput" accept="image/*"
                                       style="display:none" onchange="previewPhoto(this)">
                            </label>
                            <div class="photo-new-preview" id="previewWrap">
                                <img id="photoPreview" src="#" alt="নতুন ছবি">
                                <p>নতুন ছবি</p>
                            </div>
                            <p class="f-hint" style="margin-top:6px">নতুন ছবি না দিলে আগেরটাই থাকবে।</p>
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
                        onmouseover="this.style.opacity='.88'"
                        onmouseout="this.style.opacity='1'">
                    <i class="fas fa-save" style="font-size:13px"></i>
                    আপডেট করুন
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
