@php use App\Enums\Role; @endphp

<x-layouts.app judul="Pengguna">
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
        <ul class="daftar">
            @foreach ($pengguna as $orang)
                <li class="baris flex-wrap">
                    <x-avatar :nama="$orang->name" class="size-11" />
                    <span class="min-w-48 flex-1"><span class="block font-medium">{{ $orang->name }}</span><span class="block text-sm text-redup">{{ $orang->email }}@if ($orang->perusahaan), {{ $orang->perusahaan->nama }}@endif</span></span>
                    <x-lencana warna="biru">{{ $orang->role->label() }}</x-lencana>
                    @unless ($orang->isAdmin())
                        <form method="POST" action="{{ route('admin.pengguna.update', $orang) }}">
                            @csrf @method('PUT')
                            <button class="tombol {{ $orang->is_aktif ? 'tombol-polos' : 'tombol-lembut' }}">{{ $orang->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                    @endunless
                </li>
            @endforeach
        </ul>
        {{ $pengguna->links() }}
    @endif
</x-layouts.app>
