@props(['judul' => null, 'deskripsi' => null])

<x-layouts.dasar :judul="$judul" :deskripsi="$deskripsi ?? 'Cari lowongan magang, lamar, absen, isi logbook, sampai terima nilai di satu tempat.'">
    <header class="kaca sticky top-0 z-30 border-b border-garis">
        <div class="wadah flex h-16 items-center gap-2">
            <x-logo />
            <nav class="ml-auto flex items-center gap-1 sm:gap-2" aria-label="Menu utama">
                <a href="{{ route('lowongan.index') }}" class="tombol tombol-polos max-sm:hidden">Lowongan</a>
                <a href="{{ route('tentang') }}" class="tombol tombol-polos max-sm:hidden">Tentang</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="tombol tombol-utama">Dashboard</a>
                @else
                    <a href="{{ route('masuk') }}" class="tombol tombol-polos">Masuk</a>
                    <a href="{{ route('daftar') }}" class="tombol tombol-utama">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>{{ $slot }}</main>

    <footer class="wadah flex flex-wrap items-center justify-between gap-3 py-10 text-sm text-redup">
        <x-logo />
        <p>Open source, lisensi MIT.</p>
    </footer>
</x-layouts.dasar>
