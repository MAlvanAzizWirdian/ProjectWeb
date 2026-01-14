<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nyender Enak Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@300;400;500;600&family=Lora:wght@400;500;600&display=swap"rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/index.css">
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
                    <li class="nav-item"><a href="#home" class="nav-link px-2">Beranda</a></li>
                    <li class="nav-item"><a href="#aboutus" class="nav-link px-2">Tentang Kami</a></li>
                    <li class="nav-item"><a href="product.php" class="nav-link px-2">Produk</a></li>
                    <li class="nav-item"><a href="riwayat.php" class="nav-link px-2">Riwayat</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link px-2">Kontak</a></li>
                </ul>
            </div>

            
            <a class="navbar-brand position-absolute top-50 start-50 translate-middle" href="index.php">
                <img src="../PWEBD/assets/logos.png" alt="Boulangerie Logo" width="90" height="75" />
            </a>

        </div>
    </nav>

    <section class="section-divider">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title display-4">Dibuat dengan Semangat, Disajikan dengan Cinta</h2>
                    <p class="lead text-muted" style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem;">
                        Jelajahi pilihan kopi artisanal kami, yang masing-masing dibuat dengan teliti setiap hari,
                        menggunakan resep tradisional Yogyakarta—karena setiap hirupan menceritakan kisah warisan dan keahlian.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="story-section" id="aboutus">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-4">
                    <img src="../PWEBD/assets/tugu.jpg" class="story-image" alt="tugu"  width="500" height="460"/>
                </div>
                <div class="col-lg-6">
                    <div class="story-card">
                        <h2 class="story-title">Kisah Kami Bermula di Jantung Kota Yogyakarta</h2>
                        <p class="story-text">
                            Terinspirasi oleh ketenangan abadi sudut-sudut kota Jogja dan kehangatan secangkir kopi yang
                            diseduh dengan hati, kami menghadirkan tradisi turun-temurun ke meja Anda—aromatis,
                            autentik, dan disajikan dengan dedikasi penuh terhadap kualitas kopi Nusantara.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2 mb-4">
                    <img src="../PWEBD/assets/dapur.webp" class="story-image" alt="French Bread Display"  width="500" height="460"/>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="story-card">
                        <h2 class="story-title">Dari Mesin Sangrai hingga ke Hati: Jiwa Yogyakarta</h2>
                        <p class="story-text">
                            Setiap biji pilihan kami panggang dengan penuh ketelitian untuk menghadirkan ketenangan khas sudut kota Jogja ke meja Anda.
                            Sebuah rasa yang jujur dan hangat, mengukir cerita yang menetap lama setelah aroma kopi berlalu.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="product-section">
        <div class="container">
            <h2 class="section-title display-4 mb-5">Koleksi Unggulan Kami</h2>
            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6">
                    <div class="product-card">
                        <img src="../PWEBD/assets/kopi.png" alt="Classic Croissant" class="product-image">
                        <h3 class="product-name">Kopi Mandala Istimewa</h3>
                        <p class="product-description">Pekat, mantap, istimewa di tiap tetes</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="product-card">
                        <img src="../PWEBD/assets/kopiteh.png" alt="Pain au Chocolat"
                            class="product-image">
                        <h3 class="product-name">Kopi Teh Krida</h3>
                        <p class="product-description">Unik, harum, harmoni kopi dan teh.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="product-card">
                        <img src="../PWEBD/assets/matcha.png" alt="Pain aux Raisins"
                            class="product-image">
                        <h3 class="product-name">Matcha Istimewa</h3>
                        <p class="product-description">Lembut, creamy, hijau yang menenangkan.</p>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <a href="product.php" class="btn btn-elegant btn-lg">
                    <i class="fas fa-eye me-2"></i>Temukan Koleksi Lengkap Kami</a>
            </div>
        </div>
    </section>

    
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
                        <strong>Kedai 1:</strong> Jl. Ali Zaenal PRT 2, Parangtritis, Yogyakarta 55210
                    </a>
                    <a href="#" class="footer-link">
                        <i class="fas fa-store me-2"></i>
                        <strong>Kedai 2:</strong> Jl. Zerox, Kota Gede Sonoan Dikit, Yogyakarta 55224
                    </a>
                </div>

                <div class="col-lg-5 col-md-12">
                    <div class="newsletter-form">
                        <h5 class="footer-title">
                            <i class="fas fa-envelope me-2"></i>Tetap Terhubung</h5>
                        <p class="mb-3" style="opacity: 0.9;">Dapatkan pembaruan bulanan tentang kreasi terbaru kami dan penawaran eksklusif.</p>
                        <div class="d-flex gap-2">
                            <input type="email" class="form-control form-control-custom flex-grow-1"
                                placeholder="Masukan Email Anda">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>