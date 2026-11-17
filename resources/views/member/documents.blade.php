@extends('member.layouts.app')
@php $lang = session('lang', 'bn'); @endphp

@section('title',      $lang === 'en' ? 'Documents' : 'সংবিধান ও গঠনতন্ত্র')
@section('page-title', $lang === 'en' ? 'Documents' : 'সংবিধান ও গঠনতন্ত্র')
@section('page-sub',   $lang === 'en' ? 'Constitution & official documents' : 'সংবিধান ও অন্যান্য দাপ্তরিক নথি')

@push('styles')
        <link rel="stylesheet" href="{{ asset('resources/css/pages/member/member-documents-blade-.css') }}">
@endpush

@section('content')

    @php
        $typeLabels   = ['constitution'=>'সংবিধান','bylaw'=>'গঠনতন্ত্র','notice'=>'নোটিশ','other'=>'অন্যান্য'];
        $typeLabelsEn = ['constitution'=>'Constitution','bylaw'=>'Bylaw','notice'=>'Notice','other'=>'Other'];
    @endphp

    <div class="card">
        <div class="section-title">
            📄 {{ $lang === 'en' ? 'Constitution & Documents' : 'সংবিধান ও গঠনতন্ত্র' }}
        </div>

        <div class="doc-grid">
            @forelse ($documents as $doc)
                <div class="doc-card">
                    <div class="doc-top">
                        <div class="doc-icon type-{{ $doc->type }}">📄</div>
                        <div style="flex:1;min-width:0">
                            <div class="doc-title-row">
                                <div class="doc-title">{{ $doc->title_bn ?? $doc->title }}</div>
                                <span class="type-badge type-{{ $doc->type }}">
                                    {{ $lang === 'en' ? ($typeLabelsEn[$doc->type] ?? ucfirst($doc->type)) : ($typeLabels[$doc->type] ?? ucfirst($doc->type)) }}
                                </span>
                            </div>
                            <div class="doc-meta">
                                <span>⚖️ {{ $doc->formatted_size }}</span>
                                <span class="dot">·</span>
                                <span>📅 {{ $doc->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    @if($doc->description)
                        <p class="doc-desc">{{ $doc->description }}</p>
                    @endif
                    <div class="doc-actions">
                        <a href="{{ route('member.documents.preview', $doc->id) }}" class="btn-view" target="_blank" rel="noopener">
                            👁️ {{ $lang === 'en' ? 'View' : 'দেখুন' }}
                        </a>
                        <a href="{{ route('member.documents.download', $doc->id) }}" class="btn-download">
                            ⬇️ {{ $lang === 'en' ? 'Download' : 'ডাউনলোড করুন' }}
                        </a>
                    </div>

                </div>
            @empty
                <div class="empty-state">
                    <div style="font-size:34px;margin-bottom:10px;opacity:0.4">📂</div>
                    <p>{{ $lang === 'en' ? 'No documents published yet.' : 'এখনো কোনো ডকুমেন্ট প্রকাশ করা হয়নি।' }}</p>
                </div>

            @endforelse
        </div>

        @if($documents->hasPages())
            <div style="margin-top:16px; display:flex; justify-content:center; gap:6px; flex-wrap:wrap;">
                @if($documents->onFirstPage())
                    <span style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text2);">‹</span>
                @else
                    <a href="{{ $documents->previousPageUrl() }}" style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none;">‹</a>
                @endif

                @foreach($documents->getUrlRange(1, $documents->lastPage()) as $page => $url)
                    @if($page == $documents->currentPage())
                        <span style="padding:6px 14px; border-radius:8px; font-size:13px; background:rgba(79,142,247,0.15); border:1px solid rgba(79,142,247,0.3); color:var(--blue); font-weight:600;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none;">{{ $page }}</a>
                    @endif
                @endforeach

                @if($documents->hasMorePages())
                    <a href="{{ $documents->nextPageUrl() }}" style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text); text-decoration:none;">›</a>
                @else
                    <span style="padding:6px 14px; border-radius:8px; font-size:13px; background:var(--bg3); border:1px solid var(--border); color:var(--text2);">›</span>
                @endif
            </div>
        @endif
    </div>

@endsection
