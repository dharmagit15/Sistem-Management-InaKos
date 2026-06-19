<?php
include '../koneksi.php';

$no_kamar = $_POST['no_kamar'];
$tipe     = $_POST['tipe'];
$harga    = $_POST['harga'];
$status   = $_POST['status'];

// Query INSERT sesuai kolom di index.php
$query = "INSERT INTO kamar (no_kamar, tipe, harga, status) VALUES ('$no_kamar', '$tipe', '$harga', '$status')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Kamar Berhasil Ditambahkan'); window.location='../index.php?page=kamar';</script>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>