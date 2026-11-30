<?php
require_once __DIR__ . '/../backend/config/koneksi.php';   // menyediakan $database_connection
require_once __DIR__ . '/includes/fungsi.php';

$judulHalaman = 'Beranda';
$tipeNavbar   = 'publik';

// Data kontak (contoh/dummy, ganti sesuai kebutuhan)
$kontak = [
    'email'  => 'halo@piguraku.id',
    'wa'     => '0812-3456-7890',
    'jam'    => 'Senin - Sabtu, 09.00 - 17.00 WIB',
    'alamat' => 'Jl. Contoh No. 12, Bandung',
];

/* ---------- ambil produk dari database ---------- */
$produk          = [];
$kategoriAda     = [];
$galat           = false;
$kategoriDipilih = $_GET['kategori'] ?? '';

try {
    $kategoriAda = $database_connection
        ->query('SELECT DISTINCT kategori FROM produk ORDER BY kategori')
        ->fetchAll(PDO::FETCH_COLUMN);

    // Hanya terima kategori yang memang ada (menolak isian aneh di alamat URL)
    if (!in_array($kategoriDipilih, $kategoriAda, true)) {
        $kategoriDipilih = '';
    }

    if ($kategoriDipilih !== '') {
        $stmt = $database_connection->prepare('SELECT * FROM produk WHERE kategori = :k ORDER BY id DESC');
        $stmt->execute([':k' => $kategoriDipilih]);
    } else {
        $stmt = $database_connection->query('SELECT * FROM produk ORDER BY id DESC');
    }
    $produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    $galat = true;
}

include 'includes/header.php';
?>

<!-- ============ HERO ============ -->
<section class="pk-hero">
  <div class="container py-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="badge pk-badge-kategori mb-3">Toko pigura online</span>
        <h1 class="mb-3">Bingkai yang membuat kenangan terlihat lebih berarti.</h1>
        <p class="lead text-secondary mb-4">
          PiguraKu menyediakan pigura untuk foto, sertifikat, poster, dan lukisan
          dengan pilihan ukuran, bahan, dan warna yang rapi.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="#koleksi" class="btn btn-primary">Lihat Koleksi</a>
          <a href="#tentang" class="btn btn-outline-primary">Tentang Kami</a>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-flex justify-content-center">
        <div class="pk-frame-mock pk-frame-besar" aria-hidden="true">
          <div class="pk-frame-inner"><i class="bi bi-image"></i></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ TENTANG ============ -->
<section id="tentang" class="py-5">
  <div class="container">
    <div class="text-center mx-auto mb-4" style="max-width: 640px;">
      <h2 class="h3">Tentang PiguraKu</h2>
      <p class="text-secondary mb-0">
        PiguraKu adalah toko pigura yang membantu pelanggan menemukan bingkai yang pas
        untuk setiap momen, dari foto keluarga sampai sertifikat penting.
      </p>
    </div>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="card h-100"><div class="card-body">
          <span class="pk-stat-ikon mb-3"><i class="bi bi-bounding-box"></i></span>
          <h3 class="h6">Beragam ukuran</h3>
          <p class="text-secondary mb-0">Dari 4R hingga A3 dan 40x60 cm, untuk foto, sertifikat, poster, dan lukisan.</p>
        </div></div>
      </div>
      <div class="col-md-4">
        <div class="card h-100"><div class="card-body">
          <span class="pk-stat-ikon mb-3"><i class="bi bi-tree"></i></span>
          <h3 class="h6">Bahan pilihan</h3>
          <p class="text-secondary mb-0">Kayu dan aluminium dengan hasil akhir yang kuat, rapi, dan nyaman dipandang.</p>
        </div></div>
      </div>
      <div class="col-md-4">
        <div class="card h-100"><div class="card-body">
          <span class="pk-stat-ikon mb-3"><i class="bi bi-box-seam"></i></span>
          <h3 class="h6">Dikemas aman</h3>
          <p class="text-secondary mb-0">Pigura dikemas berlapis agar kaca dan sudutnya terlindungi selama pengiriman.</p>
        </div></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ KOLEKSI ============ -->
<section id="koleksi" class="py-5 pk-seksi-terang">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div>
        <h2 class="h3 mb-1">Koleksi Pigura</h2>
        <p class="text-secondary mb-0">Pilih salah satu untuk melihat detailnya.</p>
      </div>

      <!-- Filter kategori -->
      <div class="d-flex flex-wrap gap-2" aria-label="Filter kategori">
        <a class="pk-chip<?= $kategoriDipilih === '' ? ' aktif' : '' ?>" href="index.php#koleksi">Semua</a>
        <?php foreach ($kategoriAda as $k): ?>
          <a class="pk-chip<?= $kategoriDipilih === $k ? ' aktif' : '' ?>"
             href="index.php?kategori=<?= urlencode($k) ?>#koleksi"><?= e($k) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($galat): ?>
      <div class="pk-error tampil" role="alert">Produk belum dapat ditampilkan. Pastikan database sudah menyala.</div>

    <?php elseif (count($produk) === 0): ?>
      <div class="text-center text-secondary py-5">
        <i class="bi bi-image pk-kosong-ikon"></i>
        <p class="mt-2 mb-0">Belum ada produk pada kategori ini.</p>
      </div>

    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($produk as $p): ?>
          <div class="col-12 col-sm-6 col-lg-4 col-xl-3"><?= kartuProduk($p) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============ CARA PEMESANAN ============ -->
<section id="cara-pesan" class="py-5">
  <div class="container">
    <h2 class="h3 text-center mb-4">Cara Pemesanan</h2>
    <div class="row g-3">
      <div class="col-md-4 text-center">
        <span class="pk-langkah-no">1</span>
        <h3 class="h6 mt-3">Pilih pigura</h3>
        <p class="text-secondary mb-0">Lihat koleksi, lalu buka detail untuk mengetahui ukuran, bahan, dan harga.</p>
      </div>
      <div class="col-md-4 text-center">
        <span class="pk-langkah-no">2</span>
        <h3 class="h6 mt-3">Hubungi kami</h3>
        <p class="text-secondary mb-0">Sampaikan produk yang dipilih atau ukuran khusus yang kamu butuhkan.</p>
      </div>
      <div class="col-md-4 text-center">
        <span class="pk-langkah-no">3</span>
        <h3 class="h6 mt-3">Pesanan diproses</h3>
        <p class="text-secondary mb-0">Pigura disiapkan, dikemas aman, lalu dikirim ke alamatmu.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ KONTAK ============ -->
<section id="kontak" class="py-5 pk-seksi-terang">
  <div class="container">
    <div class="card mx-auto" style="max-width: 720px;">
      <div class="card-body p-4">
        <h2 class="h4 mb-3">Hubungi Kami</h2>
        <ul class="list-unstyled mb-0 d-grid gap-2">
          <li><i class="bi bi-envelope me-2 pk-ikon-kontak"></i><?= e($kontak['email']) ?></li>
          <li><i class="bi bi-whatsapp me-2 pk-ikon-kontak"></i><?= e($kontak['wa']) ?></li>
          <li><i class="bi bi-clock me-2 pk-ikon-kontak"></i><?= e($kontak['jam']) ?></li>
          <li><i class="bi bi-geo-alt me-2 pk-ikon-kontak"></i><?= e($kontak['alamat']) ?></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php 
$skripTambahan = ['auth.js'];
include 'includes/footer.php'; 
?>