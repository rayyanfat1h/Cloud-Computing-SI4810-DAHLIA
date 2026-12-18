<?php
require_once 'config/database.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Akses ditolak: username atau password salah.';
        }
    }
}

$badge_class = SERVER_ID === '1' ? 'node-1' : (SERVER_ID === '2' ? 'node-2' : 'node-other');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login // CloudPortal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="card auth-card">
        <div class="card-bar bar-dark">
            <div class="win-dots"><span></span><span></span><span></span></div>
            <span>AUTH_GATEWAY.EXE</span>
        </div>
        <div class="card-body">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.75rem; margin-bottom:1.35rem;">
                <div>
                    <span class="page-kicker">Komputasi Awan</span>
                    <h1 style="font-size:1.55rem; line-height:1.15;">Masuk Portal</h1>
                </div>
                <span class="server-badge <?= $badge_class ?>">
                    <span class="led-dot"></span>
                    NODE <?= htmlspecialchars(SERVER_ID, ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="admin" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Masuk Sistem &rarr;</button>
            </form>

            <div class="mono" style="margin-top:1.25rem; padding-top:0.85rem; border-top:2px dashed #c8bfb0; font-size:0.74rem; color:var(--muted); display:flex; justify-content:space-between;">
                <span>HOST: <?= htmlspecialchars(SERVER_HOSTNAME, ENT_QUOTES, 'UTF-8') ?></span>
                <span>DB: MYSQL</span>
            </div>
        </div>
    </div>
</div>
</body>
</html>