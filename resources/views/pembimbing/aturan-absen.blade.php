@php $namaHari = [1 => 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']; @endphp

<x-layouts.app judul="Perusahaan">
    <x-tab-perusahaan />

    <form method="POST" action="{{ route('pembimbing.aturan-absen.update') }}" class="grid items-start gap-5 lg:grid-cols-2">
        @csrf @method('PUT')
        <section class="kartu grid gap-5 p-6 sm:p-8">
            <h2 class="text-xl font-bold tracking-tight">Lokasi kantor</h2>
            <div class="peta" data-peta="atur" data-lat="{{ old('latitude', $perusahaan->latitude) }}" data-lng="{{ old('longitude', $perusahaan->longitude) }}" data-radius="{{ old('radius_meter', $perusahaan->radius_meter) }}"></div>
            <div class="flex flex-wrap items-center justify-between gap-2"><p class="flex-1 text-sm text-redup">Klik peta untuk menaruh titik kantor.</p><button type="button" class="tombol tombol-lembut" data-lokasi-saya><x-ikon nama="lokasi" /> Lokasi saya</button></div>
            <div class="grid grid-cols-2 gap-4">
                <x-input nama="latitude" label="Latitude" :nilai="$perusahaan->latitude" inputmode="decimal" opsional />
                <x-input nama="longitude" label="Longitude" :nilai="$perusahaan->longitude" inputmode="decimal" opsional />
            </div>
            <x-input nama="radius_meter" label="Radius area (meter)" tipe="number" min="50" max="10000" :nilai="$perusahaan->radius_meter" bantuan="Absen di luar area tetap masuk, tetapi diberi tanda." />
        </section>

        <section class="kartu grid gap-5 p-6 sm:p-8">
            <h2 class="text-xl font-bold tracking-tight">Jam dan hari</h2>
            <div class="grid grid-cols-2 gap-4">
                <x-input nama="jam_masuk" label="Jam masuk" tipe="time" :nilai="substr($perusahaan->jam_masuk, 0, 5)" />
                <x-input nama="jam_pulang" label="Jam pulang" tipe="time" :nilai="substr($perusahaan->jam_pulang, 0, 5)" />
            </div>
            <x-input nama="toleransi_menit" label="Toleransi terlambat (menit)" tipe="number" min="0" max="120" :nilai="$perusahaan->toleransi_menit" />
            @foreach (['hari_kerja' => 'Hari kerja', 'hari_wfh' => 'Hari yang boleh WFH'] as $kolom => $label)
                <fieldset>
                    <legend class="mb-2 text-sm font-medium">{{ $label }}</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($namaHari as $angka => $hari)
                            <label class="hari"><input type="checkbox" class="sr-only" name="{{ $kolom }}[]" value="{{ $angka }}" @checked(in_array($angka, $errors->any() ? old($kolom, []) : $perusahaan->$kolom))> {{ $hari }}</label>
                        @endforeach
                    </div>
                    @foreach ([...$errors->get($kolom), ...collect($errors->get($kolom.'.*'))->flatten()->unique()] as $pesan) <p class="mt-1.5 text-sm font-medium text-merah">{{ $pesan }}</p> @endforeach
                </fieldset>
            @endforeach
            <button class="tombol tombol-utama tombol-besar">Simpan aturan</button>
        </section>
    </form>
</x-layouts.app>
