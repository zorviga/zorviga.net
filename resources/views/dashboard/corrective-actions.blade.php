@extends('layouts.dashboard')

@section('title', 'Corrective Actions | Zorviga Dashboard')
@section('page_title', 'Corrective Actions (CAPA)')

@section('content')
    <div class="sd-card" style="margin-bottom: 24px;">
        <div class="sd-card-head">
            <h2 class="sd-card-title">Assign New Corrective Action</h2>
        </div>
        <form method="POST" action="{{ route('dashboard.capas.store') }}">
            @csrf
            <div class="sd-form-row">
                <div>
                    <label class="sd-label" for="defect_finding_id">Linked Defect *</label>
                    <select id="defect_finding_id" name="defect_finding_id" class="sd-select" required>
                        @foreach ($defects as $def)
                            <option value="{{ $def->id }}">#{{ $def->id }} {{ $def->category }} ({{ $def->record?->record_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="sd-label" for="title">Corrective Action Title *</label>
                    <input type="text" id="title" name="title" class="sd-input" placeholder="e.g. Recalibrate optical sensor mount" required>
                </div>
                <div>
                    <label class="sd-label" for="responsible_team">Responsible Team *</label>
                    <input type="text" id="responsible_team" name="responsible_team" class="sd-input" placeholder="e.g. Line Maintenance QA" required>
                </div>
                <div>
                    <label class="sd-label" for="due_date">Due Date *</label>
                    <input type="date" id="due_date" name="due_date" class="sd-input" value="{{ now()->addDays(5)->toDateString() }}" required>
                </div>
            </div>
            <button type="submit" class="sd-btn sd-btn-primary">Assign Corrective Action</button>
        </form>
    </div>

    <div class="sd-card">
        <div class="sd-card-head">
            <h2 class="sd-card-title">Corrective Action Tracker ({{ $actions->count() }})</h2>
        </div>
        <div class="sd-table-wrap">
            <table class="sd-table">
                <thead>
                    <tr>
                        <th>Action &amp; Defect</th>
                        <th>Responsible Team</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Update Resolution</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($actions as $act)
                        <tr>
                            <td>
                                <div style="font-weight:700;">{{ $act->title }}</div>
                                <div style="font-size:12px; color:var(--sd-muted);">
                                    Defect: {{ $act->defect?->category }} ({{ $act->defect?->record?->record_code }})
                                </div>
                            </td>
                            <td>{{ $act->responsible_team }}</td>
                            <td>{{ $act->due_date->format('M d, Y') }}</td>
                            <td>
                                <span class="sd-badge {{ $act->status === 'resolved' ? 'sd-badge-green' : ($act->status === 'in_progress' ? 'sd-badge-blue' : 'sd-badge-amber') }}">
                                    {{ str_replace('_', ' ', $act->status) }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('dashboard.capas.update', $act) }}" style="display:flex; gap:6px; flex-wrap:wrap;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="sd-select" style="width:130px; padding:6px 8px;">
                                        <option value="open" @selected($act->status === 'open')>Open</option>
                                        <option value="in_progress" @selected($act->status === 'in_progress')>In Progress</option>
                                        <option value="resolved" @selected($act->status === 'resolved')>Resolved</option>
                                    </select>
                                    <input type="text" name="resolution_notes" class="sd-input" style="width:180px; padding:6px 8px;" placeholder="Resolution notes..." value="{{ $act->resolution_notes }}">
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
