<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Metode request tidak diizinkan. Gunakan GET."
    ]);
    exit();
}

$query = "SELECT p.product_id, p.nama_produk, p.harga, p.stok, p.deskripsi, g.linkgambar
        FROM products p
        LEFT JOIN gambar g ON p.product_id = g.product_id
        ORDER BY p.product_id DESC";

$result = mysqli_query($konek, $query);

if (mysqli_num_rows($result) > 0) {
    $products = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $gambar_final = $row['linkgambar'];
        if (!empty($gambar_final) && strpos($gambar_final, 'http') === false) {
            $base_url = "http://localhost/PWEBD/assets/";
            $gambar_final = $base_url . $gambar_final;
        }

        $item = [
            "id" => intval($row['product_id']),
            "nama" => $row['nama_produk'],
            "harga" => intval($row['harga']),
            "stok" => intval($row['stok']),
            "deskripsi" => $row['deskripsi'],
            "gambar_url" => $gambar_final
        ];
        
        array_push($products, $item);
    }

    // 7. Output JSON Sukses
    echo json_encode([
        "status" => "success",
        "total_data" => count($products),
        "data" => $products
    ], JSON_PRETTY_PRINT);

} else {
    // Jika data kosong
    echo json_encode([
        "status" => "empty",
        "message" => "Tidak ada produk ditemukan"
    ]);
}
?>