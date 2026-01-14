<?php
// FILE: checkout.php
ob_start();
session_start();
include "koneksi.php";

// 1. Cek Login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php?redirect=checkout.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// 2. PROSES BAYAR
if (isset($_POST['bayar'])) {
    
    // --- SKENARIO A: BELI LANGSUNG (1 Barang) ---
    if (isset($_SESSION['beli_langsung'])) {
        $item = $_SESSION['beli_langsung'];
        
        $p_id   = $item['product_id'];
        $qty    = $item['jumlah'];
        $harga  = $item['harga'];
        $total  = $harga * $qty;

        // 1. Simpan ke tabel ORDERS (Sesuai struktur database kamu)
        $query = "INSERT INTO orders (id_user, product_id, jumlah, total_harga) 
                VALUES ('$id_user', '$p_id', '$qty', '$total')";
        mysqli_query($konek, $query);

        // 2. Kurangi Stok
        mysqli_query($konek, "UPDATE products SET stok = stok - $qty WHERE product_id = '$p_id'");

        // 3. Hapus Sesi Beli Langsung
        unset($_SESSION['beli_langsung']);
    }
    
    // --- SKENARIO B: BELI DARI KERANJANG (Banyak Barang) ---
    else {
        // Ambil semua isi keranjang user ini
        // Kita join dengan products untuk ambil harga terbaru biar aman
        $cart_query = mysqli_query($konek, "SELECT c.*, p.harga FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.id_user = '$id_user'");
        
        while ($row = mysqli_fetch_assoc($cart_query)) {
            $p_id   = $row['product_id'];
            $qty    = $row['quantity']; // Pastikan nama kolom di tabel cart 'quantity' atau 'jumlah'
            $harga  = $row['harga'];
            $total  = $harga * $qty;

            // 1. Simpan per item ke tabel ORDERS
            $insert_order = "INSERT INTO orders (id_user, product_id, jumlah, total_harga)
                            VALUES ('$id_user', '$p_id', '$qty', '$total')";
            mysqli_query($konek, $insert_order);

            // 2. Kurangi Stok
            mysqli_query($konek, "UPDATE products SET stok = stok - $qty WHERE product_id = '$p_id'");
        }

        // 3. Kosongkan Keranjang
        mysqli_query($konek, "DELETE FROM cart WHERE id_user = '$id_user'");
    }

    // REDIRECT KE SUKSES
    header("Location: sukses.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout / Pembayaran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow border-0" style="max-width: 600px; margin: 0 auto;">
        <div class="card-body p-5 text-center">
            <h2 class="mb-4">Konfirmasi Pembayaran</h2>
            <p class="text-muted mb-4">Silakan periksa pesanan Anda sebelum membayar.</p>
            
            <div class="alert alert-light border">
                <h5 class="fw-bold">Ringkasan Pesanan:</h5>
                <ul class="list-group list-group-flush text-start">
                <?php
                $grand_total = 0;

                // TAMPILKAN APA YANG AKAN DIBAYAR
                if(isset($_SESSION['beli_langsung'])){
                    // Jika Beli Langsung
                    $item = $_SESSION['beli_langsung'];
                    $subtotal = $item['harga'] * $item['jumlah'];
                    $grand_total = $subtotal;
                    
                    echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                            {$item['nama_produk']} (x{$item['jumlah']})
                            <span>Rp ".number_format($subtotal)."</span>
                        </li>";
                } else {
                    // Jika dari Keranjang
                    $cart_cek = mysqli_query($konek, "SELECT c.*, p.nama_produk, p.harga FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.id_user = '$id_user'");
                    while($k = mysqli_fetch_assoc($cart_cek)){
                        $subtotal = $k['harga'] * $k['quantity'];
                        $grand_total += $subtotal;
                        echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                                {$k['nama_produk']} (x{$k['quantity']})
                                <span>Rp ".number_format($subtotal)."</span>
                            </li>";
                    }
                }
                ?>
                </ul>
                <div class="mt-3 fw-bold fs-4 text-dark">
                    Total: Rp <?= number_format($grand_total) ?>
                </div>
            </div>

            <form action="" method="POST">
                <button type="submit" name="bayar" class="btn btn-dark w-100 py-3 mt-3 fw-bold">
                    <i class="fas fa-money-bill-wave me-2"></i> BAYAR SEKARANG
                </button>
                <a href="product.php" class="btn btn-link text-decoration-none mt-2 text-muted">Batal</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>