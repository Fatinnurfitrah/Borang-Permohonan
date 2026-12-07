<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$mysql_data = "-";
$result = $conn->query("SELECT input_data FROM permohonan ORDER BY id DESC LIMIT 1");
if ($result && $row = $result->fetch_assoc()) {
    $mysql_data = $row['input_data'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5" style="max-width: 650px;">

    <div class="text-end mb-3">
        <span class="badge bg-primary">[ Session ]</span>
        <span class="badge bg-warning text-dark">[ Cookies ]</span>
        <span class="badge bg-success">[ MySQL ]</span>
    </div>

    <h2 class="text-center mb-4">Borang Permohonan</h2>

    <form action="proses.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Label*</label>
            <input type="text" name="input_data" class="form-control">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="text-danger small mt-1">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Simpan ke (Storage Type):</label>
            <select name="storage_type" class="form-select">
                <option value="all">Semua (Session, Cookies & MySQL)</option>
                <option value="session">Session sahaja</option>
                <option value="cookie">Cookies sahaja</option>
                <option value="mysql">MySQL sahaja</option>
            </select>
        </div>

        <button type="submit" class="btn btn-dark w-100">Hantar</button>
    </form>

    <hr class="my-4">

    <div class="card">
        <div class="card-body">
            <p class="mb-2">
                <strong>Session</strong> <small class="text-muted">(hilang selepas tutup browser)</small>:<br>
                <span class="text-primary"><?= isset($_SESSION['saved_data']) ? htmlspecialchars($_SESSION['saved_data']) : '-' ?></span>
            </p>
            <hr>
            <p class="mb-2">
                <strong>Cookies</strong> <small class="text-muted">(hilang selepas tamat tempoh - 1 minit)</small>:<br>
                <span class="text-warning-emphasis"><?= isset($_COOKIE['saved_data']) ? htmlspecialchars($_COOKIE['saved_data']) : '-' ?></span>
            </p>
            <hr>
            <p class="mb-0">
                <strong>MySQL</strong> <small class="text-muted">(data kekal)</small>:<br>
                <span class="text-success"><?= htmlspecialchars($mysql_data) ?></span>
            </p>
        </div>
    </div>

</body>
</html>