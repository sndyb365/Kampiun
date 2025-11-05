<?php
session_start();
include("config.php");

// cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// ambil data admin
$admin = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM admin_info WHERE admin_id='$admin_id'"));

// ambil data ringkasan
$users    = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS total FROM user_info"))['total'];
$products = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS total FROM products"))['total'];
$orders   = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS total FROM orders"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; }
        header { background: #007BFF; color: white; padding: 15px; }
        nav a { margin: 0 15px; color: white; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        .card { margin: 15px 0; }
        table { margin-top: 20px; }
    </style>
</head>
<body>
<header>
    <h1><i class="fa-solid fa-user-shield"></i> Dashboard Admin</h1>
    <p>Selamat datang, <b><?= htmlspecialchars($admin['admin_name']); ?></b> (<?= htmlspecialchars($admin['admin_email']); ?>)</p>
    <nav>
        <a href="admin.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="manage_users.php"><i class="fa-solid fa-users"></i> Kelola User</a>
        <a href="manage_products.php"><i class="fa-solid fa-box"></i> Kelola Produk</a>
        <a href="manage_orders.php"><i class="fa-solid fa-cart-shopping"></i> Kelola Pesanan</a>
        <a href="reports.php"><i class="fa-solid fa-file-alt"></i> Laporan</a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> Pengaturan</a>
        <a href="admin_logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
</header>

<div class="container mt-4">
    <!-- Ringkasan Data -->
    <div class="row text-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5><i class="fa-solid fa-users"></i> Total User</h5>
                    <p class="display-6"><?= $users ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5><i class="fa-solid fa-box"></i> Total Produk</h5>
                    <p class="display-6"><?= $products ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5><i class="fa-solid fa-cart-shopping"></i> Total Pesanan</h5>
                    <p class="display-6"><?= $orders ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Produk -->
    <h2 class="mt-5">📦 Data Produk (CRUD)</h2>
    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>ID</th><th>Nama Produk</th><th>Harga</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $q = mysqli_query($db, "SELECT * FROM products LIMIT 10");
        while ($row = mysqli_fetch_assoc($q)) {
            echo "<tr>
                    <td>{$row['product_id']}</td>
                    <td>{$row['product_title']}</td>
                    <td>Rp{$row['product_price']}</td>
                    <td>
                        <a class='btn btn-sm btn-warning' href='edit_product.php?id={$row['product_id']}'><i class='fa-solid fa-pen'></i> Edit</a>
                        <a class='btn btn-sm btn-danger' href='delete_product.php?id={$row['product_id']}' onclick=\"return confirm('Yakin hapus produk ini?');\"><i class='fa-solid fa-trash'></i> Hapus</a>
                    </td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
