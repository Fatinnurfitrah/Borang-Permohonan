<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Tab aktif: 'session', 'cookie', atau 'mysql'
$tab = $_GET['tab'] ?? 'session';
if (!in_array($tab, ['session', 'cookie', 'mysql'])) {
    $tab = 'session';
}

// Ambil data Session
$session_data = $_SESSION['saved_permohonan'] ?? null;

// Ambil data Cookies
$cookie_data = isset($_COOKIE['saved_permohonan']) ? json_decode($_COOKIE['saved_permohonan'], true) : null;

// Ambil data terbaru & semua rekod dari MySQL
$mysql_records = [];
$latest_mysql = null;
$result = $conn->query("SELECT * FROM permohonan ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ($latest_mysql === null) {
            $latest_mysql = $row;
        }
        $mysql_records[] = $row;
    }
}

// Tentukan data mana yang dipaparkan di borang mengikut tab yang dibuka
$current_data = null;
if ($tab === 'session') {
    $current_data = $session_data;
} elseif ($tab === 'cookie') {
    $current_data = $cookie_data;
} elseif ($tab === 'mysql') {
    $current_data = $latest_mysql;
}

// Jika ada input lama selepas validasi gagal, utamakan input lama
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$form_val = !empty($old) ? $old : ($current_data ?? []);

$success_msg = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

$tab_meta = [
    'session' => [
        'title' => 'Session',
        'desc'  => 'Bila tutup browser dan buka semula, data hilang',
        'badge' => 'text-bg-primary',
        'btn'   => 'btn-primary'
    ],
    'cookie' => [
        'title' => 'Cookies',
        'desc'  => 'Data ada ikut berapa lama kita set (1 minit)',
        'badge' => 'text-bg-warning',
        'btn'   => 'btn-warning'
    ],
    'mysql' => [
        'title' => 'MySQL',
        'desc'  => 'Sentiasa ada (data kekal dalam database)',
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
    <title>Borang Permohonan - <?= $tab_meta[$tab]['title'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-7">

                <!-- 3 Butang Navigasi di Atas Kanan -->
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

                <!-- Kad Borang (Sentiasa ada di setiap page Session, Cookies & MySQL supaya boleh terus isi/edit) -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <span class="badge <?= $tab_meta[$tab]['badge'] ?> mb-2">
                                Page <?= $tab_meta[$tab]['title'] ?> — <?= $tab_meta[$tab]['desc'] ?>
                            </span>
                            <h2 class="card-title mb-0">Borang Permohonan Keahlian Kelab dan Persatuan</h2>
                        </div>

                        <?php if (!empty($success_msg)): ?>
                            <div class="alert alert-success py-2 small" role="alert">
                                <?= htmlspecialchars($success_msg) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($current_data === null && empty($old)): ?>
                            <div class="alert alert-secondary py-2 small" role="alert">
                                Tiada data dalam <strong><?= $tab_meta[$tab]['title'] ?></strong> buat masa ini. Sila isi borang di bawah.
                            </div>
                        <?php endif; ?>

                        <form action="proses.php" method="POST" novalidate>
                            <input type="hidden" name="active_tab" value="<?= htmlspecialchars($tab) ?>">

                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Penuh*</label>
                                <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($form_val['nama'] ?? '') ?>" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>">
                                <?php if (isset($errors['nama'])): ?>
                                    <div class="invalid-feedback"><?= htmlspecialchars($errors['nama']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-8">
                                    <label for="no_ic" class="form-label fw-semibold">No. Kad Pengenalan (IC)*</label>
                                    <input type="text" id="no_ic" name="no_ic" value="<?= htmlspecialchars($form_val['no_ic'] ?? '') ?>" class="form-control <?= isset($errors['no_ic']) ? 'is-invalid' : '' ?>">
                                    <?php if (isset($errors['no_ic'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['no_ic']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label for="umur" class="form-label fw-semibold">Umur*</label>
                                    <input type="number" id="umur" name="umur" value="<?= htmlspecialchars($form_val['umur'] ?? '') ?>" class="form-control <?= isset($errors['umur']) ? 'is-invalid' : '' ?>">
                                    <?php if (isset($errors['umur'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['umur']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold d-block">Jantina*</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input <?= isset($errors['jantina']) ? 'is-invalid' : '' ?>" type="radio" name="jantina" id="lelaki" value="Lelaki" <?= ($form_val['jantina'] ?? '') === 'Lelaki' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="lelaki">Lelaki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input <?= isset($errors['jantina']) ? 'is-invalid' : '' ?>" type="radio" name="jantina" id="perempuan" value="Perempuan" <?= ($form_val['jantina'] ?? '') === 'Perempuan' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                                <?php if (isset($errors['jantina'])): ?>
                                    <div class="text-danger small mt-1"><?= htmlspecialchars($errors['jantina']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="no_tel" class="form-label fw-semibold">No. Telefon*</label>
                                    <input type="text" id="no_tel" name="no_tel" value="<?= htmlspecialchars($form_val['no_tel'] ?? '') ?>" class="form-control <?= isset($errors['no_tel']) ? 'is-invalid' : '' ?>">
                                    <?php if (isset($errors['no_tel'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['no_tel']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="emel" class="form-label fw-semibold">E-mel*</label>
                                    <input type="email" id="emel" name="emel" value="<?= htmlspecialchars($form_val['emel'] ?? '') ?>" class="form-control <?= isset($errors['emel']) ? 'is-invalid' : '' ?>">
                                    <?php if (isset($errors['emel'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['emel']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="alamat" class="form-label fw-semibold">Alamat Rumah*</label>
                                <textarea id="alamat" name="alamat" rows="2" class="form-control <?= isset($errors['alamat']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($form_val['alamat'] ?? '') ?></textarea>
                                <?php if (isset($errors['alamat'])): ?>
                                    <div class="invalid-feedback"><?= htmlspecialchars($errors['alamat']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark">Hantar & Simpan ke Semua</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Jadual Semua Rekod (Khusus bila berada di page MySQL) -->
                <?php if ($tab === 'mysql' && count($mysql_records) > 0): ?>
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white fw-semibold">
                            Semua Rekod Tersimpan dalam MySQL (Kekal)
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-sm align-middle small mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Nama</th>
                                            <th>No. IC</th>
                                            <th>Umur</th>
                                            <th>Jantina</th>
                                            <th>No. Tel</th>
                                            <th>E-mel</th>
                                            <th>Alamat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($mysql_records as $i => $rec): ?>
                                            <tr>
                                                <td><?= $i + 1 ?></td>
                                                <td class="fw-semibold"><?= htmlspecialchars($rec['nama']) ?></td>
                                                <td><?= htmlspecialchars($rec['no_ic']) ?></td>
                                                <td><?= htmlspecialchars($rec['umur']) ?></td>
                                                <td><?= htmlspecialchars($rec['jantina']) ?></td>
                                                <td><?= htmlspecialchars($rec['no_tel']) ?></td>
                                                <td><?= htmlspecialchars($rec['emel']) ?></td>
                                                <td><?= htmlspecialchars($rec['alamat']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>