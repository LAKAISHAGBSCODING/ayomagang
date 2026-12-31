@props(['nama', 'label', 'nilai' => null, 'baris' => 4, 'bantuan' => null, 'opsional' => false, 'kelas' => ''])

<x-kolom :nama="$nama" :label="$label" :bantuan="$bantuan" :opsional="$opsional" :class="$kelas">
    <textarea id="{{ $nama }}" name="{{ $nama }}" rows="{{ $baris }}"
        @error($nama) aria-invalid="true" aria-describedby="{{ $nama }}-error" @enderror
        @required(! $opsional)
        {{ $attributes->merge(['class' => 'isian']) }}>{{ old($nama, $nilai) }}</textarea>
</x-kolom>
