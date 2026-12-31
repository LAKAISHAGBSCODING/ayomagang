{{-- Sub menu halaman instansi --}}
<x-tab label="Menu instansi" class="mb-6" :opsi="[
    [route('admin.instansi.edit'), 'Data', request()->routeIs('admin.instansi.*')],
    [route('admin.aturan-absen.edit'), 'Aturan absen', request()->routeIs('admin.aturan-absen.*')],
    [route('admin.tim.index'), 'Tim pembimbing', request()->routeIs('admin.tim.*')],
]" />
