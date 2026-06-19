<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Pembayaran</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="form-container" style="margin: 50px auto; max-width: 600px;">
        <h3>Input Pembayaran Baru</h3>
        <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Pilih Penyewa</label>
                <select name="id_penyewa" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <?php
                    $q = mysqli_query($conn, "SELECT * FROM penyewa ORDER BY nama ASC");
                    while($p = mysqli_fetch_assoc($q)):
                    ?>
                        <option value="<?= $p['id_penyewa'] ?>">
                            <?= $p['nama'] ?> (Kamar: <?= $p['id_kamar'] ? 'Ada' : '-' ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Bayar</label>
                <input type="date" name="tgl_bayar" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label>Nominal (Rp)</label>
                <input type="number" name="nominal" class="form-control" placeholder="Contoh: 800000" required>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="keterangan" class="form-control">
                    <option value="Tunai">Tunai / Cash</option>
                    <option value="Transfer BCA">Transfer BCA</option>
                    <option value="Transfer BRI">Transfer BRI</option>
                    <option value="Transfer Mandiri">Transfer Mandiri</option>
                    <option value="E-Wallet">E-Wallet (Dana/OVO/Gopay)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Lunas">Lunas</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>

            <div class="form-group">
                <label>Bukti Transfer (Opsional)</label>
                <input type="file" name="bukti_foto" class="form-control" accept=".jpg, .jpeg, .png">
                <small style="color:red; font-size:12px;">*Format: JPG, PNG. Maks 2MB.</small>
            </div>

            <button type="submit" class="btn btn-success" style="width:100%">Simpan Pembayaran</button>
            <a href="../index.php?page=pembayaran" class="btn btn-danger" style="width:100%; text-align:center; margin-top:10px; display:block;">Batal</a>
        </form>
    </div>
</body>
</html>