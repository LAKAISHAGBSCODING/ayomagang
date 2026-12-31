<x-layouts.app judul="Ulasan">
    @if ($ulasan->isEmpty())
        <x-kosong ikon="bintang" judul="Belum ada ulasan">Ulasan masuk setelah ada peserta yang menyelesaikan magang.</x-kosong>
    @else
        <ul class="daftar">
            @foreach ($ulasan as $item)
                <li class="flex flex-wrap items-start gap-4 p-5">
                    <div class="min-w-60 flex-1">
                        <p class="flex flex-wrap items-center gap-2"><x-bintang :nilai="$item->rating" /> <strong>{{ $item->magang->lowongan->judul }}</strong> @unless ($item->is_tampil) <x-lencana warna="abu">Disembunyikan</x-lencana> @endunless</p>
                        <p class="mt-2 whitespace-pre-line">{{ $item->isi }}</p>
                        <p class="mt-2 text-sm text-redup">{{ $item->namaPenulis() }}, {{ $item->created_at->translatedFormat('j M Y') }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.ulasan.update', $item) }}">@csrf @method('PUT')<button class="tombol tombol-lembut">{{ $item->is_tampil ? 'Sembunyikan' : 'Tampilkan' }}</button></form>
                </li>
            @endforeach
        </ul>
        {{ $ulasan->links() }}
    @endif
</x-layouts.app>
