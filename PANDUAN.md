# Panduan LiftherKriya (Responsi 2 Praktikum SIM — Kelompok 3)

## 1. Jalankan di Laptop (XAMPP)
1. Pasang XAMPP (PHP 8.0 ke atas).
2. Salin folder projek ini ke dalam `htdocs`:
   - Windows: `C:\xampp\htdocs\liftherkriya`
   - macOS: `/Applications/XAMPP/htdocs/liftherkriya`
3. Start **Apache** di XAMPP, lalu buka `http://localhost/liftherkriya/`.
4. Pastikan ada koneksi internet karena **Bootstrap 5.3.3** dan Google Fonts dimuat dari CDN.

Sebelum Google Sheets disambungkan, website otomatis berjalan dalam **mode demo** (data disimpan lokal di folder `data/`). Pada macOS/Linux, pastikan folder `data/` dapat ditulis oleh Apache (`chmod -R 775 data`).

---

## 2. Sambungkan ke Google Sheets (Apps Script)
1. Buat **Google Sheets** baru.
2. Buka menu **Extensions > Apps Script**, hapus isi kode bawaan, lalu tempel seluruh isi file `apps-script/Code.gs`.
3. Disarankan menyimpan token di **Project Settings > Script Properties** dengan nama key `APPS_SCRIPT_TOKEN` dan nilai token acak panjang (atau ubah `FALLBACK_TOKEN` di baris atas `Code.gs`).
4. Pilih fungsi **`setup`**, klik **Run**, dan setujui izin akses Sheets & Drive. Tiga tab otomatis dibuat (tanpa menghapus data yang sudah ada): `pesanan`, `custom`, `ulasan`.
5. Klik **Deploy > New deployment > Web app**:
   - **Execute as:** `Me`
   - **Who has access:** `Anyone`
   - Salin URL yang berakhiran `/exec`.
6. Salin `includes/config.local.example.php` menjadi `includes/config.local.php`, lalu isi:
   - `APPS_SCRIPT_URL` dengan URL `/exec` tadi.
   - `APPS_SCRIPT_TOKEN` dengan token yang sama persis.
   - `ADMIN_PASSWORD_HASH` dengan hash dari perintah terminal:
     ```bash
     php -r "echo password_hash('PasswordAdminAnda', PASSWORD_DEFAULT) . PHP_EOL;"
     ```
7. Uji kirim 1 pesanan dari `cart.php` dan cek apakah muncul baris baru berformat kode `ORD-YYYYMM-001` di tab `pesanan`.

> **Tip Pembaruan Apps Script:** Jika `Code.gs` diubah, lakukan **Deploy > Manage deployments > Edit (ikon pensil) > Version: New version > Deploy**.

> **Privasi Data Google Classroom:** Bagikan link Google Sheets **hanya ke email dosen (Viewer)** atau gunakan salinan data uji agar nomor WhatsApp dan alamat tidak terbuka ke publik.

---

## 3. Hubungkan & Push ke GitHub
Folder ini sudah diinisialisasi dengan repositori Git bersih dan `.gitignore` aktif (file `includes/config.local.php`, `data/*.json`, `data/cache/*.json`, dan `data/uploads/*` otomatis dikecualikan).

```bash
git status
git add .
git commit -m "Rilis LiftherKriya Responsi 2 Praktikum SIM Kelompok 3"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git push -u origin main
```

Pastikan `includes/config.local.php` **tidak muncul** di daftar `git status` sebelum melakukan `git commit`.

---

## 4. Deploy Online (Hosting PHP)
GitHub Pages hanya melayani file statis (tidak menjalankan PHP), sehingga hosting online memerlukan **hosting PHP** (misalnya InfinityFree):
1. Buat akun dan subdomain gratis.
2. Unggah seluruh isi folder projek ke `htdocs` hosting melalui File Manager atau FTP, **termasuk** `includes/config.local.php` dan file `.htaccess` di dalam `api/`, `data/`, `includes/`, serta `partials/`.
3. Uji coba kirim pesanan, custom order, ulasan, dan lacak pesanan melalui link online sebelum hari presentasi.

---

## 5. Pembagian Materi Presentasi Kelompok 3
| Anggota | Bagian | File Utama |
|---|---|---|
| Farah Aisha | Layout, Home, Tentang & Styling CSS | `index.php`, `about.php`, `partials/`, `assets/css/style.css` |
| Lisani La Ramli | Katalog, Rating Bayesian & Keranjang | `catalog.php`, `product.php`, `cart.php`, `assets/js/app.js` |
| Nazwa Avilia Ardita | Custom Order, Google Sheets & GitHub | `custom-order.php`, `api/sheets.php`, `lacak.php`, `apps-script/Code.gs` |

---

## 6. Poin Cepat Tanya Jawab
- **Alur data:** Browser mengirim form ke PHP → PHP validasi CSRF & hitung ulang harga di server → kirim JSON via cURL ke Google Apps Script → Apps Script menulis baris di dalam `LockService` + `SpreadsheetApp.flush()`.
- **Kode unik anti-tabrakan:** `Code.gs` menghitung `MAX + 1` pada periode `YYYYMM` berjalan (`ORD-202612-001`, `CST-202612-001`, dst.) di dalam `LockService`.
- **Skor Bayesian:** `(v·R + m·C) / (v + m)` dengan `m = 5`, mencegah produk dengan 1 ulasan bintang 5 langsung mengalahkan produk dengan banyak ulasan bagus.
- **Keamanan:** Token CSRF di seluruh form (termasuk login/logout admin stok), `htmlspecialchars` anti-XSS, honeypot ulasan, validasi MIME upload, prefix `'` anti-formula injection di Sheets, dan secret terpisah di `config.local.php`.
