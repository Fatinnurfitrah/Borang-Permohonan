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

$has_error = isset($_SESSION['error']);
$error_msg = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <!-- Tab / Badge di bahagian atas kanan -->
                <div class="d-flex justify-content-end gap-1 mb-3">
                    <span class="badge text-bg-primary">[ Session ]</span>
                    <span class="badge text-bg-warning">[ Cookies ]</span>
                    <span class="badge text-bg-success">[ MySQL ]</span>
                </div>

                <!-- Kad Borang Utama -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h2 class="card-title text-center mb-4">Borang Permohonan</h2>

                        <form action="proses.php" method="POST" novalidate>
                            <div class="mb-3">
                                <label for="input_data" class="form-label fw-semibold">Label*</label>
                                <input type="text" id="input_data" name="input_data" class="form-control <?= $has_error ? 'is-invalid' : '' ?>">
                                <?php if ($has_error): ?>
                                    <div class="invalid-feedback">
                                        <?= htmlspecialchars($error_msg) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="storage_type" class="form-label fw-semibold">Simpan ke (Storage Type):</label>
                                <select id="storage_type" name="storage_type" class="form-select">
                                    <option value="all">Semua (Session, Cookies & MySQL)</option>
                                    <option value="session">Session sahaja</option>
                                    <option value="cookie">Cookies sahaja</option>
                                    <option value="mysql">MySQL sahaja</option>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark">Hantar</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Kad Paparan Data -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">
                        Rekod Simpanan
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <div class="fw-bold">Session <span class="fw-normal text-muted small">(data hilang selepas tutup browser)</span></div>
                            <div class="text-primary"><?= isset($_SESSION['saved_data']) ? htmlspecialchars($_SESSION['saved_data']) : '-' ?></div>
                        </li>
                        <li class="list-group-item">
                            <div class="fw-bold">Cookies <span class="fw-normal text-muted small">(data hilang selepas tamat tempoh - 1 minit)</span></div>
                            <div class="text-warning-emphasis"><?= isset($_COOKIE['saved_data']) ? htmlspecialchars($_COOKIE['saved_data']) : '-' ?></div>
                        </li>
                        <li class="list-group-item">
                            <div class="fw-bold">MySQL <span class="fw-normal text-muted small">(data kekal)</span></div>
                            <div class="text-success"><?= htmlspecialchars($mysql_data) ?></div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>