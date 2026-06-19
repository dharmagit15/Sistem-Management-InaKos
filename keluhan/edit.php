<?php 
include '../koneksi.php'; 
$id = $_GET['id'];

// Kita join ke tabel penyewa untuk mengambil namanya
$query = "SELECT keluhan.*, penyewa.nama 
          FROM keluhan 
          LEFT JOIN penyewa ON keluhan.id_penyewa = penyewa.id_penyewa 
          WHERE id_keluhan='$id'";

$q = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Keluhan</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="form-container" style="margin: 50px auto; max-width: 600px;">
        <h3>Update Status Keluhan</h3>
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id_keluhan" value="<?= $data['id_keluhan'] ?>">

            <div class="form-group">
                <label>Pelapor (Tidak bisa diubah)</label>
                <input type="text" class="form-control" value="<?= $data['nama'] ?>" readonly style="background-color: #e9ecef;">
            </div>

            <div class="form-group">
                <label>Masalah</label>
                <textarea name="masalah" class="form-control" rows="3"><?= $data['masalah'] ?></textarea>
            </div>

            <div class="form-group">
                <label>Status Pengerjaan</label>
                <select name="status" class="form-control">
                    <option value="Pending" <?= $data['status']=='Pending'?'selected':'' ?>>Pending</option>
                    <option value="Dikerjakan" <?= $data['status']=='Dikerjakan'?'selected':'' ?>>Sedang Dikerjakan</option>
                    <option value="Selesai" <?= $data['status']=='Selesai'?'selected':'' ?>>Selesai</option>
                </select>
            </div>

            <div class="form-group">
                <label>Prioritas</label>
                <select name="prioritas" class="form-control">
                    <option value="Tinggi" <?= $data['prioritas']=='Tinggi'?'selected':'' ?>>Tinggi</option>
                    <option value="Sedang" <?= $data['prioritas']=='Sedang'?'selected':'' ?>>Sedang</option>
                    <option value="Rendah" <?= $data['prioritas']=='Rendah'?'selected':'' ?>>Rendah</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success" style="width:100%">Update Data</button>
            <a href="../index.php?page=keluhan" class="btn btn-danger" style="width:100%; text-align:center; margin-top:10px; display:block;">Kembali</a>
        </form>
    </div>
</body>
</html>