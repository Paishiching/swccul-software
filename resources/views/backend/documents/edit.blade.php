@extends('backend.master')

@section('title', 'ডকুমেন্ট এডিট')

@section('content')

    <div class="content">

            <link rel="stylesheet" href="{{ asset('resources/css/pages/backend/backend-documents-edit-blade-.css') }}">

        {{-- Page Header --}}
        <div class="page-header">
            <a href="{{ route('backend.documents.show', $document->id) }}" class="btn-back">
                <i class="fas fa-arrow-left" style="font-size:11px"></i>
                <span>ফিরে যান</span>
            </a>
        </div>

        <form method="POST" action="{{ route('backend.documents.update', $document->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="section-card">
                <div class="section-head">
                    <div class="section-head-left">
                        <i class="fas fa-pen"></i>
                        <span>ডকুমেন্ট এডিট করুন</span>
                    </div>
                </div>
                <div class="section-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label class="form-label">শিরোনাম (ইংরেজি) *</label>
                            <input type="text" name="title" class="form-control"
                                   value="{{ old('title', $document->title) }}" required>
                            @error('title') <div class="error-text">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">শিরোনাম (বাংলা)</label>
                            <input type="text" name="title_bn" class="form-control"
                                   value="{{ old('title_bn', $document->title_bn) }}">
                            @error('title_bn') <div class="error-text">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group full">
                            <label class="form-label">বিবরণ</label>
                            <textarea name="description" class="form-control">{{ old('description', $document->description) }}</textarea>
                            @error('description') <div class="error-text">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">ধরন *</label>
                            <select name="type" class="form-control" required>
                                @php
                                    $types = ['constitution'=>'সংবিধান','bylaw'=>'গঠনতন্ত্র','notice'=>'নোটিশ','other'=>'অন্যান্য'];
                                @endphp
                                @foreach($types as $val => $label)
                                    <option value="{{ $val }}" {{ old('type', $document->type) == $val ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type') <div class="error-text">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">বর্তমান ফাইল</label>
                            <div class="current-file">
                                <i class="fas fa-file-pdf"></i>
                                <span>{{ $document->file_name }} · {{ $document->formatted_size }}</span>
                            </div>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">নতুন ফাইল (ঐচ্ছিক — শুধু বদলাতে চাইলে আপলোড করুন)</label>
                            <input type="file" name="file" class="form-control" accept="application/pdf">
                            <div class="form-hint">খালি রাখলে বর্তমান ফাইলটাই থেকে যাবে। সর্বোচ্চ ১০ MB, শুধু PDF।</div>
                            @error('file') <div class="error-text">{{ $message }}</div> @enderror
                        </div>

                    </div>

                    <div class="form-actions">
                        <a href="{{ route('backend.documents.show', $document->id) }}" class="btn-back">বাতিল</a>
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-check" style="font-size:11px"></i> সংরক্ষণ করুন
                        </button>
                    </div>
                </div>
            </div>
        </form>

    </div>

@endsection
