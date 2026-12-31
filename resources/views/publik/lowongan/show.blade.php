<x-layouts.publik :judul="$lowongan->judul.' di '.$lowongan->perusahaan->nama" :deskripsi="Str::limit($lowongan->deskripsi, 150)">
    <div class="wadah pt-4">
        <a href="{{ route('lowongan.index') }}" class="-ml-1 mb-3 inline-flex min-h-11 items-center gap-0.5 font-medium text-biru"><x-ikon nama="kiri" /> Semua lowongan</a>

        <div class="grid items-start gap-5 lg:grid-cols-[1fr_21rem]">
            <article class="kartu p-6 sm:p-9">
                <div class="flex items-start gap-4">
                    <x-avatar :nama="$lowongan->perusahaan->nama" kotak class="size-14" />
                    <div>
                        <h1 class="text-2xl font-bold leading-tight tracking-tight sm:text-3xl">{{ $lowongan->judul }}</h1>
                        <a href="{{ route('perusahaan.show', $lowongan->perusahaan) }}" class="mt-1 inline-flex flex-wrap items-center gap-x-2 font-medium text-biru">
                            {{ $lowongan->perusahaan->nama }}
                            @if ($rating) <span class="inline-flex items-center gap-1 text-sm text-tinta"><x-ikon nama="bintang" class="size-4 fill-kuning text-kuning" /> {{ number_format($rating, 1, ',') }}</span> @endif
                        </a>
                    </div>
                </div>

                <h2 class="mb-2 mt-9 text-lg font-bold">Yang akan kamu kerjakan</h2>
                <p class="max-w-[65ch] whitespace-pre-line leading-relaxed">{{ $lowongan->deskripsi }}</p>
                <h2 class="mb-2 mt-8 text-lg font-bold">Persyaratan</h2>
                <p class="max-w-[65ch] whitespace-pre-line leading-relaxed">{{ $lowongan->persyaratan }}</p>
            </article>

            <aside class="kartu p-6 lg:sticky lg:top-22">
                <dl class="grid gap-4">
                    @foreach ([
                        ['lokasi', 'Lokasi', $lowongan->kota],
                        ['laptop', 'Sistem kerja', $lowongan->sistem_kerja->label()],
                        ['jam', 'Durasi', $lowongan->durasi_bulan.' bulan'],
                        ['topi', 'Untuk KP / tugas kampus', $lowongan->bisa_untuk_kampus ? 'Bisa' : 'Tidak bisa'],
                        ['orang', 'Kuota', $lowongan->kuota.' orang, sisa '.$sisaKuota],
                        ['user', 'Cara melamar', $lowongan->maks_anggota > 1 ? 'Sendiri atau kelompok s.d. '.$lowongan->maks_anggota : 'Perorangan'],
                        ['kalender', 'Batas melamar', $lowongan->batas_lamar->translatedFormat('j F Y')],
                    ] as [$ikon, $label, $isi])
                        <div class="flex gap-3"><x-ikon :nama="$ikon" class="mt-0.5 text-biru" /><div><dt class="text-sm text-redup">{{ $label }}</dt><dd class="font-medium">{{ $isi }}</dd></div></div>
                    @endforeach
                    <div class="flex gap-3"><x-ikon nama="uang" class="mt-0.5 text-biru" /><div><dt class="text-sm text-redup">Uang saku</dt><dd class="font-medium"><x-uang-saku :lowongan="$lowongan" /></dd></div></div>
                </dl>

                <div class="mt-6">
                    @if (! $lowongan->isTerbuka())
                        <p class="rounded-2xl bg-latar p-4 text-center font-medium text-redup">Lowongan ini sudah ditutup.</p>
                    @elseif (auth()->guest() || auth()->user()->isPeserta())
                        <a href="{{ route('peserta.lamaran.create', $lowongan) }}" class="tombol tombol-utama tombol-besar w-full">Lamar sekarang</a>
                    @else
                        <p class="text-center text-sm text-redup">Masuk sebagai peserta untuk melamar.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-layouts.publik>
