<?php
// Implementasi Modul 6: Proteksi session
// Implementasi Modul 4: while + if/else
// Implementasi Modul 5: $_GET, $_POST, INSERT, UPDATE, DELETE
session_start();
if (empty($_SESSION['username'])) {
    header("location:login.php?pesan=belum_login"); exit();
}
include 'koneksi.php';

$aksi = $_GET['aksi'] ?? 'list';

// ── PROSES TAMBAH ──
if ($aksi == 'simpan') {
    $judul = $_POST['judul']; $genre = $_POST['genre']; $developer = $_POST['developer'];
    $rating = $_POST['rating']; $review = $_POST['review_text']; $gambar = $_POST['gambar'];
    mysqli_query($konek, "INSERT INTO games (judul,genre,developer,rating,review_text,gambar)
                          VALUES ('$judul','$genre','$developer','$rating','$review','$gambar')");
    header("location:admin.php"); exit();
}

// ── PROSES UPDATE ──
if ($aksi == 'update') {
    $id = $_POST['id']; $judul = $_POST['judul']; $genre = $_POST['genre'];
    $developer = $_POST['developer']; $rating = $_POST['rating'];
    $review = $_POST['review_text']; $gambar = $_POST['gambar'];
    mysqli_query($konek, "UPDATE games SET judul='$judul',genre='$genre',developer='$developer',
                          rating='$rating',review_text='$review',gambar='$gambar' WHERE id='$id'");
    header("location:admin.php"); exit();
}

// ── PROSES HAPUS ──
if ($aksi == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($konek, "DELETE FROM games WHERE id='$id'");
    header("location:admin.php"); exit();
}

// ── AMBIL DATA EDIT ──
$dataEdit = null;
if ($aksi == 'edit') {
    $id = $_GET['id'];
    $q = mysqli_query($konek, "SELECT * FROM games WHERE id='$id'");
    $dataEdit = mysqli_fetch_array($q);
}

// ── DATA LIST ──
$query = mysqli_query($konek, "SELECT * FROM games ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel — GAMEREV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">🎮 GAMEREV</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span style="color:var(--muted);font-size:.85rem;">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="login.php?logout=1" class="btn-del">Logout</a>
        </div>
    </div>
</nav>

<div class="container admin-wrapper">

    <?php if($aksi == 'tambah'): ?>
    <!-- ── FORM TAMBAH ── -->
    <div class="form-box">
        <h3>TAMBAH GAME</h3>
        <form action="admin.php?aksi=simpan" method="POST">
            <div class="form-group"><label class="form-label">JUDUL</label>
                <input type="text" name="judul" class="form-control" required></div>
            <div class="form-group"><label class="form-label">GENRE</label>
                <input type="text" name="genre" class="form-control" required></div>
            <div class="form-group"><label class="form-label">DEVELOPER</label>
                <input type="text" name="developer" class="form-control" required></div>
            <div class="form-group"><label class="form-label">RATING (0–100)</label>
                <input type="number" name="rating" class="form-control" min="0" max="100" required></div>
            <div class="form-group"><label class="form-label">REVIEW</label>
                <textarea name="review_text" class="form-control" required></textarea></div>
            <div class="form-group"><label class="form-label">NAMA FILE GAMBAR</label>
                <input type="file" name="gambar" required> </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn-accent">SIMPAN</button>
                <a href="admin.php" class="btn-sec">Batal</a>
            </div>
        </form>
    </div>

    <?php elseif($aksi == 'edit' && $dataEdit): ?>
    <!-- ── FORM EDIT ── -->
    <div class="form-box">
        <h3>EDIT GAME</h3>
        <form action="admin.php?aksi=update" method="POST">
            <input type="hidden" name="id" value="<?= $dataEdit['id'] ?>">
            <div class="form-group"><label class="form-label">JUDUL</label>
                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($dataEdit['judul']) ?>" required></div>
            <div class="form-group"><label class="form-label">GENRE</label>
                <input type="text" name="genre" class="form-control" value="<?= htmlspecialchars($dataEdit['genre']) ?>" required></div>
            <div class="form-group"><label class="form-label">DEVELOPER</label>
                <input type="text" name="developer" class="form-control" value="<?= htmlspecialchars($dataEdit['developer']) ?>" required></div>
            <div class="form-group"><label class="form-label">RATING (0–100)</label>
                <input type="number" name="rating" class="form-control" value="<?= $dataEdit['rating'] ?>" min="0" max="100" required></div>
            <div class="form-group"><label class="form-label">REVIEW</label>
                <textarea name="review_text" class="form-control"><?= htmlspecialchars($dataEdit['review_text']) ?></textarea></div>
            <div class="form-group"><label class="form-label">NAMA FILE GAMBAR</label>
                <input type="file" name="gambar" required> </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn-accent">UPDATE</button>
                <a href="admin.php" class="btn-sec">Batal</a>
            </div>
        </form>
    </div>

    <?php else: ?>
    <!-- ── LIST / DASHBOARD ── -->
    <div class="admin-header">
        <h2 class="admin-title">PANEL <span>ADMIN</span></h2>
        <a href="admin.php?aksi=tambah" class="btn-accent">+ Tambah Game</a>
    </div>
    <div class="tbl">
        <table>
            <thead>
                <tr><th>#</th><th>Judul</th><th>Genre</th><th>Developer</th><th>Rating</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; while($data = mysqli_fetch_array($query)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($data['judul']) ?></td>
                    <td><span class="genre-tag"><?= htmlspecialchars($data['genre']) ?></span></td>
                    <td><?= htmlspecialchars($data['developer']) ?></td>
                    <td>
                        <?php if($data['rating'] > 80): ?>
                            <span class="badge-bagus"><?= $data['rating'] ?></span>
                        <?php else: ?>
                            <span class="badge-biasa"><?= $data['rating'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="admin.php?aksi=edit&id=<?= $data['id'] ?>" class="btn-edit">Edit</a>
                        <a href="admin.php?aksi=hapus&id=<?= $data['id'] ?>" class="btn-del ms-1"
                           onclick="return confirm('Hapus game ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

</div>

<footer>
    <div class="container"><span>GAMEREV</span> &mdash; Admin Panel &copy; <?= date('Y') ?></div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
