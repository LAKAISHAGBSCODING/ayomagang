{{-- Sub menu halaman perusahaan --}}
@if (auth()->user()->perusahaan?->isDisetujui())
    <x-tab label="Menu perusahaan" class="mb-6" :opsi="array_filter([
        [route('pembimbing.perusahaan.edit'), 'Data', request()->routeIs('pembimbing.perusahaan.*')],
        auth()->user()->isPemilikPerusahaan() ? [route('pembimbing.aturan-absen.edit'), 'Aturan absen', request()->routeIs('pembimbing.aturan-absen.*')] : null,
        [route('pembimbing.tim.index'), 'Tim pembimbing', request()->routeIs('pembimbing.tim.*')],
    ])" />
@endif
