<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_anggota = $_POST["id_anggota"];
    $nama_anggota = $_POST["nama_anggota"];
    $alamat = $_POST["alamat"];
    $no_telepon = $_POST["no_telepon"];
    $judul_buku = $_POST["judul_buku"];
    $tanggal_peminjaman = $_POST["tanggal_peminjaman"];

    $query = "INSERT INTO peminjaman
    (id_anggota, nama_anggota, alamat, no_telepon, judul_buku, tanggal_peminjaman)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $id_anggota,
        $nama_anggota,
        $alamat,
        $no_telepon,
        $judul_buku,
        $tanggal_peminjaman
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Data Peminjaman Berhasil Disimpan!</h2>";
        echo "<a href='Formulir_Perpuskotamadiun.html'>Kembali ke Formulir</a>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>