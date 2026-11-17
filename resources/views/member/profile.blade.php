@extends('member.layouts.app')

@section('title', 'প্রোফাইল')
@section('page-title', 'আমার প্রোফাইল')
@section('page-sub', 'আপনার ব্যক্তিগত তথ্য')

@push('styles')
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-profile-blade-.css') }}">
@endpush

@section('content')
    <div class="profile-grid">

        {{-- Left Card --}}
        <div class="profile-avatar-card">
            <div class="big-avatar">{{ mb_substr($member->name, 0, 1) }}</div>
            <div class="profile-name">{{ $member->name }}</div>
            <div class="profile-id">{{ $member->member_id }}</div>

            <div class="profile-badges">
                <span class="badge badge-green">সক্রিয়</span>
                @if($member->savings_balance > 0)
                    <span class="badge badge-blue">সঞ্চয়কারী</span>
                @endif
            </div>

            <hr class="info-divider">

            <div class="info-row">
                <span class="lbl">সঞ্চয় ব্যালেন্স</span>
                <span class="val" style="color:var(--green)">৳{{ number_format($member->savings_balance, 0) }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">যোগদানের তারিখ</span>
                <span class="val">{{ $member->joining_date?->format('d M Y') ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">সর্বশেষ লগইন</span>
                <span class="val">{{ $member->last_login_at?->diffForHumans() ?? '—' }}</span>
            </div>
        </div>

        {{-- Right Info --}}
        <div class="card">
            <div class="info-section">
                <div class="info-section-title">ব্যক্তিগত তথ্য</div>
                <div class="info-row"><span class="lbl">👤 পুরো নাম</span><span class="val">{{ $member->name }}</span></div>
                @if($member->name_bn)
                    <div class="info-row"><span class="lbl">বাংলা নাম</span><span class="val">{{ $member->name_bn }}</span></div>
                @endif
                <div class="info-row"><span class="lbl">📱 ফোন</span><span class="val">{{ $member->phone }}</span></div>
                <div class="info-row"><span class="lbl">✉️ ইমেইল</span><span class="val">{{ $member->email ?? '—' }}</span></div>
                <div class="info-row"><span class="lbl">🪪 NID</span><span class="val">{{ $member->nid ?? '—' }}</span></div>
                <div class="info-row"><span class="lbl">📅 জন্ম তারিখ</span><span class="val">{{ $member->date_of_birth?->format('d M Y') ?? '—' }}</span></div>
                <div class="info-row"><span class="lbl">🏠 ঠিকানা</span><span class="val">{{ $member->address ?? '—' }}</span></div>
            </div>

            <div class="info-section">
                <div class="info-section-title">নমিনি তথ্য</div>
                <div class="info-row"><span class="lbl">👤 নমিনির নাম</span><span class="val">{{ $member->nominee_name ?? '—' }}</span></div>
                <div class="info-row"><span class="lbl">📱 নমিনির ফোন</span><span class="val">{{ $member->nominee_phone ?? '—' }}</span></div>
                <div class="info-row"><span class="lbl">🤝 সম্পর্ক</span><span class="val">{{ $member->nominee_relation ?? '—' }}</span></div>
            </div>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border);">
                <a href="{{ route('member.change-password') }}"
                   style="display:inline-flex; align-items:center; gap:6px; background:rgba(79,142,247,0.1); border:1px solid rgba(79,142,247,0.2); border-radius:8px; padding:8px 14px; color:var(--blue); font-size:13px; text-decoration:none;">
                    🔒 পাসওয়ার্ড পরিবর্তন করুন
                </a>
            </div>
        </div>
    </div>
@endsection
