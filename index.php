<?php 
session_start();

// 1. CEK LOGIN
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:login.php");
    exit;
}

include 'koneksi.php'; 

// 2. LOGIKA UMUM & DASHBOARD
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$bulan_ini = date('m');
$tahun_ini = date('Y');

// --- A. Hitung Pendapatan Bulan Ini ---
$query_dash = mysqli_query($conn, "SELECT SUM(nominal) as total FROM pembayaran WHERE MONTH(tgl_bayar)='$bulan_ini' AND YEAR(tgl_bayar)='$tahun_ini'");
$data_dash  = mysqli_fetch_assoc($query_dash);
$pendapatan_bulan_ini = $data_dash['total'] ? $data_dash['total'] : 0;

// --- B. Hitung Keluhan Aktif (Pending/Dikerjakan) ---
$q_keluhan_aktif = mysqli_query($conn, "SELECT COUNT(*) as total FROM keluhan WHERE status != 'Selesai'");
$d_keluhan_aktif = mysqli_fetch_assoc($q_keluhan_aktif);
$jumlah_keluhan_aktif = $d_keluhan_aktif['total'];

// --- C. Statistik Kamar ---
$total_kamar = 0;
$terisi = 0;
$q_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM kamar");
if($q_total) $total_kamar = mysqli_fetch_assoc($q_total)['total'];

$q_terisi = mysqli_query($conn, "SELECT COUNT(*) as terisi FROM kamar WHERE status='Terisi'");
if($q_terisi) $terisi = mysqli_fetch_assoc($q_terisi)['terisi'];

$kosong = $total_kamar - $terisi;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem InaKos - <?= ucfirst($page) ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="sidebar">
        <h2><i class="fa-solid fa-house-chimney"></i> InaKos</h2>
        <div class="menu">
            <a href="index.php?page=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <a href="index.php?page=kamar" class="<?= $page == 'kamar' ? 'active' : '' ?>">
                <i class="fa-solid fa-bed"></i> Data Kamar
            </a>
            <a href="index.php?page=penyewa" class="<?= $page == 'penyewa' ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i> Data Penyewa
            </a>
            <a href="index.php?page=pembayaran" class="<?= $page == 'pembayaran' ? 'active' : '' ?>">
                <i class="fa-solid fa-money-bill-wave"></i> Pembayaran
            </a>
            <a href="index.php?page=tagihan" class="<?= $page == 'tagihan' ? 'active' : '' ?>">
    <i class="fa-solid fa-file-invoice-dollar"></i> Tagihan Bulanan
</a>
            <a href="index.php?page=keluhan" class="<?= $page == 'keluhan' ? 'active' : '' ?>">
                <i class="fa-solid fa-screwdriver-wrench"></i> Keluhan
            </a>
            <a href="index.php?page=laporan" class="<?= $page == 'laporan' ? 'active' : '' ?>">
                <i class="fa-solid fa-file-invoice"></i> Laporan Keuangan
            </a>
            <a href="logout.php" style="margin-top: 50px; background-color: #ff4d4d; color: white;" onclick="return confirm('Yakin ingin keluar?')">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>    
        </div>
    </div>

    <div class="main-content">
        
        <div class="header">
            <h3><i class="fa-solid fa-bars"></i> Halaman: <?= ucfirst($page) ?></h3>
            <div class="user-info">
                <span>Halo, <b>Admin InaKos</b> <i class="fa-solid fa-user-circle" style="font-size: 20px; margin-left: 5px;"></i></span>
            </div>
        </div>

        <?php switch($page): 
            
            // ==========================================================
            // HALAMAN 1: DASHBOARD
            // ==========================================================
            case 'dashboard': ?>
                
                <div class="cards">
                    <div class="card" style="border-left-color: #3498db;">
                        <div class="card-head">
                            <h2><?= $kosong ?> <span style="font-size:14px; color:grey; font-weight:normal;">/ <?= $total_kamar ?> Unit</span></h2>
                            <span>Kamar Kosong</span>
                        </div>
                        <i class="fa-solid fa-door-open icon-bg"></i>
                    </div>

                    <div class="card" style="border-left-color: #2ecc71;">
                        <div class="card-head">
                            <h2><?= $terisi ?> <span style="font-size:14px; color:grey; font-weight:normal;">Orang</span></h2>
                            <span>Total Penghuni</span>
                        </div>
                        <i class="fa-solid fa-users icon-bg"></i>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <h2>Rp <?= number_format($pendapatan_bulan_ini) ?></h2>
                            <span>Pendapatan Bulan Ini</span>
                        </div>
                        <i class="fa-solid fa-money-bill-trend-up icon-bg"></i>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <h2 style="<?= $jumlah_keluhan_aktif > 0 ? 'color: red;' : '' ?>">
                                <?= $jumlah_keluhan_aktif ?>
                            </h2>
                            <span>Keluhan Aktif</span>
                        </div>
                        <div class="card-progress">
                            <small><?= $jumlah_keluhan_aktif > 0 ? 'Segera tangani laporan!' : 'Aman terkendali' ?></small>
                        </div>
                    </div>
                </div>

                <div class="table-container" style="margin-top: 20px; border-left: 4px solid #e74c3c;">
                    <h4><i class="fa-solid fa-triangle-exclamation" style="color: #e74c3c;"></i> Laporan Masalah (Perlu Tindakan)</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Pelapor</th>
                                <th>Masalah</th>
                                <th>Prioritas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $q_dash_kel = mysqli_query($conn, "
                                SELECT keluhan.*, penyewa.nama 
                                FROM keluhan 
                                LEFT JOIN penyewa ON keluhan.id_penyewa = penyewa.id_penyewa 
                                WHERE keluhan.status != 'Selesai' 
                                ORDER BY FIELD(prioritas, 'Tinggi', 'Sedang', 'Rendah'), tgl_lapor ASC
                                LIMIT 5
                            ");

                            if(mysqli_num_rows($q_dash_kel) > 0) {
                                while($k = mysqli_fetch_assoc($q_dash_kel)): 
                            ?>
                                <tr>
                                    <td>
                                        <b><?= htmlspecialchars($k['nama']) ?></b><br>
                                        <small style="color: #777;"><?= date('d M', strtotime($k['tgl_lapor'])) ?></small>
                                    </td>
                                    <td>
                                        <?= $k['masalah'] ?><br>
                                        <?php if($k['status'] == 'Dikerjakan'): ?>
                                            <small style="background: orange; color: white; padding: 2px 5px; border-radius: 3px; font-size: 10px;">Sedang Dikerjakan</small>
                                        <?php else: ?>
                                            <small style="background: grey; color: white; padding: 2px 5px; border-radius: 3px; font-size: 10px;">Menunggu</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($k['prioritas'] == 'Tinggi'): ?>
                                            <span style="color: #e74c3c; font-weight: bold;">Tinggi</span>
                                        <?php elseif($k['prioritas'] == 'Sedang'): ?>
                                            <span style="color: #f39c12; font-weight: bold;">Sedang</span>
                                        <?php else: ?>
                                            <span style="color: #2ecc71;">Rendah</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="index.php?page=keluhan" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;">Cek</a>
                                    </td>
                                </tr>
                            <?php 
                                endwhile; 
                            } else {
                                echo "<tr><td colspan='4' style='text-align:center; color: green; padding: 20px;'>
                                        <i class='fa-solid fa-check-circle'></i> Aman! Tidak ada keluhan aktif.
                                      </td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-container" style="margin-top: 20px;">
                    <h4><i class="fa-solid fa-clock-rotate-left"></i> Transaksi Terakhir</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th><th>Penyewa</th><th>Nominal</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $query_dash_bayar = mysqli_query($conn, "
                                SELECT pembayaran.*, penyewa.nama 
                                FROM pembayaran 
                                LEFT JOIN penyewa ON pembayaran.id_penyewa = penyewa.id_penyewa 
                                ORDER BY pembayaran.tgl_bayar DESC 
                                LIMIT 5
                            ");

                            if(mysqli_num_rows($query_dash_bayar) > 0) {
                                while($d = mysqli_fetch_assoc($query_dash_bayar)): 
                            ?>
                                <tr>
                                    <td><?= date('d-m-Y', strtotime($d['tgl_bayar'])) ?></td>
                                    <td><b><?= htmlspecialchars($d['nama']) ?></b></td>
                                    <td>Rp <?= number_format($d['nominal']) ?></td>
                                    <td>
                                        <span class="status <?= $d['status'] == 'Lunas' ? 'paid' : 'pending' ?>">
                                            <?= $d['status'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php 
                                endwhile; 
                            } else {
                                echo "<tr><td colspan='4' style='text-align:center; color:grey;'>Belum ada riwayat pembayaran.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php break; ?>

            <?php 
            // ==========================================================
            // HALAMAN 2: DATA KAMAR
            // ==========================================================
            case 'kamar': ?>
                <div class="action-bar">
                    <h3>Daftar Inventaris Kamar</h3>
                    <a href="kamar/tambah.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Kamar</a>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No Kamar</th><th>Tipe</th><th>Harga</th><th>Status</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $query = mysqli_query($conn, "SELECT * FROM kamar ORDER BY no_kamar ASC");
                            while($k = mysqli_fetch_assoc($query)): 
                            ?>
                            <tr>
                                <td><b><?= $k['no_kamar'] ?></b></td>
                                <td><?= $k['tipe'] ?></td>
                                <td>Rp <?= number_format($k['harga']) ?></td>
                                <td>
                                    <span class="status <?= $k['status'] == 'Terisi' ? 'paid' : 'pending' ?>" style="font-size: 12px;">
                                        <?= $k['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="kamar/edit.php?id=<?= $k['id_kamar'] ?>" class="btn btn-warning"><i class="fa-solid fa-pen"></i></a>
                                    <a href="kamar/hapus.php?id=<?= $k['id_kamar'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php break; ?>

            <?php 
            // ==========================================================
            // HALAMAN 3: DATA PENYEWA
            // ==========================================================
            case 'penyewa': ?>
                <div class="action-bar">
                    <h4><i class="fa-solid fa-address-card"></i> Data Penghuni Kost</h4>
                    <a href="penyewa/tambah.php" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Registrasi Baru</a>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Penyewa</th><th>Asal</th><th>No. WA</th><th>Kamar</th><th>Tgl Masuk</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $query_sql = "SELECT penyewa.*, kamar.no_kamar 
                                          FROM penyewa 
                                          LEFT JOIN kamar ON penyewa.id_kamar = kamar.id_kamar 
                                          ORDER BY penyewa.nama ASC";
                            $result = mysqli_query($conn, $query_sql);

                            if (!$result) { echo "<tr><td colspan='6'>Error: " . mysqli_error($conn) . "</td></tr>"; }
                            else {
                                while($p = mysqli_fetch_assoc($result)): 
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($p['nama']) ?></td>
                                <td><?= htmlspecialchars($p['asal']) ?></td>
                                <td>
                                    <a href="https://wa.me/<?= $p['hp'] ?>" target="_blank" style="color:#2ecc71; text-decoration: none; font-weight: bold;">
                                        <i class="fa-brands fa-whatsapp"></i> <?= $p['hp'] ?>
                                    </a>
                                </td>
                                <td><b><?= $p['no_kamar'] ? $p['no_kamar'] : '<span style="color:red;">Non-Aktif</span>' ?></b></td>
                                <td><?= date('d/m/Y', strtotime($p['tgl_masuk'])) ?></td>
                                <td>
                                    <a href="penyewa/edit.php?id=<?= $p['id_penyewa'] ?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i></a>
                                    <a href="penyewa/hapus.php?id=<?= $p['id_penyewa'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; } ?>
                        </tbody>
                    </table>
                </div>
            <?php break; ?>

            <?php 
            // ==========================================================
            // HALAMAN 4: PEMBAYARAN
            // ==========================================================
            case 'pembayaran': ?>
                <div class="action-bar">
                    <h3>Riwayat & Input Pembayaran</h3>
                    <a href="pembayaran/tambah.php" class="btn btn-primary"><i class="fa-solid fa-cash-register"></i> Input Pembayaran Baru</a>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th><th>Penyewa</th><th>Nominal</th><th>Metode</th><th>Bukti</th><th>Status</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $q_bayar = mysqli_query($conn, "
                                SELECT pembayaran.*, penyewa.nama 
                                FROM pembayaran 
                                LEFT JOIN penyewa ON pembayaran.id_penyewa = penyewa.id_penyewa 
                                ORDER BY pembayaran.tgl_bayar DESC
                            ");
                            
                            if(mysqli_num_rows($q_bayar) > 0) {
                                while($py = mysqli_fetch_assoc($q_bayar)): 
                            ?>
                            <tr>
                                <td><?= date('d-m-Y', strtotime($py['tgl_bayar'])) ?></td>
                                <td><b><?= htmlspecialchars($py['nama']) ?></b></td>
                                <td>Rp <?= number_format($py['nominal']) ?></td>
                                <td><?= $py['keterangan'] ?></td>
                                <td>
                                    <?php if($py['bukti_foto']): ?>
                                        <a href="img/bukti/<?= $py['bukti_foto'] ?>" target="_blank" style="color:#4361ee; text-decoration:underline;">Lihat</a>
                                    <?php else: ?>
                                        <span style="color:#ccc;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status <?= $py['status'] == 'Lunas' ? 'paid' : 'pending' ?>"><?= $py['status'] ?></span>
                                </td>
                                <td>
                                    <a href="pembayaran/edit.php?id=<?= $py['id_pembayaran'] ?>" class="btn btn-warning" style="padding: 5px 10px;"><i class="fa-solid fa-pen"></i></a>
                                    <a href="pembayaran/hapus.php?id=<?= $py['id_pembayaran'] ?>" class="btn btn-danger" style="padding: 5px 10px;" onclick="return confirm('Hapus data pembayaran ini?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            } else {
                                echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data pembayaran.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php break; ?>

            <?php 
            // ==========================================================
            // HALAMAN BARU: TAGIHAN BULANAN
            // ==========================================================
            case 'tagihan': 
                // 1. Ambil Filter Bulan & Tahun (Default: Bulan Ini)
                $bln_pilih = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
                $thn_pilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
                
                // Array Nama Bulan untuk Dropdown
                $nama_bulan = [
                    '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', 
                    '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', 
                    '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
                ];
            ?>
                <div class="action-bar">
                    <h3>Status Tagihan: <?= $nama_bulan[$bln_pilih] ?> <?= $thn_pilih ?></h3>
                    
                    <form method="GET" action="index.php" style="display:flex; gap:10px;">
                        <input type="hidden" name="page" value="tagihan">
                        
                        <select name="bulan" class="form-control" style="padding: 8px; border-radius: 5px;">
                            <?php foreach($nama_bulan as $key => $val): ?>
                                <option value="<?= $key ?>" <?= $key == $bln_pilih ? 'selected' : '' ?>><?= $val ?></option>
                            <?php endforeach; ?>
                        </select>
                        
                        <select name="tahun" class="form-control" style="padding: 8px; border-radius: 5px;">
                            <?php for($t = 2023; $t <= date('Y')+1; $t++): ?>
                                <option value="<?= $t ?>" <?= $t == $thn_pilih ? 'selected' : '' ?>><?= $t ?></option>
                            <?php endfor; ?>
                        </select>
                        
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Cek</button>
                    </form>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Kamar</th>
                                <th>Penyewa</th>
                                <th>Harga Sewa</th>
                                <th>Status Bulan Ini</th>
                                <th>Tgl Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // LOGIKA UTAMA: LEFT JOIN
                            // Kita ambil SEMUA penyewa aktif.
                            // Lalu kita sambungkan (LEFT JOIN) ke tabel pembayaran berdasarkan ID Penyewa + Bulan + Tahun.
                            // Jika hasilnya NULL, berarti belum bayar.
                            
                            $query_tagihan = mysqli_query($conn, "
                                SELECT 
                                    penyewa.id_penyewa, 
                                    penyewa.nama, 
                                    penyewa.hp, 
                                    kamar.no_kamar, 
                                    kamar.harga,
                                    pembayaran.id_pembayaran,
                                    pembayaran.tgl_bayar,
                                    pembayaran.status as status_bayar
                                FROM penyewa
                                JOIN kamar ON penyewa.id_kamar = kamar.id_kamar
                                LEFT JOIN pembayaran ON penyewa.id_penyewa = pembayaran.id_penyewa 
                                    AND MONTH(pembayaran.tgl_bayar) = '$bln_pilih' 
                                    AND YEAR(pembayaran.tgl_bayar) = '$thn_pilih'
                                ORDER BY kamar.no_kamar ASC
                            ");

                            if(mysqli_num_rows($query_tagihan) > 0) {
                                while($row = mysqli_fetch_assoc($query_tagihan)):
                                    
                                    // Tentukan Status Visual
                                    $status_text = "Belum Bayar";
                                    $status_class = "pending"; // warna merah/kuning
                                    $tgl_bayar_text = "-";

                                    if($row['id_pembayaran']) {
                                        // Ada data di tabel pembayaran
                                        $status_text = $row['status_bayar']; // Lunas / Pending
                                        $status_class = ($row['status_bayar'] == 'Lunas') ? 'paid' : 'urgent';
                                        $tgl_bayar_text = date('d/m/Y', strtotime($row['tgl_bayar']));
                                    }
                            ?>
                            <tr>
                                <td><b><?= $row['no_kamar'] ?></b></td>
                                
                                <td>
                                    <?= htmlspecialchars($row['nama']) ?><br>
                                    <small><?= $row['hp'] ?></small>
                                </td>
                                
                                <td>Rp <?= number_format($row['harga']) ?></td>
                                
                                <td>
                                    <span class="status <?= $status_class ?>">
                                        <?= $status_text ?>
                                    </span>
                                </td>
                                
                                <td><?= $tgl_bayar_text ?></td>
                                
                                <td>
                                    <?php if(!$row['id_pembayaran']): ?>
                                        <a href="pembayaran/tambah.php?penyewa=<?= $row['id_penyewa'] ?>&nominal=<?= $row['harga'] ?>" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">
                                            <i class="fa-solid fa-money-bill"></i> Bayar
                                        </a>

                                        <?php 
                                            $pesan = "Halo kak {$row['nama']}, mau mengingatkan tagihan kos bulan {$nama_bulan[$bln_pilih]} {$thn_pilih} sebesar Rp ".number_format($row['harga'])." belum dibayar ya. Terima kasih.";
                                            $link_wa = "https://wa.me/".$row['hp']."?text=".urlencode($pesan);
                                        ?>
                                        <a href="<?= $link_wa ?>" target="_blank" class="btn" style="background-color: #25D366; color: white; padding: 5px 10px; font-size: 12px;">
                                            <i class="fa-brands fa-whatsapp"></i> Tagih
                                        </a>

                                    <?php else: ?>
                                        <a href="cetak/kwitansi.php?id=<?= $row['id_pembayaran'] ?>" target="_blank" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">
                                            <i class="fa-solid fa-print"></i> Kwitansi
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center;'>Tidak ada data penyewa aktif.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php break; ?>

            <?php 
            // ==========================================================
            // HALAMAN 5: KELUHAN
            // ==========================================================
            case 'keluhan': ?>
                <div class="action-bar">
                    <h3>Daftar Laporan Masalah</h3>
                    <a href="keluhan/tambah.php" class="btn btn-danger"><i class="fa-solid fa-bullhorn"></i> Buat Laporan Baru</a>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th><th>Pelapor</th><th>Masalah</th><th>Prioritas</th><th>Status</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $q_kel = mysqli_query($conn, "
                                SELECT keluhan.*, penyewa.nama 
                                FROM keluhan 
                                LEFT JOIN penyewa ON keluhan.id_penyewa = penyewa.id_penyewa 
                                ORDER BY FIELD(status, 'Pending', 'Dikerjakan', 'Selesai'), tgl_lapor DESC
                            ");

                            if(mysqli_num_rows($q_kel) > 0) {
                                while($kel = mysqli_fetch_assoc($q_kel)): 
                            ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($kel['tgl_lapor'])) ?></td>
                                <td><b><?= htmlspecialchars($kel['nama']) ?></b></td>
                                <td style="max-width:300px;"><?= $kel['masalah'] ?></td>
                                <td>
                                    <?php if($kel['prioritas'] == 'Tinggi'): ?>
                                        <span style="color:#e74c3c; font-weight:bold;"><i class="fa-solid fa-fire"></i> Tinggi</span>
                                    <?php elseif($kel['prioritas'] == 'Sedang'): ?>
                                        <span style="color:#f39c12; font-weight:bold;">Sedang</span>
                                    <?php else: ?>
                                        <span style="color:#2ecc71; font-weight:bold;">Rendah</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $cls = 'pending';
                                    if($kel['status']=='Selesai') $cls='paid'; 
                                    if($kel['status']=='Dikerjakan') $cls='urgent'; 
                                    ?>
                                    <span class="status <?= $cls ?>"><?= $kel['status'] ?></span>
                                </td>
                                <td>
                                    <?php if($kel['status'] != 'Selesai'): ?>
                                        <a href="keluhan/konfirmasi.php?id=<?= $kel['id_keluhan'] ?>" class="btn btn-success" style="padding: 5px 10px;" title="Tandai Selesai" onclick="return confirm('Masalah sudah beres?')"><i class="fa-solid fa-check"></i></a>
                                    <?php endif; ?>
                                    <a href="keluhan/edit.php?id=<?= $kel['id_keluhan'] ?>" class="btn btn-warning" style="padding: 5px 10px;" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="keluhan/hapus.php?id=<?= $kel['id_keluhan'] ?>" class="btn btn-danger" style="padding: 5px 10px;" title="Hapus" onclick="return confirm('Hapus laporan ini?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center;'>Tidak ada keluhan saat ini.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php break; ?>
            
            <?php
            // ==========================================================
            // HALAMAN 6: LAPORAN KEUANGAN
            // ==========================================================
            case 'laporan': 
                // Query Total Semua
                $q_all = mysqli_query($conn, "SELECT SUM(nominal) as total_all FROM pembayaran");
                $d_all = mysqli_fetch_assoc($q_all);
                $total_semua = $d_all['total_all'] ? $d_all['total_all'] : 0;

                // Query Total Bulan Ini
                $bulan_ini = date('m');
                $tahun_ini = date('Y');
                $q_month = mysqli_query($conn, "SELECT SUM(nominal) as total_month FROM pembayaran WHERE MONTH(tgl_bayar)='$bulan_ini' AND YEAR(tgl_bayar)='$tahun_ini'");
                $d_month = mysqli_fetch_assoc($q_month);
                $total_bulan = $d_month['total_month'] ? $d_month['total_month'] : 0;
            ?>
                <div class="action-bar">
                    <h3>Laporan Keuangan</h3>
                    <a href="pembayaran/tambah.php" class="btn btn-success">
                        <i class="fa-solid fa-plus"></i> Input Pemasukan Baru
                    </a>
                </div>

                <div class="dashboard-stats">
                    <div class="stat-card blue">
                        <h4>Total Pemasukan (All Time)</h4>
                        <h2>Rp <?= number_format($total_semua) ?></h2>
                    </div>

                    <div class="stat-card green">
                        <h4>Pemasukan Bulan Ini (<?= date('F') ?>)</h4>
                        <h2>Rp <?= number_format($total_bulan) ?></h2>
                    </div>
                </div>

                <div class="table-container">
                    <h4>Rincian Riwayat Transaksi</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Sumber (Penyewa)</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $q_lap = mysqli_query($conn, "
                                SELECT pembayaran.*, penyewa.nama 
                                FROM pembayaran 
                                LEFT JOIN penyewa ON pembayaran.id_penyewa = penyewa.id_penyewa 
                                ORDER BY tgl_bayar DESC
                            ");

                            if(mysqli_num_rows($q_lap) > 0) {
                                while($row = mysqli_fetch_assoc($q_lap)): 
                            ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($row['tgl_bayar'])) ?></td>
                                <td><b><?= htmlspecialchars($row['nama']) ?></b></td>
                                <td><?= $row['keterangan'] ?></td>
                                <td>Rp <?= number_format($row['nominal']) ?></td>
                                <td>
                                    <span class="status <?= $row['status'] == 'Lunas' ? 'paid' : 'pending' ?>">
                                        <?= $row['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="pembayaran/edit.php?id=<?= $row['id_pembayaran'] ?>" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="pembayaran/hapus.php?id=<?= $row['id_pembayaran'] ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Hapus data keuangan ini?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center;'>Belum ada data transaksi.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php break; ?>

        <?php endswitch; ?>

    </div>
</body>
</html>