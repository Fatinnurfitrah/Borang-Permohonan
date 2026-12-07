<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = trim($_POST['input_data']);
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
}

header("Location: index.php");
exit();