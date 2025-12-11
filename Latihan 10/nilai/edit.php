<?php
include "../koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tbl_nilai WHERE id_nilai='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f0f0f0;">

<div class="container mt-4">
    <div class="card">
        <div class="card-body">

            <h3 class="text-center mb-3">Edit Nilai Mahasiswa</h3>

            <form action="prosesubah.php" method="POST">
                <input type="hidden" name="id" value="<?= $d['id_nilai']; ?>">

                <!-- Mahasiswa -->
                <div class="mb-3">
                    <label>Mahasiswa</label>
                    <select name="nim" class="form-control" required>
                        <?php
                        $mhs = mysqli_query($conn, "SELECT * FROM tbl_mahasiswa ORDER BY nama ASC");
                        while($row = mysqli_fetch_assoc($mhs)){
                            $sel = ($row['nim'] == $d['nim']) ? "selected" : "";
                            echo "<option value='{$row['nim']}' $sel>{$row['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Mata Kuliah -->
                <div class="mb-3">
                    <label>Mata Kuliah</label>
                    <select name="kodeMatkul" class="form-control" required>
                        <?php
                        $mk = mysqli_query($conn, "SELECT * FROM tbl_matkul ORDER BY namaMatkul ASC");
                        while($row = mysqli_fetch_assoc($mk)){
                            $sel = ($row['kodeMatkul'] == $d['kodeMatkul']) ? "selected" : "";
                            echo "<option value='{$row['kodeMatkul']}' $sel>{$row['namaMatkul']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Dosen -->
                <div class="mb-3">
                    <label>Dosen</label>
                    <select name="nidn" class="form-control" required>
                        <?php
                        $dsn = mysqli_query($conn, "SELECT * FROM tbl_dosen ORDER BY nama ASC");
                        while($row = mysqli_fetch_assoc($dsn)){
                            $sel = ($row['nidn'] == $d['nidn']) ? "selected" : "";
                            echo "<option value='{$row['nidn']}' $sel>{$row['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Nilai -->
                <div class="mb-3">
                    <label>Nilai</label>
                    <input type="number" name="nilai" class="form-control" value="<?= $d['nilai']; ?>" min="0" max="100" required>
                </div>

                <button type="submit" class="btn btn-primary">Ubah</button>
                <a href="nilai.php" class="btn btn-secondary">Batal</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
