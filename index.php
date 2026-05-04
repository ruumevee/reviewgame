<?php
include 'koneksi.php';
$query = mysqli_query($konek, "SELECT * FROM games ORDER BY rating DESC");

if (!$query) {
    die("Query error: " . mysqli_error($konek));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Web Review Game</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">🎮 GAMEREV</a>
        <div class="ms-auto d-flex gap-3 align-items-center">
            <a class="nav-link" href="index.php">Home</a>
            <a class="btn-nav" href="login.php">Admin</a>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>GAME REVIEW</h1>
        <p>Temukan review game terbaik pilihan komunitas kami</p>
    </div>
</section>

<section class="section-main">
    <div class="container">
        <h2 class="section-title">Semua <span>Review</span></h2>
        <div class="row g-4">

            <?php while($data = mysqli_fetch_assoc($query)): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="game-card">

                    <!-- 🔥 BAGIAN GAMBAR -->
                    <?php if (!empty($data['gambar'])): ?>
                        <img src="images/<?= htmlspecialchars($data['gambar']) ?>" 
                             alt="<?= htmlspecialchars($data['judul']) ?>"
                             style="width:100%; height:200px; object-fit:cover; border-radius:8px;">
                    <?php else: ?>
                        <div class="card-img-ph">🎮</div>
                    <?php endif; ?>

                    <div class="card-body">
                        <?php if($data['rating'] > 80): ?>
                            <span class="badge-bagus">⭐ Rating Bagus</span>
                        <?php else: ?>
                            <span class="badge-biasa">Rating Biasa</span>
                        <?php endif; ?>

                        <h5 class="card-title mt-1"><?= htmlspecialchars($data['judul']) ?></h5>
                        <span class="genre-tag"><?= htmlspecialchars($data['genre']) ?></span>

                        <div class="mt-2">
                            <span class="rating-score"><?= $data['rating'] ?></span>
                            <span style="color:var(--muted);font-size:.8rem;">/100</span>
                        </div>

                        <p class="review-text"><?= htmlspecialchars($data['review_text']) ?></p>
                        <p style="color:var(--muted);font-size:.8rem;margin-top:8px;">
                            🏢 <?= htmlspecialchars($data['developer']) ?>
                        </p>
                    </div>

                </div>
            </div>
            <?php endwhile; ?>

        </div>
    </div>
</section>

<footer>
    <div class="container">
        <span>GAMEREV</span><br>
        &copy; <?= date('Y') ?> Web Review Game — Tugas Pemrograman Web SI UPNVYK
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>