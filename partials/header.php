<?php
require_once __DIR__ . '/../includes/functions.php';
$halaman = basename($_SERVER['SCRIPT_NAME']);
$menu = [
    'index.php'        => 'Home',
    'catalog.php'      => 'Katalog',
    'custom-order.php' => 'Custom Order',
    'lacak.php'        => 'Lacak Pesanan',
    'about.php'        => 'Tentang',
    'cart.php'         => 'Keranjang',
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'Home') ?> | <?= e(NAMA_TOKO) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="assets/css/style.css?v=14" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light menu-atas sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php"><span class="brand-lifther">Lifther</span><span class="brand-kriya">Kriya</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav mx-auto align-items-lg-center">
        <?php foreach ($menu as $file => $nama): ?>
          <li class="nav-item">
            <a class="nav-link <?= $halaman === $file ? 'active' : '' ?>" href="<?= e($file) ?>">
              <?php if ($file === 'cart.php'): ?>
                <span class="visually-hidden"><?= e($nama) ?></span>
                <span class="keranjang-menu">
                  <svg class="ikon-keranjang" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 3h2l2.4 11.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 1.9-1.4L21 7H7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="10" cy="19" r="1.5" fill="currentColor"/>
                    <circle cx="18" cy="19" r="1.5" fill="currentColor"/>
                  </svg>
                  <span class="badge rounded-pill" id="jumlah-keranjang">0</span>
                </span>
              <?php else: ?>
                <?= e($nama) ?>
              <?php endif ?>
            </a>
          </li>
        <?php endforeach ?>
      </ul>
      <form action="catalog.php" class="kotak-cari mt-2 mt-lg-0" role="search">
        <input type="search" name="cari" class="form-control" placeholder="Cari furniture..." aria-label="Cari furniture">
      </form>
    </div>
  </div>
</nav>

<?php if (mode_demo()): ?>
  <div class="pita-demo">Mode demo: data belum tersambung ke Google Sheets (tersimpan lokal di folder <code>data/</code>).</div>
<?php endif ?>
<main>
