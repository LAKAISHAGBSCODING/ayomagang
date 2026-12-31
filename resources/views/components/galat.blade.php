{{-- Error yang tidak menempel ke satu isian tertentu. --}}
@props(['nama'])

@error($nama)
    <p class="mb-4 flex items-start gap-2 rounded-2xl bg-merah-muda p-4 font-medium text-merah" role="alert"><x-ikon nama="peringatan" /> {{ $message }}</p>
@enderror
