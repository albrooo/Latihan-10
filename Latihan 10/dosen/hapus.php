<?php
include "../koneksi.php";

if (isset($_GET['nidn'])) {
    $nidn = $_GET['nidn'];

    $query = mysqli_query($conn, "DELETE FROM tbl_dosen WHERE nidn='$nidn'");

    if ($query) {
        echo "
        <script>
            alert('Data dosen berhasil dihapus!');
            window.location='dosen.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Gagal menghapus data!');
            window.location='dosen.php';
        </script>";
    }
}
?>
