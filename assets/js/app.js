(function () {
  'use strict';

  var PRODUK = window.PRODUK || {};

  function rupiah(n) {
    return 'Rp' + Math.round(n).toLocaleString('id-ID');
  }

  function elById(id) {
    return document.getElementById(id);
  }

  function escHtml(teks) {
    return String(teks)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  // ---------- Toast Kustom (pengganti alert) ----------
  function tampilToast(pesan, jenis) {
    var wadah = elById('toastContainer');
    if (!wadah || typeof bootstrap === 'undefined') return;

    var kelas = 'toast align-items-center border-0 toast-lifther';
    if (jenis === 'sukses') kelas += ' toast-sukses';
    else if (jenis === 'error') kelas += ' toast-error';

    var node = document.createElement('div');
    node.className = kelas;
    node.setAttribute('role', 'status');
    node.setAttribute('aria-live', 'polite');
    node.setAttribute('aria-atomic', 'true');

    var isi = document.createElement('div');
    isi.className = 'd-flex';

    var body = document.createElement('div');
    body.className = 'toast-body';
    body.textContent = pesan;

    var tutup = document.createElement('button');
    tutup.type = 'button';
    tutup.className = 'btn-close btn-close-white me-2 m-auto';
    tutup.setAttribute('data-bs-dismiss', 'toast');
    tutup.setAttribute('aria-label', 'Tutup');

    isi.appendChild(body);
    isi.appendChild(tutup);
    node.appendChild(isi);
    wadah.appendChild(node);

    var toast = new bootstrap.Toast(node, { delay: 2600 });
    node.addEventListener('hidden.bs.toast', function () {
      node.remove();
    });
    toast.show();
  }

  // ---------- Modal Konfirmasi Kustom (pengganti confirm) ----------
  var callbackKonfirmasi = null;
  var modalEl = elById('modalKonfirmasi');
  var modalInstansi = null;

  function tanyaKonfirmasi(judul, pesan, onYa) {
    if (!modalEl || typeof bootstrap === 'undefined') return;
    if (!modalInstansi) {
      modalInstansi = new bootstrap.Modal(modalEl);
    }
    var judulEl = elById('modalKonfirmasiJudul');
    var pesanEl = elById('modalKonfirmasiPesan');
    if (judulEl) judulEl.textContent = judul || 'Konfirmasi';
    if (pesanEl) pesanEl.textContent = pesan || 'Apakah Anda yakin?';
    callbackKonfirmasi = onYa;
    modalInstansi.show();
  }

  var btnKonfirmasiYa = elById('modalKonfirmasiYa');
  if (btnKonfirmasiYa) {
    btnKonfirmasiYa.addEventListener('click', function () {
      var cb = callbackKonfirmasi;
      callbackKonfirmasi = null;
      if (modalInstansi) modalInstansi.hide();
      if (typeof cb === 'function') cb();
    });
  }

  // ---------- Transisi halaman & reset tombol anti-deadlock ----------
  window.addEventListener('pageshow', function () {
    document.body.classList.remove('transisi-halaman');
    document.querySelectorAll('button[data-submitting="1"]').forEach(function (btn) {
      btn.disabled = false;
      btn.removeAttribute('data-submitting');
      if (btn.dataset.labelAsli) {
        btn.textContent = btn.dataset.labelAsli;
      }
    });
  });

  document.querySelectorAll('a[href]').forEach(function (link) {
    var href = link.getAttribute('href');
    if (
      !href ||
      href.startsWith('#') ||
      href.startsWith('http') ||
      href.startsWith('mailto:') ||
      href.startsWith('javascript:')
    ) {
      return;
    }
    link.addEventListener('click', function (ev) {
      if (ev.ctrlKey || ev.metaKey || ev.shiftKey || ev.altKey) return;
      ev.preventDefault();
      document.body.classList.add('transisi-halaman');
      setTimeout(function () {
        window.location.href = href;
      }, 180);
    });
  });

  // Anti-deadlock saat form disubmit
  document.querySelectorAll('form[data-lock-submit]').forEach(function (form) {
    form.addEventListener('submit', function () {
      if (!form.checkValidity()) return;
      var btn = form.querySelector('button[type="submit"], button:not([type])');
      if (!btn || btn.disabled) return;
      btn.dataset.labelAsli = btn.textContent;
      btn.dataset.submitting = '1';
      btn.textContent = 'Memproses...';
      btn.disabled = true;
    });
  });

  // ---------- Navbar scroll ----------
  var header = document.querySelector('.menu-atas');
  function sesuaikanHeader() {
    if (header) {
      header.classList.toggle('menu-atas-scroll', window.scrollY > 20);
    }
  }
  window.addEventListener('scroll', sesuaikanHeader, { passive: true });
  sesuaikanHeader();

  // ---------- Lihat ulasan lainnya ----------
  document.addEventListener('click', function (ev) {
    var tombol = ev.target.closest('[data-lihat-ulasan]');
    if (!tombol) return;
    ev.preventDefault();
    document.querySelectorAll('.ulasan-lainnya').forEach(function (el) {
      el.classList.remove('d-none');
      el.hidden = false;
    });
    tombol.hidden = true;
  });

  // ---------- Salin kode pesanan ----------
  document.addEventListener('click', function (ev) {
    var tombol = ev.target.closest('[data-salin]');
    if (!tombol) return;
    var elemen = elById(tombol.dataset.salin);
    if (!elemen) return;
    var teks = elemen.textContent.trim();

    function berhasil() {
      tombol.textContent = 'Kode tersalin';
      tampilToast('Kode pesanan disalin: ' + teks, 'sukses');
      setTimeout(function () {
        tombol.textContent = 'Salin Kode';
      }, 1800);
    }

    function fallbackSalin() {
      var input = document.createElement('textarea');
      input.value = teks;
      input.setAttribute('readonly', '');
      input.style.position = 'fixed';
      input.style.top = '-9999px';
      document.body.appendChild(input);
      input.select();
      input.setSelectionRange(0, input.value.length);
      var ok = false;
      try {
        ok = document.execCommand('copy');
      } catch (err) {
        ok = false;
      }
      input.remove();
      if (ok) {
        berhasil();
      } else {
        tampilToast('Silakan blok dan salin kode: ' + teks, 'error');
      }
    }

    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(teks).then(berhasil).catch(fallbackSalin);
    } else {
      fallbackSalin();
    }
  });

  // ---------- Tombol reset stok admin dengan modal kustom ----------
  var btnResetStok = elById('btn-reset-stok');
  if (btnResetStok) {
    btnResetStok.addEventListener('click', function () {
      var formStok = elById('form-stok');
      var aksiInput = elById('aksi-stok');
      if (!formStok || !aksiInput) return;
      tanyaKonfirmasi(
        'Reset Semua Stok',
        'Kembalikan seluruh stok produk menjadi 50 unit?',
        function () {
          aksiInput.value = 'reset';
          formStok.submit();
        }
      );
    });
  }

  // ---------- Keranjang (localStorage) ----------
  function bacaKeranjang() {
    try {
      return JSON.parse(localStorage.getItem('keranjang')) || {};
    } catch (err) {
      return {};
    }
  }

  function tulisKeranjang(k) {
    try {
      localStorage.setItem('keranjang', JSON.stringify(k));
    } catch (err) {
      tampilToast('Penyimpanan browser penuh atau diblokir.', 'error');
    }
    gambarKeranjang();
  }

  if (elById('pesanan-sukses')) {
    try {
      localStorage.removeItem('keranjang');
    } catch (err) {}
  }

  function gambarKeranjang() {
    var k = bacaKeranjang();
    var jumlah = 0;
    var subtotal = 0;
    var po = 0;
    var html = '';
    var rincian = '';
    var entri = Object.entries(k);

    for (var i = 0; i < entri.length; i++) {
      var id = entri[i][0];
      var isi = entri[i][1];
      var p = PRODUK[id];
      var qty = p ? Math.min(Number(p.stok) || 0, 99, Math.floor(Number(isi))) : 0;
      if (!p || !(qty > 0)) continue;

      var idAman = escHtml(id);
      var idUrl = encodeURIComponent(id);
      var namaAman = escHtml(p.nama);
      var imgAman = escHtml(p.img);
      var stokMax = Number(p.stok) || 0;
      var nonaktifTambah = qty >= stokMax ? ' disabled' : '';

      rincian += '<li class="d-flex justify-content-between gap-3 mb-1">'
        + '<span>' + namaAman + ' &times; ' + qty + '</span>'
        + '<span>' + rupiah(p.harga * qty) + '</span>'
        + '</li>';

      jumlah += qty;
      subtotal += p.harga * qty;
      po = Math.max(po, Number(p.po) || 0);

      html += '<div class="kotak d-flex gap-3 align-items-center mb-2 flex-wrap">'
        + '<img src="assets/img/' + imgAman + '" alt="' + namaAman + '" class="rounded foto-mini">'
        + '<div class="flex-grow-1">'
        + '<a href="product.php?id=' + idUrl + '"><strong>' + namaAman + '</strong></a><br>'
        + '<small class="teks-lembut">' + rupiah(p.harga) + '</small>'
        + '</div>'
        + '<div class="btn-group" role="group" aria-label="Atur jumlah">'
        + '<button type="button" class="btn btn-outline-secondary btn-sm" data-ubah="' + idAman + '" data-d="-1">&minus;</button>'
        + '<span class="btn btn-sm disabled text-dark border-top border-bottom">' + qty + '</span>'
        + '<button type="button" class="btn btn-outline-secondary btn-sm" data-ubah="' + idAman + '" data-d="1"' + nonaktifTambah + '>+</button>'
        + '</div>'
        + '<strong>' + rupiah(p.harga * qty) + '</strong>'
        + '<button type="button" class="btn btn-link text-danger btn-sm px-1" data-hapus="' + idAman + '">Hapus</button>'
        + '</div>';
    }

    var badge = elById('jumlah-keranjang');
    if (badge) badge.textContent = String(jumlah);

    var wadah = elById('isi-keranjang');
    if (wadah) {
      wadah.innerHTML = html || '<div class="kotak">Keranjang kosong. <a href="catalog.php">Lihat katalog</a>.</div>';
      elById('r-rincian').innerHTML = rincian;
      elById('kosongkan').hidden = !jumlah;
      elById('r-jumlah').textContent = String(jumlah);
      elById('r-subtotal').textContent = rupiah(subtotal);
      elById('r-po').textContent = po ? po + ' hari' : '-';
      elById('input-keranjang').value = JSON.stringify(k);
      elById('tombol-pesan').disabled = !jumlah;
    }
  }

  document.addEventListener('click', function (ev) {
    var t = ev.target.closest('[data-tambah],[data-ubah],[data-hapus]');
    if (!t) return;
    var k = bacaKeranjang();
    var d = t.dataset;

    if (d.tambah) {
      var produkInfo = PRODUK[d.tambah];
      if (!produkInfo) return;
      var inputQty = d.dari ? elById(d.dari) : null;
      var n = inputQty ? Math.max(1, Math.floor(Number(inputQty.value)) || 1) : 1;
      var stok = Math.max(0, Number(produkInfo.stok) || 0);
      if (stok <= 0) {
        tampilToast('Stok produk sedang habis.', 'error');
        return;
      }
      var hasilQty = Math.min(stok, 99, (Number(k[d.tambah]) || 0) + n);
      k[d.tambah] = hasilQty;
      t.textContent = 'Ditambahkan';
      tampilToast(produkInfo.nama + ' ditambahkan ke keranjang.', 'sukses');
      setTimeout(function () {
        t.textContent = '+ Keranjang';
      }, 1200);
    } else if (d.ubah) {
      var stokUbah = Math.max(0, Number((PRODUK[d.ubah] || {}).stok) || 0);
      var baru = Math.min(stokUbah, 99, (Number(k[d.ubah]) || 0) + Number(d.d));
      if (baru <= 0) {
        delete k[d.ubah];
      } else {
        k[d.ubah] = baru;
      }
    } else if (d.hapus) {
      delete k[d.hapus];
      tampilToast('Produk dihapus dari keranjang.', 'info');
    }

    tulisKeranjang(k);
  });

  var btnKosongkan = elById('kosongkan');
  if (btnKosongkan) {
    btnKosongkan.addEventListener('click', function () {
      tanyaKonfirmasi(
        'Kosongkan Keranjang',
        'Hapus seluruh produk di dalam keranjang belanja?',
        function () {
          tulisKeranjang({});
          tampilToast('Keranjang telah dikosongkan.', 'info');
        }
      );
    });
  }

  window.addEventListener('storage', gambarKeranjang);
  gambarKeranjang();

  // ---------- Filter katalog ----------
  var formFilter = elById('filter');
  if (formFilter) {
    var items = Array.prototype.slice.call(document.querySelectorAll('.item'));
    var selectTampil = elById('jumlah-tampil');
    var batas = selectTampil ? (Number(selectTampil.value) || 10) : 10;

    function sesuaikanKategori() {
      var ruang = elById('f-ruang').value;
      var selectKat = elById('f-kategori');
      for (var i = 0; i < selectKat.options.length; i++) {
        var o = selectKat.options[i];
        var sembunyi = Boolean(ruang && o.value && o.dataset.ruang !== ruang);
        o.hidden = sembunyi;
        o.disabled = sembunyi;
        if (o.disabled && o.selected) {
          selectKat.value = '';
        }
      }
    }

    function saring() {
      sesuaikanKategori();
      var cariRaw = elById('f-cari').value.toLowerCase().trim();
      var kataCari = cariRaw ? cariRaw.split(/\s+/) : [];
      var ruang = elById('f-ruang').value;
      var kategori = elById('f-kategori').value;
      var rentang = elById('f-harga').value.split('-').map(Number);
      var minHarga = rentang[0];
      var maksHarga = rentang[1];
      var urut = elById('f-urut').value;
      var cocokSemua = 0;
      var daftar = elById('daftar');

      var terurut = items.slice().sort(function (a, b) {
        if (urut === 'murah') return Number(a.dataset.harga) - Number(b.dataset.harga);
        if (urut === 'mahal') return Number(b.dataset.harga) - Number(a.dataset.harga);
        return Number(b.dataset.bayes) - Number(a.dataset.bayes);
      });

      for (var i = 0; i < terurut.length; i++) {
        var el = terurut[i];
        var harga = Number(el.dataset.harga);
        var teksNama = el.dataset.nama || '';
        var cocokKata = kataCari.every(function (w) {
          return teksNama.indexOf(w) !== -1;
        });
        var cocok = cocokKata
          && (!ruang || el.dataset.ruang === ruang)
          && (!kategori || el.dataset.kategori === kategori)
          && harga >= minHarga
          && harga <= maksHarga;

        if (cocok) cocokSemua++;
        el.hidden = !cocok || cocokSemua > batas;
        daftar.appendChild(el);
      }

      elById('info-hasil').textContent = 'Menampilkan ' + Math.min(batas, cocokSemua) + ' dari ' + cocokSemua + ' produk';
      elById('kosong').hidden = cocokSemua > 0;
    }

    formFilter.addEventListener('input', saring);
    if (selectTampil) {
      selectTampil.addEventListener('change', function () {
        batas = Number(selectTampil.value) || 10;
        saring();
      });
    }
    elById('f-reset').addEventListener('click', function () {
      elById('f-cari').value = '';
      elById('f-ruang').value = '';
      elById('f-kategori').value = '';
      elById('f-harga').selectedIndex = 0;
      elById('f-urut').selectedIndex = 0;
      if (selectTampil) selectTampil.value = '10';
      batas = 10;
      saring();
    });

    saring();
  }

  // ---------- Estimasi harga custom order ----------
  var formCustom = elById('form-custom');
  if (formCustom) {
    var model = JSON.parse(formCustom.dataset.model || '{}');

    function hitungEstimasi() {
      var jenisVal = elById('jenis').value;
      var basis = model.jenis[jenisVal];
      if (!basis) return;
      var bp = basis[0], bl = basis[1], bt = basis[2], dasar = basis[3];
      var p = Number(elById('panjang').value);
      var l = Number(elById('lebar').value);
      var t = Number(elById('tinggi').value);
      var out = elById('estimasi');
      if (Math.min(p, l, t) < 20 || Math.max(p, l, t) > 400) {
        out.textContent = 'Ukuran 20–400 cm';
        return;
      }
      var h = dasar
        * Math.pow((p * l * t) / (bp * bl * bt), model.pangkat)
        * model.kayu[elById('kayu').value]
        * model.finishing[elById('finishing').value];
      var bulat = Math.round(h / 10000) * 10000;
      out.textContent = rupiah(bulat);
    }

    elById('jenis').addEventListener('change', function () {
      var basis = model.jenis[elById('jenis').value];
      if (basis) {
        elById('panjang').value = basis[0];
        elById('lebar').value = basis[1];
        elById('tinggi').value = basis[2];
      }
      hitungEstimasi();
    });

    formCustom.addEventListener('input', hitungEstimasi);
    hitungEstimasi();
  }
})();
