<?php
require_once 'koneksi.php';
require_once 'kripto.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';

$stmt = mysqli_prepare($koneksi, "SELECT * FROM vault_credentials WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan! <a href='index.php'>Kembali</a>");
}

$current_plaintext = xor_decrypt($data['secret_data'], $MASTER_KEY);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $service_name   = trim($_POST['service_name'] ?? '');
    $category       = trim($_POST['category'] ?? 'Aplikasi Web');
    $username_email = trim($_POST['username_email'] ?? '');
    $secret_data    = trim($_POST['secret_data'] ?? '');
    $notes          = trim($_POST['notes'] ?? '');

    if (empty($service_name) || empty($username_email) || empty($secret_data)) {
        $error = 'Nama Layanan, Akun/Username, dan Password wajib diisi!';
    } else {
        $encrypted_secret = xor_encrypt($secret_data, $MASTER_KEY);

        $update_stmt = mysqli_prepare($koneksi, "UPDATE vault_credentials SET service_name = ?, category = ?, username_email = ?, secret_data = ?, notes = ? WHERE id = ?");
        mysqli_stmt_bind_param($update_stmt, "sssssi", $service_name, $category, $username_email, $encrypted_secret, $notes, $id);

        if (mysqli_stmt_execute($update_stmt)) {
            header("Location: index.php?status=sukses_edit");
            exit;
        } else {
            $error = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
        }
        mysqli_stmt_close($update_stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - CRUD Stream XOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #334155;
        }
        .code-box {
            font-family: Consolas, monospace;
            background: #e9ecef;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.82rem;
            word-break: break-all;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-shield-lock text-primary fs-5"></i>
            <span>Sistem Kredensial (Stream XOR)</span>
        </a>
        <a href="index.php" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali ke Data
        </a>
    </div>
</nav>

<div class="container py-4 mb-5 flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-dark">Edit Data Kredensial</h5>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <form action="edit.php?id=<?= $id ?>" method="POST">
                        <div class="mb-3">
                            <label for="service_name" class="form-label fw-semibold">Nama Layanan / Akun</label>
                            <input type="text" name="service_name" id="service_name" class="form-control" value="<?= htmlspecialchars($data['service_name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold">Kategori</label>
                            <select name="category" id="category" class="form-select" required>
                                <option value="Aplikasi Web" <?= $data['category'] === 'Aplikasi Web' ? 'selected' : '' ?>>Aplikasi Web</option>
                                <option value="Server / VPS" <?= $data['category'] === 'Server / VPS' ? 'selected' : '' ?>>Server / VPS</option>
                                <option value="Perbankan / Finansial" <?= $data['category'] === 'Perbankan / Finansial' ? 'selected' : '' ?>>Perbankan / Finansial</option>
                                <option value="API Key / Token" <?= $data['category'] === 'API Key / Token' ? 'selected' : '' ?>>API Key / Token</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="username_email" class="form-label fw-semibold">Username / Email</label>
                            <input type="text" name="username_email" id="username_email" class="form-control" value="<?= htmlspecialchars($data['username_email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="secret_data" class="form-label fw-semibold">Password (Plaintext)</label>
                            <input type="text" name="secret_data" id="secret_data" class="form-control" value="<?= htmlspecialchars($current_plaintext) ?>" required>
                            <div class="form-text small">Teks di atas diperoleh dari hasil proses dekripsi otomatis dari MySQL.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small">Ciphertext di Database Saat Ini:</label>
                            <div class="code-box text-muted"><?= htmlspecialchars($data['secret_data']) ?></div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label fw-semibold">Catatan (Opsional)</label>
                            <input type="text" name="notes" id="notes" class="form-control" value="<?= htmlspecialchars($data['notes'] ?? '') ?>">
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top">
                            <a href="index.php" class="btn btn-secondary btn-sm">Batal</a>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="mt-auto py-4 text-center text-muted border-top bg-white">
    <div class="container">
        <small>Tugas Sesi 6 : Implementasi Kriptografi Simetris Stream XOR &copy; <?= date('Y') ?></small>
    </div>
</footer>

</body>
</html>
