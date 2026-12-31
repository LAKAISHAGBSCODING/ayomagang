{{-- Cincin progres. $persen: 0 sampai 100. --}}
@props(['persen', 'warna' => 'var(--color-biru)', 'label'])

<div {{ $attributes->merge(['class' => 'relative grid size-28 shrink-0 place-items-center']) }} role="img" aria-label="{{ $label }}: {{ $persen }} persen">
    <svg viewBox="0 0 100 100" class="absolute inset-0 -rotate-90">
        <circle cx="50" cy="50" r="42" fill="none" stroke="currentColor" stroke-opacity=".14" stroke-width="11"/>
        <circle cx="50" cy="50" r="42" fill="none" stroke="{{ $warna }}" stroke-width="11" stroke-linecap="round"
            pathLength="100" stroke-dasharray="{{ $persen }} 100" @if ($persen <= 0) visibility="hidden" @endif class="cincin"/>
    </svg>
    <div class="text-center leading-tight">{{ $slot }}</div>
</div>
