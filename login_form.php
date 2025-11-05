<?php
// Memanggil file config untuk koneksi $db dan session_start()
require_once 'config.php';

// Kalau sudah login, langsung arahkan ke halaman utama (index.php)
if (isset($_SESSION['uid'])) {
    header("Location: index.php");
    exit();
}

$error = "";

// Cek jika tombol login ditekan
if (isset($_POST['login_user'])) {
    
    // 1. Pastikan koneksi $db ada
    if (!$db) {
        $error = "❌ Gagal terhubung ke database.";
    } else {
        $email = mysqli_real_escape_string($db, $_POST['email']);
        $password = mysqli_real_escape_string($db, $_POST['password']);

        // --- PERBAIKAN 1 ---
        // Menggunakan kolom 'id', bukan 'user_id'
        $sql = "SELECT id, password FROM user_info WHERE email = ? LIMIT 1"; 
        
        $stmt = mysqli_prepare($db, $sql);

        // 2. Pastikan $stmt berhasil dibuat
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);

            if ($user) {
                // Cek password (masih menggunakan md5 sesuai kode Anda)
                // PERINGATAN: Ini tidak aman! Lihat catatan di bawah.
                if ($user['password'] == md5($password)) {
                    
                    // --- PERBAIKAN 2 ---
                    // Menggunakan 'id' dari hasil query, bukan 'user_id'
                    $_SESSION['uid'] = $user['id']; 
                    $_SESSION['message'] = "Selamat datang kembali!";
                    
                    header("Location: index.php"); // Arahkan ke halaman utama
                    exit();
                } else {
                    $error = "❌ Password salah!";
                }
            } else {
                $error = "❌ Email tidak ditemukan!";
            }
            // Selalu tutup statement
            mysqli_stmt_close($stmt);
        } else {
            // Error jika $stmt gagal (misal: tabel 'user_info' tidak ada)
            $error = "❌ Terjadi kesalahan pada server. (SQL Prepare Failed)";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card {
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-6 col-lg-5">
                <div class="card">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="card-title text-center mb-4">Login Akun</h3>
                        
                        <?php if ($error != ""): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="login_form.php">
                            <div class="mb-3">
                                <label for="email" class="form-label">Alamat Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email Anda" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password Anda" required>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" name="login_user" class="btn btn-primary">Login</button>
                            </div>
                        </form>
                        
                        <p class="text-center mt-3 text-muted">
                            Belum punya akun? <a href="register_form.php">Daftar di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>