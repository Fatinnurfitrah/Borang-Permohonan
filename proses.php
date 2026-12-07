<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_page = $_POST['current_page'] ?? 'home';
    $redirect_to  = $_POST['redirect_to'] ?? 'session';

    if (!in_array($current_page, ['home', 'session', 'cookie', 'mysql'])) {
        $current_page = 'home';
    }
    if (!in_array($redirect_to, ['session', 'cookie', 'mysql'])) {
        $redirect_to = 'session';
    }

    $nama    = trim($_POST['nama'] ?? '');
    $no_ic   = trim($_POST['no_ic'] ?? '');
    $umur    = trim($_POST['umur'] ?? '');
    $jantina = trim($_POST['jantina'] ?? '');
    $no_tel  = trim($_POST['no_tel'] ?? '');
    $emel    = trim($_POST['emel'] ?? '');
    $alamat  = trim($_POST['alamat'] ?? '');

    // Validasi input
    $errors = [];
    if (empty($nama))    $errors['nama']    = "error message";
    if (empty($no_ic))   $errors['no_ic']   = "error message";
    if (empty($umur) || !is_numeric($umur)) $errors['umur'] = "error message";
    if (empty($jantina)) $errors['jantina'] = "error message";
    if (empty($no_tel))  $errors['no_tel']  = "error message";
    if (empty($emel))    $errors['emel']    = "error message";
    if (empty($alamat))  $errors['alamat']  = "error message";

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header("Location: index.php?page=" . urlencode($current_page));
        exit();
    }

    $record = [
        'nama'    => $nama,
        'no_ic'   => $no_ic,
        'umur'    => (int)$umur,
        'jantina' => $jantina,
        'no_tel'  => $no_tel,
        'emel'    => $emel,
        'alamat'  => $alamat
    ];

    // 1. Simpan data yang sama ke Session
    $_SESSION['saved_permohonan'] = $record;

    // 2. Simpan data yang sama ke Cookies (tamat tempoh 1 minit)
    setcookie("saved_permohonan", json_encode($record), time() + 60, "/");

    // 3. Simpan data yang sama ke MySQL
    $stmt = $conn->prepare("INSERT INTO permohonan (nama, no_ic, umur, jantina, no_tel, emel, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $umur_int = (int)$umur;
    $stmt->bind_param("ssissss", $nama, $no_ic, $umur_int, $jantina, $no_tel, $emel, $alamat);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "Data berjaya disimpan ke Session, Cookies & MySQL!";
    // Terus bawa pengguna ke halaman tempat yang dipilih
    header("Location: index.php?page=" . urlencode($redirect_to));
    exit();
}

header("Location: index.php");
exit();