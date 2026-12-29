# PRD — LiftherKriya (Responsi 2 Praktikum SIM)

> Dokumen ini disusun menggunakan standar **ZettBOT v4.2** berdasarkan ketentuan **PDF Responsi 2 Praktikum SIM (Universitas Islam Indonesia)** dan pemetaan fitur referensi **`liftherkriya.zip`**.

---

## ZONA ATAS: SPESIFIKASI KEBUTUHAN PRODUK (BLUEPRINT AWAL)

### 1. Nama Projek & Problem Statement
- **Nama Aplikasi:** **LiftherKriya** — Website Katalog & Custom Order Furnitur Kayu.
- **Identitas Kelompok:** Proyek Responsi 2 Praktikum SIM — **Kelompok 3** (Universitas Islam Indonesia, Fakultas MIPA, Kampus Terpadu).
  - Farah Aisha
  - Lisani La Ramli
  - Nazwa Avilia Ardita
  - Jadwal presentasi: Senin, 28 Desember 2026 (08.52–09.01, maks. 10 menit: 7 menit presentasi + 3 menit tanya jawab).
- **Problem Statement:** UMKM furnitur kayu membutuhkan platform web terpadu yang memungkinkan pembeli melihat katalog beserta stok & rating, melakukan pemesanan katalog (keranjang + pilihan Transfer/QRIS), memesan furnitur ukuran khusus (*custom order*) dengan kalkulator harga otomatis dan unggah sketsa referensi, melacak status pengerjaan secara mandiri, serta mencatat seluruh transaksi dan ulasan langsung ke **Google Spreadsheet** sementara kode sumber dikelola rapi di **GitHub**.

### 2. Peran Pengguna (User Roles)
| Peran | Hak Akses & Aktivitas Utama |
|---|---|
| **Pembeli / Pengunjung** | Menjelajahi beranda, memfilter/mencari katalog, melihat detail & ulasan produk, mengirim ulasan baru, mengelola keranjang, checkout (Transfer/QRIS), mengajukan custom order + upload referensi, melacak pesanan via WhatsApp atau kode pesanan, membaca info toko & statistik publik. |
| **Pemilik Toko / Admin** | Mengelola status pesanan & ulasan langsung di Google Sheets (`Diterima`, `Diproses`, `Finishing`, `Dikirim`, `Selesai`), serta mengelola stok produk melalui halaman `admin-stok.php` yang dilindungi password hash (`ADMIN_PASSWORD_HASH`). |

### 3. Arsitektur & Lingkungan Kerja
- **Tumpukan Teknologi:** **HTML5, PHP 8+, CSS3, JavaScript (Vanilla ES6+)** dengan **Bootstrap 5.3.3** (CDN) + Google Fonts (`Fraunces` & `Plus Jakarta Sans`).
- **Pendekatan Arsitektur:** **Modular PHP** (mengikuti struktur halaman terpisah di zip agar rapi dan mudah dibagi ke 3 anggota kelompok):
  - `partials/` — `header.php`, `footer.php` (layout navigasi & footer bersama).
  - `includes/` — `config.php`, `config.local.example.php`, `functions.php`, `produk.php`, `estimasi.php`.
  - `api/` — `sheets.php` (abstraksi baca/tulis Google Apps Script via cURL + fallback mode demo JSON + cache 60 detik).
  - `apps-script/` — `Code.gs` (Web App Google Apps Script dengan *Safe Migration*, `LockService`, `SpreadsheetApp.flush()`, `getDisplayValues()`, dan *index-based column mapping*).
  - `assets/` — `css/style.css`, `js/app.js`, `img/` (75 foto produk, 3 foto hero, `qris-demo.svg`).
  - `data/` — penyimpanan mode demo & `stok.json` (dilindungi `.htaccess` + `.gitignore` untuk file sensitif).
- **Koneksi Eksternal:**
  - **Google Spreadsheet + Google Drive** (via Google Apps Script Web App JSON API).
  - **GitHub** (repositori Git bersih **tanpa** menyalin `.git` lama dan **tanpa** meng-commit `includes/config.local.php`).
  - **Hosting PHP:** Siap di-deploy ke hosting PHP (mis. InfinityFree) atau dijalankan lokal melalui XAMPP (`/Applications/XAMPP/htdocs` / `C:\xampp\htdocs`).
- **Target Perangkat:** Responsif penuh **HP & PC** (mobile-friendly Bootstrap 5).

### 4. Alur Kerja Aplikasi (User Flow)
1. **Jelajah & Katalog:** Pengunjung membuka `index.php` → memilih ruangan atau produk unggulan → masuk ke `catalog.php` → mencari/memfilter berdasarkan ruangan, kategori, harga, dan urutan (Rekomendasi Bayesian, termurah, termahal) → membuka `product.php?id=...`.
2. **Keranjang & Checkout:** Pembeli klik **+ Keranjang** → tersimpan di `localStorage` → buka `cart.php` → atur qty (terbatas oleh stok) → isi nama, WhatsApp, alamat, pilih metode bayar (**Transfer Mandiri demo / QRIS demo**) → server memvalidasi CSRF, stok, dan menghitung ulang subtotal dari `includes/produk.php` → kode unik dibuat (`ORD-YYYYMM-XXX`) → data tersimpan ke sheet `pesanan` (atau JSON demo) → stok berkurang secara aman (`flock`) → tampil ringkasan, instruksi bayar, dan tombol salin kode (dengan Toast kustom).
3. **Custom Order:** Pembeli membuka `custom-order.php` → pilih jenis furnitur (otomatis mengisi ukuran standar), jenis kayu, finishing, dan dimensi → estimasi harga langsung muncul real-time → opsional unggah foto/PDF referensi (maks. 2 MB) → server memvalidasi file/MIME & menghitung ulang harga → kode unik (`CST-YYYYMM-XXX`) tersimpan ke sheet `custom` + file referensi di Google Drive (atau `data/uploads/` saat demo).
4. **Lacak Pesanan:** Pembeli membuka `lacak.php` → mencari berdasarkan **nomor WhatsApp** (menampilkan seluruh pesanan katalog & custom) atau **kode pesanan** → menampilkan timeline 5 tahap (`Diterima` → `Diproses` → `Finishing` → `Dikirim` → `Selesai`).
5. **Ulasan & Rating:** Di `product.php`, pembeli mengirim ulasan (dilindungi CSRF + honeypot anti-spam) → langsung tersimpan ke sheet `ulasan` berstatus `approved` → memperbarui rating rata-rata dan skor Bayesian di katalog & `statistik.php`.
6. **Statistik & Admin Stok:** `statistik.php` menampilkan metrik agregat tanpa data pribadi (jumlah pesanan, rata-rata, median, simpangan baku, grafik batang sebaran rating, minat custom, Top 10 Bayesian). `admin-stok.php` mengharuskan login password hash (dilindungi CSRF) untuk mengubah stok per produk atau reset ke 50 melalui modal konfirmasi kustom.

### 5. Desain Basis Data (Google Sheets & JSON Demo)
Nama tab sheet **tanpa karakter underscore (`_`)**:

1. **Tab `pesanan`** (10 kolom, indeks 0–9)
   | Indeks | Header | Tipe | Contoh Isi |
   |---|---|---|---|
   | 0 | `kode` | String | `ORD-202612-001` |
   | 1 | `tanggal` | String (`Asia/Jakarta`) | `2026-12-28 09:15:00` |
   | 2 | `nama` | String | `Budi Santoso` |
   | 3 | `wa` | String (prefix `'`) | `'081234567890` |
   | 4 | `alamat` | String | `Jl. Kaliurang km 14,5 Sleman` |
   | 5 | `item` | String | `Kursi Aksen Jati x2` |
   | 6 | `jumlah` | Number | `2` |
   | 7 | `subtotal` | Number | `3500000` |
   | 8 | `metode_pembayaran` | String | `QRIS` |
   | 9 | `status` | String | `Diterima` |

2. **Tab `custom`** (15 kolom, indeks 0–14)
   | Indeks | Header | Tipe | Contoh Isi |
   |---|---|---|---|
   | 0 | `kode` | String | `CST-202612-001` |
   | 1 | `tanggal` | String (`Asia/Jakarta`) | `2026-12-28 09:20:00` |
   | 2 | `nama` | String | `Siti Aminah` |
   | 3 | `wa` | String (prefix `'`) | `'082233445566` |
   | 4 | `jenis` | String | `Meja` |
   | 5 | `panjang` | Number (cm) | `150` |
   | 6 | `lebar` | Number (cm) | `80` |
   | 7 | `tinggi` | Number (cm) | `75` |
   | 8 | `kayu` | String | `Jati` |
   | 9 | `finishing` | String | `Natural` |
   | 10 | `catatan` | String | `Sudut meja dibulatkan` |
   | 11 | `estimasi_min` | Number | `2370000` |
   | 12 | `estimasi_max` | Number | `2370000` |
   | 13 | `referensi` | String (URL/nama file) | `https://drive.google.com/...` |
   | 14 | `status` | String | `Diterima` |

3. **Tab `ulasan`** (6 kolom, indeks 0–5)
   | Indeks | Header | Tipe | Contoh Isi |
   |---|---|---|---|
   | 0 | `tanggal` | String (`Asia/Jakarta`) | `2026-12-28 09:25:00` |
   | 1 | `produk_id` | String | `teak-accent-chair` |
   | 2 | `nama` | String | `Rina` |
   | 3 | `rating` | Number (1–5) | `5` |
   | 4 | `komentar` | String | `Kayunya kokoh dan finishing rapi.` |
   | 5 | `status` | String | `approved` |

4. **File lokal stok:** `data/stok.json` — key-value `{ "<produk_id>": <jumlah_stok_integer> }`, default awal `50` unit per produk.

### 6. Aturan Validasi & Logika Khusus
- **Keamanan:**
  - Token CSRF wajib divalidasi (`hash_equals`) pada seluruh form POST termasuk login/logout `admin-stok.php`.
  - Sanitasi output dengan `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`) untuk mencegah XSS.
  - Honeypot anti-spam (`website`) pada form ulasan.
  - Validasi nomor WhatsApp Indonesia (`/^(\+?62|0)8\d{7,12}$/`).
  - Validasi upload referensi custom order: ekstensi/MIME asli (`image/jpeg`, `image/png`, `application/pdf`), ukuran maksimal 2 MB.
  - Pencegahan *Spreadsheet Formula Injection*: awalan `'` untuk nomor WA dan string yang diawali `=`, `+`, `-`, `@`.
  - Kredensial (`APPS_SCRIPT_URL`, `APPS_SCRIPT_TOKEN`, `ADMIN_PASSWORD_HASH`) **hanya** di `includes/config.local.php` (masuk `.gitignore`). Tidak ada secret di-hardcode di kode atau repository.
- **Integritas Harga & Stok:**
  - Harga checkout & estimasi custom order **selalu dihitung ulang di server** (tidak percaya nilai dari browser).
  - Pengurangan stok memakai `flock(..., LOCK_EX)` dan pengecekan stok tersedia sebelum menyimpan.
- **Penomoran Kode Unik Sekuensial (`PREFIX-YYYYMM-XXX`):**
  - Di sisi Google Apps Script (`Code.gs`), saat menyimpan `pesanan` atau `custom`, kode dihitung otomatis secara aman di dalam `LockService` dengan memindai angka urut tertinggi (`MAX + 1`) pada periode `YYYYMM` berjalan (contoh: `ORD-202612-001`, `ORD-202612-002`).
  - Saat mode demo lokal, kode sekuensial dihitung dari file JSON lokal menggunakan `flock`.
- **Rumus Bisnis:**
  - **Skor Bayesian:** `(v * R + m * C) / (v + m)` dengan `m = 5`, `C` = rata-rata global ulasan.
  - **Estimasi Custom Order:** `harga_dasar * (volume / volume_dasar)^0.7 * faktor_kayu * faktor_finishing`, dibulatkan ke kelipatan Rp10.000.
  - **Statistik:** rata-rata, median, dan simpangan baku sampel (`n - 1`).
- **Safe Migration & Anti-Distorsi Data di `Code.gs`:**
  - Jika tab sudah ada, dilarang menghapus/menimpa baris header atau data pengguna; kolom baru ditambahkan di paling kanan.
  - Pembacaan memakai `getDisplayValues()` + konstanta pemetaan indeks (`COL`).
  - Penulisan diakhiri `SpreadsheetApp.flush()`.
- **Standar Frontend JS:**
  - Tanpa *nested template literals* (backtick bersarang) dan tanpa raw string di inline `onclick`.
  - Menggunakan **Modal & Toast kustom Bootstrap 5** (menggantikan `alert()`, `confirm()`, dan `prompt()` bawaan browser).
  - Proteksi *anti-button deadlock* (menonaktifkan tombol saat submit + memulihkan jika gagal).

### 7. Rencana Antarmuka (Halaman & Visual)
Mempertahankan **persis identitas visual LiftherKriya** dari zip dengan perapihan UX Bootstrap 5:
- **Palet Warna:** Gelap `#2b2420`, Cokelat `#8a5a36`, Abu `#6f6862`, Garis `#ebe6df`, Muda `#f7f4ef`, Emas `#c38d3c`, Hijau `#4f6b45`.
- **Tipografi:** `Fraunces` (judul & brand) + `Plus Jakarta Sans` (isi & UI).
- **9 Halaman PHP:**
  1. `index.php` — Hero carousel, kategori ruangan, produk unggulan, blok custom order 4 langkah, galeri inspirasi, keunggulan & catatan jujur, testimoni pembeli.
  2. `catalog.php` — Filter pencarian, ruangan, kategori (dinamis mengikuti ruang), rentang harga, urutan Bayesian/harga, batas tampil, grid responsif.
  3. `product.php` — Breadcrumb, foto detail, spesifikasi & stok, qty + keranjang, sebaran bintang, daftar & form ulasan, produk serupa.
  4. `cart.php` — Daftar item keranjang interaktif, modal konfirmasi kosongkan keranjang, ringkasan subtotal & estimasi PO, form checkout (Transfer/QRIS), tampilan sukses + tombol salin kode + instruksi bayar/QRIS.
  5. `custom-order.php` — Form ukuran/kayu/finishing/catatan/upload referensi + kartu estimasi harga sticky.
  6. `lacak.php` — Pencarian pesanan via nomor WA atau kode pesanan + timeline 5 tahap.
  7. `statistik.php` — Grid 2–3 kolom kartu metrik, grafik sebaran rating, grafik minat custom, tabel Top 10 produk Bayesian yang responsif.
  8. `admin-stok.php` — Login admin (dengan CSRF), tabel responsif stok 75 produk, tombol Simpan & modal konfirmasi Reset ke 50.
  9. `about.php` — Profil LiftherKriya (termasuk identitas Kelompok 3 UII), alur kerja 4 langkah, tabel material, estimasi pengiriman.
- **Komponen Tambahan:** `partials/header.php` (navbar sticky + scroll hijau + badge keranjang SVG + kotak cari), `partials/footer.php` (alamat FMIPA UII, kontak WA/email, tautan cepat, hak cipta Kelompok 3), Toast & Modal konfirmasi kustom di `footer.php`.

### 8. Kriteria Pengujian (Checklist Verifikasi)
- [ ] Seluruh 9 halaman PHP bebas syntax error (`php -l`) dan responsif di layar HP & PC.
- [ ] Navbar berubah menjadi hijau solid saat di-scroll, badge keranjang tersinkron antar tab via `localStorage`.
- [ ] Katalog (75 produk) dapat dicari, difilter per ruang/kategori/harga, dan diurutkan berdasarkan skor Bayesian & harga.
- [ ] Tambah ke keranjang, ubah qty (terbatas stok), kosongkan keranjang (memakai modal kustom, bukan `confirm()`), dan checkout (Transfer & QRIS) menghasilkan kode `ORD-YYYYMM-XXX` dan mengurangi `data/stok.json`.
- [ ] Custom order menampilkan estimasi harga real-time, memvalidasi upload JPG/PNG/PDF ≤ 2 MB, dan menghasilkan kode `CST-YYYYMM-XXX`.
- [ ] Lacak pesanan menemukan pesanan katalog maupun custom dengan nomor WA (`08...` / `628...`) maupun kode pesanan.
- [ ] Form ulasan menambah ulasan baru ke `ulasan`, memperbarui grafik rating produk dan halaman statistik.
- [ ] Halaman `admin-stok.php` memblokir akses tanpa login, menolak CSRF tidak valid, berhasil memperbarui stok & reset 50 via modal kustom.
- [ ] `apps-script/Code.gs` lolos tinjauan *Safe Migration*, `LockService`, `SpreadsheetApp.flush()`, `getDisplayValues()`, dan *index-based column mapping*.
- [ ] Repository Git lokal bersih (tanpa `.git` lama, tanpa `config.local.php`, `.gitignore` aktif) dan siap push ke GitHub.

---

## ZONA BAWAH: MASTER CONTEXT & LOGIKA SISTEM TERKINI (LIVING CONTEXT)

- **Status Proyek:** Selesai dibangun dan diverifikasi sintaks PHP (`php -l`). Siap diuji coba lokal & disambungkan ke Google Sheets serta GitHub.
- **Direktori Proyek Target:** `/Users/macbookair/.gemini/antigravity/scratch/responsi-sim-web/`
- **Aset Media Terpasang:** 75 foto produk (`assets/img/produk/*.jpg`), 3 foto hero (`assets/img/foto/hero-*.jpg`), dan `assets/img/qris-demo.svg` (tanpa `.git/` lama, `data/cache/*.json`, atau `includes/config.local.php`).
- **Skema Aktif:**
  - Tab Google Sheets tanpa underscore: `pesanan` (10 kolom), `custom` (15 kolom), `ulasan` (6 kolom).
  - Stok lokal: `data/stok.json` (default 50 unit per produk, diamankan `flock`).
  - Penomoran unik sekuensial: `ORD-YYYYMM-XXX` & `CST-YYYYMM-XXX` via `MAX + 1` di dalam `LockService` (Apps Script) atau `flock` (mode demo lokal).
- **Log Pembaruan Resmi:**
  - `2026-12-29` — Auto-provisioning `ZettBOT.md` dan penyusunan draf awal `prd.md`.
  - `2026-12-29` — Eksekusi penuh setelah persetujuan `OKE TERAPKAN`: 9 halaman PHP, `api/sheets.php`, `apps-script/Code.gs` (Safe Migration + `LockService` + `SpreadsheetApp.flush()` + `getDisplayValues()` + `COL` mapping), `assets/css/style.css`, `assets/js/app.js` (Modal & Toast kustom Bootstrap 5, anti-deadlock submit, tanpa nested template literals), `.htaccess`, `.gitignore`, `README.md`, `PANDUAN.md`, dan inisialisasi repo Git bersih.
