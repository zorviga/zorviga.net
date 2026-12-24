<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Zorviga — AI Visual Inspection & Quality Intelligence Platform')</title>
    <meta name="description" content="@yield('meta_description', 'Zorviga is a centralized visual inspection and quality management platform helping industrial organizations manage inspection projects, image evidence, defect records, and corrective actions.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/zorviga.css') }}">
</head>
<body>
    <!-- Header -->
    <header class="zv-header" id="zvHeader">
        <div class="zv-container">
            <div class="zv-header-inner">
                <a href="{{ route('home') }}" class="zv-logo" aria-label="Zorviga Home">
                    <svg width="34" height="34" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect width="36" height="36" rx="10" fill="#fbd819"/>
                        <path d="M9 13V10.5C9 9.67157 9.67157 9 10.5 9H13" stroke="#063d2f" stroke-width="2.4" stroke-linecap="round"/>
                        <path d="M23 9H25.5C26.3284 9 27 9.67157 27 10.5V13" stroke="#063d2f" stroke-width="2.4" stroke-linecap="round"/>
                        <path d="M27 23V25.5C27 26.3284 26.3284 27 25.5 27H23" stroke="#063d2f" stroke-width="2.4" stroke-linecap="round"/>
                        <path d="M13 27H10.5C9.67157 27 9 26.3284 9 25.5V23" stroke="#063d2f" stroke-width="2.4" stroke-linecap="round"/>
                        <circle cx="18" cy="18" r="4.2" stroke="#063d2f" stroke-width="2.4"/>
                    </svg>
                    <span>Zorviga</span>
                </a>

                <nav class="zv-nav" aria-label="Primary Navigation">
                    <a href="{{ route('home') }}#about">Platform</a>
                    <a href="{{ route('home') }}#capabilities">Capabilities</a>
                    <a href="{{ route('home') }}#showcase">Tech Showcase</a>
                    <a href="{{ route('zorvi.demo') }}" style="color:var(--zv-gold);">Zorvi X.1 Demo</a>
                    <a href="{{ route('home') }}#workflow">Workflow</a>
                    <a href="{{ route('home') }}#governance">Governance</a>
                    <a href="{{ route('home') }}#faq">FAQ</a>
                    <a href="{{ route('home') }}#contact">Contact</a>
                </nav>

                <div class="zv-header-actions">
                    <a href="{{ route('dashboard.index') }}" class="zv-btn zv-btn-outline-light" style="padding: 10px 20px; font-size: 14px;">
                        Dashboard
                    </a>
                    <a href="{{ route('home') }}#contact" class="zv-btn zv-btn-primary" style="padding: 10px 22px; font-size: 14px;">
                        Request Demo
                    </a>
                </div>

                <button type="button" class="zv-mobile-toggle" id="zvDrawerOpen" aria-label="Open navigation menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer -->
    <div class="zv-drawer-overlay" id="zvDrawerOverlay"></div>
    <aside class="zv-drawer" id="zvDrawer" aria-label="Mobile Navigation">
        <div>
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <span style="font-size:20px; font-weight:800; color:#fff;">Zorviga</span>
                <button type="button" id="zvDrawerClose" aria-label="Close menu" style="background:none;border:none;color:#fff;font-size:26px;cursor:pointer;">&times;</button>
            </div>
            <div class="zv-drawer-links">
                <a href="{{ route('home') }}#about" class="zv-drawer-link">Platform Overview</a>
                <a href="{{ route('home') }}#capabilities" class="zv-drawer-link">Capabilities</a>
                <a href="{{ route('home') }}#showcase" class="zv-drawer-link">NVIDIA Tech Showcase</a>
                <a href="{{ route('zorvi.demo') }}" class="zv-drawer-link" style="color:#fbd819;">Zorvi X.1 Vision Demo</a>
                <a href="{{ route('home') }}#workflow" class="zv-drawer-link">Inspection Workflow</a>
                <a href="{{ route('home') }}#governance" class="zv-drawer-link">Governance &amp; Plans</a>
                <a href="{{ route('home') }}#faq" class="zv-drawer-link">FAQ</a>
                <a href="{{ route('home') }}#contact" class="zv-drawer-link">Contact &amp; Demo</a>
                <a href="{{ route('dashboard.index') }}" class="zv-drawer-link">Backend Dashboard</a>
            </div>
        </div>
        <div style="font-size:13px; color:#afc2bd;">
            <p style="margin-bottom:6px;"><strong style="color:#fbd819;">SL:</strong> +94 25 555 0428</p>
            <p><strong style="color:#fbd819;">USA:</strong> +1 202-555-0186</p>
        </div>
    </aside>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="zv-footer">
        <div class="zv-container">
            <div class="zv-footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="zv-logo" style="margin-bottom: 16px;">
                        <svg width="32" height="32" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect width="36" height="36" rx="10" fill="#fbd819"/>
                            <circle cx="18" cy="18" r="5" stroke="#063d2f" stroke-width="2.5"/>
                        </svg>
                        <span>Zorviga</span>
                    </a>
                    <p style="font-size:15px; max-width:320px; margin-bottom:16px;">
                        AI Visual Inspection &amp; Quality Intelligence Platform for centralized inspection projects, image evidence, defect classification, and corrective actions.
                    </p>
                    <p style="font-size:13px; color:#afc2bd;">
                        Founded 19 July 2024 by <strong style="color:#fff;">Kishore Vithurshan</strong><br>
                        <a href="https://zorviga.net" style="color:#fbd819;">https://zorviga.net</a>
                    </p>
                </div>

                <div>
                    <h4>Platform</h4>
                    <ul class="zv-footer-links">
                        <li><a href="{{ route('home') }}#about">Platform Overview</a></li>
                        <li><a href="{{ route('home') }}#capabilities">Inspection Capabilities</a></li>
                        <li><a href="{{ route('home') }}#showcase">NVIDIA Tech Showcase</a></li>
                        <li><a href="{{ route('home') }}#workflow">4-Stage Workflow</a></li>
                        <li><a href="{{ route('home') }}#governance">Enterprise Governance</a></li>
                        <li><a href="{{ route('dashboard.index') }}">Dashboard Preview</a></li>
                    </ul>
                </div>

                <div>
                    <h4>Sri Lanka Headquarters</h4>
                    <p style="font-size:14px; font-weight:700; color:#fff; margin-bottom:6px;">Zorviga Technologies (Pvt) Ltd</p>
                    <p style="font-size:14px; margin-bottom:10px;">
                        24, Lake View Road,<br>
                        Anuradhapura, North Central Province,<br>
                        Sri Lanka
                    </p>
                    <p style="font-size:14px;">
                        <strong style="color:#fbd819;">Phone:</strong> <a href="tel:+94255550428">+94 25 555 0428</a>
                    </p>
                </div>

                <div>
                    <h4>United States Office</h4>
                    <p style="font-size:14px; font-weight:700; color:#fff; margin-bottom:6px;">Zorviga Technologies Inc.</p>
                    <p style="font-size:14px; margin-bottom:10px;">
                        201 Spear Street,<br>
                        San Francisco, CA 94105,<br>
                        United States
                    </p>
                    <p style="font-size:14px;">
                        <strong style="color:#fbd819;">Phone:</strong> <a href="tel:+12025550186">+1 202-555-0186</a>
                    </p>
                </div>
            </div>

            <div class="zv-footer-bottom">
                <span>&copy; {{ date('Y') }} Zorviga Technologies. All rights reserved.</span>
                <span>Visual Inspection &amp; Industrial Quality Management</span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const header = document.getElementById('zvHeader');
            window.addEventListener('scroll', function () {
                if (window.scrollY > 36) {
                    header.classList.add('is-scrolled');
                } else {
                    header.classList.remove('is-scrolled');
                }
            });

            const drawer = document.getElementById('zvDrawer');
            const overlay = document.getElementById('zvDrawerOverlay');
            const openBtn = document.getElementById('zvDrawerOpen');
            const closeBtn = document.getElementById('zvDrawerClose');

            function toggleDrawer(open) {
                drawer.classList.toggle('active', open);
                overlay.classList.toggle('active', open);
            }

            if (openBtn) openBtn.addEventListener('click', () => toggleDrawer(true));
            if (closeBtn) closeBtn.addEventListener('click', () => toggleDrawer(false));
            if (overlay) overlay.addEventListener('click', () => toggleDrawer(false));
            document.querySelectorAll('.zv-drawer-link').forEach(link => {
                link.addEventListener('click', () => toggleDrawer(false));
            });

            // FAQ Accordion
            document.querySelectorAll('.zv-faq-q').forEach(btn => {
                btn.addEventListener('click', () => {
                    const item = btn.closest('.zv-faq-item');
                    const body = item.querySelector('.zv-faq-a');
                    const isOpen = item.classList.contains('open');

                    document.querySelectorAll('.zv-faq-item.open').forEach(openItem => {
                        openItem.classList.remove('open');
                        openItem.querySelector('.zv-faq-a').style.maxHeight = null;
                    });

                    if (!isOpen) {
                        item.classList.add('open');
                        body.style.maxHeight = body.scrollHeight + 'px';
                    }
                });
            });
        })();
    </script>
</body>
</html>
