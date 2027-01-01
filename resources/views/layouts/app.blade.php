<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Zorviga — AI Visual Inspection & Quality Intelligence Platform')</title>
    <meta name="description" content="@yield('meta_description', 'Zorviga is a centralized visual inspection and quality management platform helping industrial organizations manage inspection projects, image evidence, defect records, and corrective actions.')">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta property="og:image" content="{{ asset('images/logo-dark-bg.png') }}">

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
                    <img src="{{ asset('images/logo-white.png') }}" alt="Zorviga" style="height: 38px; width: auto;">
                </a>

                <nav class="zv-nav" aria-label="Primary Navigation">
                    <a href="{{ route('home') }}#about">Platform</a>
                    <a href="{{ route('home') }}#capabilities">Capabilities</a>
                    <a href="{{ route('home') }}#workflow">Workflow</a>
                    <a href="{{ route('home') }}#pricing">Pricing</a>
                    <a href="{{ route('home') }}#testimonials">Testimonials</a>
                    <a href="{{ route('home') }}#faq">FAQ</a>
                    <a href="{{ route('home') }}#contact">Contact</a>
                    <a href="{{ route('zorvi.demo') }}" style="color:var(--zv-gold);">Zorvi X.1 Demo</a>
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
                <img src="{{ asset('images/logo-white.png') }}" alt="Zorviga" style="height: 32px; width: auto;">
                <button type="button" id="zvDrawerClose" aria-label="Close menu" style="background:none;border:none;color:#fff;font-size:26px;cursor:pointer;">&times;</button>
            </div>
            <div class="zv-drawer-links">
                <a href="{{ route('home') }}#about" class="zv-drawer-link">Platform Overview</a>
                <a href="{{ route('home') }}#capabilities" class="zv-drawer-link">Capabilities</a>
                <a href="{{ route('home') }}#workflow" class="zv-drawer-link">Inspection Workflow</a>
                <a href="{{ route('home') }}#pricing" class="zv-drawer-link">Pricing</a>
                <a href="{{ route('home') }}#testimonials" class="zv-drawer-link">Testimonials</a>
                <a href="{{ route('home') }}#faq" class="zv-drawer-link">FAQ</a>
                <a href="{{ route('home') }}#contact" class="zv-drawer-link">Contact &amp; Demo</a>
                <a href="{{ route('zorvi.demo') }}" class="zv-drawer-link" style="color:#fbd819;">Zorvi X.1 Vision Demo</a>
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
                        <img src="{{ asset('images/logo-white.png') }}" alt="Zorviga" style="height: 36px; width: auto;">
                    </a>
                    <p style="font-size:15px; max-width:320px; margin-bottom:16px;">
                        Zorviga helps manufacturing teams manage visual inspections, organize product images, record defects, and track quality improvements in one place.
                    </p>
                    <p style="font-size:13px; color:#afc2bd; margin-bottom:14px;">
                        Founded 19 July 2024 by <strong style="color:#fff;">Kishore Vithurshan</strong><br>
                        <a href="https://zorviga.net" style="color:#fbd819;">https://zorviga.net</a>
                    </p>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        <a href="https://www.facebook.com/zorviga/" target="_blank" rel="noopener noreferrer" aria-label="Zorviga on Facebook" title="Facebook" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:999px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.16); color:#fff;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                        </a>
                        <a href="https://www.youtube.com/@zorviga" target="_blank" rel="noopener noreferrer" aria-label="Zorviga on YouTube" title="YouTube" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:999px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.16); color:#fff;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                        <a href="https://medium.com/@zorviga" target="_blank" rel="noopener noreferrer" aria-label="Zorviga on Medium" title="Medium" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:999px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.16); color:#fff;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.54 12a6.8 6.8 0 0 1-6.77 6.82A6.8 6.8 0 0 1 0 12a6.8 6.8 0 0 1 6.77-6.82A6.8 6.8 0 0 1 13.54 12zM20.96 12c0 3.54-1.51 6.42-3.38 6.42-1.87 0-3.39-2.88-3.39-6.42s1.52-6.42 3.39-6.42 3.38 2.88 3.38 6.42M24 12c0 3.17-.53 5.75-1.19 5.75-.66 0-1.19-2.58-1.19-5.75s.53-5.75 1.19-5.75C23.47 6.25 24 8.83 24 12z"/></svg>
                        </a>
                        <a href="https://www.pinterest.com/zorviga/" target="_blank" rel="noopener noreferrer" aria-label="Zorviga on Pinterest" title="Pinterest" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:999px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.16); color:#fff;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.237 2.636 7.855 6.356 9.312-.088-.791-.167-2.005.035-2.868.181-.78 1.172-4.97 1.172-4.97s-.299-.6-.299-1.486c0-1.39.806-2.428 1.81-2.428.852 0 1.264.64 1.264 1.408 0 .858-.546 2.14-.828 3.33-.236.995.5 1.807 1.48 1.807 1.778 0 3.144-1.874 3.144-4.58 0-2.393-1.72-4.068-4.176-4.068-2.845 0-4.516 2.135-4.516 4.34 0 .859.331 1.781.745 2.281a.3.3 0 0 1 .069.288l-.278 1.133c-.044.183-.145.223-.335.134-1.249-.581-2.03-2.407-2.03-3.874 0-3.154 2.292-6.052 6.608-6.052 3.469 0 6.165 2.473 6.165 5.776 0 3.447-2.173 6.22-5.19 6.22-1.013 0-1.965-.525-2.291-1.148l-.623 2.378c-.226.869-.835 1.958-1.244 2.621.937.29 1.931.446 2.962.446 5.523 0 10-4.477 10-10S17.523 2 12 2z"/></svg>
                        </a>
                        <a href="https://www.linkedin.com/company/zorviga/home/" target="_blank" rel="noopener noreferrer" aria-label="Zorviga on LinkedIn" title="LinkedIn" style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:999px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.16); color:#fff;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        </a>
                        <a href="https://www.f6s.com/zorviga" target="_blank" rel="noopener noreferrer" aria-label="Zorviga on F6S" title="F6S" style="display:inline-flex; align-items:center; justify-content:center; padding:0 11px; height:36px; border-radius:999px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.16); color:#fff; font-size:12px; font-weight:800; letter-spacing:0.03em;">
                            F6S
                        </a>
                        <a href="https://www.crunchbase.com/organization/zorviga" target="_blank" rel="noopener noreferrer" aria-label="Zorviga on Crunchbase" title="Crunchbase" style="display:inline-flex; align-items:center; justify-content:center; padding:0 11px; height:36px; border-radius:999px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.16); color:#fff; font-size:12px; font-weight:800; letter-spacing:0.02em;">
                            cb
                        </a>
                    </div>
                </div>

                <div>
                    <h4>Platform</h4>
                    <ul class="zv-footer-links">
                        <li><a href="{{ route('home') }}#about">Platform Overview</a></li>
                        <li><a href="{{ route('home') }}#capabilities">Inspection Capabilities</a></li>
                        <li><a href="{{ route('home') }}#workflow">4-Stage Workflow</a></li>
                        <li><a href="{{ route('home') }}#pricing">Pricing Plans</a></li>
                        <li><a href="{{ route('home') }}#testimonials">Testimonials</a></li>
                        <li><a href="{{ route('dashboard.index') }}">Dashboard Login</a></li>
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
