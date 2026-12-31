<x-layouts.app :judul="'Halo, '.Str::before($user->name, ' ')">
    @if ($user->perusahaan === null)
        <x-kosong ikon="gedung" judul="Daftarkan perusahaan dulu">Setelah diverifikasi admin, kamu bisa membuka lowongan.
            <x-slot:aksi><a href="{{ route('pembimbing.perusahaan.edit') }}" class="tombol tombol-utama mt-3">Isi data perusahaan</a></x-slot:aksi></x-kosong>
    @elseif (! $user->perusahaan->isDisetujui())
        <x-kosong ikon="perisai" :judul="$user->perusahaan->status->label()">
            {{ $user->perusahaan->catatan_verifikasi ?? 'Admin sedang memeriksa data perusahaanmu. Lowongan bisa dibuka setelah disetujui.' }}
            <x-slot:aksi><a href="{{ route('pembimbing.perusahaan.edit') }}" class="tombol tombol-lembut mt-3">Lihat data perusahaan</a></x-slot:aksi></x-kosong>
    @else
        <div class="grid gap-4 sm:grid-cols-3">
            <a href="{{ route('pembimbing.lamaran.index', ['status' => 'dikirim']) }}" class="kartu-tekan rounded-3xl bg-biru p-6 text-white"><span class="block text-4xl font-bold tabular-nums tracking-tight">{{ $lamaranBaru }}</span>Lamaran baru</a>
            <a href="{{ route('pembimbing.magang.index') }}" class="kartu kartu-tekan p-6"><span class="block text-4xl font-bold tabular-nums tracking-tight">{{ $bimbingan->count() }}</span><span class="text-redup">Peserta bimbinganmu</span></a>
            <a href="{{ route('pembimbing.lowongan.index') }}" class="kartu kartu-tekan p-6"><span class="block text-4xl font-bold tabular-nums tracking-tight">{{ $lowonganBuka }}</span><span class="text-redup">Lowongan dibuka</span></a>
        </div>

        <h2 class="judul-bagian mt-9">Kehadiran hari ini</h2>
        @if ($bimbingan->isEmpty())
            <p class="text-redup">Belum ada peserta yang kamu bimbing.</p>
        @else
            <div class="daftar">
                @foreach ($bimbingan as $item)
                    @php $absen = $absenHariIni->get($item->id); @endphp
                    <a href="{{ route('pembimbing.magang.show', $item) }}" class="baris">
                        <x-avatar :nama="$item->peserta->name" class="size-10 text-sm" />
                        <span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $item->peserta->name }}</span><span class="block truncate text-sm text-redup">{{ $item->lowongan->judul }}</span></span>
                        @if ($absen?->jam_masuk) <span class="text-sm tabular-nums text-redup max-sm:hidden">{{ substr($absen->jam_masuk, 0, 5) }}</span> @endif
                        @if ($absen) <x-lencana :status="$absen->tipe" /> @else <x-lencana warna="abu">Belum absen</x-lencana> @endif
                    </a>
                @endforeach
            </div>
        @endif

        <div class="mt-9 grid gap-6 lg:grid-cols-2">
            <section>
                <h2 class="judul-bagian">Logbook terbaru</h2>
                @if ($logbookTerbaru->isEmpty()) <p class="text-redup">Belum ada logbook.</p> @else
                    <div class="daftar">
                        @foreach ($logbookTerbaru as $item)
                            <a href="{{ route('pembimbing.magang.show', $item->magang) }}#logbook-{{ $item->id }}" class="baris"><span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $item->judul }}</span><span class="block truncate text-sm text-redup">{{ $item->magang->peserta->name }}, {{ $item->tanggal->translatedFormat('j M') }}</span></span>
                            @unless ($item->komentar_count) <x-lencana warna="kuning">Belum dikomentari</x-lencana> @endunless</a>
                        @endforeach
                    </div>
                @endif
            </section>
            <section>
                <h2 class="judul-bagian">Wawancara mendatang</h2>
                @if ($wawancara->isEmpty()) <p class="text-redup">Belum ada jadwal wawancara.</p> @else
                    <div class="daftar">
                        @foreach ($wawancara as $item)
                            <a href="{{ route('pembimbing.lamaran.show', $item) }}" class="baris"><span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $item->ketua->name }}</span><span class="block truncate text-sm text-redup">{{ $item->lowongan->judul }}</span></span><span class="text-right text-sm font-medium text-ungu">{{ $item->wawancara_pada->translatedFormat('j M') }}<br>{{ $item->wawancara_pada->format('H.i') }}</span></a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    @endif
</x-layouts.app>
