@extends('backend.master')

@section('title', 'ডকুমেন্ট বিস্তারিত')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-documents-show-blade-.css') }}">

        {{-- Flash --}}
        @if(session('success'))
            <div class="flash flash-success" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:var(--r);margin-bottom:12px;font-size:13px;background:var(--green-bg);border:1px solid var(--green-dim);color:var(--green)">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Page Header --}}
        <div class="page-header">
            <a href="{{ route('backend.documents.index') }}" class="btn-back">
                <i class="fas fa-arrow-left" style="font-size:11px"></i>
                <span data-bn="ফিরে যান" data-en="Go Back">ফিরে যান</span>
            </a>
            <a href="{{ route('backend.documents.create') }}" class="btn-primary">
                <i class="fas fa-plus" style="font-size:11px"></i>
                <span data-bn="নতুন আপলোড" data-en="New Upload">নতুন আপলোড</span>
            </a>
        </div>

        @php
            $typeLabels = ['constitution'=>'সংবিধান','bylaw'=>'গঠনতন্ত্র','notice'=>'নোটিশ','other'=>'অন্যান্য'];
            $typeLabelsEn = ['constitution'=>'Constitution','bylaw'=>'Bylaw','notice'=>'Notice','other'=>'Other'];
        @endphp

        {{-- Document Hero --}}
        <div class="section-card">
            <div class="section-body">
                <div class="doc-hero">
                    <div class="doc-hero-icon"><i class="fas fa-file-pdf"></i></div>
                    <div style="flex:1;min-width:200px">
                        <div class="doc-hero-title">
                            {{ $document->title }}
                            @if($document->title_bn)
                                <span style="font-weight:500;color:var(--text3);font-size:13px">({{ $document->title_bn }})</span>
                            @endif
                        </div>
                        <div class="doc-hero-sub">
                            <span data-bn="আপলোড করেছেন" data-en="Uploaded by">আপলোড করেছেন</span>
                            {{ $document->uploader->name ?? '-' }}
                            ·
                            {{ $document->created_at->format('d M Y, h:i A') }}
                        </div>
                        <div class="doc-hero-badges">
                            <span class="badge badge-{{ $document->type }}">
                                <span data-bn="{{ $typeLabels[$document->type] ?? $document->type }}" data-en="{{ $typeLabelsEn[$document->type] ?? $document->type }}">{{ $typeLabels[$document->type] ?? $document->type }}</span>
                            </span>
                            <span class="badge {{ $document->is_active ? 'badge-active' : 'badge-draft' }}">
                                <span data-bn="{{ $document->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}" data-en="{{ $document->is_active ? 'Active' : 'Inactive' }}">{{ $document->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Meta Info --}}
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <i class="fas fa-circle-info"></i>
                    <span data-bn="তথ্য" data-en="Info">তথ্য</span>
                </div>
            </div>
            <div class="section-body">
                <div class="meta-grid">
                    <div class="meta-box">
                        <div class="meta-lbl" data-bn="ফাইলের নাম" data-en="File Name">ফাইলের নাম</div>
                        <div class="meta-val" style="font-size:11px;word-break:break-all">{{ $document->file_name }}</div>
                    </div>
                    <div class="meta-box">
                        <div class="meta-lbl" data-bn="সাইজ" data-en="Size">সাইজ</div>
                        <div class="meta-val">{{ $document->formatted_size }}</div>
                    </div>
                    <div class="meta-box">
                        <div class="meta-lbl" data-bn="ধরন" data-en="Type">ধরন</div>
                        <div class="meta-val">
                            <span data-bn="{{ $typeLabels[$document->type] ?? $document->type }}" data-en="{{ $typeLabelsEn[$document->type] ?? $document->type }}">{{ $typeLabels[$document->type] ?? $document->type }}</span>
                        </div>
                    </div>
                    <div class="meta-box">
                        <div class="meta-lbl" data-bn="স্ট্যাটাস" data-en="Status">স্ট্যাটাস</div>
                        <div class="meta-val" style="color:{{ $document->is_active ? 'var(--green)' : 'var(--text3)' }}">
                            <span data-bn="{{ $document->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}" data-en="{{ $document->is_active ? 'Active' : 'Inactive' }}">{{ $document->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Description --}}
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <i class="fas fa-align-left"></i>
                    <span data-bn="বিবরণ" data-en="Description">বিবরণ</span>
                </div>
            </div>
            <div class="section-body">
                @if($document->description)
                    <div class="desc-text">{{ $document->description }}</div>
                @else
                    <div class="desc-empty" data-bn="কোনো বিবরণ দেওয়া হয়নি।" data-en="No description provided.">কোনো বিবরণ দেওয়া হয়নি।</div>
                @endif
            </div>
        </div>

        {{-- PDF Preview --}}
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <i class="fas fa-file-pdf"></i>
                    <span data-bn="প্রিভিউ" data-en="Preview">প্রিভিউ</span>
                </div>
                <a href="{{ route('backend.documents.download', $document->id) }}" class="btn-icon">
                    <i class="fas fa-download"></i>
                    <span data-bn="ডাউনলোড" data-en="Download">ডাউনলোড</span>
                </a>
            </div>
            <div class="section-body">
                <div class="pdf-preview">
                    <embed src="{{ route('backend.documents.preview', $document->id) }}" type="application/pdf">
                </div>

                <div class="pdf-fallback" style="display:none">
                    <i class="fas fa-file-pdf"></i>
                    <p data-bn="প্রিভিউ লোড করা যায়নি" data-en="Preview could not be loaded">প্রিভিউ লোড করা যায়নি</p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="action-row">
            <form method="POST" action="{{ route('backend.documents.toggle', $document->id) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn-icon" style="{{ $document->is_active ? 'color:var(--green)' : 'color:var(--text3)' }}">
                    <i class="fas fa-{{ $document->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                    <span data-bn="{{ $document->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}" data-en="{{ $document->is_active ? 'Deactivate' : 'Activate' }}">{{ $document->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}</span>
                </button>
            </form>
            <a href="{{ route('backend.documents.download', $document->id) }}" class="btn-icon">
                <i class="fas fa-download"></i>
                <span data-bn="ডাউনলোড" data-en="Download">ডাউনলোড</span>
            </a>
            <a href="{{ route('backend.documents.edit', $document->id) }}" class="btn-icon">
                <i class="fas fa-pen"></i>
                <span data-bn="এডিট" data-en="Edit">এডিট</span>
            </a>
            <form method="POST" action="{{ route('backend.documents.destroy', $document->id) }}"
                  onsubmit="return confirm('এই ডকুমেন্টটি মুছে ফেলবেন?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-icon del">
                    <i class="fas fa-trash"></i>
                    <span data-bn="মুছুন" data-en="Delete">মুছুন</span>
                </button>
            </form>
        </div>

    </div>

@endsection
