<?php
include "koneksi_servis.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_pelanggan = $_POST["nama_pelanggan"];
    $no_telepon = $_POST["no_telepon"];
    $merk_motor = $_POST["merk_motor"];
    $nomor_polisi = $_POST["nomor_polisi"];
    $jenis_servis = $_POST["jenis_servis"];
    $tanggal_servis = $_POST["tanggal_servis"];
    $keluhan = $_POST["keluhan"];

    $query = "INSERT INTO servis
    (nama_pelanggan, no_telepon, merk_motor, nomor_polisi,
    jenis_servis, tanggal_servis, keluhan)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $nama_pelanggan,
        $no_telepon,
        $merk_motor,
        $nomor_polisi,
        $jenis_servis,
        $tanggal_servis,
        $keluhan
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Data Servis Berhasil Disimpan!</h2>";
        echo '<a href="Formulir_Servicesmotor.html">Kembali ke Formulir</a>';
    } else {
        echo "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>