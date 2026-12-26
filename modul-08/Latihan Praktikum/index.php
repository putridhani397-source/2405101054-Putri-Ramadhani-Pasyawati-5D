<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="judul">
        <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
        <h2>Menampilkan Data Dari Database</h2>
        <h3>www.unipma.ac.id</h3>
    </div>

    <h3>Data Mahasiswa</h3>

    <?php
    include "koneksi.php";

    $query = mysqli_query($conn, "SELECT * FROM mahasiswa");

    if (!$query) {
        die("Query gagal: " . mysqli_error($conn));
    }
    ?>

    <table border="1" class="table">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kelas</th>
        </tr>

        <?php while ($data = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($data['nim']); ?></td>
            <td><?php echo htmlspecialchars($data['nama']); ?></td>
            <td><?php echo htmlspecialchars($data['alamat']); ?></td>
            <td><?php echo htmlspecialchars($data['kelas']); ?></td>
        </tr>
        <?php } ?>

    </table>

</body>
</html>