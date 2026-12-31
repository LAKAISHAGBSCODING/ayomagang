<x-layouts.publik>
    <section class="wadah pt-6 sm:pt-10">
        <div class="grid grid-cols-1 items-center gap-10 overflow-hidden rounded-[2.25rem] bg-biru px-5 py-10 text-white sm:px-10 lg:grid-cols-[1.15fr_1fr] lg:px-14 lg:py-16">
            <div>
                <h1 class="text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl">Magang di {{ $instansi->nama }}, dari daftar sampai selesai.</h1>
                <p class="mt-4 max-w-md text-lg text-white/90">Daftar, absen, isi logbook, dan terima nilai tanpa kertas.</p>

                @if ($instansi->is_pendaftaran_buka)
                    <a href="{{ auth()->check() ? route('dashboard') : route('daftar') }}" class="tombol tombol-abu tombol-besar mt-8">{{ auth()->check() ? 'Buka dashboard' : 'Daftar magang' }}</a>
                @else
                    <p class="mt-8 inline-flex min-h-11 items-center rounded-full bg-white/15 px-5 font-medium">Pendaftaran sedang ditutup</p>
                @endif
            </div>

            {{-- Contoh tampilan aplikasi, ditata seperti widget di layar HP --}}
            <div class="mx-auto grid w-full max-w-sm grid-cols-2 gap-3 text-tinta" aria-hidden="true">
                <div class="kartu col-span-2 flex items-center gap-5 p-5">
                    <x-cincin :persen="47" label="Contoh"><span class="text-2xl font-bold tracking-tight">42</span><span class="block text-xs text-redup">dari 90 hari</span></x-cincin>
                    <div><p class="text-sm text-redup">Magang berjalan</p><p class="font-semibold leading-snug">Tinggal 48 hari</p><p class="mt-2"><x-lencana warna="hijau">Sudah absen</x-lencana></p></div>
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
        <h2 class="mb-5 text-2xl font-bold tracking-tight sm:text-3xl">Alurnya begini</h2>
        <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['kirim', 'Daftar', 'Isi satu formulir, sendiri atau bareng teman satu kelompok.'],
                ['jam', 'Seleksi', 'Pantau pendaftaranmu sudah sampai tahap mana.'],
                ['absen', 'Jalani', 'Absen lewat HP dan catat kegiatan harian di logbook.'],
                ['nilai', 'Selesai', 'Terima nilai, lalu unduh laporannya.'],
            ] as $nomor => [$ikon, $judul, $isi])
                <li class="kartu p-6">
                    <x-ikon :nama="$ikon" class="size-7 text-biru" />
                    <h3 class="mt-4 text-lg font-bold tracking-tight">{{ $nomor + 1 }}. {{ $judul }}</h3>
                    <p class="mt-1 text-redup">{{ $isi }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="wadah grid items-start gap-4 pt-14 md:grid-cols-2">
        <div class="kartu p-7 sm:p-9">
            <h2 class="text-2xl font-bold tracking-tight">Tentang {{ $instansi->nama }}</h2>
            <p class="mt-3 whitespace-pre-line leading-relaxed">{{ $instansi->deskripsi }}</p>
            <p class="mt-5 flex items-start gap-2 text-redup"><x-ikon nama="lokasi" /> {{ $instansi->alamat }}, {{ $instansi->kota }}</p>
            @if ($instansi->website)
                <a href="{{ $instansi->website }}" rel="nofollow noopener" target="_blank" class="mt-1 inline-flex min-h-11 items-center gap-2 font-medium text-biru"><x-ikon nama="link" /> {{ parse_url($instansi->website, PHP_URL_HOST) }}</a>
            @endif
        </div>
        @if ($instansi->syarat)
            <div class="kartu p-7 sm:p-9">
                <h2 class="text-2xl font-bold tracking-tight">Syarat pendaftaran</h2>
                <ul class="mt-4 grid gap-3">
                    {{-- Satu baris di menu Instansi menjadi satu poin di sini. --}}
                    @foreach (array_filter(array_map('trim', explode("\n", $instansi->syarat))) as $syarat)
                        <li class="flex gap-3"><x-ikon nama="cek" class="mt-0.5 text-biru" /> {{ $syarat }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    @if ($ulasan->isNotEmpty())
        <section class="wadah pt-14">
            <div class="mb-5 flex flex-wrap items-center gap-x-4 gap-y-1">
                <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Kata alumni magang</h2>
                <span class="flex items-center gap-2 font-medium"><x-bintang :nilai="$rating" /> {{ number_format($rating, 1, ',') }}</span>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($ulasan as $item)
                    <article class="kartu p-6">
                        <x-bintang :nilai="$item->rating" />
                        <p class="mt-3 whitespace-pre-line leading-relaxed">{{ $item->isi }}</p>
                        <p class="mt-4 text-sm text-redup">{{ $item->namaPenulis() }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.publik>
