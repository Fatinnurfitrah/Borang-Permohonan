<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $form_type   = $_POST['form_type'] ?? 'home';
    $target_page = $_POST['target_page'] ?? 'session';

    if (!in_array($target_page, ['session', 'cookie', 'mysql'])) {
        $target_page = 'session';
    }

    // 1. Jika Hantar dari Halaman Utama (1 label: nama_kelab)
    if ($form_type === 'home') {
        $nama_kelab = trim($_POST['nama_kelab'] ?? '');

        if (empty($nama_kelab)) {
            $_SESSION['errors'] = ['nama_kelab' => 'error message'];
            header("Location: index.php");
            exit();
        }

        // Kekalkan butiran peribadi sedia ada (jika ada) dan kemas kini nama_kelab
        $existing = $_SESSION['saved_permohonan'] ?? [
            'nama'    => '',
            'no_ic'   => '',
            'umur'    => '',
            'jantina' => '',
            'no_tel'  => '',
            'emel'    => '',
            'alamat'  => ''
        ];
        $existing['nama_kelab'] = $nama_kelab;

        // Simpan ke Session, Cookies & MySQL secara serentak
        $_SESSION['saved_permohonan'] = $existing;
        setcookie("saved_permohonan", json_encode($existing), time() + 60, "/");

        $stmt = $conn->prepare("INSERT INTO permohonan (nama_kelab, nama, no_ic, umur, jantina, no_tel, emel, alamat) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "ssssssss",
            $existing['nama_kelab'],
            $existing['nama'],
            $existing['no_ic'],
            $existing['umur'],
            $existing['jantina'],
            $existing['no_tel'],
            $existing['emel'],
            $existing['alamat']
        );
        $stmt->execute();
        $stmt->close();

        // Terus bawa pengguna ke halaman pilihan (Session, Cookies, atau MySQL)
        header("Location: index.php?page=" . urlencode($target_page));
        exit();
    }

    // 2. Jika Simpan / Edit butiran lengkap dari dalam halaman Session, Cookies atau MySQL
    $nama_kelab = trim($_POST['nama_kelab'] ?? '');
    $nama       = trim($_POST['nama'] ?? '');
    $no_ic      = trim($_POST['no_ic'] ?? '');
    $umur       = trim($_POST['umur'] ?? '');
    $jantina    = trim($_POST['jantina'] ?? '');
    $no_tel     = trim($_POST['no_tel'] ?? '');
    $emel       = trim($_POST['emel'] ?? '');
    $alamat     = trim($_POST['alamat'] ?? '');

    $errors = [];
    if (empty($nama_kelab)) $errors['nama_kelab'] = "error message";
    if (empty($nama))       $errors['nama']       = "error message";
    if (empty($no_ic))      $errors['no_ic']      = "error message";
    if (empty($umur) || !is_numeric($umur)) $errors['umur'] = "error message";
    if (empty($jantina))    $errors['jantina']    = "error message";
    if (empty($no_tel))     $errors['no_tel']     = "error message";
    if (empty($emel))       $errors['emel']       = "error message";
    if (empty($alamat))     $errors['alamat']     = "error message";

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header("Location: index.php?page=" . urlencode($target_page));
        exit();
    }

    $record = [
        'nama_kelab' => $nama_kelab,
        'nama'       => $nama,
        'no_ic'      => $no_ic,
        'umur'       => $umur,
        'jantina'    => $jantina,
        'no_tel'     => $no_tel,
        'emel'       => $emel,
        'alamat'     => $alamat
    ];

    // Simpan/kemas kini data yang sama ke ketiga-tiganya serentak
    $_SESSION['saved_permohonan'] = $record;
    setcookie("saved_permohonan", json_encode($record), time() + 60, "/");

    $stmt = $conn->prepare("INSERT INTO permohonan (nama_kelab, nama, no_ic, umur, jantina, no_tel, emel, alamat) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $nama_kelab, $nama, $no_ic, $umur, $jantina, $no_tel, $emel, $alamat);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "Semua butiran berjaya disimpan ke Session, Cookies & MySQL!";
    header("Location: index.php?page=" . urlencode($target_page));
    exit();
}

header("Location: index.php");
exit();