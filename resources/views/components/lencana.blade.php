@props(['status' => null, 'warna' => null])

<span {{ $attributes->merge(['class' => 'lencana lencana-'.($warna ?? $status->warna())]) }}>{{ $status?->label() ?? $slot }}</span>
