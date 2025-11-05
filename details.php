<?php
// Sertakan file konfigurasi untuk koneksi database dan session
require_once 'config.php';

// 1. Cek apakah ada ID produk di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Jika tidak ada, redirect kembali ke halaman utama
    header('Location: index.php');
    exit();
}

// 2. Ambil ID produk dan pastikan itu adalah angka (untuk keamanan)
$product_id = (int)$_GET['id'];

// 3. Siapkan query untuk mengambil data produk spesifik
// Menggunakan prepared statement untuk mencegah SQL Injection
$sql = "SELECT product_title, product_price, product_desc, product_image FROM products WHERE product_id = ?";
$stmt = mysqli_prepare($db, $sql);

// 4. Bind parameter ID ke query
mysqli_stmt_bind_param($stmt, "i", $product_id);

// 5. Eksekusi query
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// 6. Fetch data produk
$product = mysqli_fetch_assoc($result);

// 7. Cek apakah produk ditemukan
if (!$product) {
    echo "Produk tidak ditemukan.";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail: <?= htmlspecialchars($product['product_title']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .product-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-top: 50px;}
        .product-image { max-width: 100%; border-radius: 8px; }
        .product-price { color: #007BFF; font-size: 1.8rem; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container product-container">
        <div class="row">
            <div class="col-md-6">
                <img src="product_images/<?= htmlspecialchars($product['product_image']) ?>" alt="<?= htmlspecialchars($product['product_title']) ?>" class="product-image">
            </div>
            <div class="col-md-6">
                <h2><?= htmlspecialchars($product['product_title']) ?></h2>
                <hr>
                <p class="product-price">Rp <?= number_format($product['product_price'], 0, ',', '.') ?></p>
                <h4>Deskripsi Produk</h4>
                <p><?= nl2br(htmlspecialchars($product['product_desc'])) ?></p>
                
                <a href="order.php?id=<?= $product_id ?>" class="btn btn-primary btn-lg mt-3">Order Sekarang</a>
                <a href="index.php" class="btn btn-secondary btn-lg mt-3">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>