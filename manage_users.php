<?php 
include 'admin_header.php';

// Logika untuk menghapus user
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $user_id_to_delete = $_GET['id'];
    $sql_delete = "DELETE FROM user_info WHERE id = ?";
    $stmt_delete = mysqli_prepare($db, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "i", $user_id_to_delete);
    mysqli_stmt_execute($stmt_delete);
    echo "<div class='alert alert-success'>User berhasil dihapus.</div>";
}

// Ambil semua data user
$result_users = mysqli_query($db, "SELECT id, name, email, phone FROM user_info ORDER BY id DESC");
?>

<div class="container main-content">
    <h2 class="mt-4">👥 Kelola Pengguna</h2>
    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = mysqli_fetch_assoc($result_users)): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['phone']) ?></td>
                <td>
                    <a href="manage_users.php?action=delete&id=<?= $user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus user ini?');">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
