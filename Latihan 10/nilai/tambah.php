<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Nilai Mahasiswa</title>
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
    <h3 class="text-center mb-3">Tambah Nilai Mahasiswa</h3>

    <form action="simpan.php" method="POST">

        <!-- Mahasiswa -->
        <div class="mb-3">
            <label class="form-label">Mahasiswa</label>
            <select name="nim" class="form-control" required>
                <option value="" disabled selected>Pilih Mahasiswa</option>
                <?php
                $mhs = mysqli_query($conn, "SELECT * FROM tbl_mahasiswa ORDER BY nama ASC");
                while($row = mysqli_fetch_assoc($mhs)){
                    echo "<option value='{$row['nim']}'>{$row['nama']} - {$row['nim']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- Mata Kuliah -->
        <div class="mb-3">
            <label class="form-label">Mata Kuliah</label>
            <select name="kodeMatkul" class="form-control" required>
                <option value="" disabled selected>Pilih Mata Kuliah</option>
                <?php
                $mk = mysqli_query($conn, "SELECT * FROM tbl_matkul ORDER BY namaMatkul ASC");
                while($row = mysqli_fetch_assoc($mk)){
                    echo "<option value='{$row['kodeMatkul']}'>{$row['namaMatkul']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- Dosen -->
        <div class="mb-3">
            <label class="form-label">Dosen Pengampu</label>
            <select name="nidn" class="form-control" required>
                <option value="" disabled selected>Pilih Dosen</option>
                <?php
                $dsn = mysqli_query($conn, "SELECT * FROM tbl_dosen ORDER BY nama ASC");
                while($row = mysqli_fetch_assoc($dsn)){
                    echo "<option value='{$row['nidn']}'>{$row['nama']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- Nilai -->
        <div class="mb-3">
            <label class="form-label">Nilai</label>
            <input type="number" name="nilai" class="form-control" min="0" max="100" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="nilai.php" class="btn btn-secondary">Batal</a>

    </form>
</div>

</body>
</html>
