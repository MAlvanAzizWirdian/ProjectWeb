<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ... (kode pengambilan variabel lain tetap sama) ...
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $notelp = $_POST['notelp'];
    $username = $_POST['username'];
    
    // 1. Ambil password asli
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $address = $_POST['address'];

    if ($password != $confirm) {
        echo "<script>alert('Password dan konfirmasi tidak cocok!'); window.history.back();</script>";
        exit();
    }

    // ... (validasi empty tetap sama) ...

    // 2. TAMBAHKAN KODE INI: Enkripsi password sebelum query insert
    // Mengubah "rahasia123" menjadi "$2y$10$7s8..."
    $password_encrypted = password_hash($password, PASSWORD_DEFAULT);

    // 3. UBAH QUERY: Gunakan $password_encrypted, BUKAN $password
    // Perhatikan variabel di values saya ganti jadi $password_encrypted
    $sql = mysqli_query($konek, "INSERT INTO user(firstname, lastname, email, notelp, username, password, alamat)
            VALUES ('$firstname', '$lastname', '$email', '$notelp', '$username', '$password_encrypted', '$address')");

    if ($sql) {
        header("Location: login.php");
        exit();
    } else {
        echo "Error ". mysqli_error($konek);
    }

    mysqli_close($konek);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nyender Enak Coffee - Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@300;400;500;600&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/registrasi.css?v=2">
</head>

<body>
    
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top position-relative">
        <div class="container d-flex justify-content-between align-items-center position-relative">

            
            <div class="d-flex align-items-center z-1">
                <a href="login.php?redirect=home">
                    <button type="button" class="btn btn-outline-elegant me-2">
                    <i class="fas fa-sign-in-alt me-1"></i>Login
                </button>
                </a>
                <a href="registrasi.php" class="btn btn-elegant">
                    <i class="fas fa-user-plus me-1"></i>Sign Up
                </a>
            </div>

            
            <div class="d-flex align-items-center z-1">
                <ul class="nav" style="white-space: nowrap;">
                    <li class="nav-item"><a href="index.php" class="nav-link px-2">Beranda</a></li>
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
        <div class="registration-form">
            <div class="text-center">
                <h2 class="form-title">Tetap Terhubung dengan Kedai Kopi Kami</h2>
            </div>
            
            <form class="row g-3" action="" method="post">
                <div class="col-md-6">
                    <label for="first-name" class="form-label">Nama Depan</label>
                    <input type="text" class="form-control" id="first-name" name="firstname" placeholder="Contoh: Raden" required>
                </div>
                
                <div class="col-md-6">
                    <label for="last-name" class="form-label">Nama Belakang</label>
                    <input type="text" class="form-control" id="last-name" name="lastname" placeholder="Contoh: Joko" required>
                </div>
                
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: Joko43@gmail.com">
                </div>

                <div class="col-md-6">
                    <label for="notelp" class="form-label">Nomor Handphone</label>
                    <input type="text" class="form-control" id="notelp" name="notelp" placeholder="Contoh: 0812-3456-7890" required>
                </div>

                
                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text" id="@"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Contoh: Alfunk" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="••••••••">
                </div>
                
                <div class="col-md-6">
                    <label for="confirm-password" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="confirm" name="confirm" placeholder="••••••••">
                </div>
                
                <div class="col-12">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea name="address" id="address" class="form-control" placeholder="Contoh: UAD Sonoan Dikit" rows="3"></textarea>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6 button-section text-md-start">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-paper-plane me-1"></i>Daftar
                        </button>
                        <button type="reset" class="btn btn-reset">
                            <i class="fas fa-redo-alt me-1"></i>Reset
                        </button>
                    </div>
                    
                    <div class="col-md-6 login-section text-md-end align-self-center mt-3 mt-md-0">
                        <p class="login-link mb-0">
                            Sudah memiliki akun?
                            <a href="login.php">Login Di sini</a>
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>