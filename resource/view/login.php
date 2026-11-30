<?php
session_start();
// Kalau sudah login, tidak perlu melihat halaman login lagi
if (isset($_SESSION['user_id'])) {
    header('Location: ' . (in_array($_SESSION['role'] ?? '', ['admin', 'staff'], true) ? 'dashboard.php' : 'index.php'));
    exit;
}

$judulHalaman = 'Masuk';
$tipeNavbar   = 'none';
$kelasMain    = 'flex-grow-1 d-flex align-items-center';   // isi halaman di tengah layar
include 'includes/header.php';
?>

<div class="container w-100 py-3">
  <div class="card overflow-hidden mx-auto" style="max-width: 980px;">
    <div class="row g-0">

      <!-- Kiri: visual (disembunyikan di layar kecil) -->
      <div class="col-lg-5 d-none d-lg-flex pk-auth-visual">
        <div>
          <h2 class="h3 mb-2">Kelola katalog pigura dengan rapi.</h2>
          <p class="mb-0">Tambah, ubah, dan pantau produk PiguraKu dari satu tempat.</p>
        </div>
        <div class="pk-frame-mock" aria-hidden="true">
          <div class="pk-frame-inner"><i class="bi bi-image"></i></div>
        </div>
      </div>

      <!-- Kanan: form -->
      <div class="col-lg-7 p-4 p-md-5">
        <a href="index.php" class="pk-brand text-decoration-none mb-4">
          <i class="bi bi-image"></i> PiguraKu
        </a>

        <h1 class="h3 mt-3">Selamat datang kembali</h1>
        <p class="text-secondary mb-4">Masuk untuk mengelola produk pigura.</p>

        <?php if (($_GET['daftar'] ?? '') === 'berhasil'): ?>
          <div class="pk-sukses mb-3" role="status">Akun berhasil dibuat. Silakan masuk.</div>
        <?php endif; ?>

        <!-- Banner error: tersembunyi sampai JavaScript menampilkannya -->
        <div id="bannerError" class="pk-error mb-3" role="alert"></div>

        <form id="formLogin" novalidate>
          <div class="mb-3">
            <label for="email" class="form-label">Alamat email</label>
            <input type="email" class="form-control" id="email" name="email"
                   placeholder="nama@piguraku.id" autocomplete="username">
            <div class="invalid-feedback"></div>
          </div>

          <div class="mb-4">
            <label for="password" class="form-label">Kata sandi</label>
            <div class="input-group">
              <input type="password" class="form-control" id="password" name="password"
                     placeholder="Masukkan kata sandi" autocomplete="current-password">
              <button class="btn btn-outline-primary tombol-lihat" type="button"
                      data-target="password" aria-label="Tampilkan atau sembunyikan kata sandi">
                <i class="bi bi-eye"></i>
              </button>
              <div class="invalid-feedback"></div>
            </div>
          </div>

          <button type="submit" class="btn btn-primary w-100" id="tombolMasuk">
            Masuk
          </button>
        </form>

        <p class="text-center text-secondary mt-4 mb-0">
          Belum punya akun? <a href="register.php" class="fw-semibold">Daftar</a>
        </p>
      </div>

    </div>
  </div>
</div>

<?php
$skripTambahan = ['auth.js'];
include 'includes/footer.php';
?>