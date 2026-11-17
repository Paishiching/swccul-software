@extends('backend.master')

@section('title', 'পাসওয়ার্ড পরিবর্তন')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-user-change-password-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.users.show', $user) }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;transition:all .15s;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span>ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">পাসওয়ার্ড পরিবর্তন</h2>
                    <p style="font-size:11px;color:var(--text3)">নতুন পাসওয়ার্ড সেট করুন</p>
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

        <form method="POST" action="{{ route('backend.users.change-password.post', $user) }}">
            @csrf
            @method('PATCH')

            {{-- User info --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-user-circle"></i>
                    <span>ব্যবহারকারী</span>
                </div>
                <div class="section-body">
                    <div class="user-badge">
                        @if($user->profile_photo_path)
                            <img src="{{ Storage::url($user->profile_photo_path) }}"
                                 class="user-badge-avatar" alt="{{ $user->name }}">
                        @else
                            <span class="user-badge-init">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                        <div>
                            <div class="user-badge-name">{{ $user->name }}</div>
                            <div style="font-size:11px;color:var(--text3)">{{ $user->email }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Password fields --}}
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-lock"></i>
                    <span>নতুন পাসওয়ার্ড</span>
                </div>
                <div class="section-body">

                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">নতুন পাসওয়ার্ড <span class="req">*</span></label>
                            <div class="pass-toggle">
                                <input type="password" name="password" id="pass1" required
                                       class="f-input {{ $errors->has('password') ? 'is-err' : '' }}"
                                       placeholder="কমপক্ষে ৮ অক্ষর"
                                       oninput="checkStrength(this.value)">
                                <button type="button" class="pass-eye" onclick="togglePass('pass1',this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                            <div class="strength-label" id="strengthLabel"></div>
                        </div>
                        <div class="f-col">
                            <label class="f-label">পাসওয়ার্ড নিশ্চিত করুন <span class="req">*</span></label>
                            <div class="pass-toggle">
                                <input type="password" name="password_confirmation" id="pass2" required
                                       class="f-input"
                                       placeholder="পুনরায় লিখুন">
                                <button type="button" class="pass-eye" onclick="togglePass('pass2',this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <p class="f-hint" id="matchHint"></p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <a href="{{ route('backend.users.show', $user) }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                    বাতিল করুন
                </a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-lock" style="font-size:13px"></i>
                    পাসওয়ার্ড পরিবর্তন করুন
                </button>
            </div>

        </form>

        <script>
            function togglePass(id, btn) {
                const inp = document.getElementById(id);
                const isText = inp.type === 'text';
                inp.type = isText ? 'password' : 'text';
                btn.querySelector('i').className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
            }

            function checkStrength(val) {
                const fill  = document.getElementById('strengthFill');
                const label = document.getElementById('strengthLabel');
                if (!val) { fill.style.width = '0'; label.textContent = ''; return; }
                let score = 0;
                if (val.length >= 8)  score++;
                if (/[A-Z]/.test(val)) score++;
                if (/[0-9]/.test(val)) score++;
                if (/[^A-Za-z0-9]/.test(val)) score++;
                const map = {
                    1: { w: '25%', c: 'var(--red)',    t: 'দুর্বল' },
                    2: { w: '50%', c: '#e0a030',       t: 'মোটামুটি' },
                    3: { w: '75%', c: '#2f9f5a',       t: 'ভালো' },
                    4: { w: '100%',c: 'var(--green,#1a7f4b)', t: 'শক্তিশালী' }
                };
                const m = map[score] || { w: '0', c: 'transparent', t: '' };
                fill.style.width      = m.w;
                fill.style.background = m.c;
                label.textContent     = m.t;
                label.style.color     = m.c;

                // Match check
                const p2 = document.getElementById('pass2').value;
                checkMatch(val, p2);
            }

            document.getElementById('pass2').addEventListener('input', function() {
                checkMatch(document.getElementById('pass1').value, this.value);
            });

            function checkMatch(p1, p2) {
                const hint = document.getElementById('matchHint');
                if (!p2) { hint.textContent = ''; return; }
                if (p1 === p2) {
                    hint.textContent = '✓ পাসওয়ার্ড মিলেছে';
                    hint.style.color = 'var(--green,#1a7f4b)';
                } else {
                    hint.textContent = '✗ পাসওয়ার্ড মিলছে না';
                    hint.style.color = 'var(--red)';
                }
            }
        </script>

    </div>
@endsection








