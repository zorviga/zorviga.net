@extends('layouts.dashboard')

@section('title', 'Image Evidence | Zorviga Dashboard')
@section('page_title', 'Image Evidence Repository')

@section('content')
    <div class="sd-card" style="margin-bottom: 24px;">
        <div class="sd-card-head">
            <h2 class="sd-card-title">Upload &amp; Link Inspection Image Evidence</h2>
        </div>
        <form method="POST" action="{{ route('dashboard.evidence.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="sd-form-row">
                <div>
                    <label class="sd-label" for="inspection_record_id">Inspection Record *</label>
                    <select id="inspection_record_id" name="inspection_record_id" class="sd-select" required>
                        @foreach ($records as $rec)
                            <option value="{{ $rec->id }}">{{ $rec->record_code }} — {{ $rec->project?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="sd-label" for="title">Evidence Title *</label>
                    <input type="text" id="title" name="title" class="sd-input" placeholder="e.g. Top-down PCB macro scan" required>
                </div>
                <div>
                    <label class="sd-label" for="category">Category *</label>
                    <select id="category" name="category" class="sd-select" required>
                        <option value="surface_finish">Surface Finish</option>
                        <option value="solder_joint">Solder Joint</option>
                        <option value="dimensional">Dimensional</option>
                        <option value="optical_seal">Optical Seal</option>
                    </select>
                </div>
                <div>
                    <label class="sd-label" for="image">Image File (JPG/PNG, max 5MB) *</label>
                    <input type="file" id="image" name="image" class="sd-input" accept="image/*" required>
                </div>
            </div>
            <button type="submit" class="sd-btn sd-btn-primary">Upload Evidence</button>
        </form>
    </div>

    <div class="sd-evidence-grid">
        @foreach ($evidences as $ev)
            <article class="sd-evidence-card">
                <img src="{{ asset($ev->file_path) }}" alt="{{ $ev->title }}">
                <div class="sd-evidence-body">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:6px;">
                        <span class="sd-badge sd-badge-blue">{{ str_replace('_', ' ', $ev->category) }}</span>
                        <span style="font-size:12px; color:var(--sd-muted);">{{ $ev->record?->record_code }}</span>
                    </div>
                    <h3 style="font-size:15px; font-weight:700; margin-bottom:4px;">{{ $ev->title }}</h3>
                    <p style="font-size:12.5px; color:var(--sd-muted);">
                        {{ $ev->record?->project?->product?->name }}<br>
                        Captured {{ $ev->captured_at?->format('M d, Y H:i') }} by {{ $ev->uploader?->name }}
                    </p>
                </div>
            </article>
        @endforeach
    </div>
@endsection
