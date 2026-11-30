<?php
session_start();
// Kalau sudah login, tidak perlu mendaftar lagi
if (isset($_SESSION['user_id'])) {
    header('Location: ' . (in_array($_SESSION['role'] ?? '', ['admin', 'staff'], true) ? 'dashboard.php' : 'index.php'));
    exit;
}

$judulHalaman = 'Daftar';
$tipeNavbar   = 'none';
$kelasMain    = 'flex-grow-1 d-flex align-items-center';   // isi halaman di tengah layar
include 'includes/header.php';
?>

<div class="container w-100 py-3">
  <div class="card overflow-hidden mx-auto" style="max-width: 1040px;">
    <div class="row g-0">

      <!-- Kiri: visual (disembunyikan di layar kecil) -->
      <div class="col-lg-4 d-none d-lg-flex pk-auth-visual">
        <div>
          <h2 class="h4 mb-2">Mulai kelola PiguraKu.</h2>
          <p class="mb-0">Buat akun untuk mengatur katalog pigura dengan lebih mudah.</p>
        </div>
        <div class="pk-frame-mock" aria-hidden="true">
          <div class="pk-frame-inner"><i class="bi bi-person-plus"></i></div>
        </div>
      </div>

      <!-- Kanan: form (pk-compact = ukuran lebih ringkas di layar besar) -->
      <div class="col-lg-8 p-4 pk-compact">
        <a href="index.php" class="pk-brand text-decoration-none">
          <i class="bi bi-image"></i> PiguraKu
        </a>

        <h1 class="h3 mt-2">Buat akun baru</h1>
        <p class="text-secondary mb-3">Isi data di bawah untuk mendaftar.</p>

        <div id="bannerError" class="pk-error mb-3" role="alert"></div>

        <form id="formDaftar" novalidate>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="nama" class="form-label">Nama lengkap</label>
              <input type="text" class="form-control" id="nama" name="nama"
                     placeholder="Nama kamu" autocomplete="name">
              <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6">
              <label for="email" class="form-label">Alamat email</label>
              <input type="email" class="form-control" id="email" name="email"
                     placeholder="nama@piguraku.id" autocomplete="email">
              <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6">
              <label for="password" class="form-label">Kata sandi</label>
              <div class="input-group">
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Minimal 6 karakter" autocomplete="new-password">
                <button class="btn btn-outline-primary tombol-lihat" type="button"
                        data-target="password" aria-label="Tampilkan atau sembunyikan kata sandi">
                  <i class="bi bi-eye"></i>
                </button>
                <div class="invalid-feedback"></div>
              </div>
            </div>

            <div class="col-md-6">
              <label for="konfirmasi" class="form-label">Ulangi kata sandi</label>
              <div class="input-group">
                <input type="password" class="form-control" id="konfirmasi" name="konfirmasi"
                       placeholder="Ketik ulang kata sandi" autocomplete="new-password">
                <button class="btn btn-outline-primary tombol-lihat" type="button"
                        data-target="konfirmasi" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
                  <i class="bi bi-eye"></i>
                </button>
                <div class="invalid-feedback"></div>
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-primary w-100" id="tombolDaftar">
            Daftar
          </button>
        </form>

        <p class="text-center text-secondary mt-3 mb-0">
          Sudah punya akun? <a href="login.php" class="fw-semibold">Masuk</a>
        </p>
      </div>

    </div>
  </div>
</div>

<?php
$skripTambahan = ['auth.js'];
include 'includes/footer.php';
?>