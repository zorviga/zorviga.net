@extends('layouts.dashboard')

@section('title', 'Quality Overview | Zorviga Dashboard')
@section('page_title', 'Quality Overview')

@section('content')
    <!-- Row 1: 4 Sellzy-style KPI Cards -->
    <div class="sd-kpi-grid">
        <div class="sd-card sd-kpi-card">
            <div>
                <div class="sd-kpi-label">Total Inspections</div>
                <div class="sd-kpi-value">{{ $totalInspections }}</div>
                <div class="sd-kpi-sub"><span style="color:var(--sd-green); font-weight:700;">{{ $passRate }}%</span> pass rate</div>
            </div>
            <div class="sd-kpi-icon" style="background:var(--sd-green-soft); color:var(--sd-green);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m9 14 2 2 4-4"/><rect x="4" y="4" width="16" height="16" rx="3"/></svg>
            </div>
        </div>

        <div class="sd-card sd-kpi-card">
            <div>
                <div class="sd-kpi-label">Active Projects &amp; Batches</div>
                <div class="sd-kpi-value">{{ $activeProjects }}</div>
                <div class="sd-kpi-sub">{{ $evidenceCount }} image evidence files</div>
            </div>
            <div class="sd-kpi-icon" style="background:var(--sd-blue-soft); color:var(--sd-blue);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-6l-2-2H5a2 2 0 0 0-2 2z"/></svg>
            </div>
        </div>

        <div class="sd-card sd-kpi-card">
            <div>
                <div class="sd-kpi-label">Open Defect Findings</div>
                <div class="sd-kpi-value">{{ $openDefects }}</div>
                <div class="sd-kpi-sub"><span style="color:var(--sd-red); font-weight:700;">{{ $severityCounts['critical'] }}</span> critical severity</div>
            </div>
            <div class="sd-kpi-icon" style="background:var(--sd-red-soft); color:var(--sd-red);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
        </div>

        <div class="sd-card sd-kpi-card">
            <div>
                <div class="sd-kpi-label">Pending CAPAs</div>
                <div class="sd-kpi-value">{{ $pendingCapas }}</div>
                <div class="sd-kpi-sub">Corrective actions in flight</div>
            </div>
            <div class="sd-kpi-icon" style="background:var(--sd-amber-soft); color:var(--sd-amber);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
            </div>
        </div>
    </div>

    <!-- Row 2: Charts -->
    <div class="sd-grid-2">
        <div class="sd-card">
            <div class="sd-card-head">
                <h2 class="sd-card-title">Inspection Volume &amp; Defect Trend</h2>
                <span class="sd-badge sd-badge-gray">Last 6 Months</span>
            </div>
            <div style="height:260px;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <div class="sd-card">
            <div class="sd-card-head">
                <h2 class="sd-card-title">Inspection Status</h2>
                <span class="sd-badge sd-badge-green">{{ $passRate }}% Pass</span>
            </div>
            <div style="height:190px; display:flex; align-items:center; justify-content:center;">
                <canvas id="statusChart"></canvas>
            </div>
            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin-top:16px; text-align:center; font-size:12.5px;">
                <div><strong style="color:var(--sd-green); display:block; font-size:16px;">{{ $passedCount }}</strong>Passed</div>
                <div><strong style="color:var(--sd-amber); display:block; font-size:16px;">{{ $pendingCount }}</strong>Pending</div>
                <div><strong style="color:var(--sd-red); display:block; font-size:16px;">{{ $rejectedCount }}</strong>Rejected</div>
            </div>
        </div>
    </div>

    <!-- Row 3: Severity & Facilities -->
    <div class="sd-grid-equal">
        <div class="sd-card">
            <div class="sd-card-head">
                <h2 class="sd-card-title">Defect Severity Distribution</h2>
                <a href="{{ route('dashboard.defects') }}" style="font-size:13px; font-weight:700; color:var(--sd-teal);">View All &rarr;</a>
            </div>
            <div style="display:grid; gap:14px;">
                @foreach (['critical' => ['Critical', 'var(--sd-red)'], 'major' => ['Major', 'var(--sd-amber)'], 'minor' => ['Minor', 'var(--sd-blue)']] as $key => [$label, $color])
                    @php
                        $totalDef = max(1, array_sum($severityCounts));
                        $pct = round(($severityCounts[$key] / $totalDef) * 100);
                    @endphp
                    <div>
                        <div style="display:flex; justify-content:space-between; font-size:13px; font-weight:700; margin-bottom:6px;">
                            <span>{{ $label }}</span>
                            <span>{{ $severityCounts[$key] }} ({{ $pct }}%)</span>
                        </div>
                        <div style="height:8px; background:#eef1f4; border-radius:999px; overflow:hidden;">
                            <div style="width:{{ $pct }}%; height:100%; background:{{ $color }}; border-radius:999px;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="sd-card">
            <div class="sd-card-head">
                <h2 class="sd-card-title">Active Facilities</h2>
                <a href="{{ route('dashboard.projects') }}" style="font-size:13px; font-weight:700; color:var(--sd-teal);">Projects &rarr;</a>
            </div>
            <div style="display:grid; gap:12px;">
                @foreach ($facilities as $facility)
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 14px; border:1px solid var(--sd-border); border-radius:12px;">
                        <div>
                            <div style="font-weight:700;">{{ $facility->name }}</div>
                            <div style="font-size:12.5px; color:var(--sd-muted);">{{ $facility->code }} &bull; {{ $facility->location }}</div>
                        </div>
                        <span class="sd-badge sd-badge-green">{{ $facility->projects_count }} Projects</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Row 4: Recent Inspection Records & Corrective Actions -->
    <div class="sd-grid-2">
        <div class="sd-card">
            <div class="sd-card-head">
                <h2 class="sd-card-title">Recent Inspection Records</h2>
                <a href="{{ route('dashboard.inspections') }}" class="sd-btn sd-btn-outline" style="padding:6px 12px; font-size:12.5px;">Manage All</a>
            </div>
            <div class="sd-table-wrap">
                <table class="sd-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Project / Batch</th>
                            <th>Product</th>
                            <th>Evidence</th>
                            <th>Outcome</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentRecords as $rec)
                            <tr>
                                <td><strong>{{ $rec->record_code }}</strong></td>
                                <td>
                                    <div style="font-weight:600;">{{ $rec->project?->name }}</div>
                                    <div style="font-size:12px; color:var(--sd-muted);">{{ $rec->project?->batch_number }}</div>
                                </td>
                                <td>{{ $rec->project?->product?->name }}</td>
                                <td><span class="sd-badge sd-badge-gray">{{ $rec->evidences->count() }} files</span></td>
                                <td>
                                    @if ($rec->outcome === 'passed')
                                        <span class="sd-badge sd-badge-green">Passed</span>
                                    @elseif ($rec->outcome === 'rejected')
                                        <span class="sd-badge sd-badge-red">Rejected</span>
                                    @else
                                        <span class="sd-badge sd-badge-amber">Pending Review</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="sd-card">
            <div class="sd-card-head">
                <h2 class="sd-card-title">Corrective Actions (CAPA)</h2>
                <a href="{{ route('dashboard.capas') }}" style="font-size:13px; font-weight:700; color:var(--sd-teal);">View All &rarr;</a>
            </div>
            <div style="display:grid; gap:12px;">
                @foreach ($openActions as $act)
                    <div style="padding:12px 14px; border:1px solid var(--sd-border); border-radius:12px;">
                        <div style="display:flex; justify-content:space-between; gap:8px; margin-bottom:4px;">
                            <strong style="font-size:13.5px;">{{ $act->title }}</strong>
                            <span class="sd-badge {{ $act->status === 'resolved' ? 'sd-badge-green' : ($act->status === 'in_progress' ? 'sd-badge-blue' : 'sd-badge-amber') }}">
                                {{ str_replace('_', ' ', $act->status) }}
                            </span>
                        </div>
                        <div style="font-size:12px; color:var(--sd-muted);">
                            {{ $act->responsible_team }} &bull; Due {{ $act->due_date->format('M d, Y') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('trendChart'), {
        type: 'bar',
        data: {
            labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [
                {
                    label: 'Passed Inspections',
                    data: [38, 44, 52, 49, 61, {{ max(12, $passedCount * 12) }}],
                    backgroundColor: '#063d2f',
                    borderRadius: 6,
                },
                {
                    label: 'Defect Findings',
                    data: [6, 5, 8, 4, 7, {{ max(2, array_sum($severityCounts)) }}],
                    backgroundColor: '#fbd819',
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, grid: { color: '#f0f2f5' } }, x: { grid: { display: false } } }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Passed', 'Pending Review', 'Rejected'],
            datasets: [{
                data: [{{ $passedCount }}, {{ $pendingCount }}, {{ $rejectedCount }}],
                backgroundColor: ['#00a544', '#fab851', '#e40014'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush
