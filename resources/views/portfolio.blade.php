<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $profile['name'] }} — Portfolio</title>
    <meta name="description" content="{{ $profile['bio'] }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        display: ['"Space Grotesk"', '"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        midnight: '#090D16',
                        brand: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            500: '#3B82F6',
                            600: '#2563EB',
                            700: '#1D4ED8',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- GSAP + ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        body {
            background-color: #090D16;
            color: #F8FAFC;
            overflow-x: clip;
        }

        /* Topographic Contour Lines — Dark Section */
        .topo-dark {
            background-color: #090D16;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='600' viewBox='0 0 600 600'%3E%3Cg fill='none' stroke='%2394A3B8' stroke-opacity='0.09' stroke-width='1.15'%3E%3Cpath d='M-50 110 C 40 60, 140 160, 240 110 S 430 40, 540 100 S 660 150, 700 110'/%3E%3Cpath d='M-50 175 C 60 115, 165 225, 285 160 S 460 100, 565 165 S 660 210, 700 170'/%3E%3Cpath d='M-50 250 C 75 190, 180 305, 310 235 S 485 170, 585 240 S 660 290, 700 245'/%3E%3Cpath d='M-50 335 C 90 275, 210 385, 335 315 S 510 250, 610 325 S 660 365, 700 325'/%3E%3Cpath d='M-50 420 C 80 375, 195 470, 320 405 S 490 345, 590 415 S 660 455, 700 415'/%3E%3Cpath d='M-50 510 C 70 460, 185 555, 315 495 S 495 435, 595 505 S 660 545, 700 505'/%3E%3Cellipse cx='145' cy='155' rx='72' ry='42' transform='rotate(-14 145 155)'/%3E%3Cellipse cx='145' cy='155' rx='42' ry='22' transform='rotate(-14 145 155)'/%3E%3Cellipse cx='465' cy='435' rx='92' ry='54' transform='rotate(18 465 435)'/%3E%3Cellipse cx='465' cy='435' rx='54' ry='30' transform='rotate(18 465 435)'/%3E%3Cellipse cx='485' cy='140' rx='66' ry='34' transform='rotate(12 485 140)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 580px 580px;
        }

        /* Topographic Contour Lines — Light Section */
        .topo-light {
            background-color: #F8FAFC;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='600' viewBox='0 0 600 600'%3E%3Cg fill='none' stroke='%2364748B' stroke-opacity='0.11' stroke-width='1.15'%3E%3Cpath d='M-50 110 C 40 60, 140 160, 240 110 S 430 40, 540 100 S 660 150, 700 110'/%3E%3Cpath d='M-50 175 C 60 115, 165 225, 285 160 S 460 100, 565 165 S 660 210, 700 170'/%3E%3Cpath d='M-50 250 C 75 190, 180 305, 310 235 S 485 170, 585 240 S 660 290, 700 245'/%3E%3Cpath d='M-50 335 C 90 275, 210 385, 335 315 S 510 250, 610 325 S 660 365, 700 325'/%3E%3Cpath d='M-50 420 C 80 375, 195 470, 320 405 S 490 345, 590 415 S 660 455, 700 415'/%3E%3Cpath d='M-50 510 C 70 460, 185 555, 315 495 S 495 435, 595 505 S 660 545, 700 505'/%3E%3Cellipse cx='145' cy='155' rx='72' ry='42' transform='rotate(-14 145 155)'/%3E%3Cellipse cx='145' cy='155' rx='42' ry='22' transform='rotate(-14 145 155)'/%3E%3Cellipse cx='465' cy='435' rx='92' ry='54' transform='rotate(18 465 435)'/%3E%3Cellipse cx='465' cy='435' rx='54' ry='30' transform='rotate(18 465 435)'/%3E%3Cellipse cx='485' cy='140' rx='66' ry='34' transform='rotate(12 485 140)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 580px 580px;
        }

        /* Floating Pill Mascot Gentle Bob */
        @keyframes mascotBob {
            0%, 100% { transform: translate(-50%, 0px) rotate(-3deg); }
            50% { transform: translate(-50%, -3px) rotate(3deg); }
        }
        .mascot-float {
            animation: mascotBob 2.8s ease-in-out infinite;
        }

        /* Portrait Alter-Ego Spotlight Reveal */
        .alter-ego-layer {
            --mx: 50%;
            --my: 40%;
            --mr: 0px;
            -webkit-mask-image: radial-gradient(circle var(--mr) at var(--mx) var(--my), rgba(0, 0, 0, 1) 58%, rgba(0, 0, 0, 0.45) 78%, rgba(0, 0, 0, 0) 100%);
            mask-image: radial-gradient(circle var(--mr) at var(--mx) var(--my), rgba(0, 0, 0, 1) 58%, rgba(0, 0, 0, 0.45) 78%, rgba(0, 0, 0, 0) 100%);
            transition: opacity 0.25s ease;
        }

        /* Subtle glitch pulse on spotlight ring */
        @keyframes ringPulse {
            0%, 100% { box-shadow: 0 0 22px rgba(239, 68, 68, 0.55), inset 0 0 18px rgba(59, 130, 246, 0.45); }
            50% { box-shadow: 0 0 32px rgba(59, 130, 246, 0.65), inset 0 0 22px rgba(239, 68, 68, 0.5); }
        }
        .spotlight-ring {
            animation: ringPulse 1.8s ease-in-out infinite;
        }

        /* 3D Interactive Folder Fan-Out Cards */
        .folder-card {
            perspective: 1000px;
        }
        .folder-paper {
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.4s ease, box-shadow 0.4s ease;
        }
        .folder-card:hover .folder-paper-1 {
            transform: translate(-34px, -64px) rotate(-13deg) scale(1.03);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.55);
        }
        .folder-card:hover .folder-paper-2 {
            transform: translate(0px, -82px) rotate(1deg) scale(1.06);
            box-shadow: 0 20px 36px rgba(0, 0, 0, 0.6);
        }
        .folder-card:hover .folder-paper-3 {
            transform: translate(34px, -62px) rotate(13deg) scale(1.03);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.55);
        }
        .folder-front {
            transform-origin: bottom center;
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease, box-shadow 0.35s ease;
        }
        .folder-card:hover .folder-front {
            transform: rotateX(-16deg) translateY(3px);
            border-color: rgba(59, 130, 246, 0.45);
            box-shadow: 0 24px 48px -12px rgba(37, 99, 235, 0.25);
        }

        /* Custom subtle scrollbars */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .thin-scroll-dark::-webkit-scrollbar { width: 5px; }
        .thin-scroll-dark::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.04); border-radius: 999px; }
        .thin-scroll-dark::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.28); border-radius: 999px; }

        .thin-scroll-light::-webkit-scrollbar { width: 6px; }
        .thin-scroll-light::-webkit-scrollbar-track { background: #F1F5F9; border-radius: 999px; }
        .thin-scroll-light::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 999px; }

        /* Print styles for CV Modal */
        @media print {
            body * { visibility: hidden; }
            #cv-printable, #cv-printable * { visibility: visible; }
            #cv-printable { position: fixed; left: 0; top: 0; width: 100%; background: white; color: #0F172A; padding: 24px; }
        }
    </style>
</head>
<body
    x-data="portfolioApp()"
    x-init="init()"
    class="font-sans antialiased selection:bg-brand-600 selection:text-white"
>

    <!-- ========================================================= -->
    <!-- FLOATING PILL NAVIGATION BAR WITH SLIDING INDICATOR       -->
    <!-- ========================================================= -->
    <header class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-max max-w-[94vw]">
        <nav
            x-ref="navContainer"
            :class="isLightMode
                ? 'bg-white/85 border-slate-200/90 shadow-xl shadow-slate-900/10'
                : 'bg-[#0F172A]/75 border-white/15 shadow-2xl shadow-black/50'"
            class="relative flex items-center gap-1 sm:gap-2 p-1.5 rounded-full border backdrop-blur-xl transition-colors duration-500"
        >
            <!-- Sliding Active Blue Pill + Cute Mascot Character -->
            <div
                class="absolute top-1.5 bottom-1.5 rounded-full bg-brand-600 shadow-lg shadow-brand-600/40 pointer-events-none transition-all duration-500 ease-[cubic-bezier(0.34,1.45,0.64,1)]"
                :style="`left: ${pillLeft}px; width: ${pillWidth}px;`"
            >
                <!-- Mascot Peeking on Top of Active Pill -->
                <div class="mascot-float absolute -top-[22px] left-1/2 pointer-events-none select-none" aria-hidden="true">
                    <svg width="32" height="28" viewBox="0 0 36 32" fill="none" xmlns="http://www.w3.org/2000/svg" class="drop-shadow-[0_4px_8px_rgba(0,0,0,0.35)]">
                        <!-- Cute Ghost/Buddy Head -->
                        <path d="M5 17C5 9.26801 10.8203 3 18 3C25.1797 3 31 9.26801 31 17V24.5C31 26.2 29.2 27.2 27.8 26.2L25.6 24.7C24.8 24.1 23.7 24.2 23 24.9L20.8 26.9C19.2 28.3 16.8 28.3 15.2 26.9L13 24.9C12.3 24.2 11.2 24.1 10.4 24.7L8.2 26.2C6.8 27.2 5 26.2 5 24.5V17Z" fill="#FFFFFF"/>
                        <!-- Eyes -->
                        <circle cx="13.5" cy="14" r="2.2" fill="#090D16"/>
                        <circle cx="22.5" cy="14" r="2.2" fill="#090D16"/>
                        <!-- Eye Sparkle -->
                        <circle cx="14.2" cy="13.3" r="0.7" fill="#FFFFFF"/>
                        <circle cx="23.2" cy="13.3" r="0.7" fill="#FFFFFF"/>
                        <!-- Subtle Smile -->
                        <path d="M15.3 18.2C16.2 19.3 19.8 19.3 20.7 18.2" stroke="#090D16" stroke-width="1.6" stroke-linecap="round"/>
                        <!-- Rosy Cheeks -->
                        <circle cx="10.2" cy="17" r="1.4" fill="#93C5FD" fill-opacity="0.75"/>
                        <circle cx="25.8" cy="17" r="1.4" fill="#93C5FD" fill-opacity="0.75"/>
                    </svg>
                </div>
            </div>

            <template x-for="item in navItems" :key="item.id">
                <a
                    :href="'#' + item.id"
                    :data-nav-id="item.id"
                    @click.prevent="scrollToSection(item.id)"
                    :class="activeSection === item.id
                        ? 'text-white'
                        : (isLightMode ? 'text-slate-600 hover:text-slate-900' : 'text-slate-300 hover:text-white')"
                    class="relative z-10 px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold tracking-wide transition-colors duration-300 select-none"
                    x-text="item.label"
                ></a>
            </template>
        </nav>
    </header>

    <!-- ========================================================= -->
    <!-- SECTION 1: FULL-SCREEN PARALLAX HERO (HOME)               -->
    <!-- ========================================================= -->
    <section id="home" class="relative h-[185vh] bg-midnight">
        <div class="sticky top-0 h-screen w-full overflow-hidden flex items-center justify-center">
            <!-- Layer 1: Misty Mountain Landscape Background -->
            <img
                id="hero-bg"
                src="{{ asset('images/portfolio/hero-mountain.jpg') }}"
                alt="North Sumatra Misty Mountain Highlands"
                class="absolute inset-0 w-full h-full object-cover object-center scale-105 will-change-transform"
            >

            <!-- Atmospheric Contrast & Dusk Gradient -->
            <div class="absolute inset-0 bg-gradient-to-b from-midnight/35 via-midnight/15 to-midnight pointer-events-none"></div>

            <!-- Layer 2: Giant Scrollytelling Hero Typography (Behind Foreground Silhouette) -->
            <div
                id="hero-title-wrap"
                class="relative z-10 text-center px-4 -mt-20 sm:-mt-28 select-none will-change-transform"
            >
                <p class="text-xs sm:text-sm font-semibold uppercase tracking-[0.35em] text-blue-200/90 mb-3 drop-shadow">
                    {{ $profile['headline'] }}
                </p>
                <h1 class="font-display font-bold uppercase text-white tracking-tight leading-[0.94] drop-shadow-[0_12px_36px_rgba(0,0,0,0.65)] text-4xl sm:text-6xl md:text-7xl lg:text-[6.2rem]">
                    WELCOME TO MY<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-b from-white via-white to-blue-200">PORTFOLIO</span>
                </h1>
            </div>

            <!-- Layer 3: Foreground Character Silhouette Looking Toward Mountain Dawn -->
            <div
                id="hero-silhouette"
                class="absolute bottom-0 left-1/2 -translate-x-1/2 z-20 pointer-events-none select-none w-[240px] sm:w-[310px] md:w-[360px] will-change-transform"
            >
                <svg viewBox="0 0 360 440" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto drop-shadow-[0_16px_40px_rgba(0,0,0,0.85)]">
                    <defs>
                        <linearGradient id="silBody" x1="180" y1="30" x2="180" y2="440" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#1E293B"/>
                            <stop offset="35%" stop-color="#0F172A"/>
                            <stop offset="100%" stop-color="#090D16"/>
                        </linearGradient>
                        <linearGradient id="rimLight" x1="180" y1="35" x2="180" y2="210" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#BAE6FD" stop-opacity="0.72"/>
                            <stop offset="65%" stop-color="#60A5FA" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#090D16" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <!-- Head & Neat Hair Silhouette -->
                    <path d="M180 42C162 42 150 56 151 76C151.6 89 156 101 163 108V122H197V108C204 101 208.4 89 209 76C210 56 198 42 180 42Z" fill="url(#silBody)" stroke="url(#rimLight)" stroke-width="2"/>
                    <!-- Varsity Jacket / Hoodie Shoulders & Back -->
                    <path d="M161 120C142 123 116 135 104 156C91 178 86 226 94 268C97 284 108 292 119 294L123 356L117 440H168L178 358H182L192 440H243L237 356L241 294C252 292 263 284 266 268C274 226 269 178 256 156C244 135 218 123 199 120C188 126 172 126 161 120Z" fill="url(#silBody)" stroke="url(#rimLight)" stroke-width="1.8"/>
                    <!-- Backpack / Portfolio Folder held at back -->
                    <rect x="142" y="256" width="76" height="62" rx="8" fill="#0B1220" stroke="#3B82F6" stroke-opacity="0.35" stroke-width="1.5"/>
                    <path d="M156 274H204M156 288H192M156 302H180" stroke="#60A5FA" stroke-opacity="0.3" stroke-width="2" stroke-linecap="round"/>
                    <!-- Subtle jacket collar crease -->
                    <path d="M156 128C168 139 192 139 204 128" stroke="#93C5FD" stroke-opacity="0.35" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>

            <!-- Scroll Indicator Cue -->
            <div
                id="hero-scroll-cue"
                class="absolute bottom-8 left-1/2 -translate-x-1/2 z-30 flex flex-col items-center gap-2 text-slate-300/90"
            >
                <span class="text-[11px] uppercase tracking-[0.25em] font-semibold">Scroll to Explore</span>
                <div class="w-5 h-8 rounded-full border border-white/30 flex justify-center pt-1.5">
                    <span class="w-1 h-2 rounded-full bg-brand-500 animate-bounce"></span>
                </div>
            </div>

            <!-- Seamless Bottom Fade into #090D16 -->
            <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-midnight via-midnight/85 to-transparent z-20 pointer-events-none"></div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- SECTION 2: ABOUT ME, TIMELINES & 3D INTERACTIVE FOLDERS   -->
    <!-- ========================================================= -->
    <section id="about" class="topo-dark relative z-10 text-white pt-24 pb-28 overflow-hidden">
        <!-- Subtle ambient blue glow -->
        <div class="pointer-events-none absolute top-40 left-1/2 -translate-x-1/2 w-[680px] h-[420px] rounded-full bg-brand-600/10 blur-[130px]"></div>

        <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-14 sm:mb-20 gsap-fade-up">
                <h2 class="font-display text-4xl sm:text-5xl md:text-6xl font-bold tracking-tight text-white">
                    About Me
                </h2>
                <div class="mt-4 mx-auto w-16 h-1 rounded-full bg-gradient-to-r from-brand-600 to-cyan-400"></div>
            </div>

            <!-- 3-Column Intro Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-6 items-center mb-28">
                <!-- Left Column: Greeting + Full Name + View CV CTA -->
                <div class="lg:col-span-4 text-center lg:text-left order-2 lg:order-1 gsap-fade-up">
                    <p class="font-display text-3xl sm:text-4xl font-bold text-brand-500 mb-1">
                        Hi, I'm
                    </p>
                    <h3 class="font-display text-3xl sm:text-4xl xl:text-[2.65rem] font-bold text-white leading-[1.12] tracking-tight">
                        {{ $profile['name'] }}
                    </h3>
                    <p class="mt-4 text-sm font-medium text-blue-300/90 inline-flex items-center gap-2 bg-brand-600/15 border border-brand-500/25 px-3.5 py-1.5 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Data Analyst &amp; UI/UX Designer
                    </p>
                    <div class="mt-7 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                        <button
                            type="button"
                            @click="cvModalOpen = true"
                            class="inline-flex items-center gap-2.5 px-6 py-3 rounded-xl bg-brand-600 hover:bg-brand-500 text-white text-sm font-semibold shadow-lg shadow-brand-600/30 transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            View CV
                        </button>
                        <a
                            href="{{ $profile['featured_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/15 text-slate-200 text-sm font-semibold transition-all duration-300"
                        >
                            DEL-MediCare
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Center Column: Formal Portrait with Interactive Cursor-Reveal Alter-Ego -->
                <div class="lg:col-span-4 flex flex-col items-center order-1 lg:order-2 gsap-fade-up">
                    <div
                        x-data="portraitReveal()"
                        @mousemove="onMove($event)"
                        @mouseenter="onEnter($event)"
                        @mouseleave="onLeave()"
                        @click="toggleMobileReveal($event)"
                        class="relative w-[290px] sm:w-[340px] aspect-[3/4] rounded-3xl overflow-hidden cursor-crosshair select-none group"
                    >
                        <!-- Soft radial backdrop glow -->
                        <div class="absolute inset-0 bg-gradient-to-b from-brand-600/15 via-transparent to-midnight z-0"></div>

                        <!-- Base Formal Portrait -->
                        <img
                            src="{{ asset('images/portfolio/portrait-formal.jpg') }}"
                            alt="{{ $profile['name'] }}"
                            class="relative z-10 w-full h-full object-cover object-top"
                            draggable="false"
                        >

                        <!-- Masked Superhero Alter-Ego Layer (Exact 1:1 Aligned over Formal Portrait) -->
                        <div
                            class="alter-ego-layer absolute inset-0 z-20 pointer-events-none"
                            :style="`--mx: ${x}px; --my: ${y}px; --mr: ${active ? radius : 0}px; opacity: ${active ? 1 : 0};`"
                        >
                            <img
                                src="{{ asset('images/portfolio/portrait-formal.jpg') }}"
                                alt="Alter Ego Base"
                                class="w-full h-full object-cover object-top brightness-90 contrast-125 saturate-150"
                                draggable="false"
                            >
                            <img
                                src="{{ asset('images/portfolio/portrait-alter-ego.svg') }}"
                                alt="Alter Ego Hero Overlay"
                                class="absolute inset-0 w-full h-full object-cover object-top"
                                draggable="false"
                            >
                        </div>

                        <!-- Glowing Cursor Spotlight Ring -->
                        <div
                            x-show="active"
                            x-transition.opacity.duration.200ms
                            class="spotlight-ring absolute z-30 pointer-events-none rounded-full border border-red-400/70 -translate-x-1/2 -translate-y-1/2"
                            :style="`left: ${x}px; top: ${y}px; width: ${radius * 1.65}px; height: ${radius * 1.65}px;`"
                        ></div>

                        <!-- Seamless Bottom Fade into Midnight Background -->
                        <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-midnight via-midnight/75 to-transparent z-30 pointer-events-none"></div>
                    </div>

                    <p class="mt-2 text-xs text-slate-400 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Arahkan kursor ke foto untuk efek alter-ego
                    </p>
                </div>

                <!-- Right Column: Short Bio + Location + View Projects CTA -->
                <div class="lg:col-span-4 text-center lg:text-left order-3 gsap-fade-up">
                    <p class="text-slate-300 text-base sm:text-[1.03rem] leading-relaxed">
                        {{ $profile['bio'] }}
                    </p>
                    <div class="mt-5 flex items-center justify-center lg:justify-start gap-2 text-xs sm:text-sm text-slate-400">
                        <svg class="w-4 h-4 text-brand-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $profile['location'] }}</span>
                    </div>
                    <div class="mt-7 flex justify-center lg:justify-start">
                        <button
                            type="button"
                            @click="jumpToPortfolioTab('projects')"
                            class="inline-flex items-center gap-2.5 px-6 py-3 rounded-xl bg-brand-600 hover:bg-brand-500 text-white text-sm font-semibold shadow-lg shadow-brand-600/30 transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                            </svg>
                            View Projects
                        </button>
                    </div>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- SUB-SECTION: EDUCATION & EXPERIENCE (2 COLUMNS)       -->
            <!-- ===================================================== -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 mb-28">
                <!-- Left Column: Education -->
                <div class="lg:col-span-5 gsap-fade-up">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="font-display text-2xl sm:text-3xl font-bold text-white">Education</h3>
                        <span class="text-xs font-semibold uppercase tracking-widest text-slate-400">Academic</span>
                    </div>

                    <div class="relative pl-10 space-y-8 before:content-[''] before:absolute before:left-[15px] before:top-2 before:bottom-2 before:w-px before:bg-gradient-to-b before:from-brand-500/80 before:via-slate-700 before:to-transparent">
                        @foreach($educations as $index => $edu)
                            <div class="relative group">
                                <!-- Numbered Timeline Node -->
                                <div class="absolute -left-10 top-1 w-8 h-8 rounded-full bg-white text-midnight font-bold text-xs flex items-center justify-center shadow-[0_0_16px_rgba(255,255,255,0.3)] group-hover:bg-brand-500 group-hover:text-white transition-colors duration-300">
                                    {{ $index + 1 }}
                                </div>

                                <div class="p-5 rounded-2xl bg-white/[0.03] border border-white/10 hover:border-brand-500/40 transition-all duration-300">
                                    <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
                                        <div class="flex items-center gap-3">
                                            <!-- IT Del Emblem Badge -->
                                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-800 border border-blue-400/30 flex items-center justify-center font-display font-bold text-xs text-white shrink-0 shadow-md">
                                                ITD
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-base sm:text-lg text-white leading-snug">{{ $edu->organization }}</h4>
                                                <p class="text-xs text-slate-400">{{ $edu->location }}</p>
                                            </div>
                                        </div>
                                        <span class="px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] font-semibold text-blue-300 whitespace-nowrap">
                                            {{ $edu->period }}
                                        </span>
                                    </div>

                                    <p class="font-semibold text-sm sm:text-base text-slate-100">{{ $edu->role }}</p>
                                    <p class="mt-2 text-xs sm:text-sm text-slate-400 leading-relaxed">{{ $edu->description }}</p>

                                    @if(!empty($edu->skills))
                                        <div class="mt-3.5 flex flex-wrap gap-1.5">
                                            @foreach($edu->skills as $skill)
                                                <span class="px-2.5 py-0.5 rounded-md bg-brand-600/15 border border-brand-500/20 text-[11px] font-medium text-blue-200">
                                                    {{ $skill }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Highlight Stats Card under Education -->
                    <div class="mt-8 p-5 rounded-2xl bg-gradient-to-br from-brand-600/15 via-white/[0.03] to-cyan-500/10 border border-white/10">
                        <p class="text-xs uppercase tracking-widest text-blue-300 font-semibold mb-3">Core Focus Areas</p>
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="p-3 rounded-xl bg-midnight/60 border border-white/10">
                                <p class="font-bold text-white">Data Analytics</p>
                                <p class="text-xs text-slate-400 mt-0.5">EDA, BMN Dashboard, Microsoft Fabric</p>
                            </div>
                            <div class="p-3 rounded-xl bg-midnight/60 border border-white/10">
                                <p class="font-bold text-white">UI/UX &amp; Systems</p>
                                <p class="text-xs text-slate-400 mt-0.5">Figma, Laravel Full-Stack, Prototyping</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Experience -->
                <div class="lg:col-span-7 gsap-fade-up">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="font-display text-2xl sm:text-3xl font-bold text-white">Experience</h3>
                        <span class="text-xs font-semibold uppercase tracking-widest text-slate-400">Internship &amp; Organizations</span>
                    </div>

                    <div class="relative pl-10 space-y-6 before:content-[''] before:absolute before:left-[15px] before:top-2 before:bottom-2 before:w-px before:bg-gradient-to-b before:from-brand-500/80 before:via-slate-700 before:to-transparent">
                        @php
                            $expBadges = [
                                0 => ['code' => 'DJKN', 'bg' => 'from-amber-500 to-yellow-700 border-amber-300/30'],
                                1 => ['code' => 'MPM', 'bg' => 'from-cyan-500 to-blue-700 border-cyan-300/30'],
                                2 => ['code' => 'DDC', 'bg' => 'from-rose-500 to-red-700 border-rose-300/30'],
                                3 => ['code' => 'UTBK', 'bg' => 'from-indigo-500 to-violet-700 border-indigo-300/30'],
                            ];
                        @endphp

                        @foreach($experiences as $index => $exp)
                            @php $badge = $expBadges[$index] ?? ['code' => 'EXP', 'bg' => 'from-slate-600 to-slate-800 border-white/20']; @endphp
                            <div class="relative group">
                                <!-- Numbered Timeline Node -->
                                <div class="absolute -left-10 top-1 w-8 h-8 rounded-full bg-white/95 text-midnight font-bold text-xs flex items-center justify-center shadow-[0_0_16px_rgba(255,255,255,0.2)] group-hover:bg-brand-500 group-hover:text-white transition-colors duration-300">
                                    {{ $index + 1 }}
                                </div>

                                <div class="p-5 rounded-2xl bg-white/[0.03] border border-white/10 hover:border-brand-500/40 hover:bg-white/[0.05] transition-all duration-300">
                                    <div class="flex flex-wrap items-start justify-between gap-2 mb-2.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $badge['bg'] }} border flex items-center justify-center font-display font-bold text-[11px] text-white shrink-0 shadow-md">
                                                {{ $badge['code'] }}
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-base text-white leading-snug">{{ $exp->organization }}</h4>
                                                <div class="flex items-center gap-2 text-xs text-slate-400 mt-0.5">
                                                    <span>{{ $exp->type }}</span>
                                                    @if($exp->location)
                                                        <span>&bull;</span>
                                                        <span>{{ $exp->location }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <span class="px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] font-semibold text-blue-300 whitespace-nowrap">
                                            {{ $exp->period }}
                                        </span>
                                    </div>

                                    <p class="font-semibold text-sm sm:text-base text-blue-400">{{ $exp->role }}</p>
                                    <p class="mt-2 text-xs sm:text-sm text-slate-300/90 leading-relaxed">{{ $exp->description }}</p>

                                    @if(!empty($exp->skills))
                                        <div class="mt-3.5 flex flex-wrap gap-1.5">
                                            @foreach($exp->skills as $skill)
                                                <span class="px-2.5 py-0.5 rounded-md bg-white/5 border border-white/10 text-[11px] font-medium text-slate-300">
                                                    {{ $skill }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- SUB-SECTION: 3 INTERACTIVE 3D FOLDER COUNTERS         -->
            <!-- ===================================================== -->
            <div class="pt-6 gsap-fade-up">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 lg:gap-12 max-w-5xl mx-auto pt-12">
                    @php
                        $folders = [
                            [
                                'tab' => 'projects',
                                'label' => 'Projects',
                                'count' => $projects->count(),
                                'previews' => $projects->take(3)->pluck('image_path')->toArray(),
                            ],
                            [
                                'tab' => 'certificates',
                                'label' => 'Certificates',
                                'count' => $certificates->count(),
                                'previews' => $certificates->take(3)->pluck('image_path')->toArray(),
                            ],
                            [
                                'tab' => 'awards',
                                'label' => 'Awards',
                                'count' => $awards->count(),
                                'previews' => $awards->take(3)->pluck('image_path')->toArray(),
                            ],
                        ];
                    @endphp

                    @foreach($folders as $folder)
                        <button
                            type="button"
                            @click="jumpToPortfolioTab('{{ $folder['tab'] }}')"
                            class="folder-card group relative w-full h-[215px] text-left focus:outline-none cursor-pointer"
                        >
                            <!-- Folder Back Plate + Tab -->
                            <div class="absolute inset-x-0 top-5 bottom-0 rounded-2xl bg-gradient-to-b from-[#1E293B] to-[#0F172A] border border-white/10 shadow-xl">
                                <!-- Top Folder Tab Notch -->
                                <div class="absolute -top-4 left-0 w-[44%] h-7 rounded-t-xl bg-[#1E293B] border-t border-l border-r border-white/10"></div>
                            </div>

                            <!-- 3 Fanned Preview Document Cards Inside Folder -->
                            <div class="absolute inset-x-4 top-8 bottom-8 pointer-events-none flex items-center justify-center">
                                @foreach($folder['previews'] as $pIdx => $previewImg)
                                    <div class="folder-paper folder-paper-{{ $pIdx + 1 }} absolute w-[68%] h-[112px] rounded-xl overflow-hidden bg-white border-2 border-white/90 shadow-lg"
                                         style="z-index: {{ $pIdx === 1 ? 15 : 10 }};">
                                        <img
                                            src="{{ asset(ltrim($previewImg, '/')) }}"
                                            alt="{{ $folder['label'] }} preview"
                                            class="w-full h-full object-cover"
                                        >
                                    </div>
                                @endforeach
                            </div>

                            <!-- Folder Front Translucent Glass Flap -->
                            <div class="folder-front absolute inset-x-0 top-12 bottom-0 z-20 rounded-2xl bg-gradient-to-br from-slate-800/85 via-[#0F172A]/90 to-[#090D16]/95 backdrop-blur-md border border-white/15 p-6 flex flex-col justify-end shadow-2xl">
                                <!-- Glossy top highlight edge -->
                                <div class="absolute inset-x-4 top-0 h-px bg-gradient-to-r from-transparent via-white/30 to-transparent"></div>

                                <div class="flex items-end justify-between">
                                    <div>
                                        <span class="block font-display text-4xl font-bold text-white leading-none group-hover:text-brand-500 transition-colors">
                                            {{ $folder['count'] }}
                                        </span>
                                        <span class="block mt-1.5 text-sm font-medium text-slate-300">
                                            {{ $folder['label'] }}
                                        </span>
                                    </div>

                                    <!-- Decorative ooo pill matching reference -->
                                    <div class="px-2.5 py-1 rounded-full bg-white/5 border border-white/15 flex items-center gap-1 group-hover:border-brand-500/50 transition-colors">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300 group-hover:bg-brand-500"></span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 group-hover:bg-blue-400"></span>
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-500 group-hover:bg-cyan-400"></span>
                                    </div>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- SCROLLYTELLING BRIDGE: GIANT "PORTFOLIO" DARK -> LIGHT    -->
    <!-- ========================================================= -->
    <div id="portfolio-transition" class="relative h-[115vh] bg-midnight overflow-x-clip">
        <div id="portfolio-transition-stage" class="sticky top-0 h-screen w-full flex items-center justify-center overflow-hidden topo-dark">
            <h2
                id="giant-portfolio-text"
                class="font-display font-bold uppercase tracking-tight text-white select-none text-[16vw] leading-none will-change-transform"
            >
                PORTFOLIO
            </h2>
            <!-- White/Light wash overlay triggered on scroll end -->
            <div id="light-mode-wash" class="absolute inset-0 bg-[#F8FAFC] opacity-0 pointer-events-none"></div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- SECTION 3: PORTFOLIO (LIGHT MODE + TOPOGRAPHIC CONTOURS)  -->
    <!-- ========================================================= -->
    <section id="portfolio" class="topo-light relative z-10 text-slate-900 pt-16 pb-24">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <!-- Section Header + Floating White Tab Switcher -->
            <div class="flex flex-col items-center mb-12">
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-brand-600 mb-3">
                    Selected Works &amp; Achievements
                </span>

                <div class="inline-flex items-center gap-1.5 sm:gap-2 p-2 rounded-2xl bg-white border border-slate-200/90 shadow-xl shadow-slate-200/70">
                    <button
                        type="button"
                        @click="setPortfolioTab('projects')"
                        :class="portfolioTab === 'projects'
                            ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30'
                            : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'"
                        class="flex items-center gap-2 px-4 sm:px-7 py-2.5 sm:py-3 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-300"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                        </svg>
                        <span>Projects</span>
                        <span class="text-[11px] opacity-80">({{ $projects->count() }})</span>
                    </button>

                    <button
                        type="button"
                        @click="setPortfolioTab('certificates')"
                        :class="portfolioTab === 'certificates'
                            ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30'
                            : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'"
                        class="flex items-center gap-2 px-4 sm:px-7 py-2.5 sm:py-3 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-300"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        <span>Certificates</span>
                        <span class="text-[11px] opacity-80">({{ $certificates->count() }})</span>
                    </button>

                    <button
                        type="button"
                        @click="setPortfolioTab('awards')"
                        :class="portfolioTab === 'awards'
                            ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30'
                            : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'"
                        class="flex items-center gap-2 px-4 sm:px-7 py-2.5 sm:py-3 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-300"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                        <span>Awards</span>
                        <span class="text-[11px] opacity-80">({{ $awards->count() }})</span>
                    </button>
                </div>
            </div>

            <!-- Horizontal Carousel Container with Left/Right Circular Blue Arrows -->
            <div class="relative">
                <!-- Left Arrow Button -->
                <button
                    type="button"
                    @click="scrollCarousel(-1)"
                    aria-label="Slide Left"
                    class="hidden sm:flex items-center justify-center w-11 h-11 rounded-full bg-brand-600 hover:bg-brand-700 text-white shadow-lg shadow-brand-600/35 absolute -left-4 lg:-left-6 top-1/2 -translate-y-1/2 z-20 transition-transform duration-200 hover:scale-105 active:scale-95"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- Right Arrow Button -->
                <button
                    type="button"
                    @click="scrollCarousel(1)"
                    aria-label="Slide Right"
                    class="hidden sm:flex items-center justify-center w-11 h-11 rounded-full bg-brand-600 hover:bg-brand-700 text-white shadow-lg shadow-brand-600/35 absolute -right-4 lg:-right-6 top-1/2 -translate-y-1/2 z-20 transition-transform duration-200 hover:scale-105 active:scale-95"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <!-- TAB 1: PROJECTS CAROUSEL -->
                <div
                    x-show="portfolioTab === 'projects'"
                    x-ref="carouselProjects"
                    x-transition.opacity.duration.300ms
                    class="flex gap-6 overflow-x-auto no-scrollbar snap-x snap-mandatory py-3 px-1 scroll-smooth"
                >
                    @foreach($projects as $project)
                        <article class="snap-start shrink-0 w-[86vw] sm:w-[370px] lg:w-[392px] bg-white rounded-2xl shadow-md hover:shadow-xl hover:shadow-slate-300/60 border border-slate-200/80 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1">
                            <div class="relative h-52 bg-slate-100 overflow-hidden group">
                                <img
                                    src="{{ asset(ltrim($project->image_path, '/')) }}"
                                    alt="{{ $project->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur text-[11px] font-bold text-brand-700 shadow-sm">
                                    {{ $project->category }}
                                </span>
                            </div>

                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="font-display text-xl font-bold text-slate-900">{{ $project->title }}</h3>
                                <p class="mt-2.5 text-sm text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                    {{ $project->summary }}
                                </p>

                                @if(!empty($project->tech_stack))
                                    <div class="mt-4 flex flex-wrap gap-1.5">
                                        @foreach(array_slice($project->tech_stack, 0, 4) as $tech)
                                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="mt-6 flex items-center justify-between gap-3">
                                    <button
                                        type="button"
                                        @click='openDetailModal(@js([
                                            "type" => "Project",
                                            "title" => $project->title,
                                            "subtitle" => $project->category,
                                            "meta" => $project->demo_url ? "Live Production" : "Prototype & Research",
                                            "description" => $project->description,
                                            "image" => asset(ltrim($project->image_path, "/")),
                                            "tags" => $project->tech_stack ?? [],
                                            "primaryUrl" => $project->demo_url,
                                            "primaryLabel" => "Visit Live Website",
                                            "secondaryUrl" => $project->repo_url,
                                            "secondaryLabel" => "GitHub Profile",
                                        ]))'
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-sm transition-colors"
                                    >
                                        <span>Details</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                        </svg>
                                    </button>

                                    @if($project->demo_url)
                                        <a
                                            href="{{ $project->demo_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 hover:text-brand-700"
                                        >
                                            <span>Live App</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- TAB 2: CERTIFICATES CAROUSEL -->
                <div
                    x-show="portfolioTab === 'certificates'"
                    x-ref="carouselCertificates"
                    x-transition.opacity.duration.300ms
                    x-cloak
                    class="flex gap-6 overflow-x-auto no-scrollbar snap-x snap-mandatory py-3 px-1 scroll-smooth"
                >
                    @foreach($certificates as $cert)
                        <article class="snap-start shrink-0 w-[86vw] sm:w-[370px] lg:w-[392px] bg-white rounded-2xl shadow-md hover:shadow-xl hover:shadow-slate-300/60 border border-slate-200/80 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 group">
                            <div class="relative h-60 bg-slate-100 overflow-hidden">
                                <img
                                    src="{{ asset(ltrim($cert->image_path, '/')) }}"
                                    alt="{{ $cert->title }}"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                >
                                <!-- Hover Dark Glass Overlay + View Certificate CTA -->
                                <div class="absolute inset-0 bg-slate-900/55 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center p-4">
                                    <button
                                        type="button"
                                        @click='openDetailModal(@js([
                                            "type" => "Certificate",
                                            "title" => $cert->title,
                                            "subtitle" => $cert->issuer,
                                            "meta" => $cert->issued_date . ($cert->credential_id ? " · ID: " . $cert->credential_id : ""),
                                            "description" => "Diterbitkan oleh " . $cert->issuer . " pada " . $cert->issued_date . "." . ($cert->credential_id ? "\n\nNomor / ID Kredensial: " . $cert->credential_id : ""),
                                            "image" => asset(ltrim($cert->image_path, "/")),
                                            "tags" => [$cert->category],
                                            "primaryUrl" => $cert->credential_url,
                                            "primaryLabel" => "Verify Credential",
                                            "secondaryUrl" => null,
                                            "secondaryLabel" => null,
                                        ]))'
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white text-sm font-semibold shadow-lg transition-transform duration-200 hover:scale-105"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View Certificate
                                    </button>
                                </div>
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-brand-600">{{ $cert->category }}</span>
                                        <span class="text-[11px] font-medium text-slate-400">{{ $cert->issued_date }}</span>
                                    </div>
                                    <h3 class="font-display text-base font-bold text-slate-900 line-clamp-2">{{ $cert->title }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $cert->issuer }}</p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                    <span class="text-[11px] font-mono text-slate-500 truncate max-w-[190px]">
                                        {{ $cert->credential_id ?: 'Verified Document' }}
                                    </span>
                                    <button
                                        type="button"
                                        @click='openDetailModal(@js([
                                            "type" => "Certificate",
                                            "title" => $cert->title,
                                            "subtitle" => $cert->issuer,
                                            "meta" => $cert->issued_date . ($cert->credential_id ? " · ID: " . $cert->credential_id : ""),
                                            "description" => "Diterbitkan oleh " . $cert->issuer . " pada " . $cert->issued_date . "." . ($cert->credential_id ? "\n\nNomor / ID Kredensial: " . $cert->credential_id : ""),
                                            "image" => asset(ltrim($cert->image_path, "/")),
                                            "tags" => [$cert->category],
                                            "primaryUrl" => $cert->credential_url,
                                            "primaryLabel" => "Verify Credential",
                                            "secondaryUrl" => null,
                                            "secondaryLabel" => null,
                                        ]))'
                                        class="text-xs font-semibold text-brand-600 hover:text-brand-700"
                                    >
                                        View Certificate &rarr;
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- TAB 3: AWARDS CAROUSEL -->
                <div
                    x-show="portfolioTab === 'awards'"
                    x-ref="carouselAwards"
                    x-transition.opacity.duration.300ms
                    x-cloak
                    class="flex gap-6 overflow-x-auto no-scrollbar snap-x snap-mandatory py-3 px-1 scroll-smooth"
                >
                    @foreach($awards as $award)
                        <article class="snap-start shrink-0 w-[86vw] sm:w-[370px] lg:w-[392px] bg-white rounded-2xl shadow-md hover:shadow-xl hover:shadow-slate-300/60 border border-slate-200/80 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 group">
                            <div class="relative h-60 bg-slate-100 overflow-hidden">
                                <img
                                    src="{{ asset(ltrim($award->image_path, '/')) }}"
                                    alt="{{ $award->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-amber-50/95 border border-amber-200 text-[11px] font-bold text-amber-800 shadow-sm">
                                    {{ $award->award_date }}
                                </span>

                                <div class="absolute inset-0 bg-slate-900/55 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center p-4">
                                    <button
                                        type="button"
                                        @click='openDetailModal(@js([
                                            "type" => "Award",
                                            "title" => $award->title,
                                            "subtitle" => $award->event_name,
                                            "meta" => $award->organizer . " · " . $award->location . " (" . $award->award_date . ")",
                                            "description" => $award->description,
                                            "image" => asset(ltrim($award->image_path, "/")),
                                            "tags" => array_filter([$award->location, $award->award_date]),
                                            "primaryUrl" => null,
                                            "primaryLabel" => null,
                                            "secondaryUrl" => null,
                                            "secondaryLabel" => null,
                                        ]))'
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white text-sm font-semibold shadow-lg transition-transform duration-200 hover:scale-105"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View Certificate
                                    </button>
                                </div>
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-display text-base font-bold text-slate-900">{{ $award->title }}</h3>
                                    <p class="mt-1 text-xs font-semibold text-brand-600">{{ $award->event_name }}</p>
                                    <p class="mt-1.5 text-xs text-slate-500 line-clamp-2">{{ $award->organizer }}</p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                    <span class="text-xs text-slate-500 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        </svg>
                                        {{ $award->location }}
                                    </span>
                                    <button
                                        type="button"
                                        @click='openDetailModal(@js([
                                            "type" => "Award",
                                            "title" => $award->title,
                                            "subtitle" => $award->event_name,
                                            "meta" => $award->organizer . " · " . $award->location . " (" . $award->award_date . ")",
                                            "description" => $award->description,
                                            "image" => asset(ltrim($award->image_path, "/")),
                                            "tags" => array_filter([$award->location, $award->award_date]),
                                            "primaryUrl" => null,
                                            "primaryLabel" => null,
                                            "secondaryUrl" => null,
                                            "secondaryLabel" => null,
                                        ]))'
                                        class="text-xs font-semibold text-brand-600 hover:text-brand-700"
                                    >
                                        Details &rarr;
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Mobile Slide Controls -->
                <div class="flex sm:hidden items-center justify-center gap-3 mt-5">
                    <button type="button" @click="scrollCarousel(-1)" class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" @click="scrollCarousel(1)" class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PHOTO COLLAGE / GALERI MOMEN (SCATTERED POLAROIDS)    -->
            <!-- ===================================================== -->
            <div id="moments-collage" class="mt-28 sm:mt-36">
                <div class="text-center mb-12">
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-brand-600">Galeri Momen &amp; Dokumentasi</span>
                    <h3 class="mt-2 font-display text-3xl sm:text-4xl font-bold text-slate-900">
                        Milestones Across Campus &amp; National Stages
                    </h3>
                    <p class="mt-2 text-sm text-slate-500 max-w-xl mx-auto">
                        Jejak dokumentasi kompetisi nasional, riset ilmiah, pengembangan produk digital, dan aktivitas kemahasiswaan di Institut Teknologi Del.
                    </p>
                </div>

                <!-- Desktop Scattered Polaroid Spread (Animated with GSAP ScrollTrigger) -->
                @php
                    $collageCoords = [
                        ['x' => -290, 'y' => -115, 'r' => -9],
                        ['x' => -90,  'y' => -145, 'r' => 5],
                        ['x' => 115,  'y' => -130, 'r' => -6],
                        ['x' => 305,  'y' => -95,  'r' => 10],
                        ['x' => -265, 'y' => 110,  'r' => 7],
                        ['x' => -70,  'y' => 135,  'r' => -5],
                        ['x' => 125,  'y' => 120,  'r' => 8],
                        ['x' => 300,  'y' => 115,  'r' => -8],
                    ];
                @endphp

                <!-- Desktop Interactive Scatter Stage -->
                <div class="hidden lg:flex relative h-[540px] items-center justify-center">
                    @foreach($galleryMoments as $idx => $moment)
                        @php $coord = $collageCoords[$idx] ?? ['x' => 0, 'y' => 0, 'r' => 0]; @endphp
                        <figure
                            class="collage-card absolute w-[225px] bg-white p-2.5 pb-4 rounded-2xl shadow-xl shadow-slate-900/10 border border-slate-200/80 cursor-pointer transition-shadow duration-300 hover:shadow-2xl hover:z-40"
                            data-tx="{{ $coord['x'] }}"
                            data-ty="{{ $coord['y'] }}"
                            data-tr="{{ $coord['r'] }}"
                            @click='openDetailModal(@js([
                                "type" => $moment["tag"],
                                "title" => $moment["caption"],
                                "subtitle" => "Dokumentasi Momen · Petra Ignatius Pengayoman Naibaho",
                                "meta" => $moment["tag"],
                                "description" => "Dokumentasi pencapaian dan aktivitas pada " . $moment["caption"] . ".",
                                "image" => asset(ltrim($moment["image"], "/")),
                                "tags" => [$moment["tag"]],
                                "primaryUrl" => null,
                                "primaryLabel" => null,
                                "secondaryUrl" => null,
                                "secondaryLabel" => null,
                            ]))'
                        >
                            <div class="h-36 rounded-xl overflow-hidden bg-slate-100">
                                <img
                                    src="{{ asset(ltrim($moment['image'], '/')) }}"
                                    alt="{{ $moment['caption'] }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>
                            <figcaption class="mt-2.5 px-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-brand-600">{{ $moment['tag'] }}</span>
                                <p class="text-xs font-semibold text-slate-800 truncate">{{ $moment['caption'] }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>

                <!-- Mobile / Tablet Responsive Polaroid Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 lg:hidden">
                    @foreach($galleryMoments as $idx => $moment)
                        <figure
                            class="bg-white p-2 pb-3 rounded-2xl shadow-md border border-slate-200/80 transition-transform duration-300 {{ $idx % 2 === 0 ? '-rotate-1' : 'rotate-1' }} hover:rotate-0"
                            @click='openDetailModal(@js([
                                "type" => $moment["tag"],
                                "title" => $moment["caption"],
                                "subtitle" => "Dokumentasi Momen",
                                "meta" => $moment["tag"],
                                "description" => "Dokumentasi pencapaian dan aktivitas pada " . $moment["caption"] . ".",
                                "image" => asset(ltrim($moment["image"], "/")),
                                "tags" => [$moment["tag"]],
                                "primaryUrl" => null,
                                "primaryLabel" => null,
                                "secondaryUrl" => null,
                                "secondaryLabel" => null,
                            ]))'
                        >
                            <div class="h-28 sm:h-32 rounded-xl overflow-hidden bg-slate-100">
                                <img src="{{ asset(ltrim($moment['image'], '/')) }}" alt="{{ $moment['caption'] }}" class="w-full h-full object-cover">
                            </div>
                            <figcaption class="mt-2 px-1">
                                <p class="text-[11px] font-semibold text-slate-800 truncate">{{ $moment['caption'] }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- SECTION 4: CONTACT, FIND ME & REAL-TIME GUESTBOOK         -->
    <!-- ========================================================= -->
    <section id="contact" class="topo-light relative z-10 text-slate-900 pt-10 pb-24">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- LEFT COLUMN: HUBUNGI FORM + FIND ME CARD -->
                <div class="lg:col-span-5 space-y-8">
                    <!-- Contact Form Card: "Hubungi" -->
                    <div class="bg-white/95 backdrop-blur rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-200/70 border border-slate-200/80">
                        <div class="flex items-start justify-between gap-4 mb-6">
                            <div>
                                <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">Hubungi</h2>
                                <p class="mt-1.5 text-sm text-slate-500">
                                    Ada yang mau didiskusikan? Langsung kirim pesan aja ya..!
                                </p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Flash / AJAX Alert -->
                        <div
                            x-show="contactFeedback.message"
                            x-transition
                            x-cloak
                            :class="contactFeedback.type === 'success'
                                ? 'bg-emerald-50 border-emerald-200 text-emerald-800'
                                : 'bg-rose-50 border-rose-200 text-rose-800'"
                            class="mb-5 p-3.5 rounded-xl border text-xs sm:text-sm font-medium flex items-center gap-2.5"
                        >
                            <svg x-show="contactFeedback.type === 'success'" class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-text="contactFeedback.message"></span>
                        </div>

                        <form @submit.prevent="submitContact()" class="space-y-4">
                            <div class="relative">
                                <span class="absolute left-3.5 top-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </span>
                                <input
                                    type="text"
                                    x-model="contactForm.name"
                                    required
                                    placeholder="Nama Anda"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-600 transition"
                                >
                            </div>

                            <div class="relative">
                                <span class="absolute left-3.5 top-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </span>
                                <input
                                    type="email"
                                    x-model="contactForm.email"
                                    required
                                    placeholder="Email Anda"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-600 transition"
                                >
                            </div>

                            <div class="relative">
                                <span class="absolute left-3.5 top-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                </span>
                                <textarea
                                    rows="4"
                                    x-model="contactForm.message"
                                    required
                                    placeholder="Pesan Anda"
                                    class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-600 transition resize-none"
                                ></textarea>
                            </div>

                            <button
                                type="submit"
                                :disabled="contactSubmitting"
                                class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-brand-600 to-blue-500 hover:from-brand-700 hover:to-brand-600 disabled:opacity-60 text-white text-sm font-semibold shadow-lg shadow-brand-600/25 flex items-center justify-center gap-2 transition-all duration-200 hover:-translate-y-0.5"
                            >
                                <svg x-show="!contactSubmitting" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                <svg x-show="contactSubmitting" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span x-text="contactSubmitting ? 'Mengirim...' : 'Kirim Pesan'"></span>
                            </button>
                        </form>
                    </div>

                    <!-- Social Links Card: "Find Me" + Portrait -->
                    <div class="bg-white/95 backdrop-blur rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-200/70 border border-slate-200/80">
                        <h3 class="font-display text-xl font-bold text-slate-900 mb-5">Find Me</h3>

                        <div class="space-y-3">
                            <!-- LinkedIn -->
                            <a href="{{ $profile['linkedin_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 hover:bg-blue-50/70 border border-slate-100 hover:border-blue-200 transition group">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-[#0A66C2] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-sm">
                                        in
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900 truncate">Let's Connect</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $profile['linkedin_name'] }}</p>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-brand-600 shrink-0 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>

                            <!-- Instagram -->
                            <a href="{{ $profile['instagram_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 hover:bg-pink-50/70 border border-slate-100 hover:border-pink-200 transition group">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 via-pink-500 to-purple-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="2" y="2" width="20" height="20" rx="5"/>
                                            <circle cx="12" cy="12" r="4"/>
                                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900">Instagram</p>
                                        <p class="text-xs text-slate-500">{{ $profile['instagram_handle'] }}</p>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-pink-600 shrink-0 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>

                            <!-- GitHub -->
                            <a href="{{ $profile['github_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 hover:bg-slate-100 border border-slate-100 hover:border-slate-300 transition group">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900">GitHub</p>
                                        <p class="text-xs text-slate-500">{{ $profile['github_handle'] }}</p>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-900 shrink-0 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>

                            <!-- Email -->
                            <a href="mailto:{{ $profile['email'] }}"
                               class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 hover:bg-blue-50/70 border border-slate-100 hover:border-blue-200 transition group">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-brand-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900">Email</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $profile['email'] }}</p>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-brand-600 shrink-0 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>

                            <!-- WhatsApp -->
                            <a href="{{ $profile['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 hover:bg-emerald-50/70 border border-slate-100 hover:border-emerald-200 transition group">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900">WhatsApp</p>
                                        <p class="text-xs text-slate-500">{{ $profile['phone'] }}</p>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-600 shrink-0 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>

                        <!-- Portrait Card below Find Me links (matching reference) -->
                        <div class="mt-6 relative rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/80 aspect-[4/4.3]">
                            <img
                                src="{{ asset('images/portfolio/petra-beach-portrait.jpg') }}"
                                alt="{{ $profile['name'] }} Portrait"
                                class="w-full h-full object-cover object-top"
                            >
                            <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-slate-900/85 via-slate-900/40 to-transparent text-white">
                                <p class="font-display font-bold text-sm">{{ $profile['short_name'] }}</p>
                                <p class="text-[11px] text-blue-200">{{ $profile['location'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: TULIS KOMENTAR + DAFTAR KOMENTAR REAL-TIME -->
                <div class="lg:col-span-7 space-y-8">
                    <!-- Write Comment Card -->
                    <div class="bg-white/95 backdrop-blur rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-200/70 border border-slate-200/80">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-display text-2xl font-bold text-slate-900">Tulis Komentar</h2>
                                <p class="text-xs text-slate-500">Tinggalkan jejak, kesan, atau masukan langsung di buku tamu!</p>
                            </div>
                        </div>

                        <!-- AJAX Feedback Alert -->
                        <div
                            x-show="commentFeedback.message"
                            x-transition
                            x-cloak
                            :class="commentFeedback.type === 'success'
                                ? 'bg-emerald-50 border-emerald-200 text-emerald-800'
                                : 'bg-rose-50 border-rose-200 text-rose-800'"
                            class="mb-5 p-3.5 rounded-xl border text-xs sm:text-sm font-medium flex items-center gap-2.5"
                        >
                            <svg x-show="commentFeedback.type === 'success'" class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-text="commentFeedback.message"></span>
                        </div>

                        <form @submit.prevent="submitComment()" class="space-y-5">
                            <div>
                                <label for="comment-name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama</label>
                                <input
                                    id="comment-name"
                                    type="text"
                                    x-model="commentForm.name"
                                    required
                                    placeholder="Masukkan nama kamu"
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-600 transition"
                                >
                            </div>

                            <div>
                                <label for="comment-body" class="block text-xs font-bold text-slate-700 mb-1.5">Komentar</label>
                                <textarea
                                    id="comment-body"
                                    rows="4"
                                    x-model="commentForm.body"
                                    required
                                    placeholder="Tulis komentar kamu di sini..."
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-600 transition resize-none"
                                ></textarea>
                            </div>

                            <!-- Optional Profile Photo Upload with Live Preview -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Foto Profil <span class="font-normal text-slate-400">(optional)</span>
                                </label>
                                <div class="rounded-2xl border-2 border-dashed border-slate-200 hover:border-brand-400 bg-slate-50/70 p-4 transition">
                                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                                        <template x-if="avatarPreview">
                                            <div class="relative shrink-0">
                                                <img :src="avatarPreview" alt="Preview Avatar" class="w-14 h-14 rounded-full object-cover border-2 border-brand-500 shadow">
                                                <button
                                                    type="button"
                                                    @click="clearAvatar()"
                                                    class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-rose-500 text-white text-xs flex items-center justify-center shadow hover:bg-rose-600"
                                                    title="Hapus foto"
                                                >&times;</button>
                                            </div>
                                        </template>

                                        <div class="text-center">
                                            <label class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 hover:border-brand-400 text-xs sm:text-sm font-semibold text-slate-700 cursor-pointer shadow-sm transition">
                                                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                <span x-text="avatarFileName ? avatarFileName : 'Choose Profile Photo'"></span>
                                                <input
                                                    x-ref="avatarInput"
                                                    type="file"
                                                    accept="image/png,image/jpeg,image/webp,image/gif"
                                                    @change="onAvatarSelected($event)"
                                                    class="hidden"
                                                >
                                            </label>
                                            <p class="mt-1.5 text-[11px] text-slate-400">Max file size: 5MB (JPG, PNG, WEBP)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button
                                type="submit"
                                :disabled="commentSubmitting"
                                class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-brand-600 to-blue-500 hover:from-brand-700 hover:to-brand-600 disabled:opacity-60 text-white text-sm font-semibold shadow-lg shadow-brand-600/25 flex items-center justify-center gap-2 transition-all duration-200 hover:-translate-y-0.5"
                            >
                                <svg x-show="!commentSubmitting" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                <svg x-show="commentSubmitting" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span x-text="commentSubmitting ? 'Mengirim Komentar...' : 'Kirim Komentar'"></span>
                            </button>
                        </form>
                    </div>

                    <!-- Comments List Card -->
                    <div class="bg-white/95 backdrop-blur rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-200/70 border border-slate-200/80">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                                </svg>
                                <h3 class="font-display text-xl font-bold text-slate-900">
                                    Komentar (<span x-text="comments.length"></span>)
                                </h3>
                            </div>
                            <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">
                                Live Guestbook
                            </span>
                        </div>

                        <div class="space-y-4 max-h-[520px] overflow-y-auto thin-scroll-light pr-1">
                            <template x-if="comments.length === 0">
                                <p class="text-center text-sm text-slate-400 py-8">
                                    Belum ada komentar. Jadilah pengunjung pertama yang meninggalkan jejak!
                                </p>
                            </template>

                            <template x-for="comment in comments" :key="comment.id">
                                <div class="p-4 rounded-2xl bg-slate-50/90 hover:bg-slate-50 border border-slate-100 transition flex items-start gap-3.5">
                                    <!-- Avatar Image or Gradient Initials -->
                                    <template x-if="comment.avatar_url">
                                        <img
                                            :src="comment.avatar_url"
                                            :alt="comment.name"
                                            class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0 shadow-sm"
                                        >
                                    </template>
                                    <template x-if="!comment.avatar_url">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-600 to-cyan-500 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm"
                                            x-text="comment.initials"
                                        ></div>
                                    </template>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <h4 class="font-bold text-sm text-slate-900 truncate" x-text="comment.name"></h4>
                                            <time class="text-[11px] font-medium text-slate-400 shrink-0" x-text="comment.formatted_date"></time>
                                        </div>
                                        <p class="mt-1 text-sm text-slate-600 leading-relaxed break-words whitespace-pre-line" x-text="comment.body"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- FOOTER                                                    -->
    <!-- ========================================================= -->
    <footer class="topo-light border-t border-slate-200/80 py-8 text-center text-slate-500">
        <div class="max-w-7xl mx-auto px-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm">
            <p>&copy; {{ date('Y') }} <span class="font-semibold text-slate-800">{{ $profile['name'] }}</span>. All rights reserved.</p>
            <button
                type="button"
                @click="scrollToSection('home')"
                class="inline-flex items-center gap-1.5 text-brand-600 hover:text-brand-700 font-semibold"
            >
                <span>Back to Top</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                </svg>
            </button>
        </div>
    </footer>

    <!-- ========================================================= -->
    <!-- MODAL 1: PORTFOLIO ITEM DETAIL (PROJECT / CERT / AWARD)   -->
    <!-- ========================================================= -->
    <div
        x-show="detailModal.open"
        x-cloak
        @keydown.escape.window="detailModal.open = false"
        class="fixed inset-0 z-[70] flex items-center justify-center p-4 sm:p-6"
    >
        <!-- Backdrop -->
        <div
            x-show="detailModal.open"
            x-transition.opacity.duration.250ms
            @click="detailModal.open = false"
            class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm"
        ></div>

        <!-- Dialog Panel -->
        <div
            x-show="detailModal.open"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative z-10 w-full max-w-3xl max-h-[90vh] bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col text-slate-900"
        >
            <!-- Close Button -->
            <button
                type="button"
                @click="detailModal.open = false"
                class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-slate-900/70 hover:bg-slate-900 text-white flex items-center justify-center backdrop-blur transition"
                aria-label="Close modal"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <div class="overflow-y-auto thin-scroll-light">
                <!-- Preview Image Banner -->
                <div class="bg-slate-100 max-h-[380px] flex items-center justify-center overflow-hidden border-b border-slate-100">
                    <img
                        :src="detailModal.item.image"
                        :alt="detailModal.item.title"
                        class="w-full h-full max-h-[380px] object-contain"
                    >
                </div>

                <!-- Body Content -->
                <div class="p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-bold uppercase tracking-wider" x-text="detailModal.item.type"></span>
                        <span class="text-xs font-medium text-slate-500" x-text="detailModal.item.meta"></span>
                    </div>

                    <h3 class="font-display text-2xl sm:text-3xl font-bold text-slate-900" x-text="detailModal.item.title"></h3>
                    <p class="mt-1 text-sm font-semibold text-brand-600" x-text="detailModal.item.subtitle"></p>

                    <p class="mt-5 text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line" x-text="detailModal.item.description"></p>

                    <template x-if="detailModal.item.tags && detailModal.item.tags.length">
                        <div class="mt-6 flex flex-wrap gap-2">
                            <template x-for="tag in detailModal.item.tags" :key="tag">
                                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold" x-text="tag"></span>
                            </template>
                        </div>
                    </template>

                    <div class="mt-8 pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap gap-3">
                            <template x-if="detailModal.item.primaryUrl">
                                <a
                                    :href="detailModal.item.primaryUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-md shadow-brand-600/25 transition"
                                >
                                    <span x-text="detailModal.item.primaryLabel || 'Open Link'"></span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                            </template>
                            <template x-if="detailModal.item.secondaryUrl">
                                <a
                                    :href="detailModal.item.secondaryUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-semibold transition"
                                >
                                    <span x-text="detailModal.item.secondaryLabel || 'Repository'"></span>
                                </a>
                            </template>
                        </div>

                        <button
                            type="button"
                            @click="detailModal.open = false"
                            class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-sm font-semibold transition"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- MODAL 2: INTERACTIVE CV PREVIEW & PRINT MODAL             -->
    <!-- ========================================================= -->
    <div
        x-show="cvModalOpen"
        x-cloak
        @keydown.escape.window="cvModalOpen = false"
        class="fixed inset-0 z-[70] flex items-center justify-center p-4 sm:p-6"
    >
        <div x-show="cvModalOpen" x-transition.opacity @click="cvModalOpen = false" class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm"></div>

        <div
            x-show="cvModalOpen"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="relative z-10 w-full max-w-3xl max-h-[90vh] bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col text-slate-900"
        >
            <div class="px-6 py-4 bg-midnight text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-500"></span>
                    <span class="font-display font-bold text-sm tracking-wide">Curriculum Vitae — {{ $profile['short_name'] }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        onclick="window.print()"
                        class="px-3.5 py-1.5 rounded-lg bg-brand-600 hover:bg-brand-500 text-white text-xs font-semibold transition"
                    >
                        Print / Save PDF
                    </button>
                    <button
                        type="button"
                        @click="cvModalOpen = false"
                        class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center text-white"
                    >&times;</button>
                </div>
            </div>

            <div id="cv-printable" class="p-6 sm:p-8 overflow-y-auto thin-scroll-light space-y-6">
                <div class="border-b border-slate-200 pb-5">
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">{{ $profile['name'] }}</h2>
                    <p class="text-sm font-semibold text-brand-600 mt-1">{{ $profile['headline'] }}</p>
                    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600">
                        <span>{{ $profile['location'] }}</span>
                        <span>&bull; {{ $profile['email'] }}</span>
                        <span>&bull; {{ $profile['phone'] }}</span>
                        <span>&bull; {{ $profile['featured_url'] }}</span>
                    </div>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ $profile['bio'] }}</p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-widest text-brand-600 mb-3">Pendidikan</h3>
                    @foreach($educations as $edu)
                        <div class="flex justify-between gap-2 text-sm">
                            <div>
                                <p class="font-bold text-slate-900">{{ $edu->organization }}</p>
                                <p class="text-slate-600">{{ $edu->role }} — {{ $edu->location }}</p>
                            </div>
                            <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">{{ $edu->period }}</span>
                        </div>
                    @endforeach
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-widest text-brand-600 mb-3">Pengalaman Kerja &amp; Organisasi</h3>
                    <div class="space-y-3.5">
                        @foreach($experiences as $exp)
                            <div class="text-sm">
                                <div class="flex justify-between gap-2">
                                    <p class="font-bold text-slate-900">{{ $exp->role }} — <span class="font-semibold text-slate-700">{{ $exp->organization }}</span></p>
                                    <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">{{ $exp->period }}</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $exp->description }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2 border-t border-slate-200">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-widest text-brand-600 mb-2.5">Penghargaan Utama ({{ $awards->count() }})</h3>
                        <ul class="space-y-1.5 text-xs text-slate-700 list-disc pl-4">
                            @foreach($awards as $award)
                                <li><span class="font-semibold">{{ $award->title }}</span> — {{ $award->event_name }} ({{ $award->award_date }})</li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-widest text-brand-600 mb-2.5">Sertifikasi &amp; Publikasi ({{ $certificates->count() }})</h3>
                        <ul class="space-y-1.5 text-xs text-slate-700 list-disc pl-4">
                            @foreach($certificates as $cert)
                                <li><span class="font-semibold">{{ $cert->title }}</span> — {{ $cert->issuer }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- ALPINE.JS STATE + GSAP SCROLLTRIGGER ENGINE               -->
    <!-- ========================================================= -->
    <script>
        function portraitReveal() {
            return {
                x: 160,
                y: 150,
                radius: 122,
                active: false,
                onMove(e) {
                    const rect = e.currentTarget.getBoundingClientRect();
                    this.x = e.clientX - rect.left;
                    this.y = e.clientY - rect.top;
                    this.active = true;
                },
                onEnter(e) {
                    this.onMove(e);
                },
                onLeave() {
                    this.active = false;
                },
                toggleMobileReveal(e) {
                    if (window.matchMedia('(hover: none)').matches) {
                        const rect = e.currentTarget.getBoundingClientRect();
                        this.x = e.clientX - rect.left;
                        this.y = e.clientY - rect.top;
                        this.active = !this.active;
                    }
                }
            };
        }

        function portfolioApp() {
            const initialComments = @js($comments->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'body' => $c->body,
                'avatar_url' => $c->avatar_url,
                'initials' => $c->initials,
                'formatted_date' => $c->created_at->format('M d, Y'),
            ])->values());

            return {
                navItems: [
                    { id: 'home', label: 'Home' },
                    { id: 'about', label: 'About' },
                    { id: 'portfolio', label: 'Portfolio' },
                    { id: 'contact', label: 'Contact' },
                ],
                activeSection: 'home',
                isLightMode: false,
                pillLeft: 6,
                pillWidth: 74,

                portfolioTab: 'projects',
                cvModalOpen: false,
                detailModal: {
                    open: false,
                    item: {}
                },

                // Contact Form State
                contactForm: { name: '', email: '', message: '' },
                contactSubmitting: false,
                contactFeedback: { type: '', message: '' },

                // Guestbook Comments State
                comments: initialComments,
                commentForm: { name: '', body: '' },
                avatarFile: null,
                avatarPreview: null,
                avatarFileName: '',
                commentSubmitting: false,
                commentFeedback: { type: '', message: '' },

                init() {
                    const boot = () => {
                        this.updatePill();
                        this.initScrollAnimations();
                        if (typeof ScrollTrigger !== 'undefined') {
                            ScrollTrigger.refresh();
                            setTimeout(() => {
                                this.updatePill();
                                ScrollTrigger.refresh();
                            }, 450);
                        }
                    };

                    this.$nextTick(() => {
                        this.updatePill();
                        if (document.readyState === 'complete') {
                            boot();
                        } else {
                            window.addEventListener('load', boot, { once: true });
                        }
                        if (document.fonts && document.fonts.ready) {
                            document.fonts.ready.then(() => this.updatePill());
                        }
                        window.addEventListener('resize', () => {
                            this.updatePill();
                            if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
                        });
                    });
                },

                updatePill() {
                    const nav = this.$refs.navContainer;
                    if (!nav) return;
                    const activeEl = nav.querySelector(`[data-nav-id="${this.activeSection}"]`);
                    if (activeEl) {
                        this.pillLeft = activeEl.offsetLeft;
                        this.pillWidth = activeEl.offsetWidth;
                    }
                },

                setActiveSection(id) {
                    if (this.activeSection !== id) {
                        this.activeSection = id;
                        this.$nextTick(() => this.updatePill());
                    }
                },

                scrollToSection(id) {
                    const target = document.getElementById(id);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                },

                setPortfolioTab(tab) {
                    this.portfolioTab = tab;
                    this.$nextTick(() => {
                        const track = this.getActiveCarousel();
                        if (track) track.scrollTo({ left: 0, behavior: 'smooth' });
                    });
                },

                jumpToPortfolioTab(tab) {
                    this.setPortfolioTab(tab);
                    this.scrollToSection('portfolio');
                },

                getActiveCarousel() {
                    if (this.portfolioTab === 'projects') return this.$refs.carouselProjects;
                    if (this.portfolioTab === 'certificates') return this.$refs.carouselCertificates;
                    return this.$refs.carouselAwards;
                },

                scrollCarousel(direction) {
                    const track = this.getActiveCarousel();
                    if (!track) return;
                    const delta = Math.min(track.clientWidth * 0.85, 420);
                    track.scrollBy({ left: direction * delta, behavior: 'smooth' });
                },

                openDetailModal(item) {
                    this.detailModal.item = item;
                    this.detailModal.open = true;
                },

                onAvatarSelected(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    if (file.size > 5 * 1024 * 1024) {
                        this.commentFeedback = { type: 'error', message: 'Ukuran foto melebihi batas maksimal 5MB.' };
                        this.clearAvatar();
                        return;
                    }
                    this.avatarFile = file;
                    this.avatarFileName = file.name.length > 26 ? file.name.slice(0, 23) + '...' : file.name;
                    const reader = new FileReader();
                    reader.onload = (e) => { this.avatarPreview = e.target.result; };
                    reader.readAsDataURL(file);
                },

                clearAvatar() {
                    this.avatarFile = null;
                    this.avatarPreview = null;
                    this.avatarFileName = '';
                    if (this.$refs.avatarInput) this.$refs.avatarInput.value = '';
                },

                async submitContact() {
                    this.contactSubmitting = true;
                    this.contactFeedback = { type: '', message: '' };

                    try {
                        const res = await fetch('{{ route("portfolio.contact.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify(this.contactForm),
                        });

                        const data = await res.json();
                        if (!res.ok) {
                            const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal mengirim pesan.');
                            throw new Error(firstErr);
                        }

                        this.contactFeedback = { type: 'success', message: data.message };
                        this.contactForm = { name: '', email: '', message: '' };
                    } catch (err) {
                        this.contactFeedback = { type: 'error', message: err.message || 'Terjadi kesalahan jaringan.' };
                    } finally {
                        this.contactSubmitting = false;
                    }
                },

                async submitComment() {
                    this.commentSubmitting = true;
                    this.commentFeedback = { type: '', message: '' };

                    try {
                        const formData = new FormData();
                        formData.append('name', this.commentForm.name);
                        formData.append('body', this.commentForm.body);
                        if (this.avatarFile) {
                            formData.append('avatar', this.avatarFile);
                        }

                        const res = await fetch('{{ route("portfolio.comments.store") }}', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: formData,
                        });

                        const data = await res.json();
                        if (!res.ok) {
                            const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal mengirim komentar.');
                            throw new Error(firstErr);
                        }

                        this.comments.unshift(data.comment);
                        this.commentFeedback = { type: 'success', message: data.message };
                        this.commentForm = { name: '', body: '' };
                        this.clearAvatar();
                    } catch (err) {
                        this.commentFeedback = { type: 'error', message: err.message || 'Terjadi kesalahan saat menyimpan komentar.' };
                    } finally {
                        this.commentSubmitting = false;
                    }
                },

                initScrollAnimations() {
                    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
                    gsap.registerPlugin(ScrollTrigger);

                    // Prevent duplicate ScrollTriggers on re-init
                    ScrollTrigger.getAll().forEach(t => t.kill());

                    // 1. Hero Parallax + WELCOME TO MY PORTFOLIO Zoom-Out / Rise
                    const heroTl = gsap.timeline({
                        scrollTrigger: {
                            trigger: '#home',
                            start: 'top top',
                            end: 'bottom top',
                            scrub: 0.7,
                        }
                    });

                    heroTl
                        .fromTo('#hero-title-wrap', { y: 40, scale: 0.92, opacity: 0.92 }, { y: -55, scale: 1.12, opacity: 1, ease: 'none' }, 0)
                        .to('#hero-bg', { scale: 1.18, y: -45, ease: 'none' }, 0)
                        .to('#hero-silhouette', { y: 38, scale: 1.07, ease: 'none' }, 0)
                        .to('#hero-scroll-cue', { opacity: 0, y: 18, ease: 'none' }, 0);

                    // 2. Smooth entrance reveals inside About Me (never traps elements invisible)
                    gsap.utils.toArray('.gsap-fade-up').forEach((el) => {
                        const rect = el.getBoundingClientRect();
                        if (rect.top < window.innerHeight * 0.95) {
                            gsap.set(el, { y: 0, opacity: 1 });
                            return;
                        }
                        gsap.fromTo(el,
                            { y: 28, opacity: 0 },
                            {
                                y: 0,
                                opacity: 1,
                                duration: 0.75,
                                ease: 'power3.out',
                                immediateRender: false,
                                scrollTrigger: {
                                    trigger: el,
                                    start: 'top 92%',
                                    once: true,
                                }
                            }
                        );
                    });

                    // 3. Dramatic Giant "PORTFOLIO" Zoom + Dark-to-Light Theme Transition
                    const transTl = gsap.timeline({
                        scrollTrigger: {
                            trigger: '#portfolio-transition',
                            start: 'top bottom',
                            end: 'bottom bottom',
                            scrub: 0.8,
                        }
                    });

                    transTl
                        .fromTo('#giant-portfolio-text', { scale: 0.78, opacity: 0.35 }, { scale: 2.35, opacity: 1, ease: 'power1.in' }, 0)
                        .to('#light-mode-wash', { opacity: 1, ease: 'power2.in' }, 0.55);

                    // 4. Scattered Photo Collage Spread Animation (Desktop)
                    const collageCards = gsap.utils.toArray('.collage-card');
                    if (collageCards.length) {
                        collageCards.forEach((card, i) => {
                            const tx = parseFloat(card.dataset.tx || 0);
                            const ty = parseFloat(card.dataset.ty || 0);
                            const tr = parseFloat(card.dataset.tr || 0);

                            gsap.fromTo(card,
                                { x: 0, y: 24, rotation: (i % 2 === 0 ? -3 : 3), scale: 0.78, opacity: 0.4 },
                                {
                                    x: tx,
                                    y: ty,
                                    rotation: tr,
                                    scale: 1,
                                    opacity: 1,
                                    ease: 'power2.out',
                                    scrollTrigger: {
                                        trigger: '#moments-collage',
                                        start: 'top 85%',
                                        end: 'center 52%',
                                        scrub: 1,
                                    }
                                }
                            );
                        });
                    }

                    // 5. Active Navigation Pill & Light/Dark Navbar Mode Tracking
                    ['home', 'about', 'portfolio', 'contact'].forEach((sectionId) => {
                        ScrollTrigger.create({
                            trigger: `#${sectionId}`,
                            start: 'top 45%',
                            end: 'bottom 45%',
                            onEnter: () => this.setActiveSection(sectionId),
                            onEnterBack: () => this.setActiveSection(sectionId),
                        });
                    });

                    ScrollTrigger.create({
                        trigger: '#portfolio',
                        start: 'top 35%',
                        endTrigger: '#contact',
                        end: 'bottom top',
                        onEnter: () => { this.isLightMode = true; },
                        onLeaveBack: () => { this.isLightMode = false; },
                    });
                }
            };
        }
    </script>
</body>
</html>
