<?php 
include 'admin_header.php';

// Logika untuk update status pesanan
if (isset($_POST['update_status'])) {
    $order_id_to_update = $_POST['order_id'];
    $new_status = $_POST['status'];
    $sql_update = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt_update = mysqli_prepare($db, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "si", $new_status, $order_id_to_update);
    mysqli_stmt_execute($stmt_update);
    echo "<div class='alert alert-success'>Status pesanan #{$order_id_to_update} berhasil diperbarui.</div>";
}

// Ambil semua data pesanan, gabungkan dengan nama user
$sql_orders = "SELECT o.id, o.order_date, o.total, o.status, u.name 
               FROM orders o 
               JOIN user_info u ON o.user_id = u.id 
               ORDER BY o.id DESC";
$result_orders = mysqli_query($db, $sql_orders);
?>

<div class="container main-content">
    <h2 class="mt-4">🛒 Kelola Pesanan</h2>
    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>ID Pesanan</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($order = mysqli_fetch_assoc($result_orders)): ?>
            <tr>
                <td>#<?= $order['id'] ?></td>
                <td><?= htmlspecialchars($order['name']) ?></td>
                <td><?= date('d M Y', strtotime($order['order_date'])) ?></td>
                <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                <td>
                    <form method="POST" action="manage_orders.php" class="d-flex">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <select name="status" class="form-select form-select-sm">
                            <option value="Pending" <?= ($order['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="Processing" <?= ($order['status'] == 'Processing') ? 'selected' : '' ?>>Processing</option>
                            <option value="Shipped" <?= ($order['status'] == 'Shipped') ? 'selected' : '' ?>>Shipped</option>
                            <option value="Completed" <?= ($order['status'] == 'Completed') ? 'selected' : '' ?>>Completed</option>
                            <option value="Cancelled" <?= ($order['status'] == 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-sm btn-info ms-2">Update</button>
                    </form>
                </td>
                <td>
                    <a href="order_details_admin.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-secondary">
                        <i class="fa-solid fa-eye"></i> Detail
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
