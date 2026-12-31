@props(['judul', 'kembali' => null])

@php
    $user = auth()->user();

    // Menu tiap role: [route, label, ikon, pola route yang dianggap aktif]
    $menu = match ($user->role->value) {
        'peserta' => [
            ['peserta.dashboard', 'Beranda', 'rumah', 'peserta.dashboard'],
            ['peserta.lamaran.index', 'Lamaran', 'berkas', 'peserta.lamaran.*'],
            ['peserta.absensi.index', 'Absen', 'absen', 'peserta.absensi.*'],
            ['peserta.logbook.index', 'Logbook', 'buku', 'peserta.logbook.*'],
            ['peserta.magang.index', 'Magang', 'topi', 'peserta.magang.*'],
        ],
        'pembimbing' => [
            ['pembimbing.dashboard', 'Beranda', 'rumah', 'pembimbing.dashboard'],
            ['pembimbing.lowongan.index', 'Lowongan', 'koper', 'pembimbing.lowongan.*'],
            ['pembimbing.lamaran.index', 'Pelamar', 'berkas', 'pembimbing.lamaran.*'],
            ['pembimbing.magang.index', 'Magang', 'topi', 'pembimbing.magang.*'],
            ['pembimbing.perusahaan.edit', 'Perusahaan', 'gedung', ['pembimbing.perusahaan.*', 'pembimbing.aturan-absen.*', 'pembimbing.tim.*']],
        ],
        'admin' => [
            ['admin.dashboard', 'Beranda', 'rumah', 'admin.dashboard'],
            ['admin.perusahaan.index', 'Perusahaan', 'gedung', 'admin.perusahaan.*'],
            ['admin.pengguna.index', 'Pengguna', 'orang', 'admin.pengguna.*'],
            ['admin.ulasan.index', 'Ulasan', 'bintang', 'admin.ulasan.*'],
        ],
    };
@endphp

<x-layouts.dasar :judul="$judul">
    {{-- Laptop: menu di samping --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-60 flex-col border-r border-garis bg-white/70 p-4 lg:flex">
        <x-logo class="px-2 py-2" />

        <nav class="mt-6 grid gap-1" aria-label="Menu">
            @foreach ($menu as [$route, $label, $ikon, $pola])
                <a href="{{ route($route) }}" class="menu-samping" @if (request()->routeIs($pola)) aria-current="page" @endif>
                    <x-ikon :nama="$ikon" /> {{ $label }}
                </a>
            @endforeach
            @if ($user->isPeserta())
                <a href="{{ route('lowongan.index') }}" class="menu-samping"><x-ikon nama="cari" /> Cari lowongan</a>
            @endif
        </nav>

        <div class="mt-auto grid gap-1">
            <a href="{{ route('profil.edit') }}" class="menu-samping" @if (request()->routeIs('profil.*')) aria-current="page" @endif>
                <x-avatar :nama="$user->name" kecil />
                <span class="min-w-0"><span class="block truncate">{{ $user->name }}</span>
                <span class="block text-xs font-normal opacity-70">{{ $user->role->label() }}</span></span>
            </a>
            <form method="POST" action="{{ route('keluar') }}">
                @csrf
                <button class="menu-samping w-full"><x-ikon nama="keluar" /> Keluar</button>
            </form>
        </div>
    </aside>

    <div class="pb-28 lg:pb-12 lg:pl-60">
        {{-- HP: baris atas --}}
        <header class="kaca sticky top-0 z-20 flex h-14 items-center gap-2 px-4 lg:hidden">
            <x-logo />
            <a href="{{ route('profil.edit') }}" class="ml-auto rounded-full p-1" aria-label="Profil"><x-avatar :nama="$user->name" kecil /></a>
        </header>

        <main class="mx-auto max-w-5xl px-4 pt-4 sm:px-6 lg:px-10 lg:pt-10">
            @if ($kembali)
                <a href="{{ $kembali }}" class="-ml-1 mb-2 inline-flex min-h-11 items-center gap-0.5 font-medium text-biru"><x-ikon nama="kiri" /> Kembali</a>
            @endif

            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <h1 class="judul-besar">{{ $judul }}</h1>
                {{ $aksi ?? '' }}
            </div>

            {{ $slot }}
        </main>
    </div>

    {{-- HP: tab bar di bawah --}}
    <nav class="kaca fixed inset-x-0 bottom-0 z-30 flex border-t border-garis pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Menu">
        @foreach ($menu as [$route, $label, $ikon, $pola])
            <a href="{{ route($route) }}" class="menu-bawah" @if (request()->routeIs($pola)) aria-current="page" @endif>
                <x-ikon :nama="$ikon" class="size-6" /> {{ $label }}
            </a>
        @endforeach
    </nav>
</x-layouts.dasar>
