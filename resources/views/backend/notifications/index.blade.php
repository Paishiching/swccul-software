@extends('backend.master')

@section('title', 'SMS / Email নোটিফিকেশন')

@section('content')
    <div class="content">
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-notifications-index-blade-.css') }}">

        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        <div class="page-header">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="SMS / Email নোটিফিকেশন" data-en="SMS / Email Notification">SMS / Email নোটিফিকেশন</h2>
                <p style="font-size:11px;color:var(--text3);margin-top:2px">সকল পাঠানো বার্তার ইতিহাস</p>
            </div>
            <a href="{{ route('backend.notifications.create') }}" class="btn-primary">
                <i class="fas fa-paper-plane" style="font-size:11px"></i>
                <span>নতুন বার্তা পাঠান</span>
            </a>
        </div>

        <div class="table-card">
            <div class="table-head-row">
                <span style="font-size:13px;font-weight:600;color:var(--text)">বার্তার তালিকা</span>
                <span style="font-size:12px;color:var(--text3)">মোট: <strong style="color:var(--text)">{{ $notifications->total() }}</strong></span>
            </div>

            <div class="tbl-wrap">
                @if($notifications->count())
                    <table class="tbl">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>শিরোনাম</th>
                            <th>ধরন</th>
                            <th>অবস্থা</th>
                            <th>পাঠানোর সময়</th>
                            <th style="text-align:right">অ্যাকশন</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($notifications as $i => $notif)
                            <tr>
                                <td style="color:var(--text3);font-size:12px">{{ $notifications->firstItem() + $i }}</td>
                                <td>
                                    <div style="font-weight:600">{{ $notif->title }}</div>
                                    <div style="font-size:11px;color:var(--text3);margin-top:2px">{{ \Str::limit($notif->message, 50) }}</div>
                                </td>
                                <td>
                                    @if($notif->type === 'sms')
                                        <span class="badge badge-sms"><i class="fas fa-sms" style="font-size:9px"></i> SMS</span>
                                    @elseif($notif->type === 'email')
                                        <span class="badge badge-email"><i class="fas fa-envelope" style="font-size:9px"></i> Email</span>
                                    @else
                                        <span class="badge badge-both"><i class="fas fa-paper-plane" style="font-size:9px"></i> উভয়</span>
                                    @endif
                                </td>
                                <td>
                                    @if($notif->status === 'sent')
                                        <span class="badge badge-sent"><i class="fas fa-check" style="font-size:9px"></i> পাঠানো হয়েছে</span>
                                    @elseif($notif->status === 'failed')
                                        <span class="badge badge-failed"><i class="fas fa-times" style="font-size:9px"></i> ব্যর্থ</span>
                                    @else
                                        <span class="badge badge-pending"><i class="fas fa-clock" style="font-size:9px"></i> অপেক্ষমাণ</span>
                                    @endif
                                </td>
                                <td style="color:var(--text2);font-size:12px">
                                    {{ $notif->sent_at ? \Carbon\Carbon::parse($notif->sent_at)->format('d M, Y h:i A') : '—' }}
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;justify-content:flex-end">
                                        <form method="POST" action="{{ route('backend.notifications.destroy', $notif) }}" onsubmit="return confirm('এই বার্তা মুছে ফেলবেন?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-icon danger" title="মুছুন">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        <p>কোনো নোটিফিকেশন নেই</p>
                    </div>
                @endif
            </div>

            @if($notifications->hasPages())
                <div style="padding:12px 16px;border-top:1px solid var(--border)">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
