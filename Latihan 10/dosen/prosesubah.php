<?php
include "../koneksi.php";

$nidn_lama = $_POST['nidn_lama'];
$nidn      = $_POST['nidn'];
$nama      = $_POST['nama'];
$prodi     = $_POST['prodi'];
$email     = $_POST['email'];

$query = mysqli_query($conn, 
    "UPDATE tbl_dosen SET
        nidn='$nidn',
        nama='$nama',
        prodi='$prodi',
        email='$email'
    WHERE nidn='$nidn_lama'"
);

if ($query) {
    echo "
    <script>
        alert('Data berhasil diperbarui!');
        window.location='dosen.php';
    </script>";
} else {
    echo "
    <script>
        alert('Gagal memperbarui data!');
        window.location='edit_dosen.php?nidn=$nidn_lama';
    </script>";
}
?>
