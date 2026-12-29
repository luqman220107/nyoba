<?php
$judul = 'Tentang';
require 'partials/header.php';

$material = [
    'Jati'     => 'Kuat dan tahan lama karena punya minyak alami. Harganya paling tinggi.',
    'Trembesi' => 'Seratnya lebar dan kontras, enak dilihat untuk daun meja.',
    'Mahoni'   => 'Seratnya halus dan mudah diwarnai. Cocok untuk dalam ruangan.',
    'Mindi'    => 'Ringan dan lebih murah, tapi perlu dijauhkan dari lembap.',
];

$kirim = [
    'Jawa Tengah dan DIY' => '2 sampai 4 hari',
    'Jawa lainnya'        => '3 sampai 7 hari',
    'Luar Jawa'           => '7 sampai 21 hari (kargo)',
];

$anggota = [
    ['nama' => 'Farah Aisha',         'peran' => 'Layout, Home, Tentang & Styling CSS'],
    ['nama' => 'Lisani La Ramli',     'peran' => 'Katalog, Rating Bayesian & Keranjang'],
    ['nama' => 'Nazwa Avilia Ardita', 'peran' => 'Custom Order, Google Sheets & GitHub'],
];
?>

<div class="container pembuka">
  <div class="row align-items-center gy-5 gx-lg-5">
    <div class="col-lg-6">
      <p class="teks-kecil">Tentang kami</p>
      <h1>LiftherKriya</h1>
      <p>Di LiftherKriya, kami fokus membangun website furnitur kayu yang fungsional, nyaman, dan memiliki estetika modern dengan sentuhan handmade. Setiap produk dirancang untuk menemani keseharian kamu, sekaligus memperlihatkan nilai keindahan kayu sebagai material alami.</p>
    </div>
    <div class="col-lg-6">
      <img src="<?= e(gambar('hero-teras')) ?>" class="img-fluid rounded-4 border" alt="Kursi dan meja di teras">
    </div>
  </div>
</div>

<section class="container bagian">
  <h2>Cara kami bekerja</h2>
  <div class="row g-4">
    <?php foreach ([
        'Pilih kayu'     => 'Kayu dipilih sesuai pesanan dan dikeringkan dulu.',
        'Rakit dan ukir' => 'Dikerjakan pengrajin di workshop.',
        'Finishing'      => 'Diamplas, lalu diberi lapisan sesuai pilihan.',
        'Cek dan kirim'  => 'Diperiksa, dibungkus, baru dikirim.',
    ] as $nama => $isi): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="kotak h-100">
          <h3 class="h5"><?= e($nama) ?></h3>
          <p class="mb-0 teks-lembut"><?= e($isi) ?></p>
        </div>
      </div>
    <?php endforeach ?>
  </div>
</section>

<section class="container bagian">
  <h2>Material</h2>
  <div class="table-responsive">
    <table class="table tabel-responsif-teks">
      <?php foreach ($material as $nama => $isi): ?>
        <tr><th style="width:180px"><?= e($nama) ?></th><td><?= e($isi) ?></td></tr>
      <?php endforeach ?>
    </table>
  </div>
</section>

<section class="container bagian" id="kirim">
  <h2>Pengiriman</h2>
  <div class="table-responsive">
    <table class="table tabel-responsif-teks">
      <tr><th>Tujuan</th><th>Perkiraan setelah produksi</th></tr>
      <?php foreach ($kirim as $area => $lama): ?>
        <tr><td><?= e($area) ?></td><td><?= e($lama) ?></td></tr>
      <?php endforeach ?>
    </table>
  </div>
  <p class="small teks-lembut">Masih perkiraan. Ongkir dikonfirmasi sesuai ukuran barang dan alamat.</p>
</section>

<section class="container bagian">
  <h2>Tim Kelompok 3 (Responsi 2 Praktikum SIM)</h2>
  <div class="row g-3">
    <?php foreach ($anggota as $a): ?>
      <div class="col-md-4">
        <div class="kotak h-100">
          <h3 class="h5 mb-1"><?= e($a['nama']) ?></h3>
          <p class="small teks-lembut mb-0"><?= e($a['peran']) ?></p>
        </div>
      </div>
    <?php endforeach ?>
  </div>
</section>

<?php require 'partials/footer.php'; ?>
