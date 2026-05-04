<?php
include 'koneksi.php';

$judul = $_POST['judul'];
$genre = $_POST['genre'];
$developer = $_POST['developer'];
$rating = $_POST['rating'];
$review = $_POST['review_text'];

$namaFile = time() . '_' . $_FILES['gambar']['name'];
$tmpFile  = $_FILES['gambar']['tmp_name'];

// path absolut
$targetFolder = __DIR__ . "/images/" . $namaFile;

if ($_FILES['gambar']['error'] === 0) {

    if (move_uploaded_file($tmpFile, $targetFolder)) {

        mysqli_query($konek, "INSERT INTO games 
        (judul, genre, developer, rating, review_text, gambar)
        VALUES 
        ('$judul', '$genre', '$developer', '$rating', '$review', '$namaFile')");

        header("Location: admin.php");

    } else {
        echo "❌ Gagal pindah file!";
    }

} else {
    echo "❌ Upload error code: " . $_FILES['gambar']['error'];
}
?>