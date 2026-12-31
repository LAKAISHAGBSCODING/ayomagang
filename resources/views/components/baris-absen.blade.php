@props(['absen'])

<li class="flex flex-wrap items-center gap-x-4 gap-y-2 px-5 py-3.5">
    <div class="min-w-40 flex-1">
        <p class="font-medium">{{ $absen->tanggal->translatedFormat('l, j M Y') }}</p>
        <p class="text-sm text-redup">
            @if ($absen->tipe->isBekerja())
                Masuk {{ substr($absen->jam_masuk, 0, 5) }}, pulang {{ $absen->jam_pulang ? substr($absen->jam_pulang, 0, 5) : 'belum' }}
                @if ($absen->jarak_meter !== null) · {{ number_format($absen->jarak_meter, 0, ',', '.') }} m dari kantor @endif
            @endif
            @if ($absen->keterangan) <span class="block">{{ $absen->keterangan }}</span> @endif
        </p>
    </div>
    @if ($absen->foto_path)
        <a href="{{ route('berkas.absensi', $absen) }}" target="_blank" class="tombol tombol-polos">Lihat foto</a>
    @endif
    <span class="flex flex-wrap gap-1.5">
        @if ($absen->is_terlambat) <x-lencana warna="kuning">Terlambat</x-lencana> @endif
        @if ($absen->is_luar_area) <x-lencana warna="merah">Di luar area</x-lencana> @endif
        <x-lencana :status="$absen->tipe" />
    </span>
</li>
