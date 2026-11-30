<?php
require_once __DIR__ . '/../backend/config/koneksi.php';
require_once __DIR__ . '/includes/fungsi.php';

$tipeNavbar = 'publik';

/* ---------- baca ?id= dari alamat, lalu cari produknya ---------- */
$id     = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$p      = null;
$lainnya = [];

try {
    if ($id !== false) {
        $stmt = $database_connection->prepare('SELECT * FROM produk WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $p = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    if ($p) {
        // Produk lain: kategori yang sama didahulukan
        $stmt = $database_connection->prepare(
            'SELECT * FROM produk WHERE id <> :id ORDER BY (kategori = :kat) DESC, id DESC LIMIT 3'
        );
        $stmt->execute([':id' => $p['id'], ':kat' => $p['kategori']]);
        $lainnya = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $ex) {
    $p = null;
}

/* ---------- produk tidak ditemukan ---------- */
if (!$p) {
    http_response_code(404);
    $judulHalaman = 'Produk tidak ditemukan';
    include 'includes/header.php';
    ?>
    <div class="container py-5 text-center">
      <i class="bi bi-emoji-frown pk-kosong-ikon"></i>
      <h1 class="h4 mt-3">Produk tidak ditemukan</h1>
      <p class="text-secondary">Produk yang kamu cari tidak ada atau sudah dihapus.</p>
      <a href="index.php#koleksi" class="btn btn-primary">Kembali ke koleksi</a>
    </div>
    <?php
    include 'includes/footer.php';
    exit;
}

$judulHalaman = $p['nama'];
$foto         = urlFoto($p['foto']);
include 'includes/header.php';
?>

<div class="container py-4">

  <!-- Jejak halaman -->
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
      <li class="breadcrumb-item"><a href="index.php#koleksi">Koleksi</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e($p['nama']) ?></li>
    </ol>
  </nav>

  <div class="row g-4">
    <!-- Foto -->
    <div class="col-lg-6">
      <div class="card overflow-hidden">
        <div class="pk-gambar-produk pk-gambar-detail">
          <?php if ($foto): ?>
            <img src="<?= e($foto) ?>" alt="<?= e($p['nama']) ?>">
          <?php else: ?>
            <div class="pk-gambar-kosong"><i class="bi bi-image"></i></div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Informasi -->
    <div class="col-lg-6">
      <span class="badge pk-badge-kategori mb-2"><?= e($p['kategori']) ?></span>
      <h1 class="h3 mb-2"><?= e($p['nama']) ?></h1>
      <div class="d-flex align-items-center gap-3 mb-3">
        <span class="h4 mb-0 pk-harga"><?= rupiah((int) $p['harga']) ?></span>
        <?= badgeStok((int) $p['stok']) ?>
      </div>

      <?php if (trim((string) $p['deskripsi']) !== ''): ?>
        <p class="text-secondary"><?= nl2br(e($p['deskripsi'])) ?></p>
      <?php endif; ?>

      <h2 class="h6 mt-4">Spesifikasi</h2>
      <dl class="row pk-spesifikasi mb-4">
        <dt class="col-4">Ukuran</dt>   <dd class="col-8"><?= e($p['ukuran'] ?: '-') ?></dd>
        <dt class="col-4">Bahan</dt>    <dd class="col-8"><?= e($p['bahan'] ?: '-') ?></dd>
        <dt class="col-4">Warna</dt>    <dd class="col-8"><?= e($p['warna'] ?: '-') ?></dd>
        <dt class="col-4">Kategori</dt> <dd class="col-8"><?= e($p['kategori']) ?></dd>
        <dt class="col-4">Stok</dt>     <dd class="col-8"><?= (int) $p['stok'] ?> buah</dd>
      </dl>

      <div class="d-flex flex-wrap gap-2">
        <a href="index.php#kontak" class="btn btn-primary"><i class="bi bi-chat-dots"></i> Hubungi untuk memesan</a>
        <a href="index.php#koleksi" class="btn btn-outline-primary"><i class="bi bi-arrow-left"></i> Kembali ke koleksi</a>
      </div>
    </div>
  </div>

  <!-- Produk lainnya -->
  <?php if (count($lainnya) > 0): ?>
    <h2 class="h5 mt-5 mb-3">Produk lainnya</h2>
    <div class="row g-3">
      <?php foreach ($lainnya as $l): ?>
        <div class="col-12 col-sm-6 col-lg-4"><?= kartuProduk($l) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
<?php
$skripTambahan = ['auth.js'];
include 'includes/footer.php';
?>