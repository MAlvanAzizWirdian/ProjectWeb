<?php
// 1. Setup
include "koneksi.php";
session_start();

// Cek Admin (Aktifkan jika fitur login admin sudah siap)
// if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

// 2. Filter Tanggal
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

// 3. Query Data
$query = "SELECT o.*, u.firstname, u.lastname, p.nama_produk, p.harga
        FROM orders o JOIN user u ON o.id_user = u.id_user JOIN products p ON o.product_id = p.product_id WHERE DATE(o.tanggal_order)
        BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY o.tanggal_order DESC";

$result = mysqli_query($konek, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="css/laporan.css?v=<?= time(); ?>">
</head>

<body class="p-4">

<div class="container card-laporan p-5">
    
    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase">Laporan Penjualan</h2>
        <h4 class="mb-3">Nyender Enak Coffee</h4>
        <p class="text-muted fst-italic">Periode: <?= date('d M Y', strtotime($tgl_awal)); ?> s/d <?= date('d M Y', strtotime($tgl_akhir)); ?></p>
        <hr style="border-top: 2px solid var(--coffee-brown); opacity: 0.5; width: 50%; margin: 0 auto;">
    </div>

    <form method="GET" class="row g-3 mb-5 no-print p-4 rounded filter-box">
        <div class="col-md-3">
            <label class="form-label fw-bold small text-uppercase" style="color: var(--coffee-brown);">Dari Tanggal</label>
            <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal; ?>" style="border: 1px solid #dcdcdc;">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold small text-uppercase" style="color: var(--coffee-brown);">Sampai Tanggal</label>
            <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir; ?>" style="border: 1px solid #dcdcdc;">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-brown w-100"><i class="fas fa-filter me-1"></i> Filter</button>
        </div>
        <div class="col-md-4 d-flex align-items-end justify-content-end gap-2">
            <button type="button" onclick="window.print()" class="btn btn-brown"><i class="fas fa-print me-1"></i> Cetak</button>
            <a href="adminn.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle border">
            <thead class="table-head-brown text-center">
                <tr>
                    <th class="py-3">No</th>
                    <th class="py-3">Tanggal</th>
                    <th class="py-3">Pelanggan</th>
                    <th class="py-3">Menu</th>
                    <th class="py-3">Harga</th>
                    <th class="py-3">Qty</th>
                    <th class="py-3">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $grand_total = 0;
                
                if(mysqli_num_rows($result) > 0):
                    while($row = mysqli_fetch_assoc($result)):
                        $grand_total += $row['total_harga'];
                ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_order'])); ?><br><small class="text-muted"><?= date('H:i', strtotime($row['tanggal_order'])); ?></small></td>
                        <td><?= $row['firstname'] . ' ' . $row['lastname']; ?></td>
                        <td><?= $row['nama_produk']; ?></td>
                        <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td class="text-center"><?= $row['jumlah']; ?></td>
                        <td class="text-end fw-bold" style="color: var(--coffee-dark);">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted fst-italic">Tidak ada data penjualan pada periode ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            
            <tfoot>
                <tr class="filter-box">
                    <td colspan="6" class="text-end fw-bold fs-5 py-3" style="color: var(--coffee-brown);">TOTAL PENDAPATAN</td>
                    <td class="text-end fw-bold fs-5 py-3" style="color: var(--coffee-dark);">Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="row mt-5 pt-5">
        <div class="col-md-4 offset-md-8 text-center">
            <p class="mb-5">Yogyakarta, <?= date('d F Y'); ?></p>
            <p class="fw-bold border-top border-dark d-inline-block px-5 pt-2 mt-4">Admin / Pemilik</p>
        </div>
    </div>

</div>

</body>
</html>