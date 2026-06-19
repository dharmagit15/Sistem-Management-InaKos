<?php
include '../koneksi.php';

$id         = $_POST['id_pembayaran'];
$id_penyewa = $_POST['id_penyewa'];
$tgl_bayar  = $_POST['tgl_bayar'];
$nominal    = $_POST['nominal'];
$keterangan = $_POST['keterangan'];
$status     = $_POST['status'];
$foto_lama  = $_POST['foto_lama'];

// Cek apakah user upload foto baru?
if($_FILES['bukti_foto']['error'] === 4) {
    // Tidak upload gambar baru, pakai gambar lama
    $nama_file = $foto_lama;
} else {
    // Upload gambar baru
    $nama_asli = $_FILES['bukti_foto']['name'];
    $x = explode('.', $nama_asli);
    $ekstensi = strtolower(end($x));
    $nama_file = time() . '_' . $nama_asli;
    $tmp_file = $_FILES['bukti_foto']['tmp_name'];
    
    // Upload
    move_uploaded_file($tmp_file, '../img/bukti/'.$nama_file);

    // Hapus foto lama jika ada
    if($foto_lama != "" && file_exists('../img/bukti/'.$foto_lama)){
        unlink('../img/bukti/'.$foto_lama);
    }
}

$query = "UPDATE pembayaran SET 
            id_penyewa='$id_penyewa', 
            tgl_bayar='$tgl_bayar', 
            nominal='$nominal', 
            keterangan='$keterangan', 
            status='$status', 
            bukti_foto='$nama_file' 
          WHERE id_pembayaran='$id'";

if(mysqli_query($conn, $query)){
    header("location:../index.php?page=pembayaran");
} else {
    echo "Gagal Update: " . mysqli_error($conn);
}
?>