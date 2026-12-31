<x-layouts.app judul="Instansi">
    <x-slot:aksi><button type="button" data-buka="tambah-tim" class="tombol tombol-utama"><x-ikon nama="tambah" /> Tambah pembimbing</button></x-slot:aksi>
    <x-tab-instansi />

    @if ($tim->isEmpty())
        <x-kosong ikon="orang" judul="Belum ada pembimbing">Tambahkan minimal satu, supaya ada yang menyeleksi pendaftar dan membimbing peserta.</x-kosong>
    @endif

    <ul class="daftar">
        @foreach ($tim as $orang)
            <li class="baris">
                <x-avatar :nama="$orang->name" class="size-11" />
                <span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $orang->name }}</span><span class="block truncate text-sm text-redup">{{ $orang->email }}</span></span>
                @unless ($orang->is_aktif) <x-lencana warna="abu">Nonaktif</x-lencana> @endunless
                <span class="text-sm text-redup">{{ $orang->bimbingan_count }} bimbingan</span>
            </li>
        @endforeach
    </ul>

    <x-lembar id="tambah-tim" judul="Tambah pembimbing">
        <form method="POST" action="{{ route('admin.tim.store') }}" class="grid gap-5">
            @csrf
            <x-input nama="name" label="Nama lengkap" autocomplete="off" />
            <x-input nama="email" label="Email" tipe="email" autocomplete="off" />
            <x-input nama="password" label="Password awal" tipe="password" autocomplete="new-password" minlength="8" bantuan="Beri tahu orangnya, lalu minta dia menggantinya di menu Profil." />
            <button class="tombol tombol-utama tombol-besar">Tambahkan</button>
        </form>
    </x-lembar>
</x-layouts.app>
