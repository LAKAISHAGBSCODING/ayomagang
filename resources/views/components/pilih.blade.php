{{-- $opsi berisi [nilai => label] --}}
@props(['nama', 'label', 'opsi', 'nilai' => null, 'bantuan' => null, 'kosong' => null, 'kelas' => ''])

<x-kolom :nama="$nama" :label="$label" :bantuan="$bantuan" :class="$kelas">
    <select id="{{ $nama }}" name="{{ $nama }}" {{ $attributes->merge(['class' => 'isian']) }}>
        @if ($kosong) <option value="">{{ $kosong }}</option> @endif
        @foreach ($opsi as $kunci => $teks)
            <option value="{{ $kunci }}" @selected((string) old($nama, $nilai) === (string) $kunci)>{{ $teks }}</option>
        @endforeach
    </select>
</x-kolom>
