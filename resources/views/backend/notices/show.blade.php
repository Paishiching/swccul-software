@extends('backend.master')

@section('title', 'নোটিশ বিবরণ')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-notices-show-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('backend.notices.index') }}"
                   style="display:inline-flex;align-items:center;gap:5px;font-size:12px;color:var(--text2);background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:7px 12px;text-decoration:none;white-space:nowrap"
                   onmouseover="this.style.color='var(--text)';this.style.background='var(--bg3)'"
                   onmouseout="this.style.color='var(--text2)';this.style.background='var(--bg2)'">
                    <i class="fas fa-arrow-left" style="font-size:11px"></i>
                    <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
                </a>
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="নোটিশ বিবরণ" data-en="Notice Detail">নোটিশ বিবরণ</h2>
                    <p style="font-size:11px;color:var(--text3)">#{{ $notice->id }}</p>
                </div>
            </div>
            <div class="action-row">
                <a href="{{ route('backend.notices.edit', $notice) }}" class="btn-action blue">
                    <i class="fas fa-pen" style="font-size:11px"></i>
                    <span data-bn="সম্পাদনা" data-en="Edit">সম্পাদনা</span>
                </a>
                <form method="POST" action="{{ route('backend.notices.toggle', $notice) }}" style="display:inline">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-action">
                        <i class="fas fa-{{ $notice->is_active ? 'eye-slash' : 'eye' }}" style="font-size:11px"></i>
                        <span>{{ $notice->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}</span>
                    </button>
                </form>
                <form method="POST" action="{{ route('backend.notices.destroy', $notice) }}" style="display:inline"
                      onsubmit="return confirm('এই নোটিশটি মুছে ফেলবেন?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-action red">
                        <i class="fas fa-trash" style="font-size:11px"></i>
                        <span data-bn="মুছুন" data-en="Delete">মুছুন</span>
                    </button>
                </form>
            </div>
        </div>

        @php
            $typeIcons  = ['general'=>'fas fa-bell','meeting'=>'fas fa-users','payment'=>'fas fa-money-bill-wave','urgent'=>'fas fa-exclamation-circle'];
            $typeBg     = ['general'=>'var(--blue-bg)','meeting'=>'var(--green-bg)','payment'=>'var(--yellow-bg)','urgent'=>'var(--red-bg)'];
            $typeBorder = ['general'=>'var(--blue-dim)','meeting'=>'var(--green-dim)','payment'=>'var(--yellow-dim)','urgent'=>'var(--red-dim)'];
            $typeClr    = ['general'=>'var(--blue)','meeting'=>'var(--green)','payment'=>'var(--yellow)','urgent'=>'var(--red)'];
            $typeLabels = ['general'=>'সাধারণ','meeting'=>'সভা','payment'=>'পেমেন্ট','urgent'=>'জরুরি'];
            $prioLabels = ['low'=>'কম','medium'=>'মাঝারি','high'=>'উচ্চ'];
        @endphp

        {{-- Banner --}}
        <div class="notice-banner"
             style="background:{{ $typeBg[$notice->type] ?? 'var(--bg2)' }};border-color:{{ $typeBorder[$notice->type] ?? 'var(--border)' }}">
            <div class="notice-banner-icon"
                 style="background:{{ $typeClr[$notice->type] ?? 'var(--border)' }};color:#fff">
                <i class="{{ $typeIcons[$notice->type] ?? 'fas fa-bell' }}"></i>
            </div>
            <div>
                <div class="notice-banner-title">{{ $notice->title_bn ?: $notice->title }}</div>
                <div class="notice-banner-sub">{{ $notice->title_bn ? $notice->title : '' }}</div>
                <div style="margin-top:6px;display:flex;gap:6px;flex-wrap:wrap">
                    <span class="badge badge-{{ $notice->type }}">{{ $typeLabels[$notice->type] ?? $notice->type }}</span>
                    <span class="badge badge-{{ $notice->priority }}">{{ $prioLabels[$notice->priority] ?? $notice->priority }}</span>
                    <span class="badge {{ $notice->is_active ? 'badge-active' : 'badge-draft' }}">
                    {{ $notice->is_active ? 'সক্রিয়' : 'খসড়া' }}
                </span>
                </div>
            </div>
        </div>

        {{-- বিষয়বস্তু --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-align-left"></i>
                <span data-bn="বিষয়বস্তু (বাংলা)" data-en="Content (Bengali)">বিষয়বস্তু (বাংলা)</span>
            </div>
            <div class="section-body">
                <p class="body-text">{{ $notice->body_bn ?: '—' }}</p>
            </div>
        </div>

        @if($notice->body)
            <div class="section-card">
                <div class="section-head">
                    <i class="fas fa-align-left"></i>
                    <span data-bn="বিষয়বস্তু (ইংরেজি)" data-en="Content (English)">বিষয়বস্তু (ইংরেজি)</span>
                </div>
                <div class="section-body">
                    <p class="body-text">{{ $notice->body }}</p>
                </div>
            </div>
        @endif

        {{-- তথ্য --}}
        <div class="section-card">
            <div class="section-head">
                <i class="fas fa-info-circle"></i>
                <span data-bn="বিস্তারিত তথ্য" data-en="Details">বিস্তারিত তথ্য</span>
            </div>
            <div class="section-body" style="padding:0 14px">
                <div class="detail-row">
                    <div class="detail-key" data-bn="নোটিশের তারিখ" data-en="Notice Date">নোটিশের তারিখ</div>
                    <div class="detail-val">{{ \Carbon\Carbon::parse($notice->notice_date)->format('d F Y') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-key" data-bn="মেয়াদ শেষ" data-en="Expiry">মেয়াদ শেষ</div>
                    <div class="detail-val">
                        @if($notice->expiry_date)
                            {{ \Carbon\Carbon::parse($notice->expiry_date)->format('d F Y') }}
                            @if(\Carbon\Carbon::parse($notice->expiry_date)->isPast())
                                <span class="badge badge-urgent" style="margin-left:6px;font-size:10px">মেয়াদ শেষ</span>
                            @endif
                        @else
                            <span style="color:var(--text3)">নির্ধারিত নেই</span>
                        @endif
                    </div>
                </div>
                @if($notice->creator)
                    <div class="detail-row">
                        <div class="detail-key" data-bn="প্রকাশক" data-en="Published By">প্রকাশক</div>
                        <div class="detail-val">{{ $notice->creator->name ?? '—' }}</div>
                    </div>
                @endif
                <div class="detail-row">
                    <div class="detail-key" data-bn="তৈরির সময়" data-en="Created At">তৈরির সময়</div>
                    <div class="detail-val">{{ $notice->created_at->format('d M Y, h:i A') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-key" data-bn="আপডেট" data-en="Updated">আপডেট</div>
                    <div class="detail-val">{{ $notice->updated_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>

    </div>
@endsection
