<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/hero.css') }}">
@endpush

<div class="heropg">
    <section class="hero" id="top">

        <div class="hero-slide active" data-slide="0"
            style="background-image: url('{{ asset('assets/img/background 2.jpg') }}');"></div>
        <div class="hero-slide" data-slide="1"
            style="background-image: url('{{ asset('assets/img/thematics.jpg') }}');">
        </div>
        <div class="hero-slide" data-slide="2" style="background-image: url('{{ asset('assets/img/cover.jpg') }}');">
        </div>

        <div class="hero-overlay"></div>

        <header class="topbar">
            <div class="topbar-inner">
                <div class="left-logos">
                    <div class="logo-card">
                        <img src="{{ asset('assets/img/cooperative logo.jfif') }}" alt="cooperative Kenya" />
                    </div>
                </div>

                <nav class="nav-links" aria-label="Main Navigation">
                    <div class="nav-dropdown">
                        <button class="nav-parent" type="button" aria-expanded="false">About Us
                            <svg class="chev" viewBox="0 0 24 24">
                                <path d="M7 10l5 5 5-5H7z" />
                            </svg>
                        </button>
                        <div class="nav-submenu">
                            <a href="{{route(name: 'committee')}}">Joint Co-operative Conference 2026 Organizers</a>
                            <a href="{{route(name: 'thematic')}}">Thematic areas</a>
                            <a href="{{ route(name: 'program') }}">Conference Program</a>
                        </div>
                    </div>

                    <a href="{{ route(name: 'sponsors') }}">Sponsors and Exhibitors</a>

                    <div class="nav-dropdown">
                        <button class="nav-parent" type="button" aria-expanded="false">Resources
                            <svg class="chev" viewBox="0 0 24 24">
                                <path d="M7 10l5 5 5-5H7z" />
                            </svg>
                        </button>
                        <div class="nav-submenu">
                            <a href="{{ route('visa') }}">Visa Guidelines</a>
                            <a href="{{ route('hotels') }}">Hotels</a>
                        </div>
                    </div>

                    <a href="{{ route(name: 'wall') }}">Ushirika Wall of Fame (2026)</a>

                    <div class="nav-dropdown">
                        <button class="nav-parent" type="button" aria-expanded="false">Conference 2026
                            <svg class="chev" viewBox="0 0 24 24">
                                <path d="M7 10l5 5 5-5H7z" />
                            </svg>
                        </button>
                        <div class="nav-submenu">
                            <a href="{{route(name: 'speech')}}">2026 Conference Presentations</a>
                            <a href="{{route(name: 'gallery')}}">2026 Photo gallery</a>
                        </div>
                    </div>
                </nav>

                <div class="nav-right">
                    <button class="icon-btn menu-btn" id="menuBtn" aria-label="Open Menu">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 6h18v2H3V6Zm0 5h18v2H3v-2Zm0 5h18v2H3v-2Z" />
                        </svg>
                    </button>
                </div>
            </div>


        </header>

        <nav class="mobile-nav" id="mobileNav">
            <div class="mobile-nav-header">
                <button class="mobile-nav-close" id="mobileNavClose" aria-label="Close Menu">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M19 6.4L17.6 5 12 10.6 6.4 5 5 6.4 10.6 12 5 17.6 6.4 19 12 13.4 17.6 19 19 17.6 13.4 12 19 6.4Z" />
                    </svg>
                </button>
            </div>
            <div class="mobile-nav-content">
                <button class="mobile-dropdown-btn" type="button">About Us
                    <svg class="chevron" viewBox="0 0 24 24">
                        <path d="M7 10l5 5 5-5H7z" />
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <a href="{{route(name: 'committee')}}">Joint Co-operative Conference 2026 Organizers</a>
                    <a href="{{route(name: 'thematic')}}">Thematic areas</a>
                    <a href="{{ route(name: 'program') }}">Conference Program</a>
                </div>

                <a href="{{ route(name: 'sponsors') }}">Sponsors and Exhibitors</a>

                <button class="mobile-dropdown-btn" type="button">Resources
                    <svg class="chevron" viewBox="0 0 24 24">
                        <path d="M7 10l5 5 5-5H7z" />
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <a href="{{ route('visa') }}">Visa Guidelines</a>
                    <a href="{{ route('hotels') }}">Hotels</a>
                </div>

                <a href="{{ route(name: 'wall') }}">Ushirika Wall of Fame (2026)</a>

                <button class="mobile-dropdown-btn" type="button">Conference 2026
                    <svg class="chevron" viewBox="0 0 24 24">
                        <path d="M7 10l5 5 5-5H7z" />
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <a href="{{route(name: 'speech')}}">2026 Conference Presentations</a>
                    <a href="{{route(name: 'gallery')}}">2026 Photo gallery</a>
                </div>
            </div>
        </nav>

        <div class="social-float" aria-label="Social Links">
            <a href="https://www.facebook.com/CoopVarsityKE" title="Facebook"><svg viewBox="0 0 24 24">
                    <path
                        d="M13 22v-8h3l1-4h-4V7.5c0-1 .3-1.5 1.7-1.5H18V2.2C17.3 2.1 15.9 2 14.2 2 10.7 2 9 4.1 9 7.1V10H6v4h3v8h4Z" />
                </svg></a>
            <a href="https://ke.linkedin.com/company/the-co-operative-university-of-kenya" title="LinkedIn"><svg
                    viewBox="0 0 24 24">
                    <path
                        d="M6.9 6.6a2.1 2.1 0 1 1 0-4.2 2.1 2.1 0 0 1 0 4.2ZM4.8 21.6V8.4H9v13.2H4.8ZM20.6 21.6h-4.2v-6.4c0-1.5 0-3.4-2.1-3.4s-2.4 1.6-2.4 3.3v6.5H7.7V8.4h4v1.8h.1c.6-1 2-2.1 4-2.1 4.3 0 5.1 2.8 5.1 6.5v7Z" />
                </svg></a>
            <a href="https://x.com/CoopVarsityKE" title="X / Twitter"><svg viewBox="0 0 24 24">
                    <path
                        d="M18.9 2H22l-6.8 7.8L23 22h-6.6l-5.2-6.7L5.4 22H2l7.3-8.4L1 2h6.8l4.7 6.1L18.9 2Zm-1.2 18h1.7L7.7 3.9H5.9L17.7 20Z" />
                </svg></a>
            <a href="https://www.youtube.com/@COOPUNIVERSITY1952/videos" title="YouTube"><svg viewBox="0 0 24 24">
                    <path
                        d="M21.6 7.2s-.2-1.5-.8-2.1c-.8-.8-1.7-.8-2.1-.9C15.7 4 12 4 12 4h0s-3.7 0-6.7.2c-.4 0-1.3.1-2.1.9-.6.6-.8 2.1-.8 2.1S2 9 2 10.8v1.7c0 1.8.4 3.6.4 3.6s.2 1.5.8 2.1c.8.8 1.9.8 2.4.9 1.7.2 6.4.2 6.4.2s3.7 0 6.7-.2c.4 0 1.3-.1 2.1-.9.6-.6.8-2.1.8-2.1s.4-1.8.4-3.6v-1.7c0-1.8-.4-3.6-.4-3.6ZM10.5 14.8V8.8l6.2 3-6.2 3Z" />
                </svg></a>
        </div>

        <div class="hero-content">
            <div class="hero-inner">
                <div class="mission">
                    <div class="mission-label">The Cooperative University Of Kenya</div>
                    <h1 class="hero-title">Welcome to the<br /><span class="highlight">Joint</span>, <span
                        class="highlight">Co-operative</span> &amp; <span class="highlight">Conference</span><br />
                        <script>document.write(new Date().getFullYear());</script>
                    </h1>
                    <p class="hero-subtitle">The 5th Co-operative Movement Stakeholders' Annual Conference &amp; The 8th
                        CUK Annual Scientific Conference
                        <script>document.write(new Date().getFullYear());</script>
                    </p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="{{ route('tickets.index') }}">Register Now<svg
                                viewBox="0 0 24 24">
                                <path d="M14 3h7v7h-2V6.4l-9.3 9.3-1.4-1.4L17.6 5H14V3ZM5 5h6v2H7v10h10v-4h2v6H5V5Z" />
                            </svg></a>
                        <a class="btn btn-dark" href="{{ route('program') }}">View Programmes<svg viewBox="0 0 24 24">
                                <path d="M14 3h7v7h-2V6.4l-9.3 9.3-1.4-1.4L17.6 5H14V3ZM5 5h6v2H7v10h10v-4h2v6H5V5Z" />
                            </svg></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-controls">
            <div class="arrows">
                <button class="arrow-btn" id="prevBtn" aria-label="Previous Slide"><svg viewBox="0 0 24 24">
                        <path d="M15.4 7.4 14 6l-6 6 6 6 1.4-1.4L10.8 12l4.6-4.6Z" />
                    </svg></button>
                <button class="arrow-btn" id="nextBtn" aria-label="Next Slide"><svg viewBox="0 0 24 24">
                        <path d="m8.6 16.6 1.4 1.4 6-6-6-6-1.4 1.4L13.2 12l-4.6 4.6Z" />
                    </svg></button>
            </div>
            <div class="dots" id="dots"></div>
        </div>

    </section>
</div>

<script>
    // Carousel & dropdown scripts (scoped to this hero include)
    const slides = Array.from(document.querySelectorAll('.hero-slide'));
    const dotsWrap = document.getElementById('dots');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    let current = 0;
    let autoTimer = null;
    const interval = 4000;

    // Create dots
    slides.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.className = 'dot' + (i === 0 ? ' active' : '');
        dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
        dot.addEventListener('click', () => goTo(i, true));
        dotsWrap.appendChild(dot);
    });

    const dots = Array.from(document.querySelectorAll('.dot'));

    function setActive(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        current = index;
    }

    function next(manual = false) {
        const index = (current + 1) % slides.length;
        setActive(index);
        if (manual) restartAuto();
    }

    function prev(manual = false) {
        const index = (current - 1 + slides.length) % slides.length;
        setActive(index);
        if (manual) restartAuto();
    }

    function goTo(index, manual = false) {
        setActive(index);
        if (manual) restartAuto();
    }

    function startAuto() {
        autoTimer = setInterval(() => next(false), interval);
    }

    function stopAuto() {
        if (autoTimer) clearInterval(autoTimer);
        autoTimer = null;
    }

    function restartAuto() {
        stopAuto();
        startAuto();
    }

    nextBtn.addEventListener('click', () => next(true));
    prevBtn.addEventListener('click', () => prev(true));

    const hero = document.querySelector('.hero');
    hero.addEventListener('mouseenter', stopAuto);
    hero.addEventListener('mouseleave', startAuto);
    startAuto();

    // ===== MOBILE MENU FUNCTIONALITY =====
    const menuBtn = document.getElementById('menuBtn');
    const mobileNav = document.getElementById('mobileNav');
    const mobileNavClose = document.getElementById('mobileNavClose');

    if (menuBtn && mobileNav) {
        // Create a backdrop overlay for closing the menu
        const backdrop = document.createElement('div');
        backdrop.style.position = 'fixed';
        backdrop.style.top = '0';
        backdrop.style.left = '0';
        backdrop.style.width = '100%';
        backdrop.style.height = '100%';
        backdrop.style.background = 'rgba(0, 0, 0, 0.4)';
        backdrop.style.zIndex = '9';
        backdrop.style.opacity = '0';
        backdrop.style.pointerEvents = 'none';
        backdrop.style.transition = 'opacity 350ms cubic-bezier(0.4, 0, 0.2, 1)';
        document.body.appendChild(backdrop);

        // Toggle mobile menu
        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            mobileNav.classList.toggle('active');
            backdrop.style.opacity = mobileNav.classList.contains('active') ? '1' : '0';
            backdrop.style.pointerEvents = mobileNav.classList.contains('active') ? 'auto' : 'none';
        });

        // Close menu with close button
        if (mobileNavClose) {
            mobileNavClose.addEventListener('click', (e) => {
                e.stopPropagation();
                mobileNav.classList.remove('active');
                backdrop.style.opacity = '0';
                backdrop.style.pointerEvents = 'none';
            });
        }

        // Close menu when clicking backdrop
        backdrop.addEventListener('click', (e) => {
            mobileNav.classList.remove('active');
            backdrop.style.opacity = '0';
            backdrop.style.pointerEvents = 'none';
            e.stopPropagation();
        });

        // Get all mobile dropdown buttons and their submenus
        const mobileDropdownBtns = mobileNav.querySelectorAll('.mobile-dropdown-btn');

        // Setup dropdown buttons
        mobileDropdownBtns.forEach((btn, index) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();

                // Close other dropdowns
                mobileDropdownBtns.forEach((otherBtn, otherIndex) => {
                    if (otherIndex !== index) {
                        otherBtn.classList.remove('open');
                    }
                });

                // Toggle current dropdown
                btn.classList.toggle('open');
            });
        });

        // Close menu when clicking on a regular link
        const mobileLinks = mobileNav.querySelectorAll('.mobile-nav-content > a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.stopPropagation();
                mobileNav.classList.remove('active');
                backdrop.style.opacity = '0';
                backdrop.style.pointerEvents = 'none';
            });
        });

        // Close menu when clicking on submenu links
        const mobileSubLinks = mobileNav.querySelectorAll('.mobile-submenu a');
        mobileSubLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.stopPropagation();
                mobileNav.classList.remove('active');
                backdrop.style.opacity = '0';
                backdrop.style.pointerEvents = 'none';
            });
        });

        // Close menu when clicking outside (on the page)
        document.addEventListener('click', (e) => {
            if (mobileNav.classList.contains('active') &&
                !mobileNav.contains(e.target) &&
                !menuBtn.contains(e.target)) {
                mobileNav.classList.remove('active');
                backdrop.style.opacity = '0';
                backdrop.style.pointerEvents = 'none';
            }
        });

        // Prevent closing menu when clicking inside the mobile nav
        mobileNav.addEventListener('click', (e) => {
            if (e.target.closest('.mobile-dropdown-btn')) {
                e.stopPropagation();
            }
        });
    }

    // ===== DESKTOP DROPDOWN FUNCTIONALITY =====
    const dropdowns = document.querySelectorAll('.nav-dropdown');
    dropdowns.forEach((drop, index) => {
        const btn = drop.querySelector('.nav-parent');
        const menu = drop.querySelector('.nav-submenu');

        // Toggle dropdown on button click
        btn.addEventListener('click', (e) => {
            e.stopPropagation();

            // Close other dropdowns
            dropdowns.forEach((d, i) => {
                if (i !== index) {
                    d.classList.remove('open');
                    const b = d.querySelector('.nav-parent');
                    if (b) b.setAttribute('aria-expanded', 'false');
                }
            });

            // Toggle current dropdown
            const isOpen = drop.classList.toggle('open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        // Prevent closing when clicking inside menu
        menu.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        // Close dropdown when clicking a menu link
        menu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.stopPropagation();
                drop.classList.remove('open');
                btn.setAttribute('aria-expanded', 'false');
            });
        });
    });

    // Close all dropdowns when clicking outside (or on any non-dropdown link)
    document.addEventListener('click', (e) => {
        // only keep open if click is inside an active nav-dropdown itself
        if (!e.target.closest('.nav-dropdown')) {
            dropdowns.forEach(drop => {
                drop.classList.remove('open');
                const btn = drop.querySelector('.nav-parent');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
        }
    });

    // Close dropdowns on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            dropdowns.forEach(drop => {
                drop.classList.remove('open');
                const btn = drop.querySelector('.nav-parent');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
            if (mobileNav) {
                const backdrop = document.querySelector('div[style*="background: rgba(0, 0, 0, 0.4)"]');
                mobileNav.classList.remove('active');
                if (backdrop) {
                    backdrop.style.opacity = '0';
                    backdrop.style.pointerEvents = 'none';
                }
                // Also close any open mobile dropdowns
                mobileNav.querySelectorAll('.mobile-dropdown-btn').forEach(btn => {
                    btn.classList.remove('open');
                });
            }
        }
    });

    // close any open desktop dropdowns when viewport shrinks
    window.addEventListener('resize', () => {
        if (window.innerWidth <= 980) {
            dropdowns.forEach(drop => {
                drop.classList.remove('open');
                const btn = drop.querySelector('.nav-parent');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
        }
    });
</script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>