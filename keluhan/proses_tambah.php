<?php
include '../koneksi.php';

$id_penyewa = $_POST['id_penyewa'];
$tgl        = $_POST['tgl_lapor'];
$masalah    = $_POST['masalah'];
$prio       = $_POST['prioritas'];
$status     = 'Pending'; // Default saat baru dibuat

$query = "INSERT INTO keluhan (id_penyewa, tgl_lapor, masalah, prioritas, status) 
          VALUES ('$id_penyewa', '$tgl', '$masalah', '$prio', '$status')";

if(mysqli_query($conn, $query)){
    header("location:../index.php?page=keluhan");
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>