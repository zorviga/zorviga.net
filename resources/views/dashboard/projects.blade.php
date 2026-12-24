@extends('layouts.dashboard')

@section('title', 'Projects & Batches | Zorviga Dashboard')
@section('page_title', 'Inspection Projects & Batches')

@section('content')
    <div class="sd-card" style="margin-bottom: 24px;">
        <div class="sd-card-head">
            <h2 class="sd-card-title">Register New Inspection Project &amp; Batch</h2>
        </div>
        <form method="POST" action="{{ route('dashboard.projects.store') }}">
            @csrf
            <div class="sd-form-row">
                <div>
                    <label class="sd-label" for="name">Project Name *</label>
                    <input type="text" id="name" name="name" class="sd-input" placeholder="e.g. Q1 PCB Optical Audit" required>
                </div>
                <div>
                    <label class="sd-label" for="facility_id">Facility *</label>
                    <select id="facility_id" name="facility_id" class="sd-select" required>
                        @foreach ($facilities as $facility)
                            <option value="{{ $facility->id }}">{{ $facility->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="sd-label" for="product_id">Product *</label>
                    <select id="product_id" name="product_id" class="sd-select" required>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="sd-form-row">
                <div>
                    <label class="sd-label" for="production_line">Production Line *</label>
                    <input type="text" id="production_line" name="production_line" class="sd-input" placeholder="e.g. Line A-05" required>
                </div>
                <div>
                    <label class="sd-label" for="batch_number">Batch Number *</label>
                    <input type="text" id="batch_number" name="batch_number" class="sd-input" placeholder="e.g. BTH-2026-120" required>
                </div>
                <div>
                    <label class="sd-label" for="criteria">Inspection Criteria *</label>
                    <input type="text" id="criteria" name="criteria" class="sd-input" placeholder="e.g. Zero surface scratches, solder tolerance 0.05mm" required>
                </div>
            </div>
            <button type="submit" class="sd-btn sd-btn-primary">Create Project &amp; Batch</button>
        </form>
    </div>

    <div class="sd-card">
        <div class="sd-card-head">
            <h2 class="sd-card-title">All Inspection Projects ({{ $projects->count() }})</h2>
        </div>
        <div class="sd-table-wrap">
            <table class="sd-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Project &amp; Criteria</th>
                        <th>Facility</th>
                        <th>Product</th>
                        <th>Line / Batch</th>
                        <th>Records</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $p)
                        <tr>
                            <td><strong>{{ $p->project_code }}</strong></td>
                            <td>
                                <div style="font-weight:700;">{{ $p->name }}</div>
                                <div style="font-size:12px; color:var(--sd-muted); max-width:300px;">{{ $p->criteria }}</div>
                            </td>
                            <td>{{ $p->facility?->name }}</td>
                            <td>{{ $p->product?->name }}</td>
                            <td>
                                <div>{{ $p->production_line }}</div>
                                <div style="font-size:12px; color:var(--sd-muted);">{{ $p->batch_number }}</div>
                            </td>
                            <td><span class="sd-badge sd-badge-blue">{{ $p->records_count }}</span></td>
                            <td>
                                <span class="sd-badge {{ $p->status === 'active' ? 'sd-badge-green' : 'sd-badge-gray' }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
