<?php
/**
 * header.php
 * Dipanggil di PALING ATAS setiap halaman: include 'includes/header.php';
 *
 * Variabel yang boleh diisi SEBELUM include (semua opsional):
 *   $judulHalaman = 'Masuk';        // judul tab browser
 *   $tipeNavbar   = 'publik';       // 'publik' | 'admin' | 'none'
 *   $kelasMain    = '...';          // class untuk <main> (mis. memusatkan isi secara vertikal)
 */

$judulHalaman = $judulHalaman ?? 'Beranda';
$tipeNavbar   = $tipeNavbar   ?? 'publik';
$kelasMain    = $kelasMain    ?? 'flex-grow-1';   // isi 'flex-grow-1 d-flex align-items-center' untuk memusatkan isi

// Session dibutuhkan untuk tahu apakah pengunjung sudah login (tombol di navbar)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$sudahLogin = isset($_SESSION['user_id']);

// Nama file yang sedang dibuka, dipakai untuk menandai menu aktif
$halamanAktif = basename($_SERVER['PHP_SELF']);

// Jalur dasar aset (semua halaman ada di folder view/, jadi sama untuk semuanya)
$base = 'asset/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($judulHalaman) ?> | PiguraKu</title>

  <!-- Bootstrap 5 (framework CSS) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Font dari desain Stitch: Plus Jakarta Sans (judul) + Inter (isi) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <!-- CSS khusus PiguraKu (dimuat terakhir supaya menimpa bawaan Bootstrap) -->
  <link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<?php include __DIR__ . '/navbar.php'; ?>

<main class="<?= $kelasMain ?>">