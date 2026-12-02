@props([
    'position' => 1,
    'class' => '',
    'id' => null,
])

@php
    $fpId = $id ?? 'fp-' . \Illuminate\Support\Str::random(8);
    $fpPos = (int) $position === -1 ? -1 : 1;
@endphp

<div {{ $attributes->merge(['class' => 'floating-paths-wrapper ' . $class]) }}
     id="{{ $fpId }}"
     data-position="{{ $fpPos }}">
    <div class="floating-paths-layer" aria-hidden="true">
        <svg class="floating-paths-svg" viewBox="0 0 696 316" fill="none" preserveAspectRatio="xMidYMid slice" data-fp-layer="{{ $fpPos }}"></svg>
        <svg class="floating-paths-svg floating-paths-svg-secondary" viewBox="0 0 696 316" fill="none" preserveAspectRatio="xMidYMid slice" data-fp-layer="{{ -$fpPos }}"></svg>
    </div>
    <div class="floating-paths-content">
        {{ $slot }}
    </div>
</div>
