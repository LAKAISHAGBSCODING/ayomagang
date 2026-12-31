<x-layouts.publik>
    <section class="wadah pt-6 sm:pt-10">
        <div class="grid grid-cols-1 items-center gap-10 overflow-hidden rounded-[2.25rem] bg-biru px-5 py-10 text-white sm:px-10 lg:grid-cols-[1.15fr_1fr] lg:px-14 lg:py-16">
            <div>
                <h1 class="text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl">Magang di {{ $instansi->nama }}, dari lamar sampai selesai.</h1>
                <p class="mt-4 max-w-md text-lg text-white/90">Lamar, absen, isi logbook, dan terima nilai tanpa kertas.</p>

                <form action="{{ route('lowongan.index') }}" class="mt-8 flex max-w-lg items-center gap-2 rounded-full bg-white p-1.5 pl-5 text-tinta" role="search">
                    <x-ikon nama="cari" class="text-redup" />
                    <input name="cari" type="search" aria-label="Cari lowongan" placeholder="Posisi atau bidang" class="min-h-11 min-w-0 flex-1 bg-transparent text-base outline-none placeholder:text-redup">
                    <button class="tombol tombol-utama">Cari</button>
                </form>

                @if ($bidang->isNotEmpty())
                    <ul class="mt-5 flex flex-wrap gap-2">
                        @foreach ($bidang->take(4) as $nama => $total)
                            <li><a href="{{ route('lowongan.index', ['bidang' => $nama]) }}" class="inline-flex min-h-10 items-center rounded-full bg-white/15 px-4 text-sm font-medium transition-colors hover:bg-white/25">{{ $nama }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Contoh tampilan aplikasi, ditata seperti widget di layar HP --}}
            <div class="mx-auto grid w-full max-w-sm grid-cols-2 gap-3 text-tinta" aria-hidden="true">
                <div class="kartu col-span-2 flex items-center gap-5 p-5">
                    <x-cincin :persen="47" label="Contoh"><span class="text-2xl font-bold tracking-tight">42</span><span class="block text-xs text-redup">dari 90 hari</span></x-cincin>
                    <div><p class="text-sm text-redup">Magang berjalan</p><p class="font-semibold leading-snug">UI Designer</p><p class="mt-2"><x-lencana warna="hijau">Sudah absen</x-lencana></p></div>
                </div>
                <div class="kartu grid aspect-square content-between p-5">
                    <x-ikon nama="absen" class="size-8 text-biru" />
                    <p><span class="block text-3xl font-bold tabular-nums tracking-tight">07.52</span><span class="text-sm text-redup">Masuk, 80 m dari kantor</span></p>
                </div>
                <div class="grid aspect-square content-between rounded-3xl bg-biru-tua p-5 text-white">
                    <x-ikon nama="buku" class="size-8" />
                    <p class="font-semibold leading-snug">Logbook hari ini<span class="mt-1 block text-sm font-normal text-white/80">Merapikan alur daftar akun</span></p>
                </div>
            </div>
        </div>
    </section>

    <section class="wadah pt-14">
        <div class="mb-5 flex items-end justify-between gap-4">
            <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Lowongan terbaru</h2>
            <a href="{{ route('lowongan.index') }}" class="tombol tombol-polos">Lihat semua ({{ $jumlah }})</a>
        </div>
        @if ($lowongan->isEmpty())
            <x-kosong ikon="koper" judul="Belum ada lowongan">Lowongan muncul di sini setelah dibuka.</x-kosong>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($lowongan as $item) <x-kartu-lowongan :lowongan="$item" /> @endforeach
            </div>
        @endif
    </section>

    <section class="wadah pt-14">
        <h2 class="mb-5 text-2xl font-bold tracking-tight sm:text-3xl">Alurnya begini</h2>
        <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['kirim', 'Lamar', 'Pilih posisi, lalu lamar sendiri atau bareng teman satu kelompok.'],
                ['jam', 'Seleksi', 'Pantau lamaranmu sudah sampai tahap mana, termasuk jadwal wawancara.'],
                ['absen', 'Jalani', 'Absen lewat HP dan catat kegiatan harian di logbook.'],
                ['nilai', 'Selesai', 'Terima nilai, lalu unduh absen dan logbook jadi satu laporan.'],
            ] as $nomor => [$ikon, $judul, $isi])
                <li class="kartu p-6">
                    <x-ikon :nama="$ikon" class="size-7 text-biru" />
                    <h3 class="mt-4 text-lg font-bold tracking-tight">{{ $nomor + 1 }}. {{ $judul }}</h3>
                    <p class="mt-1 text-redup">{{ $isi }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="wadah pt-4">
        <div class="kartu flex flex-wrap items-center gap-5 p-7 sm:p-9">
            <div class="min-w-60 flex-1">
                <h2 class="text-2xl font-bold tracking-tight">Tentang {{ $instansi->nama }}</h2>
                <p class="mt-2 max-w-[65ch] text-redup">{{ Str::limit($instansi->deskripsi, 180) }}</p>
            </div>
            <a href="{{ route('tentang') }}" class="tombol tombol-lembut">Baca selengkapnya</a>
        </div>
    </section>
</x-layouts.publik>
