<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$view = $_GET['view'] ?? 'form';
if (!in_array($view, ['form', 'session', 'cookie', 'mysql'])) {
    $view = 'form';
}

// Ambil semua rekod dari MySQL
$mysql_records = [];
$result = $conn->query("SELECT * FROM permohonan ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $mysql_records[] = $row;
    }
}

// Ambil data Cookie (jika ada)
$cookie_data = isset($_COOKIE['saved_permohonan']) ? json_decode($_COOKIE['saved_permohonan'], true) : null;

// Ambil error & input lama jika validasi gagal
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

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
            <div class="col-12 col-md-9 col-lg-7">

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
                    <!-- MAIN PAGE: Borang Permohonan Lengkap -->
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h2 class="card-title text-center mb-4">Borang Permohonan</h2>

                            <?php if (!empty($success_msg)): ?>
                                <div class="alert alert-success py-2 small" role="alert">
                                    <?= htmlspecialchars($success_msg) ?>
                                </div>
                            <?php endif; ?>

                            <form action="proses.php" method="POST" novalidate>
                                <!-- Nama Penuh -->
                                <div class="mb-3">
                                    <label for="nama" class="form-label fw-semibold">Nama Penuh*</label>
                                    <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($old['nama'] ?? '') ?>" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" placeholder="Contoh: Fatin Nurfitrah binti Roslan">
                                    <?php if (isset($errors['nama'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['nama']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- No. IC & Umur (2 Kolum Bootstrap) -->
                                <div class="row g-3 mb-3">
                                    <div class="col-md-8">
                                        <label for="no_ic" class="form-label fw-semibold">No. Kad Pengenalan (IC)*</label>
                                        <input type="text" id="no_ic" name="no_ic" value="<?= htmlspecialchars($old['no_ic'] ?? '') ?>" class="form-control <?= isset($errors['no_ic']) ? 'is-invalid' : '' ?>" placeholder="Contoh: 071010-09-1234">
                                        <?php if (isset($errors['no_ic'])): ?>
                                            <div class="invalid-feedback"><?= htmlspecialchars($errors['no_ic']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="umur" class="form-label fw-semibold">Umur*</label>
                                        <input type="number" id="umur" name="umur" value="<?= htmlspecialchars($old['umur'] ?? '') ?>" class="form-control <?= isset($errors['umur']) ? 'is-invalid' : '' ?>" placeholder="Contoh: 20">
                                        <?php if (isset($errors['umur'])): ?>
                                            <div class="invalid-feedback"><?= htmlspecialchars($errors['umur']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Jantina -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold d-block">Jantina*</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input <?= isset($errors['jantina']) ? 'is-invalid' : '' ?>" type="radio" name="jantina" id="lelaki" value="Lelaki" <?= ($old['jantina'] ?? '') === 'Lelaki' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="lelaki">Lelaki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input <?= isset($errors['jantina']) ? 'is-invalid' : '' ?>" type="radio" name="jantina" id="perempuan" value="Perempuan" <?= ($old['jantina'] ?? '') === 'Perempuan' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="perempuan">Perempuan</label>
                                    </div>
                                    <?php if (isset($errors['jantina'])): ?>
                                        <div class="text-danger small mt-1"><?= htmlspecialchars($errors['jantina']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- No. Telefon & E-mel -->
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label for="no_tel" class="form-label fw-semibold">No. Telefon*</label>
                                        <input type="text" id="no_tel" name="no_tel" value="<?= htmlspecialchars($old['no_tel'] ?? '') ?>" class="form-control <?= isset($errors['no_tel']) ? 'is-invalid' : '' ?>" placeholder="Contoh: 012-3456789">
                                        <?php if (isset($errors['no_tel'])): ?>
                                            <div class="invalid-feedback"><?= htmlspecialchars($errors['no_tel']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="emel" class="form-label fw-semibold">E-mel*</label>
                                        <input type="email" id="emel" name="emel" value="<?= htmlspecialchars($old['emel'] ?? '') ?>" class="form-control <?= isset($errors['emel']) ? 'is-invalid' : '' ?>" placeholder="Contoh: nama@email.com">
                                        <?php if (isset($errors['emel'])): ?>
                                            <div class="invalid-feedback"><?= htmlspecialchars($errors['emel']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Alamat -->
                                <div class="mb-3">
                                    <label for="alamat" class="form-label fw-semibold">Alamat Rumah*</label>
                                    <textarea id="alamat" name="alamat" rows="2" class="form-control <?= isset($errors['alamat']) ? 'is-invalid' : '' ?>" placeholder="Masukkan alamat lengkap..."><?= htmlspecialchars($old['alamat'] ?? '') ?></textarea>
                                    <?php if (isset($errors['alamat'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['alamat']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- Pilihan Storan -->
                                <div class="mb-4">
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
                    <!-- PAPARAN BUTTON [ Session ] -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Rekod Session</span>
                            <a href="index.php" class="btn btn-light btn-sm">Kembali ke Borang</a>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted small mb-3">Session (data hilang selepas tutup browser):</p>
                            <?php if (isset($_SESSION['saved_permohonan'])): $s = $_SESSION['saved_permohonan']; ?>
                                <ul class="list-group mb-4">
                                    <li class="list-group-item"><strong>Nama:</strong> <?= htmlspecialchars($s['nama']) ?></li>
                                    <li class="list-group-item"><strong>No. IC:</strong> <?= htmlspecialchars($s['no_ic']) ?></li>
                                    <li class="list-group-item"><strong>Umur:</strong> <?= htmlspecialchars($s['umur']) ?> tahun</li>
                                    <li class="list-group-item"><strong>Jantina:</strong> <?= htmlspecialchars($s['jantina']) ?></li>
                                    <li class="list-group-item"><strong>No. Telefon:</strong> <?= htmlspecialchars($s['no_tel']) ?></li>
                                    <li class="list-group-item"><strong>E-mel:</strong> <?= htmlspecialchars($s['emel']) ?></li>
                                    <li class="list-group-item"><strong>Alamat:</strong> <?= htmlspecialchars($s['alamat']) ?></li>
                                </ul>
                            <?php else: ?>
                                <div class="text-muted mb-4">Tiada rekod dalam Session (-).</div>
                            <?php endif; ?>
                            <form action="proses.php" method="POST" class="m-0">
                                <input type="hidden" name="target" value="session">
                                <button type="submit" name="action" value="clear" class="btn btn-outline-danger btn-sm">Padam Session</button>
                            </form>
                        </div>
                    </div>

                <?php elseif ($view === 'cookie'): ?>
                    <!-- PAPARAN BUTTON [ Cookies ] -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Rekod Cookies</span>
                            <a href="index.php" class="btn btn-dark btn-sm">Kembali ke Borang</a>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted small mb-3">Cookies (data hilang selepas tamat tempoh - 1 minit):</p>
                            <?php if ($cookie_data): ?>
                                <ul class="list-group mb-4">
                                    <li class="list-group-item"><strong>Nama:</strong> <?= htmlspecialchars($cookie_data['nama']) ?></li>
                                    <li class="list-group-item"><strong>No. IC:</strong> <?= htmlspecialchars($cookie_data['no_ic']) ?></li>
                                    <li class="list-group-item"><strong>Umur:</strong> <?= htmlspecialchars($cookie_data['umur']) ?> tahun</li>
                                    <li class="list-group-item"><strong>Jantina:</strong> <?= htmlspecialchars($cookie_data['jantina']) ?></li>
                                    <li class="list-group-item"><strong>No. Telefon:</strong> <?= htmlspecialchars($cookie_data['no_tel']) ?></li>
                                    <li class="list-group-item"><strong>E-mel:</strong> <?= htmlspecialchars($cookie_data['emel']) ?></li>
                                    <li class="list-group-item"><strong>Alamat:</strong> <?= htmlspecialchars($cookie_data['alamat']) ?></li>
                                </ul>
                            <?php else: ?>
                                <div class="text-muted mb-4">Tiada rekod dalam Cookies atau telah tamat tempoh 1 minit (-).</div>
                            <?php endif; ?>
                            <form action="proses.php" method="POST" class="m-0">
                                <input type="hidden" name="target" value="cookie">
                                <button type="submit" name="action" value="clear" class="btn btn-outline-danger btn-sm">Padam Cookies</button>
                            </form>
                        </div>
                    </div>

                <?php elseif ($view === 'mysql'): ?>
                    <!-- PAPARAN BUTTON [ MySQL ] -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Rekod MySQL</span>
                            <a href="index.php" class="btn btn-light btn-sm">Kembali ke Borang</a>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted small mb-3">MySQL (data kekal dalam pangkalan data):</p>
                            <?php if (count($mysql_records) > 0): ?>
                                <div class="table-responsive mb-4">
                                    <table class="table table-bordered table-striped table-sm align-middle small">
                                        <thead class="table-success">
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
                            <?php else: ?>
                                <div class="text-muted mb-4">Tiada rekod dalam MySQL (-).</div>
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