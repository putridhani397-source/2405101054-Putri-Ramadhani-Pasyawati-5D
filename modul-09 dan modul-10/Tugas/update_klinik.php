<?php
include "koneksi_klinik.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $nama_pasien = $_POST['nama_pasien'];
    $no_identitas = $_POST['no_identitas'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_telepon = $_POST['no_telepon'];
    $tanggal_berobat = $_POST['tanggal_berobat'];
    $keluhan = $_POST['keluhan'];

    $query = "UPDATE pasien SET
        nama_pasien = ?,
        no_identitas = ?,
        jenis_kelamin = ?,
        alamat = ?,
        no_telepon = ?,
        tanggal_berobat = ?,
        keluhan = ?
        WHERE id = ?";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssi",
        $nama_pasien,
        $no_identitas,
        $jenis_kelamin,
        $alamat,
        $no_telepon,
        $tanggal_berobat,
        $keluhan,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Data pasien berhasil diupdate!</h2>";
        echo "<a href='index_klinik.php'>Kembali ke Data Pasien</a>";
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>