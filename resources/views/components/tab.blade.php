{{-- Pilihan bersebelahan ala iOS. $opsi: daftar [url, label, aktif] --}}
@props(['opsi', 'label' => 'Saringan'])

<nav {{ $attributes->merge(['class' => 'tab']) }} aria-label="{{ $label }}">
    @foreach ($opsi as [$url, $teks, $aktif])
        <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif>{{ $teks }}</a>
    @endforeach
</nav>
