<?php
include "koneksi_klinik.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_pasien = $_POST['nama_pasien'];
    $no_identitas = $_POST['no_identitas'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_telepon = $_POST['no_telepon'];
    $tanggal_berobat = $_POST['tanggal_berobat'];
    $keluhan = $_POST['keluhan'];

    $query = "INSERT INTO pasien
    (nama_pasien, no_identitas, jenis_kelamin, alamat,
    no_telepon, tanggal_berobat, keluhan)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $nama_pasien,
        $no_identitas,
        $jenis_kelamin,
        $alamat,
        $no_telepon,
        $tanggal_berobat,
        $keluhan
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "
        <!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <title>Data Berhasil Disimpan</title>
            <link rel='stylesheet' href='css/style.css'>
        </head>
        <body>
            <div class='container'>
                <div class='card' style='text-align:center; padding:40px;'>
                    <h2 style='color:#527D59;'>
                        ✓ Data Pasien Berhasil Disimpan!
                    </h2>
                    <p>Data pasien telah berhasil ditambahkan ke database.</p>

                    <a href='index_klinik.php' class='btn'>
                        Kembali ke Halaman Utama
                    </a>

                    <a href='input_klinik.php' class='btn'>
                        Input Data Lagi
                    </a>
                </div>
            </div>
        </body>
        </html>
        ";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>