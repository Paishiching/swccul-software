@extends('backend.master')

@section('title', 'সভা সম্পাদনা')

@section('content')
    <div class="content">
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-meetings-edit-blade-.css') }}">

        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.meetings.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span>ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)">সভা সম্পাদনা</h2>
                    <p style="font-size:11px;color:var(--text3)">{{ $meeting->title }}</p>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div style="display:flex;gap:10px;padding:12px 14px;background:var(--red-bg);border:1px solid var(--red-dim);border-radius:var(--r);margin-bottom:14px">
                <i class="fas fa-exclamation-circle" style="color:var(--red);margin-top:2px;flex-shrink:0"></i>
                <ul style="font-size:12px;color:var(--red);list-style:disc;padding-left:14px;line-height:1.8;margin:0">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('backend.meetings.update', $meeting) }}">
            @csrf @method('PUT')

            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-calendar-alt"></i>
                    <span>সভার তথ্য</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col full">
                            <label class="f-label">সভার শিরোনাম <span class="req">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $meeting->title) }}" required class="f-input" placeholder="যেমন: মাসিক সাধারণ সভা">
                        </div>
                    </div>
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">সভার তারিখ <span class="req">*</span></label>
                            <input type="date" name="meeting_date" value="{{ old('meeting_date', \Carbon\Carbon::parse($meeting->meeting_date)->format('Y-m-d')) }}" required class="f-input">
                        </div>
                        <div class="f-col">
                            <label class="f-label">সভার সময় <span class="req">*</span></label>
                            <input type="time" name="meeting_time" value="{{ old('meeting_time', \Carbon\Carbon::parse($meeting->meeting_time)->format('H:i')) }}" required class="f-input">
                        </div>
                    </div>
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">স্থান</label>
                            <input type="text" name="location" value="{{ old('location', $meeting->location) }}" class="f-input" placeholder="যেমন: প্রধান কার্যালয়">
                        </div>
                        <div class="f-col">
                            <label class="f-label">অবস্থা <span class="req">*</span></label>
                            <select name="status" class="f-input f-select">
                                <option value="scheduled" {{ old('status', $meeting->status) === 'scheduled' ? 'selected' : '' }}>নির্ধারিত</option>
                                <option value="completed" {{ old('status', $meeting->status) === 'completed' ? 'selected' : '' }}>সম্পন্ন</option>
                                <option value="cancelled" {{ old('status', $meeting->status) === 'cancelled' ? 'selected' : '' }}>বাতিল</option>
                            </select>
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">বিবরণ</label>
                            <textarea name="description" rows="4" class="f-input f-textarea" placeholder="সভার বিষয়বস্তু লিখুন...">{{ old('description', $meeting->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <a href="{{ route('backend.meetings.index') }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">বাতিল করুন</a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-save" style="font-size:13px"></i>
                    আপডেট করুন
                </button>
            </div>
        </form>
    </div>
@endsection
