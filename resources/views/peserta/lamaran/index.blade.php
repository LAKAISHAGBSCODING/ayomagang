<x-layouts.app judul="Lamaran">
    <x-slot:aksi><a href="{{ route('lowongan.index') }}" class="tombol tombol-utama"><x-ikon nama="cari" /> Cari lowongan</a></x-slot:aksi>

    @if ($lamaran->isEmpty())
        <x-kosong ikon="berkas" judul="Belum ada lamaran">Pilih lowongan yang cocok, lalu kirim lamaran pertamamu.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($lamaran as $item)
                <a href="{{ route('peserta.lamaran.show', $item) }}" class="baris">
                    <x-avatar :nama="$item->lowongan->perusahaan->nama" kotak class="size-11" />
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-medium">{{ $item->lowongan->judul }}</span>
                        <span class="block truncate text-sm text-redup">{{ $item->lowongan->perusahaan->nama }}, {{ $item->created_at->translatedFormat('j M Y') }}@if ($item->isKelompok()), {{ $item->anggota->count() }} orang @endif</span>
                    </span>
                    <x-lencana :status="$item->status" />
                    <x-ikon nama="kanan" class="size-4 text-garis-tua max-sm:hidden" />
                </a>
            @endforeach
        </div>
        {{ $lamaran->links() }}
    @endif
</x-layouts.app>
