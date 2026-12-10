<div id="{{ $id }}-details" tabindex="-1" class="mt-4 scroll-mt-24 border-t border-[#D9EACA] pt-5 sm:mt-6 sm:pt-6">
    <div class="max-w-prose space-y-3.5 text-forest-700">
        @foreach ($details as [$type, $content])
            @switch($type)
                @case('title')
                    <h4 class="font-editorial text-xl font-medium leading-snug text-forest-900 sm:text-2xl">{{ $content }}</h4>
                    @break
                @case('heading')
                    <h5 class="pt-1 font-semibold leading-snug text-leaf-700">{{ $content }}</h5>
                    @break
                @case('lead')
                @case('label')
                    <p class="font-semibold leading-relaxed text-leaf-700">{{ $content }}</p>
                    @break
                @case('bullets')
                    <ul class="list-disc space-y-2 pl-5 leading-relaxed">
                        @foreach ($content as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                    @break
                @case('numbered')
                    <ol role="list" class="list-none space-y-2 pl-4 leading-relaxed">
                        @foreach ($content as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ol>
                    @break
                @case('quote')
                    <blockquote class="border-l-2 border-[#CFEBB9] pl-4 italic leading-relaxed">{{ $content }}</blockquote>
                    @break
                @case('link')
                    <p><a href="{{ $content }}" class="break-all font-semibold text-leaf-700 underline underline-offset-2">{{ $content }}</a></p>
                    @break
                @default
                    <p class="leading-relaxed">{{ $content }}</p>
            @endswitch
        @endforeach
    </div>
</div>
