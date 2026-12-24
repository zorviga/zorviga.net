<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard | Zorviga Quality Intelligence')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
</head>
<body>
    <div class="sd-shell">
        <!-- Sellzy-style Collapsible Dark Sidebar -->
        <aside class="sd-sidebar" id="sdSidebar">
            <div class="sd-sidebar-head">
                <a href="{{ route('dashboard.index') }}" class="sd-brand">
                    <svg width="32" height="32" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink:0;">
                        <rect width="36" height="36" rx="10" fill="#fbd819"/>
                        <circle cx="18" cy="18" r="5" stroke="#063d2f" stroke-width="2.5"/>
                    </svg>
                    <span class="sd-brand-text">Zorviga</span>
                </a>

                <button type="button" class="sd-collapse-btn" id="sdCollapseBtn" aria-label="Toggle sidebar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
            </div>

            <nav class="sd-sidebar-nav" aria-label="Dashboard Navigation">
                <div class="sd-nav-section-title">Overview</div>
                <a href="{{ route('dashboard.index') }}" class="sd-nav-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span class="sd-nav-label">Dashboard</span>
                </a>

                <div class="sd-nav-section-title">Inspection Operations</div>
                <a href="{{ route('dashboard.projects') }}" class="sd-nav-item {{ request()->routeIs('dashboard.projects*') ? 'active' : '' }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-6l-2-2H5a2 2 0 0 0-2 2z"/></svg>
                    <span class="sd-nav-label">Projects &amp; Batches</span>
                </a>
                <a href="{{ route('dashboard.inspections') }}" class="sd-nav-item {{ request()->routeIs('dashboard.inspections*') ? 'active' : '' }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
                    <span class="sd-nav-label">Inspection Records</span>
                </a>
                <a href="{{ route('dashboard.evidence') }}" class="sd-nav-item {{ request()->routeIs('dashboard.evidence*') ? 'active' : '' }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                    <span class="sd-nav-label">Image Evidence</span>
                </a>

                <div class="sd-nav-section-title">Quality &amp; Governance</div>
                <a href="{{ route('dashboard.defects') }}" class="sd-nav-item {{ request()->routeIs('dashboard.defects*') ? 'active' : '' }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span class="sd-nav-label">Defect Findings</span>
                </a>
                <a href="{{ route('dashboard.capas') }}" class="sd-nav-item {{ request()->routeIs('dashboard.capas*') ? 'active' : '' }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                    <span class="sd-nav-label">Corrective Actions</span>
                </a>
                <a href="{{ route('dashboard.audit') }}" class="sd-nav-item {{ request()->routeIs('dashboard.audit*') ? 'active' : '' }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span class="sd-nav-label">Audit Trail</span>
                </a>
            </nav>

            <div class="sd-sidebar-foot">
                <a href="{{ route('home') }}" style="display:flex; align-items:center; gap:8px; color:#fbd819; font-weight:700;">
                    <span>&larr;</span>
                    <span class="sd-sidebar-foot-text">Public Website</span>
                </a>
            </div>
        </aside>

        <div class="sd-main">
            <header class="sd-topbar">
                <div class="sd-topbar-left">
                    <button type="button" class="sd-mobile-menu-btn" id="sdMobileBtn" aria-label="Open sidebar">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <h1 class="sd-page-title">@yield('page_title', 'Quality Overview')</h1>
                </div>

                <div class="sd-topbar-right">
                    <a href="{{ route('dashboard.export') }}" class="sd-btn sd-btn-outline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        Export CSV
                    </a>

                    <div class="sd-user-chip">
                        <div class="sd-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                        <div style="line-height:1.2;">
                            <div style="font-size:13px; font-weight:700;">{{ auth()->user()->name }}</div>
                            <div style="font-size:11px; color:var(--sd-muted);">{{ auth()->user()->roleLabel() }}</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="sd-btn sd-btn-outline" style="padding:8px 12px;">Sign Out</button>
                    </form>
                </div>
            </header>

            <main class="sd-content">
                @if (session('success'))
                    <div class="sd-alert sd-alert-success">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="sd-alert sd-alert-error">{{ $errors->first() }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sdSidebar');
            const collapseBtn = document.getElementById('sdCollapseBtn');
            const mobileBtn = document.getElementById('sdMobileBtn');

            if (collapseBtn) {
                collapseBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('is-collapsed');
                });
            }
            if (mobileBtn) {
                mobileBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('mobile-open');
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
