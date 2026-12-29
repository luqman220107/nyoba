</main>

<footer class="kaki">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5">
        <p class="kaki-nama"><span class="brand-lifther">Lifther</span><span class="brand-kriya">Kriya</span></p>
        <p class="mb-2">Gedung Fakultas Matematika dan Ilmu Pengetahuan Alam Kampus Terpadu Universitas Islam Indonesia<br>Jl. Kaliurang km 14,5 Sleman Yogyakarta 55584 Indonesia</p>
        <div class="kontak-footer">
          <a href="https://wa.me/<?= e(WA_LINK) ?>" target="_blank" rel="noopener" aria-label="WhatsApp LiftherKriya">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.48 15.05L2 22l5.09-1.51A9.96 9.96 0 1 0 12.04 2Zm5.82 14.14c-.25.69-1.44 1.32-2 1.4-.52.08-1.18.11-1.9-.12-.44-.14-1-.32-1.72-.63-3.02-1.3-4.99-4.34-5.14-4.54-.15-.2-1.23-1.64-1.23-3.12 0-1.49.78-2.22 1.06-2.52.27-.3.6-.38.8-.38h.58c.19.01.44-.07.68.52.25.61.84 2.06.91 2.21.08.15.13.33.03.52-.1.2-.15.32-.3.49-.15.17-.32.38-.46.51-.15.15-.31.31-.13.61.18.29.79 1.3 1.7 2.11 1.17 1.04 2.15 1.36 2.45 1.51.31.15.49.13.67-.08.18-.2.77-.9.98-1.21.21-.31.41-.26.68-.15.29.1 1.82.86 2.13 1.02.31.16.52.23.6.36.07.13.07.75-.18 1.44Z"/></svg>
            <span><?= e(WA_DISPLAY) ?></span>
          </a>
          <a href="mailto:<?= e(EMAIL_TOKO) ?>" aria-label="Email LiftherKriya">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/></svg>
            <span><?= e(EMAIL_TOKO) ?></span>
          </a>
        </div>
      </div>
      <div class="col-6 col-md-3 ms-md-auto footer-kolom-kanan">
        <p class="fw-bold">Belanja</p>
        <a href="catalog.php">Katalog</a>
        <a href="custom-order.php">Custom Order</a>
        <a href="cart.php">Keranjang</a>
      </div>
      <div class="col-6 col-md-4 footer-kolom-kanan">
        <p class="fw-bold">Bantuan</p>
        <a href="lacak.php">Lacak Pesanan</a>
        <a href="statistik.php">Statistik Toko</a>
        <a href="admin-stok.php">Kelola Stok</a>
        <a href="about.php#kirim">Info Pengiriman</a>
      </div>
    </div>
    <div class="footer-hak-cipta mt-4 text-center">
      &copy; Hak Cipta <?= date('Y') ?> - Proyek Responsi 2 Praktikum SIM Kelompok 3 (Farah Aisha · Lisani La Ramli · Nazwa Avilia Ardita)
    </div>
  </div>
</footer>

<?php if (NOMOR_WA): ?>
  <a class="tombol-wa" href="https://wa.me/<?= e(NOMOR_WA) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
<?php endif ?>

<!-- Modal Konfirmasi Kustom (pengganti confirm() bawaan browser) -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="modalKonfirmasiJudul" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content modal-lifther">
      <div class="modal-header border-0 pb-0">
        <h2 class="modal-title h5 mb-0" id="modalKonfirmasiJudul">Konfirmasi</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body" id="modalKonfirmasiPesan">Apakah Anda yakin?</div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-jati" id="modalKonfirmasiYa">Ya, Lanjutkan</button>
      </div>
    </div>
  </div>
</div>

<!-- Wadah Toast Notifikasi Kustom (pengganti alert() bawaan browser) -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer" style="z-index: 1080;"></div>

<script>
window.PRODUK = <?= json_encode(
    array_map(
        fn($p) => [
            'nama'  => $p['nama'],
            'harga' => $p['harga'],
            'img'   => $p['img'],
            'po'    => $p['po'],
            'stok'  => $p['stok'],
        ],
        produk_semua()
    ),
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js?v=16"></script>
</body>
</html>
