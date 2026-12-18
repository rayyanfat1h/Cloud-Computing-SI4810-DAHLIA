<?php
$active_page = basename($_SERVER['PHP_SELF']);
$badge_class = SERVER_ID === '1' ? 'node-1' : (SERVER_ID === '2' ? 'node-2' : 'node-other');

if (!function_exists('getInitials')) {
    function getInitials(string $name): string {
        $parts = preg_split('/\s+/', trim($name));
        $initials = strtoupper(substr($parts[0] ?? '', 0, 1));
        if (count($parts) > 1) {
            $initials .= strtoupper(substr($parts[1], 0, 1));
        }
        return $initials ?: '?';
    }
}

if (!function_exists('getMemberPhotoSrc')) {
    function getMemberPhotoSrc(?string $foto): ?string {
        if (!$foto) {
            return null;
        }
        if (str_starts_with($foto, 'data:image/') || str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
            return $foto;
        }
        $safe_file = basename($foto);
        $path = 'assets/img/' . $safe_file;
        return file_exists(__DIR__ . '/../' . $path) ? $path : null;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'CloudPortal', ENT_QUOTES, 'UTF-8') ?> // Komputasi Awan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-inner">
        <a href="index.php" class="brand">
            <span class="brand-mark">EC2://</span>
            <span>CloudPortal</span>
            <span class="server-badge <?= $badge_class ?>">
                <span class="led-dot"></span>
                NODE <?= htmlspecialchars(SERVER_ID, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </a>
        <div class="nav-links">
            <a href="index.php" class="<?= $active_page === 'index.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="anggota.php" class="<?= $active_page === 'anggota.php' ? 'active' : '' ?>">Profil Tim</a>
            <a href="info_server.php" class="<?= $active_page === 'info_server.php' ? 'active' : '' ?>">Informasi Server</a>
            <a href="logout.php" class="logout">Keluar</a>
        </div>
    </div>
</nav>
<main class="container">