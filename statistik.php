<?php
$judul = 'Statistik Toko';
require 'partials/header.php';

// Hanya angka agregat publik, tanpa menampilkan data pribadi pembeli.
$pesanan = ambil('pesanan');
$custom = ambil('custom');
$ulasan = ulasan_semua();
$produk = produk_semua();

$nilai = array_map('floatval', array_column($pesanan, 'subtotal'));
$rating = array_map('intval', array_column($ulasan, 'rating'));
$n = count($rating);
$sebaran = array_count_values($rating);
$jenis = array_count_values(array_filter(array_column($custom, 'jenis')));

$peringkat = [];
foreach ($produk as $id => $p) {
    $peringkat[] = ['nama' => $p['nama']] + rating_produk($id);
}
usort($peringkat, fn($a, $b) => $b['bayes'] <=> $a['bayes']);
$peringkat = array_slice($peringkat, 0, 10);

$kartu = [
    'Pesanan katalog'        => count($pesanan),
    'Pesanan custom'         => count($custom),
    'Rata-rata nilai pesanan' => $nilai ? rupiah(array_sum($nilai) / count($nilai)) : '-',
    'Median nilai pesanan'   => $nilai ? rupiah(median($nilai)) : '-',
    'Simpangan baku pesanan' => count($nilai) > 1 ? rupiah(simpangan_baku($nilai)) : '-',
    'Rata-rata rating'       => $n ? number_format(array_sum($rating) / $n, 2) . " (n=$n)" : '-',
];
?>
<div class="container py-4">
  <h1>Statistik Toko</h1>
  <?php if (mode_demo()): ?>
    <p class="alert alert-info">Mode demo aktif: ulasan pada statistik ini mencakup data contoh.</p>
  <?php endif ?>

  <div class="row g-3 mb-4">
    <?php foreach ($kartu as $label => $v): ?>
      <div class="col-6 col-md-4">
        <div class="kotak h-100">
          <small class="teks-lembut"><?= e($label) ?></small>
          <div class="harga fs-4 mt-1"><?= e($v) ?></div>
        </div>
      </div>
    <?php endforeach ?>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="kotak h-100">
        <h2 class="h5">Sebaran Rating</h2>
        <?php for ($i = 5; $i >= 1; $i--): $f = $sebaran[$i] ?? 0; $pct = $n ? round($f / $n * 100) : 0; ?>
          <div class="baris-grafik">
            <span><?= $i ?> &#9733;</span>
            <div class="batang"><i style="width:<?= $pct ?>%"></i></div>
            <span><?= $f ?></span>
          </div>
        <?php endfor ?>
      </div>
    </div>

    <div class="col-md-6">
      <div class="kotak h-100">
        <h2 class="h5">Minat Custom per Jenis</h2>
        <?php if ($jenis): $maksJenis = max($jenis); foreach ($jenis as $j => $f): ?>
          <div class="baris-grafik lebar">
            <span><?= e($j) ?></span>
            <div class="batang"><i style="width:<?= round($f / $maksJenis * 100) ?>%"></i></div>
            <span><?= $f ?></span>
          </div>
        <?php endforeach; else: ?>
          <p class="teks-lembut mb-0">Belum ada pesanan custom.</p>
        <?php endif ?>
      </div>
    </div>

    <div class="col-12">
      <div class="kotak">
        <h2 class="h5">10 Produk Teratas (Skor Bayesian)</h2>
        <div class="table-responsive">
          <table class="table tabel-responsif-teks mb-0">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Ulasan (v)</th>
                <th>Rata-rata (R)</th>
                <th>Skor Bayesian</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($peringkat as $x): ?>
                <tr>
                  <td><?= e($x['nama']) ?></td>
                  <td><?= (int)$x['jumlah'] ?></td>
                  <td><?= $x['jumlah'] ? number_format($x['rata'], 2) : '-' ?></td>
                  <td><strong><?= number_format($x['bayes'], 2) ?></strong></td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require 'partials/footer.php'; ?>
