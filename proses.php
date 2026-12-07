<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? 'save';

    // Jika butang Padam ditekan dari mana-mana tab
    if ($action === 'clear') {
        $target = $_POST['target'] ?? 'session';
        if ($target === 'session') {
            unset($_SESSION['saved_data']);
        } elseif ($target === 'cookie') {
            setcookie("saved_data", "", time() - 3600, "/");
        } elseif ($target === 'mysql') {
            $conn->query("TRUNCATE TABLE permohonan");
        }
        header("Location: index.php?view=" . urlencode($target));
        exit();
    }

    // Jika butang Hantar ditekan di main page
    $data = trim($_POST['input_data'] ?? '');
    $storage = $_POST['storage_type'] ?? 'all';

    if (empty($data)) {
        $_SESSION['error'] = "error message";
        header("Location: index.php");
        exit();
    }

    if ($storage === 'session' || $storage === 'all') {
        $_SESSION['saved_data'] = $data;
    }

    if ($storage === 'cookie' || $storage === 'all') {
        setcookie("saved_data", $data, time() + 60, "/");
    }

    if ($storage === 'mysql' || $storage === 'all') {
        $stmt = $conn->prepare("INSERT INTO permohonan (input_data) VALUES (?)");
        $stmt->bind_param("s", $data);
        $stmt->execute();
        $stmt->close();
    }

    $_SESSION['success'] = "Data berjaya disimpan!";
    header("Location: index.php");
    exit();
}

header("Location: index.php");
exit();