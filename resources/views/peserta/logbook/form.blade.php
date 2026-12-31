<x-layouts.app :judul="$logbook->exists ? 'Ubah logbook' : 'Tulis logbook'" :kembali="$logbook->exists ? route('peserta.logbook.show', $logbook) : route('peserta.logbook.index')">
    <form method="POST" action="{{ $logbook->exists ? route('peserta.logbook.update', $logbook) : route('peserta.logbook.store') }}" enctype="multipart/form-data" class="kartu grid max-w-2xl gap-5 p-6 sm:p-8">
        @csrf
        @if ($logbook->exists) @method('PUT') @endif
        <x-input nama="tanggal" label="Tanggal" tipe="date" :nilai="$logbook->tanggal->toDateString()" :max="today()->toDateString()" />
        <x-input nama="judul" label="Judul kegiatan" :nilai="$logbook->judul" maxlength="150" />
        <x-area nama="kegiatan" label="Apa yang kamu kerjakan?" :nilai="$logbook->kegiatan" baris="6" minlength="20" />
        <x-area nama="kendala" label="Kendala" :nilai="$logbook->kendala" baris="3" opsional />
        <x-input nama="foto" label="Foto kegiatan" tipe="file" accept="image/jpeg,image/png,image/webp" opsional bantuan="Paling besar 5 MB." />
        <button class="tombol tombol-utama tombol-besar sm:justify-self-start">Simpan logbook</button>
    </form>
</x-layouts.app>
