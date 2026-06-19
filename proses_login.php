<?php 
session_start();
include 'koneksi.php';

$user = $_POST['username'];
$pass = $_POST['password'];

// Cek apakah ada data di tabel admin yang username DAN passwordnya cocok
$query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
$cek   = mysqli_num_rows($query);

if($cek > 0){
    // JIKA BENAR
    $_SESSION['username'] = $user;
    $_SESSION['status']   = "login";
    header("location:index.php");
} else {
    // JIKA SALAH
    header("location:login.php?pesan=gagal");
}
?>