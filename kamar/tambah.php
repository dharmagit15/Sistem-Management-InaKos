<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Kamar</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="form-container" style="margin: 50px auto; max-width: 600px;">
        <h3><i class="fa-solid fa-bed"></i> Tambah Kamar Baru</h3>
        <form action="proses_tambah.php" method="POST">
            
            <div class="form-group">
                <label>Nomor Kamar</label>
                <input type="text" name="no_kamar" class="form-control" placeholder="Contoh: A-101" required>
            </div>

            <div class="form-group">
                <label>Tipe Kamar</label>
                <input type="text" name="tipe" class="form-control" placeholder="Contoh: Standard AC / VIP / Ekonomi" required>
            </div>

            <div class="form-group">
                <label>Harga Per Bulan (Rp)</label>
                <input type="number" name="harga" class="form-control" placeholder="Contoh: 800000" required>
            </div>

            <input type="hidden" name="status" value="Kosong">

            <button type="submit" class="btn btn-success">Simpan Data</button>
            <a href="../index.php?page=kamar" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>