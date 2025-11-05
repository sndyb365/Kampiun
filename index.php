<?php
// Sertakan config.php untuk session dan koneksi database.
require_once 'config.php'; 

// Variabel untuk menampung data user jika login
$user_data = null;

// Menggunakan 'id' (bukan 'user_id')
if (isset($_SESSION['uid'])) {
    $user_id = $_SESSION['uid']; 
    
    // Menggunakan 'id' dan 'name' 
    $sql_user = "SELECT name FROM user_info WHERE id = ?";
    $stmt_user = mysqli_prepare($db, $sql_user);
    
    if($stmt_user) {
        mysqli_stmt_bind_param($stmt_user, "i", $user_id);
        mysqli_stmt_execute($stmt_user);
        $result_user = mysqli_stmt_get_result($stmt_user);
        $user_data = mysqli_fetch_assoc($result_user);
    } else {
        // Gagal prepare statement, mungkin error di SQL
        echo "Error: Gagal mengambil data user.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Beranda - Sistem E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f8f9fa; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .profile-pic { width: 40px; height: 40px; object-fit: cover; }
        .banner { 
            margin: 0; 
            text-align: center; 
            padding: 40px 20px; 
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
        }
        .banner img { width: 100%; max-height: 400px; object-fit: cover; border-radius: 8px; margin-bottom: 20px; }
        .banner h2 { font-size: 32px; font-weight: bold; }
        .banner p { font-size: 18px; }
        section { padding: 40px 20px; }
        .card { margin-bottom: 24px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .card-title { font-weight: bold; }
        .card-price { color: #007BFF; font-size: 1.2rem; font-weight: bold; }
        .alert { border-radius: 0; }
        footer { background: #e9ecef; text-align: center; padding: 15px; margin-top: 40px; }
    </style>
</head>
<body>

<?php 
    if (isset($_SESSION['message'])) {
        echo '<div class="alert alert-success text-center mb-0" role="alert">' . $_SESSION['message'] . '</div>';
        unset($_SESSION['message']);
    }
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">E-Commerce</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="catalog.php">#WhatWeSell</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="promo.php">Promo</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="bot.php" target="_blank">
                        <i class="bi bi-chat-dots-fill me-2"></i>Live Chat
                    </a>
                </li>
                </ul>
            
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="cart.php" title="Keranjang Belanja"><i class="bi bi-cart-fill fs-5"></i><span class="badge rounded-pill bg-danger">0</span></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php if (isset($_SESSION['uid']) && $user_data): // JIKA USER SUDAH LOGIN ?>
                            
                            <img src="https://placehold.co/40x40/28a745/FFFFFF?text=<?= substr($user_data['name'], 0, 1) ?>" class="rounded-circle profile-pic" alt="Profil">
                        
                        <?php else: // JIKA USER BELUM LOGIN ?>
                            <img src="https://placehold.co/40x40/6c757d/FFFFFF?text=G" class="rounded-circle profile-pic" alt="Profil">
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <?php if (isset($_SESSION['uid']) && $user_data): ?>
                            
                            <li class="dropdown-header">Hai, <?= htmlspecialchars($user_data['name']) ?></li>
                            
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-fill me-2"></i>Lihat Profil</a></li>
                            <li><a class="dropdown-item" href="orders.php"><i class="bi bi-box-seam-fill me-2"></i>Pesanan Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="login_form.php">Login</a></li>
                            <li><a class="dropdown-item" href="register_form.php">Registrasi</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="banner">
    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=1200&h=400&fit=crop" alt="Banner E-Commerce">
    <h2>Selamat Datang di Sistem Kami</h2>
    <p>Belanja mudah, cepat, dan terpercaya.</p>
</div>

<section class="container">
    <div class="text-center mb-5">
        <h3>Tentang Sistem</h3>
        <p class="lead">Sistem ini dibuat untuk mempermudah transaksi e-commerce, mulai dari <b>registrasi user</b>, <b>pengelolaan produk</b>, hingga <b>pelaporan transaksi</b>.</p>
    </div>
    <hr class="mb-5">
    <h2 class="text-center mb-4">🛍️ Produk Terbaru</h2>
    <div class="row">
        <?php
        // Kueri ini sudah benar sesuai struktur DB Anda
        $sql_products = "SELECT id, name, price, image FROM products ORDER BY id DESC LIMIT 4";
        $products_result = mysqli_query($db, $sql_products); 
        
        if ($products_result && mysqli_num_rows($products_result) > 0) {
            while($row = mysqli_fetch_assoc($products_result)) {
        ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100">
                        <img src="product_images/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                            <p class="card-price mt-auto">Rp <?= number_format($row['price'], 0, ',', '.') ?></p>
                            
                            <a href="details.php?id=<?= $row['id'] ?>" class="btn btn-secondary btn-sm mt-2">Details</a>
                            
                            <!-- Mengarahkan ke order.php, bukan orders.php -->
                            <a href="order.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm mt-1">Order</a>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo '<p class="text-center">Belum ada produk untuk ditampilkan.</p>';
        }
        ?>
    </div>
</section>

<!-- =========================================================== -->
<!-- === BAGIAN BARU: PRODUK UNGGULAN BERDASARKAN KATEGORI === -->
<!-- =========================================================== -->
<section class="container">
    <hr class="mb-5">
    <h2 class="text-center mb-4">✨ Produk Unggulan #WhatWeSell</h2>
    <?php
    // 1. Ambil beberapa kategori dari database
    $sql_categories = "SELECT * FROM categories LIMIT 2"; // Ambil 2 kategori sebagai contoh
    $categories_result = mysqli_query($db, $sql_categories);

    if ($categories_result && mysqli_num_rows($categories_result) > 0) {
        while ($category = mysqli_fetch_assoc($categories_result)) {
    ?>
            <!-- Tampilkan nama kategori -->
            <h3 class="mt-5 mb-3"><?= htmlspecialchars($category['name']) ?></h3>
            <div class="row">
                <?php
                // 2. Untuk setiap kategori, ambil produknya
                $category_id = $category['id'];
                $sql_cat_products = "SELECT id, name, price, image FROM products WHERE category_id = ? ORDER BY id DESC LIMIT 4";
                $stmt_cat_products = mysqli_prepare($db, $sql_cat_products);
                
                if ($stmt_cat_products) {
                    mysqli_stmt_bind_param($stmt_cat_products, "i", $category_id);
                    mysqli_stmt_execute($stmt_cat_products);
                    $cat_products_result = mysqli_stmt_get_result($stmt_cat_products);

                    if (mysqli_num_rows($cat_products_result) > 0) {
                        while ($product_row = mysqli_fetch_assoc($cat_products_result)) {
                ?>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="card h-100">
                                    <img src="product_images/<?= htmlspecialchars($product_row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product_row['name']) ?>" style="height: 200px; object-fit: cover;">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"><?= htmlspecialchars($product_row['name']) ?></h5>
                                        <p class="card-price mt-auto">Rp <?= number_format($product_row['price'], 0, ',', '.') ?></p>
                                        <a href="details.php?id=<?= $product_row['id'] ?>" class="btn btn-secondary btn-sm mt-2">Details</a>
                                        <a href="order.php?id=<?= $product_row['id'] ?>" class="btn btn-primary btn-sm mt-1">Order</a>
                                    </div>
                                </div>
                            </div>
                <?php
                        }
                    } else {
                        echo '<p>Belum ada produk unggulan untuk kategori ini.</p>';
                    }
                }
                ?>
            </div>
    <?php
        } // akhir loop kategori
    } else {
        echo '<p class="text-center">Belum ada kategori produk untuk ditampilkan.</p>';
    }
    ?>
</section>


<footer>
    <p>&copy; <?= date("Y"); ?> Sistem Informasi E-Commerce | Dibuat untuk pembelajaran</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

