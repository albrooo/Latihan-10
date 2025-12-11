<?php
include "../koneksi.php";
    // Ambil data dari form
$id       = $_POST['id_nilai'];
$nim      = $_POST['nim'];
$kodeMatkul = $_POST['kodeMatkul'];
$nidn     = $_POST['nidn'];
$nilai    = $_POST['nilai'];

// Hitung huruf nilai
if($nilai >= 85) $huruf = 'A';
elseif($nilai >= 70) $huruf = 'B';
elseif($nilai >= 55) $huruf = 'C';
elseif($nilai >= 40) $huruf = 'D';
else $huruf = 'E';

$query = mysqli_query($conn,
    "UPDATE tbl_nilai 
     SET nim='$nim', kodeMatkul='$kodeMatkul', nidn='$nidn', nilai='$nilai', nilaiHuruf='$huruf'
     WHERE id_nilai='$id'"
);

if($query){
    echo "<script>
            alert('Nilai berhasil diubah!');
            window.location='nilai.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal mengubah nilai!');
            window.location='edit.php?id=$id';
          </script>";
}

?>
