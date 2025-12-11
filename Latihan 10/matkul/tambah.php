<?php include "../koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f0f0f0; }
        .box {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="box">
    <h3 class="text-center mb-3">Tambah Mata Kuliah</h3>

    <form action="simpan.php" method="POST">

        <!-- KODE MATKUL -->
        <div class="mb-3">
            <label class="form-label">Kode Mata Kuliah</label>
            <input type="text" name="kode" class="form-control" required>
        </div>

        <!-- NAMA MATKUL -->
        <div class="mb-3">
            <label class="form-label">Nama Mata Kuliah</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <!-- SKS -->
        <div class="mb-3">
            <label class="form-label">SKS</label>
            <input type="number" name="sks" class="form-control" required>
        </div>

        <!-- DOSEN PENGAMPU -->
        <div class="mb-3">
            <label class="form-label">Dosen Pengampu</label>
            <select name="dosen" class="form-control" required>
                <option value="" disabled selected>Pilih Dosen</option>
                <?php
                $dosen = mysqli_query($conn, "SELECT * FROM tbl_dosen ORDER BY nama ASC");
                while($d = mysqli_fetch_assoc($dosen)) {
                    echo "<option value='{$d['nidn']}'>{$d['nama']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- BUTTON -->
        <button type="submit" name="simpan" class="btn btn-primary">Tambahkan</button>
        <a href="matkul.php" class="btn btn-secondary">Batal</a>

    </form>
</div>

</body>
</html>
