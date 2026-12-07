<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$page = $_GET['page'] ?? 'home';
if (!in_array($page, ['home', 'session', 'cookie', 'mysql'])) {
    $page = 'home';
}

// Ambil data dari setiap storan
$session_data = $_SESSION['saved_kelab'] ?? null;
$cookie_data  = $_COOKIE['saved_kelab'] ?? null;

$latest_mysql = null;
$result = $conn->query("SELECT nama_kelab FROM permohonan ORDER BY id DESC LIMIT 1");
if ($result && $row = $result->fetch_assoc()) {
    $latest_mysql = $row['nama_kelab'];
}

// Tentukan nilai dalam kotak input ikut halaman yang dibuka
$current_val = null;
if ($page === 'session') {
    $current_val = $session_data;
} elseif ($page === 'cookie') {
    $current_val = $cookie_data;
} elseif ($page === 'mysql') {
    $current_val = $latest_mysql;
}

$has_error = isset($_SESSION['error']);
$error_msg = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

$input_value = ($page === 'home') ? '' : ($current_val ?? '');

$page_meta = [
    'session' => ['title' => 'Session', 'badge' => 'text-bg-primary', 'btn' => 'btn-primary'],
    'cookie'  => ['title' => 'Cookies', 'badge' => 'text-bg-warning', 'btn' => 'btn-warning'],
    'mysql'   => ['title' => 'MySQL',   'badge' => 'text-bg-success', 'btn' => 'btn-success']
];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan Keahlian Kelab dan Persatuan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <!-- 3 Button di Bahagian Atas Kanan -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <?php if ($page !== 'home'): ?>
                            <a href="index.php" class="btn btn-sm btn-outline-dark">&larr; Utama</a>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="index.php?page=session" class="btn btn-sm <?= $page === 'session' ? 'btn-primary fw-bold' : 'btn-outline-primary' ?>">
                            [ Session ]
                        </a>
                        <a href="index.php?page=cookie" class="btn btn-sm <?= $page === 'cookie' ? 'btn-warning fw-bold' : 'btn-outline-warning' ?>">
                            [ Cookies ]
                        </a>
                        <a href="index.php?page=mysql" class="btn btn-sm <?= $page === 'mysql' ? 'btn-success fw-bold' : 'btn-outline-success' ?>">
                            [ MySQL ]
                        </a>
                    </div>
                </div>

                <!-- Kad Borang -->
                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <!-- Penunjuk Halaman Aktif (Bila berada di Session / Cookies / MySQL) -->
                        <?php if ($page !== 'home'): ?>
                            <div class="text-center mb-2">
                                <span class="badge <?= $page_meta[$page]['badge'] ?>">
                                    Halaman <?= $page_meta[$page]['title'] ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <!-- Tajuk Besar -->
                        <h2 class="card-title text-center mb-4">Borang Permohonan Keahlian Kelab dan Persatuan</h2>

                        <form action="proses.php" method="POST" novalidate>
                            <input type="hidden" name="current_page" value="<?= htmlspecialchars($page) ?>">

                            <!-- 1 Label: Nama Kelab dan Persatuan -->
                            <div class="mb-3">
                                <label for="nama_kelab" class="form-label fw-semibold">Nama Kelab / Persatuan*</label>
                                <input type="text" id="nama_kelab" name="nama_kelab" value="<?= htmlspecialchars($input_value) ?>" class="form-control <?= $has_error ? 'is-invalid' : '' ?>">
                                <?php if ($has_error): ?>
                                    <div class="invalid-feedback"><?= htmlspecialchars($error_msg) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Pilihan Tempat Simpan & Halaman Destinasi -->
                            <?php if ($page === 'home'): ?>
                                <div class="mb-4">
                                    <label for="target_page" class="form-label fw-semibold">Simpan &amp; Pergi ke Halaman*</label>
                                    <select id="target_page" name="target_page" class="form-select">
                                        <option value="session">Session</option>
                                        <option value="cookie">Cookies</option>
                                        <option value="mysql">MySQL</option>
                                    </select>
                                </div>
                            <?php else: ?>
                                <input type="hidden" name="target_page" value="<?= htmlspecialchars($page) ?>">
                            <?php endif; ?>

                            <!-- Button Hantar -->
                            <div class="d-grid">
                                <button type="submit" class="btn <?= $page === 'home' ? 'btn-dark' : $page_meta[$page]['btn'] ?>">
                                    Hantar
                                </button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>