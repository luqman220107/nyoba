// Tempel ke Google Sheets > Extensions > Apps Script.
// TOKEN harus sama dengan APPS_SCRIPT_TOKEN di includes/config.local.php.
// Gunakan Script Properties (disarankan) dengan key APPS_SCRIPT_TOKEN,
// atau ganti nilai fallback di bawah sebelum deploy.
const FALLBACK_TOKEN = 'GANTI_DENGAN_TOKEN_ACAK_PANJANG';

// Nama tab TANPA underscore agar rapi & sesuai standar ZettBOT.
const KOLOM = {
  pesanan: ['kode', 'tanggal', 'nama', 'wa', 'alamat', 'item', 'jumlah', 'subtotal', 'metode_pembayaran', 'status'],
  custom:  ['kode', 'tanggal', 'nama', 'wa', 'jenis', 'panjang', 'lebar', 'tinggi', 'kayu', 'finishing', 'catatan', 'estimasi_min', 'estimasi_max', 'referensi', 'status'],
  ulasan:  ['tanggal', 'produk_id', 'nama', 'rating', 'komentar', 'status']
};

// Pemetaan indeks kolom (0-based) agar kebal terhadap perubahan teks header manual.
const COL = {
  pesanan: {
    KODE: 0, TANGGAL: 1, NAMA: 2, WA: 3, ALAMAT: 4,
    ITEM: 5, JUMLAH: 6, SUBTOTAL: 7, METODE_PEMBAYARAN: 8, STATUS: 9
  },
  custom: {
    KODE: 0, TANGGAL: 1, NAMA: 2, WA: 3, JENIS: 4,
    PANJANG: 5, LEBAR: 6, TINGGI: 7, KAYU: 8, FINISHING: 9,
    CATATAN: 10, ESTIMASI_MIN: 11, ESTIMASI_MAX: 12, REFERENSI: 13, STATUS: 14
  },
  ulasan: {
    TANGGAL: 0, PRODUK_ID: 1, NAMA: 2, RATING: 3, KOMENTAR: 4, STATUS: 5
  }
};

function getToken_() {
  const props = PropertiesService.getScriptProperties();
  return props.getProperty('APPS_SCRIPT_TOKEN') || FALLBACK_TOKEN;
}

function formatSekarang_() {
  return Utilities.formatDate(new Date(), 'Asia/Jakarta', 'yyyy-MM-dd HH:mm:ss');
}

function periodeSekarang_() {
  return Utilities.formatDate(new Date(), 'Asia/Jakarta', 'yyyyMM');
}

// Safe Migration: tidak menghapus atau menimpa data/header yang sudah ada.
// Kolom baru selalu ditambahkan di posisi paling kanan.
function ambilSheet_(nama, kolom) {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  let s = ss.getSheetByName(nama);
  if (!s) {
    s = ss.insertSheet(nama);
    s.getRange(1, 1, 1, kolom.length).setValues([kolom]);
    s.setFrozenRows(1);
    return s;
  }

  const lastCol = s.getLastColumn();
  if (lastCol === 0) {
    s.getRange(1, 1, 1, kolom.length).setValues([kolom]);
    s.setFrozenRows(1);
    return s;
  }

  // Tambah kolom yang belum ada di paling kanan tanpa menggeser kolom lama
  if (lastCol < kolom.length) {
    const tambahan = kolom.slice(lastCol);
    s.getRange(1, lastCol + 1, 1, tambahan.length).setValues([tambahan]);
  }
  return s;
}

// Generator kode sekuensial anti-tabrakan: PREFIX-YYYYMM-XXX (MAX + 1)
function buatKodeSekuensial_(sheet, prefix, colKodeIndex) {
  const periode = periodeSekarang_();
  const awalan = prefix + '-' + periode + '-';
  const lastRow = sheet.getLastRow();
  let maxUrut = 0;

  if (lastRow >= 2) {
    const nilaiKode = sheet.getRange(2, colKodeIndex + 1, lastRow - 1, 1).getDisplayValues();
    for (let i = 0; i < nilaiKode.length; i++) {
      const k = String(nilaiKode[i][0] || '').trim().toUpperCase();
      if (k.indexOf(awalan) === 0) {
        const bagian = k.substring(awalan.length);
        const angka = parseInt(bagian, 10);
        if (!isNaN(angka) && angka > maxUrut) {
          maxUrut = angka;
        }
      }
    }
  }

  const next = maxUrut + 1;
  const pad = String(next).padStart(3, '0');
  return awalan + pad;
}

function sanitasiSel_(key, val) {
  if (val === undefined || val === null) return '';
  if (typeof val === 'string') {
    const bersih = val.trim();
    if (key === 'wa' || /^[=+\-@]/.test(bersih)) {
      return "'" + bersih;
    }
    return bersih;
  }
  return val;
}

function doPost(e) {
  try {
    if (!e || !e.postData || !e.postData.contents) {
      return balas_({ ok: false, error: 'Payload kosong' });
    }
    const req = JSON.parse(e.postData.contents);
    if (req.token !== getToken_()) {
      return balas_({ ok: false, error: 'Token tidak valid' });
    }

    const tabel = String(req.table || '');
    const kolom = KOLOM[tabel];
    const peta = COL[tabel];
    if (!kolom || !peta) {
      return balas_({ ok: false, error: 'Tabel tidak dikenal' });
    }

    const sheet = ambilSheet_(tabel, kolom);

    if (req.action === 'list') {
      const lastRow = sheet.getLastRow();
      if (lastRow <= 1) {
        return balas_({ ok: true, rows: [] });
      }
      const data = sheet.getRange(2, 1, lastRow - 1, kolom.length).getDisplayValues();
      const rows = data.map(function (r) {
        const obj = {};
        for (let i = 0; i < kolom.length; i++) {
          obj[kolom[i]] = r[i] !== undefined ? r[i] : '';
        }
        return obj;
      });
      return balas_({ ok: true, rows: rows });
    }

    if (req.action === 'append') {
      const row = req.row || {};
      const lock = LockService.getScriptLock();
      lock.waitLock(10000);
      try {
        let kodeFinal = String(row.kode || '');
        if (tabel === 'pesanan') {
          kodeFinal = buatKodeSekuensial_(sheet, 'ORD', peta.KODE);
          row.kode = kodeFinal;
        } else if (tabel === 'custom') {
          kodeFinal = buatKodeSekuensial_(sheet, 'CST', peta.KODE);
          row.kode = kodeFinal;
        }
        if (!row.tanggal) {
          row.tanggal = formatSekarang_();
        }
        if (req.file) {
          const namaRef = kodeFinal ? (kodeFinal + '.' + (req.file.ext || 'bin')) : (req.file.name || 'referensi');
          row.referensi = simpanFile_(req.file, namaRef);
        }

        const baris = kolom.map(function (k) {
          return sanitasiSel_(k, row[k]);
        });
        sheet.appendRow(baris);
        SpreadsheetApp.flush();
        return balas_({ ok: true, kode: kodeFinal });
      } finally {
        lock.releaseLock();
      }
    }

    return balas_({ ok: false, error: 'Aksi tidak dikenal' });
  } catch (err) {
    return balas_({ ok: false, error: String(err) });
  }
}

function simpanFile_(f, namaFile) {
  const it = DriveApp.getFoldersByName('Referensi Custom Order');
  const folder = it.hasNext() ? it.next() : DriveApp.createFolder('Referensi Custom Order');
  const blob = Utilities.newBlob(Utilities.base64Decode(f.data), f.mime, namaFile);
  return folder.createFile(blob).getUrl();
}

function balas_(obj) {
  return ContentService
    .createTextOutput(JSON.stringify(obj))
    .setMimeType(ContentService.MimeType.JSON);
}

// Jalankan sekali dari editor Apps Script untuk inisialisasi tab & izin Sheets/Drive.
function setup() {
  Object.keys(KOLOM).forEach(function (nama) {
    ambilSheet_(nama, KOLOM[nama]);
  });
  SpreadsheetApp.flush();
  DriveApp.getRootFolder();
}
