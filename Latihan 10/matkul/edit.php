<?php
include "../koneksi.php";

// Ambil data mata kuliah yang mau diedit
$kode = $_GET['kode']; // kodeMatkul sebagai identifier
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_matkul WHERE kodeMatkul='$kode'"));

// Ambil daftar dosen untuk dropdown
$dosen = mysqli_query($conn, "SELECT * FROM tbl_dosen ORDER BY nama ASC");

// Ambil semua nama mata kuliah dari database untuk dropdown
$matkul_db = mysqli_query($conn, "SELECT namaMatkul FROM tbl_matkul ORDER BY namaMatkul ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f0f0f0;">

<div class="container mt-4">
    <div class="card">
        <div class="card-body">

            <h3 class="text-center mb-3">Edit Mata Kuliah</h3>

            <form action="prosesubah.php" method="POST">

                <input type="hidden" name="kode_lama" value="<?= $data['kodeMatkul']; ?>">

                <div class="mb-2">
                    <label>Kode Mata Kuliah</label>
                    <input type="text" name="kode" value="<?= $data['kodeMatkul']; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Nama Mata Kuliah</label>
                    <input type="text" name="nama" value="<?= $data['namaMatkul']; ?>" class="form-control" required>
                </div>

                <div class="mb-2">
                    <label>SKS</label>
                    <input type="number" name="sks" value="<?= $data['sks']; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Dosen Pengampu</label>
                    <select name="nidn" class="form-control" required>
                        <option value="" disabled>Pilih Dosen</option>
                        <?php while($d = mysqli_fetch_assoc($dosen)) { ?>
                            <option value="<?= $d['nidn'] ?>" <?= ($d['nidn'] == $data['nidn']) ? "selected" : "" ?>>
                                <?= $d['nama'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <button type="submit" name="update" class="btn btn-primary mt-3">Ubah</button>
                <a href="matkul.php" class="btn btn-secondary mt-3">Batal</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
