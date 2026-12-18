<?php
require_once 'includes/auth_check.php';
require_once 'config/database.php';

$total_anggota = (int) $pdo->query('SELECT COUNT(*) FROM anggota')->fetchColumn();
$anggota_list = $pdo->query('SELECT nim, nama_lengkap, hobi, foto FROM anggota ORDER BY id ASC')->fetchAll();

$page_title = 'Dashboard';
require_once 'includes/header.php';
?>

<div class="page-header">
    <div>
        <span class="page-kicker">CONTROL PANEL // V2.0</span>
        <h1>Halo, <?= htmlspecialchars($_SESSION['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Monitoring ringkas webserver multi-instance, Load Balancer, dan Database Server MySQL.</p>
    </div>
    <a href="anggota.php" class="btn btn-primary">Buka Profil Tim &rarr;</a>
</div>

<div class="grid grid-3" style="margin-bottom: 1.5rem;">
    <div class="card">
        <div class="card-bar <?= SERVER_ID === '1' ? 'bar-teal' : 'bar-yellow' ?>">
            <div class="win-dots"><span></span><span></span><span></span></div>
            <span>ACTIVE_NODE</span>
        </div>
        <div class="card-body">
            <div class="stat-label">Webserver Aktif</div>
            <div class="stat-value">SERVER <?= htmlspecialchars(SERVER_ID, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-sub">HOST: <?= htmlspecialchars(SERVER_HOSTNAME, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-bar bar-yellow">
            <div class="win-dots"><span></span><span></span><span></span></div>
            <span>TEAM_DAHLIA</span>
        </div>
        <div class="card-body">
            <div class="stat-label">Total Anggota</div>
            <div class="stat-value"><?= $total_anggota ?> Orang</div>
            <div class="stat-sub">Tersimpan di MySQL Server</div>
        </div>
    </div>

    <div class="card">
        <div class="card-bar bar-dark">
            <div class="win-dots"><span></span><span></span><span></span></div>
            <span>DB_LINK</span>
        </div>
        <div class="card-body">
            <div class="stat-label">Status Database</div>
            <div class="stat-value" style="color: var(--server-1);">ONLINE</div>
            <div class="stat-sub">TARGET: <?= htmlspecialchars($db_host, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-bar">
        <div class="win-dots"><span></span><span></span><span></span></div>
        <span>CLOUD_TOPOLOGY_LIVE.MAP</span>
    </div>
    <div class="card-body">
        <div class="topo-flow">
            <div class="topo-box">
                <strong>CLIENT</strong>
                <span>Browser User</span>
            </div>
            <div class="topo-arrow">&rarr;</div>
            <div class="topo-box" style="background:var(--yellow);">
                <strong>LOAD BALANCER</strong>
                <span>Distribusi Traffic</span>
            </div>
            <div class="topo-arrow">&rarr;</div>
            <div class="topo-box <?= SERVER_ID === '1' ? 'active-node-1' : '' ?>">
                <strong>EC2 SERVER 1</strong>
                <span><?= SERVER_ID === '1' ? '● MERESPONS' : 'Standby' ?></span>
            </div>
            <div class="topo-box <?= SERVER_ID === '2' ? 'active-node-2' : '' ?>">
                <strong>EC2 SERVER 2</strong>
                <span><?= SERVER_ID === '2' ? '● MERESPONS' : 'Standby' ?></span>
            </div>
            <div class="topo-arrow">&rarr;</div>
            <div class="topo-box" style="background:var(--ink); color:#fff;">
                <strong style="color:var(--yellow);">MYSQL SERVER</strong>
                <span>Integrated DB</span>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-bar">
            <div class="win-dots"><span></span><span></span><span></span></div>
            <span>ANGGOTA_KELOMPOK.LST</span>
        </div>
        <div class="card-body" style="gap:0.85rem;">
            <?php foreach ($anggota_list as $row): ?>
                <?php $photo = getMemberPhotoSrc($row['foto']); ?>
                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.85rem; padding-bottom:0.75rem; border-bottom:1.5px dashed #c8bfb0;">
                    <div style="display:flex; align-items:center; gap:0.75rem;">
                        <div class="photo-mini">
                            <?php if ($photo): ?>
                                <img src="<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($row['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php else: ?>
                                <?= htmlspecialchars(getInitials($row['nama_lengkap']), ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div style="font-weight:700; line-height:1.25;"><?= htmlspecialchars($row['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="mono" style="font-size:0.76rem; color:var(--muted);">NIM: <?= htmlspecialchars($row['nim'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>
                    <span class="pill pill-teal"><?= htmlspecialchars($row['hobi'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-bar bar-accent">
            <div class="win-dots"><span></span><span></span><span></span></div>
            <span>DEMO_CHECKLIST.TXT</span>
        </div>
        <div class="card-body" style="justify-content:space-between; gap:1rem;">
            <div>
                <h2 style="font-size:1.15rem; margin-bottom:0.65rem;">Skenario Pengujian Presentasi</h2>
                <ul style="padding-left:1.2rem; display:grid; gap:0.45rem; font-size:0.92rem; color:var(--muted);">
                    <li>Buka halaman <strong>Informasi Server</strong> lalu klik <em>Refresh Request</em> untuk melihat perpindahan antara <strong>NODE 1</strong> dan <strong>NODE 2</strong>.</li>
                    <li>Edit profil atau unggah foto anggota pada <strong>Profil Tim</strong> — karena foto tersimpan langsung di MySQL, perubahan langsung sinkron di semua instance EC2.</li>
                    <li>Endpoint <code>/health.php</code> mengembalikan status <code>200 OK</code> khusus untuk Health Check Load Balancer.</li>
                </ul>
            </div>
            <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
                <a href="info_server.php" class="btn btn-yellow">Buka Informasi Server</a>
                <a href="anggota.php" class="btn">Kelola Profil & Foto</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>