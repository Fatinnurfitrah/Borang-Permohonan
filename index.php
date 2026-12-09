<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Tentukan sumber data yang dipilih (default selepas submit ialah 'session')
$source = $_GET['source'] ?? 'session';
if (!in_array($source, ['session', 'cookie', 'mysql'])) {
    $source = 'session';
}

// Ambil data mengikut sumber yang dipilih
$current_data = [];

if ($source === 'session') {
    $current_data = $_SESSION['saved_permohonan'] ?? [];
} elseif ($source === 'cookie') {
    $current_data = isset($_COOKIE['saved_permohonan']) ? (json_decode($_COOKIE['saved_permohonan'], true) ?? []) : [];
} elseif ($source === 'mysql') {
    $result = $conn->query("SELECT * FROM permohonan ORDER BY id ASC LIMIT 1");
    if ($result && $row = $result->fetch_assoc()) {
        $current_data = $row;
    }
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$form_val = !empty($old) ? $old : $current_data;

require 'borang.view.php';