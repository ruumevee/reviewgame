<?php
// Implementasi Modul 5: Koneksi PHP dengan MySQL
$hostname = "localhost"; $username = "root"; $password = ""; $database = "db_review_game"; $root = 3307;
$konek = new mysqli($hostname, $username, $password, $database, $root);
if ($konek->connect_error) die("Koneksi gagal: " . $konek->connect_error);
?>
