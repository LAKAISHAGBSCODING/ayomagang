@props(['nilai'])

<span {{ $attributes->merge(['class' => 'inline-flex gap-0.5']) }} role="img" aria-label="{{ $nilai }} dari 5 bintang">
    @for ($i = 1; $i <= 5; $i++)
        <x-ikon nama="bintang" class="size-4 {{ $i <= round($nilai) ? 'fill-kuning text-kuning' : 'text-garis-tua' }}" />
    @endfor
</span>
