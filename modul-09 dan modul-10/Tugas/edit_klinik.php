<?php
include "koneksi_klinik.php";

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM pasien WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data pasien tidak ditemukan!");
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pasien - Klinik Sehat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Klinik Sehat</h1>
        <p>Formulir Pengelolaan Data Pasien</p>
    </div>

    <div class="card form-card">

        <h2>Edit Data Pasien</h2>
        <p class="form-description">
            Silakan perbarui informasi data pasien.
        </p>

        <form action="update_klinik.php" method="POST">

            <input type="hidden" name="id"
                value="<?php echo $data['id']; ?>">

            <div class="form-group">
                <label>Nama Pasien</label>
                <input type="text" name="nama_pasien"
                    value="<?php echo htmlspecialchars($data['nama_pasien']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Nomor Identitas</label>
                <input type="text" name="no_identitas"
                    value="<?php echo htmlspecialchars($data['no_identitas']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="Laki-laki"
                        <?php if($data['jenis_kelamin']=="Laki-laki") echo "selected"; ?>>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        <?php if($data['jenis_kelamin']=="Perempuan") echo "selected"; ?>>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="no_telepon"
                    value="<?php echo htmlspecialchars($data['no_telepon']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Tanggal Berobat</label>
                <input type="date" name="tanggal_berobat"
                    value="<?php echo htmlspecialchars($data['tanggal_berobat']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Keluhan</label>
                <textarea name="keluhan" required><?php echo htmlspecialchars($data['keluhan']); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-update">
                    Update Data
                </button>

                <a href="index_klinik.php" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>

    <footer>
        &copy; 2026 Klinik Sehat. Sistem Informasi Data Pasien.
    </footer>

</div>

</body>
</html>