<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? 'save';

    // Padam data mengikut tab yang ditekan
    if ($action === 'clear') {
        $target = $_POST['target'] ?? 'session';
        if ($target === 'session') {
            unset($_SESSION['saved_permohonan']);
        } elseif ($target === 'cookie') {
            setcookie("saved_permohonan", "", time() - 3600, "/");
        } elseif ($target === 'mysql') {
            $conn->query("TRUNCATE TABLE permohonan");
        }
        header("Location: index.php?view=" . urlencode($target));
        exit();
    }

    // Ambil semua input dari borang
    $nama    = trim($_POST['nama'] ?? '');
    $no_ic   = trim($_POST['no_ic'] ?? '');
    $umur    = trim($_POST['umur'] ?? '');
    $jantina = trim($_POST['jantina'] ?? '');
    $no_tel  = trim($_POST['no_tel'] ?? '');
    $emel    = trim($_POST['emel'] ?? '');
    $alamat  = trim($_POST['alamat'] ?? '');
    $storage = $_POST['storage_type'] ?? 'all';

    // Validasi setiap medan
    $errors = [];
    if (empty($nama))    $errors['nama']    = "error message: Sila masukkan nama penuh";
    if (empty($no_ic))   $errors['no_ic']   = "error message: Sila masukkan No. IC";
    if (empty($umur) || !is_numeric($umur)) $errors['umur'] = "error message: Sila masukkan umur yang sah";
    if (empty($jantina)) $errors['jantina'] = "error message: Sila pilih jantina";
    if (empty($no_tel))  $errors['no_tel']  = "error message: Sila masukkan No. Telefon";
    if (empty($emel))    $errors['emel']    = "error message: Sila masukkan alamat e-mel";
    if (empty($alamat))  $errors['alamat']  = "error message: Sila masukkan alamat rumah";

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header("Location: index.php");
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

    // 1. Simpan ke Session
    if ($storage === 'session' || $storage === 'all') {
        $_SESSION['saved_permohonan'] = $record;
    }

    // 2. Simpan ke Cookies (tamat tempoh 1 minit)
    if ($storage === 'cookie' || $storage === 'all') {
        setcookie("saved_permohonan", json_encode($record), time() + 60, "/");
    }

    // 3. Simpan ke MySQL
    if ($storage === 'mysql' || $storage === 'all') {
        $stmt = $conn->prepare("INSERT INTO permohonan (nama, no_ic, umur, jantina, no_tel, emel, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $umur_int = (int)$umur;
        $stmt->bind_param("ssissss", $nama, $no_ic, $umur_int, $jantina, $no_tel, $emel, $alamat);
        $stmt->execute();
        $stmt->close();
    }

    $_SESSION['success'] = "Permohonan berjaya dihantar dan disimpan!";
    header("Location: index.php");
    exit();
}

header("Location: index.php");
exit();