@php use App\Enums\Role; @endphp

<x-layouts.app judul="Pengguna">
    <x-slot:aksi><a href="{{ route('admin.pengguna.create', array_filter(['role' => $role?->value])) }}" class="tombol tombol-utama"><x-ikon nama="tambah" /> Tambah akun</a></x-slot:aksi>

    <div class="mb-5 flex flex-wrap items-center gap-3">
        <x-tab :opsi="[[route('admin.pengguna.index'), 'Semua', $role === null], ...collect(Role::cases())->map(fn ($r) => [route('admin.pengguna.index', ['role' => $r->value]), $r->label(), $role === $r])]" />
        <form class="min-w-52 flex-1 lg:max-w-80" role="search">
            @if ($role) <input type="hidden" name="role" value="{{ $role->value }}"> @endif
            <input type="search" name="cari" value="{{ $cari }}" class="isian" placeholder="Cari nama atau email" aria-label="Cari pengguna">
        </form>
    </div>

    @if ($pengguna->isEmpty())
        <x-kosong ikon="orang" judul="Tidak ditemukan">Coba kata pencarian lain.</x-kosong>
    @else
        <div class="daftar">
            @foreach ($pengguna as $orang)
                <a href="{{ route('admin.pengguna.edit', $orang) }}" class="baris">
                    <x-avatar :nama="$orang->name" class="size-11" />
                    <span class="min-w-0 flex-1"><span class="block truncate font-medium">{{ $orang->name }}</span><span class="block truncate text-sm text-redup">{{ $orang->email }}</span></span>
                    @unless ($orang->is_aktif) <x-lencana warna="merah">Nonaktif</x-lencana> @endunless
                    <x-lencana warna="biru">{{ $orang->role->label() }}</x-lencana>
                    <x-ikon nama="kanan" class="size-4 text-garis-tua" />
                </a>
            @endforeach
        </div>
        {{ $pengguna->links() }}
    @endif
</x-layouts.app>
