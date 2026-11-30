<?php
/**
 * auth.php - endpoint akun
 *
 *   POST  auth.php?aksi=login    {"email","password"}
 *   POST  auth.php?aksi=daftar   {"nama","email","password","konfirmasi"}
 *   POST  auth.php?aksi=keluar
 *
 * Selalu membalas JSON.
 */
session_start();
header('Content-Type: application/json; charset=utf-8');

// koneksi.php harus menyediakan variabel $database_connection (PDO)
// dan TIDAK boleh ada echo di dalamnya.
require_once __DIR__ . '/config/koneksi.php';

function balas(int $kode, array $data): void {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    balas(405, ['sukses' => false, 'pesan' => 'Gunakan metode POST.']);
}

$aksi = $_GET['aksi'] ?? '';

// Baca data kiriman: JSON dulu, kalau bukan JSON baca dari form (form-data / urlencoded)
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

/* ================= LOGIN ================= */
if ($aksi === 'login') {
    $email    = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    

    if ($email === '' || $password === '') {
        balas(400, ['sukses' => false, 'pesan' => 'Email dan kata sandi wajib diisi.']);
    }

    try {
        $stmt = $database_connection->prepare(
            'SELECT id, nama, email, password, role FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        balas(500, ['sukses' => false, 'pesan' => 'Terjadi kesalahan pada database.']);
    }

    // Pesan sengaja sama untuk "email tidak ada" dan "password salah"
    if (!$user || !password_verify($password, $user['password'])) {
        balas(401, ['sukses' => false, 'pesan' => 'Email atau kata sandi tidak sesuai.']);
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama']    = $user['nama'];
    $_SESSION['role']    = $user['role']; 

    balas(200, ['sukses' => true, 'pesan' => 'Login berhasil.', 'nama' => $user['nama'], 'role'   => $user['role']  ]);
}

/* ================= DAFTAR ================= */
if ($aksi === 'daftar') {
    $nama       = trim($input['nama'] ?? '');
    $email      = trim($input['email'] ?? '');
    $password   = $input['password'] ?? '';
    $konfirmasi = $input['konfirmasi'] ?? '';

    // Validasi di server (jaga-jaga kalau JavaScript dilewati).
    // "kolom" memberi tahu JS kolom mana yang bermasalah.
    if ($nama === '' || $email === '' || $password === '' || $konfirmasi === '') {
        balas(400, ['sukses' => false, 'pesan' => 'Semua kolom wajib diisi.']);
    }
    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
        balas(400, ['sukses' => false, 'kolom' => 'nama', 'pesan' => 'Nama harus 3-100 karakter.']);
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        balas(400, ['sukses' => false, 'kolom' => 'email', 'pesan' => 'Format email belum benar.']);
    }
    if (strlen($password) < 6) {
        balas(400, ['sukses' => false, 'kolom' => 'password', 'pesan' => 'Kata sandi minimal 6 karakter.']);
    }
    if ($password !== $konfirmasi) {
        balas(400, ['sukses' => false, 'kolom' => 'konfirmasi', 'pesan' => 'Konfirmasi kata sandi tidak sama.']);
    }

    try {
        // Email harus unik
        $cek = $database_connection->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $cek->execute([':email' => $email]);
        if ($cek->fetch()) {
            balas(409, ['sukses' => false, 'kolom' => 'email', 'pesan' => 'Email sudah terdaftar.']);
        }

        // Password di-hash sebelum disimpan, tidak pernah disimpan sebagai teks biasa
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $simpan = $database_connection->prepare(
            "INSERT INTO users (nama, email, password, role) VALUES (:nama, :email, :password, 'customer')"
        );
        $simpan->execute([':nama' => $nama, ':email' => $email, ':password' => $hash]);
    } catch (PDOException $e) {
        // 23000 = pelanggaran UNIQUE (dua orang mendaftar dengan email sama di saat bersamaan)
        if ($e->getCode() === '23000') {
            balas(409, ['sukses' => false, 'kolom' => 'email', 'pesan' => 'Email sudah terdaftar.']);
        }
        balas(500, ['sukses' => false, 'pesan' => 'Terjadi kesalahan pada database.']);
    }

    balas(201, ['sukses' => true, 'pesan' => 'Akun berhasil dibuat.']);
}

/* ================= KELUAR ================= */
if ($aksi === 'keluar') {
    $_SESSION = [];
    session_destroy();
    balas(200, ['sukses' => true, 'pesan' => 'Anda sudah keluar.']);
}

balas(400, ['sukses' => false, 'pesan' => 'Aksi tidak dikenal.']);