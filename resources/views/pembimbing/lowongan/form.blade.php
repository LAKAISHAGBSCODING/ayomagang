@php
    use App\Enums\{SistemKerja, StatusLowongan};
    $opsi = fn (array $daftar) => collect($daftar)->mapWithKeys(fn ($item) => [$item->value => $item->label()]);
@endphp

<x-layouts.app :judul="$lowongan->exists ? 'Ubah lowongan' : 'Buat lowongan'" :kembali="route('pembimbing.lowongan.index')">
    <form method="POST" action="{{ $lowongan->exists ? route('pembimbing.lowongan.update', $lowongan) : route('pembimbing.lowongan.store') }}" class="grid max-w-3xl gap-5">
        @csrf
        @if ($lowongan->exists) @method('PUT') @endif

        <section class="kartu grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
            <x-input nama="judul" label="Posisi" :nilai="$lowongan->judul" placeholder="Contoh: Web Developer" kelas="sm:col-span-2" />
            <x-input nama="bidang" label="Bidang" :nilai="$lowongan->bidang" placeholder="Contoh: Teknologi" />
            <x-input nama="kota" label="Kota" :nilai="$lowongan->kota" />
            <x-area nama="deskripsi" label="Yang akan dikerjakan" :nilai="$lowongan->deskripsi" baris="6" minlength="30" kelas="sm:col-span-2" />
            <x-area nama="persyaratan" label="Persyaratan" :nilai="$lowongan->persyaratan" baris="5" bantuan="Tulis satu syarat per baris." kelas="sm:col-span-2" />
        </section>

        <section class="kartu grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
            <x-pilih nama="sistem_kerja" label="Sistem kerja" :opsi="$opsi(SistemKerja::cases())" :nilai="$lowongan->sistem_kerja?->value" />
            <x-input nama="durasi_bulan" label="Durasi (bulan)" tipe="number" min="1" max="12" :nilai="$lowongan->durasi_bulan" />
            <x-input nama="kuota" label="Kuota (orang)" tipe="number" min="1" :nilai="$lowongan->kuota" />
            <x-input nama="maks_anggota" label="Maksimal per kelompok" tipe="number" min="1" max="10" :nilai="$lowongan->maks_anggota" bantuan="Isi 1 kalau hanya menerima lamaran perorangan." />
            <div class="grid gap-3 border-t border-garis pt-5 sm:col-span-2">
                <x-saklar nama="bisa_untuk_kampus" label="Bisa untuk KP atau tugas kampus" :nilai="$lowongan->bisa_untuk_kampus" />
                <x-saklar nama="dibayar" label="Ada uang saku" :nilai="$lowongan->uang_saku !== null" />
                <div data-tampil="dibayar=1"><x-input nama="uang_saku" label="Uang saku per bulan (rupiah)" tipe="number" min="1" :nilai="$lowongan->uang_saku" /></div>
            </div>
        </section>

        <section class="kartu grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
            <x-input nama="batas_lamar" label="Batas melamar" tipe="date" :nilai="$lowongan->batas_lamar->toDateString()" />
            <x-pilih nama="status" label="Status" :opsi="$opsi(StatusLowongan::cases())" :nilai="$lowongan->status->value" bantuan="Draf belum terlihat oleh peserta." />
        </section>

        <button class="tombol tombol-utama tombol-besar sm:justify-self-start">Simpan lowongan</button>
    </form>

    @if ($lowongan->exists)
        <form method="POST" action="{{ route('pembimbing.lowongan.destroy', $lowongan) }}" data-yakin="Hapus lowongan ini?" class="mt-3">@csrf @method('DELETE')<button class="tombol tombol-merah"><x-ikon nama="sampah" /> Hapus lowongan</button></form>
    @endif
</x-layouts.app>
