<?php
include "../koneksi.php";

if(isset($_POST['simpan'])){
    $kode  = $_POST['kode'];
    $nama  = $_POST['nama'];
    $sks   = $_POST['sks'];
    $dosen = $_POST['dosen'];

    $query = mysqli_query($conn,
        "INSERT INTO tbl_matkul (kodeMatkul, namaMatkul, sks, nidn)
         VALUES ('$kode', '$nama', '$sks', '$dosen')"
    );

    if($query){
        echo "<script>
                alert('Data Mata Kuliah berhasil ditambahkan!');
                window.location='matkul.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambahkan data Mata Kuliah!');
                window.location='tambah_matkul.php';
              </script>";
    }
}
?>
