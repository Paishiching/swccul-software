<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ — @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
        <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-master.css') }}">
</head>
<body>

<!-- OVERLAY -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<div style="display:flex;min-height:100vh">
    <!-- ══ SIDEBAR ══ -->
    <aside class="sidebar" id="sidebar">
        <div class="logo-area">
            <a href="{{ route('backend.dashboard') }}" class="logo-link">
                @php
                    $backendLogoPath = \App\Models\Setting::get('logo_main');
                    $backendLogo = $backendLogoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($backendLogoPath)
                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($backendLogoPath)
                        : asset('assets/logo/society-receipt-logo.jpg');
                @endphp
                <img class="logo-icon" src="{{ $backendLogo }}" alt="সোসাইটি ওয়েলফেয়ার লোগো">
                <div class="logo-text">
                    <div class="en">সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট <br>ইউনিয়ন লিঃ</div>
                    <div class="bn">ওয়েলফেয়ার</div>
                </div>
            </a>
            <button class="sidebar-close" onclick="closeSidebar()"><i class="fas fa-times"></i></button>
        </div>

        <nav class="nav">
            <!-- Dashboard -->
            <a class="nav-direct active" href="{{route('backend.dashboard')}}" onclick="setActive(this)">
                <i class="fas fa-tachometer-alt"></i> <span data-bn="ড্যাশবোর্ড" data-en="Dashboard">ড্যাশবোর্ড</span>
            </a>

            <!-- সদস্য -->
            <div class="nav-group">
                <div class="nav-group-header open" onclick="toggleGroup(this)">
                    <i class="fas fa-users" style="font-size:12px"></i> <span data-bn="সদস্য ব্যবস্থাপনা" data-en="Member Management">সদস্য ব্যবস্থাপনা</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="nav-items open">
                    <a class="nav-link" href="{{route('backend.members.index')}}" onclick="setActive(this)"><i class="fas fa-list"></i> <span data-bn="সব সদস্য" data-en="All Members">সব সদস্য</span></a>
                    <a class="nav-link" href="{{route('backend.members.create')}}" onclick="setActive(this)"><i class="fas fa-user-plus"></i> <span data-bn="নতুন সদস্য" data-en="New Member">নতুন সদস্য</span></a>
                    <a class="nav-link" href="{{route('backend.members.verify')}}" onclick="setActive(this)"><i class="fas fa-id-card"></i> <span data-bn="সদস্য যাচাই" data-en="Member Verification">সদস্য যাচাই</span></a>
                    <a class="nav-link" href="{{ route('backend.roles.index') }}" onclick="setActive(this)"><i class="fas fa-user-shield"></i> <span data-bn="ভূমিকা ও অনুমতি" data-en="Roles & Permissions">ভূমিকা ও অনুমতি</span></a>
                </div>
            </div>

            <!-- আর্থিক -->
            <div class="nav-group">
                <div class="nav-group-header open" onclick="toggleGroup(this)">
                    <i class="fas fa-wallet" style="font-size:12px"></i> <span data-bn="আর্থিক ব্যবস্থাপনা" data-en="Financial Management">আর্থিক ব্যবস্থাপনা</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="nav-items open">
                    <a class="nav-link" href="{{route('backend.transactions.index')}}" onclick="setActive(this)"><i class="fas fa-list-ul"></i> <span data-bn="সব লেনদেন" data-en="All Transactions">সব লেনদেন</span></a>
                    <a class="nav-link" href="{{route('backend.transactions.create')}}?type=deposit"  onclick="setActive(this)"><i class="fas fa-arrow-circle-down"></i> <span data-bn="জমা আদায়" data-en="Collect Deposit">জমা আদায়</span></a>
                    <a class="nav-link" href="{{route('backend.transactions.create')}}?type=withdraw"  onclick="setActive(this)"><i class="fas fa-arrow-circle-up"></i> <span data-bn="উত্তোলন" data-en="Withdrawal">উত্তোলন</span></a>
                    <a class="nav-link"  href="{{route('backend.loans.index')}}" onclick="setActive(this)"><i class="fas fa-hand-holding-usd"></i> <span data-bn="ঋণ ব্যবস্থাপনা" data-en="Loan Management">ঋণ ব্যবস্থাপনা</span></a>
                    <a class="nav-link" href="{{ route('backend.transactions.requests') }}" onclick="setActive(this)">
                        <i class="fas fa-check-double"></i>
                        <span data-bn="লেনদেন যাচাই" data-en="Verify Transactions">লেনদেন যাচাই</span>
                    </a>
                    <a class="nav-link"  href="{{route('backend.loans.installments')}}"  onclick="setActive(this)"><i class="fas fa-calendar-check"></i> <span data-bn="মাসিক কিস্তি" data-en="Monthly Installments">মাসিক কিস্তি</span></a>
                    <a class="nav-link"  href="{{route('backend.loans.interest')}}"  onclick="setActive(this)"><i class="fas fa-percentage"></i> <span data-bn="সুদ হিসাব" data-en="Interest Calculation">সুদ হিসাব</span></a>
                    <a class="nav-link" href="{{ route('backend.profit-distributions.index') }}" onclick="setActive(this)">
                        <i class="fas fa-coins"></i>
                        <span data-bn="মুনাফা বণ্টন" data-en="Profit Distribution">মুনাফা বণ্টন</span>
                    </a>
                    <a class="nav-link" href="{{ route('backend.loans.collect') }}" onclick="setActive(this)">
                        <i class="fas fa-money-check-alt"></i>
                        <span data-bn="লোন আদায়" data-en="Loan Collection">লোন আদায়</span>
                    </a>
                </div>
            </div>

            <!-- পেমেন্ট -->
            <div class="nav-group">
                <div class="nav-group-header" onclick="toggleGroup(this)">
                    <i class="fas fa-credit-card" style="font-size:12px"></i> <span data-bn="পেমেন্ট সিস্টেম" data-en="Payment System">পেমেন্ট সিস্টেম</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="nav-items">
                    <a class="nav-link" href="{{ route('backend.transactions.bkash') }}" onclick="setActive(this)">
                        <i class="fas fa-mobile-alt"></i> <span>bKash পেমেন্ট</span>
                    </a>
                    <a class="nav-link" href="{{ route('backend.transactions.nagad') }}" onclick="setActive(this)">
                        <i class="fas fa-mobile-alt"></i> <span>Nagad পেমেন্ট</span>
                    </a>
                    <a class="nav-link" href="{{ route('backend.transactions.qr') }}" onclick="setActive(this)">
                        <i class="fas fa-qrcode"></i> <span>QR পেমেন্ট</span>
                    </a>
                    <a class="nav-link" href="{{ route('backend.transactions.receipt') }}" onclick="setActive(this)">
                        <i class="fas fa-receipt"></i> <span>লেনদেন রসিদ</span>
                    </a>
                </div>
            </div>

            <!-- রিপোর্ট -->
            <div class="nav-group">
                <div class="nav-group-header" onclick="toggleGroup(this)">
                    <i class="fas fa-chart-bar" style="font-size:12px"></i> <span data-bn="রিপোর্ট ও বিশ্লেষণ" data-en="Reports & Analysis">রিপোর্ট ও বিশ্লেষণ</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="nav-items">
                    <a class="nav-link" href="{{ route('backend.reports.monthly') }}" onclick="setActive(this)">
                        <i class="fas fa-calendar-alt"></i> <span>মাসিক রিপোর্ট</span>
                    </a>
                    <a class="nav-link" href="{{ route('backend.reports.chart') }}">
                        <i class="fas fa-chart-line"></i> <span>আয়-ব্যয় চার্ট</span>
                    </a>
                    <a class="nav-link" href="{{ route('backend.reports.export.pdf.page') }}">
                        <i class="fas fa-file-pdf"></i> <span>PDF এক্সপোর্ট</span>
                    </a>
                    <a class="nav-link" href="{{ route('backend.reports.export.excel') }}">
                        <i class="fas fa-file-excel"></i> <span>Excel এক্সপোর্ট</span>
                    </a>
                    <a class="nav-link" href="{{ route('backend.reports.audit') }}">
                        <i class="fas fa-history"></i> <span>অডিট রিপোর্ট</span>
                    </a>
                </div>
            </div>

            <!-- সিস্টেম -->
            <div class="nav-group">
                <div class="nav-group-header" onclick="toggleGroup(this)">
                    <i class="fas fa-cog" style="font-size:12px"></i> <span data-bn="সিস্টেম" data-en="System">সিস্টেম</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="nav-items">
                    <a class="nav-link" href="{{ route('backend.notices.index') }}" onclick="setActive(this)"><i class="fas fa-bullhorn"></i> <span data-bn="নোটিশ বোর্ড" data-en="Notice Board">নোটিশ বোর্ড</span></a>
                    <a class="nav-link" href="{{ route('backend.documents.index') }}" onclick="setActive(this)"><i class="fas fa-file-pdf"></i> <span data-bn="সংবিধান / গঠনতন্ত্র" data-en="Constitution / Bylaws">সংবিধান / গঠনতন্ত্র</span></a>
                    <a class="nav-link" href="{{ route('backend.meetings.index') }}" onclick="setActive(this)"><i class="fas fa-calendar"></i> <span data-bn="সভা তফসিল" data-en="Meeting Schedule">সভা তফসিল</span></a>
                    <a class="nav-link" href="{{ route('backend.notifications.index') }}" onclick="setActive(this)"><i class="fas fa-bell"></i> <span data-bn="SMS / Email নোটিফিকেশন" data-en="SMS / Email Notification">SMS / Email Notification</span></a>
                    <a class="nav-link" href="{{ route('backend.backup.index') }}" onclick="setActive(this)"><i class="fas fa-database"></i> <span data-bn="ব্যাকআপ" data-en="Backup">ব্যাকআপ</span></a>

                    <a class="nav-link" href="{{ route('backend.users.index') }}" onclick="setActive(this)">
                        <i class="fas fa-user-cog"></i>
                        <span data-bn="User ব্যবস্থাপনা" data-en="User Management">User ব্যবস্থাপনা</span>
                    </a>

                    <a class="nav-link" href="{{ route('backend.settings.index') }}" onclick="setActive(this)"><i class="fas fa-cog"></i> <span data-bn="সেটিংস" data-en="Settings">সেটিংস</span></a>
                    <a class="nav-link" href="{{ route('backend.backup.index') }}" onclick="setActive(this)"><i class="fas fa-shield-alt"></i> <span data-bn="নিরাপত্তা" data-en="Security">নিরাপত্তা</span></a>
                </div>
            </div>
        </nav>
    </aside>

    <!-- ══ MAIN ══ -->
    <div class="main" id="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <button class="menu-btn" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
            <div class="topbar-left">
                <h1 data-bn="Admin Dashboard" data-en="Admin Dashboard">Admin Dashboard</h1>
                <p data-bn="মে ২০২৬ — সকল শাখার সারসংক্ষেপ" data-en="May 2026 — All Branches Summary">মে ২০২৬ — সকল শাখার সারসংক্ষেপ</p>
            </div>
            <div class="topbar-right">
                <button class="tbtn danger hide-sm">
                    <span class="alert-dot"></span> <span data-bn="৭টি বকেয়া" data-en="7 Overdue">৭টি বকেয়া</span>
                </button>

                <!-- Language Toggle -->
                <div class="lang-toggle">
                    <div class="lang-opt active" data-lang="bn" onclick="changeLanguage('bn')">বাং</div>
                    <div class="lang-opt" data-lang="en" onclick="changeLanguage('en')">EN</div>
                </div>

                <div class="theme-toggle" onclick="toggleTheme()">
                    <span id="themeIcon">🌙</span>
                    <div class="tog-track" id="togTrack"><div class="tog-thumb"></div></div>
                    <span id="themeLabel">Dark</span>
                </div>
                <button class="tbtn hide-sm"><i class="fas fa-bell"></i></button>
                <button class="tbtn hide-sm"><i class="fas fa-download"></i></button>

                <!-- Profile Dropdown (hover to open, click inside to act) -->
                <div class="profile-wrap">
                    <button class="profile-btn" type="button">
                        <div class="adm-av">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                        <span class="profile-btn-name">{{ auth()->user()->name ?? 'Admin User' }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>

                    <div class="profile-menu">
                        <div class="profile-menu-head">
                            <div class="adm-av">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                            <div>
                                <div class="profile-menu-name">{{ auth()->user()->name ?? 'Admin User' }}</div>
                                <div class="profile-menu-role" data-bn="সুপার অ্যাডমিন" data-en="Super Admin">সুপার অ্যাডমিন</div>
                            </div>
                        </div>
                        <div class="profile-menu-body">
                            <a href="#" class="profile-menu-item"><i class="fas fa-user"></i> <span data-bn="প্রোফাইল দেখুন" data-en="View Profile">প্রোফাইল দেখুন</span></a>
                            <a href="{{ route('backend.settings.index') }}" class="profile-menu-item"><i class="fas fa-cog"></i> <span data-bn="সেটিংস" data-en="Settings">সেটিংস</span></a>
                            <div class="profile-menu-divider"></div>
                            <form action="{{ route('backend.logout') }}" method="POST" style="margin:0">
                                @csrf
                                <button type="submit" class="profile-menu-item danger">
                                    <i class="fas fa-sign-out-alt"></i> <span data-bn="লগআউট" data-en="Logout">লগআউট</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @yield('content')

    </div>
</div>

<script>
    let myChart, myPie;
    let currentLang = localStorage.getItem('lang') || 'bn';

    const chartLabels = {
        bn: ['জানু', 'ফেব্রু', 'মার্চ', 'এপ্রিল', 'মে'],
        en: ['Jan', 'Feb', 'Mar', 'Apr', 'May']
    };
    const chartDatasetLabels = {
        bn: { deposit: 'জমা', withdraw: 'উত্তোলন', loan: 'ঋণ বিতরণ' },
        en: { deposit: 'Deposit', withdraw: 'Withdrawal', loan: 'Loan Disburse' }
    };

    function changeLanguage(lang) {
        currentLang = lang;
        localStorage.setItem('lang', lang);
        document.querySelectorAll('.lang-opt').forEach(opt => {
            opt.classList.toggle('active', opt.dataset.lang === lang);
        });
        document.querySelectorAll('[data-bn][data-en]').forEach(el => {
            const text = lang === 'bn' ? el.dataset.bn : el.dataset.en;
            if (el.tagName === 'SPAN' || el.tagName === 'DIV' || el.tagName === 'P' || el.tagName === 'H1' || el.tagName === 'H2') {
                el.textContent = text;
            } else {
                el.innerHTML = text;
            }
        });
        document.querySelectorAll('[data-placeholder-bn][data-placeholder-en]').forEach(el => {
            el.placeholder = lang === 'bn' ? el.dataset.placeholderBn : el.dataset.placeholderEn;
        });
        document.querySelectorAll('[data-title-bn][data-title-en]').forEach(el => {
            el.title = lang === 'bn' ? el.dataset.titleBn : el.dataset.titleEn;
            el.setAttribute('aria-label', el.title);
        });
        updateCharts();
    }

    function updateCharts() {
        const labels = chartLabels[currentLang];
        const dsLabels = chartDatasetLabels[currentLang];
        if (myChart) {
            myChart.data.labels = labels;
            myChart.data.datasets[0].label = dsLabels.deposit;
            myChart.data.datasets[1].label = dsLabels.withdraw;
            myChart.data.datasets[2].label = dsLabels.loan;
            myChart.update();
        }
    }

    function initCharts() {
        const chartEl = document.getElementById('incomeChart');
        const pieEl = document.getElementById('memberPie');
        if (!chartEl || !pieEl) return;

        const labels = chartLabels[currentLang];
        const dsLabels = chartDatasetLabels[currentLang];

        myChart = new Chart(chartEl, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: dsLabels.deposit, data: [310000,340000,380000,390000,370000], backgroundColor: 'rgba(47,129,247,.8)', borderRadius: 4, borderSkipped: false },
                    { label: dsLabels.withdraw, data: [120000,95000,145000,110000,130000], backgroundColor: 'rgba(248,81,73,.7)', borderRadius: 4, borderSkipped: false },
                    { label: dsLabels.loan, data: [80000,120000,60000,95000,75000], backgroundColor: 'rgba(163,113,247,.7)', borderRadius: 4, borderSkipped: false }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: c => c.dataset.label + ': ৳' + c.raw.toLocaleString() } }
                },
                scales: {
                    x: { grid: { color: 'rgba(128,128,128,.08)' }, ticks: { color: '#848d97', font: { size: 11 } } },
                    y: { grid: { color: 'rgba(128,128,128,.08)' }, ticks: { color: '#848d97', font: { size: 11 }, callback: v => '৳' + (v/1000).toFixed(0) + 'k' } }
                }
            }
        });

        myPie = new Chart(pieEl, {
            type: 'doughnut',
            data: {
                labels: ['সক্রিয়', 'নিয়মিত', 'নিষ্ক্রিয়'],
                datasets: [{ data: [864,287,97], backgroundColor: ['#2f81f7','#3fb950','#f85149'], borderWidth: 2, borderColor: '#1c2128' }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false } } }
        });
    }

    function toggleGroup(header) {
        header.classList.toggle('open');
        header.nextElementSibling.classList.toggle('open');
    }

    function setActive(el) {
        document.querySelectorAll('.nav-link,.nav-direct').forEach(l => l.classList.remove('active'));
        el.classList.add('active');
        if (window.innerWidth <= 768) closeSidebar();
    }

    // page load এ route-based auto-active
    (function autoActiveNav(){
        const path = window.location.pathname;
        let matched = false;

        document.querySelectorAll('.nav-link[href], .nav-direct[href]').forEach(el => {
            const href = el.getAttribute('href');
            if (!href) return;

            if (path === href || (href !== '/' && path.startsWith(href))) {
                el.classList.add('active');
                matched = true;

                const items = el.closest('.nav-items');
                if (items && !items.classList.contains('open')) {
                    items.classList.add('open');
                    const hdr = items.previousElementSibling;
                    if (hdr) hdr.classList.add('open');
                }
            }
        });

        if (!matched) {
            const dash = document.querySelector('.nav-direct');
            if (dash) dash.classList.add('active');
        }
    })();

    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('overlay').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('show');
        document.body.style.overflow = '';
    }

    function toggleTheme() {
        const isLight = document.documentElement.classList.toggle('light');
        document.getElementById('themeIcon').textContent = isLight ? '☀️' : '🌙';
        document.getElementById('themeLabel').textContent = isLight ? 'Light' : 'Dark';
        const t = document.getElementById('togTrack');
        isLight ? t.classList.add('on') : t.classList.remove('on');
        localStorage.setItem('theme', isLight ? 'light' : 'dark');
    }

    (function() {
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light');
            document.getElementById('themeIcon').textContent = '☀️';
            document.getElementById('themeLabel').textContent = 'Light';
            document.getElementById('togTrack').classList.add('on');
        }
        changeLanguage(currentLang);
        initCharts();
    })();
</script>
@stack('scripts')
</body>
</html>
