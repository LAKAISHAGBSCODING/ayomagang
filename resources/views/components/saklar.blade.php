{{-- Tombol geser ala iOS. Selalu mengirim 0 atau 1. --}}
@props(['nama', 'label', 'nilai' => false, 'bantuan' => null])

<label class="flex min-h-11 cursor-pointer items-center justify-between gap-4">
    <span><span class="block font-medium">{{ $label }}</span>
    @if ($bantuan) <span class="block text-sm text-redup">{{ $bantuan }}</span> @endif</span>
    <input type="hidden" name="{{ $nama }}" value="0">
    <input type="checkbox" name="{{ $nama }}" value="1" @checked(old($nama, $nilai)) {{ $attributes->merge(['class' => 'saklar']) }}>
</label>
