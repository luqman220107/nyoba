<?php
// Lapisan komunikasi data ke Google Sheets (Apps Script) dengan fallback mode demo JSON.

function panggil_sheets(array $payload): ?array {
    if (!function_exists('curl_init')) {
        return null;
    }
    $payload['token'] = APPS_SCRIPT_TOKEN;
    $ch = curl_init(APPS_SCRIPT_URL);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false, // kompatibel dengan hosting PHP gratis (InfinityFree)
        CURLOPT_TIMEOUT        => 30,
    ]);
    $hasil = curl_exec($ch);
    $kodeStatus = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_errno($ch);
    curl_close($ch);

    if ($curlError !== 0 || $kodeStatus >= 400 || !$hasil) {
        return null;
    }

    $json = json_decode((string)$hasil, true);
    return (is_array($json) && !empty($json['ok'])) ? $json : null;
}

function file_data(string $tabel): string {
    return __DIR__ . "/../data/$tabel.json";
}

function kode_sekuensial_lokal(array $data, string $prefix): string {
    $periode = date('Ym');
    $awalan = $prefix . '-' . $periode . '-';
    $maxUrut = 0;

    foreach ($data as $baris) {
        $kode = strtoupper(trim((string)($baris['kode'] ?? '')));
        if (str_starts_with($kode, $awalan)) {
            $angka = (int)substr($kode, strlen($awalan));
            if ($angka > $maxUrut) {
                $maxUrut = $angka;
            }
        }
    }

    return $awalan . str_pad((string)($maxUrut + 1), 3, '0', STR_PAD_LEFT);
}

/**
 * Menyimpan satu baris data ke tabel ('pesanan', 'custom', 'ulasan').
 * Mengembalikan ['ok' => bool, 'kode' => string].
 */
function simpan_baris(string $tabel, array $baris, ?array $berkas = null, string $prefixKode = ''): array {
    if (!mode_demo()) {
        $res = panggil_sheets([
            'action' => 'append',
            'table'  => $tabel,
            'row'    => $baris,
            'file'   => $berkas,
        ]);
        if ($res !== null) {
            $cacheFile = __DIR__ . "/../data/cache/$tabel.json";
            if (is_file($cacheFile)) {
                @unlink($cacheFile);
            }
            return [
                'ok'   => true,
                'kode' => (string)($res['kode'] ?? ($baris['kode'] ?? '')),
            ];
        }
        return ['ok' => false, 'kode' => ''];
    }

    $dir = __DIR__ . '/../data';
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        return ['ok' => false, 'kode' => ''];
    }

    $fp = fopen(file_data($tabel), 'c+');
    if (!$fp) {
        return ['ok' => false, 'kode' => ''];
    }

    flock($fp, LOCK_EX);
    $isi = stream_get_contents($fp);
    $data = $isi ? (json_decode($isi, true) ?: []) : [];

    if ($prefixKode !== '') {
        $baris['kode'] = kode_sekuensial_lokal($data, $prefixKode);
    }
    $data[] = $baris;

    ftruncate($fp, 0);
    rewind($fp);
    $ok = fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    flock($fp, LOCK_UN);
    fclose($fp);

    return [
        'ok'   => $ok,
        'kode' => (string)($baris['kode'] ?? ''),
    ];
}

// Wrapper kompatibilitas sederhana bila dipanggil tanpa butuh kode balik.
function simpan(string $tabel, array $baris, ?array $berkas = null): bool {
    return simpan_baris($tabel, $baris, $berkas)['ok'];
}

// $segar = true mengabaikan cache 60 detik (dipakai pada halaman Lacak Pesanan & Ulasan).
function ambil(string $tabel, bool $segar = false): array {
    if (mode_demo()) {
        $f = file_data($tabel);
        return is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
    }

    $cache = __DIR__ . "/../data/cache/$tabel.json";
    if (!$segar && is_file($cache) && (time() - filemtime($cache) < 60)) {
        return json_decode((string)file_get_contents($cache), true) ?: [];
    }

    $res = panggil_sheets(['action' => 'list', 'table' => $tabel]);
    if ($res === null) {
        return is_file($cache) ? (json_decode((string)file_get_contents($cache), true) ?: []) : [];
    }

    $alias = [
        'Kode' => 'kode', 'Tanggal' => 'tanggal', 'Nama' => 'nama',
        'WhatsApp' => 'wa', 'Wa' => 'wa', 'WA' => 'wa', 'wa' => 'wa',
        'Alamat' => 'alamat', 'Item' => 'item', 'Jumlah' => 'jumlah', 'Subtotal' => 'subtotal',
        'Metode Pembayaran' => 'metode_pembayaran', 'Metode_pembayaran' => 'metode_pembayaran',
        'metode_pembayaran' => 'metode_pembayaran',
        'Status' => 'status', 'Jenis' => 'jenis', 'Panjang' => 'panjang', 'Lebar' => 'lebar',
        'Tinggi' => 'tinggi', 'Kayu' => 'kayu', 'Finishing' => 'finishing', 'Catatan' => 'catatan',
        'Estimasi_min' => 'estimasi_min', 'Estimasi Min' => 'estimasi_min',
        'Estimasi_max' => 'estimasi_max', 'Estimasi Max' => 'estimasi_max',
        'Referensi' => 'referensi',
        'Produk_id' => 'produk_id', 'Produk ID' => 'produk_id', 'ProdukID' => 'produk_id', 'produk_id' => 'produk_id',
        'Rating' => 'rating', 'Komentar' => 'komentar',
        'Approved' => 'status', 'approved' => 'status', 'status' => 'status',
    ];

    $baris = array_map(function (array $row) use ($alias): array {
        $normal = [];
        foreach ($row as $kunci => $nilai) {
            $k = trim((string)$kunci);
            $normal[$alias[$k] ?? $k] = $nilai;
        }
        return $normal;
    }, $res['rows']);

    $cacheDir = dirname($cache);
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0775, true);
    }
    @file_put_contents($cache, json_encode($baris, JSON_UNESCAPED_UNICODE), LOCK_EX);
    return $baris;
}
