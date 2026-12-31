@php use App\Models\Penilaian; @endphp

<x-layouts.app :judul="$magang->peserta->name" :kembali="route('pembimbing.magang.index')">
    <x-slot:aksi><a href="{{ route('laporan.show', $magang) }}" class="tombol tombol-abu"><x-ikon nama="unduh" /> Laporan</a></x-slot:aksi>

    <section class="kartu mb-5 flex flex-wrap items-center gap-6 p-6">
        <x-cincin :persen="$rekap['persen']" warna="var(--color-hijau)" label="Kehadiran" class="size-24"><span class="text-xl font-bold tabular-nums">{{ $rekap['persen'] }}%</span></x-cincin>
        <div class="min-w-52 flex-1">
            <p class="text-lg font-bold tracking-tight">{{ $magang->lowongan->judul }} <x-lencana :status="$magang->status" class="ml-1 align-middle" /></p>
            <p class="text-redup">{{ collect([$magang->peserta->profil?->jurusan, $magang->peserta->profil?->kampus])->filter()->implode(', ') }}<br>{{ $magang->tanggal_mulai->translatedFormat('j M Y') }} sampai {{ $magang->tanggal_selesai->translatedFormat('j M Y') }}</p>
        </div>
        @can('aturPembimbing', $magang)
            <form method="POST" action="{{ route('pembimbing.magang.pembimbing', $magang) }}" class="min-w-56">
                @csrf @method('PUT')
                <x-pilih nama="pembimbing_id" label="Pembimbing" :opsi="$tim->pluck('name', 'id')" :nilai="$magang->pembimbing_id" data-langsung />
            </form>
        @else
            <p><span class="block text-sm text-redup">Pembimbing</span>{{ $magang->pembimbing->name }}</p>
        @endcan
    </section>

    <x-rekap :rekap="$rekap" />

    <div class="mt-9 grid items-start gap-6 lg:grid-cols-[1.4fr_1fr]">
        <section>
            <h2 class="judul-bagian">Logbook</h2>
            @forelse ($logbook as $item)
                <article id="logbook-{{ $item->id }}" class="kartu mb-4 p-6">
                    <p class="text-sm text-redup">{{ $item->tanggal->translatedFormat('l, j M Y') }}</p>
                    <h3 class="text-lg font-semibold tracking-tight">{{ $item->judul }}</h3>
                    <p class="mt-2 whitespace-pre-line leading-relaxed">{{ $item->kegiatan }}</p>
                    @if ($item->kendala) <p class="mt-3 whitespace-pre-line rounded-2xl bg-kuning-muda p-4"><strong>Kendala:</strong> {{ $item->kendala }}</p> @endif
                    @if ($item->foto_path) <a href="{{ route('berkas.logbook', $item) }}" target="_blank" class="tombol tombol-lembut mt-3">Lihat foto</a> @endif
                    @foreach ($item->komentar as $komentar) <p class="mt-3 rounded-2xl bg-latar p-4"><strong>{{ $komentar->user->name }}</strong> <span class="whitespace-pre-line">{{ $komentar->isi }}</span></p> @endforeach
                    @can('bimbing', $magang)
                        <form method="POST" action="{{ route('pembimbing.komentar.store', $item) }}" class="mt-4 flex gap-2">
                            @csrf
                            <input name="isi" required maxlength="1000" class="isian" placeholder="Tulis komentar" aria-label="Komentar untuk {{ $item->judul }}">
                            <button class="tombol tombol-lembut size-12 shrink-0 px-0" aria-label="Kirim komentar"><x-ikon nama="kirim" /></button>
                        </form>
                    @endcan
                </article>
            @empty
                <p class="text-redup">Belum ada logbook.</p>
            @endforelse
        </section>

        <div class="grid gap-6">
            <section class="kartu p-6">
                <h2 class="judul-bagian">Penilaian</h2>
                @if ($magang->isAktif() && auth()->user()->can('bimbing', $magang))
                    <form method="POST" action="{{ route('pembimbing.penilaian.update', $magang) }}" class="grid gap-4">
                        @csrf @method('PUT')
                        <div class="grid grid-cols-2 gap-4">
                            @foreach (Penilaian::ASPEK as $kolom => $label) <x-input :nama="$kolom" :label="$label" tipe="number" min="0" max="100" :nilai="$magang->penilaian?->$kolom" placeholder="0–100" /> @endforeach
                        </div>
                        <x-area nama="catatan" label="Catatan" :nilai="$magang->penilaian?->catatan" baris="3" opsional />
                        <button class="tombol tombol-lembut">Simpan nilai</button>
                    </form>
                    <form method="POST" action="{{ route('pembimbing.magang.update', $magang) }}" class="mt-6 grid gap-2 border-t border-garis pt-6" data-yakin="Akhiri magang ini? Nilai dan logbook tidak bisa diubah lagi.">
                        @csrf @method('PUT')
                        <p class="text-sm text-redup">Peserta baru bisa melihat nilai setelah magang diselesaikan.</p>
                        <button name="status" value="selesai" class="tombol tombol-utama">Selesaikan magang</button>
                        <button name="status" value="berhenti" class="tombol tombol-polos text-merah!">Peserta berhenti di tengah jalan</button>
                    </form>
                @elseif ($magang->penilaian)
                    <p class="mb-4 text-4xl font-bold tabular-nums tracking-tight">{{ number_format($magang->penilaian->nilai_akhir, 1, ',') }} <span class="text-base font-medium text-redup">{{ $magang->penilaian->predikat() }}</span></p>
                    <dl class="grid gap-1.5">@foreach (Penilaian::ASPEK as $kolom => $label) <div class="flex justify-between"><dt class="text-redup">{{ $label }}</dt><dd class="font-semibold tabular-nums">{{ $magang->penilaian->$kolom }}</dd></div> @endforeach</dl>
                @else
                    <p class="text-redup">Belum dinilai.</p>
                @endif
            </section>

            <section>
                <h2 class="judul-bagian">Absensi</h2>
                @if ($absensi->isEmpty()) <p class="text-redup">Belum ada absen.</p> @else
                    <ul class="daftar">@foreach ($absensi as $absen) <x-baris-absen :absen="$absen" /> @endforeach</ul>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
