<aside class="portal-sidebar" id="portalSidebar">
    <a class="sidebar-brand" href="{{ route('external-loans.dashboard') }}"><img src="{{ $logo }}" alt="লোগো"><span><b>সোসাইটি ওয়েলফেয়ার</b><small>লোন গ্রাহক পোর্টাল</small></span></a>
    <div class="sidebar-profile"><span class="profile-avatar">{{ mb_substr($account->name, 0, 1) }}</span><div><b>{{ $account->name }}</b><small>{{ $account->phone }}</small></div></div>
    <nav class="portal-nav" aria-label="প্রধান মেনু">
        <span class="nav-caption">মূল মেনু</span>
        <a class="{{ $active === 'dashboard' ? 'active' : '' }}" href="{{ route('external-loans.dashboard') }}">▦ <span>ড্যাশবোর্ড</span></a>
        <a class="{{ $active === 'transactions' ? 'active' : '' }}" href="{{ route('external-loans.transactions') }}">▤ <span>লেনদেন ও রসিদ</span></a>
        <span class="nav-caption account-caption">অ্যাকাউন্ট</span>
        <a class="{{ $active === 'profile' ? 'active' : '' }}" href="{{ route('external-loans.profile') }}">◉ <span>প্রোফাইল</span></a>
        <a class="{{ $active === 'password' ? 'active' : '' }}" href="{{ route('external-loans.password') }}">🔒 <span>পাসওয়ার্ড পরিবর্তন</span></a>
    </nav>
    <form method="POST" action="{{ route('external-loans.logout') }}" class="sidebar-logout">@csrf<button type="submit">↪ <span>লগআউট</span></button></form>
    <small class="sidebar-foot">আপনার তথ্য নিরাপদে সংরক্ষিত</small>
</aside>
<button class="sidebar-backdrop" type="button" aria-label="মেনু বন্ধ করুন" onclick="document.body.classList.remove('sidebar-open')"></button>
