<x-layouts.app judul="Beranda">
    <dl class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($jumlah as $label => $angka)
            <div class="kartu p-6"><dt class="text-redup">{{ $label }}</dt><dd class="text-4xl font-bold tabular-nums tracking-tight">{{ $angka }}</dd></div>
        @endforeach
    </dl>

    <div class="mb-3 mt-9 flex items-center justify-between gap-4">
        <h2 class="text-xl font-bold tracking-tight">Tim pembimbing</h2>
        <a href="{{ route('admin.tim.index') }}" class="tombol tombol-polos">Kelola</a>
    </div>
    @if ($tim->isEmpty())
        <x-kosong ikon="orang" judul="Belum ada pembimbing">Pendaftar baru bisa diseleksi setelah ada pembimbing.
            <x-slot:aksi><a href="{{ route('admin.tim.index') }}" class="tombol tombol-utama mt-3">Tambah pembimbing</a></x-slot:aksi></x-kosong>
    @else
        <ul class="daftar">
            @foreach ($tim as $orang)
                <li class="baris">
                    <x-avatar :nama="$orang->name" class="size-11" />
                    <span class="min-w-0 flex-1 truncate font-medium">{{ $orang->name }}</span>
                    <span class="text-sm text-redup">{{ $orang->bimbingan_count }} bimbingan</span>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>
