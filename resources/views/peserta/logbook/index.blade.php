<x-layouts.app judul="Logbook">
    @if ($magang)
        <x-slot:aksi><a href="{{ route('peserta.logbook.create') }}" class="tombol tombol-utama"><x-ikon nama="tambah" /> Tulis logbook</a></x-slot:aksi>
    @endif

    @if (! $magang)
        <x-kosong ikon="buku" judul="Belum ada magang aktif">Logbook terbuka setelah pendaftaranmu diterima. Logbook magang yang sudah selesai ada di laporan, menu Magang.</x-kosong>
    @elseif ($logbook->isEmpty())
        <x-kosong ikon="buku" judul="Logbook masih kosong">Tulis apa yang kamu kerjakan hari ini. Nanti otomatis masuk ke laporan magang.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($logbook as $item)
                <a href="{{ route('peserta.logbook.show', $item) }}" class="baris">
                    <span class="grid w-12 shrink-0 justify-items-center rounded-2xl bg-biru-muda py-1.5 leading-tight text-biru-tua"><span class="text-lg font-bold tabular-nums">{{ $item->tanggal->format('d') }}</span><span class="text-xs">{{ $item->tanggal->translatedFormat('M') }}</span></span>
                    <span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $item->judul }}</span><span class="block truncate text-sm text-redup">{{ $item->kegiatan }}</span></span>
                    @if ($item->komentar_count) <span class="flex items-center gap-1 text-sm font-medium text-biru" aria-label="{{ $item->komentar_count }} komentar"><x-ikon nama="pesan" class="size-4" /> {{ $item->komentar_count }}</span> @endif
                    <x-ikon nama="kanan" class="size-4 text-garis-tua" />
                </a>
            @endforeach
        </div>
        {{ $logbook->links() }}
    @endif
</x-layouts.app>
