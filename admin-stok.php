<?php
require_once 'includes/functions.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$loginError = '';
$aksi = (string)($_POST['aksi'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $aksi === 'logout') {
    if (csrf_ok()) {
        unset($_SESSION['admin_login']);
        session_regenerate_id(true);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $aksi === 'login') {
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (!csrf_ok()) {
        $loginError = 'Sesi kedaluwarsa, muat ulang halaman.';
    } elseif (ADMIN_PASSWORD_HASH === '') {
        $loginError = 'ADMIN_PASSWORD_HASH belum diatur di includes/config.local.php.';
    } elseif (!password_verify($password, ADMIN_PASSWORD_HASH)) {
        $loginError = 'Password admin salah.';
    } else {
        session_regenerate_id(true);
        $_SESSION['admin_login'] = true;
    }
}

$isAdmin = !empty($_SESSION['admin_login']);
if (!$isAdmin) {
    $judul = 'Login Admin';
    require 'partials/header.php';
?>
<div class="container py-5">
  <div class="kotak mx-auto" style="max-width:420px">
    <h1 class="h4 mb-3">Login Admin</h1>
    <?php if ($loginError): ?><div class="alert alert-danger"><?= e($loginError) ?></div><?php endif ?>
    <form method="post" data-lock-submit>
      <?= csrf_field() ?>
      <input type="hidden" name="aksi" value="login">
      <div class="mb-3">
        <label class="form-label" for="password-admin">Password</label>
        <input type="password" class="form-control" id="password-admin" name="password" required autofocus>
      </div>
      <button type="submit" class="btn btn-jati w-100">Masuk</button>
    </form>
  </div>
</div>
<?php
    require 'partials/footer.php';
    exit;
}

$produk = produk_semua();
$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($aksi, ['simpan', 'reset'], true)) {
    if (!csrf_ok()) {
        $error = 'Form stok sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } else {
        $stokBaru = [];
        if ($aksi === 'reset') {
            foreach ($produk as $id => $p) {
                $stokBaru[$id] = 50;
            }
            $pesan = 'Semua stok berhasil dikembalikan ke 50.';
        } else {
            foreach ($produk as $id => $p) {
                $nilai = max(0, min(9999, (int)($_POST['stok'][$id] ?? 0)));
                $stokBaru[$id] = $nilai;
            }
            $pesan = 'Perubahan stok berhasil disimpan.';
        }

        $dir = __DIR__ . '/data';
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            $error = 'Folder data tidak dapat dibuat.';
        } else {
            $fp = fopen($dir . '/stok.json', 'c');
            if (!$fp) {
                $error = 'File stok tidak dapat dibuka.';
            } else {
                flock($fp, LOCK_EX);
                ftruncate($fp, 0);
                rewind($fp);
                if (fwrite($fp, json_encode($stokBaru, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) === false) {
                    $error = 'Perubahan stok gagal disimpan.';
                } else {
                    clearstatcache();
                }
                flock($fp, LOCK_UN);
                fclose($fp);
            }
        }

        if (!$error) {
            foreach ($produk as $id => &$p) {
                $p['stok'] = $stokBaru[$id] ?? 0;
            }
            unset($p);
        }
    }
}

$judul = 'Kelola Stok';
require 'partials/header.php';
?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center gap-3 mb-3 flex-wrap">
    <h1 class="mb-0">Kelola Stok Produk</h1>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="aksi" value="logout">
      <button type="submit" class="btn btn-garis">Keluar</button>
    </form>
  </div>

  <?php if ($pesan): ?><div class="alert alert-success"><?= e($pesan) ?></div><?php endif ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif ?>

  <form method="post" class="kotak" id="form-stok">
    <?= csrf_field() ?>
    <input type="hidden" name="aksi" id="aksi-stok" value="simpan">
    <div class="table-responsive">
      <table class="table align-middle tabel-responsif-teks mb-3">
        <thead>
          <tr>
            <th>Produk</th>
            <th>Kategori</th>
            <th style="width:160px">Stok tersedia</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($produk as $id => $p): ?>
            <tr>
              <td><?= e($p['nama']) ?></td>
              <td><?= e($p['kategori']) ?></td>
              <td>
                <input type="number" class="form-control" name="stok[<?= e($id) ?>]" min="0" max="9999" value="<?= (int)$p['stok'] ?>" required>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <button type="submit" class="btn btn-jati">Simpan Stok</button>
      <button type="button" class="btn btn-garis" id="btn-reset-stok">Reset Semua ke 50</button>
    </div>
  </form>
</div>
<?php require 'partials/footer.php'; ?>
