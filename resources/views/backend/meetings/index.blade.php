@extends('backend.master')

@section('title', 'সভা তফসিল')

@section('content')
    <div class="content">
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-meetings-index-blade-.css') }}">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="সভা তফসিল" data-en="Meeting Schedule">সভা তফসিল</h2>
                <p style="font-size:11px;color:var(--text3);margin-top:2px" data-bn="সকল নির্ধারিত সভার তালিকা" data-en="List of all scheduled meetings">সকল নির্ধারিত সভার তালিকা</p>
            </div>
            <a href="{{ route('backend.meetings.create') }}" class="btn-primary">
                <i class="fas fa-plus" style="font-size:11px"></i>
                <span data-bn="নতুন সভা" data-en="New Meeting">নতুন সভা</span>
            </a>
        </div>

        {{-- Table Card --}}
        <div class="table-card">
            <div class="table-head-row">
                <div class="table-search">
                    <i class="fas fa-search" style="font-size:12px;color:var(--text3)"></i>
                    <input type="text" id="searchInput" placeholder="সভা খুঁজুন..." oninput="filterTable(this.value)">
                </div>
                <span style="font-size:12px;color:var(--text3)">মোট: <strong style="color:var(--text)">{{ $meetings->total() }}</strong></span>
            </div>

            <div class="tbl-wrap">
                @if($meetings->count())
                    <table class="tbl">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th data-bn="শিরোনাম" data-en="Title">শিরোনাম</th>
                            <th data-bn="তারিখ ও সময়" data-en="Date & Time">তারিখ ও সময়</th>
                            <th data-bn="স্থান" data-en="Location">স্থান</th>
                            <th data-bn="অবস্থা" data-en="Status">অবস্থা</th>
                            <th style="text-align:right" data-bn="অ্যাকশন" data-en="Action">অ্যাকশন</th>
                        </tr>
                        </thead>
                        <tbody id="meetingTable">
                        @foreach($meetings as $i => $meeting)
                            <tr>
                                <td style="color:var(--text3);font-size:12px">{{ $meetings->firstItem() + $i }}</td>
                                <td style="font-weight:600">{{ $meeting->title }}</td>
                                <td>
                                    <div style="font-size:13px">{{ \Carbon\Carbon::parse($meeting->meeting_date)->format('d M, Y') }}</div>
                                    <div style="font-size:11px;color:var(--text3)">{{ \Carbon\Carbon::parse($meeting->meeting_time)->format('h:i A') }}</div>
                                </td>
                                <td style="color:var(--text2)">{{ $meeting->location ?? '—' }}</td>
                                <td>
                                    @if($meeting->status === 'scheduled')
                                        <span class="badge badge-scheduled"><i class="fas fa-clock" style="font-size:9px"></i> নির্ধারিত</span>
                                    @elseif($meeting->status === 'completed')
                                        <span class="badge badge-completed"><i class="fas fa-check" style="font-size:9px"></i> সম্পন্ন</span>
                                    @else
                                        <span class="badge badge-cancelled"><i class="fas fa-times" style="font-size:9px"></i> বাতিল</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-btns" style="justify-content:flex-end">
                                        <a href="{{ route('backend.meetings.show', $meeting) }}" class="btn-icon" title="দেখুন">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('backend.meetings.edit', $meeting) }}" class="btn-icon" title="সম্পাদনা">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form method="POST" action="{{ route('backend.meetings.destroy', $meeting) }}" onsubmit="return confirm('এই সভা মুছে ফেলবেন?')">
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
                        <i class="fas fa-calendar-times"></i>
                        <p data-bn="কোনো সভা তফসিল নেই" data-en="No meetings scheduled">কোনো সভা তফসিল নেই</p>
                    </div>
                @endif
            </div>

            @if($meetings->hasPages())
                <div style="padding:12px 16px;border-top:1px solid var(--border)">
                    {{ $meetings->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function filterTable(q) {
            const rows = document.querySelectorAll('#meetingTable tr');
            q = q.toLowerCase();
            rows.forEach(r => {
                r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        }
    </script>
@endsection
