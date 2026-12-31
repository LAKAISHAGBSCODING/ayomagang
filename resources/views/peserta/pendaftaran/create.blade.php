@php $teman = old('anggota', []); @endphp

<x-layouts.app judul="Daftar magang" :kembali="route('peserta.dashboard')">
    @if (! $instansi->is_pendaftaran_buka)
        <x-kosong ikon="kalender" judul="Pendaftaran sedang ditutup">Coba lagi lain waktu, ya.</x-kosong>
    @else
        <form method="POST" action="{{ route('peserta.pendaftaran.store') }}" enctype="multipart/form-data" class="grid max-w-2xl gap-5">
            @csrf
            <section class="kartu grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
                <h2 class="text-xl font-bold tracking-tight sm:col-span-2">Data diri</h2>
                <x-input nama="kampus" label="Kampus atau sekolah" :nilai="$user->profil?->kampus" kelas="sm:col-span-2" />
                <x-input nama="jurusan" label="Jurusan" :nilai="$user->profil?->jurusan" opsional />
                <x-input nama="nim" label="NIM / NPM / NIS" :nilai="$user->profil?->nim" opsional />
                <x-input nama="no_hp" label="Nomor HP" tipe="tel" :nilai="$user->no_hp" autocomplete="tel" kelas="sm:col-span-2" />
                <x-input nama="cv" label="CV" tipe="file" accept="application/pdf" kelas="sm:col-span-2" :opsional="$user->punyaCv()"
                    :bantuan="$user->punyaCv() ? 'CV kamu sudah ada. Unggah lagi kalau mau mengganti.' : 'PDF, paling besar 2 MB.'" />
            </section>

            <section class="kartu grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
                <h2 class="text-xl font-bold tracking-tight sm:col-span-2">Rencana magang</h2>
                <x-input nama="tanggal_mulai" label="Mulai" tipe="date" :min="today()->addDay()->toDateString()" />
                <x-input nama="tanggal_selesai" label="Selesai" tipe="date" :min="today()->addDays(2)->toDateString()" />
                <x-area nama="motivasi" label="Kenapa mau magang di sini?" baris="5" minlength="30" bantuan="Minimal 30 karakter." kelas="sm:col-span-2" />
                <x-input nama="surat_pengantar" label="Surat pengantar" tipe="file" accept="application/pdf" opsional bantuan="PDF dari kampus atau sekolah, paling besar 2 MB." kelas="sm:col-span-2" />
            </section>

            @if ($instansi->maks_anggota > 1)
                {{-- Terbuka sendiri kalau ada email yang salah. --}}
                <details class="kartu p-6 sm:p-8" @if ($teman) open @endif>
                    <summary class="flex min-h-11 items-center justify-between gap-4 text-xl font-bold tracking-tight">Daftar bareng teman <x-ikon nama="tambah" class="text-biru" /></summary>
                    <p class="mt-1 text-redup">Temanmu harus sudah punya akun, lalu menyetujui ajakannya.</p>
                    <div class="mt-5 grid gap-4">
                        @for ($i = 0; $i < $instansi->maks_anggota - 1; $i++)
                            <div class="grid gap-1.5">
                                <label for="anggota-{{ $i }}" class="text-sm font-medium">Email teman {{ $i + 1 }}</label>
                                <input id="anggota-{{ $i }}" type="email" name="anggota[]" value="{{ $teman[$i] ?? '' }}" class="isian" @error("anggota.$i") aria-invalid="true" @enderror>
                                @error("anggota.$i") <p class="text-sm font-medium text-merah">{{ $message }}</p> @enderror
                            </div>
                        @endfor
                    </div>
                    @error('anggota') <p class="mt-2 text-sm font-medium text-merah">{{ $message }}</p> @enderror
                </details>
            @endif

            <button class="tombol tombol-utama tombol-besar sm:justify-self-start">Kirim pendaftaran</button>
        </form>
    @endif
</x-layouts.app>
