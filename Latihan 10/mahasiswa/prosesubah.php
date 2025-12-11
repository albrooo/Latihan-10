<?php
include "../koneksi.php";

$nim_lama = $_POST['nim_lama'];
$nim      = $_POST['nim'];
$nama     = $_POST['nama'];
$prodi    = $_POST['prodi'];
$angkatan = $_POST['angkatan'];
$email    = $_POST['email'];

$query = mysqli_query($conn, 
    "UPDATE tbl_mahasiswa SET 
        nim='$nim',
        nama='$nama',
        prodi='$prodi',
        angkatan='$angkatan',
        email='$email'
     WHERE nim='$nim_lama'"
);

if ($query) {
    echo "<script>
            alert('Data mahasiswa berhasil diperbarui!');
            window.location='mahasiswa.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal memperbarui data!');
            window.location='edit_mhs.php?nim=$nim_lama';
          </script>";
}
?>
