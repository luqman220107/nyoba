<?php
$judul = 'Katalog';
require 'partials/header.php';

$produk = produk_semua();
$q = fn(string $k) => is_string($_GET[$k] ?? null) ? mb_substr(trim($_GET[$k]), 0, 50) : '';
$pilihRuang = $q('ruang');
$pilihKategori = $q('kategori');
$cari = $q('cari');

$kategori = [];
foreach ($produk as $p) {
    $kategori[$p['kategori']] = $p['ruang'];
}

$rentang = [
    '0-999999999'       => 'Semua harga',
    '0-1000000'         => 'Sampai Rp1 juta',
    '1000001-3000000'   => 'Rp1 juta – 3 juta',
    '3000001-7000000'   => 'Rp3 juta – 7 juta',
    '7000001-999999999' => 'Di atas Rp7 juta',
];
?>
<div class="container py-4">
  <h1>Katalog Produk</h1>

  <form class="kotak row g-3 mb-3" id="filter" onsubmit="event.preventDefault();">
    <div class="col-md-4">
      <label class="form-label" for="f-cari">Cari</label>
      <input type="search" class="form-control" id="f-cari" placeholder="mis. meja jati" value="<?= e($cari) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label" for="f-ruang">Ruangan</label>
      <select class="form-select" id="f-ruang">
        <option value="">Semua ruangan</option>
        <?php foreach (array_unique(array_column($produk, 'ruang')) as $r): ?>
          <option<?= $r === $pilihRuang ? ' selected' : '' ?>><?= e($r) ?></option>
        <?php endforeach ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="f-kategori">Kategori</label>
      <select class="form-select" id="f-kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($kategori as $k => $r): ?>
          <option data-ruang="<?= e($r) ?>"<?= $k === $pilihKategori ? ' selected' : '' ?>><?= e($k) ?></option>
        <?php endforeach ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="f-harga">Harga</label>
      <select class="form-select" id="f-harga">
        <?php foreach ($rentang as $v => $teks): ?>
          <option value="<?= e($v) ?>"><?= e($teks) ?></option>
        <?php endforeach ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="f-urut">Urutkan</label>
      <select class="form-select" id="f-urut">
        <option value="bayes">Rekomendasi</option>
        <option value="murah">Harga termurah</option>
        <option value="mahal">Harga termahal</option>
      </select>
    </div>
    <div class="col-md-4 d-flex align-items-end">
      <button type="button" class="btn btn-garis w-100" id="f-reset">Reset filter</button>
    </div>
  </form>

  <p class="teks-lembut" id="info-hasil" aria-live="polite"></p>

  <div class="row g-4" id="daftar">
    <?php foreach ($produk as $id => $p): $r = rating_produk($id); ?>
      <div class="col-sm-6 col-lg-3 item"
           data-nama="<?= e(mb_strtolower($p['nama'] . ' ' . $p['kayu'] . ' ' . $p['kategori'])) ?>"
           data-ruang="<?= e($p['ruang']) ?>"
           data-kategori="<?= e($p['kategori']) ?>"
           data-harga="<?= (int)$p['harga'] ?>"
           data-bayes="<?= e($r['bayes']) ?>">
        <?= kartu_produk($id, $p) ?>
      </div>
    <?php endforeach ?>
  </div>

  <div class="d-flex justify-content-center align-items-center gap-2 mt-4">
    <label class="form-label mb-0" for="jumlah-tampil">Tampilkan</label>
    <select class="form-select w-auto" id="jumlah-tampil">
      <option value="5">5</option>
      <option value="10" selected>10</option>
      <option value="50">50</option>
      <option value="100">100</option>
    </select>
  </div>

  <p id="kosong" class="text-center py-5 teks-lembut" hidden>Tidak ada produk yang cocok. Coba longgarkan filter.</p>
</div>
<?php require 'partials/footer.php'; ?>
