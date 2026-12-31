<x-layouts.app judul="Beranda">
    <dl class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($jumlah as $label => $angka)
            <div class="kartu p-6"><dt class="text-redup">{{ $label }}</dt><dd class="text-4xl font-bold tabular-nums tracking-tight">{{ $angka }}</dd></div>
        @endforeach
    </dl>

    <h2 class="judul-bagian mt-9">Perusahaan menunggu verifikasi</h2>
    @if ($menunggu->isEmpty())
        <x-kosong ikon="perisai" judul="Semua sudah diperiksa">Pendaftaran perusahaan baru akan tampil di sini.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($menunggu as $item)
                <a href="{{ route('admin.perusahaan.show', $item) }}" class="baris">
                    <x-avatar :nama="$item->nama" kotak class="size-11" />
                    <span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $item->nama }}</span><span class="block truncate text-sm text-redup">{{ $item->bidang }}, {{ $item->kota }}. Didaftarkan {{ $item->pemilik->name }}</span></span>
                    <span class="text-sm font-semibold text-biru">Periksa</span><x-ikon nama="kanan" class="size-4 text-garis-tua" />
                </a>
            @endforeach
        </div>
    @endif
</x-layouts.app>
