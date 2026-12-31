<x-layouts.app :judul="$lamaran->lowongan->judul" :kembali="route('peserta.lamaran.index')">
    <x-slot:aksi><x-lencana :status="$lamaran->status" class="text-sm" /></x-slot:aksi>
    <x-galat nama="status" />

    @can('konfirmasi', $lamaran)
        <div class="mb-5 rounded-3xl bg-biru p-6 text-white">
            <p class="text-xl font-bold tracking-tight">Mau ikut kelompok ini?</p>
            <p class="mt-1 text-white/90">Kalau setuju, CV kamu bisa dilihat perusahaan. Kamu ikut diterima atau ditolak bersama kelompok.</p>
            <form method="POST" action="{{ route('peserta.lamaran.konfirmasi', $lamaran) }}" class="mt-5 flex flex-wrap gap-2">
                @csrf @method('PUT')
                {{-- Tombol dinonaktifkan setelah form terkirim, jadi nilainya tetap ikut. --}}
                <button name="konfirmasi" value="setuju" class="tombol tombol-abu">Ya, ikut</button>
                <button name="konfirmasi" value="menolak" class="tombol bg-white/15 text-white hover:bg-white/25">Tidak dulu</button>
            </form>
        </div>
    @endcan

    @if ($lamaran->status === App\Enums\StatusLamaran::Wawancara)
        <div class="mb-5 flex items-start gap-4 rounded-3xl bg-ungu-muda p-6 text-ungu">
            <x-ikon nama="kalender" class="size-7" />
            <p><strong class="block text-lg">Wawancara {{ $lamaran->wawancara_pada->translatedFormat('l, j F Y') }} pukul {{ $lamaran->wawancara_pada->format('H.i') }}</strong>{{ $lamaran->wawancara_tempat }}</p>
        </div>
    @endif

    <div class="grid items-start gap-5 lg:grid-cols-[1fr_1.3fr]">
        <section class="kartu p-6">
            <h2 class="judul-bagian">Perjalanan lamaran</h2>
            <x-jejak :riwayat="$lamaran->riwayat" />
        </section>

        <div class="grid gap-5">
            <section class="kartu p-6">
                <h2 class="judul-bagian">Isi lamaran</h2>
                <dl class="grid gap-4 sm:grid-cols-2">
                    <div><dt class="text-sm text-redup">Perusahaan</dt><dd class="font-medium"><a class="text-biru" href="{{ route('perusahaan.show', $lamaran->lowongan->perusahaan) }}">{{ $lamaran->lowongan->perusahaan->nama }}</a></dd></div>
                    <div><dt class="text-sm text-redup">Kode lamaran</dt><dd class="font-medium">{{ $lamaran->kode }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-sm text-redup">Periode</dt><dd class="font-medium">{{ $lamaran->tanggal_mulai->translatedFormat('j M Y') }} sampai {{ $lamaran->tanggal_selesai->translatedFormat('j M Y') }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-sm text-redup">Motivasi</dt><dd class="whitespace-pre-line">{{ $lamaran->motivasi }}</dd></div>
                </dl>
                @if ($lamaran->surat_pengantar_path) <a href="{{ route('berkas.surat', $lamaran) }}" target="_blank" class="tombol tombol-lembut mt-5"><x-ikon nama="berkas" /> Surat pengantar</a> @endif
            </section>

            @if ($lamaran->isKelompok())
                <section>
                    <h2 class="judul-bagian">Kelompok</h2>
                    <ul class="daftar">
                        @foreach ($lamaran->anggota as $anggota)
                            <li class="baris"><x-avatar :nama="$anggota->user->name" class="size-10" /><span class="flex-1 font-medium">{{ $anggota->user->name }}@if ($anggota->user_id === $lamaran->ketua_id) <span class="font-normal text-redup">(ketua)</span>@endif</span><x-lencana :status="$anggota->konfirmasi" /></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @can('batalkan', $lamaran)
                <form method="POST" action="{{ route('peserta.lamaran.destroy', $lamaran) }}" data-yakin="Batalkan lamaran ini? Tidak bisa dikembalikan.">
                    @csrf @method('DELETE')
                    <button class="tombol tombol-merah">Batalkan lamaran</button>
                </form>
            @endcan
        </div>
    </div>
</x-layouts.app>
