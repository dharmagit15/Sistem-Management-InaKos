<?php
include '../koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM keluhan WHERE id_keluhan='$id'");
header("location:../index.php?page=keluhan");
?>