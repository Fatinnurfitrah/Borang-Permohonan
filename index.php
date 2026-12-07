<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Butang aktif: 'session', 'cookie', atau 'mysql' (default: 'session')
$tab = $_GET['tab'] ?? 'session';
if (!in_array($tab, ['session', 'cookie', 'mysql'])) {
    $tab = 'session';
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

// Tajuk & penerangan ikut butang yang ditekan
$info = [
    'session' => [
        'title' => 'Session',
        'desc'  => 'data hilang selepas tutup browser',
        'badge' => 'text-bg-primary',
        'btn'   => 'btn-primary'
    ],
    'cookie' => [
        'title' => 'Cookies',
        'desc'  => 'data hilang selepas tamat tempoh (1 minit)',
        'badge' => 'text-bg-warning',
        'btn'   => 'btn-warning'
    ],
    'mysql' => [
        'title' => 'MySQL',
        'desc'  => 'data kekal',
        'badge' => 'text-bg-success',
        'btn'   => 'btn-success'
    ]
];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan - <?= $info[$tab]['title'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <!-- 3 Butang Utama di Bahagian Atas Kanan -->
                <div class="d-flex justify-content-end gap-2 mb-3">
                    <a href="index.php?tab=session" class="btn btn-sm <?= $tab === 'session' ? 'btn-primary fw-bold' : 'btn-outline-primary' ?>">
                        [ Session ]
                    </a>
                    <a href="index.php?tab=cookie" class="btn btn-sm <?= $tab === 'cookie' ? 'btn-warning fw-bold' : 'btn-outline-warning' ?>">
                        [ Cookies ]
                    </a>
                    <a href="index.php?tab=mysql" class="btn btn-sm <?= $tab === 'mysql' ? 'btn-success fw-bold' : 'btn-outline-success' ?>">
                        [ MySQL ]
                    </a>
                </div>

                <!-- Kad Borang Permohonan -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <span class="badge <?= $info[$tab]['badge'] ?> mb-2">
                                Mod: <?= $info[$tab]['title'] ?> (<?= $info[$tab]['desc'] ?>)
                            </span>
                            <h2 class="card-title mb-0">Borang Permohonan</h2>
                        </div>

                        <form action="proses.php" method="POST" novalidate>
                            <input type="hidden" name="active_tab" value="<?= htmlspecialchars($tab) ?>">

                            <div class="mb-3">
                                <label for="input_data" class="form-label fw-semibold">Label*</label>
                                <input type="text" id="input_data" name="input_data" class="form-control <?= $has_error ? 'is-invalid' : '' ?>" placeholder="Masukkan maklumat...">
                                <?php if ($has_error): ?>
                                    <div class="invalid-feedback">
                                        <?= htmlspecialchars($error_msg) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="action" value="save" class="btn <?= $info[$tab]['btn'] ?>">
                                    Hantar ke <?= $info[$tab]['title'] ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Kad Output / Paparan Rekod Ikut Butang yang Ditekan -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">
                            Rekod <?= $info[$tab]['title'] ?>
                        </span>
                        <form action="proses.php" method="POST" class="m-0">
                            <input type="hidden" name="active_tab" value="<?= htmlspecialchars($tab) ?>">
                            <button type="submit" name="action" value="clear" class="btn btn-outline-danger btn-sm">
                                Padam <?= $info[$tab]['title'] ?>
                            </button>
                        </form>
                    </div>

                    <div class="card-body">
                        <?php if ($tab === 'session'): ?>
                            <p class="mb-1 text-muted small">Session: data hilang selepas tutup browser</p>
                            <div class="fs-5 fw-bold text-primary">
                                <?= isset($_SESSION['saved_data']) ? htmlspecialchars($_SESSION['saved_data']) : '<span class="text-muted fw-normal fs-6">Tiada data dalam Session</span>' ?>
                            </div>

                        <?php elseif ($tab === 'cookie'): ?>
                            <p class="mb-1 text-muted small">Cookies: data hilang selepas tamat tempoh (1 minit)</p>
                            <div class="fs-5 fw-bold text-warning-emphasis">
                                <?= isset($_COOKIE['saved_data']) ? htmlspecialchars($_COOKIE['saved_data']) : '<span class="text-muted fw-normal fs-6">Tiada data dalam Cookies (atau telah tamat tempoh)</span>' ?>
                            </div>

                        <?php elseif ($tab === 'mysql'): ?>
                            <p class="mb-2 text-muted small">MySQL: data kekal dalam pangkalan data</p>
                            <?php if (count($mysql_records) > 0): ?>
                                <ul class="list-group list-group-numbered">
                                    <?php foreach ($mysql_records as $rec): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold text-success"><?= htmlspecialchars($rec['input_data']) ?></span>
                                            <span class="badge text-bg-light text-muted"><?= htmlspecialchars($rec['created_at']) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <div class="text-muted small">Tiada rekod dalam MySQL</div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>