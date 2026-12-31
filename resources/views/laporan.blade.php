@php use App\Enums\StatusMagang; use App\Models\Penilaian; @endphp

<x-layouts.dasar :judul="'Laporan magang '.$magang->peserta->name">
    <div class="tanpa-cetak kaca sticky top-0 z-10 border-b border-garis">
        <div class="mx-auto flex h-16 max-w-4xl items-center justify-between gap-3 px-4">
            <a href="{{ auth()->user()->isPeserta() ? route('peserta.magang.index') : route('pembimbing.magang.show', $magang) }}" class="tombol tombol-polos"><x-ikon nama="kiri" /> Kembali</a>
            <button type="button" data-cetak class="tombol tombol-utama"><x-ikon nama="unduh" /> Simpan PDF / cetak</button>
        </div>
    </div>

    <main class="mx-auto my-6 max-w-4xl bg-white p-6 text-[.95rem] sm:rounded-3xl sm:p-12 print:m-0 print:max-w-none print:p-0 print:text-[11pt]">
        <h1 class="text-3xl font-bold tracking-tight">Laporan magang</h1>
        <p class="mt-1 text-redup">Dicetak {{ now()->translatedFormat('j F Y') }}</p>

        <dl class="mt-8 grid gap-x-8 gap-y-3 border-y border-garis py-6 sm:grid-cols-2 print:grid-cols-2">
            @foreach (['Nama' => $magang->peserta->name, 'NIM / NPM / NIS' => $magang->peserta->profil?->nim, 'Kampus atau sekolah' => $magang->peserta->profil?->kampus, 'Jurusan' => $magang->peserta->profil?->jurusan, 'Tempat magang' => $magang->perusahaan->nama, 'Posisi' => $magang->lowongan->judul, 'Periode' => $magang->tanggal_mulai->translatedFormat('j M Y').' – '.$magang->tanggal_selesai->translatedFormat('j M Y'), 'Pembimbing' => $magang->pembimbing->name] as $label => $isi)
                <div><dt class="text-sm text-redup">{{ $label }}</dt><dd class="font-semibold">{{ $isi ?: '–' }}</dd></div>
            @endforeach
        </dl>

        <section class="jangan-potong mt-8">
            <h2 class="judul-bagian">Rekap kehadiran</h2>
            <div class="overflow-x-auto"><table class="tabel"><thead><tr><th>Hari kerja</th><th>Hadir</th><th>Terlambat</th><th>Izin</th><th>Sakit</th><th>Alpa</th><th>Kehadiran</th></tr></thead>
            <tbody><tr><td>{{ $rekap['hari_kerja'] }}</td><td>{{ $rekap['hadir'] }}</td><td>{{ $rekap['terlambat'] }}</td><td>{{ $rekap['izin'] }}</td><td>{{ $rekap['sakit'] }}</td><td>{{ $rekap['alpa'] }}</td><td>{{ $rekap['persen'] }}%</td></tr></tbody></table></div>
        </section>

        {{-- Nilai baru tampil setelah magang diselesaikan pembimbing. --}}
        @if ($magang->status === StatusMagang::Selesai && $magang->penilaian)
            <section class="jangan-potong mt-8">
                <h2 class="judul-bagian">Penilaian</h2>
                <table class="tabel"><tbody>
                    @foreach (Penilaian::ASPEK as $kolom => $label) <tr><td>{{ $label }}</td><td class="text-right">{{ $magang->penilaian->$kolom }}</td></tr> @endforeach
                    <tr class="font-bold"><td>Nilai akhir ({{ $magang->penilaian->predikat() }})</td><td class="text-right">{{ number_format($magang->penilaian->nilai_akhir, 2, ',') }}</td></tr>
                </tbody></table>
                @if ($magang->penilaian->catatan) <p class="mt-3 whitespace-pre-line">{{ $magang->penilaian->catatan }}</p> @endif
            </section>
        @endif

        <section class="mt-8">
            <h2 class="judul-bagian">Logbook</h2>
            @if ($logbook->isEmpty()) <p class="text-redup">Belum ada logbook.</p> @else
                <div class="overflow-x-auto"><table class="tabel"><thead><tr><th class="w-28">Tanggal</th><th>Kegiatan</th></tr></thead><tbody>
                    @foreach ($logbook as $item) <tr><td class="whitespace-nowrap">{{ $item->tanggal->translatedFormat('j M Y') }}</td><td><strong>{{ $item->judul }}</strong><span class="block whitespace-pre-line">{{ $item->kegiatan }}</span>@if ($item->kendala)<span class="block whitespace-pre-line text-redup">Kendala: {{ $item->kendala }}</span>@endif</td></tr> @endforeach
                </tbody></table></div>
            @endif
        </section>

        <section class="mt-8">
            <h2 class="judul-bagian">Daftar absen</h2>
            @if ($absensi->isEmpty()) <p class="text-redup">Belum ada absen.</p> @else
                <div class="overflow-x-auto"><table class="tabel"><thead><tr><th>Tanggal</th><th>Status</th><th>Masuk</th><th>Pulang</th><th>Keterangan</th></tr></thead><tbody>
                    @foreach ($absensi as $absen) <tr><td class="whitespace-nowrap">{{ $absen->tanggal->translatedFormat('D, j M Y') }}</td><td>{{ $absen->tipe->label() }}</td><td>{{ $absen->jam_masuk ? substr($absen->jam_masuk, 0, 5) : '–' }}</td><td>{{ $absen->jam_pulang ? substr($absen->jam_pulang, 0, 5) : '–' }}</td><td>{{ collect([$absen->is_terlambat ? 'Terlambat' : null, $absen->is_luar_area ? 'Di luar area' : null, $absen->keterangan])->filter()->implode(', ') }}</td></tr> @endforeach
                </tbody></table></div>
            @endif
        </section>

        <div class="jangan-potong mt-16 grid grid-cols-2 gap-10 text-center">
            <p>Peserta<span class="mt-20 block border-t border-tinta pt-1 font-semibold">{{ $magang->peserta->name }}</span></p>
            <p>Pembimbing<span class="mt-20 block border-t border-tinta pt-1 font-semibold">{{ $magang->pembimbing->name }}</span></p>
        </div>
    </main>
</x-layouts.dasar>
