<?php
include '../koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "UPDATE keluhan SET status='Selesai' WHERE id_keluhan='$id'");
header("location:../index.php?page=keluhan");
?>