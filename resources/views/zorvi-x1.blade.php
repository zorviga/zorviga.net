@extends('layouts.app')

@section('title', 'Zorvi X.1 Vision — Free NVIDIA SDK Visual Inspection Demo | Zorviga')

@section('content')
    <section class="zv-hero" style="padding: 140px 0 84px;">
        <div class="zv-container">
            <div class="zv-hero-grid">
                <div>
                    <div class="zv-eyebrow zv-eyebrow-dark">
                        <span class="zv-dot"></span>
                        Standalone Demo Product &bull; Free NVIDIA SDK Stack
                    </div>
                    <h1>
                        Meet <span>Zorvi X.1 Vision</span>
                    </h1>
                    <p class="zv-hero-lead">
                        An interactive visual defect inspection demo showcasing how free, developer-accessible NVIDIA computer vision SDKs — <strong>TAO Toolkit</strong>, <strong>TensorRT</strong>, <strong>Triton Inference Server</strong>, and <strong>DeepStream SDK</strong> — power high-speed industrial inspection pipelines.
                    </p>
                    <div class="zv-hero-cta">
                        <a href="#sandbox" class="zv-btn zv-btn-primary">Launch Interactive Sandbox</a>
                        <a href="{{ route('home') }}" class="zv-btn zv-btn-outline-light">&larr; Back to Zorviga Platform</a>
                    </div>
                </div>

                <div class="zv-hero-media">
                    <div class="zv-hero-img-wrap">
                        <img src="{{ asset('images/nvidia-edge-vision.jpg') }}" alt="Zorvi X.1 Vision Edge Inspection Pipeline">
                    </div>
                    <div class="zv-hero-badge">
                        <div>
                            <strong>Zorvi X.1 Vision &bull; Pipeline v1.0</strong>
                            <span>TAO Toolkit &rarr; TensorRT FP16 &rarr; Triton Server</span>
                        </div>
                        <span class="zv-status-pill">Free SDK Stack</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Zorvi X.1 Vision Sandbox -->
    <section class="zv-section zv-bg-alabaster" id="sandbox">
        <div class="zv-container">
            <div class="zv-section-head text-center">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Interactive Demo Sandbox
                </div>
                <h2>Test Zorvi X.1 Vision on Sample Production Assets</h2>
                <p>
                    Select an industrial inspection sample below and run the simulated NVIDIA SDK pipeline to inspect bounding-box localization, severity classification, and inference telemetry.
                </p>
            </div>

            <div style="display:grid; grid-template-columns: 1.05fr 0.95fr; gap:32px; align-items:start;" class="zv-sandbox-grid">
                <div style="background:#042b21; border-radius:22px; padding:22px; color:#fff; box-shadow:0 20px 48px rgba(6,61,47,0.18);">
                    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px;">
                        <button type="button" class="zv-btn zv-btn-primary zv-sample-btn" data-sample="flange" style="padding:9px 16px; font-size:13px;">Sample 01: Turbine Flange</button>
                        <button type="button" class="zv-btn zv-btn-outline-light zv-sample-btn" data-sample="ecu" style="padding:9px 16px; font-size:13px;">Sample 02: ECU Board</button>
                        <button type="button" class="zv-btn zv-btn-outline-light zv-sample-btn" data-sample="gantry" style="padding:9px 16px; font-size:13px;">Sample 03: Gantry Line</button>
                    </div>

                    <div style="position:relative; border-radius:14px; overflow:hidden; border:1px solid rgba(255,255,255,0.15);">
                        <img id="zxImage" src="{{ asset('images/defect-evidence.jpg') }}" alt="Inspection sample" style="width:100%; height:360px; object-fit:cover;">
                        <div id="zxBox" style="position:absolute; top:38%; left:42%; width:130px; height:92px; border:2.5px solid #fbd819; border-radius:8px; box-shadow:0 0 0 9999px rgba(4,43,33,0.18); transition:all 0.35s ease; display:none;">
                            <span id="zxBoxLabel" style="position:absolute; top:-26px; left:-2px; background:#fbd819; color:#042b21; font-size:11.5px; font-weight:800; padding:3px 8px; border-radius:6px; white-space:nowrap;"></span>
                        </div>
                    </div>

                    <div style="margin-top:16px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                        <button type="button" id="zxRunBtn" class="zv-btn zv-btn-primary">
                            Run Zorvi X.1 Inspection
                        </button>
                        <span id="zxLatency" style="font-size:13px; color:#afc2bd;">Ready for inference</span>
                    </div>
                </div>

                <div style="background:#fff; border:1px solid var(--zv-border); border-radius:22px; padding:28px;">
                    <h3 style="font-size:22px; margin-bottom:14px;">Pipeline Telemetry &amp; SDK Stages</h3>

                    <div style="display:grid; gap:12px; margin-bottom:22px;" id="zxStages">
                        <div style="padding:12px 14px; border-radius:12px; background:var(--zv-alabaster); border:1px solid var(--zv-border);">
                            <strong style="font-size:14px; color:var(--zv-green);">1. NVIDIA DeepStream SDK</strong>
                            <div style="font-size:13px;" id="st1">Awaiting frame buffer...</div>
                        </div>
                        <div style="padding:12px 14px; border-radius:12px; background:var(--zv-alabaster); border:1px solid var(--zv-border);">
                            <strong style="font-size:14px; color:var(--zv-green);">2. NVIDIA TAO Toolkit Model</strong>
                            <div style="font-size:13px;" id="st2">ResNet-34 DefectNet weights standby</div>
                        </div>
                        <div style="padding:12px 14px; border-radius:12px; background:var(--zv-alabaster); border:1px solid var(--zv-border);">
                            <strong style="font-size:14px; color:var(--zv-green);">3. NVIDIA TensorRT Engine</strong>
                            <div style="font-size:13px;" id="st3">FP16 execution engine idle</div>
                        </div>
                        <div style="padding:12px 14px; border-radius:12px; background:var(--zv-alabaster); border:1px solid var(--zv-border);">
                            <strong style="font-size:14px; color:var(--zv-green);">4. NVIDIA Triton Inference Server</strong>
                            <div style="font-size:13px;" id="st4">gRPC / HTTP endpoint ready</div>
                        </div>
                    </div>

                    <div style="padding:16px; border-radius:14px; background:#063d2f; color:#fff;">
                        <div style="font-size:12px; text-transform:uppercase; letter-spacing:0.08em; color:#fbd819; font-weight:700; margin-bottom:4px;">Detection Result</div>
                        <div id="zxResultTitle" style="font-size:18px; font-weight:700;">Select a sample and click Run</div>
                        <div id="zxResultDesc" style="font-size:13.5px; color:#afc2bd; margin-top:4px;">Simulated demo output for architectural evaluation.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Free NVIDIA SDKs Architecture -->
    <section class="zv-section zv-bg-white">
        <div class="zv-container">
            <div class="zv-section-head text-center">
                <div class="zv-eyebrow">
                    <span class="zv-dot"></span>
                    Zero-License-Cost SDKs
                </div>
                <h2>Free NVIDIA Developer SDKs Behind Zorvi X.1 Vision</h2>
                <p>
                    All six components below are freely downloadable from NVIDIA NGC / Developer Portal for prototyping and industrial vision workflows.
                </p>
            </div>

            <div class="zv-cards-3">
                <article class="zv-card">
                    <h3>NVIDIA TAO Toolkit</h3>
                    <p>Free CLI &amp; container toolkit to fine-tune pre-trained defect detection models on custom factory image datasets with transfer learning.</p>
                    <div class="zv-card-meta">Model Training &bull; Free NGC Container</div>
                </article>
                <article class="zv-card">
                    <h3>NVIDIA TensorRT</h3>
                    <p>Free high-performance inference SDK that quantizes and optimizes ONNX models to FP16/INT8 for millisecond-level inspection.</p>
                    <div class="zv-card-meta">Inference Runtime &bull; Free SDK</div>
                </article>
                <article class="zv-card">
                    <h3>NVIDIA Triton Server</h3>
                    <p>Open-source model serving software supporting concurrent TensorRT, ONNX, and PyTorch inspection models over HTTP/gRPC.</p>
                    <div class="zv-card-meta">Model Serving &bull; Open Source</div>
                </article>
                <article class="zv-card">
                    <h3>NVIDIA DeepStream SDK</h3>
                    <p>Free GStreamer-based streaming analytics SDK for multi-camera RTSP ingestion and hardware-accelerated optical pre-processing.</p>
                    <div class="zv-card-meta">Video Pipeline &bull; Free SDK</div>
                </article>
                <article class="zv-card">
                    <h3>NVIDIA Metropolis</h3>
                    <p>Reference microservices and blueprint ecosystem for connecting edge vision cameras to enterprise quality dashboards.</p>
                    <div class="zv-card-meta">Reference Architecture &bull; Free</div>
                </article>
                <article class="zv-card">
                    <h3>NVIDIA Jetson</h3>
                    <p>Embedded edge AI hardware powered by free JetPack SDK to run Zorvi X.1 Vision directly beside assembly lines.</p>
                    <div class="zv-card-meta">Edge Compute &bull; JetPack Free</div>
                </article>
            </div>
        </div>
    </section>

    <style>
        @media (max-width: 900px) {
            .zv-sandbox-grid { grid-template-columns: 1fr !important; }
        }
    </style>

    <script>
        (function () {
            const samples = {
                flange: {
                    img: "{{ asset('images/defect-evidence.jpg') }}",
                    box: { top: '40%', left: '42%', width: '130px', height: '86px' },
                    label: 'Surface Scratch • 96.8%',
                    title: 'Major Defect Detected: Hairline Flange Scratch',
                    desc: 'Severity: Major • Recommended Action: Route to CNC Tooling Review & log evidence in Zorviga.',
                    latency: '11.4 ms (TensorRT FP16)'
                },
                ecu: {
                    img: "{{ asset('images/hero-inspection.jpg') }}",
                    box: { top: '34%', left: '36%', width: '145px', height: '95px' },
                    label: 'Solder Bridge • 98.2%',
                    title: 'Critical Defect Detected: IC Pin Solder Bridge',
                    desc: 'Severity: Critical • Recommended Action: Hold batch sub-lot & recalibrate stencil printer.',
                    latency: '9.8 ms (TensorRT FP16)'
                },
                gantry: {
                    img: "{{ asset('images/nvidia-edge-vision.jpg') }}",
                    box: { top: '46%', left: '30%', width: '160px', height: '88px' },
                    label: 'Pass • 99.4% Confidence',
                    title: 'Inspection Passed: Alignment Within Tolerance',
                    desc: 'Severity: None • Optical housing and gantry alignment verified within 0.05mm spec.',
                    latency: '8.6 ms (TensorRT FP16)'
                }
            };

            let currentKey = 'flange';
            const imgEl = document.getElementById('zxImage');
            const boxEl = document.getElementById('zxBox');
            const boxLabel = document.getElementById('zxBoxLabel');
            const runBtn = document.getElementById('zxRunBtn');

            document.querySelectorAll('.zv-sample-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    currentKey = btn.dataset.sample;
                    imgEl.src = samples[currentKey].img;
                    boxEl.style.display = 'none';
                    document.querySelectorAll('.zv-sample-btn').forEach(b => {
                        b.className = 'zv-btn zv-btn-outline-light zv-sample-btn';
                    });
                    btn.className = 'zv-btn zv-btn-primary zv-sample-btn';
                });
            });

            runBtn.addEventListener('click', () => {
                const s = samples[currentKey];
                boxEl.style.display = 'none';
                document.getElementById('zxLatency').textContent = 'Running pipeline...';
                document.getElementById('st1').textContent = 'Ingested 1920x1080 frame via DeepStream';
                document.getElementById('st2').textContent = 'TAO DefectNet feature map extracted';
                document.getElementById('st3').textContent = 'TensorRT FP16 inference complete';
                document.getElementById('st4').textContent = 'Triton returned bounding box & confidence';

                setTimeout(() => {
                    boxEl.style.top = s.box.top;
                    boxEl.style.left = s.box.left;
                    boxEl.style.width = s.box.width;
                    boxEl.style.height = s.box.height;
                    boxLabel.textContent = s.label;
                    boxEl.style.display = 'block';
                    document.getElementById('zxLatency').textContent = 'Inference: ' + s.latency;
                    document.getElementById('zxResultTitle').textContent = s.title;
                    document.getElementById('zxResultDesc').textContent = s.desc;
                }, 320);
            });
        })();
    </script>
@endsection
