@php $role = old('role', request('role') === 'pembimbing' ? 'pembimbing' : 'peserta'); @endphp

<x-layouts.publik judul="Daftar">
    <div class="mx-auto max-w-md px-4 pt-10 sm:pt-16">
        <h1 class="judul-besar text-center">Buat akun</h1>
        <form method="POST" action="{{ route('daftar') }}" class="kartu mt-7 grid gap-5 p-6 sm:p-8">
            @csrf
            <fieldset>
                <legend class="mb-1.5 text-sm font-medium">Saya mendaftar sebagai</legend>
                <div class="tab w-full">
                    <label class="flex-1"><input type="radio" name="role" value="peserta" class="sr-only" @checked($role === 'peserta')> Peserta magang</label>
                    <label class="flex-1"><input type="radio" name="role" value="pembimbing" class="sr-only" @checked($role === 'pembimbing')> Perusahaan</label>
                </div>
                @error('role') <p class="mt-1.5 text-sm font-medium text-merah">{{ $message }}</p> @enderror
            </fieldset>
            <x-input nama="name" label="Nama lengkap" autocomplete="name" />
            <x-input nama="email" label="Email" tipe="email" autocomplete="email" />
            <x-input nama="password" label="Password" tipe="password" bantuan="Minimal 8 karakter." autocomplete="new-password" minlength="8" />
            <x-input nama="password_confirmation" label="Ulangi password" tipe="password" autocomplete="new-password" />
            <button class="tombol tombol-utama tombol-besar">Buat akun</button>
        </form>
        <p class="mt-6 text-center">Sudah punya akun? <a href="{{ route('masuk') }}" class="font-semibold text-biru">Masuk</a></p>
    </div>
</x-layouts.publik>
