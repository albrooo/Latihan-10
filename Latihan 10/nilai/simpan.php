<?php
include "../koneksi.php";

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
    "INSERT INTO tbl_nilai (nim, kodeMatkul, nidn, nilai, nilaiHuruf)
     VALUES ('$nim', '$kodeMatkul', '$nidn', '$nilai', '$huruf')"
);

if($query){
    echo "<script>
            alert('Nilai berhasil ditambahkan!');
            window.location='nilai.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menambahkan nilai!');
            window.location='tambah.php';
          </script>";
}
?>
