<?php
// --- KONEKSI DATABASE 'bot' ---
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_DATABASE', 'bot');

$db_bot = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

if (!$db_bot) {
    echo "Error: Gagal terhubung ke database bot.";
    exit();
}

// Ambil pesan dari AJAX dan bersihkan
$getMesg = strtolower(trim(mysqli_real_escape_string($db_bot, $_POST['text'])));

// --- PERBAIKAN: Kembalikan ke LIKE untuk pencocokan yang lebih fleksibel ---
$search_query = "%$getMesg%";
$sql = "SELECT replies FROM chatbot WHERE queries LIKE ?";
$stmt = mysqli_prepare($db_bot, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $search_query);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $fetch_data = mysqli_fetch_assoc($result);
        $replay = $fetch_data['replies'];
        echo $replay;
    } else {
        // Jawaban default jika tidak ditemukan
        echo "Maaf sistem tidak mengerti jawaban yang harus diberikan";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Error: SQL statement gagal.";
}

mysqli_close($db_bot);
?>

