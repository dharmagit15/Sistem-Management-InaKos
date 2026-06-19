<?php
include '../koneksi.php';

$nama     = $_POST['nama'];
$asal     = $_POST['asal'];
$hp       = $_POST['hp'];
$id_kamar = $_POST['id_kamar'];
$tgl      = $_POST['tgl_masuk'];

// 1. Masukkan data penyewa
$query_insert = "INSERT INTO penyewa (nama, asal, hp, id_kamar, tgl_masuk) 
                 VALUES ('$nama', '$asal', '$hp', '$id_kamar', '$tgl')";

if (mysqli_query($conn, $query_insert)) {
    
    // 2. Jika berhasil input penyewa, ubah status kamar jadi 'Terisi'
    mysqli_query($conn, "UPDATE kamar SET status='Terisi' WHERE id_kamar='$id_kamar'");

    echo "<script>alert('Penyewa Berhasil Ditambahkan'); window.location='../index.php?page=penyewa';</script>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>