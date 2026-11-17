@extends('backend.master')

@section('title', 'সকল User')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-user-index-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)">সকল User</h2>
                <p style="font-size:11px;color:var(--text3)">সিস্টেমে নিবন্ধিত সকল ব্যবহারকারী</p>
            </div>
            <a href="{{ route('backend.users.create') }}" class="btn-primary-sm">
                <i class="fas fa-plus" style="font-size:11px"></i>
                নতুন User
            </a>
        </div>

        {{-- Success Alert --}}
        @if(session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Table --}}
        <div class="table-card">
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th style="width:44px">#</th>
                        <th style="width:52px">ছবি</th>
                        <th>নাম</th>
                        <th>ইমেইল</th>
                        <th style="white-space:nowrap">তৈরির তারিখ</th>
                        <th style="width:130px">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td><span class="serial">{{ $loop->iteration }}</span></td>
                            <td>
                                @if($user->profile_photo_path)
                                    <img src="{{ Storage::url($user->profile_photo_path) }}"
                                         class="avatar" alt="{{ $user->name }}">
                                @else
                                    <span class="avatar-init">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                @endif
                            </td>
                            <td style="font-weight:600">{{ $user->name }}</td>
                            <td style="color:var(--text2)">{{ $user->email }}</td>
                            <td style="color:var(--text3);font-size:12px;white-space:nowrap">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td>
                                <div class="act-group">
                                    <a href="{{ route('backend.users.show', $user) }}"
                                       class="act-btn info" title="দেখুন">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('backend.users.edit', $user) }}"
                                       class="act-btn warn" title="সম্পাদনা">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('backend.users.change-password', $user) }}"
                                       class="act-btn sec" title="পাসওয়ার্ড পরিবর্তন">
                                        <i class="fas fa-key"></i>
                                    </a>
                                    <form action="{{ route('backend.users.destroy', $user) }}"
                                          method="POST" style="display:inline"
                                          onsubmit="return confirmDelete(this, '{{ addslashes($user->name) }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="act-btn danger" title="ডিলিট করুন">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-users-slash"></i>
                                    <p>কোনো user পাওয়া যায়নি।</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($users->hasPages())
                <div class="pagination-wrap">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <script>
            function confirmDelete(form, name) {
                return confirm(name + '-কে ডিলিট করবেন? এই কাজ পূর্বাবস্থায় ফেরানো যাবে না।');
            }
        </script>

    </div>
@endsection
