<?php
// 1. Error Reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include "koneksi.php";

// 2. Cek Login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

if (!isset($konek) && isset($conn)) {
    $konek = $conn;
}

$id_user = $_SESSION['id_user'];

// --- LOGIKA HAPUS ---
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $q_hapus = "DELETE FROM orders WHERE order_id = '$id_hapus' AND id_user = '$id_user'";
    
    if (mysqli_query($konek, $q_hapus)) {
        $_SESSION['notif'] = "Riwayat pesanan berhasil dihapus.";
    } else {
        $_SESSION['notif'] = "Gagal menghapus data.";
    }
    header("Location: riwayat.php");
    exit();
}
// --------------------

// 3. Ambil Data
$query = "SELECT o.*, p.nama_produk, p.harga as harga_satuan, g.linkgambar 
          FROM orders o 
          JOIN products p ON o.product_id = p.product_id 
          LEFT JOIN gambar g ON p.product_id = g.product_id
          WHERE o.id_user = '$id_user' 
          ORDER BY o.order_id DESC";

$result = mysqli_query($konek, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@300;400;500;600&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/historyproduct.css">
    
    <link rel="stylesheet" href="css/riwayat.css">

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom fixed-top position-relative">
        <div class="container d-flex justify-content-between align-items-center position-relative">
            <div class="d-flex align-items-center gap-3 z-1">
                <h5 class="fw-semibold mb-0 px-2" style="font-family: 'Lora', serif; font-weight: 500; color: var(--dark-brown) !important;">
                    Halo <?= isset($_SESSION['username']) ? $_SESSION['username'] : 'User' ?>
                </h5>
            </div>

            <div class="d-flex align-items-center z-1">
                <ul class="nav" style="white-space: nowrap;">
                    <li class="nav-item"><a href="index.php" class="nav-link px-2">Beranda</a></li>
                    <li class="nav-item"><a href="product.php" class="nav-link px-2">Produk</a></li>
                    <li class="nav-item"><a href="riwayat.php" class="nav-link px-2 fw-bold">Riwayat</a></li>
                </ul>
            </div>
            
            <a class="navbar-brand position-absolute top-50 start-50 translate-middle" href="index.php">
                <img src="../PWEBD/assets/logos.png" alt="Logo" width="90" height="75" />
            </a>
        </div>
    </nav>

    <?php if (isset($_SESSION['notif'])): ?>
        <div id="notif-alert" class="alert alert-success alert-dismissible fade show text-center shadow" role="alert" 
            style="position: fixed; top: 100px; left: 50%; transform: translateX(-50%); z-index: 9999; min-width: 300px; border-radius: 50px;">
            <i class="fas fa-check-circle me-2"></i>
            <?= $_SESSION['notif']; ?>
            <button type="button" class="btn-close" onclick="document.getElementById('notif-alert').remove();"></button>
        </div>
        <?php unset($_SESSION['notif']); ?>
        <script>
            setTimeout(function() {
                var el = document.getElementById('notif-alert');
                if(el) el.remove();
            }, 3000);
        </script>
    <?php endif; ?>

    <main style="padding-top: 50px; padding-bottom: 50px;">
        <div class="container">
            
            <div class="text-center mb-5 mt-5">
                <h2 style="font-family: 'Playfair Display', serif; color: #3d2b1f;">Riwayat Pesanan</h2>
                <p class="text-muted">Daftar menu yang pernah kamu nikmati.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-9">
                    
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="card card-riwayat p-3">
                                <div class="row align-items-center">
                                    
                                    <div class="col-md-3 col-4">
                                        <?php $gambar = !empty($row['linkgambar']) ? $row['linkgambar'] : 'assets/default.jpg'; ?>
                                        <img src="<?= $gambar; ?>" alt="Menu" class="img-menu">
                                    </div>

                                    <div class="col-md-5 col-8">
                                        <div class="mb-2">
                                            <span class="date-badge">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                <?= date('d M Y, H:i', strtotime($row['tanggal_order'])); ?>
                                            </span>
                                        </div>
                                        <h5 class="mb-1" style="font-family: 'Playfair Display', serif; font-weight: 600;">
                                            <?= $row['nama_produk']; ?>
                                        </h5>
                                        <small class="text-muted">
                                            <?= $row['jumlah']; ?> porsi x Rp <?= number_format($row['harga_satuan'], 0, ',', '.'); ?>
                                        </small>
                                    </div>

                                    <div class="col-md-4 col-12 mt-3 mt-md-0 text-md-end">
                                        <p class="mb-1 text-muted small">Total Bayar</p>
                                        <div class="total-price mb-3">
                                            Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?>
                                        </div>
                                        
                                        <div class="d-flex gap-2 justify-content-md-end justify-content-start">
                                            <a href="?hapus=<?= $row['order_id']; ?>"
                                            onclick="return confirm('Hapus riwayat ini?')" class="btn btn-hapus rounded-pill px-3 py-1 text-decoration-none" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>

                                            <a href="detailproduct.php?id=<?= $row['product_id']; ?>" class="btn btn-beli-lagi rounded-pill px-3 py-1 text-decoration-none">
                                                Beli Lagi
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-mug-hot mb-3" style="font-size: 4rem; color: #ddd;"></i>
                            <h4 class="text-muted">Belum ada transaksi</h4>
                            <p class="mb-4">Ayo pesan kopi pertamamu!</p>
                            <a href="product.php" class="btn btn-dark">Lihat Menu</a>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>