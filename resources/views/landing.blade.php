@extends('layouts.app')

@section('title', 'ZorvigaInspect — AI Visual Inspection & Quality Intelligence Platform')

@section('content')
    <!-- 1. Hero Section -->
    <section class="zv-hero">
        <div class="zv-container">
            <div class="zv-hero-grid">
                <div>
                    <div class="zv-eyebrow zv-eyebrow-dark">
                        <span class="zv-dot"></span>
                        ZorvigaInspect &bull; AI Visual Inspection &amp; Quality Intelligence
                    </div>
                    <h1>
                        Bring Every Product Inspection Into <span>Clear View</span>
                    </h1>
                    <p class="zv-hero-lead">
                        Zorviga helps manufacturing and quality teams manage inspection projects, organize product images, classify defects, and track corrective actions across production batches in one connected workspace.
                    </p>
                    <div class="zv-hero-cta">
                        <a href="#contact" class="zv-btn zv-btn-primary">
                            Request a Demo
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                        <a href="#capabilities" class="zv-btn zv-btn-outline-light">
                            Explore Capabilities
                        </a>
                    </div>
                    <div class="zv-hero-trust">
                        <span class="zv-hero-trust-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fbd819" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            Batch-to-Evidence Traceability
                        </span>
                        <span class="zv-hero-trust-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fbd819" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            Role-Based Audit Trail
                        </span>
                        <span class="zv-hero-trust-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fbd819" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            Multi-Facility Workspaces
                        </span>
                    </div>
                </div>

                <div class="zv-hero-media">
                    <div class="zv-hero-img-wrap">
                        <img src="{{ asset('images/hero-inspection.png') }}" alt="ZorvigaInspect industrial visual inspection workstation">
                    </div>
                    <div class="zv-hero-badge">
                        <div>
                            <strong>Batch #ZV-2026-041 &bull; Line A-04</strong>
                            <span>Evidence Linked &bull; Defect Severity Reviewed &bull; Audit Ready</span>
                        </div>
                        <span class="zv-status-pill">98.4% Pass Rate</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Platform Overview -->
    <section class="zv-section zv-bg-alabaster" id="about">
        <div class="zv-container">
            <div class="zv-about-grid">
                <div class="zv-about-media">
                    <img src="{{ asset('images/about-workspace.png') }}" alt="Quality engineering team reviewing inspection records on ZorvigaInspect">
                    <div class="zv-about-stat">
                        <strong>ZorvigaInspect</strong>
                        <span>Unified inspection records, product images, defect logs &amp; corrective actions</span>
                    </div>
                </div>

                <div>
                    <div class="zv-eyebrow">
                        <span class="zv-dot"></span>
                        Platform Overview
                    </div>
                    <h2 style="font-size: clamp(30px, 3.4vw, 42px); margin-bottom: 18px;">
                        A Clearer Approach to Product Quality
                    </h2>
                    <p style="margin-bottom: 16px;">
                        Manufacturing teams handle product inspections, quality checks, and defect records throughout their production processes. Managing these activities across different tools can make it difficult to review results and track quality issues.
                    </p>
                    <p>
                        <strong>Zorviga</strong> brings inspection information together in one platform. It helps teams organize product images, maintain inspection records, document defects, and manage quality-related activities.
                    </p>

                    <ul class="zv-check-list">
                        <li>
                            <span class="zv-check-icon">&#10003;</span>
                            <span>Centralizes inspection projects, production batches, and operator records</span>
                        </li>
                        <li>
                            <span class="zv-check-icon">&#10003;</span>
                            <span>Preserves immutable links between image evidence, defects, and resolutions</span>
                        </li>
                        <li>
                            <span class="zv-check-icon">&#10003;</span>
                            <span>Surfaces defect distributions, severity trends, and downloadable quality reports</span>
                        </li>
                    </ul>

                    <a href="#capabilities" class="zv-btn zv-btn-dark">
                        Explore Core Modules
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Core Capabilities -->
    <section class="zv-section zv-bg-white" id="capabilities">
        <div class="zv-container">
            <div class="zv-section-head text-center">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Core Capabilities
                </div>
                <h2>Everything You Need for Visual Inspection</h2>
                <p>
                    Manage the complete inspection process, from production batch registration and image collection to defect classification and corrective action tracking, in one organized workspace.
                </p>
            </div>

            <div class="zv-cards-4">
                <article class="zv-card">
                    <div class="zv-card-icon">
                        <img src="{{ asset('images/icons/icon-projects.png') }}" alt="Inspection Project & Batch Management" style="width:28px; height:28px; object-fit:contain;">
                    </div>
                    <h3>Inspection Project &amp; Batch Management</h3>
                    <p>
                        Create inspection projects tied to specific products, production lines, facilities, and quality criteria. Register batches and track operator ownership and review stages.
                    </p>
                    <div class="zv-card-meta">Projects &bull; Batches &bull; Criteria</div>
                </article>

                <article class="zv-card">
                    <div class="zv-card-icon">
                        <img src="{{ asset('images/icons/icon-evidence.png') }}" alt="Image Evidence Management" style="width:28px; height:28px; object-fit:contain;">
                    </div>
                    <h3>Image Evidence Management</h3>
                    <p>
                        Upload and organize inspection images with timestamps, product references, and metadata. Associate visual evidence directly with inspection records and defect findings.
                    </p>
                    <div class="zv-card-meta">Timestamps &bull; Metadata &bull; Storage</div>
                </article>

                <article class="zv-card">
                    <div class="zv-card-icon">
                        <img src="{{ asset('images/icons/icon-defects.png') }}" alt="Defect Classification & Review" style="width:28px; height:28px; object-fit:contain;">
                    </div>
                    <h3>Defect Classification &amp; Review</h3>
                    <p>
                        Maintain structured defect categories, severity levels, acceptance/rejection decisions, and reviewer comments while preserving complete classification histories.
                    </p>
                    <div class="zv-card-meta">Severity &bull; Decisions &bull; History</div>
                </article>

                <article class="zv-card">
                    <div class="zv-card-icon">
                        <img src="{{ asset('images/icons/icon-capa.png') }}" alt="Corrective Actions & Analytics" style="width:28px; height:28px; object-fit:contain;">
                    </div>
                    <h3>Corrective Actions &amp; Analytics</h3>
                    <p>
                        Register corrective actions with responsible teams, due dates, and resolution notes. Monitor inspection volumes, defect distributions, and export quality reports.
                    </p>
                    <div class="zv-card-meta">CAPA &bull; Dashboards &bull; Reports</div>
                </article>
            </div>
        </div>
    </section>

    <!-- 4. 4-Step Inspection Process -->
    <section class="zv-section zv-bg-alabaster" id="workflow">
        <div class="zv-container">
            <div class="zv-section-head">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Operational Workflow
                </div>
                <h2>How Zorviga Structures Every Inspection Cycle</h2>
                <p>
                    From initial project setup to corrective action verification, every step maintains clear ownership and database-backed traceability.
                </p>
            </div>

            <div class="zv-process-grid">
                <div class="zv-step-list">
                    <div class="zv-step-item">
                        <div class="zv-step-num">01</div>
                        <div>
                            <h3>Configure Project &amp; Production Batch</h3>
                            <p>Define the facility, production line, product specification, inspection criteria, and batch identifiers with assigned inspection ownership.</p>
                        </div>
                    </div>
                    <div class="zv-step-item">
                        <div class="zv-step-num">02</div>
                        <div>
                            <h3>Register &amp; Organize Image Evidence</h3>
                            <p>Upload visual inspection images with timestamps, evidence categories, and metadata linked directly to the active inspection record.</p>
                        </div>
                    </div>
                    <div class="zv-step-item">
                        <div class="zv-step-num">03</div>
                        <div>
                            <h3>Classify Defects &amp; Record Review Decisions</h3>
                            <p>Tag defect categories and severity levels, add reviewer comments, and issue acceptance or rejection decisions with full audit history.</p>
                        </div>
                    </div>
                    <div class="zv-step-item">
                        <div class="zv-step-num">04</div>
                        <div>
                            <h3>Coordinate Corrective Actions &amp; Reports</h3>
                            <p>Assign corrective actions with due dates and resolution notes, monitor quality trends on dashboards, and export inspection reports.</p>
                        </div>
                    </div>
                </div>

                <div class="zv-process-visual">
                    <img src="{{ asset('images/workflow-inspection.png') }}" alt="Precision machined component under optical inspection light">
                    <h3 style="color:#fff; font-size:22px; margin-bottom:8px;">Visual Evidence Integrity</h3>
                    <p style="color:var(--zv-sage); font-size:15px; margin-bottom:16px;">
                        Every uploaded inspection image is indexed by batch, operator, and defect finding so quality auditors can trace any outcome in seconds.
                    </p>
                    <a href="{{ route('dashboard.index') }}" class="zv-btn zv-btn-primary" style="width:100%;">
                        Open Quality Dashboard
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Simple & Flexible Pricing -->
    <section class="zv-section zv-bg-white" id="pricing">
        <div class="zv-container">
            <div class="zv-section-head text-center">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Simple &amp; Flexible Pricing
                </div>
                <h2>Choose the Right Plan for Your Inspection Needs</h2>
                <p>
                    From small inspection teams to large manufacturing operations, Zorviga offers flexible plans to help businesses organize inspections, manage product images, track defects, and maintain quality records.
                </p>
            </div>

            <div class="zv-cards-3">
                <div class="zv-plan-card">
                    <div class="zv-plan-tier">01. Starter</div>
                    <h3>$49 <span style="font-size:15px; font-weight:600; color:var(--zv-body);">/ month</span></h3>
                    <p>For small teams starting with digital inspection management.</p>
                    <ul class="zv-plan-list">
                        <li>&#10003; 3 team members</li>
                        <li>&#10003; 2 active inspection projects</li>
                        <li>&#10003; 500 image uploads per month</li>
                        <li>&#10003; Basic defect records</li>
                        <li>&#10003; Production batch tracking</li>
                        <li>&#10003; Inspection history</li>
                        <li>&#10003; Basic quality reports</li>
                        <li>&#10003; Email support</li>
                    </ul>
                    <a href="#contact" class="zv-btn zv-btn-outline-dark" style="margin-top:auto;">Start with Starter</a>
                </div>

                <div class="zv-plan-card featured">
                    <div class="zv-plan-tier" style="color:var(--zv-gold);">02. Professional &bull; Recommended</div>
                    <h3>$149 <span style="font-size:15px; font-weight:600; color:var(--zv-sage);">/ month</span></h3>
                    <p>For growing manufacturing teams managing regular inspection activities.</p>
                    <ul class="zv-plan-list">
                        <li>&#10003; 10 team members</li>
                        <li>&#10003; 10 active inspection projects</li>
                        <li>&#10003; 2,500 image uploads per month</li>
                        <li>&#10003; Advanced defect classification</li>
                        <li>&#10003; Corrective action tracking</li>
                        <li>&#10003; Inspection result management</li>
                        <li>&#10003; Detailed quality reports</li>
                        <li>&#10003; Priority support</li>
                    </ul>
                    <a href="#contact" class="zv-btn zv-btn-primary" style="margin-top:auto;">Choose Professional</a>
                </div>

                <div class="zv-plan-card">
                    <div class="zv-plan-tier">03. Enterprise</div>
                    <h3>Custom Pricing</h3>
                    <p>For large manufacturing organizations with complex inspection requirements.</p>
                    <ul class="zv-plan-list">
                        <li>&#10003; Custom team member limits</li>
                        <li>&#10003; Multiple production facilities</li>
                        <li>&#10003; High-volume image management</li>
                        <li>&#10003; Advanced inspection workflows</li>
                        <li>&#10003; Centralized quality records</li>
                        <li>&#10003; Custom reporting options</li>
                        <li>&#10003; Access management</li>
                        <li>&#10003; Dedicated support</li>
                    </ul>
                    <a href="#contact" class="zv-btn zv-btn-outline-dark" style="margin-top:auto;">Contact Sales</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Testimonials Section -->
    <section class="zv-section zv-bg-green" id="testimonials">
        <div class="zv-container">
            <div class="zv-section-head text-center">
                <div class="zv-eyebrow zv-eyebrow-dark">
                    <span class="zv-dot"></span>
                    Testimonials
                </div>
                <h2>Trusted by Teams Focused on Product Quality</h2>
                <p style="color: var(--zv-sage);">
                    See how manufacturing and quality teams use Zorviga to manage visual inspections, organize product images, track defects, and simplify quality management.
                </p>
            </div>

            <div class="zv-cards-3">
                <article class="zv-tech-card" style="display:flex; flex-direction:column; justify-content:space-between;">
                    <p style="color:#fff; font-size:16px; line-height:1.7; margin-bottom:22px;">
                        &ldquo;Zorviga helps our team organize inspection records, review product images, and keep quality information in one place. It makes our inspection process easier to manage.&rdquo;
                    </p>
                    <div style="border-top:1px solid var(--zv-border-light); padding-top:16px;">
                        <strong style="color:#fbd819; display:block; font-size:16px;">Daniel Matthews</strong>
                        <span style="font-size:13.5px; color:var(--zv-sage);">Precision Manufacturing Group &bull; Quality Control Manager</span>
                    </div>
                </article>

                <article class="zv-tech-card" style="display:flex; flex-direction:column; justify-content:space-between;">
                    <p style="color:#fff; font-size:16px; line-height:1.7; margin-bottom:22px;">
                        &ldquo;Having inspection details and defect records organized in one workspace helps our team review quality issues and manage daily inspection activities more clearly.&rdquo;
                    </p>
                    <div style="border-top:1px solid var(--zv-border-light); padding-top:16px;">
                        <strong style="color:#fbd819; display:block; font-size:16px;">Olivia Bennett</strong>
                        <span style="font-size:13.5px; color:var(--zv-sage);">Industrial Systems Ltd. &bull; Production Manager</span>
                    </div>
                </article>

                <article class="zv-tech-card" style="display:flex; flex-direction:column; justify-content:space-between;">
                    <p style="color:#fff; font-size:16px; line-height:1.7; margin-bottom:22px;">
                        &ldquo;Zorviga provides a clear way to manage inspection projects, organize product images, and track quality-related activities across production batches.&rdquo;
                    </p>
                    <div style="border-top:1px solid var(--zv-border-light); padding-top:16px;">
                        <strong style="color:#fbd819; display:block; font-size:16px;">James Anderson</strong>
                        <span style="font-size:13.5px; color:var(--zv-sage);">Advanced Components Inc &bull; Manufacturing Operations Director</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- 7. Frequently Asked Questions -->
    <section class="zv-section zv-bg-alabaster" id="faq">
        <div class="zv-container">
            <div class="zv-section-head text-center">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Frequently Asked Questions
                </div>
                <h2>Everything You Need to Know About Zorviga</h2>
            </div>

            <div class="zv-faq-list">
                <div class="zv-faq-item open">
                    <button type="button" class="zv-faq-q">
                        <span>1. What is Zorviga?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a" style="max-height: 220px;">
                        <div class="zv-faq-a-inner">
                            Zorviga is an AI-powered visual inspection platform designed to help manufacturing teams organize inspection records, record defects, and track quality-related activities.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>2. Who can use Zorviga?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            Zorviga is designed for manufacturing companies, quality control teams, production managers, inspection operators, and industrial organizations.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>3. What can teams manage with Zorviga?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            Teams can manage inspection projects, production batches, product images, defect records, inspection results, and corrective actions.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>4. How can users manage inspection images?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            Users can upload and organize product images with relevant product details and supporting inspection information.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>5. Can teams record product defects?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            Yes. Teams can document defects, organize categories, assign severity levels, and maintain inspection records.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>6. Does Zorviga support corrective actions?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            Yes. The platform workflow supports assigning follow-up activities, recording updates, and tracking resolutions across corrective actions.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>7. Can organizations manage multiple facilities?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            Multi-facility management is available as part of our Enterprise plan for organizations operating across multiple production sites.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>8. What pricing plans are available?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            Zorviga offers Starter ($49/month), Professional ($149/month), and Enterprise (Custom Pricing) plans. Contact the Zorviga team for confirmed plan details tailored to your facility.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Get in Touch -->
    <section class="zv-section zv-bg-white" id="contact">
        <div class="zv-container">
            <div class="zv-contact-grid">
                <div>
                    <div class="zv-eyebrow">
                        <span class="zv-dot"></span>
                        Get in Touch
                    </div>
                    <h2 style="font-size: clamp(30px, 3.4vw, 42px); margin-bottom: 14px;">
                        Let&rsquo;s Improve Your Inspection Process
                    </h2>
                    <p>
                        Looking for a better way to manage product inspections and quality records? Connect with our team to discuss your business requirements and explore Zorviga.
                    </p>

                    <div class="zv-office-cards">
                        <div class="zv-office-card">
                            <h4>Zorviga Technologies (Pvt) Ltd &mdash; Sri Lanka</h4>
                            <p style="font-size:15px; margin-bottom:4px;">24, Lake View Road, Anuradhapura, North Central Province, Sri Lanka</p>
                            <p style="font-size:15px; font-weight:700; color:var(--zv-green);">+94 25 555 0428</p>
                        </div>
                        <div class="zv-office-card">
                            <h4>Zorviga Technologies Inc. &mdash; United States</h4>
                            <p style="font-size:15px; margin-bottom:4px;">201 Spear Street, San Francisco, CA 94105, USA</p>
                            <p style="font-size:15px; font-weight:700; color:var(--zv-green);">+1 202-555-0186</p>
                        </div>
                        <div class="zv-office-card">
                            <h4 style="margin-bottom:6px;">Connect with Zorviga</h4>
                            <p style="font-size:14px; margin-bottom:12px;">Follow our product updates, visual inspection insights, and engineering notes.</p>
                            <div style="display:flex; flex-wrap:wrap; gap:8px;">
                                <a href="https://www.facebook.com/zorviga/" target="_blank" rel="noopener noreferrer" class="zv-btn zv-btn-dark" style="padding:8px 14px; font-size:13px;">Facebook</a>
                                <a href="https://www.youtube.com/@zorviga" target="_blank" rel="noopener noreferrer" class="zv-btn zv-btn-dark" style="padding:8px 14px; font-size:13px;">YouTube</a>
                                <a href="https://medium.com/@zorviga" target="_blank" rel="noopener noreferrer" class="zv-btn zv-btn-dark" style="padding:8px 14px; font-size:13px;">Medium</a>
                                <a href="https://www.pinterest.com/zorviga/" target="_blank" rel="noopener noreferrer" class="zv-btn zv-btn-dark" style="padding:8px 14px; font-size:13px;">Pinterest</a>
                                <a href="https://www.linkedin.com/company/zorviga/home/" target="_blank" rel="noopener noreferrer" class="zv-btn zv-btn-dark" style="padding:8px 14px; font-size:13px;">LinkedIn</a>
                                <a href="https://www.f6s.com/zorviga" target="_blank" rel="noopener noreferrer" class="zv-btn zv-btn-dark" style="padding:8px 14px; font-size:13px;">F6S</a>
                                <a href="https://www.crunchbase.com/organization/zorviga" target="_blank" rel="noopener noreferrer" class="zv-btn zv-btn-dark" style="padding:8px 14px; font-size:13px;">Crunchbase</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="zv-form-card">
                    <h3 style="font-size: 24px; margin-bottom: 18px;">Request a Demo</h3>

                    @if (session('inquiry_success'))
                        <div class="zv-alert-success">
                            {{ session('inquiry_success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="zv-alert-error">
                            <ul style="margin-left: 18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.submit') }}">
                        @csrf
                        <div class="zv-form-grid">
                            <div class="zv-field">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" class="zv-input" value="{{ old('name') }}" placeholder="e.g. Kishore Vithurshan" required>
                            </div>
                            <div class="zv-field">
                                <label for="email">Work Email *</label>
                                <input type="email" id="email" name="email" class="zv-input" value="{{ old('email') }}" placeholder="name@company.com" required>
                            </div>
                        </div>

                        <div class="zv-form-grid">
                            <div class="zv-field">
                                <label for="company">Company / Organization</label>
                                <input type="text" id="company" name="company" class="zv-input" value="{{ old('company') }}" placeholder="e.g. Precision Manufacturing Ltd">
                            </div>
                            <div class="zv-field">
                                <label for="facility_count">Production Facilities</label>
                                <input type="text" id="facility_count" name="facility_count" class="zv-input" value="{{ old('facility_count') }}" placeholder="e.g. 1–3 plants">
                            </div>
                        </div>

                        <div class="zv-field">
                            <label for="message">Inspection &amp; Quality Requirements *</label>
                            <textarea id="message" name="message" rows="4" class="zv-textarea" placeholder="Tell us about your inspection projects, batch tracking, or defect review needs..." required>{{ old('message') }}</textarea>
                        </div>

                        <x-turnstile />

                        <button type="submit" class="zv-btn zv-btn-dark" style="width: 100%;">
                            Submit Demo Request
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
