<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_page = $_POST['current_page'] ?? 'home';
    $target_page  = $_POST['target_page'] ?? 'session';

    if (!in_array($current_page, ['home', 'session', 'cookie', 'mysql'])) {
        $current_page = 'home';
    }
    if (!in_array($target_page, ['session', 'cookie', 'mysql'])) {
        $target_page = 'session';
    }

    $nama_kelab = trim($_POST['nama_kelab'] ?? '');

    if (empty($nama_kelab)) {
        $_SESSION['error'] = "error message";
        header("Location: index.php?page=" . urlencode($current_page));
        exit();
    }

    // 1. Simpan ke Session (hilang selepas tutup browser)
    $_SESSION['saved_kelab'] = $nama_kelab;

    // 2. Simpan ke Cookies (hilang selepas 1 minit)
    setcookie("saved_kelab", $nama_kelab, time() + 60, "/");

    // 3. Simpan ke MySQL (kekal)
    $stmt = $conn->prepare("INSERT INTO permohonan (nama_kelab) VALUES (?)");
    $stmt->bind_param("s", $nama_kelab);
    $stmt->execute();
    $stmt->close();

    // Bawa pengguna terus ke halaman yang dipilih
    header("Location: index.php?page=" . urlencode($target_page));
    exit();
}

header("Location: index.php");
exit();