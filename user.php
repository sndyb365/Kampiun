<?php
session_start();
include("config.php");

// pastikan user login
if (!isset($_SESSION['uid'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['uid'];

// ⚠️ Perbaikan: di database kolomnya "user_id" bukan "id"
$query = mysqli_query($db, "SELECT * FROM user_info WHERE user_id='$user_id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav a { margin: 0 10px; text-decoration: none; }
        nav { margin-bottom: 20px; }
        h1 { color: #333; }
        .order-list { list-style: none; padding: 0; }
        .order-list li { padding: 8px; border-bottom: 1px solid #ccc; }
    </style>
</head>
<body>
    <h1>Profil Pengguna</h1>
    <p><b>Nama:</b> <?= htmlspecialchars($data['first_name']); ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($data['email']); ?></p>

    <nav>
        <a href="user.php">Beranda</a>
        <a href="update_profile.php">Update Profil</a>
        <a href="my_orders.php">Pesanan Saya</a>
        <a href="logout.php">Logout</a>
    </nav>
    <hr>

    <h2>Pesanan Saya</h2>
    <ul class="order-list">
    <?php
    $orders = mysqli_query($db, "SELECT * FROM orders WHERE user_id='$user_id'");
    if (mysqli_num_rows($orders) > 0) {
        while ($row = mysqli_fetch_assoc($orders)) {
            echo "<li>Pesanan #{$row['order_id']} | Produk ID: {$row['product_id']} | Jumlah: {$row['qty']} | Status: {$row['p_status']}</li>";
        }
    } else {
        echo "<li>Belum ada pesanan.</li>";
    }
    ?>
    </ul>
</body>
</html>
