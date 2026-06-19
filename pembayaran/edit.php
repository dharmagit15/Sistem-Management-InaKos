<?php 
include '../koneksi.php'; 
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM pembayaran WHERE id_pembayaran='$id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Pembayaran</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="form-container" style="margin: 50px auto; max-width: 600px;">
        <h3>Edit Data Pembayaran</h3>
        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_pembayaran" value="<?= $data['id_pembayaran'] ?>">
            <input type="hidden" name="foto_lama" value="<?= $data['bukti_foto'] ?>">

            <div class="form-group">
                <label>Nama Penyewa</label>
                <select name="id_penyewa" class="form-control" required>
                    <?php
                    $q = mysqli_query($conn, "SELECT * FROM penyewa");
                    while($p = mysqli_fetch_assoc($q)):
                    ?>
                        <option value="<?= $p['id_penyewa'] ?>" <?= ($data['id_penyewa'] == $p['id_penyewa']) ? 'selected' : '' ?>>
                            <?= $p['nama'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Bayar</label>
                <input type="date" name="tgl_bayar" class="form-control" value="<?= $data['tgl_bayar'] ?>" required>
            </div>

            <div class="form-group">
                <label>Nominal (Rp)</label>
                <input type="number" name="nominal" class="form-control" value="<?= $data['nominal'] ?>" required>
            </div>

            <div class="form-group">
                <label>Metode</label>
                <select name="keterangan" class="form-control">
                    <option value="Tunai" <?= ($data['keterangan']=='Tunai')?'selected':'' ?>>Tunai</option>
                    <option value="Transfer BCA" <?= ($data['keterangan']=='Transfer BCA')?'selected':'' ?>>Transfer BCA</option>
                    <option value="Transfer BRI" <?= ($data['keterangan']=='Transfer BRI')?'selected':'' ?>>Transfer BRI</option>
                    <option value="E-Wallet" <?= ($data['keterangan']=='E-Wallet')?'selected':'' ?>>E-Wallet</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Lunas" <?= ($data['status']=='Lunas')?'selected':'' ?>>Lunas</option>
                    <option value="Pending" <?= ($data['status']=='Pending')?'selected':'' ?>>Pending</option>
                </select>
            </div>

            <div class="form-group">
                <label>Bukti Baru (Biarkan kosong jika tidak diganti)</label>
                <input type="file" name="bukti_foto" class="form-control">
                <br>
                <?php if($data['bukti_foto']): ?>
                    <small>Bukti Saat Ini:</small><br>
                    <img src="../img/bukti/<?= $data['bukti_foto'] ?>" width="100">
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-warning" style="width:100%">Update Data</button>
            <a href="../index.php?page=pembayaran" class="btn btn-danger" style="width:100%; text-align:center; margin-top:10px; display:block;">Batal</a>
        </form>
    </div>
</body>
</html>