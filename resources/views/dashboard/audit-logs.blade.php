@extends('layouts.dashboard')

@section('title', 'Audit Trail | Zorviga Dashboard')
@section('page_title', 'Activity & Audit Trail')

@section('content')
    <div class="sd-card">
        <div class="sd-card-head">
            <h2 class="sd-card-title">Recent System &amp; Quality Audit Logs</h2>
            <span class="sd-badge sd-badge-gray">Latest 50 Events</span>
        </div>
        <div class="sd-table-wrap">
            <table class="sd-table">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Entity</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td style="white-space:nowrap; color:var(--sd-muted);">{{ $log->created_at?->format('M d, Y H:i:s') }}</td>
                            <td>
                                <strong>{{ $log->user?->name ?? 'System' }}</strong>
                                <div style="font-size:11.5px; color:var(--sd-muted);">{{ $log->user?->roleLabel() }}</div>
                            </td>
                            <td><span class="sd-badge sd-badge-blue">{{ $log->action }}</span></td>
                            <td>{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                            <td>{{ $log->details }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
