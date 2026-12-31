<x-layouts.app judul="Magang aktif">
    @if ($magang->isEmpty())
        <x-kosong ikon="topi" judul="Belum ada yang magang">Peserta muncul di sini setelah pendaftarannya diterima pembimbing.</x-kosong>
    @else
        <ul class="daftar">
            @foreach ($magang as $item)
                <li class="baris flex-wrap">
                    <x-avatar :nama="$item->peserta->name" class="size-11" />
                    <span class="min-w-48 flex-1">
                        <span class="block font-medium">{{ $item->peserta->name }}</span>
                        <span class="block text-sm text-redup">{{ $item->peserta->profil?->kampus }}, sampai {{ $item->tanggal_selesai->translatedFormat('j M Y') }}</span>
                    </span>
                    {{-- Langsung tersimpan saat pilihannya diganti. --}}
                    <form method="POST" action="{{ route('admin.magang.update', $item) }}" class="max-sm:w-full sm:w-60">
                        @csrf @method('PUT')
                        <select name="pembimbing_id" class="isian" data-langsung aria-label="Pembimbing {{ $item->peserta->name }}">
                            @unless ($tim->contains($item->pembimbing_id))
                                <option value="" selected>{{ $item->pembimbing->name }} (nonaktif)</option>
                            @endunless
                            @foreach ($tim as $orang)
                                <option value="{{ $orang->id }}" @selected($orang->id === $item->pembimbing_id)>{{ $orang->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </li>
            @endforeach
        </ul>
        {{ $magang->links() }}
    @endif
</x-layouts.app>
