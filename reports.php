<?php 
include 'admin_header.php';

// Kalkulasi total pendapatan dari pesanan yang 'Completed'
$revenue_query = mysqli_query($db, "SELECT SUM(total) AS total_revenue FROM orders WHERE status = 'Completed'");
$total_revenue = mysqli_fetch_assoc($revenue_query)['total_revenue'] ?? 0;

// Ambil 5 produk terlaris
$top_products_query = mysqli_query($db, "
    SELECT p.product_title, SUM(oi.quantity) as total_sold
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    GROUP BY oi.product_id
    ORDER BY total_sold DESC
    LIMIT 5
");
?>

<div class="container main-content">
    <h2 class="mt-4">📊 Laporan Penjualan</h2>

    <div class="card mt-4">
        <div class="card-header">
            <h4>Ringkasan Keuangan</h4>
        </div>
        <div class="card-body">
            <h5>Total Pendapatan (dari Pesanan Selesai):</h5>
            <p class="display-5 text-success">Rp <?= number_format($total_revenue, 0, ',', '.') ?></p>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h4>Produk Terlaris</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Total Terjual</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = mysqli_fetch_assoc($top_products_query)): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['product_title']) ?></td>
                        <td><?= $product['total_sold'] ?> unit</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
