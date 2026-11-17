@extends('backend.master')

@section('title', 'সদস্য তালিকা')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-members-index-blade-.css') }}">

        {{-- Page Header --}}
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;gap:10px;flex-wrap:wrap">
            <div>
                <h2 style="font-size:16px;font-weight:700;color:var(--text)" data-bn="সদস্য তালিকা" data-en="Member List">সদস্য তালিকা</h2>
                <p style="font-size:11px;color:var(--text3)" data-bn="সকল নিবন্ধিত সদস্যের তথ্য" data-en="All registered member information">সকল নিবন্ধিত সদস্যের তথ্য</p>
            </div>
            <a href="{{ route('backend.members.create') }}"
               style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;background:var(--blue);color:#fff;border-radius:var(--r);font-size:12px;font-weight:700;text-decoration:none;transition:background .15s;font-family:var(--font);white-space:nowrap"
               onmouseover="this.style.background='#1a6fd8'" onmouseout="this.style.background='var(--blue)'">
                <i class="fas fa-user-plus" style="font-size:12px"></i>
                <span data-bn="নতুন সদস্য" data-en="New Member">নতুন সদস্য</span>
            </a>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:var(--green-bg);border:1px solid var(--green-dim);border-radius:var(--r);margin-bottom:12px;font-size:12px;color:var(--green)">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:12px;font-size:12px;color:var(--red)">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Stat Tabs --}}
        <div class="stat-tabs">
            @foreach([
                '' => ['label_bn' => 'সকল', 'label_en' => 'All', 'count' => $counts['all'], 'color' => 'var(--blue)', 'bg' => 'var(--blue-bg)', 'border' => 'var(--blue-dim)'],
                'active' => ['label_bn' => 'সক্রিয়', 'label_en' => 'Active', 'count' => $counts['active'], 'color' => 'var(--green)', 'bg' => 'var(--green-bg)', 'border' => 'var(--green-dim)'],
                'pending' => ['label_bn' => 'যাচাই বাকি', 'label_en' => 'Pending', 'count' => $counts['pending'], 'color' => 'var(--purple)', 'bg' => 'var(--purple-bg)', 'border' => '#4a2580'],
                'inactive' => ['label_bn' => 'নিষ্ক্রিয়', 'label_en' => 'Inactive', 'count' => $counts['inactive'], 'color' => 'var(--red)', 'bg' => 'var(--red-bg)', 'border' => 'var(--red-dim)'],
            ] as $val => $tab)
                @php $isActive = request('status', '') === $val; @endphp
                <a href="{{ route('backend.members.index', array_merge(request()->query(), ['status' => $val])) }}"
                   class="stat-tab"
                   style="{{ $isActive ? 'background:'.$tab['bg'].';color:'.$tab['color'].';border-color:'.$tab['border'] : 'background:var(--bg2);color:var(--text2);border-color:var(--border)' }}">
                    <span data-bn="{{ $tab['label_bn'] }}" data-en="{{ $tab['label_en'] }}">{{ $tab['label_bn'] }}</span>
                    <span style="font-family:var(--mono);font-size:10px">({{ $tab['count'] }})</span>
                </a>
            @endforeach
        </div>

        {{-- Search --}}
        <form method="GET" class="search-row">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="search-input"
                   data-placeholder-bn="নাম, আইডি বা ফোন দিয়ে খুঁজুন..." data-placeholder-en="Search by name, ID or phone..."
                   placeholder="নাম, আইডি বা ফোন দিয়ে খুঁজুন..."
                   onfocus="this.style.borderColor='var(--blue)'" onblur="this.style.borderColor='var(--border)'">
            <button type="submit"
                    style="display:inline-flex;align-items:center;gap:5px;padding:9px 14px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--r);font-size:12px;font-weight:600;color:var(--text2);cursor:pointer;font-family:var(--font);white-space:nowrap"
                    onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--text2)'">
                <i class="fas fa-search" style="font-size:11px"></i>
                <span data-bn="খুঁজুন" data-en="Search">খুঁজুন</span>
            </button>
            @if(request()->hasAny(['search','status']))
                <a href="{{ route('backend.members.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;padding:9px 12px;background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);font-size:12px;color:var(--text2);text-decoration:none"
                   onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--text2)'">
                    <i class="fas fa-times" style="font-size:11px"></i>
                    <span data-bn="রিসেট" data-en="Reset">রিসেট</span>
                </a>
            @endif
            <input type="hidden" name="status" value="{{ request('status') }}">
        </form>

        {{-- Desktop Table --}}
        <div class="panel desktop-table" style="display:none">
            <div style="overflow-x:auto">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th data-bn="সদস্য" data-en="Member">সদস্য</th>
                        <th data-bn="ফোন" data-en="Phone">ফোন</th>
                        <th data-bn="সঞ্চয়" data-en="Savings">সঞ্চয়</th>
                        <th data-bn="যোগদান" data-en="Joined">যোগদান</th>
                        <th data-bn="অবস্থা" data-en="Status">অবস্থা</th>
                        <th data-bn="অ্যাকশন" data-en="Actions">অ্যাকশন</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>
                                <div class="m-wrap">
                                    @if($member->photo)
                                        <img src="{{ Storage::url($member->photo) }}"
                                             style="width:30px;height:30px;border-radius:50%;object-fit:cover;flex-shrink:0">
                                    @else
                                        @php
                                            $colors = ['#2f81f7','#3fb950','#a371f7','#39c5cf','#d29922'];
                                            $c = $colors[crc32($member->name) % count($colors)];
                                        @endphp
                                        <div class="m-av" style="background:{{ $c }}20;color:{{ $c }}">
                                            {{ mb_substr($member->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div style="font-size:13px;font-weight:600;color:var(--text)">{{ $member->name }}</div>
                                        <div class="m-id">{{ $member->member_id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-family:var(--mono);font-size:12px;color:var(--text2)">{{ $member->phone }}</td>
                            <td class="amount-pos">৳{{ number_format($member->savings_balance) }}</td>
                            <td style="font-size:12px;color:var(--text2)">{{ $member->joining_date->format('d M Y') }}</td>
                            <td>
                                @if($member->status === 'active')
                                    <span class="badge active" data-bn="সক্রিয়" data-en="Active"><i class="fas fa-circle" style="font-size:6px"></i> সক্রিয়</span>
                                @elseif($member->status === 'pending')
                                    <span class="badge pending" data-bn="যাচাই বাকি" data-en="Pending"><i class="fas fa-circle" style="font-size:6px"></i> যাচাই বাকি</span>
                                @else
                                    <span class="badge overdue" data-bn="নিষ্ক্রিয়" data-en="Inactive"><i class="fas fa-circle" style="font-size:6px"></i> নিষ্ক্রিয়</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:6px">
                                    <a href="{{ route('backend.members.show', $member) }}"
                                       style="display:inline-flex;align-items:center;gap:3px;font-size:11px;color:var(--blue);text-decoration:none;padding:3px 8px;border:1px solid var(--blue-dim);border-radius:4px;background:var(--blue-bg);font-weight:600"
                                       onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
                                        <i class="fas fa-eye" style="font-size:10px"></i>
                                        <span data-bn="দেখুন" data-en="View">দেখুন</span>
                                    </a>
                                    <a href="{{ route('backend.members.edit', $member) }}"
                                       style="display:inline-flex;align-items:center;gap:3px;font-size:11px;color:var(--text2);text-decoration:none;padding:3px 8px;border:1px solid var(--border);border-radius:4px;background:var(--bg3);font-weight:600"
                                       onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
                                        <i class="fas fa-pen" style="font-size:10px"></i>
                                        <span data-bn="সম্পাদনা" data-en="Edit">সম্পাদনা</span>
                                    </a>
                                    <form method="POST" action="{{ route('backend.members.toggle-status', $member) }}" style="display:inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                style="display:inline-flex;align-items:center;gap:3px;font-size:11px;color:var(--yellow);padding:3px 8px;border:1px solid #5a3d00;border-radius:4px;background:var(--yellow-bg);font-weight:600;cursor:pointer;font-family:var(--font)"
                                                onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
                                            <i class="fas fa-toggle-on" style="font-size:10px"></i>
                                            {{ $member->status === 'active' ? 'নিষ্ক্রিয়' : 'সক্রিয়' }} করুন
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('backend.members.destroy', $member) }}"
                                          onsubmit="return confirm('আপনি কি নিশ্চিত মুছতে চান?')" style="display:inline">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                style="display:inline-flex;align-items:center;gap:3px;font-size:11px;color:var(--red);padding:3px 8px;border:1px solid var(--red-dim);border-radius:4px;background:var(--red-bg);font-weight:600;cursor:pointer;font-family:var(--font)"
                                                onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
                                            <i class="fas fa-trash" style="font-size:10px"></i>
                                            <span data-bn="মুছুন" data-en="Delete">মুছুন</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:40px;color:var(--text3)">
                                <i class="fas fa-users" style="font-size:28px;display:block;margin-bottom:8px;opacity:.3"></i>
                                <span data-bn="কোনো সদস্য পাওয়া যায়নি।" data-en="No members found.">কোনো সদস্য পাওয়া যায়নি।</span>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($members->hasPages())
                <div style="padding:12px 16px;border-top:1px solid var(--border);background:var(--bg3)">
                    {{ $members->links() }}
                </div>
            @endif
        </div>

        {{-- Mobile Cards --}}
        <div class="mobile-cards">
            @forelse($members as $member)
                @php
                    $colors = ['#2f81f7','#3fb950','#a371f7','#39c5cf','#d29922'];
                    $c = $colors[crc32($member->name) % count($colors)];
                @endphp
                <div class="member-card">
                    <div class="member-card-top">
                        @if($member->photo)
                            <img src="{{ Storage::url($member->photo) }}"
                                 style="width:40px;height:40px;border-radius:50%;object-fit:cover;flex-shrink:0">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;background:{{ $c }}20;color:{{ $c }};display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:700;flex-shrink:0">
                                {{ mb_substr($member->name, 0, 1) }}
                            </div>
                        @endif
                        <div class="member-card-info">
                            <div class="member-card-name">{{ $member->name }}</div>
                            <div class="member-card-id">{{ $member->member_id }}</div>
                        </div>
                        @if($member->status === 'active')
                            <span class="badge active" style="flex-shrink:0"><i class="fas fa-circle" style="font-size:6px"></i> সক্রিয়</span>
                        @elseif($member->status === 'pending')
                            <span class="badge pending" style="flex-shrink:0"><i class="fas fa-circle" style="font-size:6px"></i> যাচাই বাকি</span>
                        @else
                            <span class="badge overdue" style="flex-shrink:0"><i class="fas fa-circle" style="font-size:6px"></i> নিষ্ক্রিয়</span>
                        @endif
                    </div>

                    <div class="member-card-meta">
                        <div style="display:flex;align-items:center;gap:5px;color:var(--text2)">
                            <i class="fas fa-phone" style="font-size:11px"></i>
                            <span style="font-family:var(--mono)">{{ $member->phone }}</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:5px">
                            <span style="font-size:11px;color:var(--text3)">সঞ্চয়:</span>
                            <span class="amount-pos" style="font-size:13px">৳{{ number_format($member->savings_balance) }}</span>
                        </div>
                        <div style="font-size:11px;color:var(--text3)">{{ $member->joining_date->format('d M Y') }}</div>
                    </div>

                    <div class="member-card-actions">
                        <a href="{{ route('backend.members.show', $member) }}"
                           class="act-btn" style="color:var(--blue);border-color:var(--blue-dim);background:var(--blue-bg)">
                            <i class="fas fa-eye" style="font-size:10px"></i> দেখুন
                        </a>
                        <a href="{{ route('backend.members.edit', $member) }}"
                           class="act-btn" style="color:var(--text2);border-color:var(--border);background:var(--bg3)">
                            <i class="fas fa-pen" style="font-size:10px"></i> সম্পাদনা
                        </a>
                        <form method="POST" action="{{ route('backend.members.toggle-status', $member) }}" style="display:inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="act-btn" style="color:var(--yellow);border-color:#5a3d00;background:var(--yellow-bg)">
                                <i class="fas fa-toggle-on" style="font-size:10px"></i>
                                {{ $member->status === 'active' ? 'নিষ্ক্রিয়' : 'সক্রিয়' }} করুন
                            </button>
                        </form>
                        <form method="POST" action="{{ route('backend.members.destroy', $member) }}"
                              onsubmit="return confirm('আপনি কি নিশ্চিত মুছতে চান?')" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="act-btn" style="color:var(--red);border-color:var(--red-dim);background:var(--red-bg)">
                                <i class="fas fa-trash" style="font-size:10px"></i> মুছুন
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="text-align:center;padding:50px 20px;color:var(--text3)">
                    <i class="fas fa-users" style="font-size:36px;display:block;margin-bottom:10px;opacity:.3"></i>
                    <span>কোনো সদস্য পাওয়া যায়নি।</span>
                </div>
            @endforelse

            @if($members->hasPages())
                <div style="padding:12px 0;margin-top:6px">
                    {{ $members->links() }}
                </div>
            @endif
        </div>

        <script>
            (function() {
                function syncPlaceholders() {
                    const lang = localStorage.getItem('lang') || 'bn';
                    document.querySelectorAll('[data-placeholder-bn]').forEach(el => {
                        el.placeholder = lang === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderBn;
                    });
                }
                syncPlaceholders();
                const orig = window.changeLanguage;
                window.changeLanguage = function(lang) {
                    if (orig) orig(lang);
                    syncPlaceholders();
                };
            })();
        </script>

    </div>

@endsection
