@extends('layouts.dashboard')

@section('title', 'Inspection Records | Zorviga Dashboard')
@section('page_title', 'Inspection Records & Review')

@section('content')
    <div class="sd-card" style="margin-bottom: 24px;">
        <div class="sd-card-head">
            <h2 class="sd-card-title">Log New Inspection Record</h2>
        </div>
        <form method="POST" action="{{ route('dashboard.inspections.store') }}">
            @csrf
            <div class="sd-form-row">
                <div>
                    <label class="sd-label" for="project_id">Inspection Project *</label>
                    <select id="project_id" name="project_id" class="sd-select" required>
                        @foreach ($projects as $p)
                            <option value="{{ $p->id }}">{{ $p->project_code }} — {{ $p->name }} ({{ $p->batch_number }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="sd-label" for="outcome">Initial Outcome *</label>
                    <select id="outcome" name="outcome" class="sd-select" required>
                        <option value="pending_review">Pending Review</option>
                        <option value="passed">Passed</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div>
                    <label class="sd-label" for="notes">Inspection Notes</label>
                    <input type="text" id="notes" name="notes" class="sd-input" placeholder="Operator observations...">
                </div>
            </div>
            <button type="submit" class="sd-btn sd-btn-primary">Record Inspection</button>
        </form>
    </div>

    <div class="sd-card">
        <div class="sd-card-head">
            <h2 class="sd-card-title">Inspection Records ({{ $records->count() }})</h2>
        </div>
        <div class="sd-table-wrap">
            <table class="sd-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Project / Batch</th>
                        <th>Inspector</th>
                        <th>Evidence</th>
                        <th>Defects</th>
                        <th>Outcome</th>
                        <th>Update Review</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($records as $rec)
                        <tr>
                            <td><strong>{{ $rec->record_code }}</strong></td>
                            <td>
                                <div style="font-weight:700;">{{ $rec->project?->name }}</div>
                                <div style="font-size:12px; color:var(--sd-muted);">{{ $rec->project?->batch_number }} &bull; {{ $rec->inspected_at?->format('M d, H:i') }}</div>
                            </td>
                            <td>{{ $rec->inspector?->name }}</td>
                            <td><span class="sd-badge sd-badge-gray">{{ $rec->evidences->count() }} images</span></td>
                            <td><span class="sd-badge {{ $rec->defects->count() > 0 ? 'sd-badge-red' : 'sd-badge-green' }}">{{ $rec->defects->count() }}</span></td>
                            <td>
                                @if ($rec->outcome === 'passed')
                                    <span class="sd-badge sd-badge-green">Passed</span>
                                @elseif ($rec->outcome === 'rejected')
                                    <span class="sd-badge sd-badge-red">Rejected</span>
                                @else
                                    <span class="sd-badge sd-badge-amber">Pending Review</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('dashboard.inspections.update', $rec) }}" style="display:flex; gap:6px;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="outcome" class="sd-select" style="width:140px; padding:6px 8px;">
                                        <option value="passed" @selected($rec->outcome === 'passed')>Passed</option>
                                        <option value="pending_review" @selected($rec->outcome === 'pending_review')>Pending Review</option>
                                        <option value="rejected" @selected($rec->outcome === 'rejected')>Rejected</option>
                                    </select>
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
