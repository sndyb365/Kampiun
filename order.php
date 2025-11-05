<?php
// Sertakan config.php untuk session dan koneksi database.
require_once 'config.php';

// KEAMANAN: Pastikan pengguna sudah login
if (!isset($_SESSION['uid'])) {
    header('Location: login_form.php');
    exit();
}

$user_id = $_SESSION['uid'];

// Ambil Product ID dari URL, pastikan valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Error: ID Produk tidak valid.");
}
$product_id_from_url = $_GET['id'];

// === BAGIAN 1: Ambil data user untuk Navbar & Form ===
$sql_user = "SELECT name, address FROM user_info WHERE id = ?";
$stmt_user = mysqli_prepare($db, $sql_user);
if(!$stmt_user) {
    die("Error preparing user statement: " . mysqli_error($db));
}
mysqli_stmt_bind_param($stmt_user, "i", $user_id);
mysqli_stmt_execute($stmt_user);
$result_user = mysqli_stmt_get_result($stmt_user);
$user_data = mysqli_fetch_assoc($result_user);
// Selesai ambil data user

// === BAGIAN 2: Ambil Data Produk yang akan diorder ===
// PERBAIKAN: Menggunakan nama kolom sesuai gambar terakhir: id, name, price, image
$sql_product = "SELECT id, name, price, image FROM products WHERE id = ?";
$stmt_product = mysqli_prepare($db, $sql_product);

if ($stmt_product === false) {
    die("Error: Gagal menyiapkan statement produk. Pesan DB: " . mysqli_error($db));
}

mysqli_stmt_bind_param($stmt_product, "i", $product_id_from_url);
mysqli_stmt_execute($stmt_product);
$result_product = mysqli_stmt_get_result($stmt_product);
$product_data = mysqli_fetch_assoc($result_product);


if (!$product_data) {
    die("Error: Produk dengan ID #$product_id_from_url tidak valid atau tidak ditemukan di database.");
}

// === BAGIAN 3: Proses Checkout (jika form disubmit) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $quantity = (int)$_POST['quantity'];
    $shipping_address = $_POST['shipping_address'];
    $total_price = $quantity * $product_data['price'];

    // 1. Simpan ke tabel 'orders'
    $sql_insert_order = "INSERT INTO orders (user_id, total, status, shipping_address) VALUES (?, ?, 'Pending', ?)";
    $stmt_insert_order = mysqli_prepare($db, $sql_insert_order);

    if ($stmt_insert_order) {
        mysqli_stmt_bind_param($stmt_insert_order, "ids", $user_id, $total_price, $shipping_address);
        
        if (!mysqli_stmt_execute($stmt_insert_order)) {
            die("Error saat menyimpan pesanan: " . mysqli_error($db));
        }

        $new_order_id = mysqli_insert_id($db);

        // 2. Simpan ke tabel 'order_items'
        // PERBAIKAN: Menggunakan product_id dari data produk yang diambil
        $sql_insert_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt_insert_item = mysqli_prepare($db, $sql_insert_item);

        if ($stmt_insert_item) {
            mysqli_stmt_bind_param($stmt_insert_item, "iiid", $new_order_id, $product_data['id'], $quantity, $product_data['price']);
            
            if (!mysqli_stmt_execute($stmt_insert_item)) {
                die("Error saat menyimpan item pesanan: " . mysqli_error($db));
            }

            $_SESSION['message'] = "Pesanan Anda #$new_order_id telah berhasil dibuat!";
            
            session_write_close();
            
            header("Location: orders.php");
            exit();

        } else {
            die("Error: Gagal menyiapkan statement untuk item pesanan.");
        }

    } else {
        die("Error: Gagal menyiapkan statement untuk pesanan.");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Pesanan - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .profile-pic { width: 40px; height: 40px; object-fit: cover; }
        .order-container { margin-top: 50px; }
        .product-image-sm { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
        footer { background: #e9ecef; text-align: center; padding: 15px; margin-top: 40px; }
    </style>
</head>
<body>

<!-- Navbar lengkap dan dinamis -->
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">E-Commerce</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link fw-bold" href="catalog.php">#WhatWeSell</a></li>
                <li class="nav-item"><a class="nav-link" href="promo.php">Promo</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="bot.php" target="_blank">
                        <i class="bi bi-chat-dots-fill me-2"></i>Live Chat
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="cart.php" title="Keranjang Belanja"><i class="bi bi-cart-fill fs-5"></i><span class="badge rounded-pill bg-danger">0</span></a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php if ($user_data): ?>
                            <img src="https://placehold.co/40x40/28a745/FFFFFF?text=<?= substr($user_data['name'], 0, 1) ?>" class="rounded-circle profile-pic" alt="Profil">
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li class="dropdown-header">Hai, <?= htmlspecialchars($user_data['name']) ?></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-fill me-2"></i>Lihat Profil</a></li>
                        <li><a class="dropdown-item" href="orders.php"><i class="bi bi-box-seam-fill me-2"></i>Pesanan Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container order-container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4">🛒 Konfirmasi Pesanan Anda</h2>
            <div class="card">
                <div class="card-body">
                    <form action="order.php?id=<?= $product_data['id'] ?>" method="POST">
                        <!-- Detail Produk -->
                        <div class="d-flex align-items-center mb-4">
                            <!-- PERBAIKAN: Menampilkan 'image' dan 'name' -->
                            <img src="product_images/<?= htmlspecialchars($product_data['image']) ?>" alt="<?= htmlspecialchars($product_data['name']) ?>" class="product-image-sm me-3">
                            <div>
                                <h4 class="mb-1"><?= htmlspecialchars($product_data['name']) ?></h4>
                                <h5 class="text-primary fw-bold">Rp <?= number_format($product_data['price'], 0, ',', '.') ?></h5>
                            </div>
                        </div>

                        <hr>

                        <!-- Form Pemesanan -->
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Jumlah</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Alamat Pengiriman</label>
                            <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" required><?= htmlspecialchars($user_data['address'] ?? '') ?></textarea>
                            <small class="form-text text-muted">Pastikan alamat Anda sudah benar.</small>
                        </div>
                        
                        <hr>

                        <div class="d-grid">
                            <button type="submit" name="place_order" class="btn btn-primary btn-lg">
                                <i class="bi bi-bag-check-fill me-2"></i>Buat Pesanan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="index.php">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>

<footer class="mt-5"><p>&copy; <?= date("Y"); ?> Sistem Informasi E-Commerce</p></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

