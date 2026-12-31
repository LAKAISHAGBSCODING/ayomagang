@php
    use App\Enums\TipeAbsen;
    $bisaAbsen = $magang && ! $hariIni && $magang->isBerjalan() && $magang->perusahaan->isHariKerja(today());
    $tipeTersedia = $magang?->perusahaan->isHariWfh(today()) ? TipeAbsen::cases() : [TipeAbsen::Wfo, TipeAbsen::Izin, TipeAbsen::Sakit];
@endphp

<x-layouts.app judul="Absen">
    <x-galat nama="tipe" />

    @if (! $magang)
        <x-kosong ikon="absen" judul="Belum ada magang aktif">Absen terbuka setelah lamaranmu diterima.</x-kosong>
    @else
        @if ($bisaAbsen)
            <form method="POST" action="{{ route('peserta.absensi.store') }}" enctype="multipart/form-data" class="kartu grid gap-6 p-5 sm:p-8 lg:grid-cols-2">
                @csrf
                <div class="grid content-start gap-5">
                    <div>
                        <p class="text-xl font-bold tracking-tight">{{ now()->translatedFormat('l, j F') }}</p>
                        <p class="text-redup">Jam masuk {{ substr($magang->perusahaan->jam_masuk, 0, 5) }}, toleransi {{ $magang->perusahaan->toleransi_menit }} menit.</p>
                    </div>
                    <fieldset>
                        <legend class="sr-only">Jenis absen</legend>
                        <div class="tab w-full">
                            @foreach ($tipeTersedia as $tipe)
                                <label class="flex-1"><input type="radio" name="tipe" value="{{ $tipe->value }}" class="sr-only" @checked(old('tipe', 'wfo') === $tipe->value)> {{ $tipe->label() }}</label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div data-tampil="tipe=wfo" class="grid gap-3">
                        <input type="hidden" name="latitude"><input type="hidden" name="longitude">
                        <div class="peta" data-peta="lihat" data-lat="{{ $magang->perusahaan->latitude }}" data-lng="{{ $magang->perusahaan->longitude }}" data-radius="{{ $magang->perusahaan->radius_meter }}"></div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="flex-1 text-sm text-redup" data-status-lokasi role="status">Lokasi belum terbaca.</p>
                            <button type="button" class="tombol tombol-lembut" data-cari-lokasi><x-ikon nama="lokasi" /> Baca ulang</button>
                        </div>
                        @error('latitude') <p class="text-sm font-medium text-merah">{{ $message }}</p> @enderror
                    </div>

                    <div data-tampil="tipe=wfh,izin,sakit">
                        <x-area nama="keterangan" label="Keterangan" baris="3" bantuan="Untuk WFH, tulis rencana kerjamu hari ini. Untuk izin atau sakit, tulis alasannya." />
                    </div>
                </div>

                <div class="grid content-start gap-4">
                    <div data-tampil="tipe=wfo,wfh">
                        <div data-kamera class="grid gap-3">
                            <div class="grid aspect-4/3 place-items-center overflow-hidden rounded-3xl bg-biru-muda text-biru-tua">
                                <p class="max-w-60 text-center" data-status-kamera><x-ikon nama="kamera" class="mx-auto mb-2 size-9" /> Ambil foto wajahmu di tempat kerja.</p>
                                <video hidden playsinline muted class="size-full -scale-x-100 object-cover"></video>
                                <img hidden alt="Foto absen kamu" class="size-full object-cover">
                            </div>
                            <input type="file" name="foto" accept="image/*" capture="user" class="sr-only" tabindex="-1" aria-label="Foto absen">
                            <button type="button" class="tombol tombol-lembut tombol-besar" data-nyalakan><x-ikon nama="kamera" /> Buka kamera</button>
                            <button type="button" class="tombol tombol-lembut tombol-besar" data-ambil hidden>Ambil foto</button>
                            <button type="button" class="tombol tombol-polos" data-ulangi hidden><x-ikon nama="ulang" /> Foto ulang</button>
                        </div>
                        @error('foto') <p class="mt-2 text-sm font-medium text-merah">{{ $message }}</p> @enderror
                    </div>
                    <button class="tombol tombol-utama tombol-besar">Kirim absen</button>
                </div>
            </form>
        @elseif ($hariIni?->tipe->isBekerja())
            <div class="flex flex-wrap items-center gap-6 rounded-3xl bg-biru p-6 text-white sm:p-8">
                <div class="min-w-52 flex-1">
                    <p class="text-white/90">{{ $hariIni->jam_pulang ? 'Selesai untuk hari ini' : 'Sudah masuk pukul' }}</p>
                    <p class="text-4xl font-bold tabular-nums tracking-tight">{{ substr($hariIni->jam_masuk, 0, 5) }}@if ($hariIni->jam_pulang) – {{ substr($hariIni->jam_pulang, 0, 5) }}@endif</p>
                </div>
                @unless ($hariIni->jam_pulang)
                    <form method="POST" action="{{ route('peserta.absensi.pulang') }}">
                        @csrf @method('PUT')
                        <button class="tombol tombol-abu tombol-besar">Absen pulang</button>
                    </form>
                @endunless
            </div>
        @elseif ($hariIni)
            <div class="kartu flex items-center gap-4 p-6"><x-ikon nama="cek" class="size-7 text-hijau" /><p class="font-medium">Hari ini tercatat {{ Str::lower($hariIni->tipe->label()) }}.</p></div>
        @else
            <div class="kartu flex items-center gap-4 p-6"><x-ikon nama="kalender" class="size-7 text-biru" />
                <p class="font-medium">{{ $magang->isBerjalan() ? 'Hari ini libur, tidak perlu absen.' : 'Periode magangmu '.$magang->tanggal_mulai->translatedFormat('j M Y').' sampai '.$magang->tanggal_selesai->translatedFormat('j M Y').'.' }}</p></div>
        @endif

        <h2 class="judul-bagian mt-9">Rekap</h2>
        <x-rekap :rekap="$rekap" />

        <h2 class="judul-bagian mt-9">Riwayat</h2>
        @if ($riwayat->isEmpty())
            <p class="text-redup">Belum ada absen yang tercatat.</p>
        @else
            <ul class="daftar">@foreach ($riwayat as $absen) <x-baris-absen :absen="$absen" /> @endforeach</ul>
            {{ $riwayat->links() }}
        @endif
    @endif
</x-layouts.app>
