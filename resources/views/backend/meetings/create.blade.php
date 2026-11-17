@extends('backend.master')

@section('title', 'নতুন সভা তফসিল')

@section('content')
    <div class="content">
            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-meetings-create-blade-.css') }}">

        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.meetings.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="নতুন সভা তফসিল" data-en="New Meeting Schedule">নতুন সভা তফসিল</h2>
                    <p style="font-size:11px;color:var(--text3)" data-bn="নতুন সভার তথ্য যোগ করুন" data-en="Add new meeting information">নতুন সভার তথ্য যোগ করুন</p>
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

        <form method="POST" action="{{ route('backend.meetings.store') }}">
            @csrf

            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-calendar-alt"></i>
                    <span data-bn="সভার তথ্য" data-en="Meeting Details">সভার তথ্য</span>
                </div>
                <div class="section-body">
                    <div class="f-row">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="সভার শিরোনাম" data-en="Meeting Title">সভার শিরোনাম</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   class="f-input" placeholder="যেমন: মাসিক সাধারণ সভা">
                        </div>
                    </div>
                    <div class="f-row">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="সভার তারিখ" data-en="Meeting Date">সভার তারিখ</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="date" name="meeting_date" value="{{ old('meeting_date') }}" required class="f-input">
                        </div>
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="সভার সময়" data-en="Meeting Time">সভার সময়</span>
                                <span class="req"> *</span>
                            </label>
                            <input type="time" name="meeting_time" value="{{ old('meeting_time') }}" required class="f-input">
                        </div>
                    </div>
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col">
                            <label class="f-label">
                                <span data-bn="সভার স্থান" data-en="Meeting Location">সভার স্থান</span>
                            </label>
                            <input type="text" name="location" value="{{ old('location') }}"
                                   class="f-input" placeholder="যেমন: প্রধান কার্যালয়, রুম নং ১০২">
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-align-left"></i>
                    <span data-bn="বিস্তারিত বিবরণ" data-en="Description">বিস্তারিত বিবরণ</span>
                </div>
                <div class="section-body">
                    <div class="f-row" style="margin-bottom:0">
                        <div class="f-col full">
                            <label class="f-label">
                                <span data-bn="বিবরণ" data-en="Description">বিবরণ</span>
                            </label>
                            <textarea name="description" rows="4" class="f-input f-textarea"
                                      placeholder="সভার বিষয়বস্তু ও আলোচনার বিষয় লিখুন...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <a href="{{ route('backend.meetings.index') }}" class="btn-cancel"
                   onmouseover="this.style.background='var(--bg3)';this.style.color='var(--text)'"
                   onmouseout="this.style.background='var(--bg2)';this.style.color='var(--text2)'">
                    <span data-bn="বাতিল করুন" data-en="Cancel">বাতিল করুন</span>
                </a>
                <button type="submit" class="btn-submit"
                        onmouseover="this.style.background='#1a6fd8'"
                        onmouseout="this.style.background='var(--blue)'">
                    <i class="fas fa-calendar-check" style="font-size:13px"></i>
                    <span data-bn="সভা সংরক্ষণ করুন" data-en="Save Meeting">সভা সংরক্ষণ করুন</span>
                </button>
            </div>
        </form>
    </div>
@endsection
