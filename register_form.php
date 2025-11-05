<?php
// Memanggil file config untuk koneksi $db dan session_start()
require_once 'config.php';

// Kalau sudah login, langsung arahkan ke halaman utama (index.php)
if (isset($_SESSION['uid'])) {
    header("Location: index.php");
    exit();
}

$error = "";
$success = "";

// Cek jika tombol register ditekan
if (isset($_POST['reg_user'])) {
    
    // 1. Pastikan koneksi $db ada
    if (!$db) {
        $error = "❌ Gagal terhubung ke database.";
    } else {
        // Ambil semua data dari form
        $name = mysqli_real_escape_string($db, $_POST['name']);
        $email = mysqli_real_escape_string($db, $_POST['email']);
        $password = mysqli_real_escape_string($db, $_POST['password']);
        $address = mysqli_real_escape_string($db, $_POST['address']);
        $phone = mysqli_real_escape_string($db, $_POST['phone']);

        // --- VALIDASI ---
        // 1. Cek apakah email sudah ada
        $sql_check = "SELECT id FROM user_info WHERE email = ? LIMIT 1";
        $stmt_check = mysqli_prepare($db, $sql_check);
        mysqli_stmt_bind_param($stmt_check, "s", $email);
        mysqli_stmt_execute($stmt_check);
        $result_check = mysqli_stmt_get_result($stmt_check);

        if (mysqli_num_rows($result_check) > 0) {
            $error = "❌ Email ini sudah terdaftar. Silakan gunakan email lain.";
        } else {
            // 2. Cek apakah ada field yang kosong (opsional, bisa ditambah)
            if (empty($name) || empty($email) || empty($password) || empty($address) || empty($phone)) {
                $error = "❌ Semua kolom wajib diisi.";
            } else {
                // --- PROSES INSERT ---
                
                // 3. PERBAIKAN KEAMANAN: Hash password! JANGAN GUNAKAN MD5.
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                // 4. Kueri INSERT yang benar (sesuai kolom database: name, email, password, address, phone)
                $sql_insert = "INSERT INTO user_info (name, email, password, address, phone) VALUES (?, ?, ?, ?, ?)";
                $stmt_insert = mysqli_prepare($db, $sql_insert);

                if ($stmt_insert) {
                    // 'sssss' berarti 5 variabel tipe string
                    mysqli_stmt_bind_param($stmt_insert, "sssss", $name, $email, $hashed_password, $address, $phone);
                    
                    if (mysqli_stmt_execute($stmt_insert)) {
                        $success = "✅ Registrasi berhasil! Silakan <a href='login_form.php'>login di sini</a>.";
                    } else {
                        $error = "❌ Registrasi gagal. Silakan coba lagi.";
                    }
                    mysqli_stmt_close($stmt_insert);
                } else {
                    $error = "❌ Terjadi kesalahan pada server. (SQL Prepare Failed)";
                }
            }
        }
        mysqli_stmt_close($stmt_check);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .register-container {
            /* Menambah padding agar tidak terlalu mepet atas bawah */
            padding: 50px 0; 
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
    <div class="container register-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-6 col-lg-5">
                <div class="card">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="card-title text-center mb-4">Buat Akun Baru</h3>
                        
                        <?php if ($error != ""): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        <?php if ($success != ""): ?>
                            <div class="alert alert-success"><?= $success // Izinkan HTML untuk link login ?></div>
                        <?php endif; ?>

                        <form method="POST" action="register_form.php">
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap Anda" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Alamat Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Buat password yang kuat" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="address" class="form-label">Alamat</label>
                                <textarea class="form-control" id="address" name="address" rows="3" placeholder="Masukkan alamat lengkap Anda" required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="Masukkan nomor telepon aktif" required>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" name="reg_user" class="btn btn-primary">Register</button>
                            </div>
                        </form>
                        
                        <p class="text-center mt-3 text-muted">
                            Sudah punya akun? <a href="login_form.php">Login di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>