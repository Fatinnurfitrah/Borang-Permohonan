<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $active_source = $_POST['active_source'] ?? 'session';
    if (!in_array($active_source, ['session', 'cookie', 'mysql'])) {
        $active_source = 'session';
    }

    $nama_kelab = trim($_POST['nama_kelab'] ?? '');
    $nama       = trim($_POST['nama'] ?? '');
    $no_ic      = trim($_POST['no_ic'] ?? '');
    $umur       = trim($_POST['umur'] ?? '');
    $jantina    = trim($_POST['jantina'] ?? '');
    $no_tel     = trim($_POST['no_tel'] ?? '');
    $emel       = trim($_POST['emel'] ?? '');
    $alamat     = trim($_POST['alamat'] ?? '');

    $errors = [];

    // Validasi Nama Kelab / Persatuan
    if (empty($nama_kelab)) {
        $errors['nama_kelab'] = "Sila isi nama kelab atau persatuan.";
    }

    // Validasi Nama Penuh
    if (empty($nama)) {
        $errors['nama'] = "Sila isi nama penuh.";
    }

    // Validasi No. Kad Pengenalan (wajib isi, angka semata-mata, 12 digit)
    if (empty($no_ic)) {
        $errors['no_ic'] = "Sila isi nombor kad pengenalan.";
    } elseif (!ctype_digit($no_ic)) {
        $errors['no_ic'] = "Nombor kad pengenalan mestilah angka semata-mata.";
    } elseif (strlen($no_ic) !== 12) {
        $errors['no_ic'] = "Nombor kad pengenalan mestilah 12 digit.";
    }

    // Validasi Umur
    if (empty($umur)) {
        $errors['umur'] = "Sila isi umur.";
    } elseif (!ctype_digit($umur)) {
        $errors['umur'] = "Umur mestilah angka semata-mata.";
    }

    // Validasi Jantina
    if (empty($jantina)) {
        $errors['jantina'] = "Sila pilih jantina.";
    }

    // Validasi No. Telefon
    if (empty($no_tel)) {
        $errors['no_tel'] = "Sila isi nombor telefon.";
    } elseif (!ctype_digit($no_tel)) {
        $errors['no_tel'] = "Nombor telefon mestilah angka semata-mata.";
    }

    // Validasi E-mel
    if (empty($emel)) {
        $errors['emel'] = "Sila isi alamat e-mel.";
    } elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
        $errors['emel'] = "E-mel anda tidak lengkap.";
    }

    // Validasi Alamat
    if (empty($alamat)) {
        $errors['alamat'] = "Sila isi alamat rumah.";
    }

    // Jika ada error, patah balik ke index.php tanpa simpan
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header("Location: index.php?source=" . urlencode($active_source));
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

    // 1. Simpan ke Session
    $_SESSION['saved_permohonan'] = $record;

    // 2. Simpan ke Cookies (tamat tempoh selepas 2 minit = 120 saat)
    setcookie("saved_permohonan", json_encode($record), time() + 120, "/");

    // 3. Simpan ke MySQL (Hanya 1 data: INSERT kali pertama, UPDATE kali seterusnya)
    $check = $conn->query("SELECT id FROM permohonan ORDER BY id ASC LIMIT 1");
    if ($check && $row = $check->fetch_assoc()) {
        $id = (int) $row['id'];
        $stmt = $conn->prepare("UPDATE permohonan SET nama_kelab = ?, nama = ?, no_ic = ?, umur = ?, jantina = ?, no_tel = ?, emel = ?, alamat = ? WHERE id = ?");
        $stmt->bind_param("ssssssssi", $nama_kelab, $nama, $no_ic, $umur, $jantina, $no_tel, $emel, $alamat, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO permohonan (nama_kelab, nama, no_ic, umur, jantina, no_tel, emel, alamat) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $nama_kelab, $nama, $no_ic, $umur, $jantina, $no_tel, $emel, $alamat);
    }
    $stmt->execute();
    $stmt->close();

    // Terus balik ke index.php dan paparkan semula borang bersama data
    header("Location: index.php?source=" . urlencode($active_source));
    exit();
}

header("Location: index.php");
exit();