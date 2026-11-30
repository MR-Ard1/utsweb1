/* ==========================================================
   produk.js - CRUD produk di dashboard (JavaScript native)
   Alur: fetch ke backend/produk.php -> simpan di variabel "daftar" -> tampilkan ke tabel
   ========================================================== */
(() => {
  'use strict';

  const URL_PRODUK    = '../backend/produk.php';
  const BATAS_MENIPIS = 10;                 // stok 1..10 dianggap menipis
  const MAKS_FOTO     = 2 * 1024 * 1024;    // 2 MB
  const TIPE_FOTO     = ['image/jpeg', 'image/png', 'image/webp'];

  let daftar     = [];     // semua produk dari server
  let idDiedit   = null;   // null = mode tambah, angka = mode ubah
  let idDihapus  = null;

  const $ = (id) => document.getElementById(id);

  /* ---------------- fungsi bantu ---------------- */

  // Mengamankan teks dari server sebelum dimasukkan ke HTML (mencegah XSS)
  const esc = (t) => String(t ?? '').replace(/[&<>"']/g, (c) => (
    { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
  ));

  const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

  function toast(pesan, jenis = 'success') {
    const el = $('toastInfo');
    el.classList.remove('text-bg-success', 'text-bg-danger');
    el.classList.add('text-bg-' + jenis);
    $('toastIsi').textContent = pesan;
    bootstrap.Toast.getOrCreateInstance(el, { delay: 3000 }).show();
  }

  function tampilKeadaan(nama) {            // 'memuat' | 'kosong' | 'error' | 'data'
    $('keadaanMemuat').classList.toggle('d-none', nama !== 'memuat');
    $('keadaanKosong').classList.toggle('d-none', nama !== 'kosong');
    $('keadaanError').classList.toggle('d-none',  nama !== 'error');
    $('tabelWrap').classList.toggle('d-none',     nama !== 'data');
  }

  function tandaiField(input, pesan) {
    input.classList.add('is-invalid');
    const wadah = input.closest('.input-group') || input.parentElement;
    const kotak = wadah.querySelector('.invalid-feedback');
    if (kotak) kotak.textContent = pesan;
  }

  function bersihkanForm() {
    $('formProduk').querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    const banner = $('bannerForm');
    banner.classList.remove('tampil');
    banner.textContent = '';
  }

  function bannerForm(pesan) {
    const banner = $('bannerForm');
    banner.textContent = pesan;
    banner.classList.add('tampil');
  }

  function setPratinjau(src) {
    const img = $('pratinjauFoto');
    if (src) {
      img.src = src;
      img.classList.remove('d-none');
    } else {
      img.removeAttribute('src');
      img.classList.add('d-none');
    }
  }

  function badgeStok(stok) {
    if (stok === 0)              return '<span class="badge pk-stok-habis">Habis</span>';
    if (stok <= BATAS_MENIPIS)   return `<span class="badge pk-stok-menipis">Menipis &middot; ${stok}</span>`;
    return `<span class="badge pk-stok-aman">Tersedia &middot; ${stok}</span>`;
  }

  // Semua permintaan ke server lewat sini, supaya "belum login" ditangani di satu tempat
  async function panggil(url, opsi) {
    const respon = await fetch(url, opsi);
    if (respon.status === 401) {
      window.location.href = 'login.php';   // session habis -> kembali ke login
      throw new Error('Belum login');
    }
    return await respon.json();
  }

  /* ---------------- tampilkan data (Read) ---------------- */

  function barisProduk(p) {
    const foto = p.foto_url
      ? `<img class="pk-thumb" src="${esc(p.foto_url)}" alt="">`
      : '<div class="pk-thumb pk-thumb-kosong"><i class="bi bi-image"></i></div>';

    const rincian = [p.ukuran, p.bahan, p.warna].filter(Boolean).map(esc).join(' &middot; ');

    return `
      <tr>
        <td>
          <div class="d-flex align-items-center gap-3">
            ${foto}
            <div>
              <div class="fw-semibold">${esc(p.nama)}</div>
              <small class="text-secondary">${rincian || '-'}</small>
            </div>
          </div>
        </td>
        <td><span class="badge pk-badge-kategori">${esc(p.kategori)}</span></td>
        <td class="text-end text-nowrap">${rupiah(p.harga)}</td>
        <td>${badgeStok(p.stok)}</td>
        <td class="text-end text-nowrap">
          <button type="button" class="btn btn-sm btn-outline-primary" data-aksi="edit" data-id="${p.id}" aria-label="Ubah ${esc(p.nama)}">
            <i class="bi bi-pencil"></i>
          </button>
          <button type="button" class="btn btn-sm btn-outline-danger" data-aksi="hapus" data-id="${p.id}" aria-label="Hapus ${esc(p.nama)}">
            <i class="bi bi-trash3"></i>
          </button>
        </td>
      </tr>`;
  }

  function hitungRingkasan() {
    let menipis = 0;
    let habis = 0;
    daftar.forEach((p) => {
      if (p.stok === 0) habis++;
      else if (p.stok <= BATAS_MENIPIS) menipis++;
    });
    $('ringkasanTotal').textContent   = daftar.length;
    $('ringkasanMenipis').textContent = menipis;
    $('ringkasanHabis').textContent   = habis;
  }

  function render() {
    const kata = $('cari').value.trim().toLowerCase();
    const kategori = $('filterKategori').value;

    const tampil = daftar.filter((p) => {
      const teks = [p.nama, p.ukuran, p.bahan, p.warna].join(' ').toLowerCase();
      const cocokKata = kata === '' || teks.includes(kata);
      const cocokKategori = kategori === '' || p.kategori === kategori;
      return cocokKata && cocokKategori;
    });

    hitungRingkasan();

    if (tampil.length === 0) {
      $('pesanKosong').textContent = daftar.length === 0
        ? 'Belum ada produk. Tambahkan produk pertamamu.'
        : 'Tidak ada produk yang cocok dengan pencarian.';
      tampilKeadaan('kosong');
      return;
    }

    $('tbodyProduk').innerHTML = tampil.map(barisProduk).join('');
    tampilKeadaan('data');
  }

  async function muatProduk() {
    tampilKeadaan('memuat');
    try {
      const hasil = await panggil(URL_PRODUK);
      if (!hasil.sukses) throw new Error(hasil.pesan);
      daftar = hasil.data;
      render();
    } catch (err) {
      if (err.message === 'Belum login') return;
      $('pesanError').textContent = 'Produk gagal dimuat. Pastikan server PHP dan database menyala.';
      tampilKeadaan('error');
    }
  }

  /* ---------------- form tambah / ubah (Create & Update) ---------------- */

  const modalProduk = () => bootstrap.Modal.getOrCreateInstance($('modalProduk'));

  function bukaFormTambah() {
    idDiedit = null;
    $('formProduk').reset();
    bersihkanForm();
    setPratinjau(null);
    $('judulModal').textContent = 'Tambah Produk';
    $('petunjukFoto').textContent = 'JPG, PNG, atau WEBP. Maksimal 2 MB.';
    modalProduk().show();
  }

  function bukaFormEdit(id) {
    const p = daftar.find((x) => x.id === id);
    if (!p) return;

    idDiedit = id;
    const f = $('formProduk');
    f.reset();
    bersihkanForm();

    f.elements.nama.value      = p.nama;
    f.elements.kategori.value  = p.kategori;
    f.elements.ukuran.value    = p.ukuran ?? '';
    f.elements.bahan.value     = p.bahan ?? '';
    f.elements.warna.value     = p.warna ?? '';
    f.elements.harga.value     = p.harga;
    f.elements.stok.value      = p.stok;
    f.elements.deskripsi.value = p.deskripsi ?? '';

    setPratinjau(p.foto_url);
    $('judulModal').textContent = 'Ubah Produk';
    $('petunjukFoto').textContent = 'Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.';
    modalProduk().show();
  }

  // Validasi di browser dengan percabangan if (server tetap memeriksa ulang)
  function validasiForm() {
    const el = $('formProduk').elements;
    let valid = true;

    if (el.nama.value.trim().length < 3) {
      tandaiField(el.nama, 'Nama produk minimal 3 karakter.');
      valid = false;
    }

    if (el.kategori.value === '') {
      tandaiField(el.kategori, 'Pilih salah satu kategori.');
      valid = false;
    }

    const harga = Number(el.harga.value);
    if (el.harga.value === '' || !Number.isInteger(harga) || harga <= 0) {
      tandaiField(el.harga, 'Harga harus angka bulat lebih dari 0.');
      valid = false;
    }

    const stok = Number(el.stok.value);
    if (el.stok.value === '' || !Number.isInteger(stok) || stok < 0) {
      tandaiField(el.stok, 'Stok harus angka bulat, minimal 0.');
      valid = false;
    }

    const file = el.foto.files[0];
    if (file) {
      if (!TIPE_FOTO.includes(file.type)) {
        tandaiField(el.foto, 'Foto harus berformat JPG, PNG, atau WEBP.');
        valid = false;
      } else if (file.size > MAKS_FOTO) {
        tandaiField(el.foto, 'Ukuran foto maksimal 2 MB.');
        valid = false;
      }
    }

    return valid;
  }

  async function simpanProduk(e) {
    e.preventDefault();
    bersihkanForm();
    if (!validasiForm()) return;

    const form   = $('formProduk');
    const tombol = $('tombolSimpan');
    const data   = new FormData(form);     // berisi semua kolom + file foto

    // Tambah: POST biasa.  Ubah: POST + ?_method=PUT (agar form-data/foto terbaca PHP)
    const url = idDiedit === null
      ? URL_PRODUK
      : `${URL_PRODUK}?id=${idDiedit}&_method=PUT`;

    tombol.disabled = true;
    tombol.textContent = 'Menyimpan...';
    try {
      const hasil = await panggil(url, { method: 'POST', body: data });

      if (hasil.sukses) {
        modalProduk().hide();
        toast(hasil.pesan);
        await muatProduk();
      } else if (hasil.kolom && form.elements[hasil.kolom]) {
        tandaiField(form.elements[hasil.kolom], hasil.pesan);   // salah satu kolom bermasalah
      } else {
        bannerForm(hasil.pesan);
      }
    } catch (err) {
      if (err.message !== 'Belum login') {
        bannerForm('Tidak dapat terhubung ke server. Pastikan server PHP dan database menyala.');
      }
    }
    tombol.disabled = false;
    tombol.textContent = 'Simpan';
  }

  /* ---------------- hapus (Delete) ---------------- */

  const modalHapus = () => bootstrap.Modal.getOrCreateInstance($('modalHapus'));

  function bukaKonfirmasiHapus(id) {
    const p = daftar.find((x) => x.id === id);
    if (!p) return;
    idDihapus = id;
    $('namaHapus').textContent = p.nama;
    modalHapus().show();
  }

  async function hapusProduk() {
    if (idDihapus === null) return;
    const tombol = $('tombolKonfirmasiHapus');
    tombol.disabled = true;
    try {
      const hasil = await panggil(`${URL_PRODUK}?id=${idDihapus}`, { method: 'DELETE' });
      modalHapus().hide();
      if (hasil.sukses) {
        toast(hasil.pesan);
        await muatProduk();
      } else {
        toast(hasil.pesan, 'danger');
      }
    } catch (err) {
      if (err.message !== 'Belum login') {
        modalHapus().hide();
        toast('Tidak dapat terhubung ke server.', 'danger');
      }
    }
    tombol.disabled = false;
    idDihapus = null;
  }

  /* ---------------- pasang semua kejadian ---------------- */

  document.addEventListener('DOMContentLoaded', () => {
    if (!$('formProduk')) return;           // bukan halaman dashboard

    document.querySelectorAll('.aksi-tambah').forEach((b) => b.addEventListener('click', bukaFormTambah));
    $('tombolCobaLagi').addEventListener('click', muatProduk);
    $('cari').addEventListener('input', render);
    $('filterKategori').addEventListener('change', render);
    $('formProduk').addEventListener('submit', simpanProduk);
    $('tombolKonfirmasiHapus').addEventListener('click', hapusProduk);

    // Satu pendengar untuk semua tombol ubah/hapus di tabel (event delegation)
    $('tbodyProduk').addEventListener('click', (e) => {
      const tombol = e.target.closest('button[data-aksi]');
      if (!tombol) return;
      const id = Number(tombol.dataset.id);
      if (tombol.dataset.aksi === 'edit')  bukaFormEdit(id);
      if (tombol.dataset.aksi === 'hapus') bukaKonfirmasiHapus(id);
    });

    // Pratinjau foto yang baru dipilih
    $('f_foto').addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (file) setPratinjau(URL.createObjectURL(file));
    });

    muatProduk();
  });
})();