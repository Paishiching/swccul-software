@extends('backend.master')

@section('title', 'User প্রোফাইল')

@section('content')
    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-user-show-blade-.css') }}">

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
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">User প্রোফাইল</h2>
                    <p style="font-size:11px;color:var(--text3)">বিস্তারিত তথ্য ও কার্যক্রম</p>
                </div>
            </div>
        </div>

        {{-- Profile Card --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-id-card"></i>
                <span>প্রোফাইল</span>
            </div>
            <div class="section-body">
                <div class="profile-hero">
                    <div class="profile-avatar">
                        @if($user->profile_photo_path)
                            <img src="{{ Storage::url($user->profile_photo_path) }}"
                                 alt="{{ $user->name }}">
                        @else
                            <div class="profile-avatar-init">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="profile-meta">
                        <h3>{{ $user->name }}</h3>
                        <p>{{ $user->email }}</p>
                        <p class="joined">
                            <i class="fas fa-calendar-alt" style="font-size:10px"></i>
                            যোগ দিয়েছেন: {{ $user->created_at->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Details Card --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-info-circle"></i>
                <span>বিস্তারিত তথ্য</span>
            </div>
            <div class="section-body">

                <div class="info-row">
                    <div class="info-icon"><i class="fas fa-user"></i></div>
                    <div>
                        <div class="info-label">পূর্ণ নাম</div>
                        <div class="info-value">{{ $user->name }}</div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <div class="info-label">ইমেইল ঠিকানা</div>
                        <div class="info-value">{{ $user->email }}</div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon"><i class="fas fa-calendar-plus"></i></div>
                    <div>
                        <div class="info-label">অ্যাকাউন্ট তৈরির তারিখ</div>
                        <div class="info-value">{{ $user->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon"><i class="fas fa-sync-alt"></i></div>
                    <div>
                        <div class="info-label">সর্বশেষ আপডেট</div>
                        <div class="info-value">{{ $user->updated_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Actions Card --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-cog"></i>
                <span>কার্যক্রম</span>
            </div>
            <div class="section-body">
                <div class="action-row">
                    <a href="{{ route('backend.users.edit', $user) }}" class="btn-action btn-warn">
                        <i class="fas fa-edit" style="font-size:12px"></i>
                        সম্পাদনা
                    </a>
                    <a href="{{ route('backend.users.change-password', $user) }}" class="btn-action btn-sec">
                        <i class="fas fa-key" style="font-size:12px"></i>
                        পাসওয়ার্ড পরিবর্তন
                    </a>
                    <form action="{{ route('backend.users.destroy', $user) }}"
                          method="POST"
                          onsubmit="return confirm('{{ addslashes($user->name) }}-কে স্থায়ীভাবে ডিলিট করবেন?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-action btn-danger">
                            <i class="fas fa-trash" style="font-size:12px"></i>
                            ডিলিট করুন
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
