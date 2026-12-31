@props(['judul' => null, 'deskripsi' => 'Cari lowongan magang, lamar, absen, isi logbook, sampai terima nilai di satu tempat.'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="{{ $deskripsi }}">
    <meta name="theme-color" content="#f1f5fb">
    <title>{{ $judul ? $judul.' · '.config('app.name') : config('app.name').' · Magang dari lamaran sampai selesai' }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body {{ $attributes }}>
    {{ $slot }}
    <x-pesan />
</body>
</html>
