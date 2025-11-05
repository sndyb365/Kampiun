<?php
include "db.php";

// Cek apakah form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($con, $_POST['email']);

    if (!empty($email)) {
        // Simpan ke database
        $query = "INSERT INTO newsletter (email) VALUES ('$email')";
        if (mysqli_query($con, $query)) {
            echo "<script>alert('Terima kasih sudah berlangganan!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan email.'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Email tidak boleh kosong!'); window.location.href='index.php';</script>";
    }
}
?>
