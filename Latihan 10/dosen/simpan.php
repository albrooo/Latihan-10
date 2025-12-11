<?php
include "../koneksi.php";

$nidn  = $_POST['nidn'];
$nama  = $_POST['nama'];
$prodi = $_POST['prodi'];
$email = $_POST['email'];

$query = mysqli_query($conn, 
    "INSERT INTO tbl_dosen (nidn, nama, email, prodi) 
     VALUES ('$nidn', '$nama', '$email', '$prodi')"
);

if ($query) {
    echo "
    <script>
        alert('Data dosen berhasil ditambahkan!');
        window.location='dosen.php'; 
    </script>";
} else {
    echo "
    <script>
        alert('Gagal menambahkan data!');
        window.location='tambah_dosen.php';
    </script>";
}
?>
