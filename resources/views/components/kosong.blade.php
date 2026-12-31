@props(['ikon' => 'kosong', 'judul'])

<div class="kartu grid justify-items-center gap-2 px-6 py-12 text-center">
    <span class="mb-2 grid size-14 place-items-center rounded-2xl bg-biru-muda text-biru"><x-ikon :nama="$ikon" class="size-7" /></span>
    <p class="text-lg font-semibold">{{ $judul }}</p>
    <div class="max-w-sm text-redup">{{ $slot }}</div>
    {{ $aksi ?? '' }}
</div>
