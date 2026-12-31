{{-- Pesan singkat setelah sebuah aksi, dari ->with('sukses' / 'info' / 'gagal', ...) --}}
@foreach (['sukses' => 'cek', 'info' => 'info', 'gagal' => 'peringatan'] as $jenis => $ikon)
    @if (session($jenis))
        <div class="pesan pesan-{{ $jenis }}" role="status" data-pesan>
            <x-ikon :nama="$ikon" /> <span>{{ session($jenis) }}</span>
        </div>
    @endif
@endforeach
