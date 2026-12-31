@php
    use App\Enums\Role;
    $akunSendiri = $pengguna->exists && $pengguna->is(auth()->user());
@endphp

<x-layouts.app :judul="$pengguna->exists ? 'Ubah akun' : 'Tambah akun'" :kembali="route('admin.pengguna.index')">
    <form method="POST" action="{{ $pengguna->exists ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}" class="kartu grid max-w-2xl gap-5 p-6 sm:grid-cols-2 sm:p-8">
        @csrf
        @if ($pengguna->exists) @method('PUT') @endif

        <x-input nama="name" label="Nama lengkap" :nilai="$pengguna->name" autocomplete="off" kelas="sm:col-span-2" />
        <x-input nama="email" label="Email" tipe="email" :nilai="$pengguna->email" autocomplete="off" />
        <x-input nama="no_hp" label="Nomor HP" tipe="tel" :nilai="$pengguna->no_hp" autocomplete="off" opsional />
        <x-input nama="password" :label="$pengguna->exists ? 'Password baru' : 'Password'" tipe="password" autocomplete="new-password" minlength="8" kelas="sm:col-span-2"
            :opsional="$pengguna->exists" :bantuan="$pengguna->exists ? 'Kosongkan kalau tidak ingin diganti. Password lama tidak bisa dilihat.' : 'Minimal 8 karakter.'" />

        @if ($akunSendiri)
            <p class="rounded-2xl bg-latar p-4 text-redup sm:col-span-2">Ini akunmu sendiri. Role dan statusnya hanya bisa diubah admin lain.</p>
        @else
            <fieldset class="sm:col-span-2">
                <legend class="mb-1.5 text-sm font-medium">Role</legend>
                <div class="tab w-full">
                    @foreach (Role::cases() as $role)
                        <label class="flex-1"><input type="radio" name="role" value="{{ $role->value }}" class="sr-only" @checked(old('role', $pengguna->role->value) === $role->value)> {{ $role->label() }}</label>
                    @endforeach
                </div>
                @error('role') <p class="mt-1.5 text-sm font-medium text-merah">{{ $message }}</p> @enderror
            </fieldset>
            <div class="border-t border-garis pt-5 sm:col-span-2">
                <x-saklar nama="is_aktif" label="Akun aktif" bantuan="Kalau dimatikan, orangnya tidak bisa masuk." :nilai="$pengguna->is_aktif" />
            </div>
        @endif

        <button class="tombol tombol-utama tombol-besar sm:col-span-2 sm:justify-self-start">Simpan</button>
    </form>

    @if ($pengguna->exists && ! $akunSendiri)
        <form method="POST" action="{{ route('admin.pengguna.destroy', $pengguna) }}" class="mt-4" data-yakin="Hapus akun {{ $pengguna->name }} beserta pendaftarannya? Tidak bisa dikembalikan.">
            @csrf @method('DELETE')
            <button class="tombol tombol-merah"><x-ikon nama="sampah" /> Hapus akun</button>
        </form>
    @endif
</x-layouts.app>
