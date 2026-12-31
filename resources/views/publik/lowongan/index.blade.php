<x-layouts.publik judul="Lowongan magang">
    <div class="wadah pt-8">
        <h1 class="judul-besar">Lowongan magang</h1>

        <form class="mt-5 grid gap-3" role="search">
            <div class="grid gap-3 md:grid-cols-[1fr_13rem_13rem_auto]">
                <input name="cari" type="search" value="{{ $filter['cari'] ?? '' }}" placeholder="Posisi atau bidang" aria-label="Cari" class="isian">
                <select name="bidang" aria-label="Bidang" class="isian" data-langsung>
                    <option value="">Semua bidang</option>
                    @foreach ($daftarBidang as $bidang) <option @selected(($filter['bidang'] ?? '') === $bidang)>{{ $bidang }}</option> @endforeach
                </select>
                <select name="sistem_kerja" aria-label="Sistem kerja" class="isian" data-langsung>
                    <option value="">Semua sistem kerja</option>
                    @foreach (App\Enums\SistemKerja::cases() as $sistem) <option value="{{ $sistem->value }}" @selected(($filter['sistem_kerja'] ?? '') === $sistem->value)>{{ $sistem->label() }}</option> @endforeach
                </select>
                <button class="tombol tombol-utama tombol-besar">Cari</button>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach (['dibayar' => 'Dibayar', 'kampus' => 'Bisa untuk KP', 'kelompok' => 'Bisa berkelompok'] as $nama => $label)
                    <label class="tombol tombol-abu cursor-pointer has-checked:bg-biru has-checked:text-white has-focus-visible:outline-3 has-focus-visible:outline-biru/45">
                        <input type="checkbox" name="{{ $nama }}" value="1" class="sr-only" data-langsung @checked($filter[$nama] ?? false)> {{ $label }}
                    </label>
                @endforeach
                @if (array_filter($filter)) <a href="{{ route('lowongan.index') }}" class="tombol tombol-polos">Hapus saringan</a> @endif
            </div>
        </form>

        <p class="mb-4 mt-8 text-redup">{{ $lowongan->total() }} lowongan</p>

        @if ($lowongan->isEmpty())
            <x-kosong ikon="cari" judul="Tidak ada yang cocok">Coba kata lain atau kurangi saringannya.</x-kosong>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($lowongan as $item) <x-kartu-lowongan :lowongan="$item" /> @endforeach
            </div>
            {{ $lowongan->links() }}
        @endif
    </div>
</x-layouts.publik>
