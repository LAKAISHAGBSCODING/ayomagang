@props(['lowongan'])

@if ($lowongan->uang_saku)
    <span>Rp{{ number_format($lowongan->uang_saku, 0, ',', '.') }} per bulan</span>
@else
    <span>Tidak dibayar</span>
@endif
