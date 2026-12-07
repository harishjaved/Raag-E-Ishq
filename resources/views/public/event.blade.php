@extends('layouts.app')

@section('title', 'Raag-E-Ishq Live Concert | Joygivers')

@section('content')

{{-- =======================================================================
     SECTION 1: FULL-BLEED ROYAL STAGE HERO + UNBOXED EDITORIAL STATEMENT
     ======================================================================= --}}
<section id="event_hero_section"
         aria-label="Joygivers Presents: Raag-E-Ishq Live Concert"
         class="silk-wave-wrapper hero-spotlight-host relative text-[#F5F3EE] bg-[#0D141F] overflow-hidden md:min-h-[650px] lg:min-h-[720px] xl:min-h-[760px] flex flex-col justify-start">
    <!-- Hidden shader canvas kept strictly behind hero photography -->
    <canvas class="silk-wave-canvas hidden md:block pointer-events-none" style="z-index: -1; opacity: 0;" aria-hidden="true"></canvas>

    <!-- Mobile (< md): Separate Unobstructed 16:9 Stage Image | Desktop (md+): Full-Bleed High-Opacity Hero Background -->
    <div id="hero_stage_media" class="relative w-full aspect-[16/9] overflow-hidden bg-[#070E1A] md:static md:aspect-auto">
        <img id="hero_stage_image"
             src="{{ asset('images/hero-stage-royal.jpg') }}?v={{ @filemtime(public_path('images/hero-stage-royal.jpg')) ?: '20261203' }}"
             alt="Six vocalists and live musicians performing in ivory attire under cobalt blue concert spotlights and sheer stage drapes"
             width="2752"
             height="1536"
             fetchpriority="high"
             decoding="async"
             class="pointer-events-none w-full h-full object-cover object-center md:absolute md:inset-0 z-0 opacity-100" />
        <div aria-hidden="true" class="md:hidden pointer-events-none absolute inset-x-0 bottom-0 h-6 bg-gradient-to-b from-transparent to-[#0D141F]"></div>
    </div>

    <!-- Desktop-only Light Upper-Sky Title Feather + Minimal Floor Seam Preserving Unobstructed Stage -->
    <div aria-hidden="true" class="hidden md:block pointer-events-none absolute inset-0 z-[1] overflow-hidden">
        <div class="hero-spotlight-layer absolute inset-0"></div>
        <div class="absolute inset-0" style="background: radial-gradient(ellipse 42% 40% at 50% 24%, rgba(5, 11, 24, 0.42) 0%, rgba(5, 11, 24, 0.16) 56%, rgba(5, 11, 24, 0) 100%);"></div>
        <div class="absolute inset-x-0 bottom-0 h-10 bg-gradient-to-t from-[#090E16]/70 to-transparent"></div>
    </div>

    <div class="silk-wave-content flex-1 flex flex-col justify-start bg-[#0D141F] md:bg-transparent">
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-8 md:px-10 lg:px-12 xl:px-16 pt-4 pb-6 sm:pt-6 md:pt-10 lg:pt-12 md:pb-8">
            <div class="max-w-2xl md:max-w-4xl md:mx-auto space-y-3 sm:space-y-3.5 text-left md:text-center">
                <div class="space-y-0.5 sm:space-y-1 md:space-y-0">
                    <div class="leading-none md:-mb-2 lg:-mb-3 relative z-10">
                        <span class="text-xs sm:text-sm font-semibold tracking-wide text-[#F5F3EE]" style="text-shadow: 0 2px 12px rgba(4, 9, 20, 0.96);">
                            Joygivers Presents
                        </span>
                    </div>

                    <div class="space-y-1 sm:space-y-1.5">
                        <h1 class="leading-none">
                            <img src="{{ asset('images/raag-e-ishq-logo.png') }}?v={{ @filemtime(public_path('images/raag-e-ishq-logo.png')) ?: '20261204' }}"
                                 alt="Raag-e-ishq"
                                 width="1024"
                                 height="237"
                                 decoding="sync"
                                 fetchpriority="high"
                                 class="h-14 sm:h-[4.5rem] md:h-24 lg:h-28 xl:h-[7.5rem] w-auto max-w-full md:mx-auto object-contain" />
                            <span class="sr-only">Raag-e-ishq</span>
                        </h1>
                        <p class="text-xs sm:text-sm md:text-[15px] uppercase tracking-[0.24em] font-semibold text-[#E2B96F]" style="text-shadow: 0 2px 12px rgba(4, 9, 20, 0.96);">
                            Music for Education
                        </p>
                    </div>
                </div>

                <div class="pt-1.5 flex flex-wrap items-center justify-start md:justify-center gap-x-5 sm:gap-x-7 gap-y-2.5 text-sm sm:text-base md:text-[17px] font-semibold text-[#F5F3EE]" style="text-shadow: 0 2px 12px rgba(4, 9, 20, 0.96);">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#D4AF37] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        <span>17th January 2027 &bull; 7:00 PM IST</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#D4AF37] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 21s-6-5.3-6-10.5A6 6 0 1118 10.5C18 15.7 12 21 12 21z"/><circle cx="12" cy="10.5" r="2"/>
                        </svg>
                        <span>Chavara Hall, Kochi</span>
                    </div>
                    <div class="booking-time-loop inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0D141F]/80 border border-[#D4AF37]/45 text-[#E2B96F] text-xs sm:text-sm font-semibold backdrop-blur-sm">
                        <span class="relative flex h-2 w-2 flex-shrink-0" aria-hidden="true">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#E2B96F] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[#D4AF37]"></span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-[#D4AF37] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                        </svg>
                        <span>Booking Time: 9:00 AM &ndash; 9:00 PM IST</span>
                    </div>
                </div>

                <div class="pt-1.5 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center justify-start md:justify-center gap-3">
                    <a href="#tickets"
                        class="btn-ivory-primary w-full sm:w-auto sm:min-w-[195px] px-6 py-3 rounded-lg text-xs sm:text-sm font-semibold tracking-wide inline-flex items-center justify-center gap-2 transition shadow-lg">
                        <span>Reserve Your Seats &rarr;</span>
                    </a>
                    <a href="#donate"
                        class="btn-obsidian-outline w-full sm:w-auto sm:min-w-[175px] px-5 py-3 rounded-lg text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition">
                        <span>Support the Cause</span>
                        <span aria-hidden="true" class="text-[#E05D5D]">&hearts;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Structured Editorial Statement Band Directly Below Hero Image (100% High-Contrast Legibility) -->
<section id="hero_editorial_band"
         aria-label="Concert Editorial Mission Statement"
         class="relative bg-[#090E16] bg-[radial-gradient(ellipse_65%_120%_at_50%_50%,rgba(22,38,68,0.45),transparent_75%)] text-[#F5F3EE] border-y border-[#D4AF37]/25">
    <div class="max-w-4xl mx-auto px-4 sm:px-8 md:px-10 lg:px-12 py-6 sm:py-8 lg:py-9 text-center space-y-3">
        <div class="flex items-center justify-center gap-3" aria-hidden="true">
            <span class="h-px w-10 sm:w-14 bg-gradient-to-r from-transparent to-[#D4AF37]/65"></span>
            <span class="w-1.5 h-1.5 rotate-45 bg-[#D4AF37]/80"></span>
            <span class="h-px w-10 sm:w-14 bg-gradient-to-l from-transparent to-[#D4AF37]/65"></span>
        </div>
        <p class="font-serif-display text-lg sm:text-2xl lg:text-[1.75rem] font-medium text-[#F5F3EE] leading-[1.6] sm:leading-[1.65] tracking-normal">
            <span class="sm:block">An evening celebrating timeless Hindi melodies with</span>
            <span class="sm:block sm:mt-1">a live orchestra, in aid of supporting education.</span>
        </p>
    </div>
</section>


{{-- =======================================================================
     SECTION 2: THE PROGRAMME & ENSEMBLE (3 MAIN SINGERS + 9 ANIMATED MUSICIANS)
     ======================================================================= --}}
<section id="the-event" class="scroll-mt-16 bg-[#111927] text-[#F5F3EE] py-12 sm:py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 md:px-10 lg:px-12 xl:px-16 space-y-6 sm:space-y-8">
        <div id="artist" class="scroll-mt-16 flex flex-col justify-between space-y-6 sm:space-y-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div class="space-y-3 sm:space-y-4 max-w-2xl">
                    <div class="text-[11px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">
                        The Programme &amp; Ensemble &bull; 3 Main Singers &amp; 9 Live Musicians
                    </div>
                    <h2 class="font-serif-display text-2xl sm:text-4xl lg:text-[2.6rem] font-medium text-[#F5F3EE] leading-[1.38] sm:leading-[1.42]">
                        A Musical Journey Through Timeless Hindi Melodies
                    </h2>
                    <p class="text-xs sm:text-sm text-[#9BA3B0] leading-relaxed">
                        Three permanent lead singers take center stage alongside nine live ensemble musicians across electric guitar, keyboards, dholak, bansuri flute, sitar, rhythm pad, bass guitar, tabla, and harmonium.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 self-start lg:self-auto px-3.5 py-2 rounded-xl bg-[#162030] border border-white/[0.1] text-[11px] font-semibold text-[#E2B96F]">
                    <span>3 Lead Singers</span>
                    <span class="text-white/30" aria-hidden="true">&bull;</span>
                    <span class="text-[#F5F3EE]">9 Live Musicians</span>
                </div>
            </div>

            @php
                $mainSingers = [
                    ['img' => 'images/artist-singer-1.jpg', 'role' => 'Male Singer', 'name' => 'Kuldeep Sagar', 'pos' => 'object-[center_18%]', 'delay' => 0],
                    ['img' => 'images/artist-singer-2.jpg', 'role' => 'Female Singer', 'name' => 'Namratha Othayoth', 'pos' => 'object-[center_15%]', 'delay' => 80],
                    ['img' => 'images/artist-singer-3.jpg', 'role' => 'Male Singer', 'name' => 'Josu', 'pos' => 'object-[center_15%]', 'delay' => 140],
                ];
            @endphp

            <!-- 3 Equal-Size Permanent Main Singer Cards + 1 Animated Looping 9-Musician Stack -->
            <div class="grid grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-4 items-stretch">
                @foreach ($mainSingers as $singer)
                    <article class="scroll-reveal motion-card-lift relative h-52 sm:h-72 md:h-80 lg:h-[25rem] rounded-xl sm:rounded-2xl overflow-hidden border border-[#D4AF37]/30 bg-[#162030] shadow-xl"
                             @if ($singer['delay'] > 0) style="--reveal-delay: {{ $singer['delay'] }}ms;" @endif>
                        <img src="{{ asset($singer['img']) }}"
                             alt="{{ $singer['role'] }} {{ $singer['name'] }}"
                             class="w-full h-full object-cover {{ $singer['pos'] }}" />
                        <div class="absolute inset-0 bg-gradient-to-t from-[#090E16]/95 via-[#090E16]/25 to-transparent"></div>
                        <div class="absolute bottom-2.5 left-2.5 right-2.5 sm:bottom-5 sm:left-5 sm:right-5 text-[#F5F3EE] space-y-0.5 sm:space-y-1.5">
                            <div class="text-[7.5px] sm:text-[10px] uppercase tracking-[0.1em] sm:tracking-[0.16em] text-[#E2B96F] font-semibold leading-tight">{{ $singer['role'] }}</div>
                            <div class="font-serif-display text-[13px] sm:text-lg xl:text-xl font-medium leading-[1.2] sm:leading-[1.3]">{{ $singer['name'] }}</div>
                        </div>
                    </article>
                @endforeach

                <!-- Slot 4: Animated Looping 9-Musician Stacked Spotlight (Matches Coverflow Reference) -->
                <div class="col-span-3 lg:col-span-1 h-[22rem] sm:h-[23rem] lg:h-[25rem] rounded-2xl border border-white/[0.12] bg-[#080D16] p-3 sm:p-3.5 flex flex-col justify-between shadow-xl overflow-hidden"
                     role="region" aria-roledescription="carousel" aria-label="Ensemble Musicians Spotlight">
                    <div class="flex items-center justify-between gap-1.5 z-10">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="w-2 h-2 rounded-full bg-[#D4AF37] animate-pulse flex-shrink-0" aria-hidden="true"></span>
                            <span class="text-[9.5px] xl:text-[10px] uppercase tracking-[0.14em] font-bold text-[#E2B96F] truncate">9 Live Musicians</span>
                        </div>
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <span id="musician_counter_badge" class="font-mono text-[10px] text-[#9BA3B0] mr-0.5">1 / 9</span>
                            <button type="button" id="musician_prev_btn" aria-label="Previous musician"
                                class="w-6 h-6 xl:w-7 xl:h-7 rounded-lg border border-white/[0.15] bg-[#141D2D] hover:border-[#D4AF37] text-[#B8C0CC] hover:text-[#E2B96F] flex items-center justify-center text-xs transition">
                                &larr;
                            </button>
                            <button type="button" id="musician_next_btn" aria-label="Next musician"
                                class="w-6 h-6 xl:w-7 xl:h-7 rounded-lg border border-white/[0.15] bg-[#141D2D] hover:border-[#D4AF37] text-[#B8C0CC] hover:text-[#E2B96F] flex items-center justify-center text-xs transition">
                                &rarr;
                            </button>
                        </div>
                    </div>

                    @php
                        $ensembleMusicians = [
                            ['img' => 'images/artist-musician-guitar.jpg', 'name' => 'Hexon', 'role' => 'Lead Electric Guitar', 'pos' => 'object-[center_18%]'],
                            ['img' => 'images/artist-musician-keyboard.jpg', 'name' => 'Jobin', 'role' => 'Keyboards & Synths', 'pos' => 'object-[center_20%]'],
                            ['img' => 'images/artist-musician-dholak.jpg', 'name' => 'Rajat Behera', 'role' => 'Dholak & Percussion', 'pos' => 'object-[center_20%]'],
                            ['img' => 'images/artist-musician-flute.jpg', 'name' => 'Sanwin Jenil', 'role' => 'Bansuri Flute', 'pos' => 'object-[center_20%]'],
                            ['img' => 'images/artist-musician-sitar.jpg', 'name' => 'Yani', 'role' => 'Classical Sitar', 'pos' => 'object-[center_22%]'],
                            ['img' => 'images/artist-musician-rhythmpad.jpg', 'name' => 'Nikhil', 'role' => 'Rhythm Pad', 'pos' => 'object-[center_20%]'],
                            ['img' => 'images/artist-musician-bass.jpg', 'name' => 'Roshan', 'role' => 'Bass Guitar', 'pos' => 'object-[center_20%]'],
                            ['img' => 'images/artist-musician-tabla.jpg', 'name' => 'Denil', 'role' => 'Tabla', 'pos' => 'object-[center_25%]'],
                            ['img' => 'images/artist-musician-harmonium.jpg', 'name' => 'Anoop', 'role' => 'Harmonium', 'pos' => 'object-[center_22%]'],
                        ];
                    @endphp

                    <div id="musicians_coverflow_stage" class="relative flex-1 min-h-0 my-1.5 overflow-hidden">
                        @foreach ($ensembleMusicians as $mIdx => $musician)
                            <article role="group" aria-roledescription="slide"
                                aria-label="{{ $mIdx + 1 }} of 9: {{ $musician['name'] }} — {{ $musician['role'] }}"
                                data-musician-card="{{ $mIdx }}"
                                onclick="musicianGoTo({{ $mIdx }})"
                                class="musician-coverflow-card cursor-pointer rounded-xl overflow-hidden border bg-[#162030] shadow-2xl">
                                <img src="{{ asset($musician['img']) }}"
                                     alt="{{ $musician['name'] }} — {{ $musician['role'] }}"
                                     class="w-full h-full object-cover {{ $musician['pos'] }}" />
                                <div class="absolute inset-0 bg-gradient-to-t from-[#070B12]/95 via-[#070B12]/25 to-transparent"></div>
                                <div class="absolute bottom-2.5 left-2.5 right-2.5 text-[#F5F3EE] space-y-0.5">
                                    <div class="text-[8.5px] sm:text-[9px] uppercase tracking-[0.12em] text-[#E2B96F] font-semibold leading-tight">{{ $musician['role'] }}</div>
                                    <div class="font-serif-display text-xs sm:text-sm xl:text-base font-medium leading-tight">{{ $musician['name'] }}</div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-white/[0.08] z-10">
                        <span id="musician_active_label" class="text-[11px] font-medium text-[#F5F3EE] truncate">Hexon &mdash; Lead Electric Guitar</span>
                        <div class="flex items-center gap-[3px] flex-shrink-0" role="tablist" aria-label="Select ensemble musician">
                            @foreach ($ensembleMusicians as $mIdx => $musician)
                                <button type="button"
                                    data-musician-dot="{{ $mIdx }}"
                                    onclick="musicianGoTo({{ $mIdx }})"
                                    aria-label="Show {{ $musician['name'] }} ({{ $musician['role'] }})"
                                    class="h-1.5 rounded-full transition-all duration-300 {{ $mIdx === 0 ? 'w-3.5 bg-[#D4AF37]' : 'w-1.5 bg-white/25 hover:bg-white/50' }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Structured Programme Highlights Bar -->
            <div class="rounded-xl bg-[#162030] border border-white/[0.08] p-4 sm:p-6 grid sm:grid-cols-3 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-white/[0.08] text-sm">
                <div class="sm:pr-4 space-y-1">
                    <div class="text-[11px] uppercase tracking-[0.16em] font-semibold text-[#E2B96F]">Live Ensemble</div>
                    <div class="text-sm sm:text-base font-semibold text-[#F5F3EE]">3 Main Singers &amp; 9 Live Musicians</div>
                </div>
                <div class="pt-3 sm:pt-0 sm:px-4 space-y-1">
                    <div class="text-[11px] uppercase tracking-[0.16em] font-semibold text-[#E2B96F]">Collection</div>
                    <div class="text-sm sm:text-base font-semibold text-[#F5F3EE]">1970s&ndash;2000s Hindi Cinema &amp; Retro Gems</div>
                </div>
                <div class="pt-3 sm:pt-0 sm:pl-4 space-y-1">
                    <div class="text-[11px] uppercase tracking-[0.16em] font-semibold text-[#E2B96F]">Concert Duration</div>
                    <div class="text-sm sm:text-base font-semibold text-[#F5F3EE]">7:00 PM &ndash; 10:00 PM at Chavara Hall</div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- =======================================================================
     SECTION 3: VYASA VIDYALAYA SCIENCE LAB CAUSE SPREAD (Exact Group Classroom Photo)
     ======================================================================= --}}
<section id="the-cause" class="scroll-mt-16 bg-[#0D141F] text-[#F5F3EE] py-12 sm:py-20 lg:py-24 border-y border-white/[0.06]">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 md:px-10 lg:px-12 xl:px-16 space-y-6 sm:space-y-10">
        <div class="max-w-5xl space-y-3 sm:space-y-4">
            <div class="text-[11px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">The Cause &bull; Supporting Education</div>
            <h2 class="font-serif-display capitalize text-2xl sm:text-5xl font-medium text-[#F5F3EE] leading-[1.38] sm:leading-[1.45] tracking-tight">
                <span class="block">One evening for you.</span>
                <span class="block mt-1.5 sm:mt-3">A brighter tomorrow through education.</span>
            </h2>
        </div>

        <div class="grid lg:grid-cols-12 gap-5 sm:gap-6 lg:gap-8 xl:gap-10 items-stretch">
            <!-- Left 6 cols: Smiling Schoolgirls Group Classroom Photo -->
            <div class="lg:col-span-6">
                <div class="aspect-[16/10] lg:aspect-auto lg:h-full lg:min-h-[26rem] rounded-2xl overflow-hidden border border-white/[0.1] bg-[#162030] shadow-2xl">
                    <img src="{{ asset('images/cause-classroom-group.jpg') }}"
                         alt="Happy school students smiling together over textbooks, representing the Vyasa Vidyalaya Science Lab fundraiser"
                         class="w-full h-full object-cover object-center" />
                </div>
            </div>

            <!-- Right 6 cols: Structured Cause Panel Filling Height Cleanly with Big Headline & Adaptable Button -->
            <div class="lg:col-span-6 rounded-2xl bg-[#162030] border border-white/[0.1] p-4 sm:p-8 flex flex-col justify-between gap-4 sm:gap-6 shadow-xl">
                <div class="space-y-3 sm:space-y-4">
                    <h3 class="font-serif-display text-xl sm:text-3xl font-medium text-[#F5F3EE] leading-[1.42] sm:leading-[1.48]">
                        Equipping a Complete Science Lab for Vyasa Vidyalaya
                    </h3>
                    <p class="text-xs sm:text-[15px] text-[#B8C0CC] leading-relaxed pt-0.5 sm:pt-1">
                        Raag-E-Ishq is more than an evening of music&mdash;it is a dedicated fundraising initiative to build and equip a complete Science Lab for Vyasa Vidyalaya. Hands-on scientific learning sparks curiosity, builds critical thinking, and opens doors to future careers in STEM.
                    </p>
                    <p class="text-xs sm:text-sm text-[#9BA3B0] leading-relaxed">
                        Every ticket reserved and contribution made through this concert goes directly toward setting up modern laboratory equipment, apparatus, and safe learning workstations for the students of Vyasa Vidyalaya.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 sm:pt-4 border-t border-white/[0.08]">
                    <div class="p-3 sm:p-3.5 rounded-xl bg-[#111927] border border-white/[0.08] space-y-1">
                        <div class="text-[10px] uppercase tracking-[0.16em] font-semibold text-[#E2B96F]">Apparatus &amp; Optics</div>
                        <p class="text-xs text-[#9BA3B0] leading-relaxed">Microscopes, glass apparatus, and experiment kits built for everyday classroom use.</p>
                    </div>
                    <div class="p-3 sm:p-3.5 rounded-xl bg-[#111927] border border-white/[0.08] space-y-1">
                        <div class="text-[10px] uppercase tracking-[0.16em] font-semibold text-[#E2B96F]">Safe STEM Benches</div>
                        <p class="text-xs text-[#9BA3B0] leading-relaxed">Dedicated student workstations encouraging practical experimentation and curiosity.</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 sm:gap-4 pt-1">
                    <a href="#donate" class="btn-ivory-primary w-full sm:w-auto inline-flex items-center justify-center gap-3 px-6 sm:px-7 py-3 sm:py-3.5 rounded-lg text-xs sm:text-sm font-semibold transition shadow-lg">
                        <span>Support the Cause</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="#tickets" class="text-xs font-semibold text-[#E2B96F] hover:text-[#F5F3EE] transition text-center sm:text-left py-1">
                        Reserve Concert Seats &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- =======================================================================
     SECTION 5: EXPERIENCE THE MOOD OF THE NIGHT (Unified Header + 4-Card Orbit)
     ======================================================================= --}}
<section id="gallery" class="scroll-mt-16 bg-[#0D141F] text-[#F5F3EE] py-12 sm:py-20 lg:py-24 border-t border-white/[0.06] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 md:px-10 lg:px-12 xl:px-16 space-y-6 sm:space-y-10"
         role="region" aria-roledescription="carousel" aria-label="Raag-E-Ishq Highlights Orbit">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 sm:gap-6 border-b border-white/[0.08] pb-5 sm:pb-6">
            <div class="space-y-3 sm:space-y-4 max-w-2xl">
                <div class="text-[11px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">
                    Gallery Highlights &bull; Orbit Showcase
                </div>
                <h2 class="font-serif-display text-2xl sm:text-5xl font-medium text-[#F5F3EE] leading-[1.38] sm:leading-[1.42]">
                    Experience the Mood of the Night
                </h2>
                <p class="text-xs sm:text-sm text-[#9BA3B0] leading-relaxed pt-1">
                    A glimpse into our vocalists, percussion groove, orchestra strings, and Chavara Hall acoustic setting.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                <a href="{{ route('event.gallery') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-[#D4AF37]/40 bg-[#162030] hover:border-[#D4AF37] text-[#E2B96F] hover:text-white text-xs font-semibold transition">
                    <span>Open Full Gallery</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <button type="button" id="orbit_prev_btn" aria-label="Previous showcase card"
                    class="w-9 h-9 rounded-lg border border-white/[0.16] bg-[#162030] hover:border-[#D4AF37] text-[#9BA3B0] hover:text-[#E2B96F] flex items-center justify-center transition">
                    &larr;
                </button>
                <button type="button" id="orbit_next_btn" aria-label="Next showcase card"
                    class="w-9 h-9 rounded-lg border border-white/[0.16] bg-[#162030] hover:border-[#D4AF37] text-[#9BA3B0] hover:text-[#E2B96F] flex items-center justify-center transition">
                    &rarr;
                </button>
            </div>
        </div>

        <div id="orbit_fan_stage" class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
            <!-- Card 0: Cool Blue Frontline Stage -->
            <article role="group" aria-roledescription="slide" aria-label="1 of 4: The Frontline"
                data-orbit-idx="0" onclick="orbitGoTo(0)"
                class="orbit-gallery-card cursor-pointer relative h-48 sm:h-64 lg:h-80 rounded-xl overflow-hidden bg-[#162030] border border-white/[0.1] p-3.5 sm:p-5 flex flex-col justify-between transition duration-300 shadow-lg">
                <img src="{{ asset('images/hero-stage-blue.jpg') }}" alt="Live band frontline performing under blue concert stage beams"
                     class="absolute inset-0 w-full h-full object-cover object-center opacity-85" />
                <div class="absolute inset-0 bg-gradient-to-b from-[#0D141F]/70 via-transparent to-[#0D141F]/95"></div>
                <div class="relative z-10 flex items-center justify-between gap-2 text-xs font-semibold text-[#F5F3EE]">
                    <span class="font-serif-display text-sm sm:text-base leading-tight">The Frontline</span>
                    <span class="font-mono text-[#9BA3B0]">01</span>
                </div>
                <div class="relative z-10 text-[11px] sm:text-xs text-[#F5F3EE] font-medium">
                    Lead Vocals &amp; Guitar
                </div>
            </article>

            <!-- Card 1 -->
            <article role="group" aria-roledescription="slide" aria-label="2 of 4: The Rhythm Section"
                data-orbit-idx="1" onclick="orbitGoTo(1)"
                class="orbit-gallery-card cursor-pointer relative h-48 sm:h-64 lg:h-80 rounded-xl overflow-hidden bg-[#162030] border border-white/[0.1] p-3.5 sm:p-5 flex flex-col justify-between transition duration-300 shadow-lg">
                <img src="{{ asset('images/band-card-rhythm.jpg') }}" alt="Tabla, drums and concert groove section"
                     class="absolute inset-0 w-full h-full object-cover object-[center_20%] opacity-85" />
                <div class="absolute inset-0 bg-gradient-to-b from-[#0D141F]/70 via-transparent to-[#0D141F]/95"></div>
                <div class="relative z-10 flex items-center justify-between gap-2 text-xs font-semibold text-[#F5F3EE]">
                    <span class="font-serif-display text-sm sm:text-base leading-tight">The Rhythm Section</span>
                    <span class="font-mono text-[#9BA3B0]">02</span>
                </div>
                <div class="relative z-10 text-[11px] sm:text-xs text-[#F5F3EE] font-medium">
                    Tabla, Drums &amp; Groove
                </div>
            </article>

            <!-- Card 2 -->
            <article role="group" aria-roledescription="slide" aria-label="3 of 4: The Live Band"
                data-orbit-idx="2" onclick="orbitGoTo(2)"
                class="orbit-gallery-card cursor-pointer relative h-48 sm:h-64 lg:h-80 rounded-xl overflow-hidden bg-[#162030] border border-white/[0.1] p-3.5 sm:p-5 flex flex-col justify-between transition duration-300 shadow-lg">
                <img src="{{ asset('images/band-card-ensemble.jpg') }}" alt="Full acoustic orchestra strings, keys and flute ensemble"
                     class="absolute inset-0 w-full h-full object-cover object-[center_25%] opacity-85" />
                <div class="absolute inset-0 bg-gradient-to-b from-[#0D141F]/70 via-transparent to-[#0D141F]/95"></div>
                <div class="relative z-10 flex items-center justify-between gap-2 text-xs font-semibold text-[#F5F3EE]">
                    <span class="font-serif-display text-sm sm:text-base leading-tight">The Live Band</span>
                    <span class="font-mono text-[#9BA3B0]">03</span>
                </div>
                <div class="relative z-10 text-[11px] sm:text-xs text-[#F5F3EE] font-medium">
                    Strings, Keys &amp; Ensemble
                </div>
            </article>

            <!-- Card 3 -->
            <article role="group" aria-roledescription="slide" aria-label="4 of 4: Chavara Hall"
                data-orbit-idx="3" onclick="orbitGoTo(3)"
                class="orbit-gallery-card cursor-pointer relative h-48 sm:h-64 lg:h-80 rounded-xl overflow-hidden bg-[#162030] border border-white/[0.1] p-3.5 sm:p-5 flex flex-col justify-between transition duration-300 shadow-lg">
                <img src="{{ asset('images/hero-grand-doors-hall.jpg') }}" alt="Chavara Hall illuminated auditorium in Kochi"
                     class="absolute inset-0 w-full h-full object-cover object-center opacity-85" />
                <div class="absolute inset-0 bg-gradient-to-b from-[#0D141F]/70 via-transparent to-[#0D141F]/95"></div>
                <div class="relative z-10 flex items-center justify-between gap-2 text-xs font-semibold text-[#F5F3EE]">
                    <span class="font-serif-display text-sm sm:text-base leading-tight">Chavara Hall</span>
                    <span class="font-mono text-[#9BA3B0]">04</span>
                </div>
                <div class="relative z-10 text-[11px] sm:text-xs text-[#F5F3EE] font-medium">
                    Near South Railway Station, Kochi
                </div>
            </article>
        </div>

        <div class="sr-only" id="orbit_status_text" role="status" aria-live="polite">Card 1 of 4 &bull; The Frontline</div>
    </div>
</section>


{{-- =======================================================================
     SECTION 6: CHAVARA AUDITORIUM THEATRE SEAT MAP & CATEGORIES (#tickets)
     ======================================================================= --}}
@php
    $platinumCat = $categories->first(fn($c) => str_contains(strtolower($c->name), 'platinum'));
    $goldCat = $categories->first(fn($c) => str_contains(strtolower($c->name), 'gold'));
    $silverCat = $categories->first(fn($c) => str_contains(strtolower($c->name), 'silver'));
    $bronzeCat = $categories->first(fn($c) => str_contains(strtolower($c->name), 'bronze'));
@endphp

<style>
    .musician-coverflow-card {
        position: absolute;
        left: 50%;
        top: 50%;
        width: clamp(128px, 56%, 195px);
        height: 86%;
        max-height: 292px;
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.55s ease, filter 0.55s ease, border-color 0.45s ease;
        will-change: transform, opacity;
        user-select: none;
    }
    @media (prefers-reduced-motion: reduce) {
        .musician-coverflow-card {
            transition: none !important;
        }
    }
    .auditorium-map-stage {
        container-type: inline-size;
    }
    .auditorium-map-inner {
        width: 100%;
        max-width: 1060px;
        margin-inline: auto;
    }
    .auditorium-map-inner[data-wing-view="both"] {
        min-width: 650px;
    }
    .auditorium-map-inner[data-wing-view="left"],
    .auditorium-map-inner[data-wing-view="right"] {
        min-width: 0;
        width: 100%;
    }
    .seat-map-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: clamp(3px, 0.7cqw, 8px);
    }
    .seat-row-label {
        width: clamp(26px, 3.8cqw, 44px);
        flex-shrink: 0;
        text-align: center;
    }
    @media (max-width: 767px) {
        .auditorium-map-inner[data-wing-view="both"] .seat-row-label-left {
            position: sticky;
            left: 0;
            z-index: 15;
            background-color: #0D1522;
            padding-right: 3px;
            box-shadow: 4px 0 8px rgba(13, 21, 34, 0.95);
        }
        .auditorium-map-inner[data-wing-view="both"] .seat-row-label-right {
            position: sticky;
            right: 0;
            z-index: 15;
            background-color: #0D1522;
            padding-left: 3px;
            box-shadow: -4px 0 8px rgba(13, 21, 34, 0.95);
        }
        .auditorium-map-inner[data-wing-view="both"] .seat-sticky-banner {
            position: sticky;
            left: 0;
            width: 100cqw;
            max-width: 100%;
        }
    }
    .seat-wing {
        flex: 1 1 0%;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: clamp(2px, 0.42cqw, 5px);
    }
    .seat-aisle {
        width: clamp(12px, 3.1cqw, 36px);
        align-self: stretch;
        flex-shrink: 0;
    }
    .seat-btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 600;
        transition: transform 0.14s ease, background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        user-select: none;
    }
    .seat-btn-regular {
        width: clamp(19px, 3.05cqw, 31px);
        height: clamp(22px, 3.0cqw, 29px);
        border-radius: clamp(4px, 0.65cqw, 7px) clamp(4px, 0.65cqw, 7px) 4px 4px;
        font-size: clamp(8.5px, 0.95cqw, 10.5px);
        border-width: 1px;
        box-shadow: inset 0 -2px 0 rgba(0, 0, 0, 0.28);
    }
    .seat-btn-sofa {
        width: clamp(26px, 4.4cqw, 46px);
        height: clamp(28px, 3.6cqw, 37px);
        border-radius: clamp(7px, 1cqw, 11px) clamp(7px, 1cqw, 11px) 5px 5px;
        font-size: clamp(9px, 1cqw, 11px);
        border-width: 1.5px;
        box-shadow: inset 0 -3px 0 rgba(0, 0, 0, 0.35), 0 3px 10px rgba(212, 175, 55, 0.14);
    }
    @media (max-width: 767px) {
        .auditorium-map-inner[data-wing-view="left"] .seat-wing-right,
        .auditorium-map-inner[data-wing-view="right"] .seat-wing-left,
        .auditorium-map-inner[data-wing-view="left"] .seat-aisle,
        .auditorium-map-inner[data-wing-view="right"] .seat-aisle,
        .auditorium-map-inner[data-wing-view="left"] .seat-row-label-right,
        .auditorium-map-inner[data-wing-view="right"] .seat-row-label-left,
        .auditorium-map-inner[data-wing-view="left"] .seat-exit-right,
        .auditorium-map-inner[data-wing-view="right"] .seat-exit-left {
            display: none;
        }
        .auditorium-map-inner[data-wing-view="left"] .seat-wing-left,
        .auditorium-map-inner[data-wing-view="right"] .seat-wing-right {
            gap: 3px;
        }
        .auditorium-map-inner[data-wing-view="left"] .seat-btn-regular,
        .auditorium-map-inner[data-wing-view="right"] .seat-btn-regular {
            width: calc((100% - 11 * 3px) / 12);
            max-width: 34px;
            height: clamp(24px, 7.5vw, 31px);
            font-size: clamp(8.5px, 2.5vw, 10.5px);
        }
        .auditorium-map-inner[data-wing-view="left"] .seat-btn-sofa,
        .auditorium-map-inner[data-wing-view="right"] .seat-btn-sofa {
            width: calc((100% - 6 * 4px) / 7);
            max-width: 48px;
            height: clamp(28px, 8.5vw, 36px);
            font-size: clamp(9px, 2.7vw, 11px);
        }
    }
    @media (min-width: 768px) {
        .auditorium-map-inner[data-wing-view="both"] {
            min-width: 0 !important;
            width: 100%;
        }
    }
    .seat-btn-available:hover:not(:disabled) {
        transform: translateY(-2px);
    }
    .seat-tier-platinum.seat-btn-available {
        background-color: #162B4D;
        border-color: rgba(96, 165, 250, 0.72);
        color: #DBEAFE;
    }
    .seat-tier-platinum.seat-btn-sofa.seat-btn-available {
        background: linear-gradient(180deg, #1D3E72 0%, #112445 100%);
        border-color: rgba(147, 197, 253, 0.85);
        color: #EFF6FF;
        box-shadow: inset 0 -3px 0 rgba(0, 0, 0, 0.35), 0 3px 10px rgba(59, 130, 246, 0.22);
    }
    .seat-tier-gold.seat-btn-available {
        background-color: #292110;
        border-color: rgba(212, 175, 55, 0.68);
        color: #EBD383;
    }
    .seat-tier-silver.seat-btn-available {
        background: linear-gradient(180deg, #374151 0%, #1F2937 100%);
        border-color: rgba(203, 213, 225, 0.72);
        color: #F1F5F9;
    }
    .seat-tier-bronze.seat-btn-available {
        background-color: #2B1A12;
        border-color: rgba(184, 115, 68, 0.68);
        color: #FDBA74;
    }
    .seat-btn.is-selected {
        font-weight: 800;
        transform: translateY(-2px) scale(1.06);
        z-index: 2;
    }
    .seat-tier-platinum.is-selected {
        background: linear-gradient(135deg, #60A5FA 0%, #2563EB 60%, #1D4ED8 100%) !important;
        border-color: #DBEAFE !important;
        color: #FFFFFF !important;
        box-shadow: 0 0 13px rgba(59, 130, 246, 0.65);
    }
    .seat-tier-gold.is-selected {
        background: linear-gradient(135deg, #FDE68A 0%, #D4AF37 60%, #B48218 100%) !important;
        border-color: #FFF7D6 !important;
        color: #090E16 !important;
        box-shadow: 0 0 13px rgba(212, 175, 55, 0.6);
    }
    .seat-tier-silver.is-selected {
        background: linear-gradient(135deg, #F8FAFC 0%, #CBD5E1 55%, #94A3B8 100%) !important;
        border-color: #FFFFFF !important;
        color: #0F172A !important;
        box-shadow: 0 0 13px rgba(226, 232, 240, 0.65);
    }
    .seat-tier-bronze.is-selected {
        background: linear-gradient(135deg, #D98245 0%, #B45324 60%, #8C3B14 100%) !important;
        border-color: #FED7AA !important;
        color: #FFFFFF !important;
        box-shadow: 0 0 13px rgba(196, 125, 78, 0.6);
    }
    .seat-btn-reserved {
        background-color: #1F1218;
        background-image: repeating-linear-gradient(
            -45deg,
            transparent,
            transparent 3px,
            rgba(180, 65, 85, 0.2) 3px,
            rgba(180, 65, 85, 0.2) 6px
        );
        border-color: rgba(180, 65, 85, 0.48);
        color: rgba(244, 163, 177, 0.55);
        cursor: not-allowed;
    }
    .seat-btn-occupied {
        background-color: #0B1018;
        border-color: rgba(255, 255, 255, 0.08);
        color: #475569;
        cursor: not-allowed;
        opacity: 0.65;
    }
    .auditorium-aisle-carpet {
        background: linear-gradient(180deg, rgba(120, 22, 38, 0.85) 0%, rgba(82, 13, 25, 0.92) 100%);
        border-left: 1px solid rgba(212, 175, 55, 0.28);
        border-right: 1px solid rgba(212, 175, 55, 0.28);
    }
    .auditorium-landing-carpet {
        background: linear-gradient(90deg, rgba(82, 13, 25, 0.88) 0%, rgba(125, 24, 42, 0.95) 50%, rgba(82, 13, 25, 0.88) 100%);
        border-top: 1px solid rgba(212, 175, 55, 0.35);
        border-bottom: 1px solid rgba(212, 175, 55, 0.35);
    }
    @keyframes bookingTimeGlowPulse {
        0%, 100% {
            border-color: rgba(212, 175, 55, 0.35);
            box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.14);
        }
        50% {
            border-color: rgba(226, 185, 111, 0.88);
            box-shadow: 0 0 18px rgba(212, 175, 55, 0.28);
        }
    }
    @keyframes bookingTimeSheen {
        0% { transform: translateX(-140%) skewX(-18deg); }
        60%, 100% { transform: translateX(250%) skewX(-18deg); }
    }
    @keyframes bookingTimeMarquee {
        0% { transform: translate3d(0, 0, 0); }
        100% { transform: translate3d(-50%, 0, 0); }
    }
    .booking-time-loop {
        position: relative;
        overflow: hidden;
    }
    .booking-time-loop::after {
        content: '';
        position: absolute;
        inset: 0 auto 0 0;
        width: 42%;
        background: linear-gradient(90deg, transparent, rgba(226, 185, 111, 0.18), transparent);
        pointer-events: none;
    }
    .booking-time-viewport {
        overflow: hidden;
        mask-image: linear-gradient(90deg, transparent 0%, #000 8%, #000 92%, transparent 100%);
        -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 8%, #000 92%, transparent 100%);
    }
    .booking-time-track {
        display: flex;
        width: max-content;
        white-space: nowrap;
        will-change: transform;
    }
    @media (prefers-reduced-motion: no-preference) {
        .booking-time-loop {
            animation: bookingTimeGlowPulse 3.2s ease-in-out infinite;
        }
        .booking-time-loop::after {
            animation: bookingTimeSheen 4s ease-in-out infinite;
        }
        .booking-time-track {
            animation: bookingTimeMarquee 10.5s linear infinite;
        }
        .booking-time-loop:hover .booking-time-track {
            animation-play-state: paused;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .booking-time-loop,
        .booking-time-loop::after,
        .booking-time-track {
            animation: none !important;
        }
        .booking-time-clone {
            display: none !important;
        }
        .booking-time-viewport {
            mask-image: none;
            -webkit-mask-image: none;
        }
    }
</style>

<section id="tickets" class="scroll-mt-16 bg-[#111927] text-[#F5F3EE] py-12 sm:py-20 lg:py-24 border-t border-white/[0.06]">
    <div class="max-w-7xl mx-auto px-2.5 sm:px-8 md:px-10 lg:px-12 xl:px-16 space-y-6 sm:space-y-10">
        <!-- Section Header -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 px-1.5 sm:px-0">
            <div class="space-y-2.5 sm:space-y-3 max-w-2xl">
                <div class="text-[11px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">Tickets &amp; Theatre Seating</div>
                <h2 class="font-serif-display text-2xl sm:text-5xl font-medium text-[#F5F3EE] leading-[1.32] sm:leading-[1.32]">Reserve Your Seats</h2>
                <p class="text-xs sm:text-sm text-[#9BA3B0] leading-relaxed">
                    Select your exact seats on the Chavara Auditorium seating map below. Click any category card to spotlight that section, or tap seats directly.
                </p>
            </div>
            <div class="booking-time-loop inline-flex items-center gap-2.5 w-full sm:w-auto self-start lg:self-auto px-3.5 py-2 rounded-xl bg-[#162030] border border-[#D4AF37]/35 text-xs text-[#E2B96F] font-semibold max-w-full">
                <span class="relative flex h-2 w-2 flex-shrink-0" aria-hidden="true">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#E2B96F] opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-[#D4AF37]"></span>
                </span>
                <svg class="w-4 h-4 text-[#D4AF37] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                </svg>
                <div class="booking-time-viewport flex-1 min-w-0 sm:flex-none sm:w-[255px]">
                    <div class="booking-time-track">
                        <span class="pr-5">Booking Time: 9:00 AM &ndash; 9:00 PM IST <span class="text-[#9BA3B0]/70 mx-2">&bull;</span></span>
                        <span class="pr-5 booking-time-clone" aria-hidden="true">Booking Time: 9:00 AM &ndash; 9:00 PM IST <span class="text-[#9BA3B0]/70 mx-2">&bull;</span></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Category Overview Cards (2x2 structured grid on mobile, 4 cols on desktop) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 px-1.5 sm:px-0">
            @foreach ($categories as $cat)
                @php
                    $lower = strtolower($cat->name);
                    $tierKey = str_contains($lower, 'platinum')
                        ? 'platinum'
                        : (str_contains($lower, 'gold') ? 'gold' : (str_contains($lower, 'silver') ? 'silver' : 'bronze'));
                    $badgeCls = match ($tierKey) {
                        'platinum' => 'bg-[#2563EB] text-white border border-[#60A5FA]/60',
                        'gold' => 'bg-[#D4AF37] text-[#0D141F]',
                        'silver' => 'bg-gradient-to-r from-[#E2E8F0] via-[#CBD5E1] to-[#94A3B8] text-[#0F172A] border border-[#F8FAFC]/70',
                        default => 'bg-[#B45324] text-white border border-[#FDBA74]/45',
                    };
                    $cardPickBtnCls = match ($tierKey) {
                        'platinum' => 'bg-[#162B4D] hover:bg-[#2563EB] text-[#DBEAFE] hover:text-white border border-[#60A5FA]/55',
                        'gold' => 'bg-[#292110] hover:bg-[#D4AF37] text-[#EBD383] hover:text-[#0D141F] border border-[#D4AF37]/60',
                        'silver' => 'bg-[#252E3D] hover:bg-[#CBD5E1] text-[#E2E8F0] hover:text-[#0F172A] border border-[#CBD5E1]/55',
                        default => 'bg-[#2B1A12] hover:bg-[#B45324] text-[#FDBA74] hover:text-white border border-[#C47D4E]/60',
                    };
                    $cardHoverBorderCls = match ($tierKey) {
                        'platinum' => 'hover:border-[#60A5FA]/80',
                        'gold' => 'hover:border-[#D4AF37]/80',
                        'silver' => 'hover:border-[#CBD5E1]/80',
                        default => 'hover:border-[#C47D4E]/80',
                    };
                @endphp
                <div data-tier-card="{{ $cat->id }}"
                     data-tier-key="{{ $tierKey }}"
                     onclick="{{ !$cat->is_sold_out ? 'selectCategory(' . $cat->id . ')' : '' }}"
                     class="scroll-reveal motion-card-lift relative rounded-xl border border-white/[0.1] bg-[#162030] p-3.5 sm:p-5 flex flex-col justify-between transition {{ !$cat->is_sold_out ? 'cursor-pointer ' . $cardHoverBorderCls : 'opacity-60 cursor-not-allowed' }}">
                    <div class="space-y-1.5 sm:space-y-2.5 text-center">
                        <div class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2">
                            <span class="inline-block px-2.5 sm:px-3 py-0.5 rounded text-[9.5px] sm:text-[10px] font-bold tracking-widest uppercase {{ $badgeCls }}">
                                {{ $cat->name }}
                            </span>
                            <span id="card_selected_badge_{{ $cat->id }}" class="hidden px-2 py-0.5 rounded-full text-[9.5px] sm:text-[10px] font-bold {{ $badgeCls }}"></span>
                        </div>

                        <div class="font-serif-display text-2xl sm:text-3xl font-medium text-[#F5F3EE] leading-[1.25] sm:leading-[1.3]">
                            {{ $cat->formatted_price }}
                        </div>

                        <p class="text-[10.5px] sm:text-[11px] text-[#9BA3B0] sm:min-h-[2rem] leading-snug">
                            {{ $cat->description }}
                        </p>

                        @if ($cat->is_sold_out)
                            <span class="inline-block px-2 py-0.5 rounded bg-white/10 text-[#F5F3EE] text-[10px] font-semibold">Sold Out</span>
                        @elseif ($cat->low_availability)
                            <span class="inline-block px-2 py-0.5 rounded bg-[#D4AF37]/15 border border-[#D4AF37]/40 text-[#E2B96F] text-[10px] font-semibold">
                                Only {{ $cat->available }} left
                            </span>
                        @else
                            <span class="inline-block text-[10px] font-mono text-[#9BA3B0]">
                                {{ $cat->available }} seats available
                            </span>
                        @endif
                    </div>

                    <button type="button"
                        data-tier-card-btn="{{ $cat->id }}"
                        onclick="event.stopPropagation(); selectCategory({{ $cat->id }})"
                        {{ $cat->is_sold_out ? 'disabled' : '' }}
                        class="mt-3 sm:mt-4 w-full py-2 px-2 sm:px-3 rounded-lg text-[11px] sm:text-xs font-semibold transition leading-tight {{ $cat->is_sold_out ? 'bg-white/5 text-[#727C8C]' : $cardPickBtnCls }}">
                        {{ $cat->is_sold_out ? 'Sold Out' : 'Pick ' . $cat->name }}
                    </button>
                </div>
            @endforeach
        </div>

        <!-- Full-Width Interactive Chavara Auditorium Theatre Seat Map -->
        <div id="auditorium_seat_map" class="scroll-mt-20 rounded-2xl bg-[#0D1522] border border-white/[0.12] p-3 sm:p-5 lg:p-7 space-y-4 sm:space-y-5 shadow-2xl">
            <!-- Top Filter Tabs & Legend -->
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-4 border-b border-white/[0.08]">
                <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter seats by category">
                    <button type="button"
                        data-tier-filter="ALL"
                        data-tier-key="all"
                        onclick="filterSeatMap('ALL')"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#F5F3EE] text-[#0D141F] border-white">
                        All Sections
                    </button>
                    @foreach ($categories as $cat)
                        @php
                            $fLower = strtolower($cat->name);
                            $fKey = str_contains($fLower, 'platinum')
                                ? 'platinum'
                                : (str_contains($fLower, 'gold') ? 'gold' : (str_contains($fLower, 'silver') ? 'silver' : 'bronze'));
                        @endphp
                        <button type="button"
                            data-tier-filter="{{ $cat->id }}"
                            data-tier-key="{{ $fKey }}"
                            onclick="selectCategory({{ $cat->id }})"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#162030] text-[#F5F3EE] border-white/[0.12] hover:border-white/35">
                            {{ $cat->name }} ({{ $cat->formatted_price }})
                        </button>
                    @endforeach
                </div>

                <!-- Legend -->
                <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-x-3 gap-y-2 sm:gap-3.5 text-[10.5px] sm:text-[11px] text-[#B8C0CC]">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3.5 h-3.5 rounded-t-md rounded-b-sm bg-[#2563EB] border border-[#93C5FD] flex-shrink-0"></span>
                        <span>Platinum (Blue)</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3.5 h-3.5 rounded-t-md rounded-b-sm bg-[#D4AF37] border border-[#FFF7D6] flex-shrink-0"></span>
                        <span>Gold</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3.5 h-3.5 rounded-t-md rounded-b-sm bg-gradient-to-br from-[#F1F5F9] via-[#CBD5E1] to-[#94A3B8] border border-[#F8FAFC] flex-shrink-0"></span>
                        <span>Silver</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3.5 h-3.5 rounded-t-md rounded-b-sm bg-[#B45324] border border-[#FED7AA] flex-shrink-0"></span>
                        <span>Bronze (Brown)</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3.5 h-3.5 rounded-t-md rounded-b-sm seat-btn-reserved border flex-shrink-0"></span>
                        <span>Reserved</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3.5 h-3.5 rounded-t-md rounded-b-sm seat-btn-occupied border flex-shrink-0"></span>
                        <span>Booked / Held</span>
                    </span>
                </div>
            </div>

            <!-- Mobile Flexible Wing Switcher (Zero-Scroll Left/Right Fit or Compact Full Hall) -->
            <div class="md:hidden flex flex-col gap-2 bg-[#162030] border border-[#D4AF37]/25 rounded-xl p-2.5">
                <div class="flex flex-wrap items-center justify-between gap-1.5 text-[11px] text-[#E2B96F]">
                    <span id="mobile_map_hint">Swipe sideways or pick Left / Right wing to fit</span>
                    <span class="font-mono text-[10px] text-[#9BA3B0] whitespace-nowrap">A: 7+7 | B&ndash;S: 12+12</span>
                </div>
                <div class="grid grid-cols-3 gap-1.5" role="group" aria-label="Mobile seat map view">
                    <button type="button" data-wing-btn="both" aria-pressed="true" onclick="setSeatMapWing('both')"
                        class="px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition bg-[#F5F3EE] text-[#0D141F] border-white shadow-sm">
                        Full Hall
                    </button>
                    <button type="button" data-wing-btn="left" aria-pressed="false" onclick="setSeatMapWing('left')"
                        class="px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition bg-[#0D1522] text-[#B8C0CC] border-white/[0.14] hover:border-[#D4AF37]/50">
                        Left (1&ndash;12)
                    </button>
                    <button type="button" data-wing-btn="right" aria-pressed="false" onclick="setSeatMapWing('right')"
                        class="px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition bg-[#0D1522] text-[#B8C0CC] border-white/[0.14] hover:border-[#D4AF37]/50">
                        Right (13&ndash;24)
                    </button>
                </div>
            </div>

            <!-- Responsive Auditorium Theatre Map Container -->
            <div class="auditorium-map-stage w-full">
                <div class="overflow-x-auto pb-2">
                    <div id="auditorium_map_inner" data-wing-view="both" class="auditorium-map-inner space-y-1.5 sm:space-y-2">
                        <!-- Exits Header Row matching Reference Diagram (High-Visibility Red Exit Way) -->
                        <div class="seat-sticky-banner flex flex-wrap sm:flex-nowrap items-center justify-between gap-2 px-1 pb-2 text-[9.5px] sm:text-[10px] font-bold uppercase tracking-[0.14em] sm:tracking-[0.2em]">
                            <span class="seat-exit-left inline-flex items-center gap-1 px-2.5 sm:px-3 py-1 rounded-md border border-[#F87171]/80 bg-[#991B1B]/95 text-[#FEF2F2] shadow-[0_0_12px_rgba(239,68,68,0.3)] whitespace-nowrap">
                                &larr; EXIT WAY
                            </span>
                            <span class="order-first sm:order-none w-full sm:w-auto text-center text-[#9BA3B0]">Chavara Auditorium &bull; Rows A&ndash;S + VIP Sofa</span>
                            <span class="seat-exit-right inline-flex items-center gap-1 px-2.5 sm:px-3 py-1 rounded-md border border-[#F87171]/80 bg-[#991B1B]/95 text-[#FEF2F2] shadow-[0_0_12px_rgba(239,68,68,0.3)] whitespace-nowrap">
                                EXIT WAY &rarr;
                            </span>
                        </div>

                        <!-- Rows (A at top -> S + SOFA at bottom near Stage) -->
                        @foreach ($seatMap['rows'] as $row)
                            @php
                                $rowCatName = strtolower($row['category_name']);
                                $tierClass = str_contains($rowCatName, 'platinum')
                                    ? 'seat-tier-platinum'
                                    : (str_contains($rowCatName, 'gold')
                                        ? 'seat-tier-gold'
                                        : (str_contains($rowCatName, 'silver') ? 'seat-tier-silver' : 'seat-tier-bronze'));
                                $isSofa = $row['seat_type'] === \App\Models\HallSeat::TYPE_SOFA;
                            @endphp

                            @if ($row['section_start'] && $row['section_title'])
                                <div data-section-banner="{{ $row['category_id'] }}" class="seat-sticky-banner scroll-mt-24 pt-3 pb-1 flex items-center gap-2 sm:gap-3">
                                    <div class="h-px flex-1 bg-white/[0.08]"></div>
                                    <span data-section-pill="{{ $row['category_id'] }}" class="text-[9px] sm:text-[10px] font-bold uppercase tracking-[0.08em] sm:tracking-[0.18em] px-2.5 sm:px-3 py-0.5 rounded-full bg-[#162030] border border-white/[0.12] transition-all text-center leading-snug sm:whitespace-nowrap {{ str_contains($rowCatName, 'platinum') ? 'text-[#93C5FD]' : (str_contains($rowCatName, 'gold') ? 'text-[#E2B96F]' : (str_contains($rowCatName, 'silver') ? 'text-[#E2E8F0]' : 'text-[#FDBA74]')) }}">
                                        {{ $row['section_title'] }} &bull; ₹{{ number_format($row['price_paise'] / 100, 0) }}
                                    </span>
                                    <div class="h-px flex-1 bg-white/[0.08]"></div>
                                </div>
                            @endif

                            <div data-seat-row="{{ $row['row_label'] }}"
                                 data-row-category="{{ $row['category_id'] }}"
                                 class="seat-map-row scroll-mt-24 transition-all duration-200 {{ $isSofa ? 'pt-2 pb-1' : '' }}">
                                <!-- Left Row Label -->
                                <div class="seat-row-label seat-row-label-left">
                                    <span class="inline-flex items-center justify-center w-full py-1 rounded {{ $isSofa ? 'bg-[#3C2D12] border border-[#E2B96F]/55 text-[#FDE68A]' : 'bg-[#162030] border border-white/[0.1] text-[#E2B96F]' }} text-[9px] sm:text-[10px] font-bold tracking-wider">
                                        {{ $row['display_row'] }}
                                    </span>
                                </div>

                                <!-- Left Seat Block (right-aligned against center aisle so Row A aligns with B–S) -->
                                <div class="seat-wing seat-wing-left justify-end">
                                    @foreach ($row['left_seats'] as $seat)
                                        @php
                                            $state = $seat['status'];
                                            $isAvailable = $state === 'AVAILABLE';
                                            $stateClass = $state === 'RESERVED'
                                                ? 'seat-btn-reserved'
                                                : ($isAvailable ? 'seat-btn-available' : 'seat-btn-occupied');
                                            $title = $seat['label'] . ' (' . $seat['category_name'] . ') — ' . ($state === 'RESERVED' ? 'Reserved (Unavailable)' : ($state === 'AVAILABLE' ? '₹' . number_format($seat['price_paise'] / 100, 0) . ' • Click to select' : ($isSofa ? 'Front Sofa — Fully Booked' : 'Already booked / held')));
                                        @endphp
                                        <button type="button"
                                            data-seat-code="{{ $seat['code'] }}"
                                            data-seat-label="{{ $seat['label'] }}"
                                            data-seat-cat="{{ $seat['category_id'] }}"
                                            data-seat-cat-name="{{ $seat['category_name'] }}"
                                            data-seat-price="{{ $seat['price_paise'] }}"
                                            data-seat-status="{{ $state }}"
                                            aria-label="{{ $title }}"
                                            aria-pressed="false"
                                            title="{{ $title }}"
                                            {{ !$isAvailable ? 'disabled' : '' }}
                                            onclick="{{ $isAvailable ? "toggleSeatSelection('" . $seat['code'] . "')" : '' }}"
                                            class="seat-btn {{ $isSofa ? 'seat-btn-sofa' : 'seat-btn-regular' }} {{ $tierClass }} {{ $stateClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E2B96F]">
                                            @if ($state === 'RESERVED')
                                                <span class="text-[8.5px] sm:text-[9px] tracking-tighter">R</span>
                                            @elseif (!$isAvailable)
                                                <span>&times;</span>
                                            @else
                                                <span>{{ $seat['num'] }}</span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>

                                <!-- Center Red Carpet Aisle -->
                                <div class="seat-aisle auditorium-aisle-carpet rounded-sm flex items-center justify-center" aria-hidden="true">
                                    <span class="text-[8px] font-bold uppercase tracking-widest text-[#F5D0A9]/35">
                                        {{ $isSofa ? '★' : '' }}
                                    </span>
                                </div>

                                <!-- Right Seat Block (left-aligned against center aisle so Row A aligns with B–S) -->
                                <div class="seat-wing seat-wing-right justify-start">
                                    @foreach ($row['right_seats'] as $seat)
                                        @php
                                            $state = $seat['status'];
                                            $isAvailable = $state === 'AVAILABLE';
                                            $stateClass = $state === 'RESERVED'
                                                ? 'seat-btn-reserved'
                                                : ($isAvailable ? 'seat-btn-available' : 'seat-btn-occupied');
                                            $title = $seat['label'] . ' (' . $seat['category_name'] . ') — ' . ($state === 'RESERVED' ? 'Reserved (Unavailable)' : ($state === 'AVAILABLE' ? '₹' . number_format($seat['price_paise'] / 100, 0) . ' • Click to select' : ($isSofa ? 'Front Sofa — Fully Booked' : 'Already booked / held')));
                                        @endphp
                                        <button type="button"
                                            data-seat-code="{{ $seat['code'] }}"
                                            data-seat-label="{{ $seat['label'] }}"
                                            data-seat-cat="{{ $seat['category_id'] }}"
                                            data-seat-cat-name="{{ $seat['category_name'] }}"
                                            data-seat-price="{{ $seat['price_paise'] }}"
                                            data-seat-status="{{ $state }}"
                                            aria-label="{{ $title }}"
                                            aria-pressed="false"
                                            title="{{ $title }}"
                                            {{ !$isAvailable ? 'disabled' : '' }}
                                            onclick="{{ $isAvailable ? "toggleSeatSelection('" . $seat['code'] . "')" : '' }}"
                                            class="seat-btn {{ $isSofa ? 'seat-btn-sofa' : 'seat-btn-regular' }} {{ $tierClass }} {{ $stateClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E2B96F]">
                                            @if ($state === 'RESERVED')
                                                <span class="text-[8.5px] sm:text-[9px] tracking-tighter">R</span>
                                            @elseif (!$isAvailable)
                                                <span>&times;</span>
                                            @else
                                                <span>{{ $seat['num'] }}</span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>

                                <!-- Right Row Label (always rendered so row letters remain visible on the right edge on phones too) -->
                                <div class="seat-row-label seat-row-label-right">
                                    <span class="inline-flex items-center justify-center w-full py-1 rounded {{ $isSofa ? 'bg-[#3C2D12] border border-[#E2B96F]/55 text-[#FDE68A]' : 'bg-[#162030] border border-white/[0.1] text-[#E2B96F]' }} text-[9px] sm:text-[10px] font-bold tracking-wider">
                                        {{ $row['display_row'] }}
                                    </span>
                                </div>
                            </div>

                            @if ($row['landing_after'])
                                <div class="py-1.5 sm:py-2 my-1 auditorium-landing-carpet rounded-md flex items-center text-[9px] sm:text-[10px] font-bold uppercase tracking-[0.25em] sm:tracking-[0.45em] text-[#F5D0A9]/90 shadow-inner">
                                    <span class="seat-sticky-banner w-full text-center">LANDING &bull; CROSS AISLE</span>
                                </div>
                            @endif
                        @endforeach

                        <!-- Bottom Stage & Orchestra Banner Matching Image 1 Screen/Stage -->
                        <div class="seat-sticky-banner pt-4 px-1">
                            <div class="w-full sm:w-5/6 mx-auto py-3 rounded-t-md rounded-b-3xl bg-gradient-to-b from-[#254A7A] to-[#162D4D] text-[#F5F3EE] text-center shadow-[0_10px_30px_rgba(37,99,235,0.28)] border border-[#60A5FA]/40">
                                <div class="text-[11px] sm:text-xs font-bold tracking-[0.28em] sm:tracking-[0.35em] uppercase text-[#FFF3C4]">Stage &bull; Orchestra</div>
                                <div class="text-[9.5px] sm:text-[10px] text-[#BFDBFE] tracking-wide mt-0.5 px-2">Live Band Performance Area (Closest View: Front Sofa &amp; Row S)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Selected Seats Action Dock -->
            <div class="pt-4 border-t border-white/[0.1] flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-semibold text-[#F5F3EE]">Selected Seats (<span id="map_selected_count" class="font-mono text-[#E2B96F]">0</span>/10):</span>
                        <span id="map_selected_total" class="font-mono font-bold text-[#E2B96F]">₹0</span>
                    </div>
                    <div id="map_selected_chips" class="flex flex-wrap gap-1.5 text-[11px] text-[#9BA3B0]">
                        <span>Tap any available seat above to add it to your reservation (max 10 seats).</span>
                    </div>
                    <div id="map_feedback_msg" class="hidden text-xs font-medium text-[#FCA5A5] bg-[#2A1016] border border-[#F87171]/35 rounded-lg px-3 py-1.5"></div>
                </div>
                <div class="w-full lg:w-auto flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 flex-shrink-0">
                    <button type="button" id="map_clear_btn" onclick="clearAllSelectedSeats()"
                        class="hidden btn-obsidian-outline px-3.5 py-2.5 rounded-lg text-xs font-semibold transition text-center">
                        Clear Seats
                    </button>
                    <button type="button" id="map_proceed_btn" onclick="proceedWithSelectedSeats()"
                        class="btn-antique-gold px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition shadow-md text-center">
                        Proceed With Selected Seats &rarr;
                    </button>
                </div>
            </div>

            <div class="text-xs text-[#9BA3B0] text-center leading-relaxed border-t border-white/[0.06] pt-3 space-y-1.5">
                <p>
                    Front VIP Sofa (1&ndash;14) is marked <strong class="text-[#FCA5A5]">Booked</strong>, Row S seats 7&ndash;18 are marked <strong class="text-[#F5F3EE]">Reserved</strong>, and Gold (J&ndash;M), Silver (E&ndash;I), &amp; Bronze (A&ndash;D) have zero reserved seats.
                </p>
                <p class="text-xs sm:text-sm font-medium text-[#E5E7EB]">
                    <span>Gates open at 6:15 PM IST</span>
                    <span class="mx-1.5 text-white/30" aria-hidden="true">&bull;</span>
                    <strong class="text-[#E2B96F] whitespace-nowrap">Booking Time: 9:00 AM &ndash; 9:00 PM IST</strong>
                </p>
            </div>
        </div>
    </div>
</section>


{{-- =======================================================================
     SECTION 7: RESERVE YOUR SEATS & DIRECT CONTRIBUTION (#register + #donate)
     ======================================================================= --}}
<section id="register" class="scroll-mt-16 bg-[#0D141F] text-[#F5F3EE] py-12 sm:py-20 lg:py-24 border-t border-white/[0.06]">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 md:px-10 lg:px-12 xl:px-16 space-y-10 sm:space-y-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-3 sm:space-y-4 max-w-2xl">
                <div class="text-[11px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">Attend the Event</div>
                <h2 class="font-serif-display capitalize text-2xl sm:text-5xl font-medium text-[#F5F3EE] leading-[1.35] sm:leading-[1.32]">Confirm Your Booking</h2>
                <p class="text-xs sm:text-sm text-[#9BA3B0] leading-relaxed">
                    Confirm your selected seat numbers to place a temporary <span class="font-medium text-[#F5F3EE]">{{ $holdMinutes }}-minute seat hold</span>, receive your booking reference, and complete UPI payment.
                </p>
            </div>
            <div class="booking-time-loop inline-flex items-center gap-2.5 w-full sm:w-auto text-xs text-[#E2B96F] font-semibold bg-[#162030] border border-[#D4AF37]/35 rounded-xl px-4 py-2.5 self-start sm:self-auto max-w-full">
                <span class="relative flex h-2 w-2 flex-shrink-0" aria-hidden="true">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#E2B96F] opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-[#D4AF37]"></span>
                </span>
                <div class="booking-time-viewport flex-1 min-w-0 sm:flex-none sm:w-[265px]">
                    <div class="booking-time-track">
                        <span class="pr-5">Booking Time: 9:00 AM &ndash; 9:00 PM IST <span class="text-[#9BA3B0]/70 mx-2">&bull;</span></span>
                        <span class="pr-5 booking-time-clone" aria-hidden="true">Booking Time: 9:00 AM &ndash; 9:00 PM IST <span class="text-[#9BA3B0]/70 mx-2">&bull;</span></span>
                    </div>
                </div>
            </div>
        </div>

        <form id="event_registration_form" action="{{ route('register.store') }}" method="POST"
              class="grid lg:grid-cols-12 gap-8 lg:gap-10 xl:gap-12 items-start">
            <!-- LEFT 7 COLS: Step 1 (Selected Seats Summary) + Step 2 (Guest Details) -->
            <div class="lg:col-span-7 space-y-8">
                @csrf
                <input type="hidden" name="attending" value="yes">
                <input type="hidden" name="utm_source" value="{{ $utmParams['utm_source'] }}">
                <input type="hidden" name="utm_medium" value="{{ $utmParams['utm_medium'] }}">
                <input type="hidden" name="utm_campaign" value="{{ $utmParams['utm_campaign'] }}">
                <input type="hidden" name="utm_content" value="{{ $utmParams['utm_content'] }}">
                <div id="booking_items_inputs" class="hidden"></div>

                <!-- Step 1: Selected Seats by Category -->
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="text-[11px] uppercase tracking-[0.2em] font-bold text-[#9BA3B0]">
                            1 &bull; Your Selected Seats
                        </div>
                        <a href="#auditorium_seat_map" class="text-xs font-semibold text-[#E2B96F] hover:underline">
                            &uarr; Pick / Edit Seats on Auditorium Map
                        </a>
                    </div>

                    <div id="tier_selector_grid" class="space-y-3">
                        @foreach ($categories as $cat)
                            @php
                                $rLower = strtolower($cat->name);
                                $rKey = str_contains($rLower, 'platinum')
                                    ? 'platinum'
                                    : (str_contains($rLower, 'gold') ? 'gold' : (str_contains($rLower, 'silver') ? 'silver' : 'bronze'));
                                $rBtnCls = match ($rKey) {
                                    'platinum' => 'bg-[#162B4D] hover:bg-[#2563EB] text-[#DBEAFE] hover:text-white border-[#60A5FA]/50',
                                    'gold' => 'bg-[#292110] hover:bg-[#D4AF37] text-[#EBD383] hover:text-[#0D141F] border-[#D4AF37]/50',
                                    'silver' => 'bg-[#252E3D] hover:bg-[#CBD5E1] text-[#E2E8F0] hover:text-[#0F172A] border-[#CBD5E1]/55',
                                    default => 'bg-[#2B1A12] hover:bg-[#B45324] text-[#FDBA74] hover:text-white border-[#C47D4E]/50',
                                };
                            @endphp
                            <div id="tier_picker_card_{{ $cat->id }}"
                                 data-tier-picker="{{ $cat->id }}"
                                 data-tier-key="{{ $rKey }}"
                                 data-tier-name="{{ $cat->name }}"
                                 data-tier-price="{{ $cat->price_paise }}"
                                 class="rounded-xl bg-[#162030] border border-white/[0.1] px-4 py-3.5 sm:px-6 sm:py-4 space-y-3 transition {{ $cat->is_sold_out ? 'opacity-55' : '' }}">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3">
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex items-center gap-2.5">
                                            <div class="font-serif-display text-xl sm:text-2xl font-medium text-[#F5F3EE] leading-[1.35]">{{ $cat->name }}</div>
                                            <span id="tier_qty_{{ $cat->id }}" class="px-2 py-0.5 rounded-full bg-[#1C283B] border border-white/[0.12] font-mono text-[11px] font-bold text-[#E2B96F]">0</span>
                                        </div>
                                        <div class="text-xs text-[#9BA3B0]">{{ $cat->description }} &bull; {{ $cat->available }} left</div>
                                    </div>

                                    <div class="w-full sm:w-auto flex items-center justify-between sm:justify-end gap-4 pt-2 sm:pt-0 border-t border-white/[0.06] sm:border-t-0 flex-shrink-0">
                                        <div class="font-serif-display text-xl sm:text-2xl font-medium text-[#F5F3EE]">
                                            {{ $cat->formatted_price }}
                                        </div>
                                        @if ($cat->is_sold_out)
                                            <span class="px-4 py-1.5 rounded-full bg-white/10 text-[#9BA3B0] text-xs font-semibold">Sold Out</span>
                                        @else
                                            <button type="button"
                                                onclick="selectCategory({{ $cat->id }})"
                                                class="px-3.5 py-2 rounded-lg border text-xs font-semibold transition whitespace-nowrap {{ $rBtnCls }}">
                                                Choose Seats &uarr;
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <div id="tier_selected_seats_{{ $cat->id }}" class="hidden pt-2.5 border-t border-white/[0.08] flex flex-wrap gap-1.5"></div>
                            </div>
                        @endforeach
                    </div>

                    <div id="cart_feedback_msg" class="hidden text-xs font-medium text-[#FCA5A5] bg-[#2A1016] border border-[#F87171]/35 rounded-xl px-4 py-2.5"></div>

                    <div class="text-[11px] text-[#9BA3B0] leading-relaxed space-y-1">
                        <p>
                            Every selected seat admits one guest and carries an individual QR Entry Pass printed with your exact seat number.
                        </p>
                        <p class="text-xs sm:text-sm text-[#C7D0DC] font-medium">
                            <span>Gates open at 6:15 PM IST</span>
                            <span class="mx-1.5 text-white/30" aria-hidden="true">&bull;</span>
                            <strong class="text-[#E2B96F] whitespace-nowrap">Booking Time: 9:00 AM &ndash; 9:00 PM IST</strong>
                        </p>
                    </div>
                </div>

                <!-- Step 2: Guest Contact Details -->
                <div class="border-t border-white/[0.08] pt-7 space-y-4">
                    <div class="text-[11px] uppercase tracking-[0.2em] font-bold text-[#9BA3B0]">
                        2 &bull; Your Details
                    </div>

                    <div class="space-y-4">
                        <div class="space-y-1.5">
                            <label for="full_name" class="block text-xs font-semibold text-[#F5F3EE]">Full name <span class="text-[#D4AF37]">*</span></label>
                            <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required placeholder="e.g. Aarav Sharma"
                                class="w-full px-4 py-3 rounded-xl bg-[#162030] border border-white/[0.14] text-sm text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="phone" class="block text-xs font-semibold text-[#F5F3EE]">WhatsApp number <span class="text-[#D4AF37]">*</span></label>
                                <div class="flex gap-1.5">
                                    <span class="inline-flex items-center px-3 rounded-xl border border-white/[0.14] bg-[#1C283B] text-xs font-semibold text-[#E2B96F]">+91</span>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required pattern="[0-9]{10}" maxlength="10" inputmode="numeric" autocomplete="tel-national" data-numeric-phone placeholder="10-digit number"
                                        class="min-w-0 flex-1 px-4 py-3 rounded-xl bg-[#162030] border border-white/[0.14] text-sm text-[#F5F3EE] font-mono placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label for="email" class="block text-xs font-semibold text-[#F5F3EE]">Email address <span class="text-[#D4AF37]">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com"
                                    class="w-full px-4 py-3 rounded-xl bg-[#162030] border border-white/[0.14] text-sm text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                            </div>
                        </div>
                    </div>

                    <!-- Booking and Transfer Notice -->
                    <div class="rounded-xl bg-[#162030] border border-white/[0.08] p-4 sm:p-5 space-y-1.5 text-xs text-[#9BA3B0] leading-relaxed">
                        <div class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#F5F3EE]">Booking &amp; Transfer Notice</div>
                        <p>
                            As this is a charitable fundraising event, all confirmed and paid bookings are non-refundable. Ticket transfers to another guest are permitted prior to the event; in the unlikely event of cancellation or postponement, full refunds or rescheduled dates will be offered. We appreciate your understanding and support for the cause.
                        </p>
                    </div>

                    <!-- Consents -->
                    <div class="space-y-2.5 pt-1">
                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-[#F5F3EE]">
                            <input type="checkbox" name="privacy_consent" value="1" required class="mt-0.5 w-4 h-4 rounded border-[#D4AF37]/50 bg-[#162030] text-[#D4AF37] focus:ring-0">
                            <span>
                                I confirm the details for issuing my booking reference and QR entry passes, and acknowledge the charitable event booking policy.
                            </span>
                        </label>
                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-[#9BA3B0]">
                            <input type="checkbox" name="marketing_opt_in" value="1" {{ old('marketing_opt_in') ? 'checked' : '' }} class="mt-0.5 w-4 h-4 rounded border-white/25 bg-[#162030] text-[#D4AF37] focus:ring-0">
                            <span>
                                Keep me updated on future JoyGivers musical evenings and supporting education initiatives (optional).
                            </span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- RIGHT 5 COLS: High-Contrast Ivory Reservation Card -->
            <div class="lg:col-span-5 lg:sticky lg:top-20 space-y-5">
                <div class="rounded-2xl bg-[#F5F3EE] text-[#0D141F] p-4 sm:p-7 space-y-4 sm:space-y-5 shadow-2xl border border-[#D4AF37]/40">
                    <div class="space-y-1.5 sm:space-y-2">
                        <div class="text-[10px] uppercase tracking-[0.22em] font-semibold text-[#8D662A]">Your Reservation</div>
                        <h3 class="pb-0.5 leading-none">
                            <img src="{{ asset('images/raag-e-ishq-logo-dark.png') }}?v={{ @filemtime(public_path('images/raag-e-ishq-logo-dark.png')) ?: '20261204' }}"
                                 alt="Raag-E-Ishq"
                                 width="1024"
                                 height="237"
                                 loading="lazy"
                                 decoding="async"
                                 class="h-9 sm:h-12 w-auto max-w-full object-contain" />
                            <span class="sr-only">Raag-E-Ishq</span>
                        </h3>
                        <p class="text-[11px] uppercase tracking-[0.2em] font-semibold text-[#8D662A]">Music for Education</p>
                        <p class="text-sm font-semibold text-[#2E2D29]">17th January 2027 &bull; 7:00 PM IST &bull; Chavara Hall</p>
                        <p class="text-xs sm:text-[13px] font-semibold text-[#8D662A]">Booking Time: 9:00 AM &ndash; 9:00 PM IST</p>
                    </div>

                    <div id="reservation_breakdown_lines" class="py-3.5 border-y border-[#D4CFC4] space-y-2.5 text-xs">
                        <div class="text-[#6E6B62]">Select seats on the auditorium map above</div>
                    </div>

                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-xs text-[#54524C] font-medium">Estimated total</span>
                        <span id="calculated_total" class="font-serif-display text-3xl font-medium text-[#0D141F]">
                            ₹0
                        </span>
                    </div>

                    <button type="submit" id="submit_btn"
                        class="btn-antique-gold w-full py-3.5 px-6 rounded-lg font-semibold text-sm tracking-wide transition shadow-md">
                        Request Reservation &rarr;
                    </button>

                    <p class="text-[11px] text-[#54524C] leading-relaxed">
                        Submitting creates a reservation request with a temporary {{ $holdMinutes }}-minute seat hold on your selected seats while you complete UPI payment. Seats are confirmed after payment verification.
                    </p>
                </div>
            </div>
        </form>

        <!-- Direct Contribution Module (#donate) — Structured Balanced Cards + Live 15 Lakh Target Bar -->
        @php
            $donPct = (float) ($donationProgress['percentage'] ?? 0);
            $donRaisedPaise = (int) ($donationProgress['raised_paise'] ?? 0);
            $donTargetPaise = (int) ($donationProgress['target_paise'] ?? 150000000);
            $donRemainingPaise = (int) ($donationProgress['remaining_paise'] ?? $donTargetPaise);
            $donCount = (int) ($donationProgress['contributors_count'] ?? 0);
            $barWidthStyle = $donRaisedPaise > 0 ? max(1.5, min(100, $donPct)) . '%' : '0%';
        @endphp
        <div id="donate" class="scroll-mt-16 pt-10 sm:pt-16 border-t border-white/[0.08] grid lg:grid-cols-12 gap-5 sm:gap-6 lg:gap-8 xl:gap-10 items-stretch">
            <!-- Full-Width ₹15,00,000 (15 Lakh) Science Lab Fundraising Target Bar -->
            <div id="donation_goal_card"
                 data-progress-url="{{ route('donation.progress', [], false) }}"
                 class="lg:col-span-12 rounded-2xl bg-gradient-to-br from-[#162030] via-[#131C2B] to-[#0D141F] border border-[#D4AF37]/30 p-4 sm:p-6 lg:p-7 space-y-4 shadow-xl transition-all duration-300">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-4">
                    <div class="space-y-1">
                        <div class="text-[10px] sm:text-[11px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">
                            Vyasa Vidyalaya Science Lab &bull; Live Fundraiser Progress
                        </div>
                        <div class="flex flex-wrap items-baseline gap-x-2.5 gap-y-1">
                            <span id="donation_raised_amount" class="font-serif-display text-2xl sm:text-3xl font-medium text-[#F5F3EE]">
                                {{ $donationProgress['formatted_raised'] }}
                            </span>
                            <span class="text-xs sm:text-sm text-[#9BA3B0]">
                                raised of <strong id="donation_target_amount" class="text-[#E2B96F] font-semibold">{{ $donationProgress['formatted_target'] }}</strong> (15 Lakh) goal
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                        <span id="donation_donors_count"
                              class="inline-flex items-center px-3 py-1 rounded-full bg-[#111927] border border-white/[0.1] text-[11px] font-semibold text-[#B8C0CC]">
                            {{ $donCount }} {{ $donCount === 1 ? 'Contribution' : 'Contributions' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#D4AF37]/15 border border-[#D4AF37]/40 text-[11px] font-mono font-semibold text-[#FDE68A]">
                            <span id="donation_progress_percent">{{ number_format($donPct, 1) }}%</span>
                            <span>funded</span>
                        </span>
                    </div>
                </div>

                <div class="space-y-2">
                    <div id="donation_progress_bar"
                         role="progressbar"
                         aria-label="Vyasa Vidyalaya Science Lab ₹15,00,000 Fundraising Progress"
                         aria-valuemin="0"
                         aria-valuemax="{{ $donationProgress['target_rupees'] }}"
                         aria-valuenow="{{ $donationProgress['raised_rupees'] }}"
                         class="w-full h-3.5 sm:h-4 rounded-full bg-[#090E16] border border-white/[0.12] p-0.5 overflow-hidden">
                        <div id="donation_progress_fill"
                             class="h-full rounded-full transition-all duration-700 ease-out"
                             style="width: {{ $barWidthStyle }}; background: linear-gradient(90deg, #D4AF37 0%, #FDE68A 60%, #6EE7B7 100%);"></div>
                    </div>

                    <div class="flex items-center justify-between text-[10px] sm:text-[11px] font-mono text-[#9BA3B0]">
                        <span>₹0</span>
                        <span class="hidden sm:inline">₹3.75 Lakh</span>
                        <span>₹7.5 Lakh</span>
                        <span class="hidden sm:inline">₹11.25 Lakh</span>
                        <span class="text-[#E2B96F] font-semibold">₹15 Lakh Target</span>
                    </div>

                    <div class="pt-1 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#9BA3B0] border-t border-white/[0.06]">
                        <span>Only confirmed donations count toward this goal.</span>
                        <span id="donation_remaining_amount" class="font-medium text-[#F5F3EE]">
                            {{ $donRemainingPaise > 0 ? $donationProgress['formatted_remaining'] . ' left to reach goal' : '₹15 Lakh Goal Reached!' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Left 5 cols: Structured Impact Card with Cause Photo Banner -->
            <div class="lg:col-span-5 rounded-2xl bg-[#162030] border border-white/[0.1] overflow-hidden flex flex-col justify-between shadow-xl">
                <div class="relative h-40 sm:h-44 w-full overflow-hidden">
                    <img src="{{ asset('images/cause-classroom-group.jpg') }}"
                         alt="Students benefitting from the Vyasa Vidyalaya Science Lab fundraiser"
                         class="w-full h-full object-cover object-center" />
                    <div class="absolute inset-0 bg-gradient-to-t from-[#162030] via-[#162030]/40 to-transparent"></div>
                    <span class="absolute bottom-3 left-4 sm:left-5 inline-flex items-center px-3 py-1 rounded-full bg-[#0D141F]/85 border border-[#D4AF37]/40 text-[10px] font-semibold uppercase tracking-[0.16em] text-[#E2B96F]">
                        Vyasa Vidyalaya Science Lab
                    </span>
                </div>

                <div class="p-4 sm:p-7 flex-1 flex flex-col justify-between gap-4 sm:gap-5">
                    <div class="space-y-3 sm:space-y-4">
                        <div class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#9BA3B0]">Support the Cause &bull; Without Attending</div>
                        <h2 class="font-serif-display text-xl sm:text-3xl font-medium text-[#F5F3EE] leading-[1.42] sm:leading-[1.44]">
                            Direct Contribution for Supporting Education
                        </h2>
                        <p class="text-xs sm:text-sm text-[#9BA3B0] leading-relaxed pt-0.5 sm:pt-1">
                            Unable to attend in Kochi? Contribute any amount directly towards the Vyasa Vidyalaya Science Lab fundraiser. Donations never reduce concert hall seating inventory.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 sm:gap-3 pt-3 sm:pt-4 border-t border-white/[0.08] text-[11px]">
                        <div class="rounded-lg bg-[#111927] border border-white/[0.08] px-3 py-2.5">
                            <div class="font-semibold text-[#F5F3EE]">Direct Impact</div>
                            <div class="text-[#9BA3B0]">Supports STEM lab gear</div>
                        </div>
                        <div class="rounded-lg bg-[#111927] border border-white/[0.08] px-3 py-2.5">
                            <div class="font-semibold text-[#F5F3EE]">Seats Unaffected</div>
                            <div class="text-[#9BA3B0]">Zero hall inventory used</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 7 cols: Structured Donation Form Card Starting From ₹2,500 + Visible Custom Button -->
            <div class="lg:col-span-7 rounded-2xl bg-[#162030] border border-white/[0.12] p-4 sm:p-7 flex flex-col justify-between gap-4 sm:gap-5 shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-2.5 sm:gap-3 pb-3.5 sm:pb-4 border-b border-white/[0.08]">
                    <div class="space-y-1.5 sm:space-y-2.5">
                        <div class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">Vyasa Vidyalaya &bull; Direct Grant</div>
                        <h3 class="font-serif-display text-xl sm:text-[1.7rem] font-medium text-[#F5F3EE] leading-[1.35]">Make a Science Lab Contribution</h3>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#111927] border border-white/[0.1] text-[10px] font-semibold uppercase tracking-[0.14em] text-[#9BA3B0]">
                        Instant Ref Receipt
                    </span>
                </div>

                <form id="cause_donation_form" action="{{ route('donate.store') }}" method="POST" class="space-y-5 flex-1 flex flex-col justify-between">
                    @csrf
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-xs font-semibold text-[#F5F3EE]">Select Contribution Amount (INR)</label>
                            <span id="donate_selected_summary" class="text-[11px] font-mono font-semibold text-[#E2B96F]">Selected: ₹2,500</span>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5">
                            @foreach ([2500, 5000] as $preset)
                                <button type="button" onclick="setDonationAmount({{ $preset }}, this)"
                                    data-preset-btn="{{ $preset }}"
                                    class="py-2.5 px-3 rounded-lg border text-sm font-semibold transition {{ $preset === 2500 ? 'bg-[#F5F3EE] text-[#0D141F] border-white' : 'bg-[#1C283B] text-[#F5F3EE] border-white/[0.12] hover:border-[#D4AF37]/50' }}">
                                    ₹{{ number_format($preset, 0) }}
                                </button>
                            @endforeach
                            <button type="button" id="donate_custom_btn" onclick="enableCustomDonationAmount()"
                                class="py-2.5 px-3 rounded-lg border text-sm font-semibold transition bg-[#1C283B] text-[#E2B96F] border-[#D4AF37]/40 hover:border-[#D4AF37]">
                                Custom
                            </button>
                        </div>

                        <div id="donate_custom_panel" class="hidden pt-1">
                            <div class="flex items-center gap-3 rounded-xl bg-[#111927] border border-[#D4AF37]/45 px-4 py-2.5">
                                <span class="text-sm font-semibold text-[#E2B96F]">₹</span>
                                <input type="number" id="donate_amount_rupees" name="amount_rupees" min="100" max="5000000" value="2500" required
                                    oninput="syncCustomDonationAmount(this.value)"
                                    placeholder="Enter custom amount (min ₹100)"
                                    aria-label="Custom donation amount in rupees"
                                    class="no-number-spin min-w-0 flex-1 bg-transparent text-sm font-mono font-semibold text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none">
                                <span class="text-[10px] uppercase tracking-wider text-[#9BA3B0] whitespace-nowrap">Min ₹100</span>
                            </div>
                        </div>
                    </div>

                    <p id="donor_contact_help" class="text-xs text-[#C6CDD7]">Please provide a WhatsApp number or an email address. Either one is enough.</p>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div class="space-y-1">
                            <label for="donor_full_name" class="block text-xs font-semibold text-[#F5F3EE]">Donor Name *</label>
                            <input type="text" id="donor_full_name" name="full_name" required placeholder="Your full name"
                                class="w-full px-3.5 py-2.5 rounded-lg bg-[#1C283B] border border-white/[0.14] text-sm text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div class="space-y-1">
                            <label for="donor_phone" class="block text-xs font-semibold text-[#F5F3EE]">WhatsApp Number</label>
                            <input type="tel" id="donor_phone" name="phone" maxlength="10" pattern="[0-9]{10}" inputmode="numeric" autocomplete="tel-national" data-numeric-phone placeholder="10-digit WhatsApp" aria-describedby="donor_contact_help"
                                class="w-full px-3.5 py-2.5 rounded-lg bg-[#1C283B] border border-white/[0.14] text-sm font-mono text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <div class="space-y-1">
                            <label for="donor_email" class="block text-xs font-semibold text-[#F5F3EE]">Email Address</label>
                            <input type="email" id="donor_email" name="email" placeholder="donor@example.com" aria-describedby="donor_contact_help"
                                class="w-full px-3.5 py-2.5 rounded-lg bg-[#1C283B] border border-white/[0.14] text-sm text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 items-stretch sm:items-center">
                        <input type="text" id="donor_message" name="message" maxlength="400" placeholder="Dedication / Message (Optional)"
                            aria-label="Donation dedication or message"
                            class="w-full sm:flex-1 px-3.5 py-2.5 rounded-lg bg-[#1C283B] border border-white/[0.14] text-xs sm:text-sm text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                        <button type="submit" id="donate_submit_btn"
                            class="btn-ivory-primary w-full sm:w-auto flex-shrink-0 sm:whitespace-nowrap py-3 px-4 sm:px-5 rounded-lg font-semibold text-xs sm:text-sm tracking-wide text-center leading-snug transition">
                            Support the Cause &amp; Get Reference &rarr;
                        </button>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3 pt-4 border-t border-white/[0.08] text-[11px] text-[#9BA3B0]">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37] flex-shrink-0"></span>
                            <span><strong class="text-[#F5F3EE]">₹2,500</strong> equips student glassware &amp; science kits</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#4E9A84] flex-shrink-0"></span>
                            <span><strong class="text-[#F5F3EE]">₹5,000+</strong> funds optical scopes &amp; lab stations</span>
                        </div>
                    </div>
                </form>

                <div id="donate_feedback_box" class="hidden mt-5 p-4 rounded-xl border text-xs space-y-2"></div>
            </div>
        </div>
    </div>
</section>


{{-- =======================================================================
     SECTION 8: ABOUT US — GREEN BLAZER VOCALIST SHOWCASE BANNER & 01–04 ROWS
     ======================================================================= --}}
<section id="about-us" aria-labelledby="about_us_heading" class="scroll-mt-16 bg-[#111927] text-[#F5F3EE] py-12 sm:py-20 lg:py-24 border-t border-white/[0.06] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 md:px-10 lg:px-12 xl:px-16 space-y-6 sm:space-y-10">
        <!-- Structured 12-Col Editorial Header So Right Half Is Balanced -->
        <div class="grid lg:grid-cols-12 gap-5 sm:gap-6 lg:gap-8 items-end border-b border-white/[0.08] pb-6 sm:pb-8">
            <div class="lg:col-span-7 space-y-3 sm:space-y-4">
                <div class="text-[11px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">
                    About Us &bull; Curated Musical Evening
                </div>
                <h2 id="about_us_heading" class="font-serif-display capitalize text-2xl sm:text-4xl lg:text-[2.6rem] font-medium text-[#F5F3EE] leading-[1.38] sm:leading-[1.42]">
                    <span class="block">Kochi&rsquo;s Curated Musical Evening,</span>
                    <span class="block mt-1 sm:mt-2">Crafted With Purpose.</span>
                </h2>
            </div>

            <div class="lg:col-span-5 rounded-xl bg-[#162030] border border-white/[0.08] p-4 sm:p-5 space-y-3">
                <p class="text-xs sm:text-sm text-[#B8C0CC] leading-relaxed">
                    A soulful live concert uniting timeless Hindi &amp; Bollywood classics, accomplished musicianship, warm hospitality, and meaningful community giving.
                </p>
                <div class="grid grid-cols-2 gap-4 pt-3 border-t border-white/[0.08] text-xs sm:text-sm">
                    <div>
                        <div class="text-[#9BA3B0]">Evening Timing</div>
                        <div class="text-sm sm:text-base font-semibold text-[#F5F3EE]">17 Jan 2027 &bull; 7:00 PM IST</div>
                    </div>
                    <div>
                        <div class="text-[#9BA3B0]">Concert Hall</div>
                        <div class="text-sm sm:text-base font-semibold text-[#E2B96F]">Chavara Hall, Kochi</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full-Width Concert Showcase Card featuring Green Blazer Lead Vocalist -->
        <div class="relative rounded-xl overflow-hidden border border-white/[0.1] bg-[#162030] shadow-2xl">
            <img src="{{ asset('images/band-card-frontline.jpg') }}"
                 alt="Lead vocalist in green jacket singing with acoustic guitarist before a joyful live concert audience"
                 class="w-full h-56 sm:h-96 lg:h-[27rem] object-cover object-[center_20%]" />
            <div class="absolute inset-0 bg-gradient-to-t from-[#0D141F]/95 via-[#0D141F]/35 to-transparent"></div>
            <div class="absolute bottom-4 left-4 right-4 sm:bottom-6 sm:left-6 sm:right-6 flex flex-wrap items-end justify-between gap-3">
                <div class="space-y-1.5 sm:space-y-2.5">
                    <div class="text-[10px] sm:text-[11px] uppercase tracking-[0.18em] text-[#E2B96F] font-semibold leading-snug">JoyGivers Kochi &bull; 17 Jan 2027</div>
                    <div class="font-serif-display text-xl sm:text-3xl font-medium text-[#F5F3EE] leading-[1.32]">An Unforgettable Musical Evening</div>
                </div>
                <span class="px-3 py-1 rounded bg-[#D4AF37] text-[#0D141F] font-mono text-[10.5px] sm:text-[11px] font-bold">7:00 PM LIVE</span>
            </div>
        </div>

        <p class="text-xs sm:text-base text-[#9BA3B0] leading-relaxed max-w-5xl">
            At <strong class="text-[#F5F3EE] font-semibold">JoyGivers</strong>, we bring together friends, families, and music lovers for an intimate, curated musical evening steeped in melody and purpose. Experience expressive lead vocals, evergreen Hindi &amp; Bollywood classics, rich live orchestration, thoughtful hospitality, and shared community impact.
        </p>

        <!-- 4 Horizontal Editorial Highlight Rows -->
        <div class="divide-y divide-white/[0.08] border-y border-white/[0.08]">
            <div class="py-4 sm:py-6 grid md:grid-cols-12 gap-2 sm:gap-3.5 items-center text-xs sm:text-sm">
                <div class="md:col-span-3 flex items-center gap-3 sm:gap-4 text-[#9BA3B0]">
                    <span class="font-mono text-[#9BA3B0] font-semibold">01</span>
                    <span>Full Live Ensemble</span>
                </div>
                <div class="md:col-span-4 font-serif-display text-lg sm:text-xl font-medium text-[#F5F3EE] leading-[1.35]">
                    Soulful Stage Sound
                </div>
                <p class="md:col-span-5 text-[#9BA3B0]">
                    Expressive lead vocalists backed by guitar, violin, flute, harmonium, keys, bass, tabla, and rhythm in rich live harmony.
                </p>
            </div>

            <div class="py-4 sm:py-6 grid md:grid-cols-12 gap-2 sm:gap-3.5 items-center text-xs sm:text-sm">
                <div class="md:col-span-3 flex items-center gap-3 sm:gap-4 text-[#9BA3B0]">
                    <span class="font-mono text-[#9BA3B0] font-semibold">02</span>
                    <span>Warm Hospitality</span>
                </div>
                <div class="md:col-span-4 font-serif-display text-lg sm:text-xl font-medium text-[#F5F3EE] leading-[1.35]">
                    Curated Setting &amp; Refreshments
                </div>
                <p class="md:col-span-5 text-[#9BA3B0]">
                    Warm auditorium lighting, curated refreshments during intermission, and a welcoming evening atmosphere at Chavara Hall.
                </p>
            </div>

            <div class="py-4 sm:py-6 grid md:grid-cols-12 gap-2 sm:gap-3.5 items-center text-xs sm:text-sm">
                <div class="md:col-span-3 flex items-center gap-3 sm:gap-4 text-[#9BA3B0]">
                    <span class="font-mono text-[#9BA3B0] font-semibold">03</span>
                    <span>Shared Celebration</span>
                </div>
                <div class="md:col-span-4 font-serif-display text-lg sm:text-xl font-medium text-[#F5F3EE] leading-[1.35]">
                    All Generations Welcome
                </div>
                <p class="md:col-span-5 text-[#9BA3B0]">
                    Evergreen classics and heartfelt melodies that invite families and generations across Kochi to experience the evening together.
                </p>
            </div>

            <div class="py-4 sm:py-6 grid md:grid-cols-12 gap-2 sm:gap-3.5 items-center text-xs sm:text-sm">
                <div class="md:col-span-3 flex items-center gap-3 sm:gap-4 text-[#9BA3B0]">
                    <span class="font-mono text-[#9BA3B0] font-semibold">04</span>
                    <span>Real Impact</span>
                </div>
                <div class="md:col-span-4 font-serif-display text-lg sm:text-xl font-medium text-[#F5F3EE] leading-[1.35]">
                    Every Ticket Builds Futures
                </div>
                <p class="md:col-span-5 text-[#9BA3B0]">
                    Every seat booked and contribution made directly equips a complete Science Lab for Vyasa Vidyalaya.
                </p>
            </div>
        </div>

        <!-- White Join CTA + Champagne Gold Explore CTA -->
        <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-center sm:justify-end gap-2.5 sm:gap-3 pt-1 sm:pt-2">
            <a href="#tickets" class="btn-ivory-primary inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition">
                <span>Join the Musical Evening &rarr;</span>
            </a>
            <a href="#the-cause" class="btn-antique-gold inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition">
                <span>Explore Our Cause</span>
            </a>
        </div>
    </div>
</section>


{{-- =======================================================================
     SECTION 9: SPONSORS & PARTNERS (Chavara Cultural Crest + JoyGivers Green/Gold)
     ======================================================================= --}}
<section id="sponsors" class="scroll-mt-16 bg-[#0D141F] text-[#F5F3EE] py-12 sm:py-20 border-t border-white/[0.06]">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 md:px-10 lg:px-12 xl:px-16 space-y-6 sm:space-y-8">
        <div class="grid md:grid-cols-12 gap-4 sm:gap-5 items-end">
            <div class="md:col-span-7 space-y-2.5 sm:space-y-3">
                <div class="text-[11px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">With Gratitude</div>
                <h2 class="font-serif-display text-2xl sm:text-4xl font-medium text-[#F5F3EE] leading-[1.35] sm:leading-[1.35]">Concert Partners &amp; Sponsors</h2>
            </div>
            <div class="md:col-span-5">
                <p class="text-xs text-[#9BA3B0] leading-relaxed">
                    Event sponsorship helps underwrite venue and production costs so maximum proceeds go towards the Vyasa Vidyalaya Science Lab.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 text-xs">
            <!-- Card 1: Chavara Cultural Centre Official Logo -->
            <div class="p-3.5 sm:p-6 rounded-xl bg-[#162030] border border-white/[0.1] flex flex-col justify-between min-h-[136px] sm:min-h-[168px] space-y-3 sm:space-y-4">
                <div class="bg-white rounded-lg px-2.5 py-1.5 sm:px-3 sm:py-2 inline-flex items-center justify-center w-fit shadow-sm">
                    <img src="{{ asset('images/chavara-cultural-logo.png') }}"
                         alt="Chavara Cultural Centre Kochi logo"
                         class="h-9 sm:h-12 w-auto max-w-full object-contain">
                </div>
                <div>
                    <div class="font-semibold text-[#F5F3EE] text-[11px] sm:text-xs">Chavara Cultural Centre</div>
                    <div class="text-[10px] text-[#9BA3B0]">Venue Partner</div>
                </div>
            </div>

            <!-- Card 2: JoyGivers Initiative Official Logo -->
            <div class="p-3.5 sm:p-6 rounded-xl bg-[#162030] border border-white/[0.1] flex flex-col justify-between min-h-[136px] sm:min-h-[168px] space-y-3 sm:space-y-4">
                <div class="h-12 sm:h-16 flex items-center">
                    <img src="{{ asset('images/joygivers-sponsor-logo.png') }}?v={{ @filemtime(public_path('images/joygivers-sponsor-logo.png')) ?: '20261204' }}"
                         alt="JoyGivers logo"
                         width="948"
                         height="209"
                         class="h-7 sm:h-10 w-auto max-w-full object-contain object-left">
                </div>
                <div>
                    <div class="font-semibold text-[#F5F3EE] text-[11px] sm:text-xs">JoyGivers Initiative</div>
                    <div class="text-[10px] text-[#9BA3B0]">Cause Steward</div>
                </div>
            </div>

            <!-- Card 3: Lead Sponsor Slot -->
            <div class="p-3.5 sm:p-6 rounded-xl bg-[#162030] border border-white/[0.1] flex flex-col justify-end min-h-[136px] sm:min-h-[168px] space-y-1">
                <div class="font-semibold text-[#F5F3EE] text-[11px] sm:text-xs">Lead Sponsor Slot</div>
                <div class="text-[10px] text-[#9BA3B0]">Lead Sponsor Slot</div>
            </div>

            <!-- Card 4: Sponsorship Open -->
            <div class="p-3.5 sm:p-6 rounded-xl bg-[#162030] border border-white/[0.1] flex flex-col justify-end min-h-[136px] sm:min-h-[168px] space-y-1">
                <div class="font-semibold text-[#F5F3EE] text-[11px] sm:text-xs">Sponsorship Open</div>
                <div class="text-[10px] text-[#9BA3B0]">Hospitality Slot</div>
            </div>
        </div>
    </div>
</section>


{{-- =======================================================================
     SECTION 10: CALENDAR, UNIFIED 4-COLUMN INFO STRIP, FAQS & CHAVARA MAP
     ======================================================================= --}}
<section id="faqs" class="scroll-mt-16 bg-[#111927] text-[#F5F3EE] py-12 sm:py-20 lg:py-24 border-t border-white/[0.06]">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 md:px-10 lg:px-12 xl:px-16 space-y-8 sm:space-y-12">
        <!-- Calendar Buttons (Side-by-side 2-col on mobile) + Unified 4-Col Info Strip (2x2 on phone, 4x1 on desktop) -->
        <div class="space-y-4">
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap sm:justify-end gap-2">
                <a href="{{ route('event.calendar') }}" class="btn-ivory-primary px-3 sm:px-4 py-2.5 sm:py-2 rounded-lg font-semibold text-xs text-center">
                    Add to Calendar (.ics)
                </a>
                <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text={{ urlencode('Raag-E-Ishq Live Concert | Joygivers') }}&dates=20270117T133000Z/20270117T163000Z&location={{ urlencode('Chavara Hall, Near South Railway Station, Kochi, Kerala') }}&details={{ urlencode('Evening of timeless Hindi melodies with a live band and orchestra in aid of supporting education.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="btn-antique-gold px-3 sm:px-4 py-2.5 sm:py-2 rounded-lg font-semibold text-xs text-center">
                    Google Calendar
                </a>
            </div>

            <div class="rounded-xl bg-white/[0.08] border border-white/[0.1] overflow-hidden grid grid-cols-2 lg:grid-cols-4 gap-px text-sm">
                <div class="bg-[#162030] p-4 sm:p-6 space-y-2 sm:space-y-3">
                    <svg class="w-5 h-5 text-[#E2B96F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    <div class="font-serif-display text-lg sm:text-xl font-medium text-[#F5F3EE] leading-[1.3]">Date &amp; Gate Time</div>
                    <div class="text-xs sm:text-[15px] font-medium text-[#CBD5E1] pt-0.5 leading-relaxed">17th January 2027 &bull; Gates 6:15 PM<br>Programme 7:00 PM IST</div>
                </div>

                <div class="bg-[#162030] p-4 sm:p-6 space-y-2 sm:space-y-3">
                    <svg class="w-5 h-5 text-[#E2B96F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6-5.3-6-10.5A6 6 0 1118 10.5C18 15.7 12 21 12 21z"/><circle cx="12" cy="10.5" r="2"/></svg>
                    <div class="font-serif-display text-lg sm:text-xl font-medium text-[#F5F3EE] leading-[1.3]">Venue</div>
                    <div class="text-xs sm:text-[15px] font-medium text-[#CBD5E1] pt-0.5 leading-relaxed">Chavara Hall, Near South Rly Stn, Kochi</div>
                </div>

                <div class="bg-[#162030] p-4 sm:p-6 space-y-2 sm:space-y-3">
                    <svg class="w-5 h-5 text-[#E2B96F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <div class="font-serif-display text-lg sm:text-xl font-medium text-[#F5F3EE] leading-[1.3]">Duration</div>
                    <div class="text-xs sm:text-[15px] font-medium text-[#CBD5E1] pt-0.5 leading-relaxed">Approx. 2.5 &ndash; 3 Hours<br>(with brief intermission)</div>
                </div>

                <div class="bg-[#162030] p-4 sm:p-6 space-y-2 sm:space-y-3">
                    <svg class="w-5 h-5 text-[#E2B96F]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14M6 9l1.5-4h9L18 9m-12 0h12v6H6V9z"/></svg>
                    <div class="font-serif-display text-lg sm:text-xl font-medium text-[#F5F3EE] leading-[1.3]">Parking</div>
                    <div class="text-xs sm:text-[15px] font-medium text-[#CBD5E1] pt-0.5 leading-relaxed">On-site parking + wheelchair accessible ground entry</div>
                </div>
            </div>
        </div>

        <!-- FAQ Split: Left Dark Accordions | Right Map + Concierge Support -->
        <div class="space-y-5 sm:space-y-6">
            <div class="space-y-3">
                <div class="text-[11px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">Helpful Information</div>
                <h2 id="faq_heading" class="font-serif-display uppercase text-2xl sm:text-5xl font-medium text-[#F5F3EE] leading-[1.32] sm:leading-[1.3]">Frequently Asked Questions</h2>
            </div>

            <div class="grid lg:grid-cols-12 gap-6 sm:gap-8 items-start">
                <!-- Left 6 cols: Accessible Minimalist Dark Accordion -->
                <div class="lg:col-span-6 divide-y divide-white/[0.1] border-y border-white/[0.1]" aria-labelledby="faq_heading">
                    @php
                        $faqs = [
                            ['q' => 'What time do gates open and how long is the programme?', 'a' => 'Gates at Chavara Hall open at 6:15 PM for relaxed QR Entry Pass check-in. The live concert begins at 7:00 PM IST and runs approximately 2.5 to 3 hours including a short intermission. Booking & support desk hours are 9:00 AM – 9:00 PM IST.'],
                            ['q' => 'How does the 30-minute reservation hold and confirmation process work?', 'a' => 'Submitting the reservation form places a temporary 30-minute hold on your exact selected seats and gives you a Booking Reference (e.g., REI-...). Once you complete UPI payment and submit your UTR reference, our team verifies it and issues your individual QR Entry Passes via WhatsApp and Email.'],
                            ['q' => 'How does seat selection work for Platinum, Gold, Silver, and Bronze?', 'a' => 'You can select your exact seats directly on the Chavara Auditorium seat map: Platinum (₹2,500) covers Rows N–S (Front Sofa 1–14 is fully booked and Row S 7–18 is reserved), Gold (₹2,000) covers Rows J–M, Silver (₹1,500) covers Rows E–I, and Bronze (₹1,000) covers Rows A–D.'],
                            ['q' => 'Can I transfer my ticket if I cannot attend, or donate without attending?', 'a' => 'Yes! While confirmed charitable bookings are non-refundable, ticket transfers to another guest are permitted prior to the event by messaging our WhatsApp desk (9:00 AM – 9:00 PM IST). If you simply wish to contribute without attending, use the dedicated Support the Cause section above.'],
                            ['q' => 'Is venue parking and wheelchair access available at Chavara Hall?', 'a' => 'Chavara Cultural Centre (near Ernakulam South Railway Station) provides on-site and nearby parking options along with step-free, wheelchair-friendly hall entry. Please inform our gate volunteers on arrival if you need priority seating assistance.'],
                        ];
                    @endphp

                    @foreach ($faqs as $faq)
                        <details class="faq-item py-3.5 sm:py-4 text-xs sm:text-sm">
                            <summary class="flex items-center justify-between gap-3 font-medium text-[#F5F3EE] hover:text-[#E2B96F] transition">
                                <span>{{ $faq['q'] }}</span>
                                <svg class="faq-chevron w-4 h-4 text-[#D4AF37] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <p class="mt-2.5 text-xs text-[#9BA3B0] leading-relaxed">
                                {{ $faq['a'] }}
                            </p>
                        </details>
                    @endforeach
                </div>

                <!-- Right 6 cols: Embedded Map & WhatsApp Support -->
                <div class="lg:col-span-6 space-y-4">
                    <div class="rounded-xl bg-[#162030] border border-white/[0.1] overflow-hidden shadow-lg">
                        <iframe
                            title="Google Map — Chavara Cultural Centre, Kochi"
                            src="https://www.google.com/maps?q=Chavara+Cultural+Centre+Near+South+Railway+Station+Kochi+Kerala&output=embed"
                            class="w-full h-56 border-0"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm border-t border-white/[0.08]">
                            <div>
                                <div class="font-semibold text-[#F5F3EE] text-base">Chavara Cultural Centre</div>
                                <div class="text-[#CBD5E1]">South Railway Station Road, Kochi</div>
                            </div>
                            <a href="https://maps.google.com/?q=Chavara+Cultural+Centre+Kochi" target="_blank" rel="noopener noreferrer"
                               class="btn-obsidian-outline w-full sm:w-auto text-center px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap">
                                Directions &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[#162030] border border-white/[0.1] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                        <div>
                            <div class="font-semibold text-[#F5F3EE] text-base">Need help booking?</div>
                            <div class="text-[#CBD5E1]">Booking Time &amp; Concierge &bull; 9:00 AM &ndash; 9:00 PM IST</div>
                        </div>
                        <a href="https://wa.me/919895126810?text={{ urlencode('Hi Joygivers, I have an enquiry about Raag-E-Ishq tickets at Chavara Hall.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-antique-gold w-full sm:w-auto text-center px-4 py-2 rounded-lg font-semibold whitespace-nowrap">
                            WhatsApp Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const selectedSeats = new Map(); // seatCode -> { code, label, catId, catName, pricePaise, tierKey }
    let activeTierFilter = 'ALL';

    const TIER_STYLES = {
        all: {
            filterActive: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#F5F3EE] text-[#0D141F] border-white shadow-sm',
            filterIdle: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#162030] text-[#F5F3EE] border-white/[0.12] hover:border-white/35',
        },
        platinum: {
            filterActive: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#2563EB] text-white border-[#93C5FD] shadow-sm shadow-blue-500/30',
            filterIdle: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#162B4D]/80 text-[#DBEAFE] border-[#60A5FA]/40 hover:bg-[#1D3E72] hover:border-[#60A5FA]',
            cardBtnActive: 'mt-4 w-full py-2 px-3 rounded-lg text-xs font-semibold transition bg-[#2563EB] text-white border border-[#93C5FD] shadow-md shadow-blue-500/25',
            cardBtnIdle: 'mt-4 w-full py-2 px-3 rounded-lg text-xs font-semibold transition bg-[#162B4D] hover:bg-[#2563EB] text-[#DBEAFE] hover:text-white border border-[#60A5FA]/55',
            chip: 'bg-[#162B4D] border-[#60A5FA]/70 text-[#DBEAFE]',
            ringBorder: 'border-[#60A5FA]',
            ringColor: 'ring-[#3B82F6]',
        },
        gold: {
            filterActive: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#D4AF37] text-[#0D141F] border-[#FFF3C4] shadow-sm shadow-amber-500/30',
            filterIdle: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#292110]/85 text-[#EBD383] border-[#D4AF37]/40 hover:bg-[#3A2E14] hover:border-[#D4AF37]',
            cardBtnActive: 'mt-4 w-full py-2 px-3 rounded-lg text-xs font-semibold transition bg-[#D4AF37] text-[#0D141F] border border-[#FFF3C4] shadow-md shadow-amber-500/25',
            cardBtnIdle: 'mt-4 w-full py-2 px-3 rounded-lg text-xs font-semibold transition bg-[#292110] hover:bg-[#D4AF37] text-[#EBD383] hover:text-[#0D141F] border border-[#D4AF37]/60',
            chip: 'bg-[#292110] border-[#D4AF37]/70 text-[#EBD383]',
            ringBorder: 'border-[#D4AF37]',
            ringColor: 'ring-[#D4AF37]',
        },
        silver: {
            filterActive: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#CBD5E1] text-[#0F172A] border-[#F8FAFC] shadow-sm shadow-slate-300/30',
            filterIdle: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#252E3D]/90 text-[#E2E8F0] border-[#CBD5E1]/40 hover:bg-[#334155] hover:border-[#CBD5E1]',
            cardBtnActive: 'mt-4 w-full py-2 px-3 rounded-lg text-xs font-semibold transition bg-[#CBD5E1] text-[#0F172A] border border-[#F8FAFC] shadow-md shadow-slate-300/25',
            cardBtnIdle: 'mt-4 w-full py-2 px-3 rounded-lg text-xs font-semibold transition bg-[#252E3D] hover:bg-[#CBD5E1] text-[#E2E8F0] hover:text-[#0F172A] border border-[#CBD5E1]/55',
            chip: 'bg-[#252E3D] border-[#CBD5E1]/70 text-[#F1F5F9]',
            ringBorder: 'border-[#CBD5E1]',
            ringColor: 'ring-[#CBD5E1]',
        },
        bronze: {
            filterActive: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#B45324] text-white border-[#FED7AA] shadow-sm shadow-orange-700/30',
            filterIdle: 'px-3 py-1.5 rounded-lg text-xs font-semibold border transition bg-[#2B1A12]/85 text-[#FDBA74] border-[#C47D4E]/45 hover:bg-[#3F2519] hover:border-[#C47D4E]',
            cardBtnActive: 'mt-4 w-full py-2 px-3 rounded-lg text-xs font-semibold transition bg-[#B45324] text-white border border-[#FED7AA] shadow-md shadow-orange-700/25',
            cardBtnIdle: 'mt-4 w-full py-2 px-3 rounded-lg text-xs font-semibold transition bg-[#2B1A12] hover:bg-[#B45324] text-[#FDBA74] hover:text-white border border-[#C47D4E]/60',
            chip: 'bg-[#2B1A12] border-[#C47D4E]/70 text-[#FDBA74]',
            ringBorder: 'border-[#C47D4E]',
            ringColor: 'ring-[#C47D4E]',
        },
    };

    function resolveTierKey(name) {
        const lower = String(name || '').toLowerCase();
        if (lower.includes('platinum')) return 'platinum';
        if (lower.includes('gold')) return 'gold';
        if (lower.includes('silver')) return 'silver';
        return 'bronze';
    }

    function formatInrWhole(paise) {
        const rupees = paise / 100;
        return '₹' + Number(rupees).toLocaleString('en-IN', { maximumFractionDigits: paise % 100 === 0 ? 0 : 2 });
    }

    function escapeHtml(val) {
        return String(val ?? '').replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
        })[ch]);
    }

    function showCartFeedback(msg) {
        ['cart_feedback_msg', 'map_feedback_msg'].forEach((id) => {
            const el = document.getElementById(id);
            if (!el) return;
            if (!msg) {
                el.classList.add('hidden');
                el.textContent = '';
            } else {
                el.textContent = msg;
                el.classList.remove('hidden');
            }
        });
    }

    function filterSeatMap(catId) {
        activeTierFilter = catId === 'ALL' ? 'ALL' : String(catId);

        document.querySelectorAll('[data-tier-filter]').forEach((btn) => {
            const val = btn.getAttribute('data-tier-filter');
            const key = btn.getAttribute('data-tier-key') || 'all';
            const styleSet = TIER_STYLES[key] || TIER_STYLES.all;
            const isActive = val === activeTierFilter;
            btn.className = isActive ? styleSet.filterActive : styleSet.filterIdle;
        });

        document.querySelectorAll('[data-tier-card-btn]').forEach((btn) => {
            if (btn.disabled) return;
            const cardCatId = btn.getAttribute('data-tier-card-btn');
            const card = document.querySelector(`[data-tier-card="${cardCatId}"]`);
            const key = card?.getAttribute('data-tier-key') || 'gold';
            const styleSet = TIER_STYLES[key] || TIER_STYLES.gold;
            btn.className = (activeTierFilter !== 'ALL' && cardCatId === activeTierFilter)
                ? styleSet.cardBtnActive
                : styleSet.cardBtnIdle;
        });

        document.querySelectorAll('[data-row-category]').forEach((row) => {
            const matches = activeTierFilter === 'ALL' || row.getAttribute('data-row-category') === activeTierFilter;
            row.classList.toggle('opacity-30', !matches);
        });

        document.querySelectorAll('[data-section-banner]').forEach((banner) => {
            const matches = activeTierFilter === 'ALL' || banner.getAttribute('data-section-banner') === activeTierFilter;
            banner.classList.toggle('opacity-30', !matches);
            const pill = banner.querySelector('[data-section-pill]');
            if (pill) {
                pill.classList.toggle('ring-1', activeTierFilter !== 'ALL' && matches);
                pill.classList.toggle('ring-[#E2B96F]/65', activeTierFilter !== 'ALL' && matches);
            }
        });
    }

    function toggleSeatSelection(seatCode) {
        showCartFeedback('');
        const btn = document.querySelector(`[data-seat-code="${CSS.escape(seatCode)}"]`);
        if (!btn || btn.disabled) return;

        if (selectedSeats.has(seatCode)) {
            selectedSeats.delete(seatCode);
        } else {
            if (selectedSeats.size >= 10) {
                showCartFeedback('Maximum 10 seats allowed per booking.');
                return;
            }
            const catName = btn.getAttribute('data-seat-cat-name') || 'Seat';
            selectedSeats.set(seatCode, {
                code: seatCode,
                label: btn.getAttribute('data-seat-label') || seatCode,
                catId: parseInt(btn.getAttribute('data-seat-cat') || '0', 10),
                catName,
                tierKey: resolveTierKey(catName),
                pricePaise: parseInt(btn.getAttribute('data-seat-price') || '0', 10),
            });
        }

        renderSeatSelection();
    }

    function clearAllSelectedSeats() {
        selectedSeats.clear();
        showCartFeedback('');
        renderSeatSelection();
    }

    function proceedWithSelectedSeats() {
        if (selectedSeats.size === 0) {
            showCartFeedback('Please tap at least 1 available seat on the Chavara Auditorium seat map first.');
            document.getElementById('auditorium_seat_map')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        document.getElementById('full_name')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(() => document.getElementById('full_name')?.focus(), 350);
    }

    function renderSeatSelection() {
        const container = document.getElementById('booking_items_inputs');
        const breakdownEl = document.getElementById('reservation_breakdown_lines');
        const totalEl = document.getElementById('calculated_total');
        const mapCountEl = document.getElementById('map_selected_count');
        const mapTotalEl = document.getElementById('map_selected_total');
        const mapChipsEl = document.getElementById('map_selected_chips');
        const clearBtn = document.getElementById('map_clear_btn');

        // 1. Sync visual seat buttons on the theatre map
        document.querySelectorAll('[data-seat-code]').forEach((btn) => {
            const code = btn.getAttribute('data-seat-code');
            const isSel = selectedSeats.has(code);
            btn.classList.toggle('is-selected', isSel);
            btn.setAttribute('aria-pressed', isSel ? 'true' : 'false');
        });

        // Group selected seats by category ID
        const byCat = new Map();
        let totalSeats = 0;
        let totalPaise = 0;
        const mapChips = [];

        selectedSeats.forEach((seat) => {
            totalSeats++;
            totalPaise += seat.pricePaise;
            if (!byCat.has(seat.catId)) {
                byCat.set(seat.catId, []);
            }
            byCat.get(seat.catId).push(seat);
            const chipTheme = (TIER_STYLES[seat.tierKey] || TIER_STYLES.gold).chip;
            mapChips.push(`
                <button type="button" onclick="toggleSeatSelection('${escapeHtml(seat.code)}')"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border ${chipTheme} hover:border-[#FCA5A5] text-[11px] font-mono transition"
                    title="Remove seat ${escapeHtml(seat.label)}">
                    <span>${escapeHtml(seat.label)}</span>
                    <span class="opacity-80">&times;</span>
                </button>
            `);
        });

        if (mapCountEl) mapCountEl.textContent = String(totalSeats);
        if (mapTotalEl) mapTotalEl.textContent = formatInrWhole(totalPaise);
        if (clearBtn) clearBtn.classList.toggle('hidden', totalSeats === 0);
        if (mapChipsEl) {
            mapChipsEl.innerHTML = totalSeats > 0
                ? mapChips.join('')
                : '<span>Tap any available seat above to add it to your reservation (max 10 seats).</span>';
        }

        if (!container || !totalEl) return;
        container.innerHTML = '';
        const breakdownLines = [];
        let itemIdx = 0;

        document.querySelectorAll('[data-tier-picker]').forEach((card) => {
            const catId = parseInt(card.getAttribute('data-tier-picker'), 10);
            const name = card.getAttribute('data-tier-name') || 'Tier';
            const tierKey = card.getAttribute('data-tier-key') || resolveTierKey(name);
            const styleSet = TIER_STYLES[tierKey] || TIER_STYLES.gold;
            const pricePaise = parseInt(card.getAttribute('data-tier-price') || '0', 10);
            const catSeats = byCat.get(catId) || [];
            const qty = catSeats.length;

            const qtySpan = document.getElementById(`tier_qty_${catId}`);
            if (qtySpan) qtySpan.textContent = qty > 0 ? `${qty} selected` : '0';

            const cardBadge = document.getElementById(`card_selected_badge_${catId}`);
            if (cardBadge) {
                cardBadge.textContent = `${qty} selected`;
                cardBadge.classList.toggle('hidden', qty === 0);
            }

            const seatsBox = document.getElementById(`tier_selected_seats_${catId}`);
            if (seatsBox) {
                if (qty > 0) {
                    seatsBox.innerHTML = catSeats.map((s) => `
                        <button type="button" onclick="toggleSeatSelection('${escapeHtml(s.code)}')"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border ${styleSet.chip} hover:border-[#FCA5A5] font-mono text-[11px] font-semibold transition">
                            <span>${escapeHtml(s.label)}</span>
                            <span>&times;</span>
                        </button>
                    `).join('');
                    seatsBox.classList.remove('hidden');
                } else {
                    seatsBox.innerHTML = '';
                    seatsBox.classList.add('hidden');
                }
            }

            ['border-[#60A5FA]', 'border-[#D4AF37]', 'border-[#CBD5E1]', 'border-[#C47D4E]', 'ring-1', 'ring-2', 'ring-[#3B82F6]', 'ring-[#D4AF37]', 'ring-[#CBD5E1]', 'ring-[#C47D4E]'].forEach((cls) => {
                card.classList.remove(cls);
            });
            if (qty > 0) {
                card.classList.add(styleSet.ringBorder, 'ring-1', styleSet.ringColor);
            }

            document.querySelectorAll(`[data-tier-card="${catId}"]`).forEach((el) => {
                ['ring-2', 'ring-[#3B82F6]', 'ring-[#D4AF37]', 'ring-[#CBD5E1]', 'ring-[#C47D4E]'].forEach((cls) => el.classList.remove(cls));
                if (qty > 0 || activeTierFilter === String(catId)) {
                    el.classList.add('ring-2', styleSet.ringColor);
                }
            });

            if (qty > 0) {
                const seatLabels = catSeats.map((s) => s.label).join(', ');
                breakdownLines.push(`
                    <div class="space-y-0.5 text-[#0D141F]">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold">${qty} &times; ${escapeHtml(name)}</span>
                            <span class="font-semibold text-[#8D662A]">${formatInrWhole(pricePaise * qty)}</span>
                        </div>
                        <div class="text-[11px] font-mono text-[#54524C]">Seats: ${escapeHtml(seatLabels)}</div>
                    </div>
                `);

                const iCat = document.createElement('input');
                iCat.type = 'hidden';
                iCat.name = `items[${itemIdx}][ticket_category_id]`;
                iCat.value = String(catId);

                const iQty = document.createElement('input');
                iQty.type = 'hidden';
                iQty.name = `items[${itemIdx}][quantity]`;
                iQty.value = String(qty);

                container.append(iCat, iQty);

                catSeats.forEach((s) => {
                    const iSeat = document.createElement('input');
                    iSeat.type = 'hidden';
                    iSeat.name = `items[${itemIdx}][seat_codes][]`;
                    iSeat.value = s.code;
                    container.appendChild(iSeat);
                });

                itemIdx++;
            }
        });

        if (totalSeats === 0) {
            if (breakdownEl) {
                breakdownEl.innerHTML = '<div class="text-[#6E6B62]">Select seats on the auditorium map above</div>';
            }
            totalEl.textContent = '₹0';
        } else {
            if (breakdownEl) {
                breakdownEl.innerHTML = breakdownLines.join('');
            }
            totalEl.textContent = formatInrWhole(totalPaise);
        }
    }

    function renderTierSelector() {
        filterSeatMap(activeTierFilter);
        renderSeatSelection();
    }

    function setSeatMapWing(wing) {
        const allowed = ['both', 'left', 'right'].includes(wing) ? wing : 'both';
        const inner = document.getElementById('auditorium_map_inner');
        const hint = document.getElementById('mobile_map_hint');
        if (inner) {
            inner.setAttribute('data-wing-view', allowed);
        }
        document.querySelectorAll('[data-wing-btn]').forEach((btn) => {
            const active = btn.getAttribute('data-wing-btn') === allowed;
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.className = active
                ? 'px-2.5 py-1.5 rounded-lg text-[11px] font-semibold border transition bg-[#F5F3EE] text-[#0D141F] border-white shadow-sm'
                : 'px-2.5 py-1.5 rounded-lg text-[11px] font-semibold border transition bg-[#0D1522] text-[#B8C0CC] border-white/[0.14] hover:border-[#D4AF37]/50';
        });
        if (hint) {
            hint.textContent = allowed === 'both'
                ? 'Swipe sideways or pick Left / Right wing to fit'
                : (allowed === 'left'
                    ? 'Showing Left Wing (Seats 1–12 & Sofa 1–7)'
                    : 'Showing Right Wing (Seats 13–24 & Sofa 8–14)');
        }
    }

    function scrollToTierSection(catId) {
        if (catId === 'ALL' || catId === undefined || catId === null) {
            document.getElementById('auditorium_seat_map')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return;
        }
        const tierId = String(catId);
        const targetEl = document.querySelector(`[data-section-banner="${tierId}"]`)
            || document.querySelector(`[data-row-category="${tierId}"]`)
            || document.getElementById('auditorium_seat_map');
        if (!targetEl) return;

        const headerHeight = document.querySelector('header')?.getBoundingClientRect().height || 64;
        const targetTop = Math.max(0, window.scrollY + targetEl.getBoundingClientRect().top - headerHeight - 20);
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({
            top: targetTop,
            behavior: prefersReducedMotion ? 'auto' : 'smooth',
        });

        const bannerPill = document.querySelector(`[data-section-pill="${tierId}"]`);
        const matchingRows = document.querySelectorAll(`[data-row-category="${tierId}"]`);
        bannerPill?.classList.add('ring-2', 'ring-[#E2B96F]/85', 'scale-[1.03]');
        matchingRows.forEach((row) => row.classList.add('bg-[#E2B96F]/[0.07]', 'rounded-lg'));
        window.setTimeout(() => {
            bannerPill?.classList.remove('ring-2', 'ring-[#E2B96F]/85', 'scale-[1.03]');
            matchingRows.forEach((row) => row.classList.remove('bg-[#E2B96F]/[0.07]', 'rounded-lg'));
        }, 1200);
    }

    function selectCategory(catId) {
        filterSeatMap(catId);
        renderSeatSelection();
        scrollToTierSection(catId);
    }

    const SEATS_STATUS_URL = @json(route('event.seats-status', [], false));
    let isSyncingSeats = false;
    let isSubmittingBooking = false;

    async function syncLiveSeatStatuses() {
        if (isSyncingSeats || !SEATS_STATUS_URL) return [];
        isSyncingSeats = true;
        try {
            const res = await fetch(SEATS_STATUS_URL, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            if (!res.ok) return [];
            const payload = await res.json();
            const map = payload?.seat_statuses || {};
            const droppedSeats = [];

            document.querySelectorAll('[data-seat-code]').forEach((btn) => {
                const code = btn.getAttribute('data-seat-code');
                if (!code || !Object.prototype.hasOwnProperty.call(map, code)) return;

                const nextState = map[code];
                const prevState = btn.getAttribute('data-seat-status');
                if (prevState === nextState) return;

                btn.setAttribute('data-seat-status', nextState);
                const isAvail = nextState === 'AVAILABLE';
                btn.classList.remove('seat-btn-available', 'seat-btn-occupied', 'seat-btn-reserved');
                if (nextState === 'RESERVED') {
                    btn.classList.add('seat-btn-reserved');
                    btn.disabled = true;
                    btn.removeAttribute('onclick');
                    btn.innerHTML = '<span class="text-[8.5px] sm:text-[9px] tracking-tighter">R</span>';
                } else if (!isAvail) {
                    btn.classList.add('seat-btn-occupied');
                    btn.disabled = true;
                    btn.removeAttribute('onclick');
                    btn.innerHTML = '<span>&times;</span>';
                } else {
                    btn.classList.add('seat-btn-available');
                    btn.disabled = false;
                    btn.setAttribute('onclick', `toggleSeatSelection('${code}')`);
                    const num = code.replace(/^[A-Z]+-?/, '');
                    btn.innerHTML = `<span>${escapeHtml(num)}</span>`;
                }

                if (!isAvail && selectedSeats.has(code)) {
                    const dropped = selectedSeats.get(code);
                    droppedSeats.push(dropped?.label || code);
                    selectedSeats.delete(code);
                }
            });

            if (droppedSeats.length > 0) {
                renderSeatSelection();
                showCartFeedback(`Seat(s) ${droppedSeats.join(', ')} were just reserved by another guest. The map has been updated — please choose another available seat.`);
            }

            return droppedSeats;
        } catch {
            return [];
        } finally {
            isSyncingSeats = false;
        }
    }

    setInterval(() => {
        if (!document.hidden) {
            syncLiveSeatStatuses();
        }
    }, 12000);

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            syncLiveSeatStatuses();
        }
    });

    document.getElementById('event_registration_form')?.addEventListener('submit', async function (e) {
        if (selectedSeats.size < 1) {
            e.preventDefault();
            showCartFeedback('Please tap at least 1 available seat on the Chavara Auditorium seat map above before submitting.');
            document.getElementById('auditorium_seat_map')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        e.preventDefault();
        if (isSubmittingBooking) return;

        const form = this;
        const submitBtn = document.getElementById('submit_btn');
        const originalText = submitBtn ? submitBtn.textContent : 'Request Reservation →';
        isSubmittingBooking = true;
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Locking Seats...';
        }
        showCartFeedback('');

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                || form.querySelector('input[name="_token"]')?.value
                || '';
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: new FormData(form),
            });

            const contentType = res.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                form.submit();
                return;
            }

            const data = await res.json();
            if (res.ok && data?.payment_url) {
                window.location.href = data.payment_url;
                return;
            }

            if (res.status === 422) {
                await syncLiveSeatStatuses();
                const errList = data?.errors ? Object.values(data.errors).flat() : [];
                const errMsg = errList[0] || data?.message || 'Selected seat(s) are no longer available. Please pick another seat.';
                showCartFeedback(errMsg);
                document.getElementById('auditorium_seat_map')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                showCartFeedback(data?.message || 'Unable to reserve seats right now. Please try again.');
            }
        } catch {
            form.submit();
            return;
        } finally {
            isSubmittingBooking = false;
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        }
    });

    function clearPresetHighlight() {
        document.querySelectorAll('[data-preset-btn]').forEach((btn) => {
            btn.className = 'py-2.5 px-3 rounded-lg border text-sm font-semibold transition bg-[#1C283B] text-[#F5F3EE] border-white/[0.12] hover:border-[#D4AF37]/50';
        });
        const customBtn = document.getElementById('donate_custom_btn');
        if (customBtn) {
            customBtn.className = 'py-2.5 px-3 rounded-lg border text-sm font-semibold transition bg-[#1C283B] text-[#E2B96F] border-[#D4AF37]/40 hover:border-[#D4AF37]';
        }
    }

    function updateDonationSummary(amount) {
        const summaryEl = document.getElementById('donate_selected_summary');
        const num = parseInt(amount || 0, 10);
        if (summaryEl) {
            summaryEl.textContent = num > 0 ? `Selected: ₹${num.toLocaleString('en-IN')}` : 'Enter custom amount';
        }
    }

    function setDonationAmount(amount, clickedBtn) {
        const input = document.getElementById('donate_amount_rupees');
        const customPanel = document.getElementById('donate_custom_panel');
        if (input) input.value = amount;
        if (customPanel) customPanel.classList.add('hidden');
        clearPresetHighlight();
        if (clickedBtn) {
            clickedBtn.className = 'py-2.5 px-3 rounded-lg border text-sm font-semibold transition bg-[#F5F3EE] text-[#0D141F] border-white';
        }
        updateDonationSummary(amount);
    }

    function enableCustomDonationAmount() {
        clearPresetHighlight();
        const customBtn = document.getElementById('donate_custom_btn');
        const customPanel = document.getElementById('donate_custom_panel');
        const input = document.getElementById('donate_amount_rupees');
        if (customBtn) {
            customBtn.className = 'py-2.5 px-3 rounded-lg border text-sm font-semibold transition bg-[#F5F3EE] text-[#0D141F] border-white';
        }
        if (customPanel) {
            customPanel.classList.remove('hidden');
        }
        if (input) {
            input.focus();
            input.select();
            updateDonationSummary(input.value);
        }
    }

    function syncCustomDonationAmount(val) {
        clearPresetHighlight();
        const customBtn = document.getElementById('donate_custom_btn');
        if (customBtn) {
            customBtn.className = 'py-2.5 px-3 rounded-lg border text-sm font-semibold transition bg-[#F5F3EE] text-[#0D141F] border-white';
        }
        updateDonationSummary(val);
    }

    function initFloatingPaths() {
        const svgs = document.querySelectorAll('.floating-paths-svg[data-fp-layer]');
        if (!svgs.length) return;
        const ns = 'http://www.w3.org/2000/svg';

        svgs.forEach((svg) => {
            if (svg.childElementCount > 0) return;
            const pos = parseInt(svg.getAttribute('data-fp-layer') || '1', 10) || 1;
            const tiers = ['fp-tier-a', 'fp-tier-b', 'fp-tier-c'].map((cls) => {
                const g = document.createElementNS(ns, 'g');
                g.setAttribute('class', cls);
                return g;
            });

            for (let i = 0; i < 24; i++) {
                const path = document.createElementNS(ns, 'path');
                const step = i * 1.4;
                const xStart = -(380 - step * 5 * pos);
                const yStart = -(189 + step * 6);
                const c1x = -(312 - step * 5 * pos);
                const c1y = 216 - step * 6;
                const midX = 152 - step * 5 * pos;
                const midY = 343 - step * 6;
                const c2x = 616 - step * 5 * pos;
                const c2y = 470 - step * 6;
                const endX = 684 - step * 5 * pos;
                const endY = 875 - step * 6;
                path.setAttribute(
                    'd',
                    `M${xStart} ${yStart} C${xStart} ${yStart} ${c1x} ${c1y} ${midX} ${midY} C${c2x} ${c2y} ${endX} ${endY} ${endX} ${endY}`
                );
                const isGold = i % 3 === 0;
                const op = isGold
                    ? (0.14 + i * 0.008).toFixed(2)
                    : (0.12 + i * 0.007).toFixed(2);
                path.setAttribute('stroke', isGold ? `rgba(212, 175, 55, ${op})` : `rgba(96, 165, 250, ${op})`);
                path.setAttribute('stroke-width', (0.7 + i * 0.045).toFixed(2));
                path.setAttribute('stroke-linecap', 'round');
                tiers[i % 3].appendChild(path);
            }
            tiers.forEach((g) => svg.appendChild(g));
        });
    }

    function renderDonationProgress(progress, pulseHighlight = false) {
        if (!progress || typeof progress !== 'object') return;
        const raisedEl = document.getElementById('donation_raised_amount');
        const targetEl = document.getElementById('donation_target_amount');
        const donorsEl = document.getElementById('donation_donors_count');
        const pctEl = document.getElementById('donation_progress_percent');
        const remainingEl = document.getElementById('donation_remaining_amount');
        const barEl = document.getElementById('donation_progress_bar');
        const fillEl = document.getElementById('donation_progress_fill');
        const goalCard = document.getElementById('donation_goal_card');

        const pct = Math.max(0, Math.min(100, Number(progress.percentage ?? 0)));
        const raisedPaise = Number(progress.raised_paise ?? 0);
        const remainingPaise = Number(progress.remaining_paise ?? 0);
        const donors = Number(progress.contributors_count ?? 0);

        if (raisedEl && progress.formatted_raised) raisedEl.textContent = progress.formatted_raised;
        if (targetEl && progress.formatted_target) targetEl.textContent = progress.formatted_target;
        if (donorsEl) donorsEl.textContent = `${donors} ${donors === 1 ? 'Contribution' : 'Contributions'}`;
        if (pctEl) pctEl.textContent = `${pct.toFixed(1)}%`;
        if (remainingEl) {
            remainingEl.textContent = remainingPaise > 0 && progress.formatted_remaining
                ? `${progress.formatted_remaining} left to reach goal`
                : '₹15 Lakh Goal Reached!';
        }
        if (barEl) {
            barEl.setAttribute('aria-valuemax', String(progress.target_rupees ?? 1500000));
            barEl.setAttribute('aria-valuenow', String(progress.raised_rupees ?? 0));
        }
        if (fillEl) {
            fillEl.style.width = raisedPaise > 0 ? `${Math.max(1.5, pct)}%` : '0%';
        }
        if (pulseHighlight && goalCard) {
            goalCard.classList.add('ring-2', 'ring-[#D4AF37]/75');
            window.setTimeout(() => {
                goalCard.classList.remove('ring-2', 'ring-[#D4AF37]/75');
            }, 1400);
        }
    }

    async function refreshDonationProgress() {
        const card = document.getElementById('donation_goal_card');
        const url = card?.getAttribute('data-progress-url');
        if (!url) return;
        try {
            const res = await fetch(url, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            if (!res.ok) return;
            const payload = await res.json();
            if (payload?.donation_progress) {
                renderDonationProgress(payload.donation_progress, false);
            }
        } catch {
            // Silent ignore on transient network hiccup
        }
    }

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            refreshDonationProgress();
        }
    });

    document.getElementById('cause_donation_form')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const form = this;
        const feedback = document.getElementById('donate_feedback_box');
        const submitBtn = document.getElementById('donate_submit_btn');
        if (!feedback || !submitBtn) return;

        submitBtn.disabled = true;
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Recording Contribution...';
        feedback.classList.add('hidden');

        try {
            const formData = new FormData(form);
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': formData.get('_token'),
                },
                body: formData,
            });

            const csrfToken = formData.get('_token');
            const data = await res.json();
            const escHtml = (val) => String(val ?? '').replace(/[&<>"']/g, (ch) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            })[ch]);

            if (!res.ok) {
                const errMsg = data?.errors ? Object.values(data.errors).flat()[0] : (data?.message || 'Unable to process donation.');
                feedback.className = 'p-4 rounded-xl border border-[#F87171]/40 bg-[#2A1016] text-[#FCA5A5] text-xs space-y-2';
                feedback.textContent = errMsg;
                feedback.classList.remove('hidden');
            } else {
                if (data.donation_progress) {
                    renderDonationProgress(data.donation_progress, true);
                }
                feedback.className = 'p-5 rounded-xl border border-[#D4AF37]/45 bg-[#1C283B] text-[#F5F3EE] text-xs space-y-4';
                feedback.innerHTML = `
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="font-semibold text-[#E2B96F] text-sm">Step 2: Complete UPI Payment &bull; Ref: <span class="font-mono">${escHtml(data.donation_reference)}</span></div>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#111927] border border-[#D4AF37]/40 text-[10px] uppercase tracking-wider font-semibold text-[#E2B96F]">Awaiting Payment</span>
                    </div>
                    <p class="text-[#9BA3B0] leading-relaxed">${escHtml(data.message)}</p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <button type="button" id="donate_open_upi_btn" aria-expanded="false" aria-controls="donate_upi_payment_panel"
                            class="btn-antique-gold px-4 py-2 rounded-lg font-semibold transition">
                            Pay ${escHtml(data.formatted_amount)} via UPI &rarr;
                        </button>
                        <a id="donate_wa_screenshot_btn" href="${escHtml(data.whatsapp_screenshot_url || ('https://wa.me/' + encodeURIComponent(data.whatsapp_desk_phone || '919895126810')))}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white font-semibold transition">
                            <span>Send Screenshot on WhatsApp &rarr;</span>
                        </a>
                        <a href="${escHtml(data.acknowledgement_url)}" class="btn-obsidian-outline px-4 py-2 rounded-lg font-semibold transition">
                            Open Payment &amp; UTR Page &rarr;
                        </a>
                    </div>
                    <div id="donate_upi_payment_panel" class="hidden pt-4 border-t border-white/[0.1]">
                        <div class="grid sm:grid-cols-12 gap-5 items-center">
                            <div class="sm:col-span-5 text-center space-y-2">
                                <div class="inline-block p-2.5 bg-white rounded-lg border border-[#D4AF37]/45 max-w-[175px] [&>svg]:w-full [&>svg]:h-auto">
                                    ${data.qr_svg || ''}
                                </div>
                                <div class="text-[10px] uppercase tracking-wider text-[#E2B96F] font-semibold">Scan with GPay / PhonePe / Paytm</div>
                            </div>
                            <div class="sm:col-span-7 space-y-3">
                                <div class="p-3 rounded-lg bg-[#111927] border border-white/[0.08] space-y-1.5">
                                    <div class="text-[10px] uppercase tracking-wider text-[#9BA3B0]">Payee &bull; ${escHtml(data.payee_name || 'Joygivers')}</div>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="font-mono text-xs font-semibold text-[#F5F3EE]">${escHtml(data.upi_vpa)}</span>
                                        <button type="button" id="donate_copy_vpa_btn" class="px-2.5 py-1 rounded bg-[#162030] border border-white/[0.14] hover:border-[#D4AF37]/50 text-[11px] font-semibold text-[#E2B96F] transition">
                                            Copy UPI ID
                                        </button>
                                    </div>
                                    <a href="${escHtml(data.upi_uri)}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#E2B96F] hover:underline pt-0.5">
                                        <span>Open Mobile UPI App &rarr;</span>
                                    </a>
                                </div>
                                <form id="donate_confirm_utr_form" class="space-y-2">
                                    <label for="inline_donate_utr" class="block text-[11px] font-semibold text-[#F5F3EE]">
                                        Completed payment? Enter 12-digit UTR and/or attach UPI screenshot
                                    </label>
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <input type="text" id="inline_donate_utr" minlength="6" maxlength="35" pattern="[A-Za-z0-9\-_]{6,35}" placeholder="e.g. 432918273645"
                                            class="min-w-0 flex-1 px-3 py-2 rounded-lg bg-[#111927] border border-white/[0.16] text-xs font-mono text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                                        <button type="submit" id="donate_confirm_utr_btn"
                                            class="btn-ivory-primary px-4 py-2 rounded-lg text-xs font-semibold whitespace-nowrap transition">
                                            Confirm Payment &rarr;
                                        </button>
                                    </div>
                                    <div>
                                        <input type="file" id="inline_donate_screenshot" accept="image/jpeg,image/png,image/webp"
                                            class="w-full text-[11px] text-[#9BA3B0] file:mr-2 file:py-1 file:px-2.5 file:rounded file:border file:border-[#D4AF37]/40 file:text-[11px] file:font-semibold file:bg-[#162030] file:text-[#E2B96F] bg-[#111927] border border-white/[0.14] rounded-lg p-1 cursor-pointer">
                                    </div>
                                    <div id="inline_donate_utr_err" class="hidden text-[11px] text-[#FCA5A5]"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                `;
                feedback.classList.remove('hidden');

                const openBtn = document.getElementById('donate_open_upi_btn');
                const upiPanel = document.getElementById('donate_upi_payment_panel');
                const copyBtn = document.getElementById('donate_copy_vpa_btn');
                const utrForm = document.getElementById('donate_confirm_utr_form');
                const waDonateBtn = document.getElementById('donate_wa_screenshot_btn');
                const inlineUtrInput = document.getElementById('inline_donate_utr');
                const inlineScreenshotInput = document.getElementById('inline_donate_screenshot');

                function syncInlineDonateWaLink() {
                    if (!waDonateBtn) return;
                    const liveUtr = (inlineUtrInput?.value || '').trim();
                    const desk = data.whatsapp_desk_phone || '919895126810';
                    const text = [
                        '*Joygivers • Raag-E-Ishq Payment Screenshot*',
                        '',
                        `• *Reference:* ${data.donation_reference}`,
                        `• *Name:* ${data.donor_name || 'Supporter'}`,
                        '• *Details:* Cause Donation (Zero Seats)',
                        `• *Amount Paid:* ${data.formatted_amount}`,
                        `• *UTR / Ref:* ${liveUtr || 'Attached in screenshot below'}`,
                        `• *Verification Link:* ${data.acknowledgement_url}`,
                        '',
                        'Attaching my UPI payment screenshot here for quick verification.'
                    ].join('\n');
                    waDonateBtn.href = `https://wa.me/${encodeURIComponent(desk)}?text=${encodeURIComponent(text)}`;
                }

                inlineUtrInput?.addEventListener('input', syncInlineDonateWaLink);

                openBtn?.addEventListener('click', () => {
                    upiPanel?.classList.remove('hidden');
                    openBtn.setAttribute('aria-expanded', 'true');
                    upiPanel?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    inlineUtrInput?.focus();
                });

                copyBtn?.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(String(data.upi_vpa || ''));
                        copyBtn.textContent = 'Copied!';
                        setTimeout(() => { copyBtn.textContent = 'Copy UPI ID'; }, 2000);
                    } catch {
                        copyBtn.textContent = data.upi_vpa || '';
                    }
                });

                utrForm?.addEventListener('submit', async (ev) => {
                    ev.preventDefault();
                    const utrBtn = document.getElementById('donate_confirm_utr_btn');
                    const utrErr = document.getElementById('inline_donate_utr_err');
                    const utrVal = inlineUtrInput?.value.trim() || '';
                    const file = inlineScreenshotInput?.files?.[0] || null;
                    if (utrVal.length > 0 && (utrVal.length < 6 || utrVal.length > 35 || !/^[A-Za-z0-9\-_]+$/.test(utrVal))) {
                        if (utrErr) {
                            utrErr.textContent = 'UTR reference must be 6–35 alphanumeric characters or dashes (no spaces).';
                            utrErr.classList.remove('hidden');
                        }
                        return;
                    }
                    if (utrVal.length < 6 && !file) {
                        if (utrErr) {
                            utrErr.textContent = 'Please enter a valid 6–35 character UTR reference or attach a UPI screenshot.';
                            utrErr.classList.remove('hidden');
                        }
                        return;
                    }

                    if (utrBtn) {
                        utrBtn.disabled = true;
                        utrBtn.textContent = 'Recording...';
                    }
                    utrErr?.classList.add('hidden');

                    try {
                        const submitUrl = data.submit_payment_url || `/donations/${encodeURIComponent(data.donation_reference)}/submit-payment`;
                        const proofBody = new FormData();
                        if (utrVal !== '') {
                            proofBody.append('utr_reference', utrVal);
                        }
                        if (file) {
                            const compressed = await window.joygiversCompressScreenshot(file);
                            if (compressed?.file) {
                                proofBody.append('payment_screenshot', compressed.file, compressed.name);
                            } else if (compressed?.dataUrl) {
                                proofBody.append('payment_screenshot_data_client', compressed.dataUrl);
                                proofBody.append('payment_screenshot_name_client', compressed.name || 'payment-screenshot.jpg');
                            } else {
                                proofBody.append('payment_screenshot', file);
                            }
                        }
                        const confirmRes = await fetch(submitUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken || '',
                            },
                            body: proofBody,
                        });
                        const confirmData = await confirmRes.json();
                        if (!confirmRes.ok) {
                            const msg = confirmData?.errors ? Object.values(confirmData.errors).flat()[0] : (confirmData?.message || 'Unable to verify UTR reference.');
                            if (utrErr) {
                                utrErr.textContent = msg;
                                utrErr.classList.remove('hidden');
                            }
                        } else {
                            if (confirmData.donation_progress) {
                                renderDonationProgress(confirmData.donation_progress, true);
                            }
                            feedback.className = 'p-5 rounded-xl border border-[#D4AF37]/60 bg-[#162030] text-[#F5F3EE] text-xs space-y-3';
                            feedback.innerHTML = `
                                <div class="flex items-center gap-2.5">
                                    <span class="w-6 h-6 rounded-full bg-[#D4AF37] text-[#0B0D10] inline-flex items-center justify-center font-bold text-xs flex-shrink-0">&#10003;</span>
                                    <div class="font-semibold text-[#E2B96F] text-sm">Thank You for Your Payment! &bull; Ref: <span class="font-mono">${escHtml(confirmData.donation_reference)}</span></div>
                                </div>
                                <p class="text-[#F5F3EE] leading-relaxed">${escHtml(confirmData.message)}</p>
                                <div class="flex flex-wrap items-center gap-3 pt-1">
                                    <a href="${escHtml(confirmData.acknowledgement_url)}" class="btn-antique-gold px-4 py-2 rounded-lg font-semibold transition">
                                        View / Print Official Receipt &rarr;
                                    </a>
                                    <span class="font-mono text-[11px] text-[#9BA3B0]">UTR: ${escHtml(confirmData.utr_reference)}</span>
                                </div>
                            `;
                        }
                    } catch {
                        if (utrErr) {
                            utrErr.textContent = 'Network issue while recording UTR. Please use the Payment & UTR Page button above.';
                            utrErr.classList.remove('hidden');
                        }
                    } finally {
                        if (utrBtn) {
                            utrBtn.disabled = false;
                            utrBtn.textContent = 'Confirm Payment →';
                        }
                    }
                });

                form.reset();
                const defaultPresetBtn = document.querySelector('[data-preset-btn="2500"]');
                setDonationAmount(2500, defaultPresetBtn);
            }
        } catch (err) {
            form.submit();
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });

    function normalizePhoneDigits(raw) {
        let digits = String(raw || '').replace(/[^0-9]/g, '');
        if (digits.length > 10 && digits.startsWith('91')) {
            digits = digits.slice(-10);
        }
        return digits.slice(0, 10);
    }

    function bindNumericPhoneInputs() {
        document.querySelectorAll('input[data-numeric-phone]').forEach((input) => {
            if (input.dataset.phoneBound === '1') return;
            input.dataset.phoneBound = '1';

            input.addEventListener('beforeinput', (e) => {
                if (e.inputType === 'insertText' && e.data && /[^0-9]/.test(e.data)) {
                    e.preventDefault();
                }
            });

            input.addEventListener('input', () => {
                const clean = normalizePhoneDigits(input.value);
                if (input.value !== clean) {
                    input.value = clean;
                }
            });
        });
    }

    bindNumericPhoneInputs();

    document.addEventListener('DOMContentLoaded', () => {
        bindNumericPhoneInputs();
        if (typeof initFloatingPaths === 'function') {
            initFloatingPaths();
        }
        const preselectedOldSeats = @json(collect(old('items', []))->flatMap(fn ($row) => is_array($row['seat_codes'] ?? null) ? $row['seat_codes'] : [])->values()->all());
        if (Array.isArray(preselectedOldSeats) && preselectedOldSeats.length > 0) {
            preselectedOldSeats.forEach((code) => {
                const btn = document.querySelector(`[data-seat-code="${CSS.escape(String(code))}"]`);
                if (btn && !btn.disabled) {
                    const preCatName = btn.getAttribute('data-seat-cat-name') || 'Seat';
                    selectedSeats.set(String(code), {
                        code: String(code),
                        label: btn.getAttribute('data-seat-label') || String(code),
                        catId: parseInt(btn.getAttribute('data-seat-cat') || '0', 10),
                        catName: preCatName,
                        tierKey: resolveTierKey(preCatName),
                        pricePaise: parseInt(btn.getAttribute('data-seat-price') || '0', 10),
                    });
                }
            });
        }
        if (typeof renderTierSelector === 'function') {
            renderTierSelector();
        }

        const cards = Array.from(document.querySelectorAll('#orbit_fan_stage [data-orbit-idx]'));
        const statusText = document.getElementById('orbit_status_text');
        const prevBtn = document.getElementById('orbit_prev_btn');
        const nextBtn = document.getElementById('orbit_next_btn');
        if (!cards.length) return;

        const labels = [
            'The Frontline',
            'The Rhythm Section',
            'The Live Band',
            'Chavara Hall'
        ];
        const total = cards.length;
        let activeIdx = 0;
        let autoTimer = null;

        function layoutOrbit() {
            cards.forEach((card, idx) => {
                const isActive = idx === activeIdx;
                card.classList.toggle('border-[#D4AF37]/70', isActive);
                card.classList.toggle('border-white/[0.1]', !isActive);
                card.style.transform = isActive ? 'translateY(-4px)' : 'translateY(0)';
                card.setAttribute('aria-current', isActive ? 'true' : 'false');
            });

            if (statusText) {
                statusText.textContent = `Card ${activeIdx + 1} of ${total} • ${labels[activeIdx] || ''}`;
            }
        }

        window.orbitGoTo = function (idx) {
            activeIdx = ((idx % total) + total) % total;
            layoutOrbit();
        };

        function stepOrbit(dir) {
            orbitGoTo(activeIdx + dir);
        }

        function startAutoOrbit() {
            clearInterval(autoTimer);
            autoTimer = setInterval(() => stepOrbit(1), 3200);
        }

        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') startAutoOrbit();
        });

        prevBtn?.addEventListener('click', () => { stepOrbit(-1); startAutoOrbit(); });
        nextBtn?.addEventListener('click', () => { stepOrbit(1); startAutoOrbit(); });

        layoutOrbit();
        startAutoOrbit();

        // 9-Musician Looping Stacked Coverflow Showcase
        const mCards = Array.from(document.querySelectorAll('#musicians_coverflow_stage [data-musician-card]'));
        const mDots = Array.from(document.querySelectorAll('[data-musician-dot]'));
        const mLabel = document.getElementById('musician_active_label');
        const mCounter = document.getElementById('musician_counter_badge');
        const mPrev = document.getElementById('musician_prev_btn');
        const mNext = document.getElementById('musician_next_btn');
        const mStage = document.getElementById('musicians_coverflow_stage');

        if (mCards.length) {
            const mRoles = [
                'Hexon — Lead Electric Guitar',
                'Jobin — Keyboards & Synths',
                'Rajat Behera — Dholak & Percussion',
                'Sanwin Jenil — Bansuri Flute',
                'Yani — Classical Sitar',
                'Nikhil — Rhythm Pad',
                'Roshan — Bass Guitar',
                'Denil — Tabla',
                'Anoop — Harmonium',
            ];
            const mTotal = mCards.length;
            let mActive = 0;
            let mTimer = null;
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            function layoutMusicians() {
                mCards.forEach((card, idx) => {
                    let offset = (idx - mActive + mTotal) % mTotal;
                    if (offset > Math.floor(mTotal / 2)) {
                        offset -= mTotal;
                    }

                    card.classList.remove('border-[#D4AF37]/85', 'border-white/[0.16]');
                    if (offset === 0) {
                        card.style.transform = 'translate(-50%, -50%) scale(1)';
                        card.style.opacity = '1';
                        card.style.zIndex = '30';
                        card.style.filter = 'brightness(1)';
                        card.style.pointerEvents = 'auto';
                        card.classList.add('border-[#D4AF37]/85');
                        card.setAttribute('aria-current', 'true');
                    } else if (offset === -1) {
                        card.style.transform = 'translate(-98%, -50%) scale(0.84)';
                        card.style.opacity = '0.75';
                        card.style.zIndex = '20';
                        card.style.filter = 'brightness(0.62)';
                        card.style.pointerEvents = 'auto';
                        card.classList.add('border-white/[0.16]');
                        card.setAttribute('aria-current', 'false');
                    } else if (offset === 1) {
                        card.style.transform = 'translate(-2%, -50%) scale(0.84)';
                        card.style.opacity = '0.75';
                        card.style.zIndex = '20';
                        card.style.filter = 'brightness(0.62)';
                        card.style.pointerEvents = 'auto';
                        card.classList.add('border-white/[0.16]');
                        card.setAttribute('aria-current', 'false');
                    } else {
                        card.style.transform = 'translate(-50%, -50%) scale(0.68)';
                        card.style.opacity = '0';
                        card.style.zIndex = '10';
                        card.style.filter = 'brightness(0.4)';
                        card.style.pointerEvents = 'none';
                        card.classList.add('border-white/[0.16]');
                        card.setAttribute('aria-current', 'false');
                    }
                });

                mDots.forEach((dot, idx) => {
                    const isAct = idx === mActive;
                    dot.className = isAct
                        ? 'h-1.5 w-3.5 rounded-full bg-[#D4AF37] transition-all duration-300'
                        : 'h-1.5 w-1.5 rounded-full bg-white/25 hover:bg-white/50 transition-all duration-300';
                });

                if (mLabel) mLabel.textContent = mRoles[mActive] || '';
                if (mCounter) mCounter.textContent = `${mActive + 1} / ${mTotal}`;
            }

            window.musicianGoTo = function (idx) {
                mActive = ((idx % mTotal) + mTotal) % mTotal;
                layoutMusicians();
            };

            function startMusicianLoop() {
                if (prefersReducedMotion) return;
                clearInterval(mTimer);
                mTimer = setInterval(() => window.musicianGoTo(mActive + 1), 2500);
            }

            mPrev?.addEventListener('click', () => {
                window.musicianGoTo(mActive - 1);
                startMusicianLoop();
            });
            mNext?.addEventListener('click', () => {
                window.musicianGoTo(mActive + 1);
                startMusicianLoop();
            });
            mStage?.addEventListener('mouseenter', () => clearInterval(mTimer));
            mStage?.addEventListener('mouseleave', () => startMusicianLoop());
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    startMusicianLoop();
                } else {
                    clearInterval(mTimer);
                }
            });

            layoutMusicians();
            startMusicianLoop();
        }
    });
</script>
@include('public.partials.screenshot-compressor-script')
@endsection
