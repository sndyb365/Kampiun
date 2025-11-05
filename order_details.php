<?php
require_once 'config.php';

// Keamanan: Pastikan user login
if (!isset($_SESSION['uid'])) {
    header('Location: login_form.php');
    exit();
}

// Keamanan: Pastikan ada ID pesanan di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: orders.php'); // Arahkan ke daftar pesanan jika ID tidak ada
    exit();
}

$user_id = $_SESSION['uid'];
$order_id = (int)$_GET['id'];

// Query 1: Ambil data utama pesanan, pastikan pesanan ini milik user yg login
$sql_order = "SELECT * FROM orders WHERE order_id = ? AND user_id = ?";
$stmt_order = mysqli_prepare($db, $sql_order);
mysqli_stmt_bind_param($stmt_order, "ii", $order_id, $user_id);
mysqli_stmt_execute($stmt_order);
$result_order = mysqli_stmt_get_result($stmt_order);
$order_data = mysqli_fetch_assoc($result_order);

// Jika pesanan tidak ditemukan (atau bukan milik user ini), tendang keluar
if (!$order_data) {
    // Redirect ke halaman daftar pesanan
    header('Location: orders.php');
    exit();
}

// Query 2: Ambil semua item produk dalam pesanan ini
$sql_items = "SELECT oi.quantity, oi.price, p.product_title, p.product_image
              FROM order_items AS oi
              JOIN products AS p ON oi.product_id = p.product_id
              WHERE oi.order_id = ?";
$stmt_items = mysqli_prepare($db, $sql_items);
mysqli_stmt_bind_param($stmt_items, "i", $order_id);
mysqli_stmt_execute($stmt_items);
$items_result = mysqli_stmt_get_result($stmt_items);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan #<?= $order_id ?> - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .details-container { margin-top: 50px; }
        footer { background: #e9ecef; text-align: center; padding: 15px; margin-top: 40px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">E-Commerce</a>
        </div>
    </nav>

    <div class="container details-container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3>Detail Pesanan #<?= htmlspecialchars($order_data['order_id']) ?></h3>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Tanggal Pesanan:</strong> <?= date('d F Y H:i', strtotime($order_data['order_date'])) ?><br>
                        <strong>Status:</strong> <span class="badge bg-warning text-dark"><?= htmlspecialchars($order_data['order_status']) ?></span>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <strong>Total Pembayaran:</strong> 
                        <h4 class="text-primary">Rp <?= number_format($order_data['total_amount'], 0, ',', '.') ?></h4>
                    </div>
                </div>

                <h5 class="mt-4">Item yang Dipesan:</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 10%;">Gambar</th>
                                <th scope="col">Nama Produk</th>
                                <th scope="col" class="text-center">Kuantitas</th>
                                <th scope="col" class="text-end">Harga Satuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($items_result) > 0): ?>
                                <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                                <tr>
                                    <td><img src="product_images/<?= htmlspecialchars($item['product_image']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($item['product_title']) ?>"></td>
                                    <td><?= htmlspecialchars($item['product_title']) ?></td>
                                    <td class="text-center"><?= $item['quantity'] ?></td>
                                    <td class="text-end">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada item detail yang ditemukan untuk pesanan ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <hr>
                <a href="orders.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar Pesanan
                </a>
            </div>
        </div>
    </div>

    <footer class="mt-5">
        <p>&copy; <?= date("Y"); ?> Sistem Informasi E-Commerce | Dibuat untuk pembelajaran</p>
    </footer>
    
</body>
</html>