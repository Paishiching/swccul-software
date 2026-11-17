@extends('backend.master')

@section('title', 'নোটিশ তালিকা')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-notices-index-blade-.css') }}">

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
                <h2 style="font-size:15px;font-weight:700;color:var(--text)" data-bn="নোটিশ তালিকা" data-en="Notice List">নোটিশ তালিকা</h2>
                <p style="font-size:11px;color:var(--text3)" data-bn="সকল নোটিশ পরিচালনা করুন" data-en="Manage all notices">সকল নোটিশ পরিচালনা করুন</p>
            </div>
            <a href="{{ route('backend.notices.create') }}" class="btn-primary">
                <i class="fas fa-plus" style="font-size:11px"></i>
                <span data-bn="নতুন নোটিশ" data-en="New Notice">নতুন নোটিশ</span>
            </a>
        </div>

        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-val">{{ $notices->total() }}</div>
                <div class="stat-lbl" data-bn="মোট নোটিশ" data-en="Total">মোট নোটিশ</div>
            </div>
            <div class="stat-box">
                <div class="stat-val" style="color:var(--green)">{{ $notices->where('is_active',true)->count() }}</div>
                <div class="stat-lbl" data-bn="সক্রিয়" data-en="Active">সক্রিয়</div>
            </div>
            <div class="stat-box">
                <div class="stat-val" style="color:var(--red)">{{ $notices->where('type','urgent')->count() }}</div>
                <div class="stat-lbl" data-bn="জরুরি" data-en="Urgent">জরুরি</div>
            </div>
            <div class="stat-box">
                <div class="stat-val" style="color:var(--yellow)">{{ $notices->where('is_active',false)->count() }}</div>
                <div class="stat-lbl" data-bn="খসড়া" data-en="Draft">খসড়া</div>
            </div>
        </div>

        {{-- Notice List --}}
        <div class="section-card">
            <div class="section-head">
                <div class="section-head-left">
                    <i class="fas fa-bell"></i>
                    <span data-bn="নোটিশসমূহ" data-en="Notices">নোটিশসমূহ</span>
                </div>
            </div>

            {{-- Filter --}}
            <form method="GET" action="{{ route('backend.notices.index') }}" class="filter-bar">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="f-input" style="flex:1;min-width:150px"
                       data-placeholder-bn="শিরোনাম খুঁজুন..." data-placeholder-en="Search title..."
                       placeholder="শিরোনাম খুঁজুন...">
                <select name="type" class="f-input f-select" onchange="this.form.submit()">
                    <option value="">-- সব ধরন --</option>
                    <option value="general"  {{ request('type') === 'general'  ? 'selected' : '' }}>সাধারণ</option>
                    <option value="meeting"  {{ request('type') === 'meeting'  ? 'selected' : '' }}>সভা</option>
                    <option value="payment"  {{ request('type') === 'payment'  ? 'selected' : '' }}>পেমেন্ট</option>
                    <option value="urgent"   {{ request('type') === 'urgent'   ? 'selected' : '' }}>জরুরি</option>
                </select>
                <select name="priority" class="f-input f-select" onchange="this.form.submit()">
                    <option value="">-- সব অগ্রাধিকার --</option>
                    <option value="low"    {{ request('priority') === 'low'    ? 'selected' : '' }}>কম</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>মাঝারি</option>
                    <option value="high"   {{ request('priority') === 'high'   ? 'selected' : '' }}>উচ্চ</option>
                </select>
                <select name="status" class="f-input f-select" onchange="this.form.submit()">
                    <option value="">-- সব অবস্থা --</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>সক্রিয়</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>খসড়া</option>
                </select>
                <button type="submit" class="btn-primary" style="padding:7px 12px">
                    <i class="fas fa-search" style="font-size:11px"></i>
                </button>
                @if(request()->hasAny(['search','type','priority','status']))
                    <a href="{{ route('backend.notices.index') }}" class="btn-icon" title="ক্লিয়ার">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>

            @if($notices->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-bell-slash"></i>
                    <p data-bn="কোনো নোটিশ পাওয়া যায়নি" data-en="No notices found">কোনো নোটিশ পাওয়া যায়নি</p>
                </div>
            @else
                <div class="notice-list">
                    @foreach($notices as $notice)
                        @php
                            $typeIcons = ['general'=>'fas fa-bell','meeting'=>'fas fa-users','payment'=>'fas fa-money-bill-wave','urgent'=>'fas fa-exclamation-circle'];
                            $typeBg    = ['general'=>'var(--blue-bg)','meeting'=>'var(--green-bg)','payment'=>'var(--yellow-bg)','urgent'=>'var(--red-bg)'];
                            $typeClr   = ['general'=>'var(--blue)','meeting'=>'var(--green)','payment'=>'var(--yellow)','urgent'=>'var(--red)'];
                            $typeLabels= ['general'=>'সাধারণ','meeting'=>'সভা','payment'=>'পেমেন্ট','urgent'=>'জরুরি'];
                            $prioLabels= ['low'=>'কম','medium'=>'মাঝারি','high'=>'উচ্চ'];
                            $lang = 'bn';
                        @endphp
                        <div class="notice-item" onclick="window.location='{{ route('backend.notices.show', $notice) }}'">
                            <div class="notice-icon"
                                 style="background:{{ $typeBg[$notice->type] ?? 'var(--bg3)' }};color:{{ $typeClr[$notice->type] ?? 'var(--text3)' }}">
                                <i class="{{ $typeIcons[$notice->type] ?? 'fas fa-bell' }}"></i>
                            </div>
                            <div class="notice-body">
                                <div class="notice-title">{{ $notice->title_bn ?: $notice->title }}</div>
                                <div class="notice-meta">
                                    <span class="badge badge-{{ $notice->type }}">{{ $typeLabels[$notice->type] ?? $notice->type }}</span>
                                    <span class="badge badge-{{ $notice->priority }}">{{ $prioLabels[$notice->priority] ?? $notice->priority }}</span>
                                    <span class="badge {{ $notice->is_active ? 'badge-active' : 'badge-draft' }}">
                                    {{ $notice->is_active ? 'সক্রিয়' : 'খসড়া' }}
                                </span>
                                    <span class="notice-date">
                                    <i class="fas fa-calendar" style="font-size:10px"></i>
                                    {{ \Carbon\Carbon::parse($notice->notice_date)->format('d M Y') }}
                                        @if($notice->expiry_date)
                                            → {{ \Carbon\Carbon::parse($notice->expiry_date)->format('d M Y') }}
                                        @endif
                                </span>
                                </div>
                                <div class="notice-excerpt">{{ Str::limit($notice->body_bn ?: $notice->body, 120) }}</div>
                            </div>
                            <div class="notice-actions" onclick="event.stopPropagation()">
                                <a href="{{ route('backend.notices.show', $notice) }}" class="btn-icon" title="দেখুন">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('backend.notices.edit', $notice) }}" class="btn-icon" title="সম্পাদনা">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form method="POST" action="{{ route('backend.notices.toggle', $notice) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-icon" title="{{ $notice->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}"
                                            style="{{ $notice->is_active ? 'color:var(--green)' : 'color:var(--text3)' }}">
                                        <i class="fas fa-{{ $notice->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('backend.notices.destroy', $notice) }}" style="display:inline"
                                      onsubmit="return confirm('এই নোটিশটি মুছে ফেলবেন?')">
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
                @if($notices->hasPages())
                    <div class="pagi">
                        {{-- Prev --}}
                        @if($notices->onFirstPage())
                            <span class="disabled"><i class="fas fa-chevron-left" style="font-size:10px"></i></span>
                        @else
                            <a href="{{ $notices->previousPageUrl() }}"><i class="fas fa-chevron-left" style="font-size:10px"></i></a>
                        @endif

                        @foreach($notices->getUrlRange(1, $notices->lastPage()) as $page => $url)
                            @if($page == $notices->currentPage())
                                <span class="active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        {{-- Next --}}
                        @if($notices->hasMorePages())
                            <a href="{{ $notices->nextPageUrl() }}"><i class="fas fa-chevron-right" style="font-size:10px"></i></a>
                        @else
                            <span class="disabled"><i class="fas fa-chevron-right" style="font-size:10px"></i></span>
                        @endif
                    </div>
                @endif
            @endif
        </div>

    </div>

    <script>
        (function(){
            function syncPH(){
                const lang = localStorage.getItem('lang') || 'bn';
                document.querySelectorAll('[data-placeholder-bn]').forEach(el => {
                    el.placeholder = lang === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderBn;
                });
            }
            syncPH();
            const orig = window.changeLanguage;
            window.changeLanguage = function(lang){ if(orig) orig(lang); syncPH(); };
        })();
    </script>

@endsection
