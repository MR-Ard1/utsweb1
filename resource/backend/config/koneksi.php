<?php
/**
 * koneksi.php - koneksi database (PDO)
 * Default di bawah cocok untuk XAMPP/Laragon: user "root", tanpa password.
 * Ubah bila MySQL kamu memakai akun lain.
 */
$database_hostname = '127.0.0.0';
$database_username = 'root';
$database_password = '';
$database_name     = 'piguraku';

try {
    $database_connection = new PDO(
        "mysql:host=$database_hostname;dbname=$database_name;charset=utf8mb4",
        $database_username,
        $database_password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $x) {
    error_log('Koneksi database gagal: ' . $x->getMessage());   // detail hanya di log server
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    die(json_encode([
        'sukses' => false,
        'pesan'  => 'Koneksi database gagal. Pastikan MySQL menyala dan database piguraku sudah diimpor.',
    ]));
}
