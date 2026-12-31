@props(['rekap'])

<dl class="grid grid-cols-3 gap-3 sm:grid-cols-5">
    @foreach (['hadir' => 'Hadir', 'terlambat' => 'Terlambat', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $kunci => $label)
        <div class="kartu p-4">
            <dt class="text-sm text-redup">{{ $label }}</dt>
            <dd class="text-2xl font-bold tabular-nums tracking-tight">{{ $rekap[$kunci] }}</dd>
        </div>
    @endforeach
</dl>
