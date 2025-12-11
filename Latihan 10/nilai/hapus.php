<?php
include "../koneksi.php";

$id = $_GET['id'];

if($id){
    $query = mysqli_query($conn, "DELETE FROM tbl_nilai WHERE id_nilai='$id'");

    if($query){
        echo "<script>
                alert('Nilai berhasil dihapus!');
                window.location='nilai.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus nilai!');
                window.location='nilai.php';
              </script>";
    }
} else {
    echo "<script>window.location='nilai.php';</script>";
}
?>
