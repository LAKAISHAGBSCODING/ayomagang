<x-layouts.app judul="Profil">
    <div class="grid items-start gap-5 lg:grid-cols-[1.5fr_1fr]">
        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="kartu grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
            @csrf @method('PUT')
            <x-input nama="name" label="Nama lengkap" :nilai="$user->name" autocomplete="name" kelas="sm:col-span-2" />
            <x-input nama="email" label="Email" tipe="email" :nilai="$user->email" autocomplete="email" />
            <x-input nama="no_hp" label="Nomor HP" tipe="tel" :nilai="$user->no_hp" autocomplete="tel" opsional />

            @if ($user->isPeserta())
                <x-input nama="kampus" label="Kampus atau sekolah" :nilai="$user->profil?->kampus" opsional />
                <x-input nama="jurusan" label="Jurusan" :nilai="$user->profil?->jurusan" opsional />
                <x-input nama="nim" label="NIM / NPM / NIS" :nilai="$user->profil?->nim" opsional kelas="sm:col-span-2" />
                <x-area nama="tentang" label="Tentang kamu" :nilai="$user->profil?->tentang" opsional kelas="sm:col-span-2" bantuan="Keahlian, proyek, atau hal yang ingin dipelajari." />
                <x-input nama="cv" label="CV" tipe="file" accept="application/pdf" opsional kelas="sm:col-span-2" bantuan="PDF, paling besar 2 MB. Wajib ada sebelum melamar." />
                @if ($user->punyaCv())
                    <p class="flex items-center gap-2 sm:col-span-2"><x-lencana warna="hijau">CV sudah ada</x-lencana> <a href="{{ route('berkas.cv', $user) }}" target="_blank" class="tombol tombol-polos">Buka CV</a></p>
                @endif
            @endif

            <button class="tombol tombol-utama tombol-besar sm:col-span-2 sm:justify-self-start">Simpan profil</button>
        </form>

        <div class="grid gap-5">
            <form method="POST" action="{{ route('profil.password') }}" class="kartu grid gap-5 p-6 sm:p-8">
                @csrf @method('PUT')
                <h2 class="text-xl font-bold tracking-tight">Ganti password</h2>
                <x-input nama="password_lama" label="Password lama" tipe="password" autocomplete="current-password" />
                <x-input nama="password" label="Password baru" tipe="password" autocomplete="new-password" />
                <x-input nama="password_confirmation" label="Ulangi password baru" tipe="password" autocomplete="new-password" />
                <button class="tombol tombol-lembut">Ganti password</button>
            </form>
            <form method="POST" action="{{ route('keluar') }}" class="lg:hidden">
                @csrf
                <button class="tombol tombol-merah tombol-besar w-full"><x-ikon nama="keluar" /> Keluar</button>
            </form>
        </div>
    </div>
</x-layouts.app>
