<?php
session_start();
// var_dump($_SESSION); exit;
require_once __DIR__ . '/includes/fungsi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
if (!bolehKelola()) {
    header('Location: index.php');
    exit;
}

$judulHalaman = 'Kelola Produk';
$tipeNavbar   = 'admin';

// Daftar kategori dipakai di dua tempat (filter & form), jadi ditulis sekali di sini
$daftarKategori = ['Foto', 'Sertifikat', 'Lukisan', 'Poster'];

include 'includes/header.php';
?>

<div class="container py-4">

  <!-- Judul + tombol tambah -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h1 class="h4 mb-0">Kelola Produk</h1>
      <small class="text-secondary">Halo, <?= htmlspecialchars($_SESSION['nama']) ?>. Atur katalog pigura PiguraKu di sini.</small>
    </div>
    <button type="button" class="btn btn-primary aksi-tambah">
      <i class="bi bi-plus-lg"></i> Tambah Produk
    </button>
  </div>

  <!-- Ringkasan (dihitung dari data yang dimuat) -->
  <div class="row g-3 mb-3">
    <div class="col-12 col-sm-4">
      <div class="card pk-stat"><div class="card-body d-flex align-items-center gap-3">
        <span class="pk-stat-ikon"><i class="bi bi-box-seam"></i></span>
        <div><div class="pk-stat-angka" id="ringkasanTotal">0</div><small class="text-secondary">Total produk</small></div>
      </div></div>
    </div>
    <div class="col-6 col-sm-4">
      <div class="card pk-stat"><div class="card-body d-flex align-items-center gap-3">
        <span class="pk-stat-ikon pk-stat-kuning"><i class="bi bi-exclamation-triangle"></i></span>
        <div><div class="pk-stat-angka" id="ringkasanMenipis">0</div><small class="text-secondary">Stok menipis</small></div>
      </div></div>
    </div>
    <div class="col-6 col-sm-4">
      <div class="card pk-stat"><div class="card-body d-flex align-items-center gap-3">
        <span class="pk-stat-ikon pk-stat-merah"><i class="bi bi-x-octagon"></i></span>
        <div><div class="pk-stat-angka" id="ringkasanHabis">0</div><small class="text-secondary">Stok habis</small></div>
      </div></div>
    </div>
  </div>

  <!-- Tabel produk -->
  <div class="card overflow-hidden">

    <!-- Pencarian & filter -->
    <div class="card-body border-bottom">
      <div class="row g-2">
        <div class="col-12 col-md-8">
          <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control" id="cari" placeholder="Cari nama, ukuran, bahan, atau warna">
          </div>
        </div>
        <div class="col-12 col-md-4">
          <select class="form-select" id="filterKategori" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            <?php foreach ($daftarKategori as $k): ?>
              <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <!-- Keadaan: memuat / kosong / error -->
    <div id="keadaanMemuat" class="text-center text-secondary py-5">
      <div class="spinner-border spinner-border-sm me-2" role="status"></div> Memuat produk...
    </div>

    <div id="keadaanKosong" class="text-center py-5 d-none">
      <i class="bi bi-image pk-kosong-ikon"></i>
      <p class="mt-2 mb-3 text-secondary" id="pesanKosong">Belum ada produk.</p>
      <button type="button" class="btn btn-primary aksi-tambah"><i class="bi bi-plus-lg"></i> Tambah Produk</button>
    </div>

    <div id="keadaanError" class="text-center py-5 d-none">
      <i class="bi bi-wifi-off pk-kosong-ikon"></i>
      <p class="mt-2 mb-3 text-secondary" id="pesanError">Produk gagal dimuat.</p>
      <button type="button" class="btn btn-outline-primary" id="tombolCobaLagi">Coba lagi</button>
    </div>

    <!-- Tabel -->
    <div id="tabelWrap" class="table-responsive d-none">
      <table class="table table-hover align-middle mb-0">
        <thead class="pk-thead">
          <tr>
            <th>Produk</th>
            <th>Kategori</th>
            <th class="text-end">Harga</th>
            <th>Stok</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbodyProduk"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- ============ Modal: tambah / ubah produk ============ -->
<div class="modal fade" id="modalProduk" tabindex="-1" aria-labelledby="judulModal" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <form class="modal-content" id="formProduk" novalidate>
      <div class="modal-header">
        <h2 class="modal-title h5" id="judulModal">Tambah Produk</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body">
        <div id="bannerForm" class="pk-error mb-3" role="alert"></div>

        <div class="row g-3">
          <div class="col-12">
            <label for="f_nama" class="form-label">Nama produk</label>
            <input type="text" class="form-control" id="f_nama" name="nama" placeholder="Contoh: Pigura Kayu Minimalis 4R">
            <div class="invalid-feedback"></div>
          </div>

          <div class="col-md-6">
            <label for="f_kategori" class="form-label">Kategori</label>
            <select class="form-select" id="f_kategori" name="kategori">
              <option value="">Pilih kategori</option>
              <?php foreach ($daftarKategori as $k): ?>
                <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k) ?></option>
              <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"></div>
          </div>

          <div class="col-md-6">
            <label for="f_ukuran" class="form-label">Ukuran</label>
            <input type="text" class="form-control" id="f_ukuran" name="ukuran" placeholder="Contoh: 10x15 cm">
            <div class="invalid-feedback"></div>
          </div>

          <div class="col-md-6">
            <label for="f_bahan" class="form-label">Bahan bingkai</label>
            <input type="text" class="form-control" id="f_bahan" name="bahan" list="saranBahan" placeholder="Contoh: Kayu Jati">
            <datalist id="saranBahan">
              <option value="Kayu Jati"><option value="Kayu Pinus"><option value="Kayu Mahoni">
              <option value="Aluminium"><option value="Plastik">
            </datalist>
            <div class="invalid-feedback"></div>
          </div>

          <div class="col-md-6">
            <label for="f_warna" class="form-label">Warna</label>
            <input type="text" class="form-control" id="f_warna" name="warna" placeholder="Contoh: Cokelat Tua">
            <div class="invalid-feedback"></div>
          </div>

          <div class="col-md-6">
            <label for="f_harga" class="form-label">Harga</label>
            <div class="input-group">
              <span class="input-group-text">Rp</span>
              <input type="number" class="form-control" id="f_harga" name="harga" min="1" step="1" placeholder="45000">
              <div class="invalid-feedback"></div>
            </div>
          </div>

          <div class="col-md-6">
            <label for="f_stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="f_stok" name="stok" min="0" step="1" placeholder="0">
            <div class="invalid-feedback"></div>
          </div>

          <div class="col-12">
            <label for="f_deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="f_deskripsi" name="deskripsi" rows="3" placeholder="Ceritakan singkat tentang produk ini"></textarea>
            <div class="invalid-feedback"></div>
          </div>

          <div class="col-12">
            <label for="f_foto" class="form-label">Foto produk</label>
            <input type="file" class="form-control" id="f_foto" name="foto" accept="image/jpeg,image/png,image/webp">
            <div class="invalid-feedback"></div>
            <div class="form-text" id="petunjukFoto">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
            <img id="pratinjauFoto" class="pk-pratinjau mt-2 d-none" alt="Pratinjau foto produk">
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary" id="tombolSimpan">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- ============ Modal: konfirmasi hapus ============ -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content text-center p-3">
      <div class="modal-body">
        <span class="pk-hapus-ikon"><i class="bi bi-trash3"></i></span>
        <h2 class="h5 mt-3" id="judulHapus">Hapus produk?</h2>
        <p class="text-secondary mb-0">
          <strong id="namaHapus"></strong> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
        </p>
      </div>
      <div class="d-flex gap-2 justify-content-center pb-2">
        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger" id="tombolKonfirmasiHapus">Hapus</button>
      </div>
    </div>
  </div>
</div>

<!-- ============ Notifikasi (toast) ============ -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="toastInfo" class="toast align-items-center border-0" role="status" aria-live="polite" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="toastIsi"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
    </div>
  </div>
</div>

<?php
$skripTambahan = ['auth.js', 'produk.js'];   // auth.js = tombol Keluar, produk.js = CRUD
include 'includes/footer.php';
?>