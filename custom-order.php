<?php
require_once 'includes/functions.php';

$m = require 'includes/estimasi.php';
$error = '';
$sukses = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = input('nama', 60);
    $wa = input('wa', 20);
    $jenis = input('jenis', 30);
    $kayu = input('kayu', 30);
    $fin = input('finishing', 30);
    $p = (int)input('panjang', 4);
    $l = (int)input('lebar', 4);
    $t = (int)input('tinggi', 4);
    $berkas = null;
    $f = $_FILES['referensi'] ?? null;

    if (!$_POST) {
        $error = 'Ukuran file terlalu besar.';
    } elseif (!csrf_ok()) {
        $error = 'Sesi kedaluwarsa, muat ulang halaman.';
    } elseif ($nama === '' || !wa_valid($wa)) {
        $error = 'Isi nama dan nomor WhatsApp yang benar (08...).';
    } elseif (!isset($m['jenis'][$jenis], $m['kayu'][$kayu], $m['finishing'][$fin])) {
        $error = 'Pilih jenis, kayu, dan finishing.';
    } elseif (min($p, $l, $t) < 20 || max($p, $l, $t) > 400) {
        $error = 'Ukuran harus antara 20 dan 400 cm.';
    } elseif ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        $izin = [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'application/pdf' => 'pdf',
        ];
        $mime = ($f['error'] === UPLOAD_ERR_OK && is_uploaded_file($f['tmp_name']))
            ? (string)mime_content_type($f['tmp_name'])
            : '';
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024 || !isset($izin[$mime])) {
            $error = 'Referensi harus JPG, PNG, atau PDF maksimal 2 MB.';
        } else {
            $berkas = ['ext' => $izin[$mime], 'mime' => $mime, 'tmp' => $f['tmp_name']];
        }
    }

    if (!$error) {
        [$bp, $bl, $bt, $dasar] = $m['jenis'][$jenis];
        $harga = $dasar * pow(($p * $l * $t) / ($bp * $bl * $bt), $m['pangkat']) * $m['kayu'][$kayu] * $m['finishing'][$fin];
        $hargaFinal = (int)round($harga, -4);
        $ref = '';
        $kirim = null;

        if ($berkas && !mode_demo()) {
            $kirim = [
                'name' => 'referensi.' . $berkas['ext'],
                'ext'  => $berkas['ext'],
                'mime' => $berkas['mime'],
                'data' => base64_encode((string)file_get_contents($berkas['tmp'])),
            ];
        }

        $baris = [
            'kode'         => '',
            'tanggal'      => date('Y-m-d H:i:s'),
            'nama'         => $nama,
            'wa'           => $wa,
            'jenis'        => $jenis,
            'panjang'      => $p,
            'lebar'        => $l,
            'tinggi'       => $t,
            'kayu'         => $kayu,
            'finishing'    => $fin,
            'catatan'      => input('catatan', 500),
            'estimasi_min' => $hargaFinal,
            'estimasi_max' => $hargaFinal,
            'referensi'    => $ref,
            'status'       => 'Diterima',
        ];

        $hasil = simpan_baris('custom', $baris, $kirim, 'CST');
        if ($hasil['ok']) {
            if ($berkas && mode_demo()) {
                $dirUpload = __DIR__ . '/data/uploads';
                if (!is_dir($dirUpload)) {
                    @mkdir($dirUpload, 0775, true);
                }
                $namaFile = $hasil['kode'] . '.' . $berkas['ext'];
                @move_uploaded_file($berkas['tmp'], $dirUpload . '/' . $namaFile);
            }
            $sukses = ['kode' => $hasil['kode'], 'harga' => $hargaFinal];
        } else {
            $error = 'Gagal mengirim permintaan. Coba lagi.';
        }
    }
}

$judul = 'Custom Order';
require 'partials/header.php';
?>
<div class="container py-4">
  <?php if ($sukses): ?>
    <div class="kotak text-center">
      <h1>Permintaan custom diterima</h1>
      <p class="mb-2">Simpan kode berikut untuk melacak pesanan:</p>
      <div class="kode-pesanan">
        <span class="kode" id="kode-pesanan"><?= e($sukses['kode']) ?></span>
        <button type="button" class="btn btn-garis btn-sm" data-salin="kode-pesanan">Salin Kode</button>
      </div>
      <p>Estimasi harga <strong><?= rupiah($sukses['harga']) ?></strong>. Ongkir belum termasuk.</p>
      <a class="btn btn-jati" href="lacak.php">Lacak Pesanan</a>
    </div>
  <?php else: ?>
    <h1>Custom Order</h1>
    <p class="teks-lembut">Isi ukuran dan bahan, estimasi harga langsung muncul otomatis.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif ?>

    <form method="post" enctype="multipart/form-data" class="row g-4" id="form-custom" data-model="<?= e(json_encode($m)) ?>" data-lock-submit>
      <?= csrf_field() ?>
      <div class="col-lg-8">
        <div class="kotak row g-3">
          <div class="col-md-6">
            <label class="form-label" for="nama">Nama</label>
            <input class="form-control" id="nama" name="nama" maxlength="60" value="<?= e(input('nama', 60)) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="wa">No. WhatsApp</label>
            <input class="form-control" id="wa" name="wa" inputmode="tel" placeholder="08xxxxxxxxxx" value="<?= e(input('wa', 20)) ?>" required>
          </div>

          <?php foreach (['jenis' => 'Jenis furniture', 'kayu' => 'Bahan kayu', 'finishing' => 'Finishing'] as $k => $label): ?>
            <div class="col-md-4">
              <label class="form-label" for="<?= e($k) ?>"><?= e($label) ?></label>
              <select class="form-select" id="<?= e($k) ?>" name="<?= e($k) ?>" required>
                <?php foreach (array_keys($m[$k]) as $o): ?>
                  <option<?= input($k, 30) === $o ? ' selected' : '' ?>><?= e($o) ?></option>
                <?php endforeach ?>
              </select>
            </div>
          <?php endforeach ?>

          <?php foreach (['panjang' => 60, 'lebar' => 60, 'tinggi' => 90] as $k => $awal): ?>
            <div class="col-4">
              <label class="form-label" for="<?= e($k) ?>"><?= e(ucfirst($k)) ?> (cm)</label>
              <input type="number" class="form-control" id="<?= e($k) ?>" name="<?= e($k) ?>" min="20" max="400" value="<?= e(input($k, 4) ?: $awal) ?>" required>
            </div>
          <?php endforeach ?>

          <div class="col-12">
            <label class="form-label" for="catatan">Catatan</label>
            <textarea class="form-control" id="catatan" name="catatan" rows="3" maxlength="500"><?= e(input('catatan', 500)) ?></textarea>
          </div>
          <div class="col-12">
            <label class="form-label" for="referensi">Upload referensi (JPG/PNG/PDF, maks 2 MB)</label>
            <input type="file" class="form-control" id="referensi" name="referensi" accept=".jpg,.jpeg,.png,.pdf">
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="kotak kotak-estimasi">
          <h2 class="h5">Estimasi Harga</h2>
          <p class="harga fs-4 mb-1" id="estimasi">-</p>
          <p class="small teks-lembut">Dihitung dari volume, jenis kayu, dan finishing. Belum termasuk ongkir.</p>
          <button type="submit" class="btn btn-jati w-100">Kirim Permintaan</button>
        </div>
      </div>
    </form>
  <?php endif ?>
</div>
<?php require 'partials/footer.php'; ?>
