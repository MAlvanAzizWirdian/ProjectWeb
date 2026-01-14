<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php?redirect=historyproduct.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// LOGIKA UPDATE JUMLAH (Tetap sama, tidak perlu diubah)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_jumlah'])) {
    $product_id = intval($_POST['product_id']);
    $jumlah_baru = intval($_POST['jumlah_baru']);

    if ($jumlah_baru > 0) {
        mysqli_query($konek, "UPDATE cart SET quantity = $jumlah_baru WHERE id_user = $id_user AND product_id = $product_id");
    }
    // Refresh halaman agar hitungan terupdate
    header("Location: historyproduct.php");
    exit();
}

// Hapus item
if (isset($_GET['hapus'])) {
    $product_id = intval($_GET['hapus']);
    mysqli_query($konek, "DELETE FROM cart WHERE id_user = $id_user AND product_id = $product_id");
    header("Location: historyproduct.php");
    exit();
}

// Ambil data keranjang
$query = mysqli_query($konek, "SELECT c.*, p.nama_produk, p.harga FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.id_user = $id_user");

$items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($query)) {
    $subtotal = $row['harga'] * $row['quantity'];
    $row['subtotal'] = $subtotal;
    $items[] = $row;
    $total += $subtotal;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Nyender Enak Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@300;400;500;600&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/historyproduct.css">
</head>

<body>
    
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top position-relative">
        <div class="container d-flex justify-content-between align-items-center position-relative">

            <div class="d-flex align-items-center gap-3 z-1">
                <?php if (isset($_SESSION['username'])): ?>
                    <div class="d-flex align-items-center gap-3 text-dark small">
                        <h5 class="fw-semibold mb-0 px-2" style="font-family: 'Lora', serif; font-weight: 500; color: var(--dark-brown) !important;">
                            Halo <?= $_SESSION['username'] ?>
                        </h5>
                        <a href="logout.php" class="btn btn-sm btn-outline-elegant">
                            <i class="fas fa-sign-out-alt me-1"></i>Keluar
                        </a>
                    </div>
                <?php else: ?>
                    <a href="login.php?redirect=home" class="btn btn-outline-elegant">
                        <i class="fas fa-sign-in-alt me-1"></i>Masuk
                    </a>
                    <a href="registrasi.php" class="btn btn-elegant">
                        <i class="fas fa-user-plus me-1"></i>Daftar
                    </a>
                <?php endif; ?>
            </div>

            <div class="d-flex align-items-center z-1">
                <ul class="nav" style="white-space: nowrap;">
                    <li class="nav-item"><a href="index.php" class="nav-link px-2">Beranda</a></li>
                    <li class="nav-item"><a href="product.php#product" class="nav-link px-2">Produk</a></li>
                    <li class="nav-item"><a href="riwayat.php" class="nav-link px-2">Riwayat</a></li>
                </ul>
            </div>

            <a class="navbar-brand position-absolute top-50 start-50 translate-middle" href="home.php">
                <img src="../PWEBD/assets/logos.png" alt="Boulangerie Logo" width="90" height="75" />
            </a>
        </div>
    </nav>

    <main>
        <section class="cart-section">
            <div class="container">
                <div class="cart-card">
                    
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="home.php">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="product.php">Produk</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Keranjang Belanja</li>
                        </ol>
                    </nav>

                    <?php if (count($items) > 0): ?>
                        <div class="table-responsive mb-4">
                            <table class="table table-striped align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col">Produk</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Kuantitas</th>
                                        <th scope="col">Subtotal</th>
                                        <th scope="col">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><span class="product-badge"><?= htmlspecialchars($item['nama_produk']); ?></span></td>
                                        <td class="price">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                                        <td>
                                            <form method="post" class="d-flex align-items-center">
                                                <input type="hidden" name="update_jumlah" value="1">
                                                <input type="hidden" name="product_id" value="<?= $item['product_id']; ?>">
                                                
                                                <input type="number" name="jumlah_baru" value="<?= $item['quantity']; ?>" min="1" class="form-control form-control-sm"
                                                style="width: 80px;" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="price">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                        <td>
                                            <a href="?hapus=<?= $item['product_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">
                                                <i class="fas fa-trash me-1"></i>Hapus
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-secondary fw-bold">
                                        <td colspan="3">Total</td>
                                        <td class="price">Rp <?= number_format($total, 0, ',', '.'); ?></td>
                                        <td>
                                            <a href="checkout.php" class="btn btn-elegant btn-sm">
                                                <i class="fas fa-credit-card me-1"></i>Checkout
                                            </a>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart" style="font-size: 4rem; color: var(--dark-brown); opacity: 0.3; margin-bottom: 1rem;"></i>
                            <h3>Kosongkan Keranjang</h3>
                            <p>Silakan pilih produk dari katalog kami untuk mulai berbelanja.</p>
                            <a href="product.php" class="btn btn-elegant mt-3">
                                <i class="fas fa-arrow-left me-2"></i>LIHAT PRODUK
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                        <a href="product.php" class="back-button">
                            <i class="fas fa-arrow-left"></i>
                            KEMBALI KE KATALOG PRODUK
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>