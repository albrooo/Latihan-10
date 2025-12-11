<?php
include "../koneksi.php";

$nim = $_GET['nim'];

$query = mysqli_query($conn, "DELETE FROM tbl_mahasiswa WHERE nim='$nim'");

if ($query) {
    echo "<script>
            alert('Data mahasiswa berhasil dihapus!');
            window.location='mahasiswa.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data!');
            window.location='mahasiswa.php';
          </script>";
}
?>
