<?php
include '../koneksi.php';

$id      = $_POST['id_keluhan'];
$masalah = $_POST['masalah'];
$status  = $_POST['status'];
$prio    = $_POST['prioritas'];

$query = "UPDATE keluhan SET masalah='$masalah', status='$status', prioritas='$prio' WHERE id_keluhan='$id'";

if(mysqli_query($conn, $query)){
    header("location:../index.php?page=keluhan");
} else {
    echo "Gagal Update: " . mysqli_error($conn);
}
?>