<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penyewa</title>
    <link rel="stylesheet" href="../style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="form-container" style="margin: 50px auto; max-width: 600px;">
        <h3><i class="fa-solid fa-user-plus"></i> Registrasi Penghuni Baru</h3>
        
        <form action="proses_tambah.php" method="POST">
            <div class="form-group">
                <label>Nama Lengkap (Sesuai KTP)</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Asal Kota/Daerah</label>
                <input type="text" name="asal" class="form-control" required>
            </div>

            <div class="row">
                <div class="col form-group">
                    <label>Nomor WhatsApp</label>
                    <input type="text" name="hp" class="form-control" placeholder="08xx..." required>
                </div>
                
                <div class="col form-group">
                    <label>Pilih Kamar (Hanya Kamar Kosong)</label>
                    <select name="id_kamar" class="form-control" required>
                        <option value="">-- Pilih Kamar --</option>
                        <?php
                        // Ambil hanya kamar yang statusnya 'Kosong'
                        $kamar = mysqli_query($conn, "SELECT * FROM kamar WHERE status='Kosong'");
                        while($k = mysqli_fetch_assoc($kamar)):
                        ?>
                            <option value="<?= $k['id_kamar'] ?>"><?= $k['no_kamar'] ?> - Rp <?= number_format($k['harga']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" name="tgl_masuk" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <button type="submit" class="btn btn-success">Simpan Data Penyewa</button>
            <a href="../index.php?page=penyewa" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>