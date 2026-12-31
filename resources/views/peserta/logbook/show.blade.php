<x-layouts.app :judul="$logbook->judul" :kembali="route('peserta.logbook.index')">
    @if ($logbook->magang->isAktif())
        <x-slot:aksi>
            <div class="flex gap-2">
                <a href="{{ route('peserta.logbook.edit', $logbook) }}" class="tombol tombol-abu"><x-ikon nama="edit" /> Ubah</a>
                <form method="POST" action="{{ route('peserta.logbook.destroy', $logbook) }}" data-yakin="Hapus logbook ini?">@csrf @method('DELETE')
                    <button class="tombol tombol-merah" aria-label="Hapus"><x-ikon nama="sampah" /></button></form>
            </div>
        </x-slot:aksi>
    @endif

    <article class="kartu max-w-3xl p-6 sm:p-8">
        <p class="text-redup">{{ $logbook->tanggal->translatedFormat('l, j F Y') }}</p>
        <p class="mt-4 whitespace-pre-line leading-relaxed">{{ $logbook->kegiatan }}</p>
        @if ($logbook->kendala) <h2 class="mb-1 mt-6 font-bold">Kendala</h2><p class="whitespace-pre-line leading-relaxed">{{ $logbook->kendala }}</p> @endif
        @if ($logbook->foto_path) <img src="{{ route('berkas.logbook', $logbook) }}" alt="Foto kegiatan" loading="lazy" class="mt-6 max-h-96 rounded-2xl"> @endif
    </article>

    <h2 class="judul-bagian mt-8">Komentar pembimbing</h2>
    @forelse ($logbook->komentar as $komentar)
        <div class="kartu mb-3 flex max-w-3xl gap-3 p-5"><x-avatar :nama="$komentar->user->name" class="size-10 text-sm" /><p><strong>{{ $komentar->user->name }}</strong> <span class="text-sm text-redup">{{ $komentar->created_at->diffForHumans() }}</span><span class="mt-1 block whitespace-pre-line">{{ $komentar->isi }}</span></p></div>
    @empty
        <p class="text-redup">Belum ada komentar.</p>
    @endforelse
</x-layouts.app>
