<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "servis_motor"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>