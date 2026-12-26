<?php
include "koneksi_klinik.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = "DELETE FROM pasien WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Data pasien berhasil dihapus!</h2>";
        echo "<a href='index_klinik.php'>Kembali ke Data Pasien</a>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);

} else {
    echo "ID pasien tidak ditemukan!";
}

mysqli_close($conn);
?>