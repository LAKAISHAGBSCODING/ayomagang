@props(['nama', 'label', 'nilai' => null, 'tipe' => 'text', 'bantuan' => null, 'opsional' => false, 'kelas' => ''])

<x-kolom :nama="$nama" :label="$label" :bantuan="$bantuan" :opsional="$opsional" :class="$kelas">
    <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $tipe }}"
        @unless (in_array($tipe, ['password', 'file'])) value="{{ old($nama, $nilai) }}" @endunless
        @error($nama) aria-invalid="true" aria-describedby="{{ $nama }}-error" @enderror
        @required(! $opsional && $tipe !== 'file')
        {{ $attributes->merge(['class' => 'isian']) }}>
</x-kolom>
