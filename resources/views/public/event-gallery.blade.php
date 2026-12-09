@extends('layouts.app')

@section('title', 'Gallery — Raag-E-Ishq & JoyGivers Moments')

@section('content')
<section class="relative overflow-hidden bg-[#0D141F] text-[#F5F3EE] py-9 sm:py-14 lg:py-20">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 h-96 w-96 rounded-full bg-[#D4AF37]/10 blur-3xl"></div>

    <div class="page-shell relative space-y-5 sm:space-y-8 lg:space-y-10">
        <!-- Header & Actions -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 lg:gap-6 border-b border-white/[0.08] pb-5 sm:pb-8">
            <div class="grid justify-items-start gap-3 sm:gap-4 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#162030] border border-[#D4AF37]/35 text-[10.5px] uppercase tracking-[0.2em] font-semibold text-[#E2B96F]">
                    <span>JoyGivers &times; Raag-E-Ishq &bull; Archive</span>
                </div>
                <h1 class="font-serif-display text-3xl sm:text-5xl font-medium text-[#F5F3EE] !leading-[1.38]">
                    Gallery Highlights, Press &amp; Film
                </h1>
                <p class="text-xs sm:text-sm text-[#9BA3B0] leading-relaxed">
                    Watch the Jeevashraya inauguration film and explore press coverage, JoyMakers activities, and photos of the JoyGivers team in Kochi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('event.show') }}"
                   class="gallery-action btn-obsidian-outline inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs font-semibold transition">
                    <span>&larr; Back to Event</span>
                </a>
                <a href="{{ route('event.show') }}#tickets"
                   class="gallery-action btn-antique-gold inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs font-semibold transition">
                    <span>Reserve Concert Seats &rarr;</span>
                </a>
                <a href="{{ route('gallery.show') }}"
                   class="gallery-action inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#162030] border border-white/[0.12] hover:border-[#D4AF37]/45 text-xs font-semibold text-[#E2B96F] transition">
                    <span>JoyGivers Page</span>
                </a>
            </div>
        </div>

        <!-- Category Filter Pills -->
        <div class="flex flex-wrap gap-2" role="toolbar" aria-label="Filter event gallery items">
            <button type="button" data-ev-filter="all" aria-pressed="true"
                    class="ev-gallery-filter px-4 py-2 rounded-full text-xs font-semibold transition bg-[#D4AF37] text-[#0D141F] border border-[#D4AF37]">
                All Moments ({{ count($photos) + 1 }})
            </button>
            <button type="button" data-ev-filter="jeevashraya" aria-pressed="false"
                    class="ev-gallery-filter px-4 py-2 rounded-full text-xs font-semibold transition bg-[#162030] text-[#CBD5E1] border border-white/[0.12] hover:border-[#D4AF37]/50">
                Jeevashraya &amp; Film
            </button>
            <button type="button" data-ev-filter="press" aria-pressed="false"
                    class="ev-gallery-filter px-4 py-2 rounded-full text-xs font-semibold transition bg-[#162030] text-[#CBD5E1] border border-white/[0.12] hover:border-[#D4AF37]/50">
                Press Clippings
            </button>
            <button type="button" data-ev-filter="team" aria-pressed="false"
                    class="ev-gallery-filter px-4 py-2 rounded-full text-xs font-semibold transition bg-[#162030] text-[#CBD5E1] border border-white/[0.12] hover:border-[#D4AF37]/50">
                JoyGivers Team
            </button>
            <button type="button" data-ev-filter="joymakers" aria-pressed="false"
                    class="ev-gallery-filter px-4 py-2 rounded-full text-xs font-semibold transition bg-[#162030] text-[#CBD5E1] border border-white/[0.12] hover:border-[#D4AF37]/50">
                JoyMakers Youth
            </button>
            <button type="button" data-ev-filter="school" aria-pressed="false"
                    class="ev-gallery-filter px-4 py-2 rounded-full text-xs font-semibold transition bg-[#162030] text-[#CBD5E1] border border-white/[0.12] hover:border-[#D4AF37]/50">
                Vyasa Vidyalaya
            </button>
        </div>

        <!-- Featured Jeevashraya Inauguration Video -->
        @if (!empty($video))
            <div class="ev-gallery-item rounded-2xl bg-gradient-to-br from-[#162030] via-[#131C2B] to-[#0D141F] border border-[#D4AF37]/35 p-4 sm:p-6 lg:p-8 shadow-2xl"
                 data-category="{{ $video['category'] }} video">
                <div class="grid lg:grid-cols-12 gap-4 sm:gap-6 lg:gap-8 items-center">
                    <div class="lg:col-span-7 min-w-0">
                        <div class="aspect-video rounded-xl overflow-hidden bg-black border border-white/[0.12] shadow-xl">
                            <video controls playsinline preload="metadata"
                                   poster="{{ asset('images/gallery/' . $video['poster']) }}"
                                   class="w-full h-full object-contain">
                                <source src="{{ asset('images/gallery/' . $video['filename']) }}" type="video/mp4">
                                Your browser does not support embedded video playback.
                            </video>
                        </div>
                    </div>
                    <div class="lg:col-span-5 min-w-0 grid content-start justify-items-start gap-3 sm:gap-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#D4AF37]/15 border border-[#D4AF37]/40 text-[#E2B96F] text-[10.5px] font-bold uppercase tracking-[0.18em]">
                            {{ $video['badge'] }}
                        </span>
                        <h2 class="font-serif-display text-2xl sm:text-3xl font-medium text-[#F5F3EE] !leading-[1.38]">
                            {{ $video['title'] }}
                        </h2>
                        <p class="text-xs sm:text-sm text-[#CBD5E1] leading-relaxed">
                            {{ $video['caption'] }}
                        </p>
                        <div class="text-[11px] font-mono text-[#E2B96F]">
                            Mattancherry Jain Temple &bull; JoyGivers Initiative
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Responsive photo grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 sm:auto-rows-fr gap-6">
            @foreach ($photos as $idx => $photo)
                @php
                    $isPressOrContain = ($photo['fit'] ?? 'cover') === 'contain';
                    $categories = $photo['category'] === 'press' ? 'press jeevashraya' : $photo['category'];
                    $photoPath = 'gallery/' . $photo['filename'];
                    $photoUrl = !empty($photo['joygivers_asset']) ? route('joygivers.asset', ['file' => $photoPath]) : asset('images/' . $photoPath);
                @endphp
                <article class="ev-gallery-item group rounded-2xl bg-[#162030] border border-white/[0.1] hover:border-[#D4AF37]/50 overflow-hidden flex flex-col shadow-lg transition duration-300"
                         data-category="{{ $categories }}">
                    <button type="button" class="text-left flex-1 flex flex-col" data-ev-lightbox-index="{{ $idx }}">
                        <div class="aspect-[4/3] w-full overflow-hidden {{ $isPressOrContain ? 'bg-[#090E16] p-2.5' : 'bg-[#0D141F]' }}">
                            <img src="{{ $photoUrl }}"
                                 alt="{{ $photo['title'] }}"
                                 width="{{ $photo['width'] }}"
                                 height="{{ $photo['height'] }}"
                                 loading="{{ $idx < 3 ? 'eager' : 'lazy' }}"
                                 class="w-full h-full {{ $isPressOrContain ? 'object-contain group-hover:scale-[1.02]' : 'object-cover ' . $photo['object_position'] . ' group-hover:scale-[1.03]' }} transition duration-500">
                        </div>
                        <div class="p-4 sm:p-5 space-y-1.5 w-full flex-1 flex flex-col">
                            <div>
                                <div class="text-[10px] uppercase tracking-[0.18em] font-semibold text-[#E2B96F]">
                                    {{ $photo['tag'] }}
                                </div>
                                <h3 class="font-serif-display text-lg sm:text-xl font-medium text-[#F5F3EE] mt-2 !leading-[1.38]">
                                    {{ $photo['title'] }}
                                </h3>
                            </div>
                            <p class="text-xs text-[#9BA3B0] leading-relaxed">
                                {{ $photo['caption'] }}
                            </p>
                        </div>
                    </button>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Native <dialog> Fullscreen Photo Lightbox -->
<dialog id="ev-gallery-lightbox" closedby="any" aria-labelledby="ev-lightbox-title"
        class="m-auto w-[min(94vw,62rem)] max-h-[92dvh] rounded-2xl bg-[#0D141F] text-[#F5F3EE] border border-[#D4AF37]/40 p-0 shadow-2xl overflow-hidden">
    <div class="flex flex-col max-h-[92dvh]">
        <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-b border-white/[0.08] bg-[#090E16]">
            <div class="min-w-0">
                <h2 id="ev-lightbox-title" class="font-serif-display text-base sm:text-lg text-[#F5F3EE] break-words">Gallery Moment</h2>
                <p id="ev-lightbox-counter" class="text-[11px] font-mono text-[#E2B96F]"></p>
            </div>
            <form method="dialog">
                <button type="submit" aria-label="Close photo lightbox" autofocus
                        class="w-8 h-8 rounded-lg bg-[#162030] hover:bg-[#D4AF37] text-[#F5F3EE] hover:text-[#0D141F] font-bold text-lg flex items-center justify-center transition">
                    &times;
                </button>
            </form>
        </div>
        <div class="relative flex-1 min-h-0 bg-black/80 flex items-center justify-center p-3 sm:p-5 overflow-hidden">
            <button type="button" id="ev-lightbox-prev" aria-label="Previous photo"
                    class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-[#162030]/90 hover:bg-[#D4AF37] text-[#F5F3EE] hover:text-[#0D141F] border border-white/20 font-bold transition">
                &larr;
            </button>
            <img id="ev-lightbox-image" src="" alt="" class="max-h-[68dvh] w-auto max-w-full rounded-xl object-contain shadow-xl">
            <button type="button" id="ev-lightbox-next" aria-label="Next photo"
                    class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-[#162030]/90 hover:bg-[#D4AF37] text-[#F5F3EE] hover:text-[#0D141F] border border-white/20 font-bold transition">
                &rarr;
            </button>
        </div>
        <div class="px-5 py-3.5 border-t border-white/[0.08] bg-[#162030] text-xs sm:text-sm text-[#CBD5E1]">
            <p id="ev-lightbox-caption"></p>
        </div>
    </div>
</dialog>

<script>
    (() => {
        const filters = Array.from(document.querySelectorAll('.ev-gallery-filter'));
        const items = Array.from(document.querySelectorAll('.ev-gallery-item'));
        filters.forEach((btn) => {
            btn.addEventListener('click', () => {
                const cat = btn.getAttribute('data-ev-filter') || 'all';
                filters.forEach((b) => {
                    const active = b === btn;
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                    b.className = active
                        ? 'ev-gallery-filter px-4 py-2 rounded-full text-xs font-semibold transition bg-[#D4AF37] text-[#0D141F] border border-[#D4AF37]'
                        : 'ev-gallery-filter px-4 py-2 rounded-full text-xs font-semibold transition bg-[#162030] text-[#CBD5E1] border border-white/[0.12] hover:border-[#D4AF37]/50';
                });
                items.forEach((item) => {
                    const cats = (item.getAttribute('data-category') || '').split(/\s+/);
                    item.classList.toggle('hidden', cat !== 'all' && !cats.includes(cat));
                });
            });
        });

        const dialog = document.getElementById('ev-gallery-lightbox');
        const dlgImg = document.getElementById('ev-lightbox-image');
        const dlgTitle = document.getElementById('ev-lightbox-title');
        const dlgCaption = document.getElementById('ev-lightbox-caption');
        const dlgCounter = document.getElementById('ev-lightbox-counter');
        const triggers = Array.from(document.querySelectorAll('[data-ev-lightbox-index]'));
        let visibleTriggers = [];
        let idx = 0;

        function openAt(nextIdx) {
            if (!dialog || !visibleTriggers.length) return;
            idx = (nextIdx + visibleTriggers.length) % visibleTriggers.length;
            const el = visibleTriggers[idx];
            const img = el.querySelector('img');
            const h3 = el.querySelector('h3');
            const p = el.querySelector('p');
            if (dlgImg && img) {
                dlgImg.src = img.getAttribute('src') || '';
                dlgImg.alt = img.alt || '';
            }
            if (dlgTitle) dlgTitle.textContent = h3 ? h3.textContent : 'Gallery Moment';
            if (dlgCaption) dlgCaption.textContent = p ? p.textContent : '';
            if (dlgCounter) dlgCounter.textContent = `Photo ${idx + 1} of ${visibleTriggers.length}`;
            if (!dialog.open) dialog.showModal();
        }

        triggers.forEach((btn) => btn.addEventListener('click', () => {
            visibleTriggers = triggers.filter((trigger) => !trigger.closest('article').classList.contains('hidden'));
            openAt(visibleTriggers.indexOf(btn));
        }));
        document.getElementById('ev-lightbox-prev')?.addEventListener('click', () => openAt(idx - 1));
        document.getElementById('ev-lightbox-next')?.addEventListener('click', () => openAt(idx + 1));

        dialog?.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') openAt(idx - 1);
            if (e.key === 'ArrowRight') openAt(idx + 1);
        });
        dialog?.addEventListener('close', () => {
            dialog.returnValue = '';
        });

        if (dialog && !('closedBy' in HTMLDialogElement.prototype)) {
            let pressed = false;
            const outside = (e) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            dialog.addEventListener('pointerdown', (e) => { pressed = outside(e); });
            dialog.addEventListener('pointerup', (e) => { if (pressed && outside(e)) dialog.close(); });
        }
    })();
</script>
@endsection
