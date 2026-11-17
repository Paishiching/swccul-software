@extends('backend.master')

@section('title', $member->name . ' — সদস্য প্রোফাইল')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-members-show-blade-.css') }}">

        {{-- Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.members.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">{{ $member->name }}</h2>
                    <p style="font-size:11px;color:var(--text3);font-family:var(--mono)">{{ $member->member_id }}</p>
                </div>
            </div>
            <div class="header-actions">
                <a href="{{ route('backend.members.edit', $member) }}"
                   style="display:inline-flex;align-items:center;gap:5px;padding:7px 14px;background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);font-size:12px;font-weight:600;color:var(--text2);text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-pen" style="font-size:11px"></i>
                    <span data-bn="সম্পাদনা" data-en="Edit">সম্পাদনা</span>
                </a>
                <form method="POST" action="{{ route('backend.members.toggle-status', $member) }}" style="display:inline">
                    @csrf @method('PATCH')
                    <button type="submit"
                            style="display:inline-flex;align-items:center;gap:5px;padding:7px 14px;background:var(--yellow-bg);border:1px solid #5a3d00;border-radius:var(--r);font-size:12px;font-weight:600;color:var(--yellow);cursor:pointer;font-family:var(--font);white-space:nowrap"
                            onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
                        <i class="fas fa-toggle-{{ $member->status === 'active' ? 'on' : 'off' }}" style="font-size:11px"></i>
                        {{ $member->status === 'active' ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div style="display:flex;align-items:center;gap:8px;padding:10px 14px;background:var(--green-bg);border:1px solid var(--green-dim);border-radius:var(--r);margin-bottom:14px;font-size:12px;color:var(--green)">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="profile-grid">

            {{-- Left: Profile Card --}}
            <div style="display:flex;flex-direction:column;gap:14px">

                {{-- Avatar + Basic --}}
                <div class="panel" style="padding:20px;text-align:center">
                    @if($member->photo)
                        <img src="{{ Storage::url($member->photo) }}"
                             style="width:72px;height:72px;border-radius:50%;object-fit:cover;margin:0 auto 12px;display:block;border:2px solid var(--border2)">
                    @else
                        @php
                            $colors = ['#2f81f7','#3fb950','#a371f7','#39c5cf','#d29922'];
                            $c = $colors[crc32($member->name) % count($colors)];
                        @endphp
                        <div style="width:72px;height:72px;border-radius:50%;background:{{ $c }}25;color:{{ $c }};display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;margin:0 auto 12px">
                            {{ mb_substr($member->name, 0, 1) }}
                        </div>
                    @endif

                    <div style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:3px">{{ $member->name }}</div>
                    @if($member->name_bn)
                        <div style="font-size:12px;color:var(--text2);margin-bottom:8px">{{ $member->name_bn }}</div>
                    @endif
                    <div style="font-size:11px;color:var(--text3);font-family:var(--mono);margin-bottom:12px">{{ $member->member_id }}</div>

                    @if($member->status === 'active')
                        <span class="badge active"><i class="fas fa-circle" style="font-size:6px"></i> সক্রিয়</span>
                    @elseif($member->status === 'pending')
                        <span class="badge pending"><i class="fas fa-circle" style="font-size:6px"></i> যাচাই বাকি</span>
                    @else
                        <span class="badge overdue"><i class="fas fa-circle" style="font-size:6px"></i> নিষ্ক্রিয়</span>
                    @endif
                </div>

                {{-- Contact Info --}}
                <div class="panel">
                    <div class="panel-head">
                        <div class="panel-title"><i class="fas fa-address-card"></i> <span data-bn="যোগাযোগ তথ্য" data-en="Contact Info">যোগাযোগ তথ্য</span></div>
                    </div>
                    <div class="panel-body" style="padding:0">
                        <table class="info-table">
                            <tr>
                                <td class="td-label"><i class="fas fa-phone" style="width:14px;margin-right:5px"></i><span data-bn="মোবাইল" data-en="Mobile">মোবাইল</span></td>
                                <td class="td-val" style="font-family:var(--mono)">{{ $member->phone }}</td>
                            </tr>
                            @if($member->email)
                                <tr>
                                    <td class="td-label"><i class="fas fa-envelope" style="width:14px;margin-right:5px"></i><span data-bn="ইমেইল" data-en="Email">ইমেইল</span></td>
                                    <td class="td-val" style="word-break:break-all">{{ $member->email }}</td>
                                </tr>
                            @endif
                            @if($member->nid)
                                <tr>
                                    <td class="td-label"><i class="fas fa-id-card" style="width:14px;margin-right:5px"></i>NID</td>
                                    <td class="td-val" style="font-family:var(--mono)">{{ $member->nid }}</td>
                                </tr>
                            @endif
                            @if($member->date_of_birth)
                                <tr>
                                    <td class="td-label"><i class="fas fa-birthday-cake" style="width:14px;margin-right:5px"></i><span data-bn="জন্ম তারিখ" data-en="DOB">জন্ম তারিখ</span></td>
                                    <td class="td-val">{{ \Carbon\Carbon::parse($member->date_of_birth)->format('d M Y') }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td class="td-label"><i class="fas fa-calendar-check" style="width:14px;margin-right:5px"></i><span data-bn="যোগদান" data-en="Joined">যোগদান</span></td>
                                <td class="td-val">{{ $member->joining_date->format('d M Y') }}</td>
                            </tr>
                            @if($member->address)
                                <tr>
                                    <td class="td-label"><i class="fas fa-map-marker-alt" style="width:14px;margin-right:5px"></i><span data-bn="ঠিকানা" data-en="Address">ঠিকানা</span></td>
                                    <td class="td-val" style="line-height:1.5">{{ $member->address }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                </div>

                {{-- Nominee --}}
                @if($member->nominee_name)
                    <div class="panel">
                        <div class="panel-head">
                            <div class="panel-title"><i class="fas fa-user-check"></i> <span data-bn="নমিনির তথ্য" data-en="Nominee Info">নমিনির তথ্য</span></div>
                        </div>
                        <div class="panel-body" style="padding:0">
                            <table class="info-table">
                                <tr>
                                    <td class="td-label"><span data-bn="নাম" data-en="Name">নাম</span></td>
                                    <td class="td-val">{{ $member->nominee_name }}</td>
                                </tr>
                                @if($member->nominee_phone)
                                    <tr>
                                        <td class="td-label"><span data-bn="ফোন" data-en="Phone">ফোন</span></td>
                                        <td class="td-val" style="font-family:var(--mono)">{{ $member->nominee_phone }}</td>
                                    </tr>
                                @endif
                                @if($member->nominee_relation)
                                    <tr>
                                        <td class="td-label"><span data-bn="সম্পর্ক" data-en="Relation">সম্পর্ক</span></td>
                                        <td class="td-val">{{ $member->nominee_relation }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                @endif

            </div>

            {{-- Right: Stats + Transactions + Loans --}}
            <div style="display:flex;flex-direction:column;gap:14px">

                {{-- Mini Stats --}}
                <div class="mini-grid-3">
                    <div class="mini-stat">
                        <div class="mini-stat-label" data-bn="সঞ্চয় ব্যালেন্স" data-en="Savings Balance">সঞ্চয় ব্যালেন্স</div>
                        <div class="mini-stat-value c-green">৳{{ number_format($member->savings_balance ?? 0) }}</div>
                    </div>
                    <div class="mini-stat">
                        <div class="mini-stat-label" data-bn="মোট ঋণ" data-en="Total Loans">মোট ঋণ</div>
                        <div class="mini-stat-value c-purple">{{ $member->loans_count ?? $member->loans->count() }}</div>
                    </div>
                    <div class="mini-stat">
                        <div class="mini-stat-label" data-bn="মোট লেনদেন" data-en="Total Transactions">মোট লেনদেন</div>
                        <div class="mini-stat-value c-blue">{{ $member->transactions_count ?? $member->transactions->count() }}</div>
                    </div>
                </div>

                {{-- Recent Transactions --}}
                <div class="panel">
                    <div class="panel-head">
                        <div class="panel-title"><i class="fas fa-exchange-alt"></i> <span data-bn="সাম্প্রতিক লেনদেন" data-en="Recent Transactions">সাম্প্রতিক লেনদেন</span></div>
                        <a href="{{ route('backend.transactions.index', ['member' => $member->id]) }}"
                           class="panel-action" data-bn="সব দেখুন →" data-en="View All →">সব দেখুন →</a>
                    </div>
                    @if($member->transactions && $member->transactions->count())
                        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch">
                            <table class="data-table" style="min-width:340px">
                                <thead>
                                <tr>
                                    <th data-bn="তারিখ" data-en="Date">তারিখ</th>
                                    <th data-bn="ধরন" data-en="Type">ধরন</th>
                                    <th data-bn="পরিমাণ" data-en="Amount">পরিমাণ</th>
                                    <th data-bn="বিবরণ" data-en="Note">বিবরণ</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($member->transactions as $tx)
                                    <tr>
                                        <td style="font-size:11px;color:var(--text2);white-space:nowrap">{{ $tx->created_at->format('d M Y') }}</td>
                                        <td>
                                            @if($tx->type === 'deposit')
                                                <span class="tx-type deposit"><i class="fas fa-arrow-down" style="font-size:9px"></i> <span data-bn="জমা" data-en="Deposit">জমা</span></span>
                                            @elseif($tx->type === 'withdraw')
                                                <span class="tx-type withdraw"><i class="fas fa-arrow-up" style="font-size:9px"></i> <span data-bn="উত্তোলন" data-en="Withdraw">উত্তোলন</span></span>
                                            @elseif($tx->type === 'loan')
                                                <span class="tx-type loan"><i class="fas fa-hand-holding-usd" style="font-size:9px"></i> <span data-bn="ঋণ" data-en="Loan">ঋণ</span></span>
                                            @else
                                                <span class="tx-type saving"><i class="fas fa-piggy-bank" style="font-size:9px"></i> {{ $tx->type }}</span>
                                            @endif
                                        </td>
                                        <td class="{{ in_array($tx->type, ['deposit','saving']) ? 'amount-pos' : 'amount-neg' }}" style="white-space:nowrap">
                                            {{ in_array($tx->type, ['deposit','saving']) ? '+' : '-' }}৳{{ number_format($tx->amount) }}
                                        </td>
                                        <td style="font-size:11px;color:var(--text3)">{{ $tx->note ?? '—' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div style="padding:30px;text-align:center;color:var(--text3);font-size:12px">
                            <i class="fas fa-exchange-alt" style="font-size:22px;display:block;margin-bottom:6px;opacity:.3"></i>
                            <span data-bn="কোনো লেনদেন নেই" data-en="No transactions yet">কোনো লেনদেন নেই</span>
                        </div>
                    @endif
                </div>

                {{-- Loans --}}
                <div class="panel">
                    <div class="panel-head">
                        <div class="panel-title"><i class="fas fa-hand-holding-usd"></i> <span data-bn="ঋণের তালিকা" data-en="Loan List">ঋণের তালিকা</span></div>
                        <a href="{{ route('backend.loans.index', ['member' => $member->id]) }}"
                           class="panel-action" data-bn="সব দেখুন →" data-en="View All →">সব দেখুন →</a>
                    </div>
                    @if($member->loans && $member->loans->count())
                        <div class="panel-body" style="padding:8px 14px">
                            @foreach($member->loans as $loan)
                                <div class="loan-item">
                                    <div class="loan-row">
                                        <span class="loan-name">
                                            ৳{{ number_format($loan->amount) }}
                                            @if($loan->status === 'active')
                                                <span class="badge active" style="font-size:9px;padding:1px 6px;margin-left:4px" data-bn="সক্রিয়" data-en="Active">সক্রিয়</span>
                                            @elseif($loan->status === 'pending')
                                                <span class="badge pending" style="font-size:9px;padding:1px 6px;margin-left:4px" data-bn="অপেক্ষমাণ" data-en="Pending">অপেক্ষমাণ</span>
                                            @elseif($loan->status === 'paid')
                                                <span class="badge paid" style="font-size:9px;padding:1px 6px;margin-left:4px" data-bn="পরিশোধিত" data-en="Paid">পরিশোধিত</span>
                                            @endif
                                        </span>
                                        <span class="loan-amount">পরিশোধ: ৳{{ number_format($loan->paid_amount ?? 0) }}</span>
                                    </div>
                                    @php
                                        $pct = $loan->amount > 0 ? min(100, round(($loan->paid_amount ?? 0) / $loan->amount * 100)) : 0;
                                    @endphp
                                    <div class="prog">
                                        <div class="prog-fill" style="width:{{ $pct }}%;background:{{ $pct >= 100 ? 'var(--green)' : ($pct > 50 ? 'var(--blue)' : 'var(--yellow)') }}"></div>
                                    </div>
                                    <div class="loan-meta">
                                        <span>{{ $pct }}% <span data-bn="পরিশোধিত" data-en="paid">পরিশোধিত</span></span>
                                        <span>{{ $loan->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="padding:30px;text-align:center;color:var(--text3);font-size:12px">
                            <i class="fas fa-hand-holding-usd" style="font-size:22px;display:block;margin-bottom:6px;opacity:.3"></i>
                            <span data-bn="কোনো ঋণ নেই" data-en="No loans yet">কোনো ঋণ নেই</span>
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>

@endsection
