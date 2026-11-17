@extends('backend.master')

@section('title', 'নতুন Role')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-role-create-blade-.css') }}">

        <div style="margin-bottom:14px">
            <h2 style="font-size:15px;font-weight:700;color:var(--text)">নতুন Role তৈরি</h2>
        </div>

        <form method="POST" action="{{ route('backend.roles.store') }}">
            @csrf

            <div class="section-card">
                <div class="section-head"><span>Role তথ্য</span></div>
                <div class="section-body">
                    <label class="f-label">Role নাম *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="f-input" placeholder="jemon: manager, accountant">
                </div>
            </div>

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
                                            {{ in_array($perm->name, old('permissions', [])) ? 'checked' : '' }}>
                                        {{ $perm->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="action-row">
                <a href="{{ route('backend.roles.index') }}" class="btn-cancel">বাতিল করুন</a>
                <button type="submit" class="btn-submit">Role তৈরি করুন</button>
            </div>
        </form>

        <script>
            function toggleGroup(master, module) {
                document.querySelectorAll('.grp-' + module).forEach(cb => cb.checked = master.checked);
            }
        </script>
    </div>
@endsection
