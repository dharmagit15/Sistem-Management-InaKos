<?php 
include '../koneksi.php'; 
$id = $_GET['id'];

// Ambil data penyewa yang mau diedit
$query = mysqli_query($conn, "SELECT * FROM penyewa WHERE id_penyewa='$id'");
$data  = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penyewa</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="form-container" style="margin: 50px auto; max-width: 600px;">
        <h3>Edit Data Penyewa</h3>
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id_penyewa" value="<?= $data['id_penyewa'] ?>">
            <input type="hidden" name="id_kamar_lama" value="<?= $data['id_kamar'] ?>">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
            </div>

            <div class="form-group">
                <label>Asal</label>
                <input type="text" name="asal" class="form-control" value="<?= $data['asal'] ?>" required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="hp" class="form-control" value="<?= $data['hp'] ?>" required>
            </div>

            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" name="tgl_masuk" class="form-control" value="<?= $data['tgl_masuk'] ?>" required>
            </div>
            
            <div class="alert" style="background: #fff3cd; color: #856404; padding: 10px; margin-bottom:10px; font-size: 12px;">
                Catatan: Fitur pindah kamar belum diaktifkan di menu Edit ini untuk mencegah error status kamar. Jika ingin pindah kamar, silakan hapus data lalu input baru.
            </div>

            <button type="submit" class="btn btn-warning">Update Data</button>
            <a href="../index.php?page=penyewa" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>