<div id="{{ $id }}-details" tabindex="-1" class="mt-4 grid scroll-mt-4 gap-4 border-t border-[#D9EACA] pt-4 sm:mt-5 sm:pt-5 md:grid-cols-2 md:gap-x-6 md:gap-y-2 lg:scroll-mt-24">
    @foreach ($details as $heading => $paragraph)
        <div class="min-w-0 space-y-1.5 md:row-span-2 md:grid md:grid-rows-subgrid md:space-y-0">
            <h4 class="font-semibold leading-snug text-leaf-700">{{ $heading }}</h4>
            <p class="leading-relaxed text-forest-700">{{ $paragraph }}</p>
        </div>
    @endforeach
</div>
