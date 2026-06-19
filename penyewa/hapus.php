<?php
include '../koneksi.php';

$id = $_GET['id'];

// 1. Cek dulu penyewa ini menempati kamar mana?
$cek = mysqli_query($conn, "SELECT id_kamar FROM penyewa WHERE id_penyewa='$id'");
$data = mysqli_fetch_assoc($cek);
$id_kamar = $data['id_kamar'];

// 2. Hapus data penyewa
$hapus = mysqli_query($conn, "DELETE FROM penyewa WHERE id_penyewa='$id'");

if ($hapus) {
    // 3. Jika berhasil dihapus, ubah status kamar tersebut kembali jadi 'Kosong'
    if ($id_kamar) {
        mysqli_query($conn, "UPDATE kamar SET status='Kosong' WHERE id_kamar='$id_kamar'");
    }
    
    echo "<script>alert('Data dihapus & Kamar telah dikosongkan.'); window.location='../index.php?page=penyewa';</script>";
} else {
    echo "Gagal Hapus: " . mysqli_error($conn);
}
?>