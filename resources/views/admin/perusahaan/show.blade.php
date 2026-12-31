@php use App\Enums\StatusPerusahaan; @endphp

<x-layouts.app :judul="$perusahaan->nama" :kembali="route('admin.perusahaan.index')">
    <x-slot:aksi><x-lencana :status="$perusahaan->status" class="text-sm" /></x-slot:aksi>

    <div class="grid items-start gap-5 lg:grid-cols-[1.4fr_1fr]">
        <section class="kartu p-6 sm:p-8">
            <dl class="grid gap-5 sm:grid-cols-2">
                @foreach (['Bidang' => $perusahaan->bidang, 'Kota' => $perusahaan->kota, 'Alamat' => $perusahaan->alamat, 'Website' => $perusahaan->website ?? 'Tidak ada', 'Didaftarkan oleh' => $perusahaan->pemilik->name.', '.$perusahaan->pemilik->email, 'Tanggal daftar' => $perusahaan->created_at->translatedFormat('j F Y')] as $label => $isi)
                    <div><dt class="text-sm text-redup">{{ $label }}</dt><dd class="font-medium">{{ $isi }}</dd></div>
                @endforeach
                <div class="sm:col-span-2"><dt class="text-sm text-redup">Tentang</dt><dd class="whitespace-pre-line leading-relaxed">{{ $perusahaan->deskripsi }}</dd></div>
            </dl>
            <p class="mt-6 text-redup">{{ $perusahaan->lowongan_count }} lowongan, {{ $perusahaan->pembimbing_count }} pembimbing, {{ $perusahaan->magang_count }} magang</p>
        </section>

        <section class="kartu grid gap-3 p-6">
            <h2 class="text-xl font-bold tracking-tight">Verifikasi</h2>
            @if ($perusahaan->catatan_verifikasi) <p class="text-redup">Alasan ditolak: {{ $perusahaan->catatan_verifikasi }}</p> @endif
            @unless ($perusahaan->isDisetujui())
                <form method="POST" action="{{ route('admin.perusahaan.update', $perusahaan) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="{{ StatusPerusahaan::Disetujui->value }}">
                    <button class="tombol tombol-utama tombol-besar w-full">Setujui</button>
                </form>
            @endunless
            @unless ($perusahaan->status === StatusPerusahaan::Ditolak)
                <button type="button" data-buka="tolak" class="tombol tombol-merah tombol-besar">{{ $perusahaan->isDisetujui() ? 'Cabut verifikasi' : 'Tolak' }}</button>
                <x-lembar id="tolak" judul="Tulis alasannya">
                    <form method="POST" action="{{ route('admin.perusahaan.update', $perusahaan) }}" class="grid gap-5">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="{{ StatusPerusahaan::Ditolak->value }}">
                        <x-area nama="catatan_verifikasi" label="Alasan" baris="3" maxlength="255" bantuan="Terlihat oleh perusahaan supaya bisa diperbaiki." />
                        <button class="tombol tombol-merah tombol-besar">Simpan</button>
                    </form>
                </x-lembar>
            @endunless
        </section>
    </div>
</x-layouts.app>
