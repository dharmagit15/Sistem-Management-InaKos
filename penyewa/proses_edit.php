<?php
include '../koneksi.php';

$id    = $_POST['id_penyewa'];
$nama  = $_POST['nama'];
$asal  = $_POST['asal'];
$hp    = $_POST['hp'];
$tgl   = $_POST['tgl_masuk'];

$query = "UPDATE penyewa SET nama='$nama', asal='$asal', hp='$hp', tgl_masuk='$tgl' WHERE id_penyewa='$id'";

if (mysqli_query($conn, $query)) {
    header("Location: ../index.php?page=penyewa");
} else {
    echo "Gagal Update: " . mysqli_error($conn);
}
?>