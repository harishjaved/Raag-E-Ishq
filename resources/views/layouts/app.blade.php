<!DOCTYPE html>
<html lang="en" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $concertHours = \App\Support\ConcertSchedule::hours();
    @endphp
    <title>@yield('title', 'Raag-E-Ishq Live Concert | Joygivers')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/joygivers-official-logo.png') }}" />
    <meta name="description" content="@yield('meta_description', 'A JoyGivers benefit concert. 17 January 2027, ' . $concertHours . ' at Chavara Hall, Kochi.')">

    <!-- OpenGraph & WhatsApp Rich Link Preview Meta Tags -->
    <meta property="og:site_name" content="Joygivers — Raag-E-Ishq">
    <meta property="og:title" content="@yield('og_title', 'Raag-E-Ishq Live Concert | Joygivers')">
    <meta property="og:description" content="@yield('og_description', 'A JoyGivers benefit concert supporting education. 17 January 2027, ' . $concertHours . ' at Chavara Hall, Kochi.')">
    <meta property="og:image" content="@yield('og_image', asset('images/programme-instruments.jpg'))">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'Raag-E-Ishq Live Concert | Joygivers')">
    <meta name="twitter:description" content="@yield('og_description', '17 January 2027, ' . $concertHours . ' at Chavara Hall, Kochi.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/programme-instruments.jpg'))">

    <!-- Fonts: Kugile Display Serif, Cormorant Garamond, Playfair Display, Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preload" href="{{ asset('fonts/Kugile_Demo.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/public-body-type.css') }}?v={{ filemtime(public_path('css/public-body-type.css')) }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        obsidian: {
                            950: '#090E16',
                            900: '#0D141F',
                            850: '#111927',
                            800: '#162030',
                            700: '#1F2C40',
                        },
                        burgundy: {
                            950: '#090E16',
                            900: '#0D141F',
                            800: '#162030',
                            700: '#1F2C40',
                        },
                        emerald: {
                            950: '#090E16',
                            900: '#0D141F',
                            800: '#162030',
                        },
                        sage: {
                            200: '#F5F3EE',
                            400: '#9BA3B0',
                            500: '#727C8C',
                        },
                        gold: {
                            300: '#EBD383',
                            400: '#E2B96F',
                            500: '#D4AF37',
                            600: '#B89228',
                            700: '#8D662A',
                        },
                        ivory: {
                            50: '#F5F3EE',
                            100: '#EBE7DE',
                            200: '#D4CFC4',
                        },
                        espresso: '#162030',
                    },
                    fontFamily: {
                        serif: ['"Kugile"', '"Playfair Display"', '"Cormorant Garamond"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        };
    </script>
    <style>
        @font-face {
            font-family: 'Kugile';
            src: local('Kugile'), url('{{ asset('fonts/Kugile_Demo.ttf') }}') format('truetype');
            font-weight: 100 900;
            font-style: normal;
            font-display: swap;
        }

        html, body {
            overflow-x: clip;
            max-width: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #0D141F;
            color: #F5F3EE;
        }

        .font-serif-display {
            font-family: 'Kugile', 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
            font-synthesis: none;
        }
        :where(.font-serif-display) {
            line-height: 1.38;
        }

        .btn-antique-gold {
            background: linear-gradient(135deg, #E2B96F 0%, #D4AF37 55%, #B88F2A 100%);
            color: #0B0D10;
            border: 1px solid rgba(255, 244, 214, 0.45);
            position: relative;
            overflow: hidden;
        }
        .btn-antique-gold:hover {
            filter: brightness(1.07);
            transform: translateY(-1px);
        }

        .btn-deep-burgundy {
            background-color: #3B0A14;
            color: #FAF6F0;
            border: 1px solid rgba(212, 175, 55, 0.45);
        }
        .btn-deep-burgundy:hover {
            background-color: #52101D;
            transform: translateY(-1px);
        }

        .btn-obsidian-outline {
            background-color: rgba(18, 21, 27, 0.85);
            color: #F5F3EE;
            border: 1px solid rgba(255, 255, 255, 0.16);
        }
        .btn-obsidian-outline:hover {
            background-color: #1A1E26;
            border-color: rgba(212, 175, 55, 0.48);
            color: #E2B96F;
            transform: translateY(-1px);
        }

        .btn-ivory-primary {
            background-color: #F5F3EE;
            color: #0B0D10;
            border: 1px solid rgba(255, 255, 255, 0.85);
        }
        .btn-ivory-primary:hover {
            background-color: #FFFFFF;
            transform: translateY(-1px);
        }

        /* Pointer Spotlight Custom Properties (Baseline Progressive Enhancement) */
        @property --spot-size {
            syntax: "<length-percentage>";
            inherits: true;
            initial-value: 0px;
        }
        @property --spot-outer {
            syntax: "<length-percentage>";
            inherits: true;
            initial-value: 0px;
        }

        .hero-spotlight-host {
            --mouse-x: 50%;
            --mouse-y: 35%;
            --spot-size: 90px;
            --spot-outer: 360px;
        }
        .hero-spotlight-layer {
            pointer-events: none;
            transition: --spot-size 0.25s ease-out, --spot-outer 0.25s ease-out;
            background: radial-gradient(
                circle at var(--mouse-x) var(--mouse-y),
                rgba(229, 193, 88, 0.20) var(--spot-size, 80px),
                rgba(59, 10, 20, 0.0) var(--spot-outer, 340px)
            );
        }

        /* Subtle Antique Gold Ornamental Frame Shimmer */
        @keyframes goldSweep {
            0% { transform: translateX(-140%) skewX(-18deg); }
            55%, 100% { transform: translateX(240%) skewX(-18deg); }
        }
        @keyframes marqueeVerticalKinetic {
            0%, 100% { transform: translateY(0%); }
            50% { transform: translateY(-22%); }
        }
        @keyframes heroParallaxDrift {
            from { transform: scale(1.06) translateY(-2.5%); }
            to { transform: scale(1.0) translateY(3.5%); }
        }
        @keyframes heroBeamsSweep {
            0%, 100% { transform: translateX(-4%) skewX(-8deg); opacity: 0.12; }
            50% { transform: translateX(4%) skewX(-5deg); opacity: 0.24; }
        }
        @keyframes heroCardBreathe {
            0% { transform: scale(1.0) translate3d(0%, 0%, 0); }
            50% { transform: scale(1.03) translate3d(-0.4%, -0.3%, 0); }
            100% { transform: scale(1.01) translate3d(0.3%, 0.2%, 0); }
        }
        @keyframes fpLayerGlide {
            0% { transform: translate3d(-1.5%, -1%, 0) scale(1.02); opacity: 0.62; }
            50% { transform: translate3d(1.5%, 1.2%, 0) scale(1.06); opacity: 0.88; }
            100% { transform: translate3d(-0.8%, 0.6%, 0) scale(1.03); opacity: 0.68; }
        }
        @keyframes fpGroupBreath {
            0%, 100% { opacity: 0.38; stroke-dashoffset: 0; }
            50% { opacity: 0.72; stroke-dashoffset: -140; }
        }

        .floating-paths-wrapper {
            position: relative;
            overflow: hidden;
        }
        .floating-paths-layer {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 1;
            opacity: 0.4;
        }
        .floating-paths-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        .floating-paths-content {
            position: relative;
            z-index: 2;
        }
        .no-number-spin::-webkit-inner-spin-button,
        .no-number-spin::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .no-number-spin {
            -moz-appearance: textfield;
        }

        /* Adaptive 3D Silk Wave Shader Backdrop (Low Opacity Tuned for Midnight Navy Slate) */
        .silk-wave-wrapper {
            position: relative;
            width: 100%;
            height: auto;
            overflow: hidden;
            background-color: #0D141F;
        }
        .silk-wave-canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            pointer-events: none;
            z-index: 0;
            opacity: 0.34;
        }
        .silk-wave-grain {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            opacity: 0.035;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }
        .silk-wave-content {
            position: relative;
            z-index: 2;
            width: 100%;
        }

        @media (prefers-reduced-motion: no-preference) {
            .btn-antique-gold::after {
                content: '';
                position: absolute;
                inset: 0 auto 0 0;
                width: 45%;
                background: linear-gradient(90deg, transparent, rgba(255, 250, 224, 0.42), transparent);
                animation: goldSweep 5.5s ease-in-out infinite;
                pointer-events: none;
            }
            .kinetic-poster-scroll {
                animation: marqueeVerticalKinetic 8s ease-in-out infinite;
            }
            .hero-beams-sweep {
                background: radial-gradient(ellipse 60% 90% at 65% 20%, rgba(56, 139, 253, 0.22), transparent 65%),
                            radial-gradient(ellipse 45% 70% at 30% 80%, rgba(212, 175, 55, 0.12), transparent 70%);
                animation: heroBeamsSweep 36s ease-in-out infinite alternate;
            }
            .hero-card-breathe {
                animation: heroCardBreathe 34s ease-in-out infinite alternate;
            }
            .floating-paths-svg {
                animation: fpLayerGlide 48s ease-in-out infinite alternate;
            }
            .floating-paths-svg-secondary {
                animation: fpLayerGlide 62s ease-in-out infinite alternate-reverse;
            }
            .fp-tier-a {
                stroke-dasharray: 420 180;
                animation: fpGroupBreath 38s ease-in-out infinite alternate;
            }
            .fp-tier-b {
                stroke-dasharray: 360 200;
                animation: fpGroupBreath 48s ease-in-out -12s infinite alternate;
            }
            .fp-tier-c {
                stroke-dasharray: 480 160;
                animation: fpGroupBreath 58s ease-in-out -24s infinite alternate;
            }
            @supports ((animation-timeline: view()) and (animation-range: entry)) {
                .hero-parallax-img {
                    animation: heroParallaxDrift linear both;
                    animation-timeline: view();
                    animation-range: exit-crossing -10% exit 100%;
                }
            }

            /* Scroll Reveal (Desktop staggered entrance; mobile stays immediately visible so zero blank gaps occur on phone scroll) */
            @media (min-width: 768px) {
                .js-motion-armed .scroll-reveal {
                    opacity: 0;
                    transform: translateY(20px);
                    transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
                    transition-delay: var(--reveal-delay, 0ms);
                }
                .js-motion-armed .scroll-reveal.is-revealed {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .motion-card-lift {
                transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.28s ease;
            }
            .motion-card-lift:hover {
                transform: translateY(-4px);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-spotlight-layer,
            .hero-beams-sweep,
            .hero-card-breathe,
            .floating-paths-svg,
            .floating-paths-svg-secondary,
            .fp-tier-a,
            .fp-tier-b,
            .fp-tier-c,
            .scroll-reveal,
            .motion-card-lift {
                transition: none !important;
                animation: none !important;
            }
        }

        /* Stacked Burgundy/Gold Event Hero Carousel */
        .event-hero-track {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
        }
        .event-hero-slide {
            grid-area: 1 / 1;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.7s;
            z-index: 1;
        }
        .event-hero-slide.is-active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            z-index: 2;
        }
        .event-hero-progress {
            width: 0%;
            transition: none;
        }
        .event-hero-progress.is-running {
            width: 100%;
            transition: width 3500ms linear;
        }

        /* Curved Orbital Card Deck ("Orbit" showcase) */
        .orbit-stage {
            perspective: 1200px;
            touch-action: pan-y;
        }
        .orbit-card {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 175px;
            height: 245px;
            margin-left: -87.5px;
            margin-top: -122.5px;
            border-radius: 14px;
            transform-origin: center 480px;
            transition: transform 0.72s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.55s ease, filter 0.55s ease, border-color 0.4s ease;
            will-change: transform, opacity;
            user-select: none;
        }
        @media (min-width: 640px) {
            .orbit-card {
                width: 210px;
                height: 292px;
                margin-left: -105px;
                margin-top: -146px;
                transform-origin: center 560px;
            }
        }

        /* Accordion accessible summary & animation */
        details.faq-item > summary {
            list-style: none;
            cursor: pointer;
        }
        details.faq-item > summary::-webkit-details-marker {
            display: none;
        }
        details.faq-item[open] > summary .faq-chevron {
            transform: rotate(180deg);
        }
        .faq-chevron {
            transition: transform 0.2s ease;
        }

        dialog:modal {
            overscroll-behavior: contain;
        }
        dialog::backdrop {
            background: rgba(9, 14, 22, 0.82);
            backdrop-filter: blur(4px);
            overflow: hidden;
            overscroll-behavior: contain;
        }

        @media print {
            header, footer, nav, .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>
@php
    $isEventPage = request()->routeIs('event.show');
    $useEventTheme = request()->routeIs('event.*', 'booking.*', 'donation.*', 'ticket.*', 'tickets.*');
    $baseHref = $isEventPage ? '' : route('event.show');
@endphp
<body id="top" class="concert-site min-h-full flex flex-col {{ $useEventTheme ? 'bg-[#0D141F] text-[#F5F3EE]' : 'bg-[#FAF6F0] text-[#231715]' }} antialiased selection:bg-[#D4AF37]/30 selection:text-[#F5F3EE]">

    <!-- Slim Sticky Header & Navigation Bar (Midnight Navy Slate & Champagne Gold) -->
    <header class="sticky top-0 z-50 bg-[#0D141F]/[0.95] text-[#F5F3EE] border-b border-white/[0.08] backdrop-blur-md">
        <div class="page-shell py-2.5 sm:py-3.5 flex lg:grid lg:grid-cols-[1fr_auto_1fr] items-center justify-between gap-2 sm:gap-4">
            <!-- Left: Official Joygivers White + Leaf-Green Logo (same as Joygivers pages) -->
            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0 lg:justify-self-start">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group flex-shrink-0" aria-label="Joygivers Home">
                    <img src="{{ asset('images/joygivers-official-logo.png') }}?v={{ @filemtime(public_path('images/joygivers-official-logo.png')) ?: '20261204' }}" alt="JoyGivers" width="1024" height="349"
                         class="h-6 sm:h-8 lg:h-9 w-auto object-contain transition-transform group-hover:scale-[1.03]" />
                </a>
            </div>

            <!-- Center Desktop Links (Home, The Event, The Cause, Gallery, Contact) -->
            <nav aria-label="Primary Navigation" class="hidden lg:inline-flex lg:justify-self-center items-center gap-4 xl:gap-6">
                <a href="{{ $isEventPage ? '#top' : route('home') }}" class="text-xs xl:text-[13px] font-medium tracking-wide {{ $isEventPage ? 'text-[#F5F3EE]' : 'text-[#A8A59E] hover:text-[#E2B96F]' }} transition-colors whitespace-nowrap">Home</a>
                <a href="{{ $baseHref }}#the-event" class="text-xs xl:text-[13px] font-medium tracking-wide text-[#A8A59E] hover:text-[#E2B96F] transition-colors whitespace-nowrap">The Event</a>
                <a href="{{ $baseHref }}#the-cause" class="text-xs xl:text-[13px] font-medium tracking-wide text-[#A8A59E] hover:text-[#E2B96F] transition-colors whitespace-nowrap">The Cause</a>
                <a href="{{ route('event.gallery') }}" class="text-xs xl:text-[13px] font-medium tracking-wide {{ request()->routeIs('event.gallery') ? 'text-[#E2B96F] font-semibold' : 'text-[#A8A59E] hover:text-[#E2B96F]' }} transition-colors whitespace-nowrap">Gallery</a>
                <a href="{{ $baseHref }}#contact" class="text-xs xl:text-[13px] font-medium tracking-wide text-[#A8A59E] hover:text-[#E2B96F] transition-colors whitespace-nowrap">Contact</a>
            </nav>

            <!-- Right Actions: ← Joygivers + Instagram + Reserve Seats + Mobile Drawer Trigger -->
            <div class="flex items-center gap-1.5 sm:gap-2.5 flex-shrink-0 lg:justify-self-end">
                <a href="{{ route('home') }}"
                    class="hidden sm:inline-flex items-center min-h-11 lg:min-h-0 gap-1.5 px-3 py-1.5 rounded-lg border border-white/[0.14] bg-[#12151B] hover:border-[#D4AF37]/45 text-xs font-medium text-[#F5F3EE] transition whitespace-nowrap">
                    <span aria-hidden="true">&larr;</span>
                    <span>Joygivers</span>
                </a>
                <a href="https://www.instagram.com/joy_givers2022/" target="_blank" rel="noopener noreferrer"
                    aria-label="Joygivers on Instagram (@joy_givers2022)" title="Follow @joy_givers2022 on Instagram"
                    class="inline-flex h-11 w-9 min-[375px]:w-11 lg:h-9 lg:w-9 items-center justify-center rounded-lg border border-white/[0.14] bg-[#12151B] hover:border-[#D4AF37]/60 hover:bg-[#1A1E26] transition">
                    <img src="{{ asset('images/social-instagram.svg') }}" alt="" width="20" height="20" class="inline-block shrink-0 align-middle" />
                </a>
                <a href="https://wa.me/919895126810" target="_blank" rel="noopener noreferrer"
                    aria-label="JoyGivers on WhatsApp"
                    class="inline-flex h-11 w-9 min-[375px]:w-11 lg:h-9 lg:w-9 items-center justify-center rounded-lg border border-white/[0.14] bg-[#12151B] hover:border-[#D4AF37]/60 hover:bg-[#1A1E26] transition">
                    <img src="{{ asset('images/social-whatsapp.svg') }}" alt="" width="20" height="20" class="shrink-0" />
                </a>
                <a href="{{ $baseHref }}#tickets"
                    class="btn-antique-gold inline-flex items-center min-h-11 lg:min-h-0 gap-1.5 text-xs font-semibold px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg transition whitespace-nowrap">
                    <span class="sm:hidden">Reserve</span>
                    <span class="hidden sm:inline">Reserve Seats</span>
                </a>

                <button type="button"
                    id="mobile_nav_trigger"
                    aria-label="Open navigation menu"
                    aria-controls="mobile_nav_drawer"
                    aria-expanded="false"
                    onclick="openMobileNav()"
                    class="lg:hidden inline-flex items-center justify-center w-9 min-[375px]:w-11 h-11 rounded-lg border border-white/[0.14] bg-[#12151B] text-[#E2B96F] hover:border-[#D4AF37]/50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Accessible Mobile Navigation Drawer -->
    <dialog id="mobile_nav_drawer" closedby="any" aria-label="Mobile Navigation"
        class="ml-auto mr-0 my-0 h-dvh max-h-none overflow-y-auto w-[min(82vw,19rem)] bg-[#0B0D10] text-[#F5F3EE] border-l border-[#D4AF37]/25 p-5">
        <div class="flex flex-col min-h-full justify-between gap-5">
            <div class="space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-white/[0.08]">
                    <img src="{{ asset('images/joygivers-official-logo.png') }}?v={{ @filemtime(public_path('images/joygivers-official-logo.png')) ?: '20261204' }}" alt="JoyGivers" width="1024" height="349" class="h-7 w-auto object-contain" />
                    <button type="button" onclick="closeMobileNav()" aria-label="Close navigation menu"
                        class="w-11 h-11 rounded-lg border border-white/[0.16] text-[#F5F3EE] flex items-center justify-center hover:border-[#D4AF37]">
                        &times;
                    </button>
                </div>
                <nav class="flex flex-col gap-1.5 text-sm font-medium text-[#A8A59E]">
                    <a href="{{ $isEventPage ? '#top' : route('home') }}" onclick="closeMobileNav()" class="px-3 py-2 rounded-lg hover:bg-[#12151B] hover:text-[#E2B96F]">Home</a>
                    <a href="{{ $baseHref }}#the-event" onclick="closeMobileNav()" class="px-3 py-2 rounded-lg hover:bg-[#12151B] hover:text-[#E2B96F]">The Event</a>
                    <a href="{{ $baseHref }}#the-cause" onclick="closeMobileNav()" class="px-3 py-2 rounded-lg hover:bg-[#12151B] hover:text-[#E2B96F]">The Cause</a>
                    <a href="{{ route('event.gallery') }}" onclick="closeMobileNav()" class="px-3 py-2 rounded-lg hover:bg-[#12151B] hover:text-[#E2B96F]">Gallery</a>
                    <a href="{{ $baseHref }}#contact" onclick="closeMobileNav()" class="px-3 py-2 rounded-lg hover:bg-[#12151B] hover:text-[#E2B96F]">Contact</a>
                    <a href="https://www.instagram.com/joy_givers2022/" target="_blank" rel="noopener noreferrer" class="px-3 py-2 rounded-lg hover:bg-[#12151B] text-[#E2B96F] flex items-center gap-2 mt-2 border-t border-white/[0.08] pt-3">
                        <img src="{{ asset('images/social-instagram.svg') }}" alt="" width="20" height="20" class="inline-block shrink-0 align-middle" />
                        <span>Instagram (@joy_givers2022)</span>
                    </a>
                    <a href="https://wa.me/919895126810" target="_blank" rel="noopener noreferrer" class="px-3 py-2 rounded-lg hover:bg-[#12151B] text-[#E2B96F] flex items-center gap-2">
                        <img src="{{ asset('images/social-whatsapp.svg') }}" alt="" width="20" height="20" class="shrink-0" />
                        <span>WhatsApp</span>
                    </a>
                </nav>
            </div>
            <a href="{{ $baseHref }}#tickets" onclick="closeMobileNav()"
                class="btn-antique-gold w-full py-2.5 px-4 rounded-lg text-center text-xs font-semibold">
                Reserve Seats
            </a>
        </div>
    </dialog>

    <main class="flex-grow {{ request()->routeIs('event.show', 'event.gallery') ? 'public-reading' : '' }}">
        @if (session('success'))
            <div class="max-w-5xl mx-auto px-5 sm:px-8 lg:px-12 pt-5">
                <div class="p-4 rounded-xl bg-[#162030] border border-[#D4AF37]/60 text-[#F5F3EE] text-sm flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#D4AF37] text-[#0B0D10] flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">&#10003;</span>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-5xl mx-auto px-5 sm:px-8 lg:px-12 pt-5">
                <div class="p-4 rounded-xl bg-[#2A1016] border border-[#F87171]/40 text-[#FEE2E2] text-sm">
                    <div class="font-semibold mb-1 text-[#FCA5A5]">Please review the details below:</div>
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Contact Footer (Deep Midnight Navy Slate & Champagne Gold) -->
    <footer id="contact" class="scroll-mt-16 bg-[#090E16] text-[#9BA3B0] border-t border-white/[0.08] no-print">
        <div class="page-shell py-10 sm:py-16 lg:py-20">
            <div class="grid gap-10 sm:grid-cols-2 md:grid-cols-12 items-start">
                <div class="sm:col-span-2 md:col-span-5 space-y-3">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('home') }}" class="inline-flex items-center" aria-label="Joygivers Home">
                                <img src="{{ asset('images/joygivers-official-logo.png') }}?v={{ @filemtime(public_path('images/joygivers-official-logo.png')) ?: '20261204' }}" alt="JoyGivers" loading="lazy" width="1024" height="349" class="h-7 sm:h-8 w-auto object-contain" />
                            </a>
                            <span class="text-xs tracking-wide text-[#9BA3B0]">Presents</span>
                        </div>
                        <div class="leading-none">
                            <img src="{{ asset('images/raag-e-ishq-logo-transparent.png') }}?v={{ @filemtime(public_path('images/raag-e-ishq-logo-transparent.png')) ?: '20261204' }}"
                                 alt="Raag-e-Ishq. Music for a purpose."
                                 width="3371"
                                 height="1021"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-44 sm:w-52 h-auto max-w-full object-contain" />
                        </div>
                    </div>
                    <p class="text-xs leading-relaxed text-[#9BA3B0] max-w-sm">
                        An evening celebrating timeless Hindi melodies with a live orchestra, in aid of supporting education across Kerala.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2.5 text-xs">
                    <h3 class="text-[11px] uppercase tracking-[0.18em] font-semibold text-[#F5F3EE]">Pages</h3>
                    <ul class="space-y-2 text-[#A8A59E]">
                        <li><a href="{{ $isEventPage ? '#top' : route('home') }}" class="hover:text-[#E2B96F] transition">Home</a></li>
                        <li><a href="{{ $baseHref }}#the-event" class="hover:text-[#E2B96F] transition">The Event</a></li>
                        <li><a href="{{ $baseHref }}#the-cause" class="hover:text-[#E2B96F] transition">The Cause</a></li>
                        <li><a href="{{ route('event.gallery') }}" class="hover:text-[#E2B96F] transition">Gallery</a></li>
                        <li><a href="{{ $baseHref }}#contact" class="hover:text-[#E2B96F] transition">Contact</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-2.5 text-xs">
                    <h3 class="text-[11px] uppercase tracking-[0.18em] font-semibold text-[#F5F3EE]">Contact</h3>
                    <p>
                        Email ID:
                        <a href="mailto:Joygivers2022@gmail.com" class="text-[#F5F3EE] hover:text-[#E2B96F] underline-offset-2 hover:underline">Joygivers2022@gmail.com</a>
                    </p>
                    <p>
                        Contact No:
                        <a href="tel:+919895126810" class="text-[#E2B96F] font-semibold hover:underline">+91 98951 26810</a>
                    </p>
                    <p>
                        Social Media:
                        <a href="https://www.instagram.com/joy_givers2022/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-[#E2B96F] font-semibold hover:underline">
                            <img src="{{ asset('images/social-instagram.svg') }}" alt="" width="20" height="20" class="inline-block shrink-0 align-middle" />
                            <span>Instagram (@joy_givers2022)</span>
                        </a>
                    </p>
                    <p>
                        <a href="https://wa.me/919895126810" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-[#E2B96F] font-semibold hover:underline">
                            <img src="{{ asset('images/social-whatsapp.svg') }}" alt="" width="20" height="20" class="shrink-0" />
                            <span>WhatsApp</span>
                        </a>
                    </p>
                </div>
            </div>

            <div class="mt-8 sm:mt-10 pt-6 border-t border-white/[0.08] flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left text-xs text-[#7D7A72]">
                <p>&copy; 2026&ndash;2027 JoyGivers Collective &bull; Kochi, Kerala</p>
                <p class="text-xs sm:text-sm font-medium text-[#CBD5E1]">17th January 2027 &bull; {{ $concertHours }}</p>
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('tickets.resend.show') }}" class="hover:text-[#E2B96F] transition">Retrieve Passes</a>
                    <a href="{{ route('event.calendar') }}" class="hover:text-[#E2B96F] transition">Calendar (.ics)</a>
                    <a href="{{ route('login') }}" class="hover:text-[#E2B96F] transition">Staff Sign In</a>
                    <button type="button" onclick="document.getElementById('privacy_policy_dialog')?.showModal()" class="hover:text-[#E2B96F] underline-offset-2 hover:underline">Privacy Policy</button>
                    <button type="button" onclick="document.getElementById('privacy_policy_dialog')?.showModal()" class="hover:text-[#E2B96F] underline-offset-2 hover:underline">Terms</button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Privacy Policy & Booking Terms Native Modal (Obsidian Dark) -->
    <dialog id="privacy_policy_dialog" closedby="any" aria-labelledby="privacy_dialog_title"
        class="m-auto w-[min(92vw,38rem)] max-h-[85vh] overflow-y-auto rounded-xl border border-[#D4AF37]/35 bg-[#12151B] text-[#F5F3EE] p-6 shadow-2xl">
        <div class="flex items-start justify-between gap-4 pb-3 border-b border-white/[0.1]">
            <div class="space-y-2">
                <div class="text-[10px] uppercase tracking-[0.18em] text-[#D4AF37] font-semibold">JoyGivers Policy Notice</div>
                <h2 id="privacy_dialog_title" class="font-serif-display text-2xl font-semibold text-[#F5F3EE] leading-[1.35]">Privacy Policy &amp; Event Terms</h2>
            </div>
            <form method="dialog">
                <button type="submit" aria-label="Close privacy policy" class="w-8 h-8 rounded-full border border-white/[0.18] text-[#F5F3EE] hover:bg-[#D4AF37] hover:text-[#0B0D10] flex items-center justify-center transition">&times;</button>
            </form>
        </div>
        <div class="mt-4 space-y-3 text-xs leading-relaxed text-[#A8A59E]">
            <p><strong class="text-[#F5F3EE]">Data Collection &amp; Use:</strong> Guest names, WhatsApp numbers, and email addresses are used solely to issue your unique Booking Reference, verify payment, deliver QR Entry Passes, and coordinate gate entry at Chavara Hall.</p>
            <p><strong class="text-[#F5F3EE]">Marketing Opt-In:</strong> Future Joygivers cultural event updates are strictly opt-in and unchecked by default.</p>
            <p><strong class="text-[#F5F3EE]">Charitable Booking &amp; Transfer Policy:</strong> As this is a charitable fundraising event, all confirmed and paid bookings are non-refundable. Ticket transfers to another guest are permitted prior to the event; in the unlikely event of cancellation or postponement, full refunds or rescheduled dates will be offered.</p>
            <p><strong class="text-[#F5F3EE]">Data Security:</strong> Payment proofs and patron records are stored securely with role-restricted back-office access. Gate volunteers can only verify admission QR passes and cannot view financial ledgers or exports.</p>
        </div>
    </dialog>

    <script>
        function openMobileNav() {
            const drawer = document.getElementById('mobile_nav_drawer');
            const trigger = document.getElementById('mobile_nav_trigger');
            if (drawer && !drawer.open) {
                drawer.showModal();
                trigger?.setAttribute('aria-expanded', 'true');
            }
        }
        function closeMobileNav() {
            const drawer = document.getElementById('mobile_nav_drawer');
            const trigger = document.getElementById('mobile_nav_trigger');
            if (drawer?.open) drawer.close();
            trigger?.setAttribute('aria-expanded', 'false');
        }
        document.getElementById('mobile_nav_drawer')?.addEventListener('close', () => {
            document.getElementById('mobile_nav_trigger')?.setAttribute('aria-expanded', 'false');
        });

        // Light-dismiss fallback for browsers without native closedby="any"
        if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
            document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
                let pressedOut = false;
                const isOutside = (e) => {
                    const r = dialog.getBoundingClientRect();
                    return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
                };
                dialog.addEventListener('pointerdown', (e) => { pressedOut = isOutside(e); });
                dialog.addEventListener('pointerup', (e) => { if (pressedOut && isOutside(e)) dialog.close(); });
            });
        }

        // Scroll-reveal & pointer spotlight (compositor-only, respects reduced motion)
        (function () {
            if (!window.matchMedia || !window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
                return;
            }
            const revealEls = document.querySelectorAll('.scroll-reveal');
            const revealAll = () => revealEls.forEach((el) => el.classList.add('is-revealed'));
            if (window.innerWidth < 768) {
                revealAll();
            } else if ('IntersectionObserver' in window && revealEls.length > 0) {
                document.documentElement.classList.add('js-motion-armed');
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.01, rootMargin: '120px 0px 120px 0px' });

                revealEls.forEach((el) => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight * 0.96) {
                        el.classList.add('is-revealed');
                    } else {
                        observer.observe(el);
                    }
                });
                window.addEventListener('hashchange', revealAll, { passive: true });
            }

            // Interactive hero radial spotlight follow
            document.querySelectorAll('.hero-spotlight-host').forEach((host) => {
                let rect = host.getBoundingClientRect();
                if ('ResizeObserver' in window) {
                    new ResizeObserver(() => { rect = host.getBoundingClientRect(); }).observe(host);
                }
                host.addEventListener('pointermove', (e) => {
                    rect = host.getBoundingClientRect();
                    const x = ((e.clientX - rect.left) / Math.max(1, rect.width)) * 100;
                    const y = ((e.clientY - rect.top) / Math.max(1, rect.height)) * 100;
                    host.style.setProperty('--mouse-x', `${x.toFixed(1)}%`);
                    host.style.setProperty('--mouse-y', `${y.toFixed(1)}%`);
                }, { passive: true });
            });
        })();

        // Adaptive 3D Silk Wave WebGL Stage Motion Backdrop
        document.addEventListener('DOMContentLoaded', () => {
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const wrappers = document.querySelectorAll('.silk-wave-wrapper');
            if (!wrappers.length) return;

            const vertexShaderSource = `
                attribute vec2 a_position;
                void main() {
                    gl_Position = vec4(a_position, 0.0, 1.0);
                }
            `;

            const fragmentShaderSource = `
                precision mediump float;
                uniform vec2 u_resolution;
                uniform float u_time;

                mat2 rot(float a) {
                    float s = sin(a), c = cos(a);
                    return mat2(c, -s, s, c);
                }

                void main() {
                    vec2 uv = (gl_FragCoord.xy - 0.5 * u_resolution.xy) / max(u_resolution.y, 1.0);
                    vec2 p = rot(-0.32) * uv;
                    p.x *= 0.55;
                    p.y *= 1.65;

                    float t = u_time * 0.18;

                    float w1 = sin(p.x * 2.4 + t + sin(p.y * 2.1 - t * 0.7) * 1.1);
                    float w2 = cos(p.y * 3.1 - t * 0.85 + w1 * 1.35);
                    float w3 = sin((p.x - p.y) * 2.8 + w2 * 1.2 + t * 0.5);

                    float field = (w1 * 0.45 + w2 * 0.35 + w3 * 0.2);

                    float ridge1 = 1.0 - abs(sin(field * 3.2 + p.y * 1.8));
                    ridge1 = pow(clamp(ridge1, 0.0, 1.0), 7.5);

                    float ridge2 = 1.0 - abs(cos(field * 2.3 - p.x * 1.4 + 0.6));
                    ridge2 = pow(clamp(ridge2, 0.0, 1.0), 11.0);

                    float glow = pow(clamp(1.0 - abs(sin(field * 3.2 + p.y * 1.8)), 0.0, 1.0), 2.2);

                    vec3 colBase     = vec3(0.01, 0.03, 0.11);
                    vec3 colDeepBlue = vec3(0.03, 0.16, 0.48);
                    vec3 colElectric = vec3(0.14, 0.48, 0.96);
                    vec3 colCore     = vec3(0.76, 0.91, 1.00);

                    vec3 color = mix(colBase, colDeepBlue, glow * 0.88);
                    color = mix(color, colElectric, ridge2 * 0.65);
                    color = mix(color, colElectric, ridge1 * 0.92);
                    color += colCore * pow(ridge1, 2.3) * 0.85;

                    float vig = 1.0 - dot(uv * 0.85, uv * 0.85);
                    color *= clamp(vig + 0.28, 0.0, 1.0);

                    gl_FragColor = vec4(color, 1.0);
                }
            `;

            function compileShader(gl, type, source) {
                const shader = gl.createShader(type);
                gl.shaderSource(shader, source);
                gl.compileShader(shader);
                if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
                    gl.deleteShader(shader);
                    return null;
                }
                return shader;
            }

            wrappers.forEach((wrapper) => {
                const canvas = wrapper.querySelector('.silk-wave-canvas');
                if (!canvas) return;

                const gl = canvas.getContext('webgl', { antialias: true, alpha: false });
                if (!gl) return;

                const vs = compileShader(gl, gl.VERTEX_SHADER, vertexShaderSource);
                const fs = compileShader(gl, gl.FRAGMENT_SHADER, fragmentShaderSource);
                if (!vs || !fs) return;

                const program = gl.createProgram();
                gl.attachShader(program, vs);
                gl.attachShader(program, fs);
                gl.linkProgram(program);
                gl.useProgram(program);

                gl.deleteShader(vs);
                gl.deleteShader(fs);

                const buffer = gl.createBuffer();
                gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
                gl.bufferData(
                    gl.ARRAY_BUFFER,
                    new Float32Array([-1, -1, 1, -1, -1, 1, -1, 1, 1, -1, 1, 1]),
                    gl.STATIC_DRAW
                );

                const posLoc = gl.getAttribLocation(program, 'a_position');
                gl.enableVertexAttribArray(posLoc);
                gl.vertexAttribPointer(posLoc, 2, gl.FLOAT, false, 0, 0);

                const resLoc = gl.getUniformLocation(program, 'u_resolution');
                const timeLoc = gl.getUniformLocation(program, 'u_time');

                function resize() {
                    const dpr = Math.min(window.devicePixelRatio || 1, 2);
                    const width = Math.max(1, wrapper.clientWidth);
                    const height = Math.max(1, wrapper.clientHeight);
                    if (canvas.width !== Math.round(width * dpr) || canvas.height !== Math.round(height * dpr)) {
                        canvas.width = Math.round(width * dpr);
                        canvas.height = Math.round(height * dpr);
                        gl.viewport(0, 0, canvas.width, canvas.height);
                    }
                }

                window.addEventListener('resize', resize, { passive: true });
                if ('ResizeObserver' in window) {
                    new ResizeObserver(resize).observe(wrapper);
                }
                resize();

                const startTime = performance.now();
                let isVisible = true;

                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver((entries) => {
                        isVisible = entries[0]?.isIntersecting ?? true;
                    });
                    observer.observe(wrapper);
                }

                function render(now) {
                    if (isVisible && !document.hidden) {
                        resize();
                        const elapsed = prefersReducedMotion ? 0 : (now - startTime) * 0.001;
                        gl.uniform2f(resLoc, canvas.width, canvas.height);
                        gl.uniform1f(timeLoc, elapsed);
                        gl.drawArrays(gl.TRIANGLES, 0, 6);
                    }
                    if (!prefersReducedMotion) {
                        requestAnimationFrame(render);
                    }
                }

                requestAnimationFrame(render);
            });
        });
    </script>
</body>
</html>
