<x-layouts.app judul="Instansi">
    <x-tab-instansi />

    <form method="POST" action="{{ route('admin.instansi.update') }}" class="kartu grid max-w-3xl gap-5 p-6 sm:grid-cols-2 sm:p-8">
        @csrf @method('PUT')
        <x-input nama="nama" label="Nama instansi" :nilai="$instansi->nama" kelas="sm:col-span-2" />
        <x-input nama="bidang" label="Bidang" :nilai="$instansi->bidang" />
        <x-input nama="kota" label="Kota" :nilai="$instansi->kota" />
        <x-input nama="alamat" label="Alamat" :nilai="$instansi->alamat" kelas="sm:col-span-2" />
        <x-input nama="website" label="Website" tipe="url" :nilai="$instansi->website" opsional placeholder="https://" kelas="sm:col-span-2" />
        <x-area nama="deskripsi" label="Tentang instansi" :nilai="$instansi->deskripsi" baris="6" minlength="30" bantuan="Tampil di halaman Tentang." kelas="sm:col-span-2" />
        <button class="tombol tombol-utama tombol-besar sm:col-span-2 sm:justify-self-start">Simpan</button>
    </form>
</x-layouts.app>
