<x-layouts.app judul="Perusahaan">
    @if ($perusahaan->exists) <x-slot:aksi><x-lencana :status="$perusahaan->status" class="text-sm" /></x-slot:aksi> @endif
    <x-tab-perusahaan />

    @if ($perusahaan->catatan_verifikasi)
        <p class="mb-5 rounded-2xl bg-merah-muda p-4 text-merah"><strong>Alasan ditolak:</strong> {{ $perusahaan->catatan_verifikasi }} Perbaiki datanya, lalu simpan untuk mengajukan ulang.</p>
    @endif

    <form method="POST" action="{{ route('pembimbing.perusahaan.update') }}">
        @csrf @method('PUT')
        <fieldset @disabled(! $bolehUbah) class="kartu grid max-w-3xl gap-5 p-6 sm:grid-cols-2 sm:p-8">
            <legend class="sr-only">Data perusahaan</legend>
            <x-input nama="nama" label="Nama perusahaan" :nilai="$perusahaan->nama" kelas="sm:col-span-2" />
            <x-input nama="bidang" label="Bidang usaha" :nilai="$perusahaan->bidang" placeholder="Contoh: Teknologi" />
            <x-input nama="kota" label="Kota" :nilai="$perusahaan->kota" />
            <x-input nama="alamat" label="Alamat" :nilai="$perusahaan->alamat" kelas="sm:col-span-2" />
            <x-input nama="website" label="Website" tipe="url" :nilai="$perusahaan->website" opsional placeholder="https://" kelas="sm:col-span-2" />
            <x-area nama="deskripsi" label="Tentang perusahaan" :nilai="$perusahaan->deskripsi" baris="6" minlength="30" kelas="sm:col-span-2" />
            @if ($bolehUbah)
                <button class="tombol tombol-utama tombol-besar sm:col-span-2 sm:justify-self-start">{{ $perusahaan->exists ? 'Simpan' : 'Daftarkan perusahaan' }}</button>
            @else
                <p class="text-redup sm:col-span-2">Data ini hanya bisa diubah pemilik akun perusahaan.</p>
            @endif
        </fieldset>
    </form>
</x-layouts.app>
