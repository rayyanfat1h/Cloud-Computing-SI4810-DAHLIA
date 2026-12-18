<?php
require_once 'includes/auth_check.php';
require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $nim = trim($_POST['nim'] ?? '');
        $nama = trim($_POST['nama_lengkap'] ?? '');
        $ttl = trim($_POST['ttl'] ?? '');
        $hobi = trim($_POST['hobi'] ?? '');
        $makanan = trim($_POST['makanan_favorit'] ?? '');
        $hapus_foto = isset($_POST['hapus_foto']);

        // Proses upload foto (jika ada file baru)
        $uploaded_photo = null;
        $has_new_photo = false;

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Upload foto gagal. Pastikan ukuran file tidak melebihi 2 MB.';
            } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran foto maksimal 2 MB.';
            } else {
                $img_info = @getimagesize($_FILES['foto']['tmp_name']);
                $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

                if ($img_info === false || !in_array($img_info['mime'], $allowed_mimes, true)) {
                    $error = 'Format foto harus JPG, PNG, WEBP, atau GIF.';
                } else {
                    $raw = file_get_contents($_FILES['foto']['tmp_name']);
                    $uploaded_photo = 'data:' . $img_info['mime'] . ';base64,' . base64_encode($raw);
                    $has_new_photo = true;
                }
            }
        }

        if ($error === '' && ($nim === '' || $nama === '' || $ttl === '' || $hobi === '' || $makanan === '')) {
            $error = 'Semua field teks (NIM, Nama, TTL, Hobi, Makanan Favorit) wajib diisi.';
        }

        if ($error === '') {
            try {
                if ($id > 0) {
                    if ($has_new_photo) {
                        $stmt = $pdo->prepare('UPDATE anggota SET nim=?, nama_lengkap=?, ttl=?, hobi=?, makanan_favorit=?, foto=? WHERE id=?');
                        $stmt->execute([$nim, $nama, $ttl, $hobi, $makanan, $uploaded_photo, $id]);
                    } elseif ($hapus_foto) {
                        $stmt = $pdo->prepare('UPDATE anggota SET nim=?, nama_lengkap=?, ttl=?, hobi=?, makanan_favorit=?, foto=NULL WHERE id=?');
                        $stmt->execute([$nim, $nama, $ttl, $hobi, $makanan, $id]);
                    } else {
                        $stmt = $pdo->prepare('UPDATE anggota SET nim=?, nama_lengkap=?, ttl=?, hobi=?, makanan_favorit=? WHERE id=?');
                        $stmt->execute([$nim, $nama, $ttl, $hobi, $makanan, $id]);
                    }
                    header('Location: anggota.php?status=updated');
                    exit;
                } else {
                    $stmt = $pdo->prepare('INSERT INTO anggota (nim, nama_lengkap, ttl, hobi, makanan_favorit, foto) VALUES (?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$nim, $nama, $ttl, $hobi, $makanan, $uploaded_photo]);
                    header('Location: anggota.php?status=added');
                    exit;
                }
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error = 'NIM sudah terdaftar. Gunakan NIM yang berbeda.';
                } else {
                    $error = 'Gagal menyimpan data: ' . $e->getMessage();
                }
            }
        }
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM anggota WHERE id = ?');
            $stmt->execute([$id]);
            header('Location: anggota.php?status=deleted');
            exit;
        }
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM anggota WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit_data = $stmt->fetch();
}

$anggota = $pdo->query('SELECT * FROM anggota ORDER BY id ASC')->fetchAll();

$page_title = 'Profil Tim';
require_once 'includes/header.php';
?>

<div class="page-header">
    <div>
        <span class="page-kicker">TEAM_DATABASE // MYSQL</span>
        <h1>Profil Anggota Kelompok</h1>
        <p>Kartu identitas anggota lengkap dengan NIM, foto, dan data personal langsung dari Database Server.</p>
    </div>
    <a href="#form-anggota" class="btn btn-yellow">+ Tambah / Edit Data</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if (isset($_GET['status'])): ?>
    <div class="alert alert-success">
        <?php
        if ($_GET['status'] === 'added') echo 'Anggota baru berhasil disimpan ke Database Server.';
        elseif ($_GET['status'] === 'updated') echo 'Profil & foto anggota berhasil diperbarui.';
        elseif ($_GET['status'] === 'deleted') echo 'Data anggota berhasil dihapus.';
        ?>
    </div>
<?php endif; ?>

<div class="grid grid-2" style="margin-bottom: 2.25rem;">
    <?php foreach ($anggota as $idx => $m): ?>
        <?php
        $photo = getMemberPhotoSrc($m['foto']);
        $bar_styles = ['bar-yellow', 'bar-teal', 'bar-accent', 'bar-dark'];
        $bar_class = $bar_styles[$idx % count($bar_styles)];
        ?>
        <div class="card">
            <div class="card-bar <?= $bar_class ?>">
                <div class="win-dots"><span></span><span></span><span></span></div>
                <span>ID_CARD_0<?= $idx + 1 ?>.DAT</span>
            </div>
            <div class="card-body">
                <div class="member-top">
                    <div class="photo-frame">
                        <?php if ($photo): ?>
                            <img src="<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($m['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?>">
                        <?php else: ?>
                            <span class="photo-initials"><?= htmlspecialchars(getInitials($m['nama_lengkap']), ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="nim-tag">NIM <?= htmlspecialchars($m['nim'], ENT_QUOTES, 'UTF-8') ?></span>
                        <div class="member-name"><?= htmlspecialchars($m['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="member-ttl"><?= htmlspecialchars($m['ttl'], ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                </div>

                <div class="meta-list">
                    <div class="meta-row">
                        <span class="meta-key">Hobi</span>
                        <span class="pill pill-teal"><?= htmlspecialchars($m['hobi'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Makanan Favorit</span>
                        <span class="pill pill-orange"><?= htmlspecialchars($m['makanan_favorit'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>

                <div class="card-actions">
                    <a href="anggota.php?edit=<?= (int) $m['id'] ?>#form-anggota" class="btn btn-sm">Edit / Ganti Foto</a>
                    <form method="POST" onsubmit="return confirm('Hapus data anggota ini dari database?');" style="display:inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card" id="form-anggota">
    <div class="card-bar bar-dark">
        <div class="win-dots"><span></span><span></span><span></span></div>
        <span><?= $edit_data ? 'EDIT_RECORD.EXE' : 'INSERT_RECORD.EXE' ?></span>
    </div>
    <div class="card-body">
        <h2 style="font-size:1.25rem; margin-bottom:1.1rem;">
            <?= $edit_data ? 'Edit Profil: ' . htmlspecialchars($edit_data['nama_lengkap'], ENT_QUOTES, 'UTF-8') : 'Tambah Anggota Baru' ?>
        </h2>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int) ($edit_data['id'] ?? 0) ?>">

            <div class="grid grid-2">
                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" class="form-control mono" placeholder="Contoh: 1202230001" required
                           value="<?= htmlspecialchars($edit_data['nim'] ?? ($_POST['nim'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" required
                           value="<?= htmlspecialchars($edit_data['nama_lengkap'] ?? ($_POST['nama_lengkap'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label>Tempat, Tanggal Lahir</label>
                    <input type="text" name="ttl" class="form-control" placeholder="Kota, DD Bulan YYYY" required
                           value="<?= htmlspecialchars($edit_data['ttl'] ?? ($_POST['ttl'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label>Hobi</label>
                    <input type="text" name="hobi" class="form-control" required
                           value="<?= htmlspecialchars($edit_data['hobi'] ?? ($_POST['hobi'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label>Makanan Favorit</label>
                    <input type="text" name="makanan_favorit" class="form-control" required
                           value="<?= htmlspecialchars($edit_data['makanan_favorit'] ?? ($_POST['makanan_favorit'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label>Foto Profil (Opsional)</label>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
                    <div class="form-hint">Format JPG/PNG/WEBP maks. 2 MB. Tersimpan langsung di MySQL agar sinkron antar instance EC2.</div>
                    <?php if ($edit_data && !empty($edit_data['foto'])): ?>
                        <label style="display:inline-flex; align-items:center; gap:0.45rem; margin-top:0.5rem; font-size:0.78rem; cursor:pointer;">
                            <input type="checkbox" name="hapus_foto" value="1">
                            Hapus foto saat ini (kembali ke inisial)
                        </label>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display:flex; gap:0.75rem; margin-top:0.5rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    <?= $edit_data ? 'Simpan Perubahan' : 'Simpan Anggota' ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="anggota.php" class="btn">Batal Edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>