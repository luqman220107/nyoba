<?php
// Pengaturan umum aplikasi LiftherKriya.
// Kredensial rahasia (URL Apps Script, token, password admin hash) disimpan di config.local.php
// agar TIDAK ikut ter-upload ke GitHub.
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

defined('APPS_SCRIPT_URL') || define('APPS_SCRIPT_URL', '');       // kosong = mode demo (simpan ke folder data/)
defined('APPS_SCRIPT_TOKEN') || define('APPS_SCRIPT_TOKEN', '');
defined('ADMIN_PASSWORD_HASH') || define('ADMIN_PASSWORD_HASH', '');

define('NAMA_TOKO', 'LiftherKriya');
define('NOMOR_WA', ''); // format 62812xxxx; kosong = tombol WA mengambang disembunyikan
define('WA_DISPLAY', '082223419252');
define('WA_LINK', '6282223419252');
define('EMAIL_TOKO', 'liftherkriya@gmail.com');

date_default_timezone_set('Asia/Jakarta');
