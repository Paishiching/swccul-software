@extends('backend.master')

@section('title', 'Role সম্পাদনা')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-role-edit-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.roles.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;transition:all .15s;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span>ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">Role সম্পাদনা</h2>
                    <p style="font-size:11px;color:var(--text3)">{{ $role->name }} — permission পরিবর্তন করুন</p>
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

        <form method="POST" action="{{ route('backend.roles.update', $role) }}">
            @csrf
            @method('PUT')

            {{-- Role তথ্য --}}
            <div class="section-card">
                <div class="section-head"><span>Role তথ্য</span></div>
                <div class="section-body">
                    <label class="f-label">Role নাম <span class="req">*</span></label>
                    @if($role->name === 'super-admin')
                        <input type="text" value="{{ $role->name }}" class="f-input" disabled>
                        <input type="hidden" name="name" value="{{ $role->name }}">
                        <span class="role-badge">এই Role এর নাম পরিবর্তন করা যাবে না</span>
                    @else
                        <input type="text" name="name" value="{{ old('name', $role->name) }}" required
                               class="f-input {{ $errors->has('name') ? 'is-err' : '' }}" placeholder="jemon: manager, accountant">
                    @endif
                </div>
            </div>

            {{-- Permission নির্বাচন --}}
            <div class="section-card">
                <div class="section-head"><span>Permission নির্বাচন করুন</span></div>
                <div class="section-body">
                    @foreach($permissions as $module => $perms)
                        <div class="perm-group">
                            <div class="perm-group-title">
                                <input type="checkbox" onclick="toggleGroup(this, '{{ $module }}')">
                                {{ $module }}
                            </div>
                            <div class="perm-list">
                                @foreach($perms as $perm)
                                    <label class="perm-item">
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" class="grp-{{ $module }}"
                                            {{ in_array($perm->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                        {{ $perm->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <a href="{{ route('backend.roles.index') }}" class="btn-cancel"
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
            function toggleGroup(master, module) {
                document.querySelectorAll('.grp-' + module).forEach(cb => cb.checked = master.checked);
            }
        </script>

    </div>
@endsection
