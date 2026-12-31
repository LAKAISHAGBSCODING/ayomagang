{{-- Pembungkus isian form: label, bantuan, dan pesan error. --}}
@props(['nama', 'label', 'bantuan' => null, 'opsional' => false])

<div {{ $attributes->merge(['class' => 'grid content-start gap-1.5']) }}>
    <label for="{{ $nama }}" class="text-sm font-medium">{{ $label }}@if ($opsional) <span class="font-normal text-redup">(opsional)</span>@endif</label>
    {{ $slot }}
    @if ($bantuan)
        <p class="text-sm text-redup">{{ $bantuan }}</p>
    @endif
    @error($nama)
        <p class="text-sm font-medium text-merah" id="{{ $nama }}-error">{{ $message }}</p>
    @enderror
</div>
