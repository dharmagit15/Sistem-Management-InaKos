<?php
include '../koneksi.php';

$id_penyewa = $_POST['id_penyewa'];
$tgl_bayar  = $_POST['tgl_bayar'];
$nominal    = $_POST['nominal'];
$keterangan = $_POST['keterangan'];
$status     = $_POST['status'];

// Logic Upload Foto
$nama_file = ""; // Default kosong jika tidak upload
if($_FILES['bukti_foto']['name'] != "") {
    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $nama_asli = $_FILES['bukti_foto']['name'];
    $x = explode('.', $nama_asli);
    $ekstensi = strtolower(end($x));
    $ukuran = $_FILES['bukti_foto']['size'];
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];

    if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
        if($ukuran < 2044070){ // Maks 2MB
            // Rename file agar unik (tambah timestamp)
            $nama_file = time() . '_' . $nama_asli;
            // Pastikan folder img/bukti sudah dibuat di luar folder pembayaran
            move_uploaded_file($file_tmp, '../img/bukti/'.$nama_file);
        } else {
            echo "<script>alert('UKURAN FILE TERLALU BESAR!'); window.location='tambah.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('EKSTENSI FILE TIDAK DIPERBOLEHKAN!'); window.location='tambah.php';</script>";
        exit;
    }
}

// Insert Data
$query = "INSERT INTO pembayaran (id_penyewa, tgl_bayar, nominal, keterangan, status, bukti_foto) 
          VALUES ('$id_penyewa', '$tgl_bayar', '$nominal', '$keterangan', '$status', '$nama_file')";

if(mysqli_query($conn, $query)){
    header("location:../index.php?page=pembayaran");
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>