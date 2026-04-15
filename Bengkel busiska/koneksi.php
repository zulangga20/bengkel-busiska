<?php
$conn = mysqli_connect("localhost", "root", "", "db_bengkel");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>