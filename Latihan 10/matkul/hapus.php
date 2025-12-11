<?php
include "../koneksi.php";

// Ambil kode mata kuliah dari parameter URL
$kode = $_GET['kode'];

if($kode){
    // Hapus data dari database
    $query = mysqli_query($conn, "DELETE FROM tbl_matkul WHERE kodeMatkul='$kode'");

    if($query){
        echo "<script>
                alert('Data Mata Kuliah berhasil dihapus!');
                window.location='matkul.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data Mata Kuliah!');
                window.location='matkul.php';
              </script>";
    }
} else {
    // Jika tidak ada kode, kembali ke daftar matkul
    echo "<script>
            window.location='matkul.php';
          </script>";
}
?>
