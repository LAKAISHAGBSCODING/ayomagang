@php
    use App\Enums\{Konfirmasi, StatusLamaran};
    $pilihan = collect(StatusLamaran::cases())->filter(fn ($s) => $s !== StatusLamaran::Dibatalkan && $lamaran->status->bisaPindahKe($s));
    $aksi = ['ditinjau' => 'Tinjau', 'wawancara' => 'Wawancara', 'diterima' => 'Terima', 'ditolak' => 'Tolak'];
@endphp

<x-layouts.app :judul="$lamaran->anggota->firstWhere('user_id', $lamaran->ketua_id)->user->name" :kembali="route('pembimbing.lamaran.index')">
    <x-slot:aksi><x-lencana :status="$lamaran->status" class="text-sm" /></x-slot:aksi>
    <x-galat nama="status" />

    <div class="grid items-start gap-5 lg:grid-cols-[1.4fr_1fr]">
        <div class="grid gap-5">
            <section class="kartu p-6 sm:p-8">
                <p class="text-redup">Melamar sebagai</p>
                <p class="text-xl font-bold tracking-tight">{{ $lamaran->lowongan->judul }}</p>
                <p class="mt-1 text-redup">{{ $lamaran->tanggal_mulai->translatedFormat('j M Y') }} sampai {{ $lamaran->tanggal_selesai->translatedFormat('j M Y') }}, sisa kuota {{ $sisaKuota }}</p>
                <h2 class="mb-1 mt-6 font-bold">Motivasi</h2>
                <p class="whitespace-pre-line leading-relaxed">{{ $lamaran->motivasi }}</p>
                @if ($lamaran->surat_pengantar_path) <a href="{{ route('berkas.surat', $lamaran) }}" target="_blank" class="tombol tombol-lembut mt-5"><x-ikon nama="berkas" /> Surat pengantar</a> @endif
            </section>

            <section>
                <h2 class="judul-bagian">{{ $lamaran->isKelompok() ? 'Anggota kelompok' : 'Pelamar' }}</h2>
                <ul class="daftar">
                    @foreach ($lamaran->anggota as $anggota)
                        <li class="p-5">
                            <div class="flex flex-wrap items-center gap-3">
                                <x-avatar :nama="$anggota->user->name" class="size-11" />
                                <div class="min-w-40 flex-1"><p class="font-medium">{{ $anggota->user->name }}</p><p class="text-sm text-redup">{{ collect([$anggota->user->profil?->jurusan, $anggota->user->profil?->kampus])->filter()->implode(', ') }}</p></div>
                                @if ($anggota->konfirmasi === Konfirmasi::Setuju)
                                    @if ($anggota->user->punyaCv()) <a href="{{ route('berkas.cv', $anggota->user) }}" target="_blank" class="tombol tombol-lembut"><x-ikon nama="berkas" /> CV</a> @endif
                                @else
                                    <x-lencana :status="$anggota->konfirmasi" />
                                @endif
                            </div>
                            @if ($anggota->konfirmasi === Konfirmasi::Setuju)
                                @if ($anggota->user->profil?->tentang) <p class="mt-3 whitespace-pre-line">{{ $anggota->user->profil->tentang }}</p> @endif
                                <p class="mt-2 text-sm text-redup">{{ $anggota->user->email }}@if ($anggota->user->no_hp), {{ $anggota->user->no_hp }}@endif</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
                @if ($lamaran->isKelompok()) <p class="mt-2 text-sm text-redup">Hanya anggota yang sudah setuju yang ikut diterima.</p> @endif
            </section>
        </div>

        <div class="grid gap-5">
            @if ($pilihan->isNotEmpty())
                <form method="POST" action="{{ route('pembimbing.lamaran.update', $lamaran) }}" class="kartu grid gap-5 p-6">
                    @csrf @method('PUT')
                    <h2 class="text-xl font-bold tracking-tight">Proses lamaran</h2>
                    <div class="tab grid! w-full grid-cols-2 rounded-3xl!">
                        @foreach ($pilihan as $s)
                            <label><input type="radio" name="status" value="{{ $s->value }}" class="sr-only" @checked(old('status', $pilihan->first()->value) === $s->value)> {{ $aksi[$s->value] }}</label>
                        @endforeach
                    </div>
                    <div data-tampil="status=wawancara" class="grid gap-5">
                        <x-input nama="wawancara_pada" label="Jadwal" tipe="datetime-local" :nilai="$lamaran->wawancara_pada?->format('Y-m-d\TH:i')" />
                        <x-input nama="wawancara_tempat" label="Tempat atau link" :nilai="$lamaran->wawancara_tempat" />
                    </div>
                    <div data-tampil="status=diterima"><x-pilih nama="pembimbing_id" label="Pembimbing" :opsi="$tim->pluck('name', 'id')" :nilai="auth()->id()" /></div>
                    <x-area nama="catatan" label="Pesan untuk pelamar" baris="3" bantuan="Wajib diisi kalau menolak. Terlihat oleh pelamar." opsional />
                    <button class="tombol tombol-utama tombol-besar">Simpan</button>
                </form>
            @endif
            <section class="kartu p-6"><h2 class="judul-bagian">Riwayat</h2><x-jejak :riwayat="$lamaran->riwayat" /></section>
        </div>
    </div>
</x-layouts.app>
