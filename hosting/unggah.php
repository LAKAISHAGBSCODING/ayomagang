<?php

/*
 * Mengirim isi folder htdocs ke hosting lewat FTP terenkripsi, hanya file yang berubah.
 *
 * Dipakai dua cara:
 * - GitHub Actions: AYO_ROOT diisi. Catatan file yang sudah terkirim diambil dari server,
 *   dan .env di server tidak pernah disentuh.
 * - Laptop: dijalankan lewat UNGGAH.bat. Catatannya ada di terkirim.txt.
 *
 * Password dibaca dari environment dan tidak pernah disimpan ke file.
 */
const PARALEL = 2;

/** Letak catatan di server. Tidak bisa dibuka dari web karena berada di luar folder public. */
const CATATAN_SERVER = 'storage/app/terkirim.txt';

function berhenti(string $pesan): never
{
    echo "\n{$pesan}\n";
    exit(1);
}

// Salin semua pesan ke log.txt (kecuali angka progres), untuk mencari penyebab kalau gagal.
ob_start(function (string $pesan): string {
    if ($pesan !== '' && $pesan[0] !== "\r") {
        file_put_contents(__DIR__.DIRECTORY_SEPARATOR.'log.txt', $pesan, FILE_APPEND);
    }

    return $pesan;
}, 1);

echo date('Y-m-d H:i:s').' PHP '.PHP_VERSION.', curl '.(function_exists('curl_version') ? curl_version()['version'].' '.curl_version()['ssl_version'] : 'TIDAK ADA')."\n";

$server = getenv('AYO_FTP') ?: 'ftpupload.net';
$user = getenv('AYO_USER');
$pass = getenv('AYO_PASS');
$dbHost = getenv('AYO_DB_HOST');
$otomatis = (bool) getenv('AYO_ROOT');
$akar = getenv('AYO_ROOT') ?: __DIR__.DIRECTORY_SEPARATOR.'htdocs';
$catatan = $otomatis ? tempnam(sys_get_temp_dir(), 'ayo') : __DIR__.DIRECTORY_SEPARATOR.'terkirim.txt';

if (! $user || ! $pass || (! $dbHost && ! $otomatis)) {
    berhenti('Data belum lengkap. Jalankan lewat UNGGAH.bat.');
}

if ($otomatis) {
    ambilCatatan();
}

// terkirim.txt berisi "nama file|sidik jari isi". File yang isinya tidak berubah dilewati.
$sudah = [];
foreach (is_file($catatan) ? file($catatan, FILE_IGNORE_NEW_LINES) : [] as $baris) {
    [$nama, $sidik] = explode('|', $baris) + [1 => ''];
    $sudah[$nama] = $sidik;
}

// File yang dulu dikirim tetapi sekarang tidak ada lagi. Isi storage tidak pernah dihapus.
$hapus = [];

// berubah.txt membatasi pemeriksaan ke file yang berubah saja, supaya tidak membaca ribuan file.
$daftar = __DIR__.DIRECTORY_SEPARATOR.'berubah.txt';
$semua = is_file($daftar) ? file($daftar, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

if ($semua === []) {
    echo "Memeriksa semua file, bisa beberapa menit ...\n";
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($akar, FilesystemIterator::SKIP_DOTS)) as $file) {
        $semua[] = str_replace('\\', '/', substr($file->getPathname(), strlen($akar) + 1));
    }
}

if ($otomatis) {
    $ada = array_flip($semua);
    $hapus = array_filter(array_keys($sudah), fn ($jalur) => ! isset($ada[$jalur])
        && $sudah[$jalur] !== 'dihapus' && ! str_starts_with($jalur, 'storage/'));
} elseif (is_file(__DIR__.DIRECTORY_SEPARATOR.'hapus.txt')) {
    $hapus = array_filter(file(__DIR__.DIRECTORY_SEPARATOR.'hapus.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES),
        fn ($jalur) => ($sudah[$jalur] ?? '') !== 'dihapus');
}

$antrean = [];
foreach ($semua as $jalur) {
    // .env dan .htaccess dikirim paling akhir, setelah semua kode lengkap.
    if (! in_array($jalur, ['.env', '.htaccess']) && ($sudah[$jalur] ?? '') !== md5_file($akar.DIRECTORY_SEPARATOR.$jalur)) {
        $antrean[] = $jalur;
    }
}
sort($antrean);

function isiFile(string $jalur): string
{
    global $akar, $pass, $dbHost, $catatan;

    if ($jalur === CATATAN_SERVER) {
        return file_get_contents($catatan);
    }

    $isi = file_get_contents($akar.DIRECTORY_SEPARATOR.$jalur);

    if ($jalur === '.env') {
        $aman = '"'.addcslashes($pass, '\\"$').'"';
        $isi = str_replace(['GANTI-MYSQL-HOSTNAME', 'GANTI-MYSQL-PASSWORD'], [$dbHost, $aman], $isi);
    }

    return $isi;
}

/** Ukuran file di server menurut jawaban perintah SIZE. */
$ukuranServer = [];

/** File dianggap terkirim hanya kalau ukurannya di server sama persis. */
function utuh(CurlHandle $ch, string $jalur): bool
{
    global $ukuranServer;
    [$harusnya, $nyatanya] = $ukuranServer[spl_object_id($ch)];

    // Hosting mengubah ukuran gambar setelah diterima, jadi cukup pastikan filenya ada isinya.
    if ($nyatanya > 0 && preg_match('/\.(png|jpe?g|gif|webp)$/i', $jalur)) {
        return true;
    }

    return $nyatanya === null || $nyatanya === $harusnya;
}

function siapkan(CurlHandle $ch, string $jalur): string
{
    global $ukuranServer;
    $isi = isiFile($jalur);
    $aliran = fopen('php://temp', 'r+');
    fwrite($aliran, $isi);
    rewind($aliran);

    $id = spl_object_id($ch);
    $ukuranServer[$id] = [strlen($isi), null];

    curl_setopt_array($ch, [
        CURLOPT_FTP_CREATE_MISSING_DIRS => CURLFTP_CREATE_DIR_RETRY,
        CURLOPT_UPLOAD => true,
        CURLOPT_INFILE => $aliran,
        CURLOPT_INFILESIZE => strlen($isi),
        CURLOPT_POSTQUOTE => ["*SIZE /htdocs/{$jalur}"],
        CURLOPT_HEADERFUNCTION => function ($ch, string $baris) use ($id): int {
            if (preg_match('/^213 (\d+)\s*$/', $baris, $cocok)) {
                $GLOBALS['ukuranServer'][$id][1] = (int) $cocok[1];
            }

            return strlen($baris);
        },
    ] + sambungan($jalur));

    return md5($isi);
}

/** Pengaturan sambungan yang sama untuk semua perintah FTP. */
function sambungan(string $jalur): array
{
    global $server, $user, $pass;
    $ca = getenv('AYO_CA');

    return [
        CURLOPT_URL => "ftp://{$server}/htdocs/".implode('/', array_map('rawurlencode', explode('/', $jalur))),
        CURLOPT_USERNAME => $user,
        CURLOPT_PASSWORD => $pass,
        CURLOPT_USE_SSL => CURLUSESSL_ALL, // wajib terenkripsi
        // Server InfinityFree hanya mendukung IPv4 dan mode PASV.
        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
        CURLOPT_FTP_USE_EPSV => false,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 30,
        CURLOPT_TIMEOUT => 180,
    ] + ($ca ? [CURLOPT_CAINFO => $ca] : [CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA]);
}

/** Ambil catatan dari server, supaya tahu file mana yang sudah terkirim. */
function ambilCatatan(): void
{
    global $catatan;
    $sebab = '';

    foreach ([0, 15, 45, 90] as $jeda) {
        sleep($jeda);
        $ch = curl_init();
        curl_setopt_array($ch, sambungan(CATATAN_SERVER));
        $isi = curl_exec($ch);

        if (curl_errno($ch) === 0 && substr_count((string) $isi, "\n") > 100) {
            file_put_contents($catatan, $isi);

            return;
        }

        $sebab = curl_error($ch) ?: 'isinya kosong';

        if (curl_errno($ch) === 67) {
            berhenti('GAGAL: username atau password FTP ditolak.');
        }
    }

    // Tanpa catatan, ribuan file akan dikirim ulang. Lebih aman berhenti.
    berhenti("GAGAL: catatan di server tidak terbaca ({$sebab}). Jalankan UNGGAH.bat sekali dari laptop.");
}

/** Hapus file lama di server. Yang memang sudah tidak ada dilewati. */
function hapusDiServer(array $daftar): void
{
    global $log;

    foreach (array_chunk($daftar, 50) as $bagian) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => preg_replace('#[^/]*$#', '', sambungan('x')[CURLOPT_URL]),
            CURLOPT_NOBODY => true,
            CURLOPT_QUOTE => array_map(fn ($jalur) => "*DELE /htdocs/{$jalur}", $bagian),
        ] + sambungan('x'));
        curl_exec($ch);

        if (curl_errno($ch) !== 0) {
            echo "\nFile lama belum terhapus: ".curl_error($ch)."\n";

            return;
        }

        foreach ($bagian as $jalur) {
            fwrite($log, "{$jalur}|dihapus\n");
        }
    }
}

/** Kirim satu file, dicoba beberapa kali dengan jeda yang makin panjang. */
function kirimSatu(string $jalur): void
{
    foreach ([0, 10, 30, 60, 90] as $jeda) {
        if ($jeda > 0) {
            echo "\n{$jalur}: {$sebab}. Mencoba lagi dalam {$jeda} detik ...\n";
            sleep($jeda);
        }

        $ch = curl_init();
        siapkan($ch, $jalur);
        curl_exec($ch);
        $no = curl_errno($ch);

        if ($no === 0 && utuh($ch, $jalur)) {
            return;
        }

        if ($no === 67) {
            berhenti("GAGAL: password ditolak. Pakai password AKUN HOSTING, bukan password login InfinityFree.");
        }

        $sebab = $no ? curl_error($ch) : 'tidak terkirim utuh';
    }

    berhenti("GAGAL: {$jalur}, {$sebab}.\nTunggu 10 menit, lalu jalankan UNGGAH.bat lagi.");
}

$total = count($antrean);
$selesai = 0;
$log = fopen($catatan, 'a');
echo "Menghubungi {$server} ...\n";
kirimSatu('artisan');
echo "Tersambung. {$total} file akan dikirim. Biarkan jendela ini terbuka.\n";

/** Kirim antrean sampai habis, atau sampai sambungannya gagal 5 kali berturut-turut. */
function kirimAntrean(array $antrean): array
{
    global $selesai, $total, $log;
    $multi = curl_multi_init();
    $aktif = [];
    $sisa = [];
    $beruntun = 0;
    $sebab = '';

    $mulai = function (CurlHandle $ch) use (&$antrean, &$aktif, $multi): void {
        $jalur = array_shift($antrean);
        $aktif[spl_object_id($ch)] = [$ch, $jalur, siapkan($ch, $jalur)];
        curl_multi_add_handle($multi, $ch);
    };

    for ($i = 0; $i < PARALEL && $antrean; $i++) {
        $mulai(curl_init());
    }

    while ($aktif) {
        curl_multi_exec($multi, $berjalan);
        curl_multi_select($multi, 1);

        while ($info = curl_multi_info_read($multi)) {
            [$ch, $jalur, $sidik] = $aktif[spl_object_id($info['handle'])];
            $pesan = curl_error($ch) ?: curl_strerror($info['result']);
            curl_multi_remove_handle($multi, $ch);
            unset($aktif[spl_object_id($ch)]);

            if ($info['result'] === CURLE_OK && utuh($ch, $jalur)) {
                fwrite($log, "{$jalur}|{$sidik}\n");
                $selesai++;
                $beruntun = 0;
            } else {
                $sisa[] = $jalur;
                $beruntun++;
                $sebab = $info['result'] === CURLE_OK ? "{$jalur} tidak utuh" : $pesan;
            }

            printf("\r%d dari %d file (%d%%)   ", $selesai, $total, $selesai / max(1, $total) * 100);

            if ($antrean && $beruntun < 5) {
                $mulai($ch);
            }
        }
    }

    return [[...$sisa, ...$antrean], $sebab];
}

// Server kadang memutus sambungan. Tunggu sebentar, lalu lanjutkan dari sisanya.
for ($putaran = 1; $antrean && $putaran <= 12; $putaran++) {
    if ($putaran > 1) {
        $jeda = min(90, 15 * ($putaran - 1));
        echo "\nTerputus ({$sebab}). Sisa ".count($antrean)." file, menyambung lagi dalam {$jeda} detik. Jangan ditutup.\n";
        sleep($jeda);
    }

    [$antrean, $sebab] = kirimAntrean($antrean);
}

fflush($log);

if ($antrean) {
    kirimSatu(CATATAN_SERVER); // supaya yang sudah terkirim tidak diulang
    berhenti(count($antrean)." file belum terkirim ({$sebab}). Tunggu 10 menit, lalu jalankan lagi.");
}

if ($hapus) {
    echo "\nMenghapus ".count($hapus)." file lama ...\n";
    hapusDiServer(array_values($hapus));
    fflush($log);
}

if (! $otomatis) {
    kirimSatu('.env');
}

kirimSatu('.htaccess');
kirimSatu(CATATAN_SERVER);
echo "\n\nSELESAI. Semua file sudah terkirim.\n";
