@php
    use App\Enums\StatusPendaftaran;
    $tab = [[route('pembimbing.pendaftaran.index'), 'Semua', $status === null]];
    foreach ([StatusPendaftaran::Dikirim, StatusPendaftaran::Ditinjau, StatusPendaftaran::Wawancara, StatusPendaftaran::Diterima, StatusPendaftaran::Ditolak] as $s) {
        $tab[] = [route('pembimbing.pendaftaran.index', ['status' => $s->value]), $s === StatusPendaftaran::Dikirim ? 'Baru' : $s->label(), $status === $s];
    }
@endphp

<x-layouts.app judul="Pendaftar">
    <x-tab class="mb-5" :opsi="$tab" />

    @if ($pendaftaran->isEmpty())
        <x-kosong ikon="berkas" judul="Belum ada pendaftar">Pendaftaran yang masuk akan tampil di sini.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($pendaftaran as $item)
                <a href="{{ route('pembimbing.pendaftaran.show', $item) }}" class="baris">
                    <x-avatar :nama="$item->ketua->name" class="size-11" />
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-medium">{{ $item->ketua->name }}@if ($item->isKelompok()) <span class="font-normal text-redup">+{{ $item->anggota->count() - 1 }} orang</span>@endif</span>
                        <span class="block truncate text-sm text-redup">{{ collect([$item->ketua->profil?->kampus, $item->ketua->profil?->jurusan])->filter()->implode(', ') }}</span>
                    </span>
                    <span class="text-sm text-redup max-sm:hidden">{{ $item->created_at->translatedFormat('j M') }}</span>
                    <x-lencana :status="$item->status" />
                </a>
            @endforeach
        </div>
        {{ $pendaftaran->links() }}
    @endif
</x-layouts.app>
