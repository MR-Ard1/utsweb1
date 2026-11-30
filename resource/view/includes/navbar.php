<?php
/**
 * navbar.php - dipanggil oleh header.php (jangan dipanggil langsung dari halaman)
 *
 * Memakai variabel dari header.php:
 *   $tipeNavbar   'publik' | 'admin' | 'none'
 *   $halamanAktif nama file yang sedang dibuka, mis. 'index.php'
 *   $sudahLogin   true bila ada session login
 */
$tipeNavbar   = $tipeNavbar   ?? 'publik';
$halamanAktif = $halamanAktif ?? basename($_SERVER['PHP_SELF']);
$sudahLogin   = $sudahLogin   ?? false;

// Menu publik: [teks, tujuan, halaman-halaman yang membuat menu ini "aktif"]
$menuPublik = [
    ['Beranda',    'index.php',            ['index.php']],
    ['Koleksi',    'index.php#koleksi',    ['detail.php']],   // detail produk termasuk bagian Koleksi
    ['Tentang',    'index.php#tentang',    []],
    ['Cara Pesan', 'index.php#cara-pesan', []],
    ['Kontak',     'index.php#kontak',     []],
];
?>

<?php if ($tipeNavbar === 'publik'): ?>
  <nav class="navbar navbar-expand-lg pk-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand pk-brand" href="index.php">
        <i class="bi bi-image"></i> PiguraKu
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#menuUtama" aria-controls="menuUtama"
              aria-expanded="false" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuUtama">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php foreach ($menuPublik as [$teks, $tujuan, $halamanTerkait]): ?>
            <?php $aktif = in_array($halamanAktif, $halamanTerkait, true); ?>
            <li class="nav-item">
              <a class="nav-link<?= $aktif ? ' active' : '' ?>" href="<?= htmlspecialchars($tujuan) ?>"
                 <?= $aktif ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($teks) ?></a>
            </li>
          <?php endforeach; ?>
        </ul>

        <div class="d-flex gap-2">
          <?php if ($sudahLogin): ?>
            <?php if (in_array($_SESSION['role'] ?? '', ['admin', 'staff'], true)): ?>
              <a class="btn btn-primary" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <?php else: ?>
              <a class="btn btn-outline-primary" href="login.php" id="tombolKeluar">
              <i class="bi bi-box-arrow-right"></i> Keluar
            </a>
            <?php endif; ?>
          <?php else: ?>
            <a class="btn btn-outline-primary" href="login.php">Masuk</a>
            <a class="btn btn-primary" href="register.php">Daftar</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <script>
    // Di layar kecil: tutup menu setelah salah satu tautan diklik
    document.addEventListener('DOMContentLoaded', function () {
      var menu = document.getElementById('menuUtama');
      document.querySelectorAll('#menuUtama .nav-link').forEach(function (tautan) {
        tautan.addEventListener('click', function () {
          if (menu.classList.contains('show')) {
            bootstrap.Collapse.getOrCreateInstance(menu).hide();
          }
        });
      });
    });
  </script>

<?php elseif ($tipeNavbar === 'admin'): ?>
  <nav class="navbar pk-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand pk-brand" href="dashboard.php">
        <i class="bi bi-image"></i> PiguraKu
        <span class="pk-badge-admin"><?= ($_SESSION['role'] ?? '') === 'admin' ? 'Admin' : 'Staff' ?></span>
      </a>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-primary d-none d-sm-inline-flex align-items-center gap-1" href="index.php" target="_blank" rel="noopener">
          <i class="bi bi-box-arrow-up-right"></i> Lihat situs
        </a>
        <a class="btn btn-outline-primary" href="login.php" id="tombolKeluar">
          <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
      </div>
    </div>
  </nav>
<?php endif; ?>
<?php /* $tipeNavbar = 'none' -> tanpa navbar (cocok untuk login & register) */ ?>