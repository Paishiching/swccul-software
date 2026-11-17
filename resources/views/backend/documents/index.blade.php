@extends('backend.master')

@section('title', 'ডকুমেন্ট তালিকা')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-documents-index-blade-.css') }}">

        {{-- Flash --}}
        @if(session('success'))
            <div class="flash flash-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="flash flash-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="সংবিধান / গঠনতন্ত্র" data-en="Constitution / Bylaws">সংবিধান / গঠনতন্ত্র</h2>
                <p style="font-size:11px;color:var(--text3)" data-bn="সকল ডকুমেন্ট পরিচালনা করুন" data-en="Manage all documents">সকল ডকুমেন্ট পরিচালনা করুন</p>
            </div>
            <a href="{{ route('backend.documents.create') }}" class="btn-primary">
                <i class="fas fa-plus" style="font-size:11px"></i>
                <span data-bn="নতুন আপলোড" data-en="New Upload">নতুন আপলোড</span>
            </a>
        </div>
        {{-- Search & Filter --}}
        <form method="GET" action="{{ route('backend.documents.index') }}" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="শিরোনাম বা বিবরণ দিয়ে খুঁজুন..."
                   style="flex:1;min-width:200px;padding:9px 12px;border:1px solid var(--border);border-radius:var(--r);background:var(--bg3);color:var(--text);font-size:13px;font-family:var(--font)">

            <select name="type" style="padding:9px 12px;border:1px solid var(--border);border-radius:var(--r);background:var(--bg3);color:var(--text);font-size:13px;font-family:var(--font)">
                <option value="">সব ধরন</option>
                <option value="constitution" {{ request('type')=='constitution' ? 'selected' : '' }}>সংবিধান</option>
                <option value="bylaw" {{ request('type')=='bylaw' ? 'selected' : '' }}>গঠনতন্ত্র</option>
                <option value="notice" {{ request('type')=='notice' ? 'selected' : '' }}>নোটিশ</option>
                <option value="other" {{ request('type')=='other' ? 'selected' : '' }}>অন্যান্য</option>
            </select>

            <button type="submit" class="btn-primary">
                <i class="fas fa-search" style="font-size:11px"></i> খুঁজুন
            </button>

            @if(request('search') || request('type'))
                <a href="{{ route('backend.documents.index') }}" class="btn-back" style="align-items:center">রিসেট</a>
            @endif
        </form>

        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-val">{{ $documents->total() }}</div>
                <div class="stat-lbl" data-bn="মোট ডকুমেন্ট" data-en="Total">মোট ডকুমেন্ট</div>
            </div>
            <div class="stat-box">
                <div class="stat-val" style="color:var(--green)">{{ $documents->where('is_active',true)->count() }}</div>
                <div class="stat-lbl" data-bn="সক্রিয়" data-en="Active">সক্রিয়</div>
            </div>
            <div class="stat-box">
                <div class="stat-val" style="color:var(--blue)">{{ $documents->where('type','constitution')->count() }}</div>
                <div class="stat-lbl" data-bn="সংবিধান" data-en="Constitution">সংবিধান</div>
            </div>
            <div class="stat-box">
                <div class="stat-val" style="color:var(--text3)">{{ $documents->where('is_active',false)->count() }}</div>
                <div class="stat-lbl" data-bn="নিষ্ক্রিয়" data-en="Inactive">নিষ্ক্রিয়</div>
            </div>
        </div>

        {{-- Document List --}}
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <i class="fas fa-file-pdf"></i>
                    <span data-bn="ডকুমেন্টসমূহ" data-en="Documents">ডকুমেন্টসমূহ</span>
                </div>
            </div>

            @if($documents->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <p data-bn="কোনো ডকুমেন্ট পাওয়া যায়নি" data-en="No documents found">কোনো ডকুমেন্ট পাওয়া যায়নি</p>
                </div>
            @else
                <div class="doc-list">
                    @php
                        $typeLabels = ['constitution'=>'সংবিধান','bylaw'=>'গঠনতন্ত্র','notice'=>'নোটিশ','other'=>'অন্যান্য'];
                    @endphp
                    @foreach($documents as $doc)
                        <div class="doc-item">
                            <div class="doc-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="doc-body">
                                <div class="doc-title">
                                    {{ $doc->title }}
                                    @if($doc->title_bn) <small>({{ $doc->title_bn }})</small> @endif
                                </div>
                                <div class="doc-meta">
                                    <span class="badge badge-{{ $doc->type }}">{{ $typeLabels[$doc->type] ?? $doc->type }}</span>
                                    <span class="badge {{ $doc->is_active ? 'badge-active' : 'badge-draft' }}">
                                        {{ $doc->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}
                                    </span>
                                    <span class="doc-sub">
                                        <i class="fas fa-weight-hanging" style="font-size:10px"></i>
                                        {{ $doc->formatted_size }}
                                    </span>
                                    <span class="doc-sub">
                                        <i class="fas fa-user" style="font-size:10px"></i>
                                        {{ $doc->uploader->name ?? '-' }}
                                    </span>
                                    <span class="doc-sub">
                                        <i class="fas fa-calendar" style="font-size:10px"></i>
                                        {{ $doc->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                            <div class="doc-actions">
                                <a href="{{ route('backend.documents.show', $doc->id) }}" class="btn-icon" title="দেখুন">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('backend.documents.download', $doc->id) }}" class="btn-icon" title="ডাউনলোড">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="{{ route('backend.documents.edit', $doc->id) }}" class="btn-icon" title="এডিট">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form method="POST" action="{{ route('backend.documents.toggle', $doc->id) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-icon" title="{{ $doc->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}"
                                            style="{{ $doc->is_active ? 'color:var(--green)' : 'color:var(--text3)' }}">
                                        <i class="fas fa-{{ $doc->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('backend.documents.destroy', $doc->id) }}" style="display:inline"
                                      onsubmit="return confirm('এই ডকুমেন্টটি মুছে ফেলবেন?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon del" title="মুছুন">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>

                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($documents->hasPages())
                    <div class="pagi">
                        @if($documents->onFirstPage())
                            <span class="disabled"><i class="fas fa-chevron-left" style="font-size:10px"></i></span>
                        @else
                            <a href="{{ $documents->previousPageUrl() }}"><i class="fas fa-chevron-left" style="font-size:10px"></i></a>
                        @endif

                        @foreach($documents->getUrlRange(1, $documents->lastPage()) as $page => $url)
                            @if($page == $documents->currentPage())
                                <span class="active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($documents->hasMorePages())
                            <a href="{{ $documents->nextPageUrl() }}"><i class="fas fa-chevron-right" style="font-size:10px"></i></a>
                        @else
                            <span class="disabled"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
                        @endif
                    </div>
                @endif
            @endif
        </div>

    </div>

@endsection
