<?php 
include 'admin_header.php';
$message = '';

if (isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Ambil password admin saat ini dari DB
    $sql_pass = "SELECT admin_password FROM admin_info WHERE admin_id = ?";
    $stmt_pass = mysqli_prepare($db, $sql_pass);
    mysqli_stmt_bind_param($stmt_pass, "i", $admin_id);
    mysqli_stmt_execute($stmt_pass);
    $result_pass = mysqli_stmt_get_result($stmt_pass);
    $admin_db_data = mysqli_fetch_assoc($result_pass);

    // Verifikasi password saat ini
    if (password_verify($current_password, $admin_db_data['admin_password'])) {
        // Cek apakah password baru cocok dengan konfirmasi
        if ($new_password === $confirm_password) {
            // Hash password baru
            $new_hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
            
            // Update password di database
            $sql_update = "UPDATE admin_info SET admin_password = ? WHERE admin_id = ?";
            $stmt_update = mysqli_prepare($db, $sql_update);
            mysqli_stmt_bind_param($stmt_update, "si", $new_hashed_password, $admin_id);
            mysqli_stmt_execute($stmt_update);
            
            $message = "<div class='alert alert-success'>Password berhasil diperbarui.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Password baru dan konfirmasi tidak cocok.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Password saat ini salah.</div>";
    }
}
?>

<div class="container main-content">
    <h2 class="mt-4">⚙️ Pengaturan Akun Admin</h2>
    <div class="card mt-4">
        <div class="card-header">
            <h4>Ganti Password</h4>
        </div>
        <div class="card-body">
            <?= $message ?>
            <form method="POST" action="settings.php">
                <div class="mb-3">
                    <label for="current_password" class="form-label">Password Saat Ini</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">Password Baru</label>
                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" name="update_password" class="btn btn-primary">Update Password</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
