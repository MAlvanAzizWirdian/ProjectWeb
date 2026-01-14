<?php
session_start();
include "koneksi.php";

$product_id = $_GET['id'];

$query = "SELECT p.product_id, p.nama_produk, p.harga, p.stok, p.deskripsi, g.linkgambar
        FROM products p
        LEFT JOIN gambar g ON p.product_id = g.product_id
        WHERE p.product_id = $product_id";

$result = mysqli_query($konek, $query);
$produk = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nyender Enak Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@300;400;500;600&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/detailproduct.css">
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

            
            <div class="d-flex align-items-center z-1 gap-3">
                <ul class="nav" style="white-space: nowrap;">
                    <li class="nav-item"><a href="index.php" class="nav-link px-2">Beranda</a></li>
                    <li class="nav-item"><a href="product.php#product" class="nav-link px-2">Produk</a></li>
                    <li class="nav-item"><a href="riwayat.php" class="nav-link px-2">Riwayat</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link px-2">Kontak</a></li>
                </ul>

                <a href="historyproduct.php" class="position-relative ms-1" style="text-decoration: none; color: #4a4a4a; font-size: 1.4rem;">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if ($total_keranjang > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px; border: 2px solid #fff;">
                            <?= $total_keranjang; ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
            </div>

            
            <a class="navbar-brand position-absolute top-50 start-50 translate-middle" href="index.php">
                <img src="../PWEBD/assets/logos.png" alt="Boulangerie Logo" width="90" height="75" />
            </a>
        </div>
    </nav>
    <?php if (isset($_SESSION['notif'])): ?>
        <div class="alert alert-success alert-dismissible fade show text-center shadow" role="alert"
        style="position: fixed; top: 100px; left: 50%; transform: translateX(-50%); z-index: 9999; min-width: 300px; border-radius: 50px;">
            <i class="fas fa-check-circle me-2"></i>
            <?= $_SESSION['notif']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    
        <?php unset($_SESSION['notif']); ?><script>
            setTimeout(function() {
                let alert = document.querySelector('.alert');
                if (alert) {
                    let bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 3000);
        </script>
    <?php endif; ?>

    <main>
    
        <section class="product-section">
            <div class="container">
                <div class="row g-5 align-items-center">
                    
                    <div class="col-lg-6">
                        <div class="product-image-container">
                            <img src="<?= $produk['linkgambar'] ?>" alt="<?= $produk['nama_produk'] ?>" class="product-image img-fluid">
                        </div>
                    </div>

                    
                    <div class="col-lg-6">
                        <h1 class="product-title"><?= $produk['nama_produk'] ?></h1>
                        <p class="product-description">
                            <?= $produk['deskripsi'] ?>
                        </p>

                        
                        <div class="price-section">
                            <p class="product-price">Rp <?= number_format($produk['harga'], 2, ',', '.') ?></p>
                            <form action="proses_pesanan.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $produk['product_id'] ?>">
                                <input type="hidden" name="nama_produk" value="<?= $produk['nama_produk'] ?>">
                                <input type="hidden" name="harga" value="<?= $produk['harga'] ?>">
                                <div class="row g-3 align-items-center mb-4">
                                    <div class="col-auto">
                                        <label for="quantity" class="form-label fw-bold">Kuantitas:</label>
                                    </div>
                                    <div class="col-auto">
                                        <input type="number" id="quantity" name="jumlah" value="1" min="1" max="<?= $produk['stok']; ?>" class="form-control quantity-input">
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex">
                                    <button type="submit" name="aksi" value="keranjang" class="btn btn-elegant btn-lg">
                                        <i class="fas fa-shopping-cart me-2"></i>Masukan Keranjang
                                    </button>
                                    <button type="submit" name="aksi" value="beli" class="btn btn-outline-elegant btn-lg">
                                        <i class="fas fa-credit-card me-2"></i>Beli Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    
    <footer class="footer-section" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">
                        <i class="fas fa-phone-alt me-2"></i>Kontak Kami
                    </h5>
                    <a href="tel:+6285722340471" class="footer-link">
                        <i class="fas fa-phone me-2"></i>0857-2234-0471 (Fauzan)
                    </a>
                    <a href="tel:+6288200351459" class="footer-link">
                        <i class="fas fa-phone me-2"></i>0882-0035-1459 (Angga)
                    </a>
                    <a href="tel:+6285722340471" class="footer-link">
                        <i class="fas fa-phone me-2"></i>0833-4563-5374 (Alvan)
                    </a>
                    <a href="tel:+6288200351459" class="footer-link">
                        <i class="fas fa-phone me-2"></i>0891-0431-3269 (Rayhan)
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="footer-title">
                        <i class="fas fa-map-marker-alt me-2"></i>Lokasi Kami
                    </h5>
                    <a href="#" class="footer-link">
                        <i class="fas fa-store me-2"></i>
                        <strong>Kedai 1:</strong> Jl. Ali Zaenal PRT 2, Parangtritis, Yogyakarta 55210, Parangtritis, Yogyakarta 55210
                    </a>
                    <a href="#" class="footer-link">
                        <i class="fas fa-store me-2"></i>
                        <strong>Kedai 2:</strong> Jl. Zerox, Kota Gede Sonoan Dikit, Yogyakarta 55224
                    </a>
                </div>

                <div class="col-lg-5 col-md-12">
                    <h5 class="footer-title">
                        <i class="fas fa-envelope me-2"></i>Tetap Terhubung
                    </h5>
                    <p class="mb-3" style="opacity: 0.9;">Dapatkan pembaruan bulanan tentang kreasi terbaru kami dan penawaran eksklusif.</p>
                    <div class="d-flex gap-2">
                        <input type="email" class="form-control newsletter-input flex-grow-1" placeholder="Masukan Email Anda">
                        <button type="button" class="btn btn-elegant">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>

            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0" style="opacity: 0.8;">© 2026 Nyender Enak Yogyakarta Istimewa. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex justify-content-md-end justify-content-center gap-3 mt-3 mt-md-0">
                        <a href="#" class="footer-link" style="font-size: 1.5rem;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="footer-link" style="font-size: 1.5rem;">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="footer-link" style="font-size: 1.5rem;">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>