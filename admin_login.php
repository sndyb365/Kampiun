<?php
session_start();
include("config.php");

// kalau form login dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = mysqli_real_escape_string($db, $_POST['email']);
    $password = $_POST['password'];

    $sql  = "SELECT * FROM admin_info WHERE admin_email='$email' LIMIT 1";
    $result = mysqli_query($db, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // verifikasi password
        if (password_verify($password, $row['admin_password'])) {
            $_SESSION['admin_id']    = $row['admin_id'];
            $_SESSION['admin_name']  = $row['admin_name'];
            $_SESSION['admin_email'] = $row['admin_email'];

            header("Location: admin.php");
            exit();
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Email tidak ditemukan!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-body">
            <h3 class="text-center mb-4">Login Admin</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Email Admin</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Login</button>
            </form>
            <p class="text-center mt-3">Belum punya akun? <a href="admin_register.php">Daftar di sini</a></p>
        </div>
    </div>
</div>
</body>
</html>
