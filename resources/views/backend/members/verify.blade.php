@extends('backend.master')

@section('title', 'সদস্য যাচাই')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-members-verify-blade-.css') }}">

        {{-- Flash --}}
        @if(session('success'))
            <div class="flash-ok"><i class="fas fa-check-circle" style="flex-shrink:0;margin-top:1px"></i><span>{{ session('success') }}</span></div>
        @endif
        @if(session('error'))
            <div class="flash-err"><i class="fas fa-exclamation-circle" style="flex-shrink:0;margin-top:1px"></i><span>{{ session('error') }}</span></div>
        @endif

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)">
                    <span class="t" data-bn="সদস্য যাচাই" data-en="Member Verification">সদস্য যাচাই</span>
                </h2>
                <p style="font-size:11px;color:var(--text3)">
                    <span class="t" data-bn="অপেক্ষমাণ সদস্য অনুমোদন করুন বা NID/ফোন দিয়ে খুঁজুন" data-en="Approve pending members or search by NID / Phone">অপেক্ষমাণ সদস্য অনুমোদন করুন বা NID/ফোন দিয়ে খুঁজুন</span>
                </p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <div class="vfy-stat" style="background:var(--yellow-bg,#fefce8);border:1px solid var(--yellow-dim,#fde68a)">
                    <div style="font-size:18px;font-weight:800;color:var(--yellow,#ca8a04)">{{ $pendingCount }}</div>
                    <div style="font-size:10px;color:var(--yellow,#ca8a04);font-weight:600"><span class="t" data-bn="অপেক্ষমাণ" data-en="Pending">অপেক্ষমাণ</span></div>
                </div>
                <div class="vfy-stat" style="background:#dcfce7;border:1px solid #bbf7d0">
                    <div style="font-size:18px;font-weight:800;color:#16a34a">{{ $activeCount }}</div>
                    <div style="font-size:10px;color:#16a34a;font-weight:600"><span class="t" data-bn="সক্রিয়" data-en="Active">সক্রিয়</span></div>
                </div>
            </div>
        </div>

        <div class="vfy-grid">

            {{-- ══ LEFT: Pending List ══ --}}
            <div class="section-card" style="align-self:start">
                <div class="section-head">
                    <i class="fas fa-clock"></i>
                    <span class="t" data-bn="অপেক্ষমাণ সদস্য" data-en="Pending Members">অপেক্ষমাণ সদস্য</span>
                    <span class="s-badge">{{ $pendingMembers->count() }}</span>
                </div>
                <div class="section-body" style="padding:10px">

                    <div class="search-wrap" style="margin-bottom:10px">
                        <i class="fas fa-search s-icon"></i>
                        <input type="text" class="search-input" id="pend-search"
                               data-placeholder-bn="নাম / ফোন খুঁজুন..."
                               data-placeholder-en="Search name / phone..."
                               placeholder="নাম / ফোন খুঁজুন...">
                    </div>

                    <div id="pend-list">
                        @forelse($pendingMembers as $pm)
                            <div class="pend-item"
                                 data-id="{{ $pm->id }}"
                                 data-name="{{ strtolower($pm->name) }} {{ strtolower($pm->phone) }}"
                                 onclick="vfySelectMember({{ $pm->id }}, this)">
                                <div class="pend-avatar">
                                    @if($pm->photo)
                                        <img src="{{ Storage::url($pm->photo) }}" alt="">
                                    @else
                                        {{ strtoupper(substr($pm->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="pend-info">
                                    <div class="pend-name">{{ $pm->name }}</div>
                                    <div class="pend-meta">{{ $pm->phone }}@if($pm->member_id) &nbsp;·&nbsp;{{ $pm->member_id }}@endif</div>
                                </div>
                                <div class="pend-date">
                                    {{ optional($pm->joining_date)->format('d M') ?? optional($pm->created_at)->format('d M') }}
                                </div>
                            </div>
                        @empty
                            <div class="no-result">
                                <i class="fas fa-check-circle" style="color:#16a34a"></i>
                                <p><span class="t" data-bn="কোনো অপেক্ষমাণ সদস্য নেই" data-en="No pending members">কোনো অপেক্ষমাণ সদস্য নেই</span></p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>

            {{-- ══ RIGHT: Detail + Search ══ --}}
            <div style="display:flex;flex-direction:column;gap:14px">

                {{-- Detail Panel --}}
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-id-card"></i>
                        <span class="t" data-bn="সদস্যের বিবরণ" data-en="Member Details">সদস্যের বিবরণ</span>
                    </div>
                    <div id="detail-panel">
                        <div class="detail-empty">
                            <i class="fas fa-hand-pointer"></i>
                            <p><span class="t" data-bn="বাম তালিকা থেকে একজন সদস্য নির্বাচন করুন" data-en="Select a member from the left list">বাম তালিকা থেকে একজন সদস্য নির্বাচন করুন</span></p>
                        </div>
                    </div>
                </div>

                {{-- NID / Phone Search --}}
                <div class="section-card">
                    <div class="section-head">
                        <i class="fas fa-search"></i>
                        <span class="t" data-bn="NID / ফোন দিয়ে খুঁজুন" data-en="Search by NID / Phone">NID / ফোন দিয়ে খুঁজুন</span>
                    </div>
                    <div class="section-body">
                        <form id="vfy-search-form" onsubmit="vfySearch(event)">
                            @csrf
                            <div style="display:flex;gap:8px;flex-wrap:wrap">
                                <div style="flex:1;min-width:160px" class="search-wrap">
                                    <i class="fas fa-search s-icon"></i>
                                    <input type="text" name="query" id="vfy-query" class="search-input"
                                           data-placeholder-bn="NID নম্বর বা মোবাইল নম্বর লিখুন"
                                           data-placeholder-en="Enter NID or mobile number"
                                           placeholder="NID নম্বর বা মোবাইল নম্বর লিখুন"
                                           required>
                                </div>
                                <button type="submit" id="vfy-search-btn"
                                        style="display:inline-flex;align-items:center;gap:7px;padding:9px 16px;background:var(--blue);border:none;border-radius:var(--r);font-size:13px;font-weight:600;color:#fff;cursor:pointer;font-family:var(--font);transition:background .15s;white-space:nowrap;flex-shrink:0">
                                    <div class="v-spinner"></div>
                                    <span class="v-btxt"><i class="fas fa-search" style="font-size:11px"></i> <span class="t" data-bn="খুঁজুন" data-en="Search">খুঁজুন</span></span>
                                </button>
                            </div>
                        </form>
                        <div id="vfy-result" style="margin-top:12px"></div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Hidden forms --}}
        <form id="vfy-approve-form" method="POST" style="display:none">@csrf @method('PATCH')</form>
        <form id="vfy-reject-form" method="POST" style="display:none">@csrf @method('PATCH')</form>

        <script>
            (function(){

                /* ════════════════════════════════════════════
                   1. ACTIVE NAV — route-based auto detection
                ════════════════════════════════════════════ */
                (function setActiveNav(){
                    const path = window.location.pathname;
                    document.querySelectorAll('.nav-link, .nav-direct').forEach(el => {
                        const href = el.getAttribute('href');
                        if (href && path === href) {
                            el.classList.add('active');
                            // open parent group if collapsed
                            const items = el.closest('.nav-items');
                            if (items && !items.classList.contains('open')) {
                                items.classList.add('open');
                                const hdr = items.previousElementSibling;
                                if (hdr) hdr.classList.add('open');
                            }
                        } else {
                            el.classList.remove('active');
                        }
                    });
                })();

                /* ════════════════════════════════════════════
                   2. LANGUAGE SYNC — mirrors master's system
                ════════════════════════════════════════════ */
                function vfySyncLang(lang) {
                    lang = lang || localStorage.getItem('lang') || 'bn';

                    // text nodes — uses .t class to avoid clobbering icon children
                    document.querySelectorAll('.t[data-bn][data-en]').forEach(el => {
                        el.textContent = lang === 'en' ? el.dataset.en : el.dataset.bn;
                    });

                    // placeholders
                    document.querySelectorAll('[data-placeholder-bn]').forEach(el => {
                        el.placeholder = lang === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderBn;
                    });
                }

                // hook into master's changeLanguage
                const _origChangeLang = window.changeLanguage;
                window.changeLanguage = function(lang) {
                    if (_origChangeLang) _origChangeLang(lang);
                    vfySyncLang(lang);
                };

                // run on load
                vfySyncLang();

                /* ════════════════════════════════════════════
                   3. MEMBER DATA
                ════════════════════════════════════════════ */
                const members = @json($pendingMembers->keyBy('id'));

                /* ════════════════════════════════════════════
                   4. SELECT PENDING MEMBER → SHOW DETAIL
                ════════════════════════════════════════════ */
                window.vfySelectMember = function(id, el) {
                    document.querySelectorAll('.pend-item').forEach(i => i.classList.remove('selected'));
                    el.classList.add('selected');
                    const m = members[id];
                    if (m) renderDetail(m);
                };

                function avatarHtml(m, size) {
                    size = size || 64;
                    if (m.photo) {
                        return `<div class="detail-photo"><img src="/storage/${m.photo}" alt=""></div>`;
                    }
                    const init = (m.name || '?')[0].toUpperCase();
                    return `<div class="detail-photo" style="font-size:${Math.round(size/3)}px;font-weight:700;color:var(--text2)">${init}</div>`;
                }

                function renderDetail(m) {
                    const lang     = localStorage.getItem('lang') || 'bn';
                    const joinDate = m.joining_date    ? new Date(m.joining_date).toLocaleDateString(lang === 'en' ? 'en-GB' : 'bn-BD') : '—';
                    const dob      = m.date_of_birth   ? new Date(m.date_of_birth).toLocaleDateString(lang === 'en' ? 'en-GB' : 'bn-BD') : null;

                    const L = {
                        mobile   : lang === 'en' ? 'Mobile'   : 'মোবাইল',
                        email    : lang === 'en' ? 'Email'     : 'ইমেইল',
                        nid      : lang === 'en' ? 'National ID' : 'জাতীয় পরিচয়পত্র',
                        dob      : lang === 'en' ? 'Date of Birth' : 'জন্ম তারিখ',
                        address  : lang === 'en' ? 'Address'   : 'ঠিকানা',
                        joined   : lang === 'en' ? 'Joined'    : 'যোগদান',
                        naStr    : lang === 'en' ? 'Not provided' : 'দেওয়া হয়নি',
                        approve  : lang === 'en' ? 'Approve'   : 'অনুমোদন করুন',
                        reject   : lang === 'en' ? 'Reject'    : 'প্রত্যাখ্যান করুন',
                        profile  : lang === 'en' ? 'Full Profile' : 'পূর্ণ প্রোফাইল',
                        nomTitle : lang === 'en' ? 'Nominee Information' : 'নমিনির তথ্য',
                        nomName  : lang === 'en' ? 'Name'      : 'নাম',
                        nomPhone : lang === 'en' ? 'Phone'     : 'ফোন',
                        nomRel   : lang === 'en' ? 'Relation'  : 'সম্পর্ক',
                    };

                    document.getElementById('detail-panel').innerHTML = `
            <div class="detail-header">
                ${avatarHtml(m)}
                <div style="flex:1;min-width:0">
                    <div class="detail-name">${m.name}${m.name_bn ? ` <span style="font-weight:400;font-size:13px;color:var(--text2)">(${m.name_bn})</span>` : ''}</div>
                    <div class="detail-id">${m.member_id || ''}</div>
                    <div class="detail-joined">${L.joined}: ${joinDate}</div>
                </div>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-key">${L.mobile}</div>
                    <div class="info-val">${m.phone}</div>
                </div>
                <div class="info-item">
                    <div class="info-key">${L.email}</div>
                    <div class="info-val ${m.email ? '' : 'empty'}">${m.email || L.naStr}</div>
                </div>
                <div class="info-item">
                    <div class="info-key">${L.nid}</div>
                    <div class="info-val ${m.nid ? '' : 'empty'}">${m.nid || L.naStr}</div>
                </div>
                <div class="info-item">
                    <div class="info-key">${L.dob}</div>
                    <div class="info-val ${dob ? '' : 'empty'}">${dob || L.naStr}</div>
                </div>
                <div class="info-item" style="grid-column:1/-1">
                    <div class="info-key">${L.address}</div>
                    <div class="info-val ${m.address ? '' : 'empty'}">${m.address || L.naStr}</div>
                </div>
            </div>
            ${(m.nominee_name || m.nominee_phone) ? `
            <div class="nominee-block">
                <div class="nominee-title"><i class="fas fa-user-check" style="font-size:11px;color:var(--blue)"></i> ${L.nomTitle}</div>
                <div style="display:flex;gap:16px;flex-wrap:wrap;font-size:12px;color:var(--text2)">
                    ${m.nominee_name  ? `<span><b>${L.nomName}:</b> ${m.nominee_name}</span>`  : ''}
                    ${m.nominee_phone ? `<span><b>${L.nomPhone}:</b> ${m.nominee_phone}</span>` : ''}
                    ${m.nominee_relation ? `<span><b>${L.nomRel}:</b> ${m.nominee_relation}</span>` : ''}
                </div>
            </div>` : ''}
            <div class="action-bar">
                <button class="btn-approve" onclick="vfyDoAction('approve',${m.id})">
                    <i class="fas fa-check"></i> ${L.approve}
                </button>
                <button class="btn-reject" onclick="vfyDoAction('reject',${m.id})">
                    <i class="fas fa-times"></i> ${L.reject}
                </button>
                <a href="/backend/members/${m.id}" class="btn-view">
                    <i class="fas fa-external-link-alt" style="font-size:10px"></i> ${L.profile}
                </a>
            </div>
        `;
                }

                /* ════════════════════════════════════════════
                   5. APPROVE / REJECT
                ════════════════════════════════════════════ */
                window.vfyDoAction = function(action, id) {
                    const lang = localStorage.getItem('lang') || 'bn';
                    const msg  = action === 'approve'
                        ? (lang === 'en' ? 'Activate this member?' : 'এই সদস্যকে সক্রিয় করতে চান?')
                        : (lang === 'en' ? 'Reject this member?'  : 'এই সদস্যকে প্রত্যাখ্যান করতে চান?');
                    if (!confirm(msg)) return;
                    const form = document.getElementById(action === 'approve' ? 'vfy-approve-form' : 'vfy-reject-form');
                    form.action = `/backend/members/${id}/toggle-status`;
                    form.submit();
                };

                /* ════════════════════════════════════════════
                   6. PENDING LIST FILTER
                ════════════════════════════════════════════ */
                document.getElementById('pend-search').addEventListener('input', function(){
                    const q = this.value.toLowerCase().trim();
                    document.querySelectorAll('.pend-item').forEach(el => {
                        el.style.display = (!q || el.dataset.name.includes(q)) ? '' : 'none';
                    });
                });

                /* ════════════════════════════════════════════
                   7. AJAX SEARCH
                ════════════════════════════════════════════ */
                window.vfySearch = function(e) {
                    e.preventDefault();
                    const query  = document.getElementById('vfy-query').value.trim();
                    const btn    = document.getElementById('vfy-search-btn');
                    const result = document.getElementById('vfy-result');
                    if (!query) return;

                    btn.classList.add('v-loading');
                    result.innerHTML = '';

                    fetch(`{{ route('backend.members.search') }}?query=${encodeURIComponent(query)}`, {
                        headers: {'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}
                    })
                        .then(r => r.json())
                        .then(data => {
                            btn.classList.remove('v-loading');
                            if (data.members && data.members.length) {
                                result.innerHTML = data.members.map(renderSearchCard).join('');
                            } else {
                                const lang = localStorage.getItem('lang') || 'bn';
                                result.innerHTML = `<div class="no-result"><i class="fas fa-search"></i><p>${lang === 'en' ? 'No member found' : 'কোনো সদস্য পাওয়া যায়নি'}</p></div>`;
                            }
                        })
                        .catch(() => {
                            btn.classList.remove('v-loading');
                            const lang = localStorage.getItem('lang') || 'bn';
                            result.innerHTML = `<div class="no-result"><i class="fas fa-exclamation-circle" style="color:var(--red)"></i><p>${lang === 'en' ? 'Server error' : 'সার্ভার ত্রুটি হয়েছে'}</p></div>`;
                        });
                };

                function statusPill(status) {
                    const lang = localStorage.getItem('lang') || 'bn';
                    const map = {
                        active:   ['status-active',   'fas fa-check-circle', lang==='en'?'Active':'সক্রিয়'],
                        inactive: ['status-inactive',  'fas fa-ban',          lang==='en'?'Inactive':'নিষ্ক্রিয়'],
                        pending:  ['status-pending',   'fas fa-clock',        lang==='en'?'Pending':'অপেক্ষমাণ'],
                    };
                    const [cls, icon, label] = map[status] || map['pending'];
                    return `<span class="status-pill ${cls}"><i class="${icon}" style="font-size:9px"></i> ${label}</span>`;
                }

                function renderSearchCard(m) {
                    const lang   = localStorage.getItem('lang') || 'bn';
                    const init   = (m.name || '?')[0].toUpperCase();
                    const photo  = m.photo ? `<img src="/storage/${m.photo}" alt="">` : init;
                    const dob    = m.date_of_birth ? new Date(m.date_of_birth).toLocaleDateString(lang === 'en' ? 'en-GB' : 'bn-BD') : null;
                    const approve = lang === 'en' ? 'Approve' : 'অনুমোদন';
                    const reject  = lang === 'en' ? 'Reject'  : 'প্রত্যাখ্যান';
                    const profile = lang === 'en' ? 'Profile' : 'প্রোফাইল';

                    return `
        <div class="result-card">
            <div class="result-header">
                <div class="result-avatar">${photo}</div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:700;color:var(--text)">${m.name}${m.name_bn ? ` <span style="font-weight:400;color:var(--text2)">(${m.name_bn})</span>` : ''}</div>
                    <div style="font-size:11px;color:var(--text3);margin-top:2px">${m.member_id || ''}&nbsp;·&nbsp;${m.phone}</div>
                </div>
                <div>${statusPill(m.status)}</div>
            </div>
            <div class="info-grid" style="padding:12px 14px">
                ${m.nid   ? `<div class="info-item"><div class="info-key">NID</div><div class="info-val">${m.nid}</div></div>` : ''}
                ${dob     ? `<div class="info-item"><div class="info-key">${lang==='en'?'Date of Birth':'জন্ম তারিখ'}</div><div class="info-val">${dob}</div></div>` : ''}
                ${m.address ? `<div class="info-item" style="grid-column:1/-1"><div class="info-key">${lang==='en'?'Address':'ঠিকানা'}</div><div class="info-val">${m.address}</div></div>` : ''}
            </div>
            <div style="padding:0 14px 12px;display:flex;gap:8px;flex-wrap:wrap">
                ${m.status === 'pending' ? `
                    <button class="btn-approve" style="font-size:12px;padding:6px 12px" onclick="vfyDoAction('approve',${m.id})">
                        <i class="fas fa-check"></i> ${approve}
                    </button>
                    <button class="btn-reject" style="font-size:12px;padding:6px 12px" onclick="vfyDoAction('reject',${m.id})">
                        <i class="fas fa-times"></i> ${reject}
                    </button>
                ` : ''}
                <a href="/backend/members/${m.id}" class="btn-view" style="margin-left:0;font-size:12px">
                    <i class="fas fa-external-link-alt" style="font-size:10px"></i> ${profile}
                </a>
            </div>
        </div>`;
                }

            })();
        </script>

    </div>
@endsection
