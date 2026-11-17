@extends('backend.master')

@section('title', 'সকল Role')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-role-index-blade-.css') }}">

        <div class="page-header">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)">সকল Role</h2>
                <p style="font-size:11px;color:var(--text3)">Role এবং Permission ম্যানেজমেন্ট</p>
            </div>
            <a href="{{ route('backend.roles.create') }}" class="btn-primary-sm">
                <i class="fas fa-plus" style="font-size:11px"></i> নতুন Role
            </a>
        </div>

        @if(session('success'))
            <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        <div class="table-card">
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th style="width:44px">#</th>
                        <th>Role নাম</th>
                        <th>Permission সংখ্যা</th>
                        <th style="width:110px">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="font-weight:600">{{ $role->name }}</td>
                            <td><span class="badge-count">{{ $role->permissions_count }}</span></td>
                            <td>
                                <div class="act-group">
                                    <a href="{{ route('backend.roles.edit', $role) }}" class="act-btn warn" title="সম্পাদনা">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($role->name !== 'super-admin')
                                        <form action="{{ route('backend.roles.destroy', $role) }}" method="POST"
                                              onsubmit="return confirm('{{ $role->name }} ডিলিট করবেন?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="act-btn danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;padding:30px;color:var(--text3)">কোনো Role পাওয়া যায়নি।</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($roles->hasPages())
                <div style="padding:10px 14px;border-top:1px solid var(--border);background:var(--bg3)">{{ $roles->links() }}</div>
            @endif
        </div>
    </div>
@endsection
