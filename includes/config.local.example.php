<?php
// Salin file ini menjadi config.local.php lalu isi sesuai kredensial Anda.
// File config.local.php sudah masuk .gitignore sehingga tidak ikut ter-push ke GitHub.

define('APPS_SCRIPT_URL', 'https://script.google.com/macros/s/GANTI_ID_DEPLOY/exec');
define('APPS_SCRIPT_TOKEN', 'GANTI_DENGAN_TOKEN_ACAK_PANJANG');

// Buat hash password admin dengan perintah terminal:
// php -r "echo password_hash('PasswordKuatAnda', PASSWORD_DEFAULT) . PHP_EOL;"
define('ADMIN_PASSWORD_HASH', '');
