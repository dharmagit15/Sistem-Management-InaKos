<?php
include '../koneksi.php';
$id = $_GET['id'];

// Cek status sebelum hapus
$cek = mysqli_query($conn, "SELECT status FROM kamar WHERE id_kamar='$id'");
$d = mysqli_fetch_assoc($cek);

if ($d['status'] == 'Terisi') {
    echo "<script>
            alert('GAGAL! Kamar sedang terisi. Silakan checkout penyewa dulu.');
            window.location='../index.php?page=kamar';
          </script>";
} else {
    mysqli_query($conn, "DELETE FROM kamar WHERE id_kamar='$id'");
    header("Location: ../index.php?page=kamar");
}
?>