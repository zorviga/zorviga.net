@extends('layouts.dashboard')

@section('title', 'Defect Findings | Zorviga Dashboard')
@section('page_title', 'Defect Classification & Review')

@section('content')
    <div class="sd-card" style="margin-bottom: 24px;">
        <div class="sd-card-head">
            <h2 class="sd-card-title">Log Defect Finding</h2>
        </div>
        <form method="POST" action="{{ route('dashboard.defects.store') }}">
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
                    <label class="sd-label" for="category">Defect Category *</label>
                    <input type="text" id="category" name="category" class="sd-input" placeholder="e.g. Solder Bridging" required>
                </div>
                <div>
                    <label class="sd-label" for="severity">Severity Level *</label>
                    <select id="severity" name="severity" class="sd-select" required>
                        <option value="critical">Critical</option>
                        <option value="major">Major</option>
                        <option value="minor">Minor</option>
                    </select>
                </div>
                <div>
                    <label class="sd-label" for="description">Description *</label>
                    <input type="text" id="description" name="description" class="sd-input" placeholder="Describe the observed defect..." required>
                </div>
            </div>
            <button type="submit" class="sd-btn sd-btn-primary">Record Defect</button>
        </form>
    </div>

    <div class="sd-card">
        <div class="sd-card-head">
            <h2 class="sd-card-title">Defect Findings ({{ $defects->count() }})</h2>
        </div>
        <div class="sd-table-wrap">
            <table class="sd-table">
                <thead>
                    <tr>
                        <th>Record</th>
                        <th>Category &amp; Description</th>
                        <th>Severity</th>
                        <th>Decision</th>
                        <th>Reviewer Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($defects as $def)
                        <tr>
                            <td>
                                <strong>{{ $def->record?->record_code }}</strong>
                                <div style="font-size:12px; color:var(--sd-muted);">{{ $def->record?->project?->batch_number }}</div>
                            </td>
                            <td>
                                <div style="font-weight:700;">{{ $def->category }}</div>
                                <div style="font-size:12.5px; color:var(--sd-muted); max-width:320px;">{{ $def->description }}</div>
                                @if ($def->reviewer_comment)
                                    <div style="font-size:12px; color:var(--sd-teal); margin-top:4px;">Note: {{ $def->reviewer_comment }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="sd-badge {{ $def->severity === 'critical' ? 'sd-badge-red' : ($def->severity === 'major' ? 'sd-badge-amber' : 'sd-badge-blue') }}">
                                    {{ $def->severity }}
                                </span>
                            </td>
                            <td>
                                <span class="sd-badge {{ $def->review_decision === 'accepted' ? 'sd-badge-green' : ($def->review_decision === 'rejected' ? 'sd-badge-red' : 'sd-badge-gray') }}">
                                    {{ $def->review_decision }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('dashboard.defects.update', $def) }}" style="display:flex; gap:6px; flex-wrap:wrap;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="review_decision" class="sd-select" style="width:120px; padding:6px 8px;">
                                        <option value="open" @selected($def->review_decision === 'open')>Open</option>
                                        <option value="accepted" @selected($def->review_decision === 'accepted')>Accepted</option>
                                        <option value="rejected" @selected($def->review_decision === 'rejected')>Rejected</option>
                                    </select>
                                    <input type="text" name="reviewer_comment" class="sd-input" style="width:170px; padding:6px 8px;" placeholder="Comment..." value="{{ $def->reviewer_comment }}">
                                    <button type="submit" class="sd-btn sd-btn-outline" style="padding:6px 10px;">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
