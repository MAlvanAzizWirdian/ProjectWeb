<?php
session_start();
include "koneksi.php";

if (isset($_GET['keyword'])) {
    // Ambil kata kunci dan bersihkan agar aman
    $keyword = mysqli_real_escape_string($konek, $_GET['keyword']);
    
    // Query mencari nama produk ATAU deskripsi yang mengandung kata kunci
    // Menggunakan operator LIKE dan tanda persen % (wildcard)
    $query = "SELECT p.*, g.linkgambar
            FROM products p
            LEFT JOIN gambar g ON p.product_id = g.product_id
            WHERE p.nama_produk LIKE '%$keyword%' OR p.deskripsi LIKE '%$keyword%'
            ORDER BY p.product_id DESC";
} else {
    // Query Default (Jika tidak ada pencarian, tampilkan semua)
    $query = "SELECT p.*, g.linkgambar
            FROM products p
            LEFT JOIN gambar g ON p.product_id = g.product_id
            ORDER BY p.product_id DESC";
}

$result = mysqli_query($konek, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi - Nyender Enak Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@300;400;500;600&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/product.css">
</head>

<body>
    
    <div class="cart-overlay" id="cartOverlay"></div>
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top position-relative">
        <div class="container d-flex justify-content-between align-items-center position-relative">
            
            <div class="d-flex align-items-center gap-3 z-1">
                <?php if (isset($_SESSION['username'])): ?>
                    <div class="d-flex align-items-center gap-3 text-dark small">
                        <h5 class="fw-semibold mb-0 px-2" style="font-family: 'Lora', serif;
            font-weight: 500;
            color: var(--dark-brown) !important;">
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
                    <li class="nav-item"><a href="index.php#aboutus" class="nav-link px-2">Tentang Kami</a></li>
                    <li class="nav-item"><a href="#product" class="nav-link px-2">Produk</a></li>
                    <li class="nav-item"><a href="riwayat.php" class="nav-link px-2">Riwayat</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link px-2">Kontak</a></li>
                </ul>

                <a href="historyproduct.php">
                    <div class="cart-icon" id="cartIcon">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if ($jumlah_item > 0): ?>
                            <span class="cart-badge" id="cartBadge"><?= $jumlah_item; ?></span>
                        <?php endif; ?>
                    </div>
                </a>
            </div>

            <a class="navbar-brand position-absolute top-50 start-50 translate-middle" href="index.php">
                <img src="../PWEBD/assets/logos.png" alt="Enak Logo" width="90" height="75" />
            </a>
        </div>
    </nav>
    <?php if (isset($_SESSION['notif'])): ?>
        <div id="notif-alert" class="alert alert-success alert-dismissible fade show text-center shadow" role="alert"
        style="position: fixed; top: 100px; left: 50%; transform: translateX(-50%); z-index: 9999; min-width: 300px; border-radius: 50px;">
            <i class="fas fa-check-circle me-2"></i>
            <?= $_SESSION['notif']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" onclick="document.getElementById('notif-alert').remove();"></button>
        </div>
    <?php unset($_SESSION['notif']); ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
            setTimeout(function() {
                    var alertEl = document.getElementById('notif-alert');
                    if (alertEl) {
                        // Cek apakah Bootstrap sudah jalan?
                        if (typeof bootstrap !== 'undefined') {
                            var bsAlert = new bootstrap.Alert(alertEl);
                            bsAlert.close(); // Tutup pakai animasi Bootstrap
                        } else {
                            alertEl.remove(); // Tutup paksa (hapus elemen) jika Bootstrap error
                        }
                    }
                }, 5000); // 5000ms = 5 detik (sesuai request)
            });
        </script>
    <?php endif; ?>
    <main>
    
        <section class="catalog-hero" style="background-image: url('../PWEBD/assets/bg.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <h1>Koleksi Artisan Kami</h1>
                        <p>Nikmati harmoni unik kopi dan teh yang dipadukan dengan bahan premium dan resep autentik, membawa kehangatan tradisi klasik ke setiap tegukan Anda.</p>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="py-5" id="product">
            <div class="container">
                <div class="container mb-4">
                    <form action="product.php" method="GET" class="row justify-content-center">
                        <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" name="keyword" class="form-control" placeholder="Cari Produk..." value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">
                            <button class="btn" type="submit" style="background-color: #6F4E37; color: white; border: none;"><i class="fas fa-search"></i> Cari</button>
                        </div>
                        </div>
                    </form>
                </div>
                <h2 class="section-title">Dibuat dengan tangan mengikuti tradisi Yogyakarta.</h2>

        <div class="row g-5 justify-content-center">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-lg-4 col-md-6">
            <div class="product-card h-100 position-relative">
                <a href="detailproduct.php?id=<?= $row['product_id']; ?>"class="position-absolute top-0 start-0 w-100 h-100" style="z-index: 1;"></a>
                <div class="product-img-container">
                    <img src="<?= $row['linkgambar']; ?>" alt="<?= $row['nama_produk']; ?>" class="img-fluid">
                </div>

                <div class="card-body d-flex flex-column">
                    <h5 class="product-title text-dark">
                        <?= $row['nama_produk']; ?>
                    </h5>

                <div class="product-stock">
                    <span class="stock-indicator stock-high"></span>
                    <span>Stok (<?= $row['stok']; ?> Tersedia)</span>
                </div>
                <p class="product-price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>

                <form action="proses_pesanan.php" method="POST" class="mt-auto position-relative" style="z-index: 2;">
                    <input type="hidden" name="product_id" value="<?= $row['product_id']; ?>">
                    <input type="hidden" name="nama_produk" value="<?= $row['nama_produk']; ?>">
                    <input type="hidden" name="harga" value="<?= $row['harga']; ?>">
                    <input type="hidden" name="jumlah" value="1">
    
                    <input type="hidden" name="halaman_asal" value="product.php#product">
                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" name="aksi" value="keranjang" class="btn btn-elegant flex-fill" style="font-size: 0.9rem;">
                        <i class="fas fa-shopping-cart me-1"></i> Keranjang</button>
                        <button type="submit" name="aksi" value="beli" class="btn btn-outline-elegant flex-fill" style="font-size: 0.9rem;">
                        <i class="fas fa-credit-card me-1"></i> Beli</button>
                    </div>
                </form>
                </div>
            </div>
            </div>
        <?php endwhile; ?>
        </div>
                    <div class="row">
                    <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                            }
                        } else {
                            echo
                            '<div class="col-12 text-center py-5">
                                <i class="fas fa-mug-hot fa-3x text-muted mb-3"></i>
                                <h4 class="text-muted">Maaf, produk yang kamu cari tidak ada...</h4>
                                <a href="product.php" class="btn btn-outline-dark mt-2">Lihat Semua Menu</a>
                            </div>';
                        }
                    ?>
                    </div>
                </div>
        </section>

        <section class="newsletter-section">
            <div class="container">
                <div class="newsletter-content">
                    <h2 class="newsletter-title">Tetap Terhubung dengan Kedai Kopi Kami</h2>
                    <p class="newsletter-subtitle">Jadilah yang pertama tahu tentang racikan terbaru, menu spesial musiman, dan penawaran eksklusif dari balik bar kopi kami.</p>

                    <div class="newsletter-form">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-8">
                                <input type="email" class="form-control newsletter-input" placeholder="Masukan Email Anda">
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-elegant w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Subscribe
                                </button>
                            </div>
                        </div>
                        <p class="mt-3 mb-0" style="font-size: 0.9rem; opacity: 0.7;">
                            Bergabunglah dengan komunitas pecinta Kopi-kopi Yogyakarta kami. Anda dapat berhenti berlangganan kapan saja.
                        </p>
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
                    <div class="newsletter-form">
                        <h5 class="footer-title">
                            <i class="fas fa-envelope me-2"></i>Tetap Terhubung
                        </h5>
                        <p class="mb-3" style="opacity: 0.9;">Dapatkan pembaruan bulanan tentang kreasi terbaru kami dan penawaran eksklusif.</p>
                        <div class="d-flex gap-2">
                            <input type="email" class="form-control form-control-custom flex-grow-1" placeholder="Masukan Email Anda">
                            <button type="button" class="btn btn-elegant">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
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