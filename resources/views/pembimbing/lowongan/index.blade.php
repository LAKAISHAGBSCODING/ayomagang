<x-layouts.app judul="Lowongan">
    <x-slot:aksi><a href="{{ route('pembimbing.lowongan.create') }}" class="tombol tombol-utama"><x-ikon nama="tambah" /> Buat lowongan</a></x-slot:aksi>

    @if ($lowongan->isEmpty())
        <x-kosong ikon="koper" judul="Belum ada lowongan">Buat lowongan pertama supaya peserta bisa melamar.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($lowongan as $item)
                <div class="baris flex-wrap">
                    <div class="min-w-52 flex-1"><p class="font-medium">{{ $item->judul }}</p><p class="text-sm text-redup">Kuota {{ $item->kuota }}, batas {{ $item->batas_lamar->translatedFormat('j M Y') }}</p></div>
                    <x-lencana :status="$item->status" />
                    <div class="flex">
                        <a href="{{ route('pembimbing.lamaran.index', ['lowongan' => $item->id]) }}" class="tombol tombol-polos">{{ $item->lamaran_count }} pelamar</a>
                        <a href="{{ route('pembimbing.lowongan.edit', $item) }}" class="tombol tombol-polos">Ubah</a>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $lowongan->links() }}
    @endif
</x-layouts.app>
