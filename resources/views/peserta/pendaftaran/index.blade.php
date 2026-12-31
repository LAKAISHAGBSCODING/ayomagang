<x-layouts.app judul="Pendaftaran">
    <x-slot:aksi><a href="{{ route('peserta.pendaftaran.create') }}" class="tombol tombol-utama"><x-ikon nama="tambah" /> Daftar magang</a></x-slot:aksi>

    @if ($pendaftaran->isEmpty())
        <x-kosong ikon="berkas" judul="Belum ada pendaftaran">Isi formulirnya, lalu pantau hasilnya di sini.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($pendaftaran as $item)
                <a href="{{ route('peserta.pendaftaran.show', $item) }}" class="baris">
                    <x-ikon nama="berkas" class="size-6 text-biru" />
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-medium">{{ $item->tanggal_mulai->translatedFormat('j M Y') }} – {{ $item->tanggal_selesai->translatedFormat('j M Y') }}</span>
                        <span class="block truncate text-sm text-redup">Dikirim {{ $item->created_at->translatedFormat('j M Y') }}@if ($item->isKelompok()), {{ $item->anggota->count() }} orang @endif</span>
                    </span>
                    <x-lencana :status="$item->status" />
                </a>
            @endforeach
        </div>
        {{ $pendaftaran->links() }}
    @endif
</x-layouts.app>
