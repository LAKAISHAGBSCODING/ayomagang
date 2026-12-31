@php use App\Enums\StatusMagang; @endphp

<x-layouts.app judul="Magang">
    <div class="mb-5 flex flex-wrap gap-3">
        <x-tab :opsi="collect(StatusMagang::cases())->map(fn ($s) => [route('pembimbing.magang.index', array_filter(['status' => $s->value, 'semua' => $semua])), $s->label(), $status === $s])->all()" />
        <x-tab label="Milik siapa" :opsi="[[route('pembimbing.magang.index', ['status' => $status->value]), 'Bimbinganku', ! $semua], [route('pembimbing.magang.index', ['status' => $status->value, 'semua' => 1]), 'Semua', $semua]]" />
    </div>

    @if ($magang->isEmpty())
        <x-kosong ikon="topi" judul="Tidak ada peserta di sini">Peserta muncul setelah pendaftarannya diterima.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($magang as $item)
                <a href="{{ route('pembimbing.magang.show', $item) }}" class="baris">
                    <x-avatar :nama="$item->peserta->name" class="size-11" />
                    <span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $item->peserta->name }}</span><span class="block truncate text-sm text-redup">{{ $item->peserta->profil?->kampus }}@if ($semua), dibimbing {{ $item->pembimbing->name }}@endif</span></span>
                    <span class="text-right text-sm text-redup">Sampai<br>{{ $item->tanggal_selesai->translatedFormat('j M Y') }}</span>
                    <x-ikon nama="kanan" class="size-4 text-garis-tua" />
                </a>
            @endforeach
        </div>
        {{ $magang->links() }}
    @endif
</x-layouts.app>
