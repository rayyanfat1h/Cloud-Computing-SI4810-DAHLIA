<?php
require_once 'includes/auth_check.php';
require_once 'config/database.php';

$db_info = $pdo->query('SELECT VERSION() AS versi, @@hostname AS db_hostname, DATABASE() AS db_name')->fetch();
$hero_class = SERVER_ID === '1' ? 'node-1' : (SERVER_ID === '2' ? 'node-2' : 'node-other');
$forwarded_for = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? 'Direct Access (Belum lewat LB)';

$page_title = 'Informasi Server';
require_once 'includes/header.php';
?>

<div class="page-header">
    <div>
        <span class="page-kicker">LOAD_BALANCER_DIAGNOSTICS</span>
        <h1>Telemetry Instance & Database</h1>
        <p>Tekan tombol refresh berulang kali untuk memverifikasi distribusi traffic antar Webserver.</p>
    </div>
    <a href="info_server.php?t=<?= time() ?>" class="btn btn-primary">&#x21bb; Refresh Request</a>
</div>

<div class="crt-hero <?= $hero_class ?>">
    <div class="mono" style="font-size:0.78rem; letter-spacing:0.12em; opacity:0.8;">
        // ACTIVE_RESPONDER_DETECTED
    </div>
    <div class="big-num">SERVER <?= htmlspecialchars(SERVER_ID, ENT_QUOTES, 'UTF-8') ?></div>
    <div class="mono" style="font-size:0.86rem; opacity:0.9;">
        HOSTNAME: <?= htmlspecialchars(SERVER_HOSTNAME, ENT_QUOTES, 'UTF-8') ?> &middot; IP: <?= htmlspecialchars(SERVER_IP, ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-bar bar-yellow">
            <div class="win-dots"><span></span><span></span><span></span></div>
            <span>WEBSERVER_INSTANCE.SYS</span>
        </div>
        <div class="card-body">
            <table class="info-table">
                <tr><th>Server ID</th><td>NODE <?= htmlspecialchars(SERVER_ID, ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><th>Hostname</th><td><?= htmlspecialchars(SERVER_HOSTNAME, ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><th>Server IP</th><td><?= htmlspecialchars(SERVER_IP, ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><th>X-Forwarded-For</th><td><?= htmlspecialchars($forwarded_for, ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><th>PHP Engine</th><td>PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><th>Server Time</th><td><?= date('d M Y, H:i:s') ?></td></tr>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-bar bar-dark">
            <div class="win-dots"><span></span><span></span><span></span></div>
            <span>DATABASE_SERVER.SQL</span>
        </div>
        <div class="card-body">
            <table class="info-table">
                <tr><th>Connection</th><td style="color:var(--server-1);">CONNECTED (PDO)</td></tr>
                <tr><th>DB Host Target</th><td><?= htmlspecialchars($db_host, ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><th>DB Hostname</th><td><?= htmlspecialchars($db_info['db_hostname'], ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><th>Database Name</th><td><?= htmlspecialchars($db_info['db_name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><th>MySQL Version</th><td><?= htmlspecialchars($db_info['versi'], ENT_QUOTES, 'UTF-8') ?></td></tr>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>