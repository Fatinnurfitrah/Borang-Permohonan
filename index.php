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
            <div class="col-12 col-md-9 col-lg-7">

                <!-- 3 Button Sahaja di Kanan Atas -->
                <div class="d-flex justify-content-end gap-2 mb-3">
                    <a href="index.php?source=session" class="btn btn-sm <?= $source === 'session' ? 'btn-primary fw-bold' : 'btn-outline-primary' ?>">
                        Session
                    </a>
                    <a href="index.php?source=cookie" class="btn btn-sm <?= $source === 'cookie' ? 'btn-warning fw-bold' : 'btn-outline-warning' ?>">
                        Cookies
                    </a>
                    <a href="index.php?source=mysql" class="btn btn-sm <?= $source === 'mysql' ? 'btn-success fw-bold' : 'btn-outline-success' ?>">
                        MySQL
                    </a>
                </div>

                <!-- Borang Permohonan -->
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="card-title text-center mb-4">Borang Permohonan Keahlian Kelab dan Persatuan</h2>

                        <form action="proses.php" method="POST" novalidate>
                            <input type="hidden" name="active_source" value="<?= htmlspecialchars($source) ?>">

                            <!-- Nama Kelab / Persatuan -->
                            <div class="mb-3">
                                <label for="nama_kelab" class="form-label fw-semibold">Nama Kelab / Persatuan <span class="text-danger">*</span></label>
                                <input type="text" id="nama_kelab" name="nama_kelab" value="<?= htmlspecialchars($form_val['nama_kelab'] ?? '') ?>" class="form-control <?= isset($errors['nama_kelab']) ? 'is-invalid' : '' ?>">
                                <?php if (isset($errors['nama_kelab'])): ?>
                                    <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['nama_kelab']) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Nama Penuh -->
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Penuh <span class="text-danger">*</span></label>
                                <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($form_val['nama'] ?? '') ?>" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>">
                                <?php if (isset($errors['nama'])): ?>
                                    <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['nama']) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- No. IC & Umur -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-8">
                                    <label for="no_ic" class="form-label fw-semibold">No. Kad Pengenalan (IC) <span class="text-danger">*</span></label>
                                    <input type="text" id="no_ic" name="no_ic" value="<?= htmlspecialchars($form_val['no_ic'] ?? '') ?>" class="form-control <?= isset($errors['no_ic']) ? 'is-invalid' : '' ?>">
                                    <?php if (isset($errors['no_ic'])): ?>
                                        <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['no_ic']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label for="umur" class="form-label fw-semibold">Umur <span class="text-danger">*</span></label>
                                    <input type="text" id="umur" name="umur" value="<?= htmlspecialchars($form_val['umur'] ?? '') ?>" class="form-control <?= isset($errors['umur']) ? 'is-invalid' : '' ?>">
                                    <?php if (isset($errors['umur'])): ?>
                                        <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['umur']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Jantina -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold d-block">Jantina <span class="text-danger">*</span></label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input <?= isset($errors['jantina']) ? 'is-invalid' : '' ?>" type="radio" name="jantina" id="lelaki" value="Lelaki" <?= ($form_val['jantina'] ?? '') === 'Lelaki' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="lelaki">Lelaki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input <?= isset($errors['jantina']) ? 'is-invalid' : '' ?>" type="radio" name="jantina" id="perempuan" value="Perempuan" <?= ($form_val['jantina'] ?? '') === 'Perempuan' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                                <?php if (isset($errors['jantina'])): ?>
                                    <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['jantina']) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- No. Telefon & E-mel -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="no_tel" class="form-label fw-semibold">No. Telefon <span class="text-danger">*</span></label>
                                    <input type="text" id="no_tel" name="no_tel" value="<?= htmlspecialchars($form_val['no_tel'] ?? '') ?>" class="form-control <?= isset($errors['no_tel']) ? 'is-invalid' : '' ?>">
                                    <?php if (isset($errors['no_tel'])): ?>
                                        <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['no_tel']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="emel" class="form-label fw-semibold">E-mel <span class="text-danger">*</span></label>
                                    <input type="text" id="emel" name="emel" value="<?= htmlspecialchars($form_val['emel'] ?? '') ?>" class="form-control <?= isset($errors['emel']) ? 'is-invalid' : '' ?>">
                                    <?php if (isset($errors['emel'])): ?>
                                        <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['emel']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-4">
                                <label for="alamat" class="form-label fw-semibold">Alamat Rumah <span class="text-danger">*</span></label>
                                <textarea id="alamat" name="alamat" rows="2" class="form-control <?= isset($errors['alamat']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($form_val['alamat'] ?? '') ?></textarea>
                                <?php if (isset($errors['alamat'])): ?>
                                    <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['alamat']) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Button Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>