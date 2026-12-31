@php $teman = old('anggota', []); @endphp

<x-layouts.app judul="Kirim lamaran" :kembali="route('lowongan.show', $lowongan)">
    <form method="POST" action="{{ route('peserta.lamaran.store', $lowongan) }}" enctype="multipart/form-data" class="grid max-w-2xl gap-5">
        @csrf
        <div class="kartu flex items-center gap-4 p-5">
            <x-avatar :nama="$lowongan->perusahaan->nama" kotak />
            <p><span class="block font-semibold">{{ $lowongan->judul }}</span><span class="text-redup">{{ $lowongan->perusahaan->nama }}, {{ $lowongan->durasi_bulan }} bulan</span></p>
        </div>

        <div class="kartu grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
            <x-input nama="tanggal_mulai" label="Ingin mulai" tipe="date" :min="today()->addDay()->toDateString()" />
            <x-input nama="tanggal_selesai" label="Sampai" tipe="date" :min="today()->addDays(2)->toDateString()" />
            <x-area nama="motivasi" label="Kenapa kamu cocok di sini?" baris="7" bantuan="Minimal 50 karakter. Ceritakan hal yang pernah kamu kerjakan." minlength="50" kelas="sm:col-span-2" />
            <x-input nama="surat_pengantar" label="Surat pengantar kampus" tipe="file" accept="application/pdf" opsional bantuan="PDF, paling besar 2 MB." kelas="sm:col-span-2" />
        </div>

        @if ($lowongan->maks_anggota > 1)
            <fieldset class="kartu grid gap-4 p-6 sm:p-8">
                <legend class="sr-only">Ajak teman</legend>
                <div><p class="text-xl font-bold tracking-tight">Ajak teman</p>
                <p class="text-redup">Kosongkan kalau melamar sendiri. Teman harus sudah punya akun peserta dan menyetujui ajakannya.</p></div>
                @for ($i = 0; $i < $lowongan->maks_anggota - 1; $i++)
                    <div class="grid gap-1.5">
                        <label for="anggota-{{ $i }}" class="text-sm font-medium">Email teman {{ $i + 1 }}</label>
                        <input id="anggota-{{ $i }}" type="email" name="anggota[]" value="{{ $teman[$i] ?? '' }}" class="isian" @error("anggota.$i") aria-invalid="true" @enderror>
                        @error("anggota.$i") <p class="text-sm font-medium text-merah">{{ $message }}</p> @enderror
                    </div>
                @endfor
                @error('anggota') <p class="text-sm font-medium text-merah">{{ $message }}</p> @enderror
            </fieldset>
        @endif

        <p class="px-1 text-redup">CV dari profil kamu ikut terkirim ke perusahaan ini.</p>
        <button class="tombol tombol-utama tombol-besar sm:justify-self-start">Kirim lamaran</button>
    </form>
</x-layouts.app>
