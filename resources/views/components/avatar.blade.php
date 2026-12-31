@props(['nama', 'kecil' => false, 'kotak' => false])

@php
    // Inisial dari dua kata pertama: "Sari Dewi" menjadi "SD".
    $inisial = collect(explode(' ', $nama))->filter()->take(2)->map(fn ($kata) => mb_substr($kata, 0, 1))->implode('');
@endphp

<span aria-hidden="true" {{ $attributes->class([
    'inline-grid shrink-0 place-items-center bg-biru-muda font-semibold uppercase text-biru-tua',
    'size-8 text-xs' => $kecil,
    'size-12 text-base' => ! $kecil,
    'rounded-2xl' => $kotak,
    'rounded-full' => ! $kotak,
]) }}>{{ $inisial }}</span>
