@props(['lowongan'])

<a href="{{ route('lowongan.show', $lowongan) }}" class="kartu kartu-tekan flex flex-col gap-4 p-5">
    <div class="flex items-start gap-3">
        <x-avatar :nama="$lowongan->perusahaan->nama" kotak />
        <div class="min-w-0">
            <h3 class="text-lg font-semibold leading-snug tracking-tight">{{ $lowongan->judul }}</h3>
            <p class="truncate text-sm text-redup">{{ $lowongan->perusahaan->nama }}</p>
        </div>
    </div>
    <ul class="grid gap-1.5 text-sm text-tinta/80">
        <li class="flex items-center gap-2"><x-ikon nama="lokasi" class="size-4 text-redup" /> {{ $lowongan->kota }}, {{ Str::lower($lowongan->sistem_kerja->label()) }}</li>
        <li class="flex items-center gap-2"><x-ikon nama="jam" class="size-4 text-redup" /> {{ $lowongan->durasi_bulan }} bulan</li>
        <li class="flex items-center gap-2"><x-ikon nama="uang" class="size-4 text-redup" /> <x-uang-saku :lowongan="$lowongan" /></li>
    </ul>
    <div class="mt-auto flex flex-wrap gap-1.5">
        @if ($lowongan->bisa_untuk_kampus) <x-lencana warna="biru">Bisa untuk KP</x-lencana> @endif
        @if ($lowongan->maks_anggota > 1) <x-lencana warna="ungu">Kelompok s.d. {{ $lowongan->maks_anggota }}</x-lencana> @endif
    </div>
</a>
