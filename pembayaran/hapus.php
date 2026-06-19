<?php
include '../koneksi.php';

$id = $_GET['id'];

// Ambil nama file foto dulu
$q = mysqli_query($conn, "SELECT bukti_foto FROM pembayaran WHERE id_pembayaran='$id'");
$data = mysqli_fetch_assoc($q);
$foto = $data['bukti_foto'];

// Hapus file dari folder jika ada
if($foto != "" && file_exists('../img/bukti/'.$foto)){
    unlink('../img/bukti/'.$foto);
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM pembayaran WHERE id_pembayaran='$id'");

header("location:../index.php?page=pembayaran");
?>