@extends('backend.master')

@section('title', 'সভার বিবরণ')

@section('content')
    <div class="content">
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-meetings-show-blade-.css') }}">

        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.meetings.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i> ফিরে যান
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">সভার বিবরণ</h2>
                    <p style="font-size:11px;color:var(--text3)">{{ $meeting->title }}</p>
                </div>
            </div>
            <a href="{{ route('backend.meetings.edit', $meeting) }}" class="btn-edit">
                <i class="fas fa-pen" style="font-size:11px"></i> সম্পাদনা
            </a>
        </div>

        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <i class="fas fa-calendar-alt"></i>
                    <span>সভার তথ্য</span>
                </div>
                @if($meeting->status === 'scheduled')
                    <span class="badge badge-scheduled"><i class="fas fa-clock" style="font-size:9px"></i> নির্ধারিত</span>
                @elseif($meeting->status === 'completed')
                    <span class="badge badge-completed"><i class="fas fa-check" style="font-size:9px"></i> সম্পন্ন</span>
                @else
                    <span class="badge badge-cancelled"><i class="fas fa-times" style="font-size:9px"></i> বাতিল</span>
                @endif
            </div>
            <div class="section-body">
                <div class="detail-grid">
                    <div class="detail-item" style="grid-column:span 2">
                        <div class="detail-label">শিরোনাম</div>
                        <div class="detail-value" style="font-size:16px;font-weight:700">{{ $meeting->title }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">তারিখ</div>
                        <div class="detail-value">{{ \Carbon\Carbon::parse($meeting->meeting_date)->format('d F, Y') }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">সময়</div>
                        <div class="detail-value">{{ \Carbon\Carbon::parse($meeting->meeting_time)->format('h:i A') }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">স্থান</div>
                        <div class="detail-value">{{ $meeting->location ?? '—' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">তৈরির তারিখ</div>
                        <div class="detail-value">{{ $meeting->created_at->format('d M, Y') }}</div>
                    </div>
                    @if($meeting->description)
                        <div class="detail-item" style="grid-column:span 2">
                            <div class="detail-label">বিবরণ</div>
                            <div class="detail-value" style="font-size:13px;color:var(--text2);line-height:1.7;white-space:pre-line">{{ $meeting->description }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Delete --}}
        <div style="display:flex;justify-content:flex-end">
            <form method="POST" action="{{ route('backend.meetings.destroy', $meeting) }}" onsubmit="return confirm('এই সভা মুছে ফেলবেন?')">
                @csrf @method('DELETE')
                <button type="submit" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);font-size:12px;font-weight:600;color:var(--red);cursor:pointer;font-family:var(--font);transition:all .15s">
                    <i class="fas fa-trash" style="font-size:11px"></i> মুছে ফেলুন
                </button>
            </form>
        </div>
    </div>
@endsection
