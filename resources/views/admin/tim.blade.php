<x-layouts.app judul="Instansi">
    <x-slot:aksi><a href="{{ route('admin.pengguna.create', ['role' => 'pembimbing']) }}" class="tombol tombol-utama"><x-ikon nama="tambah" /> Tambah pembimbing</a></x-slot:aksi>
    <x-tab-instansi />

    @if ($tim->isEmpty())
        <x-kosong ikon="orang" judul="Belum ada pembimbing">Tambahkan minimal satu, supaya ada yang menyeleksi pendaftar dan membimbing peserta.</x-kosong>
    @endif

    <div class="daftar">
        @foreach ($tim as $orang)
            <a href="{{ route('admin.pengguna.edit', $orang) }}" class="baris">
                <x-avatar :nama="$orang->name" class="size-11" />
                <span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $orang->name }}</span><span class="block truncate text-sm text-redup">{{ $orang->email }}</span></span>
                @unless ($orang->is_aktif) <x-lencana warna="abu">Nonaktif</x-lencana> @endunless
                <span class="text-sm text-redup">{{ $orang->bimbingan_count }} bimbingan</span>
            </a>
        @endforeach
    </div>
</x-layouts.app>
