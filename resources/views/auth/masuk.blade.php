<x-layouts.publik judul="Masuk">
    <div class="mx-auto max-w-md px-4 pt-10 sm:pt-16">
        <h1 class="judul-besar text-center">Masuk</h1>
        <form method="POST" action="{{ route('masuk') }}" class="kartu mt-7 grid gap-5 p-6 sm:p-8">
            @csrf
            <x-input nama="email" label="Email" tipe="email" autocomplete="email" autofocus />
            <x-input nama="password" label="Password" tipe="password" autocomplete="current-password" />
            <x-saklar nama="ingat" label="Tetap masuk di perangkat ini" />
            <button class="tombol tombol-utama tombol-besar">Masuk</button>
        </form>
        <p class="mt-6 text-center">Belum punya akun? <a href="{{ route('daftar') }}" class="font-semibold text-biru">Daftar</a></p>
    </div>
</x-layouts.publik>
