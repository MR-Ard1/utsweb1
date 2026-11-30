<?php
/**
 * footer.php
 * Dipanggil di PALING BAWAH setiap halaman: include 'includes/footer.php';
 *
 * Variabel opsional SEBELUM include:
 *   $skripTambahan = ['auth.js'];   // file JS khusus halaman, dari asset/js/
 */

// ====== ISI DENGAN DATA ASLI KAMU (format soal: NPM_NAMA MAHASISWA_KELAS) ======
$npm   = '25552011323';
$nama  = 'Muhamad Ridwan Ardiansyah';
$kelas = 'TIF RP 24 CID B';
// ================================================================================

$base          = $base          ?? 'asset/';
$skripTambahan = $skripTambahan ?? [];
?>
</main>

<footer class="pk-footer mt-auto">
  <div class="container text-center py-3">
    <small>@Copyright by <?= htmlspecialchars($npm) ?>_<?= htmlspecialchars(strtoupper($nama)) ?>_<?= htmlspecialchars($kelas) ?></small>
  </div>
</footer>

<!-- Bootstrap JS (untuk menu navbar di layar kecil) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php foreach ($skripTambahan as $js): ?>
<script src="<?= $base ?>js/<?= htmlspecialchars($js) ?>"></script>
<?php endforeach; ?>
</body>
</html>