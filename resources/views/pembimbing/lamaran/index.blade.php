@php
    use App\Enums\StatusLamaran;
    $tab = [[route('pembimbing.lamaran.index', array_filter(['lowongan' => $lowonganId])), 'Semua', $status === null]];
    foreach ([StatusLamaran::Dikirim, StatusLamaran::Ditinjau, StatusLamaran::Wawancara, StatusLamaran::Diterima, StatusLamaran::Ditolak] as $s) {
        $tab[] = [route('pembimbing.lamaran.index', array_filter(['status' => $s->value, 'lowongan' => $lowonganId])), $s === StatusLamaran::Dikirim ? 'Baru' : $s->label(), $status === $s];
    }
@endphp

<x-layouts.app judul="Pelamar">
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <x-tab :opsi="$tab" />
        <form class="min-w-52 flex-1 lg:max-w-72">
            @if ($status) <input type="hidden" name="status" value="{{ $status->value }}"> @endif
            <select name="lowongan" class="isian" aria-label="Lowongan" data-langsung>
                <option value="">Semua lowongan</option>
                @foreach ($daftarLowongan as $id => $judul) <option value="{{ $id }}" @selected($lowonganId === $id)>{{ $judul }}</option> @endforeach
            </select>
        </form>
    </div>

    @if ($lamaran->isEmpty())
        <x-kosong ikon="berkas" judul="Belum ada pelamar">Lamaran yang masuk akan tampil di sini.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($lamaran as $item)
                <a href="{{ route('pembimbing.lamaran.show', $item) }}" class="baris">
                    <x-avatar :nama="$item->ketua->name" class="size-11" />
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-medium">{{ $item->ketua->name }}@if ($item->isKelompok()) <span class="font-normal text-redup">+{{ $item->anggota->count() - 1 }} orang</span>@endif</span>
                        <span class="block truncate text-sm text-redup">{{ $item->lowongan->judul }}@if ($item->ketua->profil?->kampus), {{ $item->ketua->profil->kampus }}@endif</span>
                    </span>
                    <span class="text-sm text-redup max-sm:hidden">{{ $item->created_at->translatedFormat('j M') }}</span>
                    <x-lencana :status="$item->status" />
                </a>
            @endforeach
        </div>
        {{ $lamaran->links() }}
    @endif
</x-layouts.app>
