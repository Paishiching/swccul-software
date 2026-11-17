@extends('member.layouts.app')
@php $lang = session('lang', 'bn'); @endphp

@section('title',      $lang === 'en' ? 'Notices' : 'নোটিশ')
@section('page-title', $lang === 'en' ? 'Notices' : 'নোটিশ')
@section('page-sub',   $lang === 'en' ? 'Important announcements' : 'গুরুত্বপূর্ণ বিজ্ঞপ্তি')

@push('styles')
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-notices-blade-.css') }}">
@endpush

@section('content')

    @if($notices->isEmpty())
        <div class="card">
            <div class="empty-state">
                <div class="empty-icon">📢</div>
                <div class="empty-title">{{ $lang === 'en' ? 'No notices' : 'কোনো নোটিশ নেই' }}</div>
                <div>{{ $lang === 'en' ? 'There are no active notices at this time.' : 'এই মুহূর্তে কোনো নোটিশ নেই।' }}</div>
            </div>
        </div>
    @else
        @foreach($notices as $notice)
            <div class="notice-card" onclick="toggleNotice(this)">
                <div class="notice-header">
                    <div class="notice-dot-lg"></div>
                    <div style="flex:1; min-width:0;">
                        <div class="notice-title">{{ $notice->title }}</div>
                        <div class="notice-date">{{ $notice->created_at->format('d M Y') }}</div>
                    </div>
                    <span class="notice-toggle">▾</span>
                </div>
                @if($notice->body ?? $notice->content ?? null)
                    <div class="notice-body">{{ $notice->body ?? $notice->content }}</div>
                @endif
            </div>
        @endforeach

        {{-- Pagination --}}
        @if($notices->hasPages())
            <div style="margin-top:16px; display:flex; justify-content:center; gap:6px; flex-wrap:wrap;">
                {{-- Previous --}}
                @if($notices->onFirstPage())
                    <span style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text2);">‹</span>
                @else
                    <a href="{{ $notices->previousPageUrl() }}" style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none;">‹</a>
                @endif

                {{-- Pages --}}
                @foreach($notices->getUrlRange(1, $notices->lastPage()) as $page => $url)
                    @if($page == $notices->currentPage())
                        <span style="padding:6px 14px; border-radius:8px; font-size:13px; background:rgba(79,142,247,0.15); border:1px solid rgba(79,142,247,0.3); color:var(--blue); font-weight:600;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none;">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next --}}
                @if($notices->hasMorePages())
                    <a href="{{ $notices->nextPageUrl() }}" style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none;">›</a>
                @else
                    <span style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text2);">›</span>
                @endif
            </div>
        @endif
    @endif

@endsection

@push('scripts')
    <script>
        function toggleNotice(el) {
            el.classList.toggle('open');
        }
    </script>
@endpush
