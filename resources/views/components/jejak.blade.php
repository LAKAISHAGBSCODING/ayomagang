{{-- Garis waktu perjalanan pendaftaran. --}}
@props(['riwayat'])

<ol class="jejak">
    @foreach ($riwayat as $catatan)
        <li>
            <span class="titik titik-{{ $catatan->status->warna() }}"></span>
            <p class="font-semibold">{{ $catatan->status->label() }}</p>
            <p class="text-sm text-redup"><time datetime="{{ $catatan->created_at->toIso8601String() }}">{{ $catatan->created_at->translatedFormat('j M Y, H.i') }}</time></p>
            @if ($catatan->catatan) <p class="mt-1 whitespace-pre-line">{{ $catatan->catatan }}</p> @endif
        </li>
    @endforeach
</ol>
