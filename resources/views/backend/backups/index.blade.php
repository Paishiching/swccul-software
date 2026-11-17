@extends('backend.master')

@section('title', 'ডেটা ব্যাকআপ')

@section('content')
    <div class="content">
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-backups-index-blade-.css') }}">

        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        <div class="page-header">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)">ডেটা ব্যাকআপ</h2>
                <p style="font-size:11px;color:var(--text3);margin-top:2px">ডেটাবেজ ব্যাকআপ তৈরি ও পরিচালনা করুন</p>
            </div>
            <form method="POST" action="{{ route('backend.backup.create') }}">
                @csrf
                <button type="submit" class="btn-primary" onclick="return confirm('নতুন ব্যাকআপ তৈরি করবেন?')">
                    <i class="fas fa-database" style="font-size:11px"></i>
                    এখনই ব্যাকআপ নিন
                </button>
            </form>
        </div>

        {{-- Stats --}}
        <div class="info-cards">
            <div class="info-card">
                <div class="info-card-label">মোট ব্যাকআপ</div>
                <div class="info-card-value" style="color:var(--blue)">{{ $backups->count() }}</div>
            </div>
            <div class="info-card">
                <div class="info-card-label">সফল ব্যাকআপ</div>
                <div class="info-card-value" style="color:var(--green)">{{ $backups->where('status','success')->count() }}</div>
            </div>
            <div class="info-card">
                <div class="info-card-label">শেষ ব্যাকআপ</div>
                <div class="info-card-value" style="font-size:13px;font-weight:600;margin-top:4px">
                    {{ $backups->first() ? \Carbon\Carbon::parse($backups->first()->created_at)->diffForHumans() : 'কখনও নয়' }}
                </div>
            </div>
        </div>

        {{-- Warning --}}
        <div class="warn-box">
            <i class="fas fa-exclamation-triangle" style="flex-shrink:0;margin-top:1px"></i>
            <div>
                <strong>সতর্কতা:</strong> ব্যাকআপ ফাইলগুলো সার্ভারে সংরক্ষিত থাকে। নিরাপত্তার জন্য নিয়মিত ব্যাকআপ ডাউনলোড করে রাখুন এবং পুরনো ব্যাকআপ মুছে ফেলুন।
            </div>
        </div>

        {{-- Table --}}
        <div class="table-card">
            <div class="table-head-row">
                <span style="font-size:13px;font-weight:600;color:var(--text)">ব্যাকআপ তালিকা</span>
            </div>

            <div class="tbl-wrap">
                @if($backups->count())
                    <table class="tbl">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>ফাইলের নাম</th>
                            <th>আকার</th>
                            <th>অবস্থা</th>
                            <th>তারিখ</th>
                            <th style="text-align:right">অ্যাকশন</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($backups as $i => $backup)
                            <tr>
                                <td style="color:var(--text3);font-size:12px">{{ $i + 1 }}</td>
                                <td>
                                    <div style="font-family:var(--mono);font-size:12px;color:var(--text)">{{ $backup->filename }}</div>
                                </td>
                                <td style="font-family:var(--mono);font-size:12px;color:var(--text2)">
                                    {{ $backup->formatted_size }}
                                </td>
                                <td>
                                    @if($backup->status === 'success')
                                        <span class="badge badge-success"><i class="fas fa-check" style="font-size:9px"></i> সফল</span>
                                    @else
                                        <span class="badge badge-failed"><i class="fas fa-times" style="font-size:9px"></i> ব্যর্থ</span>
                                    @endif
                                </td>
                                <td style="color:var(--text2);font-size:12px">
                                    {{ \Carbon\Carbon::parse($backup->created_at)->format('d M, Y h:i A') }}
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;justify-content:flex-end;align-items:center">
                                        <a href="#" class="btn-icon" title="ডাউনলোড" style="color:var(--green)">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <form method="POST" action="{{ route('backend.backup.destroy', $backup) }}" onsubmit="return confirm('এই ব্যাকআপ মুছে ফেলবেন?')">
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
                        <i class="fas fa-database"></i>
                        <p>কোনো ব্যাকআপ নেই। এখনই ব্যাকআপ নিন।</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
