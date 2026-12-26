<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pasien - Klinik Sehat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Klinik Sehat</h1>
        <p>Formulir Pendaftaran Pasien</p>
    </div>

    <div class="card">
        <h2>Tambah Data Pasien</h2>
        <p style="color:#718071; margin-top:8px; margin-bottom:22px;">
            Silakan isi data pasien dengan lengkap.
        </p>

        <form action="input-aksi_klinik.php" method="POST">

            <div class="form-group">
                <label>Nama Pasien</label>
                <input type="text" name="nama_pasien"
                       placeholder="Masukkan nama pasien" required>
            </div>

            <div class="form-group">
                <label>Nomor Identitas</label>
                <input type="text" name="no_identitas"
                       placeholder="Masukkan nomor identitas" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="3"
                          placeholder="Masukkan alamat pasien" required></textarea>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="tel" name="no_telepon"
                       placeholder="Masukkan nomor telepon" required>
            </div>

            <div class="form-group">
                <label>Tanggal Berobat</label>
                <input type="date" name="tanggal_berobat" required>
            </div>

            <div class="form-group">
                <label>Keluhan</label>
                <textarea name="keluhan" rows="3"
                          placeholder="Tuliskan keluhan pasien" required></textarea>
            </div>

            <button type="submit" class="btn">
                Simpan Data Pasien
            </button>

            <a href="index_klinik.php"
               style="margin-left:10px; color:#527d59;">
                Kembali
            </a>

        </form>
    </div>

    <p style="text-align:center; color:#718071; margin-top:25px;">
        &copy; 2026 Klinik Sehat
    </p>

</div>

</body>
</html>