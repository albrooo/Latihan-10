<?php
include "../koneksi.php";

if(isset($_POST['update'])){
    // Ambil data dari form
    $kode_lama = $_POST['kode_lama'];
    $kode      = $_POST['kode'];
    $nama      = $_POST['nama'];
    $sks       = $_POST['sks'];
    $nidn      = $_POST['nidn'];

    // Query update
    $query = mysqli_query($conn,
        "UPDATE tbl_matkul 
         SET kodeMatkul='$kode', namaMatkul='$nama', sks='$sks', nidn='$nidn'
         WHERE kodeMatkul='$kode_lama'"
    );

    if($query){
        // Jika berhasil, redirect ke halaman daftar matkul
        echo "<script>
                alert('Data Mata Kuliah berhasil diubah!');
                window.location='matkul.php';
              </script>";
    } else {
        // Jika gagal, kembali ke halaman edit
        echo "<script>
                alert('Gagal mengubah data Mata Kuliah!');
                window.location='edit_matkul.php?kode=$kode_lama';
              </script>";
    }
}
?>
