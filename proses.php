<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tab = $_POST['active_tab'] ?? 'session';
    if (!in_array($tab, ['session', 'cookie', 'mysql'])) {
        $tab = 'session';
    }

    $action = $_POST['action'] ?? 'save';

    // 1. Jika butang "Padam" ditekan
    if ($action === 'clear') {
        if ($tab === 'session') {
            unset($_SESSION['saved_data']);
        } elseif ($tab === 'cookie') {
            setcookie("saved_data", "", time() - 3600, "/");
        } elseif ($tab === 'mysql') {
            $conn->query("TRUNCATE TABLE permohonan");
        }
        header("Location: index.php?tab=" . urlencode($tab));
        exit();
    }

    // 2. Jika butang "Hantar" ditekan
    $data = trim($_POST['input_data'] ?? '');

    if (empty($data)) {
        $_SESSION['error'] = "error message";
        header("Location: index.php?tab=" . urlencode($tab));
        exit();
    }

    if ($tab === 'session') {
        $_SESSION['saved_data'] = $data;
    } elseif ($tab === 'cookie') {
        setcookie("saved_data", $data, time() + 60, "/");
    } elseif ($tab === 'mysql') {
        $stmt = $conn->prepare("INSERT INTO permohonan (input_data) VALUES (?)");
        $stmt->bind_param("s", $data);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php?tab=" . urlencode($tab));
    exit();
}

header("Location: index.php");
exit();