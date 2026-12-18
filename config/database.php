<?php
// Konfigurasi Database MySQL
// Di EC2 nanti, ubah DB_HOST ke Private IP instance Database Server (misal: 172.31.xx.xx)
$db_host = getenv('DB_HOST') ?: '172.31.33.101';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_NAME') ?: 'db_dahlia';
$db_user = getenv('DB_USER') ?: 'admin_dahlia';
$db_pass = getenv('DB_PASS') ?: 'PasswordKuat123!';

try {
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    die("Koneksi Database Gagal: " . htmlspecialchars($e->getMessage()));
}


// Penanda Instance untuk Pengujian Load Balancer
// Di Webserver 1 set menjadi '1', di Webserver 2 set menjadi '2'
// (Atau atur lewat SetEnv SERVER_ID 1 di konfigurasi Apache/Nginx)
define('SERVER_ID', getenv('SERVER_ID') ?: '1');
define('SERVER_HOSTNAME', gethostname());
define('SERVER_IP', $_SERVER['SERVER_ADDR'] ?? '127.0.0.1');
?>