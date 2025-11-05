<?php
session_start();
include("config.php");

// kalau form registrasi dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = mysqli_real_escape_string($db, $_POST['name']);
    $email    = mysqli_real_escape_string($db, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO admin_info (admin_name, admin_email, admin_password) 
            VALUES ('$name', '$email', '$password')";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Admin baru berhasil ditambahkan! Silakan login.'); window.location='admin_login.php';</script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($db);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-body">
            <h3 class="text-center mb-4">Registrasi Admin Baru</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Admin</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Admin</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Tambah Admin</button>
            </form>
            <p class="text-center mt-3">Sudah punya akun? <a href="admin_login.php">Login di sini</a></p>
        </div>
    </div>
</div>
</body>
</html>
