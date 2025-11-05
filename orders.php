<?php
// Sertakan config.php untuk session dan koneksi database.
require_once 'config.php';

// KEAMANAN: Pastikan pengguna sudah login
if (!isset($_SESSION['uid'])) {
    header('Location: login_form.php');
    exit();
}

$user_id = $_SESSION['uid']; 
$mode = 'list'; // Mode default: 'list' atau 'detail'
$page_title = 'Pesanan Saya';

// === Ambil data user untuk Navbar Dinamis (Dibutuhkan di kedua mode) ===
$sql_user = "SELECT name FROM user_info WHERE id = ?";
$stmt_user = mysqli_prepare($db, $sql_user);
mysqli_stmt_bind_param($stmt_user, "i", $user_id);
mysqli_stmt_execute($stmt_user);
$result_user = mysqli_stmt_get_result($stmt_user);
$user_data = mysqli_fetch_assoc($result_user);
// Selesai ambil data user

// ===================================================================
// === LOGIKA DUAL-MODE (LIST vs DETAIL) ===
// ===================================================================

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    // --- MODE 2: TAMPILKAN DETAIL PESANAN ---
    $mode = 'detail';
    $page_title = 'Detail Pesanan';
    $order_id_from_url = $_GET['id'];

    // Ambil Info Pesanan Utama (dari tabel 'orders')
    $sql_order_main = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
    $stmt_order_main = mysqli_prepare($db, $sql_order_main);
    mysqli_stmt_bind_param($stmt_order_main, "ii", $order_id_from_url, $user_id);
    mysqli_stmt_execute($stmt_order_main);
    $order_main_result = mysqli_stmt_get_result($stmt_order_main);
    $order_data = mysqli_fetch_assoc($order_main_result);

    if (!$order_data) {
        die("Error: Pesanan #${order_id_from_url} tidak ditemukan atau bukan milik Anda (User ID Sesi: ${user_id}).");
    }

    // === PERBAIKAN: Sesuaikan kueri JOIN dengan struktur tabel final ===
    // Mengambil dari 'order_items' dan JOIN 'products'
    $sql_items = "SELECT 
                    oi.quantity, 
                    oi.price, 
                    p.name AS product_name, 
                    p.image AS product_image 
                  FROM 
                    order_items AS oi
                  JOIN 
                    products AS p ON oi.product_id = p.id
                  WHERE 
                    oi.order_id = ?";
    $stmt_items = mysqli_prepare($db, $sql_items);
    mysqli_stmt_bind_param($stmt_items, "i", $order_id_from_url);
    mysqli_stmt_execute($stmt_items);
    $items_result = mysqli_stmt_get_result($stmt_items);

} else {
    // --- MODE 1: TAMPILKAN DAFTAR PESANAN (DEFAULT) ---
    $mode = 'list';
    
    // Kueri ini sudah benar sesuai gambar
    $sql_orders = "SELECT id, total, status, order_date 
                   FROM orders 
                   WHERE user_id = ? 
                   ORDER BY id DESC";
                   
    $stmt_orders = mysqli_prepare($db, $sql_orders);
    
    if ($stmt_orders === false) {
        die("Error preparing statement: " . mysqli_error($db));
    }
    
    mysqli_stmt_bind_param($stmt_orders, "i", $user_id);
    mysqli_stmt_execute($stmt_orders);
    $orders_result = mysqli_stmt_get_result($stmt_orders);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $page_title ?> - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .profile-pic { width: 40px; height: 40px; object-fit: cover; }
        .container-padding { margin-top: 50px; }
        .order-card { margin-bottom: 20px; }
        .item-image { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
        footer { background: #e9ecef; text-align: center; padding: 15px; margin-top: 40px; }
    </style>
</head>
<body>

<!-- Navbar Lengkap & Dinamis -->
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
                <li class="nav-item"><a class="nav-link" href="promo.php">Promo</a></li>
                <li class="nav-item"><a class="nav-link" href="bot.php" target="_blank"><i class="bi bi-chat-dots-fill me-2"></i>Live Chat</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="cart.php" title="Keranjang Belanja"><i class="bi bi-cart-fill fs-5"></i><span class="badge rounded-pill bg-danger">0</span></a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <?php if ($user_data): ?>
                            <img src="https://placehold.co/40x40/28a745/FFFFFF?text=<?= substr($user_data['name'], 0, 1) ?>" class="rounded-circle profile-pic" alt="Profil">
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li class="dropdown-header">Hai, <?= htmlspecialchars($user_data['name']) ?></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-fill me-2"></i>Lihat Profil</a></li>
                        <li><a class="dropdown-item active" href="orders.php"><i class="bi bi-box-seam-fill me-2"></i>Pesanan Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container container-padding">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <?php if ($mode == 'detail'): ?>
                <!-- TAMPILAN DETAIL PESANAN -->
                <a href="orders.php" class="btn btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat Pesanan</a>
                <h2 class="mb-3">Detail Pesanan #<?= $order_data['id'] ?></h2>
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Status:</strong><br>
                                <span class="badge bg-warning text-dark fs-6"><?= htmlspecialchars($order_data['status']) ?></span>
                            </div>
                            <div class="col-md-4">
                                <strong>Tanggal Pesan:</strong><br>
                                <?= date('d F Y', strtotime($order_data['order_date'])) ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Total Pembayaran:</strong><br>
                                <span class="fw-bold fs-5 text-primary">Rp <?= number_format($order_data['total'], 0, ',', '.') ?></span>
                            </div>
                        </div>
                        <hr>
                        <strong>Alamat Pengiriman:</strong><br>
                        <p class="mb-0"><?= htmlspecialchars($order_data['shipping_address'] ?: 'Alamat tidak tersedia') ?></p>
                    </div>
                </div>
                <h4 class="mb-3">Barang yang Dipesan</h4>
                <div class="card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 100px;">Produk</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Harga Satuan</th>
                                    <th scope="col">Kuantitas</th>
                                    <th scope="col" class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($items_result && mysqli_num_rows($items_result) > 0): ?>
                                    <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                                        <tr>
                                            <td>
                                                <img src="product_images/<?= htmlspecialchars($item['product_image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" class="item-image">
                                            </td>
                                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                                            <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td class="text-end">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center">Data item untuk pesanan ini tidak ditemukan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            <?php else: // ($mode == 'list') ?>
                <!-- TAMPILAN DAFTAR PESANAN -->
                <h2 class="mb-4">Riwayat Pesanan Saya</h2>
                <?php if ($orders_result && mysqli_num_rows($orders_result) > 0): ?>
                    <?php while($order = mysqli_fetch_assoc($orders_result)): ?>
                        <div class="card order-card">
                            <div class="card-header d-flex justify-content-between">
                                <div><strong>Order ID:</strong> #<?= $order['id'] ?></div>
                                <div><strong>Tanggal:</strong> <?= date('d F Y', strtotime($order['order_date'])) ?></div>
                            </div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <p class="card-text mb-1"><strong>Status:</strong> <span class="badge bg-warning text-dark"><?= htmlspecialchars($order['status']) ?></span></p>
                                        <p class="card-text"><strong>Total:</strong> <span class="fw-bold fs-5 text-primary">Rp <?= number_format($order['total'], 0, ',', '.') ?></span></p>
                                    </div>
                                    <div class="col-md-6 text-md-end">
                                        <a href="orders.php?id=<?= $order['id'] ?>" class="btn btn-outline-primary">Lihat Detail Pesanan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center"><p class="fs-4">Anda belum memiliki riwayat pesanan.</p><a href="catalog.php" class="btn btn-primary">Mulai Belanja Sekarang</a></div>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </div>
</div>

<footer class="mt-5"><p>&copy; <?= date("Y"); ?> Sistem Informasi E-Commerce</p></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

