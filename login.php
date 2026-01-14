<?php
if (isset($_GET['redirect'])) {
    $redirect = $_GET['redirect'];
} else {
    $redirect = 'home';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nyender Enak Coffee - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@300;400;500;600&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/login.css?v=2">
</head>

<body>
    
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top position-relative">
        <div class="container d-flex justify-content-between align-items-center position-relative">

            
            <div class="d-flex align-items-center z-1">
                <a href="registrasi.php" class="btn btn-elegant">
                    <i class="fas fa-user-plus me-1"></i>Daftar
                </a>
            </div>

            
            <div class="d-flex align-items-center z-1">
                <ul class="nav" style="white-space: nowrap;">
                    <li class="nav-item"><a href="index.php#home" class="nav-link px-2">Beranda</a></li>
                    <li class="nav-item"><a href="index.php#aboutus" class="nav-link px-2">Tentang Kami</a></li>
                    <li class="nav-item"><a href="product.php" class="nav-link px-2">Produk</a></li>
                    <li class="nav-item"><a href="index.php#contact" class="nav-link px-2">Kontak</a></li>
                </ul>
            </div>


            
            <a class="navbar-brand position-absolute top-50 start-50 translate-middle" href="#">
                <img src="../PWEBD/assets/logos.png" alt="logos" width="90" height="75" />
            </a>

        </div>
    </nav>

    
    <section class="container form-container mt-5 position-absolute top-50 start-50 translate-middle">
        <div class="login-form">
            <div class="text-center">
                <img class="form-logo d-block mx-auto mb-3" src="../PWEBD/assets/logos.png" alt="logos" width="100" height="80">
                <h2 class="form-title">Selamat Datang</h2>
                <?php
                if (isset($_GET['pesan'])) {
                    echo '<div class="message text-center mb-2">';
                    if ($_GET['pesan'] == "gagal") {
                        echo "Login gagal! Username atau password salah!";
                    } else if ($_GET['pesan'] == "logout") {
                        echo "Berhasil logout!";
                    } else if ($_GET['pesan'] == "belum-login") {
                        echo "Silakan login terlebih dahulu.";
                    }
                    echo '</div>';
                }
                ?>
            </div>

            <form class="row g-3" action="ceklogin.php" method="POST">
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                <div class="col-12">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text" id="@"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukan Username" required>
                    </div>
                </div>

                <div class="col-12">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="••••••••">
                </div>

                <div class="row mt-4">
                    <div class="col-md-6 button-section text-md-start">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-sign-in-alt me-1"></i>Masuk
                        </button>
                    </div>

                    <div class="col-md-6 signup-section text-md-end align-self-center mt-3 mt-md-0">
                        <p class="signup-link mb-0">
                            Tidak Punya Akun?
                            <a href="registrasi.php">Daftar Disini</a>
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>