<?php
include "../koneksi.php";

$nim      = $_POST['nim'];
$nama     = $_POST['nama'];
$prodi    = $_POST['prodi'];
$angkatan = $_POST['angkatan'];
$email    = $_POST['email'];

$query = mysqli_query($conn, 
    "INSERT INTO tbl_mahasiswa (nim, nama, prodi, angkatan, email)
     VALUES ('$nim', '$nama', '$prodi', '$angkatan', '$email')"
);

if ($query) {
    echo "<script>
            alert('Data mahasiswa berhasil ditambahkan!');
            window.location='mahasiswa.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menambah data!');
            window.location='tambah_mhs.php';
          </script>";
}
?>
