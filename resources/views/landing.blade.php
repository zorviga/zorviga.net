@extends('layouts.app')

@section('title', 'Zorviga — AI Visual Inspection & Industrial Quality Management Platform')

@section('content')
    <!-- 1. Hero Section -->
    <section class="zv-hero">
        <div class="zv-container">
            <div class="zv-hero-grid">
                <div>
                    <div class="zv-eyebrow zv-eyebrow-dark">
                        <span class="zv-dot"></span>
                        AI Visual Inspection &amp; Quality Intelligence
                    </div>
                    <h1>
                        Centralized Visual Inspection &amp; <span>Quality Traceability</span>
                    </h1>
                    <p class="zv-hero-lead">
                        Zorviga gives manufacturing and industrial quality teams one structured workspace to manage inspection projects, organize image evidence, classify defects, and coordinate corrective actions across every production batch.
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
                        <img src="{{ asset('images/hero-inspection.jpg') }}" alt="Zorviga industrial visual inspection workstation">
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

    <!-- 2. About / Platform Overview -->
    <section class="zv-section zv-bg-alabaster" id="about">
        <div class="zv-container">
            <div class="zv-about-grid">
                <div class="zv-about-media">
                    <img src="{{ asset('images/about-workspace.jpg') }}" alt="Quality engineering team reviewing inspection records on Zorviga">
                    <div class="zv-about-stat">
                        <strong>100%</strong>
                        <span>Unified inspection records, image evidence, defect logs &amp; corrective actions</span>
                    </div>
                </div>

                <div>
                    <div class="zv-eyebrow">
                        <span class="zv-dot"></span>
                        Platform Overview
                    </div>
                    <h2 style="font-size: clamp(30px, 3.4vw, 42px); margin-bottom: 18px;">
                        Eliminate Scattered Spreadsheets &amp; Untraceable Defect Logs
                    </h2>
                    <p style="margin-bottom: 16px;">
                        Manufacturing and industrial teams inspect products, components, and production outputs every day to uphold strict quality standards. When visual evidence, defect classifications, and corrective actions are recorded inconsistently across folders and spreadsheets, tracing outcomes and reviewing quality trends becomes slow and error-prone.
                    </p>
                    <p>
                        <strong>Zorviga</strong> solves this by unifying inspection administration, visual evidence management, defect review, and corrective action histories in a single PHP/Laravel &amp; SQL-backed workspace built for QA/QC teams, manufacturing engineers, production supervisors, and plant auditors.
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

    <!-- 3. Core Capabilities / Services -->
    <section class="zv-section zv-bg-white" id="capabilities">
        <div class="zv-container">
            <div class="zv-section-head text-center">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Core Capabilities
                </div>
                <h2>Four Integrated Pillars of Visual Quality Management</h2>
                <p>
                    Purpose-built workflows covering the complete lifecycle from batch registration and image evidence capture to defect classification and corrective action closure.
                </p>
            </div>

            <div class="zv-cards-4">
                <article class="zv-card">
                    <div class="zv-card-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
                    </div>
                    <h3>Inspection Project &amp; Batch Management</h3>
                    <p>
                        Create inspection projects tied to specific products, production lines, facilities, and quality criteria. Register batches and track operator ownership and review stages.
                    </p>
                    <div class="zv-card-meta">Projects &bull; Batches &bull; Criteria</div>
                </article>

                <article class="zv-card">
                    <div class="zv-card-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                    </div>
                    <h3>Image Evidence Management</h3>
                    <p>
                        Upload and organize inspection images with timestamps, product references, and metadata. Associate visual evidence directly with inspection records and defect findings.
                    </p>
                    <div class="zv-card-meta">Timestamps &bull; Metadata &bull; Storage</div>
                </article>

                <article class="zv-card">
                    <div class="zv-card-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                    <h3>Defect Classification &amp; Review</h3>
                    <p>
                        Maintain structured defect categories, severity levels, acceptance/rejection decisions, and reviewer comments while preserving complete classification histories.
                    </p>
                    <div class="zv-card-meta">Severity &bull; Decisions &bull; History</div>
                </article>

                <article class="zv-card">
                    <div class="zv-card-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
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

    <!-- 4. Key Metrics Counter Band -->
    <section class="zv-section-sm zv-bg-green">
        <div class="zv-container">
            <div class="zv-counter-grid">
                <div class="zv-counter-item">
                    <div class="zv-counter-num">100%</div>
                    <div class="zv-counter-label">Evidence Traceability</div>
                    <div class="zv-counter-sub">Batch, image &amp; defect linkage</div>
                </div>
                <div class="zv-counter-item">
                    <div class="zv-counter-num">4-Stage</div>
                    <div class="zv-counter-label">Quality Workflow</div>
                    <div class="zv-counter-sub">Setup, capture, review, resolve</div>
                </div>
                <div class="zv-counter-item">
                    <div class="zv-counter-num">4 Roles</div>
                    <div class="zv-counter-label">Access Governance</div>
                    <div class="zv-counter-sub">Admin, Inspector, Reviewer, Manager</div>
                </div>
                <div class="zv-counter-item">
                    <div class="zv-counter-num">6 Pillars</div>
                    <div class="zv-counter-label">NVIDIA Tech Showcase</div>
                    <div class="zv-counter-sub">Ecosystem architectural positioning</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. NVIDIA Technical Showcase -->
    <section class="zv-section zv-bg-green-dark" id="showcase">
        <div class="zv-container">
            <div class="zv-section-head">
                <div class="zv-eyebrow zv-eyebrow-dark">
                    <span class="zv-dot"></span>
                    Technical Showcase
                </div>
                <h2>Computer Vision &amp; Industrial AI Ecosystem Positioning</h2>
                <p style="color: var(--zv-sage);">
                    Zorviga positions its visual quality intelligence roadmap alongside industry-standard NVIDIA computer vision and edge AI technologies.
                </p>
            </div>

            <div class="zv-showcase-banner">
                <div>
                    <h3 style="font-size: 26px; margin-bottom: 12px;">Bridging Quality Records &amp; Industrial Vision Architecture</h3>
                    <p style="color: rgba(255,255,255,0.82);">
                        While Zorviga's core web application focuses on SQL-backed inspection administration, image evidence governance, defect classification, and corrective action tracking, this technical showcase illustrates the broader computer vision ecosystem for intelligent video analytics, model training, inference optimization, and edge computing.
                    </p>
                    <div class="zv-disclaimer-box">
                        <strong>Scope Notice:</strong> The NVIDIA technologies below (Metropolis, DeepStream, TAO Toolkit, TensorRT, Triton, and Jetson) are presented exclusively for technical positioning and architectural awareness on this product page. They are not confirmed as implemented, integrated, or deployed components of Zorviga's core web application.
                    </div>
                    <div style="margin-top: 18px;">
                        <a href="{{ route('zorvi.demo') }}" class="zv-btn zv-btn-primary">
                            Launch Zorvi X.1 Vision Demo
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                <div>
                    <img src="{{ asset('images/nvidia-edge-vision.jpg') }}" alt="Industrial machine vision camera and edge computing hardware">
                </div>
            </div>

            <div class="zv-cards-3">
                <div class="zv-tech-card">
                    <span class="zv-tech-tag">Video Analytics Framework</span>
                    <h3>NVIDIA Metropolis</h3>
                    <p>Application framework and ecosystem for building and scaling intelligent video analytics across industrial facilities and smart operations.</p>
                </div>
                <div class="zv-tech-card">
                    <span class="zv-tech-tag">Streaming Pipeline SDK</span>
                    <h3>NVIDIA DeepStream</h3>
                    <p>Streaming analytics SDK designed for high-throughput, AI-powered video analytics applications in industrial environments.</p>
                </div>
                <div class="zv-tech-card">
                    <span class="zv-tech-tag">Transfer Learning</span>
                    <h3>NVIDIA TAO Toolkit</h3>
                    <p>Model adaptation toolkit for training and fine-tuning custom computer vision models using transfer learning on domain defect datasets.</p>
                </div>
                <div class="zv-tech-card">
                    <span class="zv-tech-tag">Inference Optimization</span>
                    <h3>NVIDIA TensorRT</h3>
                    <p>High-performance deep learning inference optimizer and runtime for low-latency visual inspection model execution.</p>
                </div>
                <div class="zv-tech-card">
                    <span class="zv-tech-tag">Model Serving</span>
                    <h3>NVIDIA Triton</h3>
                    <p>Unified inference server for deploying, scaling, and serving AI models across cloud and on-premise factory infrastructure.</p>
                </div>
                <div class="zv-tech-card">
                    <span class="zv-tech-tag">Edge AI Computing</span>
                    <h3>NVIDIA Jetson</h3>
                    <p>Embedded computing platform engineered for deploying edge AI vision workloads directly beside production lines.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. 4-Step Inspection Process -->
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
                    <img src="{{ asset('images/defect-evidence.jpg') }}" alt="Precision machined component under optical inspection light">
                    <h3 style="color:#fff; font-size:22px; margin-bottom:8px;">Visual Evidence Integrity</h3>
                    <p style="color:var(--zv-sage); font-size:15px; margin-bottom:16px;">
                        Every uploaded inspection image is indexed by batch, operator, and defect finding so quality auditors can trace any outcome in seconds.
                    </p>
                    <a href="{{ route('dashboard.index') }}" class="zv-btn zv-btn-primary" style="width:100%;">
                        Preview Backend Workspace
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Governance & Subscription Plans -->
    <section class="zv-section zv-bg-white" id="governance">
        <div class="zv-container">
            <div class="zv-section-head text-center">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Enterprise Readiness &amp; Plans
                </div>
                <h2>Built for Governance, Accountability &amp; Scale</h2>
                <p>
                    Role-based access controls and activity audit logs protect sensitive inspection records across single plants or multi-facility enterprises.
                </p>
            </div>

            <div class="zv-cards-3" style="margin-bottom: 56px;">
                <div class="zv-card">
                    <h3>Inspection Data Governance</h3>
                    <p>Maintain structured SQL relationships across facilities, production lines, products, batches, inspection criteria, and defect histories.</p>
                </div>
                <div class="zv-card">
                    <h3>Role-Based Access Control</h3>
                    <p>Granular permissions for Administrators, Inspectors, Reviewers, and Quality Managers governing evidence uploads and review sign-offs.</p>
                </div>
                <div class="zv-card">
                    <h3>Complete Audit Trail</h3>
                    <p>Immutable activity logs capturing inspection updates, evidence changes, classification edits, and corrective action resolutions.</p>
                </div>
            </div>

            <div class="zv-cards-3">
                <div class="zv-plan-card">
                    <div class="zv-plan-tier">Starter</div>
                    <h3>Single-Line Quality</h3>
                    <p>For growing manufacturing teams centralizing inspection records and image evidence.</p>
                    <ul class="zv-plan-list">
                        <li>&#10003; Core inspection projects &amp; batches</li>
                        <li>&#10003; Structured image evidence storage</li>
                        <li>&#10003; Standard defect classification</li>
                        <li>&#10003; Role-based team access</li>
                    </ul>
                    <a href="#contact" class="zv-btn zv-btn-outline-dark" style="margin-top:auto;">Inquire for Starter</a>
                </div>

                <div class="zv-plan-card featured">
                    <div class="zv-plan-tier" style="color:var(--zv-gold);">Professional &bull; Most Popular</div>
                    <h3>Plant-Wide Intelligence</h3>
                    <p>Expanded quality analytics, corrective action workflows, and downloadable audit reports.</p>
                    <ul class="zv-plan-list">
                        <li>&#10003; Everything in Starter</li>
                        <li>&#10003; Corrective action (CAPA) tracking</li>
                        <li>&#10003; Defect distribution &amp; trend analytics</li>
                        <li>&#10003; Downloadable quality reports</li>
                    </ul>
                    <a href="#contact" class="zv-btn zv-btn-primary" style="margin-top:auto;">Request Professional Demo</a>
                </div>

                <div class="zv-plan-card">
                    <div class="zv-plan-tier">Enterprise</div>
                    <h3>Multi-Facility Governance</h3>
                    <p>Designed for multi-site industrial organizations requiring custom retention and advanced controls.</p>
                    <ul class="zv-plan-list">
                        <li>&#10003; Multiple production facility workspaces</li>
                        <li>&#10003; Advanced role &amp; audit policies</li>
                        <li>&#10003; High-volume evidence storage</li>
                        <li>&#10003; Dedicated onboarding &amp; support</li>
                    </ul>
                    <a href="#contact" class="zv-btn zv-btn-outline-dark" style="margin-top:auto;">Contact Enterprise Sales</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. FAQ Section -->
    <section class="zv-section zv-bg-alabaster" id="faq">
        <div class="zv-container">
            <div class="zv-section-head text-center">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Frequently Asked Questions
                </div>
                <h2>Clarity on Scope, Architecture &amp; Deployment</h2>
            </div>

            <div class="zv-faq-list">
                <div class="zv-faq-item open">
                    <button type="button" class="zv-faq-q">
                        <span>What does Zorviga's core web application manage today?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a" style="max-height: 240px;">
                        <div class="zv-faq-a-inner">
                            Zorviga provides a centralized PHP/Laravel and SQL-backed workspace for managing inspection projects, production batches, image evidence uploads, defect classifications, severity levels, review decisions, corrective actions, quality dashboards, and audit logs.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>Are the NVIDIA technologies (Metropolis, DeepStream, Jetson, etc.) live inside the web app?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            No. As outlined in our Technical Showcase, Metropolis, DeepStream, TAO Toolkit, TensorRT, Triton, and Jetson are presented exclusively for technical positioning and ecosystem awareness. The initial web application focuses on structured visual inspection record management and quality workflows rather than real-time camera-stream processing or edge AI deployment.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>Who are the primary users of the Zorviga platform?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            Zorviga is built for quality assurance and quality control teams, manufacturing engineers, production supervisors, inspection operators, plant managers, and quality auditors—supported by role-based permissions for Administrators, Inspectors, Reviewers, and Quality Managers.
                        </div>
                    </div>
                </div>

                <div class="zv-faq-item">
                    <button type="button" class="zv-faq-q">
                        <span>How does Zorviga ensure inspection traceability for audits?</span>
                        <span class="zv-faq-icon">+</span>
                    </button>
                    <div class="zv-faq-a">
                        <div class="zv-faq-a-inner">
                            Every inspection record is linked relationally to its facility, production line, product, batch, uploaded image evidence, defect findings, reviewer comments, and corrective action resolutions—backed by an activity audit log.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Contact & Demo Request -->
    <section class="zv-section zv-bg-white" id="contact">
        <div class="zv-container">
            <div class="zv-contact-grid">
                <div>
                    <div class="zv-eyebrow">
                        <span class="zv-dot"></span>
                        Get in Touch
                    </div>
                    <h2 style="font-size: clamp(30px, 3.4vw, 42px); margin-bottom: 14px;">
                        Schedule a Zorviga Platform Walkthrough
                    </h2>
                    <p>
                        Connect with our team in Sri Lanka or the United States to discuss your inspection workflows, quality traceability goals, or multi-facility deployment requirements.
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
