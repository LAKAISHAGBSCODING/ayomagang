<x-layouts.publik :judul="$instansi->nama" :deskripsi="Str::limit($instansi->deskripsi, 150)">
    <div class="wadah pt-8">
        <div class="kartu p-6 sm:p-9">
            <div class="flex flex-wrap items-center gap-4">
                <x-avatar :nama="$instansi->nama" kotak class="size-16 text-xl" />
                <div class="min-w-0 flex-1">
                    <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $instansi->nama }}</h1>
                    <p class="text-redup">{{ $instansi->bidang }}, {{ $instansi->kota }}</p>
                </div>
                <a href="{{ route('lowongan.index') }}" class="tombol tombol-utama">Lihat lowongan</a>
            </div>
            <p class="mt-6 max-w-[65ch] whitespace-pre-line leading-relaxed">{{ $instansi->deskripsi }}</p>
            <p class="mt-5 flex items-start gap-2 text-redup"><x-ikon nama="lokasi" /> {{ $instansi->alamat }}, {{ $instansi->kota }}</p>
            @if ($instansi->website)
                <a href="{{ $instansi->website }}" rel="nofollow noopener" target="_blank" class="mt-2 inline-flex min-h-11 items-center gap-2 font-medium text-biru"><x-ikon nama="link" /> {{ parse_url($instansi->website, PHP_URL_HOST) }}</a>
            @endif
        </div>

        <div class="mb-3 mt-10 flex flex-wrap items-center gap-3">
            <h2 class="text-xl font-bold tracking-tight">Ulasan alumni magang</h2>
            @if ($rating) <span class="flex items-center gap-2 font-medium"><x-bintang :nilai="$rating" /> {{ number_format($rating, 1, ',') }} dari {{ $ulasan->total() }} ulasan</span> @endif
        </div>
        @if ($ulasan->isEmpty())
            <p class="text-redup">Belum ada ulasan. Ulasan hanya bisa ditulis peserta yang magangnya sudah selesai.</p>
        @else
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($ulasan as $item)
                    <article class="kartu p-6">
                        <x-bintang :nilai="$item->rating" />
                        <p class="mt-3 whitespace-pre-line leading-relaxed">{{ $item->isi }}</p>
                        <p class="mt-4 text-sm text-redup">{{ $item->namaPenulis() }}, {{ $item->magang->lowongan->judul }}</p>
                    </article>
                @endforeach
            </div>
            {{ $ulasan->links() }}
        @endif
    </div>
</x-layouts.publik>
