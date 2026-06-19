<?php
include '../koneksi.php';

$id       = $_POST['id_kamar'];
$no_kamar = $_POST['no_kamar'];
$tipe     = $_POST['tipe'];
$harga    = $_POST['harga'];
$status   = $_POST['status'];

$query = "UPDATE kamar SET no_kamar='$no_kamar', tipe='$tipe', harga='$harga', status='$status' WHERE id_kamar='$id'";

if (mysqli_query($conn, $query)) {
    header("Location: ../index.php?page=kamar");
} else {
    echo "Gagal Update: " . mysqli_error($conn);
}
?>