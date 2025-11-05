<?php
// Sertakan config.php untuk session dan koneksi database.
require_once 'config.php';

// ===================================================================
// KEAMANAN: Cek apakah pengguna sudah login atau belum
// ===================================================================
if (!isset($_SESSION['uid'])) {
    // Jika belum login, tendang ke halaman login
    header('Location: login_form.php');
    exit(); // Hentikan eksekusi skrip
}

// Ambil ID pengguna dari session
$user_id = $_SESSION['uid'];

// === PERBAIKAN 1: Sesuaikan Kueri SQL ===
// Ganti user_id -> id
// Ganti first_name, last_name, mobile, address1 -> name, email, phone, address
// Hapus created_at karena tidak ada di skema DB kita
$sql_user = "SELECT name, email, phone, address 
             FROM user_info 
             WHERE id = ?"; // (Sebelumnya user_id)

$stmt = mysqli_prepare($db, $sql_user);

if (!$stmt) {
    die("Error: SQL statement prepare failed: " . mysqli_error($db));
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user_data = mysqli_fetch_assoc($result);

// Jika karena suatu alasan data user tidak ditemukan, handle error
if (!$user_data) {
    die("Error: Data pengguna tidak ditemukan.");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil Saya - E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .profile-pic { width: 40px; height: 40px; object-fit: cover; }
        .profile-card { margin-top: 50px; }
        .profile-card dt { font-weight: bold; } /* dt: description term */
        .profile-card dd { margin-bottom: 1rem; } /* dd: description details */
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
                        <?php if (isset($_SESSION['uid'])): ?>
                            
                            <li class="dropdown-header">Hai, <?= htmlspecialchars($user_data['name']) ?></li>
                            <li><hr class="dropdown-divider"></li>
                            
                            <li><a class="dropdown-item active" href="profile.php"><i class="bi bi-person-fill me-2"></i>Lihat Profil</a></li>
                            <li><a class="dropdown-item" href="orders.php"><i class="bi bi-box-seam-fill me-2"></i>Pesanan Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="login_form.php">Login</a></li>
                            <li><a class="dropdown-item" href="register_form.php">Registrasi</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card profile-card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Profil Saya</h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        
                        <dt class="col-sm-3">Nama Lengkap</dt>
                        <dd class="col-sm-9"><?= htmlspecialchars($user_data['name']) ?></dd>

                        <dt class="col-sm-3">Email</dt>
                        <dd class="col-sm-9"><?= htmlspecialchars($user_data['email']) ?></dd>

                        <dt class="col-sm-3">Nomor HP</dt>
                        <dd class="col-sm-9"><?= htmlspecialchars($user_data['phone'] ?: '-') ?></dd>

                        <dt class="col-sm-3">Alamat</dt>
                        <dd class="col-sm-9"><?= htmlspecialchars($user_data['address'] ?: '-') ?></dd>
                        
                        </dl>
                    <hr>
                    <a href="edit_profile.php" class="btn btn-primary">Edit Profil</a>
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