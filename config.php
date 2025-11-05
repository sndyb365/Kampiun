<?php
// ========================== CONFIG.PHP ==========================

// Jalankan session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_DATABASE', 'ecommerce');

// Buat koneksi
$db = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

// Cek koneksi
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

// ========================== REGISTER ==========================
if (isset($_POST['reg_user'])) {
    
    // PERBAIKAN: Membaca 'username' dari form
    $name_from_form = $_POST['name']; 
    $email          = $_POST['email'];
    $password_plain = $_POST['password'];

    // 1. Cek apakah email sudah ada (Menggunakan Prepared Statement)
    $sql_check = "SELECT id FROM user_info WHERE email = ? LIMIT 1";
    $stmt_check = mysqli_prepare($db, $sql_check);
    mysqli_stmt_bind_param($stmt_check, "s", $email);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);

    if (mysqli_num_rows($result_check) > 0) {
        die("Error: Email sudah digunakan!");
    } else {
        
        // 2. PERBAIKAN KEAMANAN: Hash password dengan aman
        $hashed_password = password_hash($password_plain, PASSWORD_BCRYPT);

        // 3. PERBAIKAN ERROR:
        //    - Insert ke kolom 'name' (bukan 'first_name')
        //    - Mengisi 'name' dengan data '$name_from_form'
        $sql_insert = "INSERT INTO user_info (name, email, password) VALUES (?, ?, ?)";
        $stmt_insert = mysqli_prepare($db, $sql_insert);
        
        mysqli_stmt_bind_param($stmt_insert, "sss", $name_from_form, $email, $hashed_password);

        if (mysqli_stmt_execute($stmt_insert)) {
            echo "✅ Registrasi berhasil! Silakan login.";
        } else {
            die("Error Insert User_info: " . mysqli_error($db));
        }
        mysqli_stmt_close($stmt_insert);
    }
    mysqli_stmt_close($stmt_check);
}

// ========================== LOGIN ==========================
if (isset($_POST['login_user'])) {

    $email = $_POST['email'];
    $password_plain = $_POST['password']; // Password mentah dari form
    $errors = array();

    if (empty($email)) { array_push($errors, "Email is required"); }
    if (empty($password_plain)) { array_push($errors, "Password is required"); }

    if (count($errors) == 0) {
        
        // 1. PERBAIKAN ERROR: Ambil 'id' (bukan 'user_id')
        $sql_select = "SELECT id, email, password FROM user_info WHERE email = ? LIMIT 1";
        $stmt_select = mysqli_prepare($db, $sql_select);
        mysqli_stmt_bind_param($stmt_select, "s", $email);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);

        if ($result && mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            // 2. PERBAIKAN KEAMANAN: Verifikasi password (mengganti md5)
            if (password_verify($password_plain, $user['password'])) {
                // Password benar!
                
                // 3. PERBAIKAN ERROR: Simpan 'id' (bukan 'user_id')
                $_SESSION['uid'] = $user['id']; 
                $_SESSION['email'] = $user['email'];
                $_SESSION['success'] = "You are now logged in";

                header('location: index.php');
                exit();
            } else {
                // Password salah
                array_push($errors, "Wrong email/password combination");
                echo "❌ Email atau password salah!";
            }
        } else {
            // Email tidak ditemukan
            array_push($errors, "Wrong email/password combination");
            echo "❌ Email atau password salah!";
        }
        mysqli_stmt_close($stmt_select);
    }
}
?>