<?php
/**
 * produk.php - REST API CRUD produk
 *
 *   GET     produk.php                       daftar semua produk
 *   GET     produk.php?id=1                  detail satu produk
 *   POST    produk.php                       tambah produk   (form-data, foto opsional)
 *   POST    produk.php?id=1&_method=PUT      ubah produk     (form-data, foto opsional)
 *   PUT     produk.php?id=1                  ubah produk     (JSON, tanpa foto)
 *   DELETE  produk.php?id=1                  hapus produk (beserta file fotonya)
 *
 * Selalu membalas JSON.
 */
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/koneksi.php';   // menyediakan $database_connection (path benar karena file ini di folder backend/)

// true  = tambah/ubah/hapus wajib login (disarankan)
// false = API terbuka, hanya untuk memudahkan uji sementara
const WAJIB_LOGIN = true;

const FOLDER_FOTO = __DIR__ . '/uploads/';
const MAKS_FOTO   = 2 * 1024 * 1024;   // 2 MB

/* ---------------- fungsi bantu ---------------- */

function balas(int $kode, array $data): void {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}

function gagal(string $kolom, string $pesan): void {
    balas(400, ['sukses' => false, 'kolom' => $kolom, 'pesan' => $pesan]);
}

// JSON dulu; kalau bukan JSON (form-data / urlencoded), baca dari $_POST
function ambilInput(): array {
    $json = json_decode(file_get_contents('php://input'), true);
    return is_array($json) ? $json : $_POST;
}

function urlFoto(?string $foto): ?string {
    if (!$foto) return null;
    $skema  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $folder = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    return $skema . '://' . $_SERVER['HTTP_HOST'] . $folder . '/uploads/' . rawurlencode($foto);
}

function formatProduk(array $r): array {
    return [
        'id'          => (int) $r['id'],
        'nama'        => $r['nama'],
        'kategori'    => $r['kategori'],
        'ukuran'      => $r['ukuran'],
        'bahan'       => $r['bahan'],
        'warna'       => $r['warna'],
        'harga'       => (int) $r['harga'],
        'stok'        => (int) $r['stok'],
        'deskripsi'   => $r['deskripsi'],
        'foto'        => $r['foto'],
        'foto_url'    => urlFoto($r['foto']),
        'dibuat_pada' => $r['dibuat_pada'],
    ];
}

function ambilSatu(PDO $db, int $id): ?array {
    $stmt = $db->prepare('SELECT * FROM produk WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $baris = $stmt->fetch(PDO::FETCH_ASSOC);
    return $baris ?: null;
}

// Memeriksa semua kolom, mengembalikan data yang sudah bersih
function validasi(array $in): array {
    $nama      = trim($in['nama'] ?? '');
    $kategori  = trim($in['kategori'] ?? '');
    $ukuran    = trim($in['ukuran'] ?? '');
    $bahan     = trim($in['bahan'] ?? '');
    $warna     = trim($in['warna'] ?? '');
    $deskripsi = trim($in['deskripsi'] ?? '');

    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) gagal('nama', 'Nama produk harus 3-100 karakter.');
    if ($kategori === '' || mb_strlen($kategori) > 50)  gagal('kategori', 'Kategori wajib dipilih.');
    if (mb_strlen($ukuran) > 50)                        gagal('ukuran', 'Ukuran maksimal 50 karakter.');
    if (mb_strlen($bahan) > 50)                         gagal('bahan', 'Bahan maksimal 50 karakter.');
    if (mb_strlen($warna) > 30)                         gagal('warna', 'Warna maksimal 30 karakter.');

    $harga = filter_var($in['harga'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($harga === false) gagal('harga', 'Harga harus berupa angka bulat lebih dari 0.');

    $stok = filter_var($in['stok'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($stok === false) gagal('stok', 'Stok harus berupa angka bulat, minimal 0.');

    return [
        ':nama' => $nama, ':kategori' => $kategori, ':ukuran' => $ukuran, ':bahan' => $bahan,
        ':warna' => $warna, ':harga' => $harga, ':stok' => $stok, ':deskripsi' => $deskripsi,
    ];
}

function adaFileFoto(): bool {
    return isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE;
}

// Alur: cek error -> cek ukuran -> cek tipe ASLI -> nama unik -> simpan
function simpanFoto(array $f): string {
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
        gagal('foto', 'Ukuran foto maksimal 2 MB.');
    }
    if ($f['error'] !== UPLOAD_ERR_OK) gagal('foto', 'Upload foto gagal, coba lagi.');
    if ($f['size'] > MAKS_FOTO)        gagal('foto', 'Ukuran foto maksimal 2 MB.');

    // Tipe dibaca dari ISI file, bukan dari ekstensi (ekstensi mudah dipalsukan)
    $mime  = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $boleh = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($boleh[$mime])) gagal('foto', 'Foto harus berformat JPG, PNG, atau WEBP.');

    if (!is_dir(FOLDER_FOTO)) mkdir(FOLDER_FOTO, 0755, true);

    $nama = 'pigura_' . bin2hex(random_bytes(8)) . '.' . $boleh[$mime];
    if (!move_uploaded_file($f['tmp_name'], FOLDER_FOTO . $nama)) {
        balas(500, ['sukses' => false, 'pesan' => 'Foto tidak dapat disimpan di server.']);
    }
    return $nama;
}

function hapusFileFoto(?string $foto): void {
    if (!$foto) return;
    $jalur = FOLDER_FOTO . basename($foto);   // basename: cegah jalur aneh
    if (is_file($jalur)) unlink($jalur);
}

/* ---------------- tentukan metode & hak akses ---------------- */

$method = $_SERVER['REQUEST_METHOD'];
// Form-data tidak terbaca pada PUT asli, jadi POST + ?_method=PUT dianggap PUT
if ($method === 'POST' && strtoupper($_GET['_method'] ?? '') === 'PUT') {
    $method = 'PUT';
}
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($method !== 'GET' && WAJIB_LOGIN) {
    if (!isset($_SESSION['user_id'])) {
        balas(401, ['sukses' => false, 'pesan' => 'Silakan login terlebih dahulu.']);
    }
    // Hanya admin & staff yang boleh tambah/ubah/hapus
    if (!in_array($_SESSION['role'] ?? '', ['admin', 'staff'], true)) {
        balas(403, ['sukses' => false, 'pesan' => 'Anda tidak punya hak akses untuk aksi ini.']);
    }
}

/* ---------------- proses ---------------- */

try {
    switch ($method) {

        // ===== READ =====
        case 'GET':
            if ($id > 0) {
                $baris = ambilSatu($database_connection, $id);
                if (!$baris) balas(404, ['sukses' => false, 'pesan' => 'Produk tidak ditemukan.']);
                balas(200, ['sukses' => true, 'data' => formatProduk($baris)]);
            }
            $stmt = $database_connection->query('SELECT * FROM produk ORDER BY id DESC');
            $data = array_map('formatProduk', $stmt->fetchAll(PDO::FETCH_ASSOC));
            balas(200, ['sukses' => true, 'jumlah' => count($data), 'data' => $data]);

        // ===== CREATE =====
        case 'POST':
            $data = validasi(ambilInput());
            $foto = adaFileFoto() ? simpanFoto($_FILES['foto']) : null;

            try {
                $stmt = $database_connection->prepare(
                    'INSERT INTO produk (nama, kategori, ukuran, bahan, warna, harga, stok, deskripsi, foto)
                     VALUES (:nama, :kategori, :ukuran, :bahan, :warna, :harga, :stok, :deskripsi, :foto)'
                );
                $stmt->execute($data + [':foto' => $foto]);
            } catch (PDOException $e) {
                hapusFileFoto($foto);   // batalkan foto yang sudah terlanjur tersimpan
                throw $e;
            }

            $baru = ambilSatu($database_connection, (int) $database_connection->lastInsertId());
            balas(201, ['sukses' => true, 'pesan' => 'Produk berhasil ditambahkan.', 'data' => formatProduk($baru)]);

        // ===== UPDATE =====
        case 'PUT':
            if ($id <= 0) balas(400, ['sukses' => false, 'pesan' => 'Parameter id wajib diisi.']);
            $lama = ambilSatu($database_connection, $id);
            if (!$lama) balas(404, ['sukses' => false, 'pesan' => 'Produk tidak ditemukan.']);

            $data = validasi(ambilInput());
            $foto = $lama['foto'];
            $fotoBaru = adaFileFoto() ? simpanFoto($_FILES['foto']) : null;
            if ($fotoBaru) $foto = $fotoBaru;

            try {
                $stmt = $database_connection->prepare(
                    'UPDATE produk SET nama = :nama, kategori = :kategori, ukuran = :ukuran, bahan = :bahan,
                            warna = :warna, harga = :harga, stok = :stok, deskripsi = :deskripsi, foto = :foto
                     WHERE id = :id'
                );
                $stmt->execute($data + [':foto' => $foto, ':id' => $id]);
            } catch (PDOException $e) {
                hapusFileFoto($fotoBaru);
                throw $e;
            }

            if ($fotoBaru) hapusFileFoto($lama['foto']);   // foto lama dibuang setelah update sukses

            $baru = ambilSatu($database_connection, $id);
            balas(200, ['sukses' => true, 'pesan' => 'Produk berhasil diperbarui.', 'data' => formatProduk($baru)]);

        // ===== DELETE =====
        case 'DELETE':
            if ($id <= 0) balas(400, ['sukses' => false, 'pesan' => 'Parameter id wajib diisi.']);
            $lama = ambilSatu($database_connection, $id);
            if (!$lama) balas(404, ['sukses' => false, 'pesan' => 'Produk tidak ditemukan.']);

            $stmt = $database_connection->prepare('DELETE FROM produk WHERE id = :id');
            $stmt->execute([':id' => $id]);
            hapusFileFoto($lama['foto']);

            balas(200, ['sukses' => true, 'pesan' => 'Produk berhasil dihapus.']);

        default:
            balas(405, ['sukses' => false, 'pesan' => 'Metode tidak didukung.']);
    }
} catch (PDOException $e) {
    balas(500, ['sukses' => false, 'pesan' => 'Terjadi kesalahan pada database.']);
}