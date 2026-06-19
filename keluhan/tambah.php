<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Keluhan Baru</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="form-container" style="margin: 50px auto; max-width: 600px;">
        <h3><i class="fa-solid fa-triangle-exclamation"></i> Input Keluhan Baru</h3>
        <form action="proses_tambah.php" method="POST">
            
            <div class="form-group">
                <label>Nama Pelapor (Penyewa)</label>
                <select name="id_penyewa" class="form-control" required>
                    <option value="">-- Pilih Penyewa --</option>
                    <?php
                    // Ambil data penyewa diurutkan dari A-Z
                    $q = mysqli_query($conn, "SELECT * FROM penyewa ORDER BY nama ASC");
                    while($p = mysqli_fetch_assoc($q)):
                    ?>
                        <option value="<?= $p['id_penyewa'] ?>"><?= $p['nama'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Lapor</label>
                <input type="date" name="tgl_lapor" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label>Detail Masalah</label>
                <textarea name="masalah" class="form-control" rows="3" placeholder="Contoh: Lampu kamar mandi mati..." required></textarea>
            </div>

            <div class="form-group">
                <label>Prioritas</label>
                <select name="prioritas" class="form-control">
                    <option value="Rendah">Rendah (Bisa ditunda)</option>
                    <option value="Sedang">Sedang (Perlu segera)</option>
                    <option value="Tinggi">Tinggi (Darurat)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-danger" style="width:100%">Simpan Laporan</button>
            <a href="../index.php?page=keluhan" class="btn btn-warning" style="width:100%; text-align:center; margin-top:10px; display:block;">Batal</a>
        </form>
    </div>
</body>
</html>