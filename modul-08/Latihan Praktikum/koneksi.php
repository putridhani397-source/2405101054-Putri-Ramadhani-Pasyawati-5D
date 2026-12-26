<?php
$conn = mysqli_connect("localhost", "root", "", "unipma");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>