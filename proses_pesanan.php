<?php
// FILE: proses_pesanan.php
session_start();
include "koneksi.php";

// Pastikan user login
if (!isset($_SESSION['id_user'])) {
    // Redirect ke login, setelah login balik lagi ke sini (opsional) atau ke home
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_user     = $_SESSION['id_user'];
    $product_id  = intval($_POST['product_id']);
    $nama_produk = $_POST['nama_produk'];
    $harga       = intval($_POST['harga']);
    $jumlah      = intval($_POST['jumlah']);
    $aksi        = $_POST['aksi'];
    
    // TANGKAP HALAMAN ASAL (Default ke detailproduct kalau kosong)
    $halaman_asal = isset($_POST['halaman_asal']) ? $_POST['halaman_asal'] : "detailproduct.php?id=$product_id";

    // ... (Validasi jumlah biarkan sama) ...

    if ($aksi == "keranjang") {
        // ... (Query simpan ke database biarkan sama) ...
        $cek = mysqli_query($konek, "SELECT * FROM cart WHERE id_user = $id_user AND product_id = $product_id");
        if (mysqli_num_rows($cek) > 0) {
            mysqli_query($konek, "UPDATE cart SET quantity = quantity + $jumlah WHERE id_user = $id_user AND product_id = $product_id");
        } else {
            mysqli_query($konek, "INSERT INTO cart (id_user, product_id, quantity) VALUES ($id_user, $product_id, $jumlah)");
        }

        // SIMPAN PESAN
        $_SESSION['notif'] = "Berhasil masuk keranjang!";
        
        // REDIRECT DINAMIS (Sesuai asal halaman)
        header("Location: " . $halaman_asal);
        exit();

    } elseif ($aksi == "beli") {
        // ... (Kode beli biarkan sama) ...
        $_SESSION['beli_langsung'] = array(
            'product_id' => $product_id,
            'nama_produk' => $nama_produk,
            'harga' => $harga,
            'jumlah' => $jumlah
        );
        header("Location: checkout.php");
        exit();
    }
}
?>