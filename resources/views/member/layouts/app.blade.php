<!DOCTYPE html>
<html lang="{{ session('lang', 'bn') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ড্যাশবোর্ড') — সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</title>
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-layouts-app.css') }}">
    @stack('styles')
</head>

@php
    $currentTheme = in_array(session('theme', 'light'), ['light', 'dark'], true) ? session('theme', 'light') : 'light';
    $themeClass = $currentTheme === 'light' ? 'theme-light' : '';
    $logoPath = \App\Models\Setting::get('logo_main');
    $portalLogo = $logoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath)
        : asset('assets/logo/society-receipt-logo.jpg');
@endphp

<body id="themeBody" class="{{ $themeClass }}">

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img class="brand-logo" src="{{ $portalLogo }}" alt="সোসাইটি ওয়েলফেয়ার লোগো">
        <div>
            <div class="brand">সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট<br>ইউনিয়ন লিঃ</div>
            <div class="sub">ওয়েলফেয়ার · {{ session('lang','bn') === 'en' ? 'Member Portal' : 'সদস্য পোর্টাল' }}</div>
        </div>
    </div>

    <div class="sidebar-member">
        <div class="member-info">
            <div class="member-avatar">{{ mb_substr(Auth::guard('member')->user()->name, 0, 1) }}</div>
            <div>
                <div class="name">{{ Auth::guard('member')->user()->name }}</div>
                <div class="id">{{ Auth::guard('member')->user()->member_id }}</div>
            </div>
        </div>
        <div class="member-status">
            ● {{ session('lang','bn') === 'en' ? 'Active Member' : 'সক্রিয় সদস্য' }}
        </div>
    </div>

    <nav class="sidebar-nav">
        @php $lang = session('lang', 'bn'); @endphp
        <div class="nav-section">{{ $lang === 'en' ? 'Main Menu' : 'মূল মেনু' }}</div>

        <a href="{{ route('member.dashboard') }}" class="nav-link {{ request()->routeIs('member.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">🏠</span> {{ $lang === 'en' ? 'Dashboard' : 'ড্যাশবোর্ড' }}
        </a>
        <a href="{{ route('member.transactions') }}" class="nav-link {{ request()->routeIs('member.transactions') ? 'active' : '' }}">
            <span class="nav-icon">💳</span> {{ $lang === 'en' ? 'Transactions' : 'লেনদেন' }}
        </a>
        <a href="{{ route('member.loans') }}" class="nav-link {{ request()->routeIs('member.loans') ? 'active' : '' }}">
            <span class="nav-icon">💰</span> {{ $lang === 'en' ? 'Loans' : 'ঋণ' }}
        </a>


        <a href="{{ route('member.requests') }}" class="nav-link {{ request()->routeIs('member.requests') ? 'active' : '' }}">
            <span class="nav-icon">📤</span>
            {{ $lang === 'en' ? 'Deposit / Withdraw' : 'জমা / উত্তোলন' }}
            @php
                $pendingReqCount = \App\Models\Transaction::where('member_id', Auth::guard('member')->user()->id)
                    ->whereNotNull('requested_by')
                    ->where('status', 'pending')
                    ->count();
            @endphp
            @if($pendingReqCount > 0)
                <span style="margin-left:auto; background:var(--yellow); color:#000; border-radius:20px; font-size:10px; padding:1px 7px; font-weight:700;">{{ $pendingReqCount }}</span>
            @endif
        </a>


        <a href="{{ route('member.notices') }}" class="nav-link {{ request()->routeIs('member.notices') ? 'active' : '' }}">
            <span class="nav-icon">📢</span> {{ $lang === 'en' ? 'Notices' : 'নোটিশ' }}
        </a>
        <a href="{{ route('member.documents') }}" class="nav-link {{ request()->routeIs('member.documents') ? 'active' : '' }}">
            <span class="nav-icon">📄</span> {{ $lang === 'en' ? 'Documents' : 'ডকুমেন্ট' }}
        </a>

        <div class="nav-section">{{ $lang === 'en' ? 'Account' : 'অ্যাকাউন্ট' }}</div>

        <a href="{{ route('member.profile') }}" class="nav-link {{ request()->routeIs('member.profile') ? 'active' : '' }}">
            <span class="nav-icon">👤</span> {{ $lang === 'en' ? 'Profile' : 'প্রোফাইল' }}
        </a>
        <a href="{{ route('member.change-password') }}" class="nav-link {{ request()->routeIs('member.change-password') ? 'active' : '' }}">
            <span class="nav-icon">🔒</span> {{ $lang === 'en' ? 'Change Password' : 'পাসওয়ার্ড' }}
        </a>
    </nav>

</aside>

<!-- Main -->
<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" onclick="openSidebar()">☰</button>
            <div style="min-width:0;">
                <div class="topbar-title">@yield('page-title', 'ড্যাশবোর্ড')</div>
                <div class="topbar-sub">@yield('page-sub', '')</div>
            </div>
        </div>
        <div class="topbar-right">
            <span style="font-size:11px; color:var(--text2);">{{ now()->format('d M Y') }}</span>
            <div class="member-menu-wrap" id="memberMenuWrap">
                <button type="button" class="member-menu-trigger" id="memberMenuTrigger" aria-haspopup="true" aria-expanded="false" onclick="toggleMemberMenu(event)">
                    <span class="member-menu-avatar">{{ mb_substr(Auth::guard('member')->user()->name, 0, 1) }}</span>
                    <span class="member-menu-name">{{ Auth::guard('member')->user()->name }}</span>
                    <span class="member-menu-chevron">⌄</span>
                </button>
                <div class="member-menu" id="memberMenu" role="menu">
                    <div class="member-menu-heading">
                        <strong>{{ Auth::guard('member')->user()->name }}</strong>
                        <small>{{ Auth::guard('member')->user()->member_id }}</small>
                    </div>
                    <a class="member-menu-link" role="menuitem" href="{{ route('member.dashboard') }}">🏠 {{ $lang === 'en' ? 'Dashboard' : 'ড্যাশবোর্ড' }}</a>
                    <a class="member-menu-link" role="menuitem" href="{{ route('member.profile') }}">👤 {{ $lang === 'en' ? 'Profile' : 'প্রোফাইল' }}</a>
                    <div class="member-menu-section">{{ $lang === 'en' ? 'Theme' : 'থিম' }}</div>
                    <div class="member-choice-row">
                        <a class="member-choice {{ $currentTheme === 'light' ? 'active' : '' }}" href="{{ route('member.theme', 'light') }}">☀️ {{ $lang === 'en' ? 'White' : 'সাদা' }}</a>
                        <a class="member-choice {{ $currentTheme === 'dark' ? 'active' : '' }}" href="{{ route('member.theme', 'dark') }}">🌙 {{ $lang === 'en' ? 'Black' : 'কালো' }}</a>
                    </div>
                    <div class="member-menu-section">{{ $lang === 'en' ? 'Language' : 'ভাষা' }}</div>
                    <div class="member-choice-row">
                        <a class="member-choice {{ $lang === 'bn' ? 'active' : '' }}" href="{{ route('member.lang', 'bn') }}">বাংলা</a>
                        <a class="member-choice {{ $lang === 'en' ? 'active' : '' }}" href="{{ route('member.lang', 'en') }}">English</a>
                    </div>
                    <div class="member-menu-divider"></div>
                    <form method="POST" action="{{ route('member.logout') }}">
                        @csrf
                        <button type="submit" class="member-menu-link danger">🚪 {{ $lang === 'en' ? 'Logout' : 'লগআউট' }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">⚠️ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>

<!-- Bottom Nav (Mobile only) -->
<nav class="bottom-nav">
    <div class="bottom-nav-items">
        <a href="{{ route('member.dashboard') }}" class="bottom-nav-item {{ request()->routeIs('member.dashboard') ? 'active' : '' }}">
            <span class="bn-icon">🏠</span>
            <span>{{ session('lang','bn') === 'en' ? 'Home' : 'হোম' }}</span>
        </a>
        <a href="{{ route('member.transactions') }}" class="bottom-nav-item {{ request()->routeIs('member.transactions') ? 'active' : '' }}">
            <span class="bn-icon">💳</span>
            <span>{{ session('lang','bn') === 'en' ? 'Txn' : 'লেনদেন' }}</span>
        </a>
        <a href="{{ route('member.loans') }}" class="bottom-nav-item {{ request()->routeIs('member.loans') ? 'active' : '' }}">
            <span class="bn-icon">💰</span>
            <span>{{ session('lang','bn') === 'en' ? 'Loans' : 'ঋণ' }}</span>
        </a>
        <a href="{{ route('member.notices') }}" class="bottom-nav-item {{ request()->routeIs('member.notices') ? 'active' : '' }}">
            <span class="bn-icon">📢</span>
            <span>{{ session('lang','bn') === 'en' ? 'Notice' : 'নোটিশ' }}</span>
        </a>
        <a href="{{ route('member.profile') }}" class="bottom-nav-item {{ request()->routeIs('member.profile') ? 'active' : '' }}">
            <span class="bn-icon">👤</span>
            <span>{{ session('lang','bn') === 'en' ? 'Profile' : 'প্রোফাইল' }}</span>
        </a>
    </div>
</nav>

<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('overlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('open');
        document.body.style.overflow = '';
    }
    function toggleMemberMenu(event) {
        event.stopPropagation();
        const wrap = document.getElementById('memberMenuWrap');
        const isOpen = wrap.classList.toggle('open');
        document.getElementById('memberMenuTrigger').setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }
    document.addEventListener('click', function (event) {
        const wrap = document.getElementById('memberMenuWrap');
        if (wrap && !wrap.contains(event.target)) {
            wrap.classList.remove('open');
            document.getElementById('memberMenuTrigger').setAttribute('aria-expanded', 'false');
        }
    });
    // Close sidebar on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSidebar();
            document.getElementById('memberMenuWrap')?.classList.remove('open');
            document.getElementById('memberMenuTrigger')?.setAttribute('aria-expanded', 'false');
        }
    });
</script>
@stack('scripts')
</body>
</html>
