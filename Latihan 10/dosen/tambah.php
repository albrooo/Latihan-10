<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Dosen</title>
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
    <h3 class="text-center mb-3">Tambah Data Dosen</h3>

    <form action="simpan.php" method="POST">

        <!-- NIDN -->
        <div class="mb-3">
            <label class="form-label">NIDN</label>
            <input type="text" name="nidn" class="form-control" required>
        </div>

        <!-- NAMA -->
        <div class="mb-3">
            <label class="form-label">Nama Dosen</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <!-- PRODI -->
        <div class="mb-3">
            <label class="form-label">Prodi</label>
            <select name="prodi" class="form-control" required>
                <option value="" disabled selected>Pilih Prodi</option>
                <option value="Teknologi Rekayasa Perangkat Lunak">Teknologi Rekayasa Perangkat Lunak</option>
                <option value="Teknologi Informasi">Teknologi Informasi</option>
                <option value="Teknik Mesin">Teknik Mesin</option>
                <option value="Teknik Elektro">Teknik Elektro</option>
                <option value="Teknik Industri">Teknik Industri</option>

            </select>
        </div>

        <!-- EMAIL -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <!-- BUTTON -->
        <button type="submit" name="simpan" class="btn btn-primary">Tambahkan</button>
        <a href="dosen.php" class="btn btn-secondary">Batal</a>

    </form>
</div>

</body>
</html>
