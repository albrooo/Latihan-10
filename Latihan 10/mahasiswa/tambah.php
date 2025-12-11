<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f0f0f0;">

<div class="container mt-4">
    <div class="card">
        <div class="card-body">

            <h3 class="text-center mb-3">Tambah Data Mahasiswa</h3>

            <form action="simpan.php" method="POST">
                <div class="mb-2">
                    <label>NIM</label>
                    <input type="text" name="nim" class="form-control" required>
                </div>

                <div class="mb-2">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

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

                <div class="mb-2">
                    <label>Angkatan</label>
                    <input type="number" name="angkatan" class="form-control" required>
                </div>

                <div class="mb-2">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Tambahkan</button>
                <a href="mahasiswa.php" class="btn btn-secondary mt-3">Batal</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
