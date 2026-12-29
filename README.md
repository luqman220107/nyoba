# LiftherKriya — Responsi 2 Praktikum SIM

Website katalog dan custom order furnitur kayu berbasis **HTML5, PHP 8+, CSS3, JavaScript**, dan **Bootstrap 5.3.3**, terintegrasi dengan **Google Sheets (Apps Script)** dan siap dikelola melalui **GitHub**.

**Kelompok 3 — Universitas Islam Indonesia (FMIPA)**
- Farah Aisha
- Lisani La Ramli
- Nazwa Avilia Ardita

## Fitur Utama
- **9 Halaman PHP Responsif:** `index.php`, `catalog.php` (75 produk + filter + rating Bayesian), `product.php`, `cart.php` (Transfer/QRIS + validasi & potong stok), `custom-order.php` (kalkulator harga real-time + upload referensi JPG/PNG/PDF ≤ 2 MB), `lacak.php` (WA/kode + timeline 5 tahap), `statistik.php` (median, simpangan baku, grafik rating, Top 10 Bayesian), `admin-stok.php` (password hash + CSRF), dan `about.php`.
- **Integrasi Google Sheets + Drive (`apps-script/Code.gs`):** Safe Migration (tidak menimpa data/header), `LockService`, `SpreadsheetApp.flush()`, `getDisplayValues()`, pemetaan kolom berbasis indeks (`COL`), serta kode sekuensial otomatis `ORD-YYYYMM-XXX` / `CST-YYYYMM-XXX`.
- **Mode Demo Otomatis:** Berjalan langsung memakai penyimpanan JSON di `data/` sebelum Google Sheets disambungkan.
- **Keamanan GitHub:** File rahasia `includes/config.local.php` masuk `.gitignore`. Lihat panduan lengkap di [PANDUAN.md](PANDUAN.md).
