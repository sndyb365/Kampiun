<?php
// Sertakan config.php untuk session dan koneksi database.
require_once 'config.php';

// KEAMANAN: Pastikan pengguna sudah login
if (!isset($_SESSION['uid'])) {
    header('Location: login_form.php');
    exit();
}

$user_id = $_SESSION['uid'];
$message = ''; // Variabel untuk menyimpan pesan notifikasi

// ===================================================================
// BAGIAN II: PROSES FORM SAAT TOMBOL "SIMPAN" DIKLIK (METHOD POST)
// ===================================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // === PERBAIKAN 1: Ambil data dari form & GABUNGKAN NAMA ===
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name  = htmlspecialchars($_POST['last_name']);
    $full_name  = $first_name . ' ' . $last_name; // Digabung jadi 'name'
    $email      = htmlspecialchars($_POST['email']);
    $phone      = htmlspecialchars($_POST['phone']); // (Sebelumnya 'mobile')
    $address    = htmlspecialchars($_POST['address']); // (Sebelumnya 'address1')

    // === PERBAIKAN 2: Siapkan query UPDATE yang benar ===
    $sql_update = "UPDATE user_info SET 
                        name = ?, 
                        email = ?, 
                        phone = ?, 
                        address = ? 
                   WHERE id = ?"; // (Sebelumnya user_id, first_name, dll.)
    
    $stmt_update = mysqli_prepare($db, $sql_update);
    
    // Bind parameter ke query (s = string, i = integer)
    mysqli_stmt_bind_param($stmt_update, "ssssi", $full_name, $email, $phone, $address, $user_id);

    // Eksekusi query
    if (mysqli_stmt_execute($stmt_update)) {
        // Jika berhasil, siapkan pesan sukses dan redirect ke halaman profil
        $_SESSION['message'] = "Profil berhasil diperbarui!";
        header("Location: profile.php");
        exit();
    } else {
        // Jika gagal, tampilkan pesan error
        $message = '<div class="alert alert-danger">Error: Gagal memperbarui profil.</div>';
    }
}

// ===================================================================
// BAGIAN I: AMBIL DATA USER UNTUK DITAMPILKAN DI FORM (METHOD GET)
// ===================================================================

// === PERBAIKAN 3: Ambil kolom yang benar ===
$sql_user = "SELECT name, email, phone, address FROM user_info WHERE id = ?"; // (Sebelumnya user_id, dll.)
$stmt_get = mysqli_prepare($db, $sql_user);
mysqli_stmt_bind_param($stmt_get, "i", $user_id);
mysqli_stmt_execute($stmt_get);
$result = mysqli_stmt_get_result($stmt_get);
$user_data = mysqli_fetch_assoc($result);

if (!$user_data) {
    die("Error: Data pengguna tidak ditemukan.");
}

// === PERBAIKAN 4: PISAHKAN 'name' menjadi 'first_name' dan 'last_name' untuk form ===
$first_name = '';
$last_name = '';
if (isset($user_data['name'])) {
    $name_parts = explode(' ', $user_data['name'], 2); // Pisahkan nama maks 2 bagian
    $first_name = $name_parts[0];
    $last_name = isset($name_parts[1]) ? $name_parts[1] : '';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .profile-pic { width: 40px; height: 40px; object-fit: cover; }
        .edit-card { margin-top: 50px; }
        footer { background: #e9ecef; text-align: center; padding: 15px; margin-top: 40px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">E-Commerce</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link fw-bold" href="catalog.php">#WhatWeSell</a></li>
                <li class="nav-item"><a class="nav-link" href="promo.php">Promo</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="bot.php" target="_blank">
                        <i class="bi bi-chat-dots-fill me-2"></i>Live Chat
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="cart.php" title="Keranjang Belanja"><i class="bi bi-cart-fill fs-5"></i><span class="badge rounded-pill bg-danger">0</span></a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://placehold.co/40x40/28a745/FFFFFF?text=<?= substr($user_data['name'], 0, 1) ?>" class="rounded-circle profile-pic" alt="Profil">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li class="dropdown-header">Hai, <?= htmlspecialchars($user_data['name']) ?></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-fill me-2"></i>Lihat Profil</a></li>
                        <li><a class="dropdown-item" href="orders.php"><i class="bi bi-box-seam-fill me-2"></i>Pesanan Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card edit-card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Edit Profil</h3>
                </div>
                <div class="card-body">
                    <?= $message ?> 
                    <form action="edit_profile.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">Nama Depan</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="<?= htmlspecialchars($first_name) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Nama Belakang</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="<?= htmlspecialchars($last_name) ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user_data['email']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor HP</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($user_data['phone']) ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea class="form-control" id="address" name="address" rows="3"><?= htmlspecialchars($user_data['address']) ?></textarea>
                        </div>
                        
                        <hr>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="profile.php" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="mt-5">
    <p>&copy; <?= date("Y"); ?> Sistem Informasi E-Commerce | Dibuat untuk pembelajaran</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>