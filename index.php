<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 'form' = main page, 'session' / 'cookie' / 'mysql' = paparan bila butang ditekan
$view = $_GET['view'] ?? 'form';
if (!in_array($view, ['form', 'session', 'cookie', 'mysql'])) {
    $view = 'form';
}

// Ambil rekod dari MySQL
$mysql_records = [];
$result = $conn->query("SELECT id, input_data, created_at FROM permohonan ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $mysql_records[] = $row;
    }
}

$has_error = isset($_SESSION['error']);
$error_msg = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

$success_msg = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="ms">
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

                <!-- 3 Butang di Bahagian Atas Kanan -->
                <div class="d-flex justify-content-end gap-2 mb-3">
                    <a href="index.php?view=session" class="btn btn-sm <?= $view === 'session' ? 'btn-primary fw-bold' : 'btn-outline-primary' ?>">
                        [ Session ]
                    </a>
                    <a href="index.php?view=cookie" class="btn btn-sm <?= $view === 'cookie' ? 'btn-warning fw-bold' : 'btn-outline-warning' ?>">
                        [ Cookies ]
                    </a>
                    <a href="index.php?view=mysql" class="btn btn-sm <?= $view === 'mysql' ? 'btn-success fw-bold' : 'btn-outline-success' ?>">
                        [ MySQL ]
                    </a>
                </div>

                <?php if ($view === 'form'): ?>
                    <!-- MAIN PAGE: Borang Permohonan Sahaja (Tiada Rekod Simpanan di bawah) -->
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h2 class="card-title text-center mb-4">Borang Permohonan</h2>

                            <?php if (!empty($success_msg)): ?>
                                <div class="alert alert-success py-2 small" role="alert">
                                    <?= htmlspecialchars($success_msg) ?>
                                </div>
                            <?php endif; ?>

                            <form action="proses.php" method="POST" novalidate>
                                <div class="mb-3">
                                    <label for="input_data" class="form-label fw-semibold">Label</label>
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
                                    <button type="submit" name="action" value="save" class="btn btn-dark">Hantar</button>
                                </div>
                            </form>
                        </div>
                    </div>

                <?php elseif ($view === 'session'): ?>
                    <!-- PAPARAN BILA TEKAN BUTTON [ Session ] -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Rekod Session</span>
                            <a href="index.php" class="btn btn-light btn-sm">Kembali ke Borang</a>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted small mb-2">Session (data hilang selepas tutup browser):</p>
                            <div class="fs-5 fw-bold text-primary mb-4">
                                <?= isset($_SESSION['saved_data']) ? htmlspecialchars($_SESSION['saved_data']) : '-' ?>
                            </div>
                            <form action="proses.php" method="POST" class="m-0">
                                <input type="hidden" name="target" value="session">
                                <button type="submit" name="action" value="clear" class="btn btn-outline-danger btn-sm">Padam Session</button>
                            </form>
                        </div>
                    </div>

                <?php elseif ($view === 'cookie'): ?>
                    <!-- PAPARAN BILA TEKAN BUTTON [ Cookies ] -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Rekod Cookies</span>
                            <a href="index.php" class="btn btn-dark btn-sm">Kembali ke Borang</a>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted small mb-2">Cookies (data hilang selepas tamat tempoh - 1 minit):</p>
                            <div class="fs-5 fw-bold text-warning-emphasis mb-4">
                                <?= isset($_COOKIE['saved_data']) ? htmlspecialchars($_COOKIE['saved_data']) : '-' ?>
                            </div>
                            <form action="proses.php" method="POST" class="m-0">
                                <input type="hidden" name="target" value="cookie">
                                <button type="submit" name="action" value="clear" class="btn btn-outline-danger btn-sm">Padam Cookies</button>
                            </form>
                        </div>
                    </div>

                <?php elseif ($view === 'mysql'): ?>
                    <!-- PAPARAN BILA TEKAN BUTTON [ MySQL ] -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Rekod MySQL</span>
                            <a href="index.php" class="btn btn-light btn-sm">Kembali ke Borang</a>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted small mb-3">MySQL (data kekal):</p>
                            <?php if (count($mysql_records) > 0): ?>
                                <ul class="list-group list-group-numbered mb-4">
                                    <?php foreach ($mysql_records as $rec): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold text-success"><?= htmlspecialchars($rec['input_data']) ?></span>
                                            <span class="badge text-bg-light text-muted"><?= htmlspecialchars($rec['created_at']) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <div class="fs-5 fw-bold text-success mb-4">-</div>
                            <?php endif; ?>
                            <form action="proses.php" method="POST" class="m-0">
                                <input type="hidden" name="target" value="mysql">
                                <button type="submit" name="action" value="clear" class="btn btn-outline-danger btn-sm">Padam Semua MySQL</button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>