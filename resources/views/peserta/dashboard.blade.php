<x-layouts.app :judul="'Halo, '.Str::before($user->name, ' ')">
    @foreach ($ajakan as $item)
        <div class="kartu mb-4 flex flex-wrap items-center gap-4 p-5">
            <x-ikon nama="orang" class="size-7 text-biru" />
            <p class="min-w-52 flex-1"><strong>{{ $item->ketua->name }}</strong> mengajak kamu magang bareng sebagai {{ $item->lowongan->judul }} di {{ $item->lowongan->perusahaan->nama }}.</p>
            <a href="{{ route('peserta.lamaran.show', $item) }}" class="tombol tombol-lembut">Lihat ajakan</a>
        </div>
    @endforeach

    @if ($magang)
        @php
            $totalHari = (int) $magang->tanggal_mulai->diffInDays($magang->tanggal_selesai) + 1;
            $hariKe = max(0, min($totalHari, (int) $magang->tanggal_mulai->diffInDays(today(), false) + 1));
        @endphp

        <div class="grid gap-4 lg:grid-cols-3">
            <section class="flex flex-wrap items-center gap-6 rounded-3xl bg-biru p-6 text-white lg:col-span-2 lg:p-8">
                <x-cincin :persen="(int) round($hariKe / $totalHari * 100)" warna="#fff" label="Perjalanan magang" class="size-32">
                    <span class="text-3xl font-bold tabular-nums tracking-tight">{{ $hariKe }}</span>
                    <span class="block text-xs text-white/90">dari {{ $totalHari }} hari</span>
                </x-cincin>
                <div class="min-w-48 flex-1">
                    <p class="text-2xl font-bold leading-tight tracking-tight">{{ $magang->lowongan->judul }}</p>
                    <p class="mt-1 text-white/90">{{ $magang->perusahaan->nama }}</p>
                    <p class="mt-4 text-sm text-white/90">Pembimbing: {{ $magang->pembimbing->name }}<br>Selesai {{ $magang->tanggal_selesai->translatedFormat('j F Y') }}</p>
                </div>
            </section>
            <section class="kartu flex items-center gap-5 p-6 lg:flex-col lg:justify-center lg:text-center">
                <x-cincin :persen="$rekap['persen']" warna="var(--color-hijau)" label="Kehadiran"><span class="text-2xl font-bold tabular-nums tracking-tight">{{ $rekap['persen'] }}%</span></x-cincin>
                <p><span class="block font-semibold">Kehadiran</span><span class="text-sm text-redup">{{ $rekap['hadir'] }} dari {{ $rekap['hari_kerja'] }} hari kerja</span></p>
            </section>
        </div>

        <h2 class="judul-bagian mt-9">Hari ini</h2>
        <div class="daftar">
            <a href="{{ route('peserta.absensi.index') }}" class="baris">
                <x-ikon nama="absen" class="size-6 text-biru" />
                <span class="flex-1 font-medium">Absen</span>
                @if ($absenHariIni === null)
                    @if ($magang->isBerjalan() && $magang->perusahaan->isHariKerja(today())) <x-lencana warna="kuning">Belum absen</x-lencana> @else <x-lencana warna="abu">Libur</x-lencana> @endif
                @elseif ($absenHariIni->tipe->isBekerja() && ! $absenHariIni->jam_pulang)
                    <x-lencana warna="biru">Masuk {{ substr($absenHariIni->jam_masuk, 0, 5) }}, belum pulang</x-lencana>
                @else
                    <x-lencana :status="$absenHariIni->tipe" />
                @endif
                <x-ikon nama="kanan" class="size-4 text-garis-tua" />
            </a>
            <a href="{{ $logbookHariIni ? route('peserta.logbook.show', $logbookHariIni) : route('peserta.logbook.create') }}" class="baris">
                <x-ikon nama="buku" class="size-6 text-biru" />
                <span class="min-w-0 flex-1"><span class="block font-medium">Logbook</span><span class="block truncate text-sm text-redup">{{ $logbookHariIni?->judul ?? $jumlahLogbook.' catatan sejauh ini' }}</span></span>
                @if ($logbookHariIni) <x-lencana warna="hijau">Sudah diisi</x-lencana> @else <x-lencana warna="kuning">Belum diisi</x-lencana> @endif
                <x-ikon nama="kanan" class="size-4 text-garis-tua" />
            </a>
        </div>
    @elseif (! $user->punyaCv())
        <x-kosong ikon="berkas" judul="Unggah CV dulu, yuk">Perusahaan melihat CV kamu saat menyeleksi lamaran.
            <x-slot:aksi><a href="{{ route('profil.edit') }}" class="tombol tombol-utama mt-3">Lengkapi profil</a></x-slot:aksi></x-kosong>
    @elseif ($lamaran->isEmpty())
        <x-kosong ikon="cari" judul="Siap cari tempat magang">Lamaran yang kamu kirim akan tampil di sini.
            <x-slot:aksi><a href="{{ route('lowongan.index') }}" class="tombol tombol-utama mt-3">Cari lowongan</a></x-slot:aksi></x-kosong>
    @endif

    @if ($lamaran->isNotEmpty())
        <h2 class="judul-bagian mt-9">Lamaran yang diproses</h2>
        <div class="daftar">
            @foreach ($lamaran as $item)
                <a href="{{ route('peserta.lamaran.show', $item) }}" class="baris">
                    <x-avatar :nama="$item->lowongan->perusahaan->nama" kotak class="size-11" />
                    <span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $item->lowongan->judul }}</span><span class="block truncate text-sm text-redup">{{ $item->lowongan->perusahaan->nama }}</span></span>
                    <x-lencana :status="$item->status" />
                </a>
            @endforeach
        </div>
    @endif
</x-layouts.app>
