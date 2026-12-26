<?php
include "koneksi_klinik.php";

$query = mysqli_query($conn, "SELECT * FROM pasien ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien Klinik Sehat</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Data Pasien Klinik Sehat</h1>
        <p>Sistem Informasi Pengelolaan Data Pasien</p>
    </div>

    <div class="card">

        <a href="input_klinik.php" class="btn">
            + Tambah Data Pasien
        </a>

    </div>

    <div class="card">

        <h2>Daftar Pasien</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Nomor Identitas</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Nomor Telepon</th>
                <th>Tanggal Berobat</th>
                <th>Keluhan</th>
                <th>Aksi</th>
            </tr>

            <?php while ($data = mysqli_fetch_assoc($query)) { ?>

            <tr>
                <td><?= htmlspecialchars($data['id']); ?></td>
                <td><?= htmlspecialchars($data['nama_pasien']); ?></td>
                <td><?= htmlspecialchars($data['no_identitas']); ?></td>
                <td><?= htmlspecialchars($data['jenis_kelamin']); ?></td>
                <td><?= htmlspecialchars($data['alamat']); ?></td>
                <td><?= htmlspecialchars($data['no_telepon']); ?></td>
                <td><?= htmlspecialchars($data['tanggal_berobat']); ?></td>
                <td><?= htmlspecialchars($data['keluhan']); ?></td>
                <td>
                    <div style="display: flex; flex-direction: row; align-items: center; gap: 8px; white-space: nowrap;">
                        <a href="edit_klinik.php?id=<?= $data['id']; ?>"
                            style="background: #E5A93D; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; display: inline-block;">
                            Edit
                        </a>
                        <a href="hapus_klinik.php?id=<?= $data['id']; ?>"
                            onclick="return confirm('Yakin ingin menghapus data pasien ini?')"
                            style="background: #D9534F; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; display: inline-block;">
                            Hapus
                        </a>
                    </div>
                </td>
            </tr>

            <?php } ?>

        </table>
    </div>

    <p style="text-align:center; color:#718071; margin-top:25px;">
        &copy; 2026 Klinik Sehat. Sistem Informasi Data Pasien.
    </p>

</div>

</body>
</html>