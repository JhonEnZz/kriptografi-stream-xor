<?php
require_once 'koneksi.php';
require_once 'kripto.php';

$query = "SELECT * FROM vault_credentials ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
$total_data = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kredensial - Kriptografi Stream XOR</title>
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
            font-size: 0.78rem;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 2px 6px;
            border-radius: 4px;
            max-width: 250px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .table {
            table-layout: fixed;
            width: 100%;
        }
        .table > :not(caption) > * > * {
            padding: 12px 14px;
            vertical-align: middle !important;
        }
        .btn-bedah {
            width: 105px;
            font-size: 0.8rem;
            padding: 4px 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            white-space: nowrap;
        }
        .btn-action-sm {
            padding: 3px 7px;
            font-size: 0.8rem;
            border-radius: 4px;
        }
        .kategori-label {
            font-size: 0.75rem;
            color: #64748b;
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
        <a href="tambah.php" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i> Tambah Data
        </a>
    </div>
</nav>

<div class="container mb-5 flex-grow-1">

    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] === 'sukses_tambah'): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle me-1"></i> Data berhasil dienkripsi dan disimpan ke MySQL.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['status'] === 'sukses_edit'): ?>
            <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-info-circle me-1"></i> Data berhasil diperbarui dan dienkripsi ulang.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['status'] === 'sukses_hapus'): ?>
            <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-trash me-1"></i> Data berhasil dihapus dari database.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1 fw-bold text-dark">Daftar Data Kredensial & Kriptografi</h6>
                <div class="text-muted small">Kunci Simetris: <code><?= htmlspecialchars($MASTER_KEY) ?></code> | Algoritma: <strong>Stream XOR (Base64)</strong></div>
            </div>
            <span class="badge bg-light text-secondary border py-2 px-3">Total: <?= $total_data ?> Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <colgroup>
                        <col style="width: 50px;">
                        <col style="width: 25%;">
                        <col style="width: 18%;">
                        <col style="width: 30%;">
                        <col style="width: 130px;">
                        <col style="width: 90px;">
                    </colgroup>
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Layanan</th>
                            <th>Akun / Username</th>
                            <th>Data Rahasia (Password / Token)</th>
                            <th class="text-center">Bedah XOR</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total_data > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php 
                                    $plaintext = xor_decrypt($row['secret_data'], $MASTER_KEY);
                                ?>
                                <tr>
                                    <td class="text-center text-muted small"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark text-truncate" title="<?= htmlspecialchars($row['service_name']) ?>">
                                            <?= htmlspecialchars($row['service_name']) ?>
                                        </div>
                                        <div class="kategori-label text-truncate" title="<?= htmlspecialchars($row['category'] . (!empty($row['notes']) ? ' - ' . $row['notes'] : '')) ?>">
                                            <span><?= htmlspecialchars($row['category']) ?></span>
                                            <?php if (!empty($row['notes'])): ?>
                                                &bull; <span class="text-muted"><?= htmlspecialchars($row['notes']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <code class="text-dark small text-truncate" style="max-width: 150px;" title="<?= htmlspecialchars($row['username_email']) ?>">
                                                <?= htmlspecialchars($row['username_email']) ?>
                                            </code>
                                            <button class="btn btn-sm btn-link text-muted p-0 ms-1" title="Salin Akun" onclick="copyText('<?= htmlspecialchars($row['username_email']) ?>', 'Akun')">
                                                <i class="bi bi-clipboard"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span id="secret-masked-<?= $row['id'] ?>" class="text-muted small" style="letter-spacing: 2px;">••••••••••••</span>
                                            <span id="secret-plain-<?= $row['id'] ?>" class="fw-bold text-success d-none font-monospace small"><?= htmlspecialchars($plaintext) ?></span>
                                            
                                            <button class="btn btn-sm btn-outline-secondary py-0 px-1" id="btn-toggle-<?= $row['id'] ?>" title="Tampilkan/Sembunyikan" onclick="toggleSecret(<?= $row['id'] ?>)">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary py-0 px-1" title="Salin Password" onclick="copyText('<?= htmlspecialchars($plaintext) ?>', 'Password')">
                                                <i class="bi bi-copy"></i>
                                            </button>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <small class="text-muted" style="font-size: 0.72rem;">MySQL:</small>
                                            <div class="code-box text-muted" title="<?= htmlspecialchars($row['secret_data']) ?>">
                                                <?= htmlspecialchars($row['secret_data']) ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center align-items-center">
                                            <button class="btn btn-sm btn-outline-primary btn-bedah" onclick="openBreakdownModal('<?= htmlspecialchars(addslashes($row['service_name'])) ?>', '<?= htmlspecialchars(addslashes($plaintext)) ?>')">
                                                <i class="bi bi-diagram-3"></i> Bedah XOR
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center align-items-center gap-1">
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary btn-action-sm" title="Edit Data">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger btn-action-sm" title="Hapus Data" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada data kredensial di database.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<footer class="mt-auto py-4 text-center text-muted border-top bg-white">
    <div class="container">
        <small>Tugas Sesi 6 : Implementasi Kriptografi Simetris Stream XOR &copy; <?= date('Y') ?></small>
    </div>
</footer>

<div class="modal fade" id="modalBreakdown" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-diagram-3 me-1 text-primary"></i> Analisis Langkah Kriptografi Stream XOR
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block">Layanan:</small>
                            <strong id="modalServiceTitle" class="text-dark">-</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block">Plaintext:</small>
                            <strong id="modalPlaintext" class="text-primary font-monospace">-</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block">Ciphertext Base64:</small>
                            <strong id="modalCiphertext" class="text-success font-monospace text-break">-</strong>
                        </div>
                    </div>
                </div>

                <div class="alert alert-light border small py-2 mb-3">
                    <strong>Keterangan:</strong> Tabel di bawah menunjukkan proses bitwise XOR per karakter antara Plaintext (P) dan Kunci (K). Rumus: <code>P XOR K = Ciphertext</code>.
                </div>

                <div class="table-responsive" style="max-height: 340px;">
                    <table class="table table-sm table-bordered table-striped text-center font-monospace mb-0" style="font-size: 0.8rem;">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Char (P)</th>
                                <th>ASCII (P)</th>
                                <th>Biner Plain (8-bit)</th>
                                <th>XOR</th>
                                <th>Char (K)</th>
                                <th>ASCII (K)</th>
                                <th>Biner Kunci (8-bit)</th>
                                <th>=</th>
                                <th>Biner Hasil (8-bit)</th>
                                <th>Hex</th>
                            </tr>
                        </thead>
                        <tbody id="breakdownTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
    <div id="toastNotif" class="toast align-items-center text-bg-dark border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <span id="toastPesan" class="small">Teks berhasil disalin ke clipboard!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const MASTER_KEY = "<?= addslashes($MASTER_KEY) ?>";

function showToast(pesan) {
    const toastEl = document.getElementById('toastNotif');
    document.getElementById('toastPesan').innerText = pesan;
    const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2000 });
    toast.show();
}

function copyText(text, label = "Teks") {
    navigator.clipboard.writeText(text).then(() => {
        showToast(label + " berhasil disalin ke clipboard!");
    });
}

function toggleSecret(id) {
    const masked = document.getElementById('secret-masked-' + id);
    const plain = document.getElementById('secret-plain-' + id);
    const btn = document.getElementById('btn-toggle-' + id);

    if (masked.classList.contains('d-none')) {
        masked.classList.remove('d-none');
        plain.classList.add('d-none');
        btn.innerHTML = '<i class="bi bi-eye"></i>';
    } else {
        masked.classList.add('d-none');
        plain.classList.remove('d-none');
        btn.innerHTML = '<i class="bi bi-eye-slash"></i>';
    }
}

function openBreakdownModal(serviceName, plaintext) {
    document.getElementById('modalServiceTitle').innerText = serviceName;
    document.getElementById('modalPlaintext').innerText = plaintext;

    const key = MASTER_KEY;
    const tbody = document.getElementById('breakdownTableBody');
    tbody.innerHTML = '';

    let cipherBytes = [];

    for (let i = 0; i < plaintext.length; i++) {
        const charP = plaintext[i];
        const ordP = charP.charCodeAt(0);
        const binP = ordP.toString(2).padStart(8, '0');

        const keyChar = key[i % key.length];
        const ordK = keyChar.charCodeAt(0);
        const binK = ordK.toString(2).padStart(8, '0');

        const ordXOR = ordP ^ ordK;
        const binXOR = ordXOR.toString(2).padStart(8, '0');
        cipherBytes.push(ordXOR);

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${i + 1}</td>
            <td><strong>'${charP}'</strong></td>
            <td>${ordP}</td>
            <td class="text-primary">${binP}</td>
            <td>⊕</td>
            <td><strong>'${keyChar}'</strong></td>
            <td>${ordK}</td>
            <td class="text-danger">${binK}</td>
            <td>=</td>
            <td class="text-success fw-bold">${binXOR}</td>
            <td>0x${ordXOR.toString(16).toUpperCase().padStart(2, '0')}</td>
        `;
        tbody.appendChild(tr);
    }

    let rawString = '';
    for (let b of cipherBytes) {
        rawString += String.fromCharCode(b);
    }
    document.getElementById('modalCiphertext').innerText = btoa(rawString);

    const modal = new bootstrap.Modal(document.getElementById('modalBreakdown'));
    modal.show();
}
</script>

</body>
</html>
