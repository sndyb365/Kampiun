<?php
// Pastikan config.php di-include HANYA SEKALI.
// __DIR__ memastikan path file selalu benar.
require_once __DIR__ . '/config.php';

// Cek apakah admin sudah login, jika tidak, redirect ke halaman login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Ambil data admin menggunakan prepared statement untuk keamanan
$admin = null;
$sql_admin = "SELECT admin_name, admin_email FROM admin_info WHERE admin_id = ?";
$stmt_admin = mysqli_prepare($db, $sql_admin);
if ($stmt_admin) {
    mysqli_stmt_bind_param($stmt_admin, "i", $admin_id);
    mysqli_stmt_execute($stmt_admin);
    $result_admin = mysqli_stmt_get_result($stmt_admin);
    $admin = mysqli_fetch_assoc($result_admin);
}

// Jika data admin tidak ditemukan (misal: terhapus), logout untuk keamanan
if (!$admin) {
    session_destroy();
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; }
        header { background: #0d6efd; color: white; padding: 1rem 1.5rem; }
        .header-top { display: flex; justify-content: space-between; align-items: center; }
        nav a { margin: 0 10px; color: white; text-decoration: none; padding: 5px 10px; border-radius: 5px; transition: background-color 0.2s; }
        nav a:hover, nav a.active { background-color: rgba(255, 255, 255, 0.2); }
        .card { margin: 15px 0; }
        .main-content { padding-bottom: 2rem; }
        .header-greeting { margin: 0; }
        .header-greeting b { font-weight: 600; }
    </style>
</head>
<body>
<header>
    <div class="header-top">
        <div>
            <h1><i class="fa-solid fa-user-shield"></i> Dashboard Admin</h1>
            <p class="header-greeting">Selamat datang, <b><?= htmlspecialchars($admin['admin_name']); ?></b> (<?= htmlspecialchars($admin['admin_email']); ?>)</p>
        </div>
        <div>
            <a href="admin_logout.php" class="btn btn-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </div>
    <hr>
    <nav>
        <a href="admin.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="manage_users.php"><i class="fa-solid fa-users"></i> Kelola User</a>
        <a href="manage_categories.php"><i class="fa-solid fa-tags"></i> Kelola Kategori</a>
        <a href="manage_products.php"><i class="fa-solid fa-box"></i> Kelola Produk</a>
        <a href="manage_orders.php"><i class="fa-solid fa-cart-shopping"></i> Kelola Pesanan</a>
        <a href="reports.php"><i class="fa-solid fa-file-alt"></i> Laporan</a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> Pengaturan</a>
    </nav>
</header>

