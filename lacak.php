<?php
require_once 'includes/functions.php';

$hasil = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = strtoupper(trim(input('kode', 30)));
    $wa = normalisasi_wa(input('wa', 20));
    $pakaiKode = isset($_POST['pakai_kode']);

    if (!csrf_ok()) {
        $error = 'Sesi kedaluwarsa, muat ulang halaman.';
    } elseif (!$pakaiKode && $wa !== '') {
        foreach (ambil('pesanan', true) as $baris) {
            $waBaris = normalisasi_wa((string)($baris['wa'] ?? ''));
            if ($waBaris !== '' && $waBaris === $wa) {
                $hasil[] = $baris + ['tipe_pesanan' => 'Katalog'];
            }
        }
        foreach (ambil('custom', true) as $baris) {
            $waBaris = normalisasi_wa((string)($baris['wa'] ?? ''));
            if ($waBaris !== '' && $waBaris === $wa) {
                $hasil[] = $baris + ['tipe_pesanan' => 'Custom'];
            }
        }
        usort($hasil, fn($a, $b) => strcmp((string)($b['tanggal'] ?? ''), (string)($a['tanggal'] ?? '')));
        if (!$hasil) {
            $error = 'Pesanan tidak ditemukan untuk nomor WhatsApp tersebut.';
        }
    } elseif ($kode !== '') {
        $tabel = str_starts_with($kode, 'CST') ? 'custom' : 'pesanan';
        foreach (ambil($tabel, true) as $baris) {
            if (strtoupper(trim((string)($baris['kode'] ?? ''))) === $kode) {
                $hasil[] = $baris + ['tipe_pesanan' => $tabel === 'custom' ? 'Custom' : 'Katalog'];
                break;
            }
        }
        if (!$hasil) {
            $error = 'Pesanan tidak ditemukan. Periksa kembali kode pesanan.';
        }
    } else {
        $error = 'Masukkan nomor WhatsApp atau kode pesanan.';
    }
}

$tahap = ['Diterima', 'Diproses', 'Finishing', 'Dikirim', 'Selesai'];
$judul = 'Lacak Pesanan';
require 'partials/header.php';
?>
<div class="container py-4" style="max-width:740px">
  <h1>Lacak Pesanan</h1>
  <form method="post" class="kotak row g-3" data-lock-submit>
    <?= csrf_field() ?>
    <div class="col-md-7">
      <label class="form-label" for="wa">Nomor WhatsApp</label>
      <input class="form-control" id="wa" name="wa" inputmode="tel" placeholder="08xxxxxxxxxx" value="<?= e(input('wa', 20)) ?>">
    </div>
    <div class="col-md-5 d-flex align-items-end">
      <button type="submit" class="btn btn-jati w-100">Cari Pesanan</button>
    </div>
    <div class="col-12">
      <hr class="my-1">
      <small class="teks-lembut">Atau lacak dengan kode pesanan:</small>
    </div>
    <div class="col-md-7">
      <label class="visually-hidden" for="kode">Kode pesanan</label>
      <input class="form-control" id="kode" name="kode" placeholder="ORD-202612-001" value="<?= e(input('kode', 30)) ?>">
    </div>
    <div class="col-md-5 d-flex align-items-end">
      <button type="submit" class="btn btn-garis w-100" name="pakai_kode" value="1">Lacak dengan Kode</button>
    </div>
  </form>

  <?php if ($error): ?>
    <div class="alert alert-warning mt-3"><?= e($error) ?></div>
  <?php endif ?>

  <?php foreach ($hasil as $pesanan): $posisi = array_search($pesanan['status'] ?? '', $tahap, true); ?>
    <div class="kotak mt-3">
      <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-2">
        <h2 class="h5 mb-0"><?= e((string)($pesanan['kode'] ?? '-')) ?></h2>
        <span class="badge text-bg-secondary"><?= e((string)$pesanan['tipe_pesanan']) ?></span>
      </div>
      <p class="mb-1">Nama pembeli: <strong><?= e((string)($pesanan['nama'] ?? '-')) ?></strong></p>
      <p class="mb-1">Tanggal: <strong><?= e((string)($pesanan['tanggal'] ?? '-')) ?></strong></p>
      <?php if (($pesanan['tipe_pesanan'] ?? '') === 'Katalog'): ?>
        <p class="mb-1">Pesanan: <?= e((string)($pesanan['item'] ?? '-')) ?></p>
        <p class="mb-1">Subtotal: <strong><?= rupiah((float)($pesanan['subtotal'] ?? 0)) ?></strong></p>
        <p class="mb-1">Metode pembayaran: <strong><?= e((string)($pesanan['metode_pembayaran'] ?? '-')) ?></strong></p>
      <?php else: ?>
        <p class="mb-1">Jenis: <?= e((string)($pesanan['jenis'] ?? '-')) ?></p>
        <p class="mb-1">Ukuran: <?= e((string)($pesanan['panjang'] ?? '-')) ?> &times; <?= e((string)($pesanan['lebar'] ?? '-')) ?> &times; <?= e((string)($pesanan['tinggi'] ?? '-')) ?> cm</p>
        <p class="mb-1">Material: <?= e((string)($pesanan['kayu'] ?? '-')) ?> (<?= e((string)($pesanan['finishing'] ?? '-')) ?>)</p>
      <?php endif ?>
      <p class="mb-3">Status: <strong><?= e((string)($pesanan['status'] ?? '-')) ?></strong></p>
      <ol class="tahap">
        <?php foreach ($tahap as $i => $t): ?>
          <li class="<?= $posisi !== false && $i <= $posisi ? 'lewat' : '' ?>"><?= e($t) ?></li>
        <?php endforeach ?>
      </ol>
    </div>
  <?php endforeach ?>
</div>
<?php require 'partials/footer.php'; ?>
