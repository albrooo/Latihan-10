<?php
include "../koneksi.php";

$nidn = $_GET['nidn'];
$data = mysqli_query($conn, "SELECT * FROM tbl_dosen WHERE nidn='$nidn'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f0f0f0;">

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="text-center mb-3">Edit Data Dosen</h3>

            <form action="prosesubah.php" method="POST">

                <input type="hidden" name="nidn_lama" value="<?= $d['nidn']; ?>">

                <div class="mb-2">
                    <label>NIDN</label>
                    <input type="text" name="nidn" class="form-control"
                           value="<?= $d['nidn']; ?>" required>
                </div>

                <div class="mb-2">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= $d['nama']; ?>" required>
                </div>

                <div class="mb-2">
                    <label>Prodi</label>
                    <input type="text" name="prodi" class="form-control"
                           value="<?= $d['prodi']; ?>" required>
                </div>

                <div class="mb-2">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= $d['email']; ?>" required>
                </div>


                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="dosen.php" class="btn btn-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>
