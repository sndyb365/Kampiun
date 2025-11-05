<?php
// Sertakan config.php untuk session dan koneksi database.
require_once 'config.php'; 

// Variabel untuk menampung data user jika login
$user_data = null;
if (isset($_SESSION['uid'])) {
    $user_id = $_SESSION['uid'];
    $sql_user = "SELECT name FROM user_info WHERE id = ?";
    $stmt_user = mysqli_prepare($db, $sql_user);
    mysqli_stmt_bind_param($stmt_user, "i", $user_id);
    mysqli_stmt_execute($stmt_user);
    $result_user = mysqli_stmt_get_result($stmt_user);
    $user_data = mysqli_fetch_assoc($result_user);
}

// ===================================================================
// === LOGIKA PENGAMBILAN PRODUK PROMO ===
// ===================================================================

// PERBAIKAN: Query mencari kata 'promo' di kolom 'description'
// dan menggunakan nama kolom yang benar (id, name, price, image)
$search_term = '%promo%';
$sql_promo = "SELECT id, name, price, image 
              FROM products 
              WHERE description LIKE ?
              ORDER BY id DESC";
$stmt_promo = mysqli_prepare($db, $sql_promo);

if ($stmt_promo) {
    mysqli_stmt_bind_param($stmt_promo, "s", $search_term);
    mysqli_stmt_execute($stmt_promo);
    $promo_result = mysqli_stmt_get_result($stmt_promo);
} else {
    die("Error preparing promo statement: " . mysqli_error($db));
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Promo Spesial - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f8f9fa; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .profile-pic { width: 40px; height: 40px; object-fit: cover; }
        section { padding: 40px 20px; }
        .card { margin-bottom: 24px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .card-title { font-weight: bold; }
        .card-price { color: #007BFF; font-size: 1.2rem; font-weight: bold; }
        footer { background: #e9ecef; text-align: center; padding: 15px; margin-top: 40px; }
    </style>
</head>
<body>

<!-- Navbar Dinamis (Sama seperti halaman lain) -->
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">E-Commerce</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link fw-bold" href="catalog.php">#WhatWeSell</a></li>
                <li class="nav-item"><a class="nav-link active" href="promo.php">Promo</a></li>
                <li class="nav-item"><a class="nav-link" href="bot.php" target="_blank"><i class="bi bi-chat-dots-fill me-2"></i>Live Chat</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="cart.php" title="Keranjang Belanja"><i class="bi bi-cart-fill fs-5"></i><span class="badge rounded-pill bg-danger">0</span></a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <?php if ($user_data): ?>
                            <img src="https://placehold.co/40x40/28a745/FFFFFF?text=<?= substr($user_data['name'], 0, 1) ?>" class="rounded-circle profile-pic" alt="Profil">
                        <?php else: ?>
                             <img src="https://placehold.co/40x40/6c757d/FFFFFF?text=G" class="rounded-circle profile-pic" alt="Profil">
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <?php if (isset($_SESSION['uid'])): ?>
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

<section class="container">
    <div class="text-center mb-5">
        <h1 class="display-4">🔥 Penawaran Spesial</h1>
        <p class="lead">Dapatkan produk favorit Anda dengan harga terbaik, hanya untuk waktu terbatas!</p>
    </div>
    
    <div class="row">
        <?php
        if ($promo_result && mysqli_num_rows($promo_result) > 0) {
            while($row = mysqli_fetch_assoc($promo_result)) {
        ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100">
                        <!-- PERBAIKAN: Menggunakan kolom 'image' dan 'name' -->
                        <img src="product_images/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <!-- PERBAIKAN: Menggunakan kolom 'name' dan 'price' -->
                            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                            <p class="card-price mt-auto">Rp <?= number_format($row['price'], 0, ',', '.') ?></p>
                            <!-- PERBAIKAN: Menggunakan 'id' untuk link -->
                            <a href="details.php?id=<?= $row['id'] ?>" class="btn btn-secondary btn-sm mt-2">Details</a>
                            <a href="order.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm mt-1">Order</a>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            // Tampilkan pesan jika tidak ada produk promo yang ditemukan
            echo '<div class="col-12 text-center"><p class="fs-4">Oops! Belum ada promo untuk saat ini. Cek lagi nanti ya!</p></div>';
        }
        ?>
    </div>
</section>

<footer>
    <p>&copy; <?= date("Y"); ?> Sistem Informasi E-Commerce | Dibuat untuk pembelajaran</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
