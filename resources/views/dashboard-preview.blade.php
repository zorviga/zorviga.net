@extends('layouts.app')

@section('title', 'Zorviga Backend Dashboard — Phase 2 Workspace Preview')

@section('content')
    <section class="zv-hero" style="padding: 136px 0 84px;">
        <div class="zv-container">
            <div class="zv-eyebrow zv-eyebrow-dark">
                <span class="zv-dot"></span>
                Phase 2 &bull; Backend Workspace
            </div>
            <h1 style="max-width: 780px;">Zorviga Quality Management <span>Backend Dashboard</span></h1>
            <p class="zv-hero-lead">
                The frontend landing website is now live. The full backend dashboard for inspection projects, batch tracking, image evidence uploads, defect classification, corrective actions, and audit logs is scheduled for the next development phase.
            </p>
            <div style="display:flex; flex-wrap:wrap; gap:14px;">
                <a href="{{ route('home') }}" class="zv-btn zv-btn-primary">Back to Landing Website</a>
                <a href="{{ route('home') }}#contact" class="zv-btn zv-btn-outline-light">Request Early Access</a>
            </div>
        </div>
    </section>

    <section class="zv-section zv-bg-alabaster">
        <div class="zv-container">
            <div class="zv-section-head">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Planned Workspace Modules
                </div>
                <h2>Backend Architecture Roadmap</h2>
                <p>Core Laravel &amp; SQL modules defined in the Zorviga Business Analytics Report.</p>
            </div>

            <div class="zv-cards-3">
                <div class="zv-card">
                    <h3>Projects, Facilities &amp; Batches</h3>
                    <p>Manage facilities, production lines, products, batches, inspection criteria, and operator assignments.</p>
                </div>
                <div class="zv-card">
                    <h3>Image Evidence Repository</h3>
                    <p>Upload, tag, and link inspection images with timestamps and metadata to specific inspection records.</p>
                </div>
                <div class="zv-card">
                    <h3>Defects, CAPA &amp; Audit Logs</h3>
                    <p>Classify defects by severity, record reviewer decisions, track corrective actions, and export quality reports.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
