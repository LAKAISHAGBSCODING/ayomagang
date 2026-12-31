@php use App\Enums\StatusPerusahaan; @endphp

<x-layouts.app judul="Perusahaan">
    <x-tab class="mb-5" :opsi="[[route('admin.perusahaan.index'), 'Semua', $status === null], ...collect(StatusPerusahaan::cases())->map(fn ($s) => [route('admin.perusahaan.index', ['status' => $s->value]), $s->label(), $status === $s])]" />

    @if ($perusahaan->isEmpty())
        <x-kosong ikon="gedung" judul="Belum ada perusahaan">Belum ada perusahaan dengan status ini.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($perusahaan as $item)
                <a href="{{ route('admin.perusahaan.show', $item) }}" class="baris">
                    <x-avatar :nama="$item->nama" kotak class="size-11" />
                    <span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $item->nama }}</span><span class="block truncate text-sm text-redup">{{ $item->kota }}, {{ $item->lowongan_count }} lowongan, {{ $item->pembimbing_count }} pembimbing</span></span>
                    <x-lencana :status="$item->status" />
                </a>
            @endforeach
        </div>
        {{ $perusahaan->links() }}
    @endif
</x-layouts.app>
