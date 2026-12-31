{{-- Jendela dialog. Dibuka dari tombol dengan atribut data-buka="id-nya". --}}
@props(['id', 'judul'])

<dialog id="{{ $id }}" class="lembar" aria-labelledby="{{ $id }}-judul">
    <div class="mb-4 flex items-center justify-between gap-4">
        <h2 id="{{ $id }}-judul" class="text-xl font-bold tracking-tight">{{ $judul }}</h2>
        <button type="button" data-tutup class="grid size-11 place-items-center rounded-full bg-latar text-redup" aria-label="Tutup"><x-ikon nama="silang" /></button>
    </div>
    {{ $slot }}
</dialog>
