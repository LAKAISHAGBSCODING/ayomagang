@php use App\Enums\StatusMagang; use App\Models\Penilaian; @endphp

<x-layouts.app judul="Magang">
    @forelse ($magang as $item)
        <section class="kartu mb-5 p-6 sm:p-8">
            <div class="flex flex-wrap items-start gap-4">
                <x-avatar :nama="$item->perusahaan->nama" kotak />
                <div class="min-w-48 flex-1">
                    <h2 class="text-xl font-bold tracking-tight">{{ $item->lowongan->judul }}</h2>
                    <p class="text-redup">{{ $item->perusahaan->nama }}<br>{{ $item->tanggal_mulai->translatedFormat('j M Y') }} sampai {{ $item->tanggal_selesai->translatedFormat('j M Y') }}<br>Pembimbing: {{ $item->pembimbing->name }}</p>
                </div>
                <x-lencana :status="$item->status" />
            </div>

            @if ($item->status === StatusMagang::Selesai && $item->penilaian)
                <div class="mt-6 grid items-center gap-6 rounded-3xl bg-latar p-5 sm:grid-cols-[auto_1fr]">
                    <x-cincin :persen="(int) round($item->penilaian->nilai_akhir)" label="Nilai akhir" class="mx-auto"><span class="text-2xl font-bold tabular-nums tracking-tight">{{ number_format($item->penilaian->nilai_akhir, 1, ',') }}</span><span class="block text-xs text-redup">{{ $item->penilaian->predikat() }}</span></x-cincin>
                    <dl class="grid gap-1.5">
                        @foreach (Penilaian::ASPEK as $kolom => $label) <div class="flex justify-between gap-4"><dt class="text-redup">{{ $label }}</dt><dd class="font-semibold tabular-nums">{{ $item->penilaian->$kolom }}</dd></div> @endforeach
                    </dl>
                    @if ($item->penilaian->catatan) <p class="whitespace-pre-line border-t border-garis pt-4 sm:col-span-2">{{ $item->penilaian->catatan }}</p> @endif
                </div>
            @endif

            <div class="mt-6 flex flex-wrap gap-2">
                <a href="{{ route('laporan.show', $item) }}" class="tombol tombol-utama"><x-ikon nama="unduh" /> Laporan magang</a>
                @if ($item->status === StatusMagang::Selesai)
                    <button type="button" data-buka="ulasan-{{ $item->id }}" class="tombol tombol-lembut"><x-ikon nama="bintang" /> {{ $item->ulasan ? 'Ubah ulasan' : 'Tulis ulasan' }}</button>
                @endif
            </div>

            @if ($item->status === StatusMagang::Selesai)
                <x-lembar :id="'ulasan-'.$item->id" :judul="'Ulasan untuk '.$item->perusahaan->nama">
                    <form method="POST" action="{{ route('peserta.ulasan.store', $item) }}" class="grid gap-5">
                        @csrf
                        <x-pilih nama="rating" label="Nilai" :opsi="[5 => '5 – Sangat bagus', 4 => '4 – Bagus', 3 => '3 – Cukup', 2 => '2 – Kurang', 1 => '1 – Buruk']" :nilai="$item->ulasan?->rating" />
                        <x-area nama="isi" label="Pengalaman kamu" :nilai="$item->ulasan?->isi" baris="5" bantuan="Minimal 20 karakter. Tampil di halaman perusahaan." minlength="20" />
                        <x-saklar nama="is_anonim" label="Sembunyikan nama saya" :nilai="$item->ulasan?->is_anonim ?? false" />
                        <button class="tombol tombol-utama tombol-besar">Simpan ulasan</button>
                    </form>
                </x-lembar>
            @endif
        </section>
    @empty
        <x-kosong ikon="topi" judul="Belum ada magang">Magang yang kamu jalani, nilainya, dan laporannya tersimpan di sini.</x-kosong>
    @endforelse
</x-layouts.app>
