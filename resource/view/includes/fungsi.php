<?php
/**
 * fungsi.php - fungsi bantu yang dipakai index.php dan detail.php
 * Dipanggil dengan: require_once __DIR__ . '/includes/fungsi.php';
 */

// Mengamankan teks sebelum dicetak ke HTML (mencegah XSS)
function e($teks): string {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function rupiah(int $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Alamat foto relatif dari folder view/. Null bila produk belum punya foto
// atau file-nya tidak ada, supaya tidak muncul gambar rusak.
function urlFoto(?string $foto): ?string {
    if (!$foto) return null;
    $nama = basename($foto);
    if (!is_file(__DIR__ . '/../../backend/uploads/' . $nama)) return null;
    return '../backend/uploads/' . rawurlencode($nama);
}

function badgeStok(int $stok): string {
    if ($stok === 0)  return '<span class="badge pk-stok-habis">Habis</span>';
    if ($stok <= 10)  return '<span class="badge pk-stok-menipis">Stok menipis</span>';
    return '<span class="badge pk-stok-aman">Tersedia</span>';
}

// Satu kartu produk. Seluruh kartu bisa diklik menuju detail.php?id=...
function kartuProduk(array $p): string {
    $foto    = urlFoto($p['foto']);
    $rincian = implode(' · ', array_filter([$p['ukuran'], $p['bahan']]));

    ob_start(); ?>
    <div class="card h-100 pk-kartu-produk">
      <div class="pk-gambar-produk">
        <?php if ($foto): ?>
          <img src="<?= e($foto) ?>" alt="<?= e($p['nama']) ?>" loading="lazy">
        <?php else: ?>
          <div class="pk-gambar-kosong"><i class="bi bi-image"></i></div>
        <?php endif; ?>
      </div>
      <div class="card-body d-flex flex-column">
        <span class="badge pk-badge-kategori align-self-start mb-2"><?= e($p['kategori']) ?></span>
        <h3 class="h6 mb-1">
          <a class="stretched-link text-reset text-decoration-none" href="detail.php?id=<?= (int) $p['id'] ?>">
            <?= e($p['nama']) ?>
          </a>
        </h3>
        <small class="text-secondary mb-3"><?= e($rincian ?: '-') ?></small>
        <div class="mt-auto d-flex justify-content-between align-items-center gap-2">
          <span class="fw-bold pk-harga"><?= rupiah((int) $p['harga']) ?></span>
          <?= badgeStok((int) $p['stok']) ?>
        </div>
      </div>
    </div>
    <?php
    return ob_get_clean();
}
// Role yang boleh masuk dashboard & mengelola produk
function bolehKelola(): bool {
    return in_array($_SESSION['role'] ?? '', ['admin', 'staff'], true);
}

function adalahAdmin(): bool {
    return ($_SESSION['role'] ?? '') === 'admin';
}