<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $profile['name'] }} — Portofolio</title>
    <meta name="description" content="{{ $profile['bio'] }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <!-- Vite Compiled Assets (Tailwind v4) with Tailwind CDN fallback only when manifest is absent -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Tailwind CSS CDN Fallback -->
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
    @endif

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        html,
        body {
            overflow-x: hidden;
            max-width: 100%;
        }

        body {
            background-color: #050814;
            color: #F8FAFC;
        }

        /* Topographic Contour Lines — Translucent Dark Section over Cosmic Starfield */
        .topo-dark {
            background-color: rgba(5, 8, 20, 0.52);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='600' viewBox='0 0 600 600'%3E%3Cg fill='none' stroke='%2394A3B8' stroke-opacity='0.08' stroke-width='1.1'%3E%3Cpath d='M-50 110 C 40 60, 140 160, 240 110 S 430 40, 540 100 S 660 150, 700 110'/%3E%3Cpath d='M-50 175 C 60 115, 165 225, 285 160 S 460 100, 565 165 S 660 210, 700 170'/%3E%3Cpath d='M-50 250 C 75 190, 180 305, 310 235 S 485 170, 585 240 S 660 290, 700 245'/%3E%3Cpath d='M-50 335 C 90 275, 210 385, 335 315 S 510 250, 610 325 S 660 365, 700 325'/%3E%3Cpath d='M-50 420 C 80 375, 195 470, 320 405 S 490 345, 590 415 S 660 455, 700 415'/%3E%3Cpath d='M-50 510 C 70 460, 185 555, 315 495 S 495 435, 595 505 S 660 545, 700 505'/%3E%3Cellipse cx='145' cy='155' rx='72' ry='42' transform='rotate(-14 145 155)'/%3E%3Cellipse cx='145' cy='155' rx='42' ry='22' transform='rotate(-14 145 155)'/%3E%3Cellipse cx='465' cy='435' rx='92' ry='54' transform='rotate(18 465 435)'/%3E%3Cellipse cx='465' cy='435' rx='54' ry='30' transform='rotate(18 465 435)'/%3E%3Cellipse cx='485' cy='140' rx='66' ry='34' transform='rotate(12 485 140)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 580px 580px;
        }

        /* Animated Audio Equalizer Bars */
        @keyframes eqBounce {
            0%, 100% { transform: scaleY(0.28); }
            50% { transform: scaleY(1); }
        }
        .eq-bar { transform-origin: bottom center; animation: eqBounce 0.72s ease-in-out infinite; }
        .eq-bar-2 { animation-delay: 0.18s; }
        .eq-bar-3 { animation-delay: 0.36s; }

        /* Topographic Contour Lines — Light Section */
        .topo-light {
            background-color: #F8FAFC;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='600' viewBox='0 0 600 600'%3E%3Cg fill='none' stroke='%2364748B' stroke-opacity='0.1' stroke-width='1.1'%3E%3Cpath d='M-50 110 C 40 60, 140 160, 240 110 S 430 40, 540 100 S 660 150, 700 110'/%3E%3Cpath d='M-50 175 C 60 115, 165 225, 285 160 S 460 100, 565 165 S 660 210, 700 170'/%3E%3Cpath d='M-50 250 C 75 190, 180 305, 310 235 S 485 170, 585 240 S 660 290, 700 245'/%3E%3Cpath d='M-50 335 C 90 275, 210 385, 335 315 S 510 250, 610 325 S 660 365, 700 325'/%3E%3Cpath d='M-50 420 C 80 375, 195 470, 320 405 S 490 345, 590 415 S 660 455, 700 415'/%3E%3Cpath d='M-50 510 C 70 460, 185 555, 315 495 S 495 435, 595 505 S 660 545, 700 505'/%3E%3Cellipse cx='145' cy='155' rx='72' ry='42' transform='rotate(-14 145 155)'/%3E%3Cellipse cx='145' cy='155' rx='42' ry='22' transform='rotate(-14 145 155)'/%3E%3Cellipse cx='465' cy='435' rx='92' ry='54' transform='rotate(18 465 435)'/%3E%3Cellipse cx='465' cy='435' rx='54' ry='30' transform='rotate(18 465 435)'/%3E%3Cellipse cx='485' cy='140' rx='66' ry='34' transform='rotate(12 485 140)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 580px 580px;
        }

        /* Subtle Professional Scroll-Reveal (IntersectionObserver) */
        .reveal-up {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .reveal-ready .reveal-up:not(.is-visible) {
            opacity: 0;
            transform: translateY(20px);
        }
        .reveal-ready .reveal-up.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal-ready .reveal-up:not(.is-visible) {
                opacity: 1;
                transform: none;
            }
            .reveal-up {
                transition: none;
            }
        }

        /* Custom subtle scrollbars */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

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
    class="font-sans antialiased selection:bg-brand-600 selection:text-white overflow-x-hidden"
>

    <!-- ========================================================= -->
    <!-- FIXED COSMIC STARFIELD + SHOOTING STARS CANVAS (z-0)      -->
    <!-- ========================================================= -->
    <canvas
        id="cosmic-bg"
        aria-hidden="true"
        class="fixed inset-0 w-full h-full z-0 pointer-events-none"
    ></canvas>

    <!-- ========================================================= -->
    <!-- COSMIC LIGHTNING INTRO PRELOADER (~2.6s, SKIPPABLE)       -->
    <!-- ========================================================= -->
    <div
        id="cosmic-preloader"
        class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-gradient-to-b from-[#050814] via-[#070E21] to-[#0B1124] transition-all duration-500 ease-out select-none overflow-hidden"
    >
        <!-- Branching Electric-Blue Lightning & Stardust Canvas -->
        <canvas
            id="lightning-canvas"
            aria-hidden="true"
            class="absolute inset-0 w-full h-full pointer-events-none"
        ></canvas>

        <!-- Centered Intro Title & Loading Progress Bar -->
        <div class="relative z-10 text-center px-6 max-w-2xl mx-auto">
            <h2 class="font-display font-bold tracking-tight text-white text-3xl sm:text-5xl md:text-[3.4rem] leading-[1.12] drop-shadow-[0_6px_28px_rgba(59,130,246,0.45)]">
                Welcome To My<br>
                <span class="text-[#3b82f6] drop-shadow-[0_0_24px_rgba(59,130,246,0.7)]">Portofolio</span>
                <span class="text-white"> Website</span>
            </h2>

            <div class="mt-8 w-64 sm:w-80 mx-auto">
                <div class="flex items-center justify-between text-xs sm:text-sm font-medium text-slate-300 mb-2">
                    <span class="tracking-wide">Loading</span>
                    <span id="preloader-pct" class="font-mono font-bold text-blue-300">0%</span>
                </div>
                <div class="h-1.5 w-full rounded-full bg-white/10 overflow-hidden border border-white/10">
                    <div
                        id="preloader-bar"
                        class="h-full w-0 rounded-full bg-gradient-to-r from-blue-600 via-sky-400 to-white shadow-[0_0_14px_rgba(59,130,246,0.9)] transition-[width] duration-75"
                    ></div>
                </div>
            </div>
        </div>

        <!-- Skip Intro Button -->
        <button
            id="preloader-skip"
            type="button"
            class="absolute bottom-7 right-6 sm:right-8 z-20 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 backdrop-blur-md text-xs font-semibold text-slate-200 hover:text-white transition cursor-pointer"
        >
            <span>Skip Intro</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    <!-- ========================================================= -->
    <!-- FLOATING PILL NAVIGATION BAR (CLEAN & ADAPTIVE)           -->
    <!-- ========================================================= -->
    <header class="fixed top-4 left-1/2 -translate-x-1/2 z-50 w-max max-w-[calc(100vw-1.5rem)]">
        <nav
            x-ref="navContainer"
            :class="isLightMode
                ? 'bg-white/90 border-slate-200/90 shadow-lg shadow-slate-900/10'
                : 'bg-[#0F172A]/80 border-white/15 shadow-2xl shadow-black/50'"
            class="relative flex items-center gap-1 sm:gap-2 p-1 sm:p-1.5 rounded-full border backdrop-blur-xl transition-colors duration-300 max-w-full"
        >
            <!-- Smooth Sliding Active Pill Indicator -->
            <div
                class="absolute top-1 bottom-1 sm:top-1.5 sm:bottom-1.5 rounded-full bg-brand-600 shadow-md shadow-brand-600/35 pointer-events-none transition-all duration-300 ease-out"
                :style="`left: ${pillLeft}px; width: ${pillWidth}px;`"
            ></div>

            <template x-for="item in navItems" :key="item.id">
                <a
                    :href="'#' + item.id"
                    :data-nav-id="item.id"
                    @click.prevent="scrollToSection(item.id)"
                    :class="activeSection === item.id
                        ? 'text-white'
                        : (isLightMode ? 'text-slate-600 hover:text-slate-900' : 'text-slate-300 hover:text-white')"
                    class="relative z-10 px-3 py-1.5 text-xs sm:px-4 sm:py-2 sm:text-sm rounded-full font-semibold tracking-wide transition-colors duration-200 select-none whitespace-nowrap"
                    x-text="item.label"
                ></a>
            </template>
        </nav>
    </header>

    <!-- ========================================================= -->
    <!-- SECTION 1: HERO (TITLE + INTERACTIVE ONE DIRECTION WIDGET)-->
    <!-- ========================================================= -->
    <section id="home" class="relative z-10 min-h-screen w-full overflow-hidden flex items-center justify-center bg-transparent">
        <!-- Subtle Mountain Silhouette Blending into Cosmic Starry Sky -->
        <img
            src="{{ asset('images/portfolio/hero-mountain.jpg') }}"
            alt="North Sumatra Misty Mountain Highlands"
            class="absolute inset-0 w-full h-full object-cover object-center opacity-30 mix-blend-lighten pointer-events-none"
        >

        <!-- Atmospheric Depth Gradient Overlay (Transparent top for starry sky) -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#050814]/20 via-[#050814]/30 to-[#050814]/90 pointer-events-none"></div>

        <!-- Balanced 2-Column Hero Layout -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-24 sm:pt-28 pb-20 sm:pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-10 lg:gap-12 items-center">
                <!-- Left Column: Clean Main Title -->
                <div class="lg:col-span-6 xl:col-span-7 text-center lg:text-left">
                    <h1 class="font-display font-bold uppercase text-white tracking-tight leading-[1.05] drop-shadow-[0_10px_32px_rgba(0,0,0,0.65)] text-3xl sm:text-5xl lg:text-6xl xl:text-[4.65rem]">
                        WELCOME TO MY<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-blue-200 to-blue-400">PORTOFOLIO</span>
                    </h1>
                </div>

                <!-- Right Column: Interactive "Daily Rotation · One Direction" Music Player -->
                <div class="lg:col-span-6 xl:col-span-5 w-full max-w-full" x-data="musicPlayer()" x-init="initPlayer()">
                    <!-- Hidden YouTube IFrame API Audio Container -->
                    <div class="sr-only" aria-hidden="true">
                        <div id="yt-music-player"></div>
                    </div>

                    <div class="w-full rounded-3xl bg-[#0B1124]/75 backdrop-blur-2xl border border-white/15 shadow-2xl shadow-blue-950/60 p-4 sm:p-6 text-white">
                        <!-- Card Header -->
                        <div class="flex flex-wrap sm:flex-nowrap items-start justify-between gap-2.5 sm:gap-3 mb-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 min-w-0">
                                    <h2 class="font-display text-base sm:text-xl font-bold text-white tracking-tight shrink-0">Daily Rotation</h2>
                                    <span
                                        id="daily-rotation-badge"
                                        x-text="currentTrack.title"
                                        :title="currentTrack.title"
                                        class="inline-block px-2.5 py-0.5 rounded-full bg-brand-600/20 border border-brand-500/35 text-[11px] font-semibold text-blue-300 truncate max-w-[140px] sm:max-w-[180px] whitespace-nowrap"
                                    >
                                        Night Changes
                                    </span>
                                </div>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    Klik lagu untuk memutar audio langsung
                                </p>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <a
                                    :href="currentTrack.spotifyUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl bg-[#1DB954]/15 hover:bg-[#1DB954]/25 border border-[#1DB954]/35 text-[11px] font-semibold text-[#1ED760] transition whitespace-nowrap"
                                >
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm4.586 14.424a.623.623 0 01-.857.207c-2.348-1.435-5.304-1.76-8.785-.964a.623.623 0 11-.277-1.215c3.809-.87 7.076-.496 9.713 1.115a.624.624 0 01.206.857zm1.224-2.723a.78.78 0 01-1.072.257c-2.687-1.652-6.785-2.131-9.965-1.166a.78.78 0 01-.973-.519.781.781 0 01.519-.972c3.632-1.102 8.147-.568 11.234 1.328a.78.78 0 01.257 1.072zm.105-2.835c-3.223-1.914-8.54-2.09-11.618-1.156a.935.935 0 11-.542-1.79c3.532-1.072 9.404-.865 13.115 1.338a.936.936 0 01-.955 1.608z"/>
                                    </svg>
                                    <span>Open on Spotify</span>
                                </a>
                            </div>
                        </div>

                        <!-- NOW PLAYING PANEL (Custom Interactive Player Mode) -->
                        <div
                            x-show="embedMode === 'custom'"
                            class="rounded-2xl bg-gradient-to-br from-slate-800/75 via-[#0F172A]/85 to-[#090D16]/90 border border-white/10 p-4 mb-4"
                        >
                            <div class="flex items-center gap-4">
                                <!-- Dynamic Album Cover -->
                                <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden bg-slate-900 border border-white/15 shrink-0 shadow-lg">
                                    <img
                                        :src="currentTrack.cover"
                                        :alt="currentTrack.title"
                                        class="w-full h-full object-cover"
                                    >
                                    <div
                                        x-show="isPlaying"
                                        class="absolute inset-0 bg-slate-950/35 flex items-end justify-center gap-1 pb-2"
                                    >
                                        <span class="w-1 h-4 bg-[#3b82f6] rounded-full eq-bar"></span>
                                        <span class="w-1 h-5 bg-sky-300 rounded-full eq-bar eq-bar-2"></span>
                                        <span class="w-1 h-3.5 bg-white rounded-full eq-bar eq-bar-3"></span>
                                    </div>
                                </div>

                                <!-- Now Playing Meta + Transport Controls -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-0.5">
                                        <span
                                            class="text-[10px] font-bold uppercase tracking-wider"
                                            :class="isPlaying ? 'text-sky-400' : 'text-slate-400'"
                                            x-text="isLoading ? 'Loading Audio...' : (isPlaying ? 'Now Playing' : 'Paused · Ready')"
                                        ></span>
                                    </div>
                                    <h3 class="font-display text-base sm:text-lg font-bold text-white truncate" x-text="currentTrack.title"></h3>
                                    <p class="text-xs text-slate-400 truncate" x-text="`${currentTrack.artist} · ${currentTrack.album}`"></p>

                                    <!-- Transport Controls: Prev / Play-Pause / Next -->
                                    <div class="mt-3 flex items-center gap-2.5">
                                        <button
                                            type="button"
                                            @click="prevTrack()"
                                            aria-label="Previous track"
                                            class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 border border-white/10 text-slate-200 flex items-center justify-center transition cursor-pointer"
                                        >
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                                <path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/>
                                            </svg>
                                        </button>

                                        <button
                                            type="button"
                                            @click="togglePlay()"
                                            :aria-label="isPlaying ? 'Pause' : 'Play'"
                                            class="w-10 h-10 rounded-full bg-brand-600 hover:bg-brand-500 text-white shadow-lg shadow-brand-600/40 flex items-center justify-center transition-transform duration-150 hover:scale-105 active:scale-95 cursor-pointer"
                                        >
                                            <svg x-show="!isPlaying && !isLoading" class="w-5 h-5 fill-current ml-0.5" viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z"/>
                                            </svg>
                                            <svg x-show="isPlaying && !isLoading" x-cloak class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                                <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                                            </svg>
                                            <svg x-show="isLoading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                            </svg>
                                        </button>

                                        <button
                                            type="button"
                                            @click="nextTrack()"
                                            aria-label="Next track"
                                            class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 border border-white/10 text-slate-200 flex items-center justify-center transition cursor-pointer"
                                        >
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                                <path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Interactive Progress Bar -->
                            <div class="mt-4">
                                <div
                                    @click="seek($event)"
                                    class="h-1.5 w-full rounded-full bg-white/10 overflow-hidden cursor-pointer group"
                                    title="Klik untuk lompat durasi"
                                >
                                    <div
                                        class="h-full rounded-full bg-gradient-to-r from-brand-600 via-sky-400 to-blue-200 transition-all duration-200"
                                        :style="`width: ${progressPercent}%`"
                                    ></div>
                                </div>
                                <div class="mt-1.5 flex items-center justify-between text-[11px] font-mono text-slate-400">
                                    <span x-text="formattedCurrentTime"></span>
                                    <span x-text="currentTrack.duration"></span>
                                </div>
                            </div>
                        </div>

                        <!-- AUTOMATIC SPOTIFY FALLBACK MODE -->
                        <div x-show="embedMode === 'spotify'" x-cloak class="mb-4 rounded-2xl overflow-hidden border border-white/10 bg-slate-950/60">
                            <p x-show="fallbackNotice" x-text="fallbackNotice" class="px-3.5 py-2 text-[11px] text-sky-300 bg-brand-600/20 border-b border-white/10"></p>
                            <iframe
                                :src="embedMode === 'spotify' ? `https://open.spotify.com/embed/track/${currentTrack.spotifyId}?utm_source=generator&theme=0` : ''"
                                width="100%"
                                height="152"
                                frameborder="0"
                                allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                                loading="lazy"
                                class="block"
                            ></iframe>
                        </div>

                        <!-- 6-TRACK ONE DIRECTION CLICKABLE PLAYLIST -->
                        <div class="space-y-1 max-h-[232px] overflow-y-auto no-scrollbar pr-0.5">
                            <template x-for="(track, idx) in tracks" :key="track.spotifyId">
                                <button
                                    type="button"
                                    @click="selectTrack(idx)"
                                    :class="currentIndex === idx
                                        ? 'bg-brand-600/20 border-brand-500/45 text-white'
                                        : 'bg-white/[0.02] hover:bg-white/[0.07] border-transparent text-slate-300'"
                                    class="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl border text-left transition cursor-pointer group"
                                >
                                    <div class="flex items-center gap-3 min-w-0">
                                        <!-- Track Index or Playing Indicator -->
                                        <div class="w-5 flex items-center justify-center shrink-0">
                                            <template x-if="currentIndex === idx && isPlaying">
                                                <div class="flex items-end gap-0.5 h-3.5">
                                                    <span class="w-0.5 h-3 bg-sky-400 rounded-full eq-bar"></span>
                                                    <span class="w-0.5 h-3.5 bg-blue-300 rounded-full eq-bar eq-bar-2"></span>
                                                    <span class="w-0.5 h-2.5 bg-white rounded-full eq-bar eq-bar-3"></span>
                                                </div>
                                            </template>
                                            <template x-if="!(currentIndex === idx && isPlaying)">
                                                <span
                                                    class="text-xs font-mono"
                                                    :class="currentIndex === idx ? 'text-sky-400 font-bold' : 'text-slate-500 group-hover:text-white'"
                                                    x-text="idx + 1"
                                                ></span>
                                            </template>
                                        </div>

                                        <div class="min-w-0">
                                            <p
                                                class="text-xs sm:text-sm font-semibold truncate"
                                                :class="currentIndex === idx ? 'text-white' : 'text-slate-200 group-hover:text-white'"
                                                x-text="track.title"
                                            ></p>
                                            <p class="text-[11px] text-slate-400 truncate" x-text="track.artist"></p>
                                        </div>
                                    </div>

                                    <span class="text-[11px] font-mono text-slate-400 shrink-0" x-text="track.duration"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subtle Scroll Cue -->
        <button
            type="button"
            @click="scrollToSection('about')"
            aria-label="Scroll to About Me"
            class="absolute bottom-4 sm:bottom-6 left-1/2 -translate-x-1/2 z-20 flex flex-col items-center gap-1.5 sm:gap-2 text-slate-300/80 hover:text-white transition-colors cursor-pointer"
        >
            <span class="text-[11px] uppercase tracking-[0.22em] font-semibold">Scroll</span>
            <div class="w-5 h-8 rounded-full border border-white/30 flex justify-center pt-1.5">
                <span class="w-1 h-2 rounded-full bg-brand-500 animate-bounce"></span>
            </div>
        </button>

        <!-- Seamless Bottom Fade -->
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#050814]/85 via-[#050814]/45 to-transparent z-10 pointer-events-none"></div>
    </section>

    <!-- ========================================================= -->
    <!-- SECTION 2: ABOUT ME, TIMELINES & INTERACTIVE FOLDERS      -->
    <!-- ========================================================= -->
    <section id="about" class="topo-dark relative z-10 text-white pt-20 sm:pt-24 pb-20 sm:pb-24 overflow-x-clip">
        <!-- Subtle ambient blue glow -->
        <div class="pointer-events-none absolute top-36 left-1/2 -translate-x-1/2 w-[min(620px,100vw)] h-[360px] rounded-full bg-brand-600/10 blur-[120px]"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-12 sm:mb-18 reveal-up">
                <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-white">
                    About Me
                </h2>
                <div class="mt-4 mx-auto w-16 h-1 rounded-full bg-gradient-to-r from-brand-600 to-cyan-400"></div>
            </div>

            <!-- 3-Column Intro Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-center mb-16 sm:mb-24 text-center lg:text-left">
                <!-- Left Column: Greeting + Full Name -->
                <div class="order-2 lg:order-1 reveal-up">
                    <p class="font-display text-xl sm:text-3xl font-bold text-brand-500 mb-1.5">
                        Hi, I'm
                    </p>
                    <h3 class="font-display text-2xl sm:text-4xl xl:text-[2.5rem] font-bold text-white leading-[1.16] tracking-tight">
                        {{ $profile['name'] }}
                    </h3>
                </div>

                <!-- Center Column: Clean, Full-Ratio Professional Portrait -->
                <div class="flex flex-col items-center order-1 lg:order-2 reveal-up">
                    <div class="relative w-full max-w-[280px] sm:max-w-[310px] aspect-[4/5] mx-auto rounded-3xl overflow-hidden border border-white/15 bg-slate-900/60 shadow-2xl shadow-black/50 transition-all duration-300 hover:border-brand-500/45 hover:shadow-brand-600/20 hover:-translate-y-1">
                        <img
                            src="{{ asset('images/portfolio/profile-formal.jpg') }}"
                            alt="{{ $profile['name'] }}"
                            class="w-full h-full object-cover object-center"
                        >
                    </div>
                </div>

                <!-- Right Column: Clean Professional Bio -->
                <div class="order-3 reveal-up">
                    <p class="text-slate-300 text-sm sm:text-base lg:text-[1.06rem] leading-relaxed max-w-prose mx-auto lg:mx-0">
                        {{ $profile['bio'] }}
                    </p>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- SUB-SECTION: EDUCATION & EXPERIENCE (NO DATE BADGES)  -->
            <!-- ===================================================== -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-10">
                <!-- Left Column: Education -->
                <div class="lg:col-span-5 reveal-up">
                    <div class="flex items-center justify-between gap-2 mb-6 sm:mb-8">
                        <h3 class="font-display text-2xl sm:text-3xl font-bold text-white">Education</h3>
                        <span class="text-xs font-semibold uppercase tracking-widest text-slate-400">Academic</span>
                    </div>

                    <div class="relative pl-9 sm:pl-10 space-y-5 sm:space-y-6 before:content-[''] before:absolute before:left-[13px] sm:before:left-[15px] before:top-2 before:bottom-2 before:w-px before:bg-gradient-to-b before:from-brand-500/80 before:via-slate-700 before:to-transparent">
                        @php
                            $eduBadges = [
                                0 => ['code' => 'ITD', 'bg' => 'from-blue-600 to-indigo-800 border-blue-400/30', 'text' => 'text-xs'],
                                1 => ['code' => 'SMAN 5', 'bg' => 'from-sky-600 to-blue-800 border-sky-400/30', 'text' => 'text-[10px] leading-[1.05] text-center px-0.5'],
                                2 => ['code' => 'SMP ST', 'bg' => 'from-indigo-600 to-slate-800 border-indigo-400/30', 'text' => 'text-[10px] leading-[1.05] text-center px-0.5'],
                            ];
                        @endphp

                        @foreach($educations as $index => $edu)
                            @php $eduBadge = $eduBadges[$index] ?? ['code' => 'EDU', 'bg' => 'from-blue-600 to-indigo-800 border-blue-400/30', 'text' => 'text-xs']; @endphp
                            <div class="relative group">
                                <!-- Numbered Timeline Node -->
                                <div class="absolute -left-9 sm:-left-10 top-1 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white text-midnight font-bold text-xs flex items-center justify-center shadow-[0_0_16px_rgba(255,255,255,0.25)] group-hover:bg-brand-500 group-hover:text-white transition-colors duration-300">
                                    {{ $index + 1 }}
                                </div>

                                <div class="p-4 sm:p-6 rounded-2xl bg-white/[0.03] border border-white/10 hover:border-brand-500/45 hover:bg-white/[0.05] hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-600/10 transition-all duration-300">
                                    <div class="flex items-start sm:items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $eduBadge['bg'] }} border flex items-center justify-center font-display font-bold {{ $eduBadge['text'] }} text-white shrink-0 shadow-md">
                                            {{ $eduBadge['code'] }}
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="font-bold text-base sm:text-lg text-white leading-snug break-words">{{ $edu->organization }}</h4>
                                            <p class="text-xs text-slate-400">{{ $edu->location }}</p>
                                        </div>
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

                    <!-- Highlight Focus Areas Card -->
                    <div class="mt-6 sm:mt-8 p-4 sm:p-5 rounded-2xl bg-gradient-to-br from-brand-600/15 via-white/[0.03] to-cyan-500/10 border border-white/10 hover:border-brand-500/35 transition-colors duration-300">
                        <p class="text-xs uppercase tracking-widest text-blue-300 font-semibold mb-3">Core Focus Areas</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                            <div class="p-3.5 rounded-xl bg-midnight/60 border border-white/10 hover:border-brand-500/30 transition-colors">
                                <p class="font-bold text-white">Data Analytics</p>
                                <p class="text-xs text-slate-400 mt-0.5">EDA, BMN Dashboard, Microsoft Fabric</p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-midnight/60 border border-white/10 hover:border-brand-500/30 transition-colors">
                                <p class="font-bold text-white">UI/UX &amp; Systems</p>
                                <p class="text-xs text-slate-400 mt-0.5">Figma, Laravel Full-Stack, Prototyping</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Experience -->
                <div class="lg:col-span-7 reveal-up">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-6 sm:mb-8">
                        <h3 class="font-display text-2xl sm:text-3xl font-bold text-white">Experience</h3>
                        <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-widest text-slate-400">Career, Research &amp; Impact</span>
                    </div>

                    <div class="relative pl-9 sm:pl-10 space-y-5 sm:space-y-6 before:content-[''] before:absolute before:left-[13px] sm:before:left-[15px] before:top-2 before:bottom-2 before:w-px before:bg-gradient-to-b before:from-brand-500/80 before:via-slate-700 before:to-transparent">
                        @php
                            $expBadges = [
                                0 => ['code' => 'DJKN', 'bg' => 'from-amber-500 to-yellow-700 border-amber-300/30'],
                                1 => ['code' => 'MPM', 'bg' => 'from-cyan-500 to-blue-700 border-cyan-300/30'],
                                2 => ['code' => 'DDC', 'bg' => 'from-rose-500 to-red-700 border-rose-300/30'],
                                3 => ['code' => 'UTBK', 'bg' => 'from-indigo-500 to-violet-700 border-indigo-300/30'],
                                4 => ['code' => 'PIN2', 'bg' => 'from-amber-500 to-orange-700 border-amber-300/30'],
                                5 => ['code' => 'DEV', 'bg' => 'from-emerald-500 to-teal-700 border-emerald-300/30'],
                            ];
                        @endphp

                        @foreach($experiences as $index => $exp)
                            @php $badge = $expBadges[$index] ?? ['code' => 'EXP', 'bg' => 'from-slate-600 to-slate-800 border-white/20']; @endphp
                            <div class="relative group">
                                <!-- Numbered Timeline Node -->
                                <div class="absolute -left-9 sm:-left-10 top-1 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/95 text-midnight font-bold text-xs flex items-center justify-center shadow-[0_0_16px_rgba(255,255,255,0.2)] group-hover:bg-brand-500 group-hover:text-white transition-colors duration-300">
                                    {{ $index + 1 }}
                                </div>

                                <div class="p-4 sm:p-6 rounded-2xl bg-white/[0.03] border border-white/10 hover:border-brand-500/45 hover:bg-white/[0.05] hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-600/10 transition-all duration-300">
                                    <div class="flex items-start sm:items-center gap-3 mb-2.5">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $badge['bg'] }} border flex items-center justify-center font-display font-bold text-[11px] text-white shrink-0 shadow-md">
                                            {{ $badge['code'] }}
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="font-bold text-sm sm:text-base text-white leading-snug break-words">{{ $exp->organization }}</h4>
                                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-slate-400 mt-0.5">
                                                <span>{{ $exp->type }}</span>
                                                @if($exp->location)
                                                    <span>&bull;</span>
                                                    <span>{{ $exp->location }}</span>
                                                @endif
                                            </div>
                                        </div>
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

        </div>
    </section>

    <!-- ========================================================= -->
    <!-- CLEAN DARK -> LIGHT GRADIENT TRANSITION DIVIDER           -->
    <!-- ========================================================= -->
    <div aria-hidden="true" class="relative h-24 sm:h-32 bg-gradient-to-b from-midnight via-slate-900/20 to-[#F8FAFC]"></div>

    <!-- ========================================================= -->
    <!-- SECTION 3: PORTFOLIO (LIGHT MODE + TOPOGRAPHIC CONTOURS)  -->
    <!-- ========================================================= -->
    <section id="portfolio" class="topo-light relative z-10 text-slate-900 pt-10 pb-20 sm:pb-24 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header + Floating White Tab Switcher -->
            <div class="flex flex-col items-center mb-10 sm:mb-12 reveal-up">
                <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-slate-900 mb-6 sm:mb-8">
                    Portofolio
                </h2>

                <div class="inline-flex flex-wrap sm:flex-nowrap items-center justify-center gap-1.5 sm:gap-2 p-1.5 sm:p-2 rounded-2xl bg-white border border-slate-200/90 shadow-xl shadow-slate-200/70 w-full sm:w-auto max-w-full">
                    <button
                        type="button"
                        @click="setPortfolioTab('projects')"
                        :class="portfolioTab === 'projects'
                            ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30'
                            : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'"
                        class="flex-1 sm:flex-none flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-8 py-2.5 sm:py-3 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer whitespace-nowrap"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                        </svg>
                        <span>Projects</span>
                        <span class="text-[11px] opacity-80">({{ $projects->count() }})</span>
                    </button>

                    <button
                        type="button"
                        @click="setPortfolioTab('credentials')"
                        :class="portfolioTab === 'credentials'
                            ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30'
                            : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'"
                        class="flex-1 sm:flex-none flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-8 py-2.5 sm:py-3 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer whitespace-nowrap"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        <span>Certificates &amp; Awards</span>
                        <span class="text-[11px] opacity-80">({{ $credentials->count() }})</span>
                    </button>
                </div>
            </div>

            <!-- Horizontal Carousel Container with Left/Right Circular Blue Arrows -->
            <div class="relative reveal-up">
                <!-- Left Arrow Button (shown on scrollable Credentials tab) -->
                <button
                    type="button"
                    x-show="portfolioTab === 'credentials'"
                    x-cloak
                    @click="scrollCarousel(-1)"
                    aria-label="Slide Left"
                    class="hidden sm:flex items-center justify-center w-11 h-11 rounded-full bg-brand-600 hover:bg-brand-700 text-white shadow-lg shadow-brand-600/35 absolute -left-4 lg:-left-6 top-1/2 -translate-y-1/2 z-20 transition-transform duration-200 hover:scale-105 active:scale-95 cursor-pointer"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- Right Arrow Button (shown on scrollable Credentials tab) -->
                <button
                    type="button"
                    x-show="portfolioTab === 'credentials'"
                    x-cloak
                    @click="scrollCarousel(1)"
                    aria-label="Slide Right"
                    class="hidden sm:flex items-center justify-center w-11 h-11 rounded-full bg-brand-600 hover:bg-brand-700 text-white shadow-lg shadow-brand-600/35 absolute -right-4 lg:-right-6 top-1/2 -translate-y-1/2 z-20 transition-transform duration-200 hover:scale-105 active:scale-95 cursor-pointer"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <!-- TAB 1: PROJECTS (CENTERED SHOWCASE) -->
                <div
                    x-show="portfolioTab === 'projects'"
                    x-ref="carouselProjects"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto py-3 px-1"
                >
                    @foreach($projects as $project)
                        <article class="bg-white rounded-2xl shadow-md hover:shadow-xl hover:shadow-brand-600/10 border border-slate-200/80 hover:border-brand-500/40 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1">
                            <div class="relative h-52 bg-slate-100 overflow-hidden group">
                                <img
                                    src="{{ asset(ltrim($project->image_path, '/')) }}"
                                    alt="{{ $project->title }}"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                >
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 backdrop-blur text-[11px] font-bold text-brand-700 shadow-sm">
                                    {{ $project->category }}
                                </span>
                            </div>

                            <div class="p-4 sm:p-6 flex-1 flex flex-col">
                                <h3 class="font-display text-xl font-bold text-slate-900">{{ $project->title }}</h3>
                                <p class="mt-2.5 text-sm text-slate-600 leading-relaxed line-clamp-3 flex-1">
                                    {{ $project->summary }}
                                </p>

                                @if(!empty($project->tech_stack))
                                    <div class="mt-4 flex flex-wrap gap-1.5">
                                        @foreach(array_slice($project->tech_stack, 0, 5) as $tech)
                                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="mt-6 flex items-center justify-between gap-3 relative z-10">
                                    <button
                                        type="button"
                                        @click="openDetailModal('projects', {{ $loop->index }})"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-sm transition-colors cursor-pointer"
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

                <!-- TAB 2: UNIFIED CERTIFICATES & AWARDS CAROUSEL -->
                <div
                    x-show="portfolioTab === 'credentials'"
                    x-ref="carouselCredentials"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-cloak
                    class="flex gap-6 overflow-x-auto no-scrollbar snap-x snap-mandatory py-3 px-1 scroll-smooth"
                >
                    @foreach($credentials as $item)
                        @php $isAward = $item['badge'] === 'AWARD'; @endphp
                        <article class="snap-start shrink-0 w-[84vw] max-w-[340px] sm:max-w-none sm:w-[370px] lg:w-[392px] bg-white rounded-2xl shadow-md hover:shadow-xl hover:shadow-brand-600/10 border border-slate-200/80 hover:border-brand-500/40 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 group">
                            <div class="relative h-60 bg-slate-100 overflow-hidden">
                                <img
                                    src="{{ $item['image'] }}"
                                    alt="{{ $item['title'] }}"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                                >
                                <!-- Distinct AWARD vs CERTIFICATE Badge -->
                                <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider shadow-sm border {{ $isAward ? 'bg-amber-50/95 border-amber-300 text-amber-800' : 'bg-blue-50/95 border-blue-200 text-brand-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isAward ? 'bg-amber-500' : 'bg-brand-600' }}"></span>
                                    {{ $item['badge'] }}
                                </span>

                                <div class="absolute inset-0 bg-slate-900/55 backdrop-blur-[2px] opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-opacity duration-300 flex items-center justify-center p-4">
                                    <button
                                        type="button"
                                        @click="openDetailModal('credentials', {{ $loop->index }})"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white text-sm font-semibold shadow-lg transition-transform duration-200 hover:scale-105 cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        {{ $isAward ? 'View Award' : 'View Certificate' }}
                                    </button>
                                </div>
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <span class="text-[11px] font-bold uppercase tracking-wider {{ $isAward ? 'text-amber-700' : 'text-brand-600' }}">{{ $item['category'] }}</span>
                                        <span class="text-[11px] font-medium text-slate-400">{{ $item['date'] }}</span>
                                    </div>
                                    <h3 class="font-display text-base font-bold text-slate-900 line-clamp-2">{{ $item['title'] }}</h3>
                                    @if($isAward)
                                        <p class="mt-1 text-xs font-semibold text-brand-600 line-clamp-1">{{ $item['subtitle'] }}</p>
                                    @endif
                                    <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $item['issuer'] }}</p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between relative z-10">
                                    <span class="text-[11px] font-mono text-slate-500 truncate max-w-[190px]">
                                        {{ $item['location_or_id'] }}
                                    </span>
                                    <button
                                        type="button"
                                        @click="openDetailModal('credentials', {{ $loop->index }})"
                                        class="text-xs font-semibold text-brand-600 hover:text-brand-700 cursor-pointer"
                                    >
                                        Details &rarr;
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Mobile Slide Controls (for Credentials carousel) -->
                <div x-show="portfolioTab === 'credentials'" x-cloak class="flex sm:hidden items-center justify-center gap-3 mt-5">
                    <button type="button" @click="scrollCarousel(-1)" class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center shadow cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" @click="scrollCarousel(1)" class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center shadow cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- CLEAN EDITORIAL GALLERY GRID (MILESTONES & MOMENTS)   -->
            <!-- ===================================================== -->
            <div id="moments-collage" class="mt-20 sm:mt-28 reveal-up">
                <div class="text-center mb-8 sm:mb-10">
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-brand-600">Galeri Momen &amp; Dokumentasi</span>
                    <h3 class="mt-2 font-display text-2xl sm:text-4xl font-bold text-slate-900">
                        Milestones &amp; Visual Highlights
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 max-w-5xl mx-auto">
                    @foreach($galleryMoments as $idx => $moment)
                        @php
                            $mediaItems = $moment['media'] ?? ($moment['images'] ?? []);
                            $mediaCount = count($mediaItems);
                            $badgeLabel = $moment['badge_label'] ?? ($mediaCount > 1 ? "Album · {$mediaCount} Foto" : null);
                            $badgeType = $moment['badge_type'] ?? 'album';
                        @endphp
                        <figure
                            class="group bg-white p-3 pb-5 rounded-2xl shadow-sm hover:shadow-xl hover:shadow-brand-600/10 border border-slate-200/80 hover:border-brand-500/40 cursor-pointer transition-all duration-300 hover:-translate-y-1 flex flex-col"
                            @click="openDetailModal('moments', {{ $idx }})"
                        >
                            <div class="relative aspect-[3/4] rounded-xl overflow-hidden bg-slate-100">
                                <img
                                    src="{{ asset(ltrim($moment['image'], '/')) }}"
                                    alt="{{ $moment['caption'] }}"
                                    class="w-full h-full object-cover {{ $moment['object_position'] ?? 'object-top' }} group-hover:scale-105 transition-transform duration-500"
                                >
                                @if($badgeLabel)
                                    <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-900/80 backdrop-blur-md border border-white/20 text-[10.5px] font-semibold text-white shadow-md whitespace-nowrap">
                                        @if($badgeType === 'mixed')
                                            <svg class="w-3.5 h-3.5 text-sky-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        @else
                                            <svg class="w-3.5 h-3.5 text-sky-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        @endif
                                        <span>{{ $badgeLabel }}</span>
                                    </span>
                                @endif
                            </div>
                            <figcaption class="mt-4 px-1">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-brand-600">{{ $moment['tag'] }}</span>
                                <p class="text-sm font-bold text-slate-900 leading-snug mt-1">{{ $moment['caption'] }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- SECTION 4: CONTACT & FIND ME (BALANCED 2-COLUMN LAYOUT)   -->
    <!-- ========================================================= -->
    <section id="contact" class="topo-light relative z-10 text-slate-900 pt-10 pb-20 sm:pb-24 overflow-x-clip">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-10 reveal-up">
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-brand-600">Get In Touch</span>
                <h2 class="mt-2 font-display text-2xl sm:text-4xl font-bold text-slate-900">
                    Let's Collaborate &amp; Connect
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8 items-stretch reveal-up">
                <!-- LEFT COLUMN: HUBUNGI FORM CARD -->
                <div class="bg-white/95 backdrop-blur rounded-2xl sm:rounded-3xl p-5 sm:p-8 shadow-xl shadow-slate-200/70 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-4 mb-6">
                            <div>
                                <h3 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">Hubungi</h3>
                                <p class="mt-1.5 text-sm text-slate-500">
                                    Ada yang ingin didiskusikan? Silakan kirim pesan langsung di sini.
                                </p>
                            </div>
                            <div class="w-11 h-11 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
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
                                    class="w-full pl-10 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-600 transition"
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
                                    class="w-full pl-10 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-600 transition"
                                >
                            </div>

                            <div class="relative">
                                <span class="absolute left-3.5 top-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                </span>
                                <textarea
                                    rows="6"
                                    x-model="contactForm.message"
                                    required
                                    placeholder="Pesan Anda"
                                    class="w-full pl-10 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-600 transition resize-none"
                                ></textarea>
                            </div>

                            <button
                                type="submit"
                                :disabled="contactSubmitting"
                                class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-brand-600 to-blue-500 hover:from-brand-700 hover:to-brand-600 disabled:opacity-60 text-white text-sm font-semibold shadow-lg shadow-brand-600/25 flex items-center justify-center gap-2 transition-all duration-200 hover:-translate-y-0.5 cursor-pointer"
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

                    <!-- Quick Direct Info Strip -->
                    <div class="mt-8 pt-6 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-600">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800">Lokasi</p>
                                <p class="truncate text-slate-500">{{ $profile['location'] }}</p>
                            </div>
                        </div>
                        <a href="{{ $profile['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                           class="p-3.5 rounded-2xl bg-slate-50 hover:bg-emerald-50/70 border border-slate-100 hover:border-emerald-200 flex items-center gap-3 transition">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800">WhatsApp</p>
                                <p class="truncate text-slate-500">{{ $profile['phone'] }}</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- RIGHT COLUMN: FIND ME CARD + FULL-PROPORTION PORTRAIT -->
                <div class="bg-white/95 backdrop-blur rounded-2xl sm:rounded-3xl p-5 sm:p-8 shadow-xl shadow-slate-200/70 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">Find Me</h3>
                            <span class="text-xs font-semibold text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Active Channels</span>
                        </div>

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
                        </div>
                    </div>

                    <!-- Full-Ratio Natural Portrait Card (1:1 Square matching 640x640 image) -->
                    <div class="mt-6 w-full max-w-[280px] sm:max-w-[330px] mx-auto relative rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-md aspect-square">
                        <img
                            src="{{ asset('images/portfolio/profile-card.jpg') }}"
                            alt="{{ $profile['name'] }}"
                            class="w-full h-full object-cover object-center"
                        >
                        <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-slate-900/90 via-slate-900/40 to-transparent text-white">
                            <p class="font-display font-bold text-sm sm:text-base">{{ $profile['short_name'] }}</p>
                            <p class="text-xs text-blue-200">{{ $profile['location'] }}</p>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm">
            <p>&copy; {{ date('Y') }} <span class="font-semibold text-slate-800">{{ $profile['name'] }}</span>. All rights reserved.</p>
            <button
                type="button"
                @click="scrollToSection('home')"
                class="inline-flex items-center gap-1.5 text-brand-600 hover:text-brand-700 font-semibold cursor-pointer"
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
        @keydown.escape.window="closeDetailModal()"
        @keydown.arrow-left.window="if (detailModal.open && hasModalGallery) prevModalImage()"
        @keydown.arrow-right.window="if (detailModal.open && hasModalGallery) nextModalImage()"
        class="fixed inset-0 z-[90] flex items-center justify-center p-4 sm:p-6"
    >
        <div
            x-show="detailModal.open"
            x-transition.opacity.duration.200ms
            @click="closeDetailModal()"
            class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm"
        ></div>

        <div
            x-show="detailModal.open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-3"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative z-10 w-[94vw] sm:w-full max-w-3xl max-h-[85vh] sm:max-h-[90vh] bg-white rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden flex flex-col text-slate-900"
        >
            <button
                type="button"
                @click="closeDetailModal()"
                class="absolute top-3 right-3 sm:top-4 sm:right-4 z-20 w-10 h-10 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white flex items-center justify-center backdrop-blur transition cursor-pointer"
                aria-label="Close modal"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <div class="overflow-y-auto thin-scroll-light">
                <div class="relative bg-slate-100 max-h-[420px] flex items-center justify-center overflow-hidden border-b border-slate-100 select-none">
                    <!-- Slide Type: Photo -->
                    <template x-if="activeModalMedia.type !== 'video'">
                        <img
                            :src="activeModalMedia.src"
                            :alt="activeModalMedia.label || detailModal.item.title"
                            class="w-full h-full max-h-[420px] object-contain"
                        >
                    </template>

                    <!-- Slide Type: Video (Auto-capped at 20s) -->
                    <template x-if="activeModalMedia.type === 'video'">
                        <div class="relative w-full bg-slate-950 flex items-center justify-center">
                            <video
                                x-ref="modalVideo"
                                :src="activeModalMedia.src"
                                :poster="activeModalMedia.poster || ''"
                                controls
                                playsinline
                                preload="metadata"
                                @timeupdate="handleModalVideoTimeUpdate($event)"
                                @seeking="handleModalVideoTimeUpdate($event)"
                                @play="modalVideoEnded = false"
                                class="w-full max-h-[420px] object-contain"
                            ></video>

                            <!-- Replay Overlay after 20s Clip Ends -->
                            <div
                                x-show="modalVideoEnded"
                                x-cloak
                                class="absolute inset-0 bg-slate-950/65 backdrop-blur-[2px] flex flex-col items-center justify-center gap-3 p-4"
                            >
                                <p class="text-xs sm:text-sm font-semibold text-slate-200">
                                    Cuplikan video (20 detik) selesai diputar
                                </p>
                                <button
                                    type="button"
                                    @click="replayModalVideo()"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-600 hover:bg-brand-500 text-white text-xs sm:text-sm font-semibold shadow-lg transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span>Putar Ulang (20s)</span>
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- Multi-Media Prev / Next Controls & Counter -->
                    <template x-if="hasModalGallery">
                        <div>
                            <button
                                type="button"
                                @click.stop="prevModalImage()"
                                aria-label="Previous slide"
                                class="absolute left-2 sm:left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white border border-white/15 backdrop-blur flex items-center justify-center shadow-lg transition cursor-pointer"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>

                            <button
                                type="button"
                                @click.stop="nextModalImage()"
                                aria-label="Next slide"
                                class="absolute right-2 sm:right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white border border-white/15 backdrop-blur flex items-center justify-center shadow-lg transition cursor-pointer"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>

                            <div class="absolute top-4 left-4 z-10 flex items-center gap-2">
                                <span
                                    class="px-3 py-1 rounded-full bg-slate-900/80 backdrop-blur border border-white/15 text-xs font-mono font-semibold text-white shadow"
                                    x-text="`${detailModal.imageIndex + 1} / ${modalMediaList.length}`"
                                ></span>
                                <span
                                    x-show="activeModalMedia.type === 'video'"
                                    x-cloak
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-brand-600/90 backdrop-blur border border-white/20 text-[11px] font-semibold text-white shadow"
                                >
                                    <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    <span x-text="`Video · ${activeModalMedia.maxDuration || 20}s`"></span>
                                </span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Clickable Album / Media Thumbnail Strip -->
                <template x-if="hasModalGallery">
                    <div class="px-3 sm:px-5 py-2.5 sm:py-3 bg-slate-50 border-b border-slate-200/80 flex items-center justify-start sm:justify-center gap-2.5 overflow-x-auto no-scrollbar">
                        <template x-for="(mediaItem, imgIdx) in modalMediaList" :key="imgIdx">
                            <button
                                type="button"
                                @click="setModalImage(imgIdx)"
                                :aria-label="mediaItem.label || `Tampilkan slide ${imgIdx + 1}`"
                                :class="detailModal.imageIndex === imgIdx
                                    ? 'ring-2 ring-brand-600 ring-offset-2 opacity-100 scale-105'
                                    : 'opacity-65 hover:opacity-100 border-slate-200'"
                                class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden border bg-slate-200 shrink-0 transition-all duration-200 cursor-pointer"
                            >
                                <img
                                    :src="mediaItem.type === 'video' ? (mediaItem.poster || detailModal.item.image) : mediaItem.src"
                                    :alt="mediaItem.label || `${detailModal.item.title} — Slide ${imgIdx + 1}`"
                                    class="w-full h-full object-cover object-top"
                                >
                                <span
                                    x-show="mediaItem.type === 'video'"
                                    class="absolute inset-0 bg-slate-950/45 flex flex-col items-center justify-center text-white"
                                >
                                    <svg class="w-5 h-5 fill-current drop-shadow" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                    <span class="text-[9px] font-bold tracking-wide mt-0.5" x-text="`${mediaItem.maxDuration || 20}s`"></span>
                                </span>
                            </button>
                        </template>
                    </div>
                </template>

                <div class="p-4 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-bold uppercase tracking-wider" x-text="detailModal.item.type"></span>
                        <span class="text-xs font-medium text-slate-500" x-text="detailModal.item.meta"></span>
                    </div>

                    <h3 class="font-display text-xl sm:text-3xl font-bold text-slate-900" x-text="detailModal.item.title"></h3>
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
                        </div>

                        <button
                            type="button"
                            @click="closeDetailModal()"
                            class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-sm font-semibold transition cursor-pointer"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- ALPINE.JS STATE + LIGHTWEIGHT INTERSECTIONOBSERVER        -->
    <!-- ========================================================= -->
    <script>
        function musicPlayer() {
            const tracks = [
                {
                    title: 'Night Changes',
                    artist: 'One Direction',
                    album: 'FOUR',
                    duration: '03:46',
                    durationSec: 226,
                    youtubeId: 'syFZfO_wfMQ',
                    spotifyId: '5O2P9iiztwhomNh8xkR9lJ',
                    spotifyUrl: 'https://open.spotify.com/track/5O2P9iiztwhomNh8xkR9lJ',
                    cover: 'https://i.ytimg.com/vi/syFZfO_wfMQ/hqdefault.jpg',
                },
                {
                    title: 'Story of My Life',
                    artist: 'One Direction',
                    album: 'Midnight Memories',
                    duration: '04:05',
                    durationSec: 245,
                    youtubeId: 'W-TE_Ys4iwM',
                    spotifyId: '4nVBt6MZDDP6tRVdQTgxJg',
                    spotifyUrl: 'https://open.spotify.com/track/4nVBt6MZDDP6tRVdQTgxJg',
                    cover: 'https://i.ytimg.com/vi/W-TE_Ys4iwM/hqdefault.jpg',
                },
                {
                    title: 'What Makes You Beautiful',
                    artist: 'One Direction',
                    album: 'Up All Night',
                    duration: '03:19',
                    durationSec: 199,
                    youtubeId: 'QJO3ROT-A4E',
                    spotifyId: '4cluDES4hQEUhmXj6TXkSo',
                    spotifyUrl: 'https://open.spotify.com/track/4cluDES4hQEUhmXj6TXkSo',
                    cover: 'https://i.ytimg.com/vi/QJO3ROT-A4E/hqdefault.jpg',
                },
                {
                    title: '18',
                    artist: 'One Direction',
                    album: 'FOUR',
                    duration: '04:08',
                    durationSec: 248,
                    youtubeId: 'VRpzJabYlQQ',
                    spotifyId: '3JgQXwomlOKxN72CTd3zEi',
                    spotifyUrl: 'https://open.spotify.com/track/3JgQXwomlOKxN72CTd3zEi',
                    cover: 'https://i.ytimg.com/vi/VRpzJabYlQQ/hqdefault.jpg',
                },
                {
                    title: 'Right Now',
                    artist: 'One Direction',
                    album: 'Midnight Memories',
                    duration: '03:20',
                    durationSec: 200,
                    youtubeId: 'ZQG_SMaVHNU',
                    spotifyId: '1xU2QZ40MY4Ex2pfczZa9U',
                    spotifyUrl: 'https://open.spotify.com/track/1xU2QZ40MY4Ex2pfczZa9U',
                    cover: 'https://i.ytimg.com/vi/ZQG_SMaVHNU/hqdefault.jpg',
                },
                {
                    title: 'Perfect',
                    artist: 'One Direction',
                    album: 'Made in the A.M.',
                    duration: '03:50',
                    durationSec: 230,
                    youtubeId: 'Ho32Oh6b4jc',
                    spotifyId: '3NLnwwAQbbFKcEcV8hDItk',
                    spotifyUrl: 'https://open.spotify.com/track/3NLnwwAQbbFKcEcV8hDItk',
                    cover: 'https://i.ytimg.com/vi/Ho32Oh6b4jc/hqdefault.jpg',
                },
            ];

            return {
                tracks,
                currentIndex: 0,
                isPlaying: false,
                isLoading: false,
                embedMode: 'custom',
                fallbackNotice: '',
                currentTime: 0,
                durationSec: 226,
                ytPlayer: null,
                ytReady: false,
                pendingAction: null,
                progressTimer: null,

                get currentTrack() {
                    return this.tracks[this.currentIndex];
                },

                get progressPercent() {
                    const total = this.durationSec || this.currentTrack.durationSec || 1;
                    return Math.min(100, Math.max(0, (this.currentTime / total) * 100));
                },

                get formattedCurrentTime() {
                    const sec = Math.max(0, Math.floor(this.currentTime));
                    const m = String(Math.floor(sec / 60)).padStart(2, '0');
                    const s = String(sec % 60).padStart(2, '0');
                    return `${m}:${s}`;
                },

                syncRotationBadge() {
                    const badge = document.getElementById('daily-rotation-badge');
                    if (badge && this.currentTrack) {
                        badge.textContent = this.currentTrack.title;
                        badge.setAttribute('title', this.currentTrack.title);
                    }
                },

                initPlayer() {
                    this.durationSec = this.currentTrack.durationSec;
                    this.syncRotationBadge();
                    this.loadYouTubeApi();
                },

                loadYouTubeApi() {
                    if (window.YT && window.YT.Player) {
                        this.createYtPlayer();
                        return;
                    }
                    const prevReady = window.onYouTubeIframeAPIReady;
                    window.onYouTubeIframeAPIReady = () => {
                        if (typeof prevReady === 'function') prevReady();
                        this.createYtPlayer();
                    };
                    if (!document.getElementById('yt-iframe-api-script')) {
                        const tag = document.createElement('script');
                        tag.id = 'yt-iframe-api-script';
                        tag.src = 'https://www.youtube.com/iframe_api';
                        tag.async = true;
                        document.head.appendChild(tag);
                    }
                },

                createYtPlayer() {
                    if (this.ytPlayer || !document.getElementById('yt-music-player')) return;
                    this.ytPlayer = new window.YT.Player('yt-music-player', {
                        height: '1',
                        width: '1',
                        videoId: this.currentTrack.youtubeId,
                        playerVars: {
                            autoplay: 0,
                            controls: 0,
                            playsinline: 1,
                            enablejsapi: 1,
                            origin: window.location.origin,
                        },
                        events: {
                            onReady: () => {
                                this.ytReady = true;
                                if (this.pendingAction) {
                                    const act = this.pendingAction;
                                    this.pendingAction = null;
                                    act();
                                }
                            },
                            onStateChange: (event) => {
                                const state = event.data;
                                if (state === window.YT.PlayerState.PLAYING) {
                                    this.isPlaying = true;
                                    this.isLoading = false;
                                    const d = this.ytPlayer.getDuration();
                                    if (d > 0) this.durationSec = d;
                                    this.startProgressTimer();
                                } else if (state === window.YT.PlayerState.PAUSED) {
                                    this.isPlaying = false;
                                    this.isLoading = false;
                                    this.stopProgressTimer();
                                } else if (state === window.YT.PlayerState.BUFFERING) {
                                    this.isLoading = true;
                                } else if (state === window.YT.PlayerState.ENDED) {
                                    this.isPlaying = false;
                                    this.stopProgressTimer();
                                    this.nextTrack(true);
                                }
                            },
                            onError: () => {
                                this.isPlaying = false;
                                this.isLoading = false;
                                this.stopProgressTimer();
                                this.embedMode = 'spotify';
                                this.fallbackNotice = 'Pemutar beralih ke mode cadangan Spotify karena pembatasan jaringan YouTube.';
                            },
                        },
                    });
                },

                startProgressTimer() {
                    this.stopProgressTimer();
                    this.progressTimer = setInterval(() => {
                        if (this.ytPlayer && this.ytReady && this.isPlaying) {
                            const t = this.ytPlayer.getCurrentTime();
                            const d = this.ytPlayer.getDuration();
                            if (!Number.isNaN(t)) this.currentTime = t;
                            if (d > 0) this.durationSec = d;
                        }
                    }, 250);
                },

                stopProgressTimer() {
                    if (this.progressTimer) {
                        clearInterval(this.progressTimer);
                        this.progressTimer = null;
                    }
                },

                runWhenReady(fn) {
                    if (this.ytPlayer && this.ytReady) {
                        fn();
                    } else {
                        this.isLoading = true;
                        this.pendingAction = fn;
                        this.loadYouTubeApi();
                    }
                },

                togglePlay() {
                    if (this.embedMode !== 'custom') {
                        this.embedMode = 'custom';
                    }
                    this.runWhenReady(() => {
                        if (this.isPlaying) {
                            this.ytPlayer.pauseVideo();
                        } else {
                            this.isLoading = true;
                            this.ytPlayer.playVideo();
                        }
                    });
                },

                selectTrack(idx) {
                    if (idx === this.currentIndex && this.embedMode === 'custom') {
                        this.togglePlay();
                        return;
                    }
                    this.currentIndex = idx;
                    this.currentTime = 0;
                    this.durationSec = this.currentTrack.durationSec;
                    this.syncRotationBadge();

                    if (this.embedMode === 'spotify') {
                        return;
                    }

                    this.isLoading = true;
                    this.runWhenReady(() => {
                        this.ytPlayer.loadVideoById(this.currentTrack.youtubeId);
                        this.ytPlayer.playVideo();
                    });
                },

                prevTrack() {
                    const prev = (this.currentIndex - 1 + this.tracks.length) % this.tracks.length;
                    this.selectTrack(prev);
                },

                nextTrack(autoAdvance = false) {
                    const next = (this.currentIndex + 1) % this.tracks.length;
                    if (autoAdvance && this.embedMode !== 'custom') return;
                    this.selectTrack(next);
                },

                seek(event) {
                    const rect = event.currentTarget.getBoundingClientRect();
                    const ratio = Math.min(1, Math.max(0, (event.clientX - rect.left) / rect.width));
                    const targetSec = ratio * (this.durationSec || this.currentTrack.durationSec);
                    this.currentTime = targetSec;
                    if (this.ytPlayer && this.ytReady) {
                        this.ytPlayer.seekTo(targetSec, true);
                    }
                },
            };
        }

        function portfolioApp() {
            const portfolioCatalog = {
                projects: @js($projects->map(fn ($p) => [
                    'type' => 'Project',
                    'title' => $p->title,
                    'subtitle' => $p->category,
                    'meta' => $p->demo_url ? 'Live Production' : 'UI/UX Prototype',
                    'description' => $p->description,
                    'image' => asset(ltrim($p->image_path, '/')),
                    'tags' => $p->tech_stack ?? [],
                    'primaryUrl' => $p->demo_url,
                    'primaryLabel' => 'Visit Live Website',
                ])->values()),
                credentials: @js($credentials->map(fn ($item) => [
                    'type' => $item['badge'],
                    'title' => $item['title'],
                    'subtitle' => $item['badge'] === 'AWARD' ? $item['subtitle'] : $item['issuer'],
                    'meta' => $item['meta'],
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'tags' => $item['tags'],
                    'primaryUrl' => $item['primary_url'],
                    'primaryLabel' => $item['primary_label'],
                ])->values()),
                moments: @js(collect($galleryMoments)->map(function ($m) {
                    $rawMedia = $m['media'] ?? collect($m['images'] ?? [$m['image']])->map(fn ($img) => [
                        'type' => 'image',
                        'src' => $img,
                    ])->all();

                    $media = collect($rawMedia)->map(fn ($item) => [
                        'type' => $item['type'] ?? 'image',
                        'src' => asset(ltrim($item['src'], '/')),
                        'poster' => !empty($item['poster']) ? asset(ltrim($item['poster'], '/')) : null,
                        'maxDuration' => $item['max_duration'] ?? null,
                        'label' => $item['label'] ?? null,
                    ])->values()->all();

                    $metaLabel = !empty($m['badge_label'])
                        ? ($m['tag'] . ' · ' . $m['badge_label'])
                        : (count($media) > 1 ? ($m['tag'] . ' · Album ' . count($media) . ' Foto') : $m['tag']);

                    return [
                        'type' => $m['tag'],
                        'title' => $m['caption'],
                        'subtitle' => 'Dokumentasi Momen · Petra Ignatius Pengayoman Naibaho',
                        'meta' => $metaLabel,
                        'description' => $m['description'] ?? ('Dokumentasi pencapaian dan aktivitas pada ' . $m['caption'] . '.'),
                        'image' => asset(ltrim($m['image'], '/')),
                        'images' => collect($m['images'] ?? [$m['image']])->map(fn ($img) => asset(ltrim($img, '/')))->values()->all(),
                        'media' => $media,
                        'tags' => [$m['tag']],
                        'primaryUrl' => null,
                        'primaryLabel' => null,
                    ];
                })->values()),
            };

            return {
                navItems: [
                    { id: 'home', label: 'Home' },
                    { id: 'about', label: 'About' },
                    { id: 'portfolio', label: 'Portofolio' },
                    { id: 'contact', label: 'Contact' },
                ],
                activeSection: 'home',
                isLightMode: false,
                pillLeft: 6,
                pillWidth: 74,

                portfolioTab: 'projects',
                detailModal: {
                    open: false,
                    item: {},
                    imageIndex: 0,
                },
                modalVideoEnded: false,

                contactForm: { name: '', email: '', message: '' },
                contactSubmitting: false,
                contactFeedback: { type: '', message: '' },

                init() {
                    this.$nextTick(() => {
                        this.updatePill();
                        this.initRevealObserver();
                        this.initSectionTracking();

                        if (document.fonts && document.fonts.ready) {
                            document.fonts.ready.then(() => this.updatePill());
                        }
                        window.addEventListener('load', () => this.updatePill(), { once: true });
                        window.addEventListener('resize', () => this.updatePill());
                        window.addEventListener('orientationchange', () => setTimeout(() => this.updatePill(), 120));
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
                    return this.$refs.carouselCredentials;
                },

                scrollCarousel(direction) {
                    const track = this.getActiveCarousel();
                    if (!track) return;
                    const delta = Math.min(track.clientWidth * 0.85, 420);
                    track.scrollBy({ left: direction * delta, behavior: 'smooth' });
                },

                get modalMediaList() {
                    if (Array.isArray(this.detailModal.item.media) && this.detailModal.item.media.length > 0) {
                        return this.detailModal.item.media;
                    }
                    if (Array.isArray(this.detailModal.item.images) && this.detailModal.item.images.length > 0) {
                        return this.detailModal.item.images.map((src) => ({ type: 'image', src }));
                    }
                    return this.detailModal.item.image ? [{ type: 'image', src: this.detailModal.item.image }] : [];
                },

                get hasModalGallery() {
                    return this.modalMediaList.length > 1;
                },

                get activeModalMedia() {
                    return this.modalMediaList[this.detailModal.imageIndex]
                        || this.modalMediaList[0]
                        || { type: 'image', src: this.detailModal.item.image || '' };
                },

                get activeModalImage() {
                    return this.activeModalMedia.src || '';
                },

                pauseModalVideo() {
                    const video = this.$refs.modalVideo;
                    if (video && typeof video.pause === 'function') {
                        video.pause();
                    }
                },

                closeDetailModal() {
                    this.pauseModalVideo();
                    this.modalVideoEnded = false;
                    this.detailModal.open = false;
                },

                openDetailModal(group, index) {
                    const item = portfolioCatalog[group]?.[index];
                    if (!item) return;
                    this.pauseModalVideo();
                    this.modalVideoEnded = false;
                    this.detailModal.item = item;
                    this.detailModal.imageIndex = 0;
                    this.detailModal.open = true;
                },

                setModalImage(index) {
                    if (!this.hasModalGallery) return;
                    this.pauseModalVideo();
                    this.modalVideoEnded = false;
                    const len = this.modalMediaList.length;
                    this.detailModal.imageIndex = ((index % len) + len) % len;
                },

                prevModalImage() {
                    this.setModalImage(this.detailModal.imageIndex - 1);
                },

                nextModalImage() {
                    this.setModalImage(this.detailModal.imageIndex + 1);
                },

                handleModalVideoTimeUpdate(event) {
                    const video = event?.target || this.$refs.modalVideo;
                    if (!video) return;
                    const maxDuration = Number(this.activeModalMedia.maxDuration || 20);
                    if (video.currentTime >= maxDuration) {
                        video.pause();
                        video.currentTime = 0;
                        this.modalVideoEnded = true;
                    }
                },

                replayModalVideo() {
                    const video = this.$refs.modalVideo;
                    if (!video) return;
                    this.modalVideoEnded = false;
                    video.currentTime = 0;
                    video.play().catch(() => {});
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

                initRevealObserver() {
                    if (!('IntersectionObserver' in window)) return;
                    document.documentElement.classList.add('reveal-ready');

                    const revealItems = document.querySelectorAll('.reveal-up');
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

                    revealItems.forEach((el) => {
                        const rect = el.getBoundingClientRect();
                        if (rect.top < window.innerHeight * 0.95) {
                            el.classList.add('is-visible');
                        } else {
                            observer.observe(el);
                        }
                    });
                },

                initSectionTracking() {
                    const sectionIds = ['home', 'about', 'portfolio', 'contact'];
                    const updateFromScroll = () => {
                        const scrollMid = window.scrollY + window.innerHeight * 0.38;
                        let current = 'home';

                        sectionIds.forEach((id) => {
                            const el = document.getElementById(id);
                            if (el && el.offsetTop <= scrollMid) {
                                current = id;
                            }
                        });

                        this.setActiveSection(current);

                        const portfolioEl = document.getElementById('portfolio');
                        if (portfolioEl) {
                            this.isLightMode = (window.scrollY + 110) >= portfolioEl.offsetTop;
                        }
                    };

                    updateFromScroll();
                    window.addEventListener('scroll', updateFromScroll, { passive: true });
                }
            };
        }

        // Resilient Fallback for Cosmic Starfield & Lightning Preloader
        // Ensures animations & preloader dismissal always run even if Vite manifest isn't bundled inside serverless PHP
        (function initCosmicFallback() {
            function runFallback() {
                if (window.__cosmicPortfolioBooted) return;
                window.__cosmicPortfolioBooted = true;

                // 1. Twinkling Starfield + Shooting Stars (#cosmic-bg)
                const bgCanvas = document.getElementById('cosmic-bg');
                if (bgCanvas && bgCanvas.dataset.initialized !== '1') {
                    bgCanvas.dataset.initialized = '1';
                    const ctx = bgCanvas.getContext('2d');
                    if (ctx) {
                        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        let w = 0, h = 0, stars = [], shoots = [], nextShoot = performance.now() + 1600;
                        const palette = ['#FFFFFF', '#E0F2FE', '#BAE6FD', '#93C5FD', '#DBEAFE'];

                        const resizeBg = () => {
                            const dpr = Math.min(window.devicePixelRatio || 1, 2);
                            w = window.innerWidth;
                            h = window.innerHeight;
                            bgCanvas.width = Math.floor(w * dpr);
                            bgCanvas.height = Math.floor(h * dpr);
                            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                            const count = Math.min(220, Math.max(110, Math.floor((w * h) / 7200)));
                            stars = Array.from({ length: count }, () => ({
                                x: Math.random() * w,
                                y: Math.random() * h,
                                r: Math.random() * 1.55 + 0.45,
                                baseAlpha: Math.random() * 0.55 + 0.25,
                                speed: Math.random() * 0.0022 + 0.0008,
                                phase: Math.random() * Math.PI * 2,
                                color: palette[Math.floor(Math.random() * palette.length)],
                            }));
                        };

                        const spawnShoot = () => {
                            const fromTop = Math.random() > 0.3;
                            const startX = fromTop ? Math.random() * w * 0.85 + w * 0.1 : w * (0.65 + Math.random() * 0.35);
                            const startY = fromTop ? Math.random() * h * 0.35 : Math.random() * h * 0.5;
                            const angle = Math.PI * 0.68 + (Math.random() * 0.18 - 0.09);
                            const dir = Math.random() > 0.5 ? 1 : -1;
                            const spd = 11 + Math.random() * 7;
                            shoots.push({
                                x: dir === 1 ? startX * 0.65 : startX,
                                y: startY,
                                vx: Math.cos(angle) * spd * (dir === 1 ? -1 : 1),
                                vy: Math.sin(angle) * spd,
                                length: 95 + Math.random() * 85,
                                life: 0,
                                maxLife: 44 + Math.random() * 24,
                            });
                        };

                        const renderBg = (now) => {
                            const grad = ctx.createLinearGradient(0, 0, 0, h);
                            grad.addColorStop(0, '#050814');
                            grad.addColorStop(0.55, '#070D1D');
                            grad.addColorStop(1, '#0B1124');
                            ctx.fillStyle = grad;
                            ctx.fillRect(0, 0, w, h);

                            const nebula = ctx.createRadialGradient(w * 0.5, h * 0.22, 10, w * 0.5, h * 0.22, Math.max(w, h) * 0.55);
                            nebula.addColorStop(0, 'rgba(37, 99, 235, 0.12)');
                            nebula.addColorStop(0.5, 'rgba(14, 165, 233, 0.04)');
                            nebula.addColorStop(1, 'rgba(5, 8, 20, 0)');
                            ctx.fillStyle = nebula;
                            ctx.fillRect(0, 0, w, h);

                            for (let i = 0; i < stars.length; i++) {
                                const s = stars[i];
                                const a = prefersReduced ? s.baseAlpha : Math.max(0.08, Math.min(1, s.baseAlpha + Math.sin(now * s.speed + s.phase) * 0.35));
                                ctx.beginPath();
                                ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
                                ctx.fillStyle = s.color;
                                ctx.globalAlpha = a;
                                ctx.fill();
                            }
                            ctx.globalAlpha = 1;

                            if (!prefersReduced) {
                                if (now >= nextShoot) {
                                    spawnShoot();
                                    nextShoot = now + 2200 + Math.random() * 2800;
                                }
                                for (let i = shoots.length - 1; i >= 0; i--) {
                                    const st = shoots[i];
                                    st.x += st.vx;
                                    st.y += st.vy;
                                    st.life += 1;
                                    const prog = st.life / st.maxLife;
                                    const op = prog < 0.2 ? prog / 0.2 : Math.max(0, 1 - (prog - 0.2) / 0.8);
                                    const mag = Math.hypot(st.vx, st.vy) || 1;
                                    const tx = st.x - (st.vx / mag) * st.length;
                                    const ty = st.y - (st.vy / mag) * st.length;
                                    const sg = ctx.createLinearGradient(st.x, st.y, tx, ty);
                                    sg.addColorStop(0, `rgba(255, 255, 255, ${op})`);
                                    sg.addColorStop(0.28, `rgba(96, 165, 250, ${op * 0.72})`);
                                    sg.addColorStop(1, 'rgba(37, 99, 235, 0)');
                                    ctx.strokeStyle = sg;
                                    ctx.lineWidth = 2;
                                    ctx.lineCap = 'round';
                                    ctx.beginPath();
                                    ctx.moveTo(st.x, st.y);
                                    ctx.lineTo(tx, ty);
                                    ctx.stroke();
                                    ctx.beginPath();
                                    ctx.arc(st.x, st.y, 2.2, 0, Math.PI * 2);
                                    ctx.fillStyle = `rgba(255, 255, 255, ${op})`;
                                    ctx.fill();
                                    if (st.life >= st.maxLife || st.x < -200 || st.x > w + 200 || st.y > h + 200) {
                                        shoots.splice(i, 1);
                                    }
                                }
                                requestAnimationFrame(renderBg);
                            }
                        };

                        resizeBg();
                        window.addEventListener('resize', resizeBg);
                        requestAnimationFrame(renderBg);
                    }
                }

                // 2. Electric-Blue Lightning Preloader (#cosmic-preloader)
                const overlay = document.getElementById('cosmic-preloader');
                const lCanvas = document.getElementById('lightning-canvas');
                const pctEl = document.getElementById('preloader-pct');
                const barEl = document.getElementById('preloader-bar');
                const skipBtn = document.getElementById('preloader-skip');

                if (overlay && lCanvas && overlay.dataset.initialized !== '1') {
                    overlay.dataset.initialized = '1';
                    const lCtx = lCanvas.getContext('2d');
                    let rafId = null, dismissed = false, lw = 0, lh = 0, parts = [], bolt = [], branches = [], lastBolt = 0;

                    const resizePre = () => {
                        const dpr = Math.min(window.devicePixelRatio || 1, 2);
                        lw = window.innerWidth;
                        lh = window.innerHeight;
                        lCanvas.width = Math.floor(lw * dpr);
                        lCanvas.height = Math.floor(lh * dpr);
                        lCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
                        parts = Array.from({ length: 120 }, () => ({
                            x: lw * 0.5 + (Math.random() - 0.5) * lw * 0.72,
                            y: lh * 0.48 + (Math.random() - 0.5) * lh * 0.28,
                            vx: (Math.random() - 0.5) * 0.55,
                            vy: (Math.random() - 0.5) * 0.35,
                            r: Math.random() * 1.8 + 0.5,
                            alpha: Math.random() * 0.7 + 0.25,
                        }));
                    };

                    const genBolt = (x1, y1, x2, y2, disp, depth = 0) => {
                        if (depth >= 6 || disp < 6) return [{ x: x1, y: y1 }, { x: x2, y: y2 }];
                        const mx = (x1 + x2) / 2 + (Math.random() - 0.5) * disp;
                        const my = (y1 + y2) / 2 + (Math.random() - 0.5) * (disp * 0.22);
                        return genBolt(x1, y1, mx, my, disp * 0.56, depth + 1)
                            .slice(0, -1)
                            .concat(genBolt(mx, my, x2, y2, disp * 0.56, depth + 1));
                    };

                    const rebuild = () => {
                        bolt = genBolt(lw * (0.46 + Math.random() * 0.08), -20, lw * (0.45 + Math.random() * 0.1), lh + 20, Math.min(lw * 0.26, 220));
                        branches = [];
                        for (let b = 0; b < 4; b++) {
                            const origin = bolt[Math.floor(bolt.length * (0.18 + b * 0.19))];
                            if (!origin) continue;
                            const side = b % 2 === 0 ? -1 : 1;
                            branches.push(genBolt(origin.x, origin.y, origin.x + side * (70 + Math.random() * 110), origin.y + (90 + Math.random() * 140), 58, 2));
                        }
                    };

                    const strokeLine = (pts, color, widthPx, blur = 0) => {
                        if (pts.length < 2) return;
                        lCtx.save();
                        lCtx.strokeStyle = color;
                        lCtx.lineWidth = widthPx;
                        lCtx.lineCap = 'round';
                        lCtx.lineJoin = 'round';
                        if (blur > 0) {
                            lCtx.shadowColor = '#3B82F6';
                            lCtx.shadowBlur = blur;
                        }
                        lCtx.beginPath();
                        lCtx.moveTo(pts[0].x, pts[0].y);
                        for (let i = 1; i < pts.length; i++) lCtx.lineTo(pts[i].x, pts[i].y);
                        lCtx.stroke();
                        lCtx.restore();
                    };

                    const dismiss = () => {
                        if (dismissed) return;
                        dismissed = true;
                        overlay.classList.add('opacity-0', 'scale-105', 'pointer-events-none');
                        setTimeout(() => {
                            if (rafId) cancelAnimationFrame(rafId);
                            overlay.remove();
                        }, 580);
                    };

                    if (skipBtn) skipBtn.addEventListener('click', dismiss);
                    window.addEventListener('keydown', (e) => { if (e.key === 'Escape') dismiss(); }, { once: true });

                    const start = performance.now();
                    const dur = 2600;
                    const tick = (now) => {
                        if (dismissed) return;
                        const raw = Math.min(1, (now - start) / dur);
                        const pct = Math.round((1 - Math.pow(1 - raw, 2.2)) * 100);
                        if (pctEl) pctEl.textContent = `${pct}%`;
                        if (barEl) barEl.style.width = `${pct}%`;

                        lCtx.clearRect(0, 0, lw, lh);
                        const fg = lCtx.createRadialGradient(lw * 0.5, lh * 0.48, 20, lw * 0.5, lh * 0.48, Math.max(lw, lh) * 0.48);
                        fg.addColorStop(0, 'rgba(59, 130, 246, 0.24)');
                        fg.addColorStop(0.45, 'rgba(37, 99, 235, 0.08)');
                        fg.addColorStop(1, 'rgba(5, 8, 20, 0)');
                        lCtx.fillStyle = fg;
                        lCtx.fillRect(0, 0, lw, lh);

                        for (let i = 0; i < parts.length; i++) {
                            const p = parts[i];
                            p.x += p.vx;
                            p.y += p.vy;
                            lCtx.beginPath();
                            lCtx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                            lCtx.fillStyle = `rgba(191, 219, 254, ${p.alpha})`;
                            lCtx.fill();
                        }

                        if (now - lastBolt > 115 || bolt.length === 0) {
                            rebuild();
                            lastBolt = now;
                        }

                        strokeLine(bolt, 'rgba(37, 99, 235, 0.45)', 14, 34);
                        strokeLine(bolt, 'rgba(56, 189, 248, 0.85)', 5.5, 18);
                        strokeLine(bolt, '#FFFFFF', 2.2, 8);
                        branches.forEach((br) => {
                            strokeLine(br, 'rgba(59, 130, 246, 0.45)', 5, 16);
                            strokeLine(br, 'rgba(186, 230, 253, 0.85)', 1.8, 6);
                        });

                        if (raw >= 1) {
                            setTimeout(dismiss, 240);
                            return;
                        }
                        rafId = requestAnimationFrame(tick);
                    };

                    resizePre();
                    window.addEventListener('resize', resizePre);
                    rafId = requestAnimationFrame(tick);
                }
            }

            const hasViteModule = Boolean(document.querySelector('script[type="module"][src*="/build/"]'));
            if (!hasViteModule) {
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', runFallback, { once: true });
                } else {
                    runFallback();
                }
            } else {
                setTimeout(runFallback, 260);
            }

            // Hard failsafe so preloader can never block the page
            setTimeout(() => {
                const el = document.getElementById('cosmic-preloader');
                if (el) {
                    el.classList.add('opacity-0', 'pointer-events-none');
                    setTimeout(() => el.remove(), 500);
                }
            }, 4800);
        })();
    </script>
</body>
</html>
