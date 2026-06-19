<?php 
include '../koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM kamar WHERE id_kamar='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Kamar</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="form-container" style="margin: 50px auto; max-width: 600px;">
        <h3>Edit Kamar: <?= $data['no_kamar'] ?></h3>
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id_kamar" value="<?= $data['id_kamar'] ?>">

            <div class="form-group">
                <label>Nomor Kamar</label>
                <input type="text" name="no_kamar" class="form-control" value="<?= $data['no_kamar'] ?>" required>
            </div>

            <div class="form-group">
                <label>Tipe Kamar</label>
                <input type="text" name="tipe" class="form-control" value="<?= $data['tipe'] ?>" required>
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Kosong" <?= ($data['status']=='Kosong')?'selected':''; ?>>Kosong</option>
                    <option value="Terisi" <?= ($data['status']=='Terisi')?'selected':''; ?>>Terisi</option>
                </select>
                <small style="color:red;">*Jangan ubah ke Kosong jika masih ada penyewa!</small>
            </div>

            <button type="submit" class="btn btn-warning">Update Data</button>
            <a href="../index.php?page=kamar" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>