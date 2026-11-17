<!DOCTYPE html>
<html lang="{{ session('lang', 'bn') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ড্যাশবোর্ড') — Trust Welfare</title>
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-layouts-app-blade-.css') }}">
    @stack('styles')
</head>

@php
    $currentTheme = session('theme', 'dark-blue');
    $themeClass = $currentTheme === 'dark-blue' ? '' : 'theme-' . $currentTheme;
@endphp

<body id="themeBody" class="{{ $themeClass }}">

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="icon">🏦</div>
        <div>
            <div class="brand">Trust Welfare</div>
            <div class="sub">{{ session('lang','bn') === 'en' ? 'Member Portal' : 'সদস্য পোর্টাল' }}</div>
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

    <!-- Theme & Language -->
    <div class="sidebar-settings">
        <div class="settings-label">{{ $lang === 'en' ? 'Theme' : 'থিম' }}</div>
        <div class="theme-swatches">
            @php
                $themes = [
                    'dark-blue' => ['bg' => '#0f1623', 'active' => '#4f8ef7'],
                    'green'     => ['bg' => '#0d1a14', 'active' => '#34d399'],
                    'purple'    => ['bg' => '#13101f', 'active' => '#a78bfa'],
                    'orange'    => ['bg' => '#1a1207', 'active' => '#fb923c'],
                    'light'     => ['bg' => '#f8fafc', 'active' => '#3b82f6'],
                ];
            @endphp
            @foreach($themes as $key => $t)
                <a href="{{ route('member.theme', $key) }}"
                   class="swatch {{ $currentTheme === $key ? 'active' : '' }}"
                   style="background:{{ $t['bg'] }}; border-color:{{ $currentTheme === $key ? $t['active'] : 'transparent' }};"
                   title="{{ ucfirst($key) }}"></a>
            @endforeach
        </div>

        <div class="settings-label">{{ $lang === 'en' ? 'Language' : 'ভাষা' }}</div>
        <div class="lang-btns">
            <a href="{{ route('member.lang', 'bn') }}" class="lang-btn {{ $lang === 'bn' ? 'active' : '' }}">বাংলা</a>
            <a href="{{ route('member.lang', 'en') }}" class="lang-btn {{ $lang === 'en' ? 'active' : '' }}">English</a>
        </div>
    </div>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('member.logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <span>🚪</span> {{ $lang === 'en' ? 'Logout' : 'লগআউট' }}
            </button>
        </form>
    </div>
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
    // Close sidebar on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeSidebar();
    });
</script>
@stack('scripts')
</body>
</html>
