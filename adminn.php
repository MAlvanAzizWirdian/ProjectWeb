<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php?pesan=belum-login");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $nama_produk = mysqli_real_escape_string($konek, $_POST['nama_produk']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $deskripsi = mysqli_real_escape_string($konek, $_POST['deskripsi']);
    $link_gambar = mysqli_real_escape_string($konek, $_POST['link_gambar']);
    
    $query_product = "INSERT INTO products (nama_produk, harga, stok, deskripsi) VALUES ('$nama_produk', $harga, $stok, '$deskripsi')";
    
    if (mysqli_query($konek, $query_product)) {
        $product_id = mysqli_insert_id($konek);
        
        $id_gambar = 'g' . $product_id;
        $query_gambar = "INSERT INTO gambar (id_gambar, linkgambar, product_id) VALUES ('$id_gambar', '$link_gambar', $product_id)";
        mysqli_query($konek, $query_gambar);
        
        $success_msg = "Produk berhasil ditambahkan!";
    } else {
        $error_msg = "Error: " . mysqli_error($konek);
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_stock'])) {
    $product_id = intval($_POST['product_id']);
    $new_stock = intval($_POST['new_stock']);
    
    $query = "UPDATE products SET stok = $new_stock WHERE product_id = $product_id";
    if (mysqli_query($konek, $query)) {
        $success_msg = "Stok berhasil diupdate!";
    } else {
        $error_msg = "Error: " . mysqli_error($konek);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $product_id = intval($_POST['product_id']);
    $nama_produk = mysqli_real_escape_string($konek, $_POST['nama_produk']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $deskripsi = mysqli_real_escape_string($konek, $_POST['deskripsi']);
    $link_gambar = mysqli_real_escape_string($konek, $_POST['link_gambar']);
    
    $query_product = "UPDATE products SET nama_produk='$nama_produk', harga=$harga, stok=$stok, deskripsi='$deskripsi' WHERE product_id=$product_id";
    
    if (mysqli_query($konek, $query_product)) {
        
        $query_gambar = "UPDATE gambar SET linkgambar='$link_gambar' WHERE product_id=$product_id";
        mysqli_query($konek, $query_gambar);
        
        $success_msg = "Produk berhasil diupdate!";
    } else {
        $error_msg = "Error: " . mysqli_error($konek);
    }
}


if (isset($_GET['delete']) && $_GET['delete'] != '') {
    $product_id = intval($_GET['delete']);
    
    mysqli_query($konek, "DELETE FROM gambar WHERE product_id = $product_id");
    
    $query = "DELETE FROM products WHERE product_id = $product_id";
    if (mysqli_query($konek, $query)) {
        $success_msg = "Produk berhasil dihapus!";
    } else {
        $error_msg = "Error: " . mysqli_error($konek);
    }
}


$result = mysqli_query($konek, "SELECT p.*, g.linkgambar FROM products p LEFT JOIN gambar g ON p.product_id = g.product_id ORDER BY p.product_id DESC");


$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_result = mysqli_query($konek, "SELECT p.*, g.linkgambar FROM products p LEFT JOIN gambar g ON p.product_id = g.product_id WHERE p.product_id = $edit_id");
    $edit_product = mysqli_fetch_assoc($edit_result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Nyender Enak Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@300;400;500;600&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0" style="font-family: 'Playfair Display', serif;">
                        <i class="fas fa-cogs me-2"></i>Admin
                    </h1>
                    <p class="mb-0 mt-2" style="opacity: 0.9;">Kelola Produk Nyender Enak Coffee</p>
                </div>
                <div class="col-md-6 text-end">
                    <span class="me-3" style="font-family: 'Lora', serif;">Selamat Datang, <?= $_SESSION['username'] ?></span>
                    <a href="laporan.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-file-alt me-1"></i> Laporan Penjualan</a>
                    <a href="logout.php" class="btn btn-outline-light">
                        <i class="fas fa-sign-out-alt me-1"></i>Keluar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        
        <?php if (isset($success_msg)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?= $success_msg ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error_msg ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>


        <div class="card mb-4">
            <div class="card-header">
                <h3 class="section-title mb-0">
                    <i class="fas fa-plus-circle me-2"></i><?= $edit_product ? 'Edit Product' : 'Tambah Produk' ?>
                </h3>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <?php if ($edit_product): ?>
                        <input type="hidden" name="product_id" value="<?= $edit_product['product_id'] ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_produk" class="form-label fw-bold">Nama Produk</label>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                                    value="<?= $edit_product ? htmlspecialchars($edit_product['nama_produk']) : '' ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="harga" class="form-label fw-bold">Harga (Rp)</label>
                                <input type="number" class="form-control" id="harga" name="harga"
                                    value="<?= $edit_product ? $edit_product['harga'] : '' ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="stok" class="form-label fw-bold">Stok</label>
                                <input type="number" class="form-control" id="stok" name="stok"
                                    value="<?= $edit_product ? $edit_product['stok'] : '' ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="link_gambar" class="form-label fw-bold">URL Gambar</label>
                                <input type="url" class="form-control" id="link_gambar" name="link_gambar"
                                    value="<?= $edit_product ? htmlspecialchars($edit_product['linkgambar']) : '' ?>">
                                <div class="form-text">Masukkan URL gambar yang valid</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?= $edit_product ? htmlspecialchars($edit_product['deskripsi']) : '' ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <?php if ($edit_product): ?>
                            <a href="adminn.php" class="btn btn-outline-elegant me-2">Batal</a>
                            <button type="submit" name="update_product" class="btn btn-elegant">
                                <i class="fas fa-save me-1"></i>Edit Produk
                            </button>
                        <?php else: ?>
                            <button type="submit" name="add_product" class="btn btn-elegant">
                                <i class="fas fa-plus me-1"></i>Tambah Produk
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>


        <div class="card">
            <div class="card-header">
                <h4 class="section-title mb-0">
                    <i class="fas fa-box me-2"></i>Daftar Produk
                </h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Gambar</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Deskripsi</th>
                                <th style="min-width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $row['product_id'] ?></td>
                                <td>
                                    <?php if ($row['linkgambar']): ?>
                                        <img src="<?= htmlspecialchars($row['linkgambar']) ?>" class="product-img" alt="Product">
                                    <?php else: ?>
                                        <div class="product-img bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($row['nama_produk']) ?></strong></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                        <div class="input-group input-group-sm" style="width: 100px;">
                                            <input type="number" name="new_stock" value="<?= $row['stok'] ?>" class="form-control form-control-sm">
                                            <button type="submit" name="update_stock" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </div>
                                    </form>
                                </td>
                                <td><?= htmlspecialchars(substr($row['deskripsi'], 0, 50)) ?>...</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="?edit=<?= $row['product_id'] ?>" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?= $row['product_id'] ?>" class="btn btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this product?')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>