<?php
session_start();
require_once __DIR__ . '/db.php';

// Format helper
function formatRupiah($value) {
    return 'Rp ' . number_format($value, 0, ',', '.');
}

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error_msg = '';
$success_msg = '';

// Handle POST actions (Add / Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error_msg = "Token keamanan kedaluwarsa atau tidak valid. Silakan muat ulang halaman.";
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'add') {
            $tanggal = $_POST['tanggal'] ?? '';
            $tipe = $_POST['tipe'] ?? '';
            $kategori = $_POST['kategori'] ?? '';
            $nominal = $_POST['nominal'] ?? '';
            $keterangan = trim($_POST['keterangan'] ?? '');

            // Validation
            if (empty($tanggal) || empty($tipe) || empty($kategori) || empty($nominal)) {
                $error_msg = "Semua kolom input wajib diisi kecuali Keterangan.";
            } elseif (!in_array($tipe, ['Pemasukan', 'Pengeluaran'])) {
                $error_msg = "Tipe transaksi tidak valid.";
            } elseif (!is_numeric($nominal) || (float)$nominal <= 0) {
                $error_msg = "Nominal transaksi harus berupa angka positif.";
            } else {
                try {
                    $stmt = $pdo->prepare("INSERT INTO transactions (tanggal, tipe, kategori, nominal, keterangan) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$tanggal, $tipe, $kategori, (float)$nominal, $keterangan]);
                    $success_msg = "Transaksi berhasil ditambahkan!";
                } catch (PDOException $e) {
                    $error_msg = "Gagal menyimpan transaksi: " . $e->getMessage();
                }
            }
        } elseif ($action === 'delete') {
            $id = $_POST['id'] ?? '';
            if (empty($id) || !is_numeric($id)) {
                $error_msg = "ID transaksi tidak valid.";
            } else {
                try {
                    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ?");
                    $stmt->execute([$id]);
                    $success_msg = "Transaksi berhasil dihapus!";
                } catch (PDOException $e) {
                    $error_msg = "Gagal menghapus transaksi: " . $e->getMessage();
                }
            }
        }
    }
}

// Fetch all transactions from database
try {
    $stmt = $pdo->query("SELECT id, tanggal, tipe, kategori, nominal, keterangan FROM transactions ORDER BY tanggal DESC, id DESC");
    $transactions = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Gagal mengambil data transaksi: " . $e->getMessage());
}

$active_page = 'transaksi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pencatatan Transaksi ClarityKas - Tambah transaksi pemasukan dan pengeluaran baru serta hapus riwayat transaksi.">
    <title>Pencatatan Transaksi - ClarityKas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container navbar-container">
            <a href="index.php" class="logo">ClarityKas</a>
            <div class="nav-links">
                <a href="index.php">Dashboard</a>
                <a href="transaksi.php" class="active">Transaksi</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <div class="page-header">
            <div>
                <h1>Pencatatan Transaksi</h1>
                <p>Tambah data pemasukan/pengeluaran baru dan kelola seluruh riwayat transaksi.</p>
            </div>
            <div>
                <a href="export.php" class="btn btn-secondary">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Backup Data (CSV)
                </a>
            </div>
        </div>

        <!-- Alert Notification -->
        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success" role="alert">
                <?php echo htmlspecialchars($success_msg); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <!-- Split Grid: Table on Left (2fr), Form on Right (1fr) -->
        <div class="dashboard-sections">
            
            <!-- Column 1: History Table (2fr) -->
            <div class="section-panel">
                <h2 class="section-title">Riwayat Transaksi</h2>

                <?php if (empty($transactions)): ?>
                    <div class="empty-state">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        <p>Belum ada transaksi tercatat. Gunakan formulir di samping untuk menambahkan transaksi pertama Anda.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tipe</th>
                                    <th>Kategori</th>
                                    <th>Nominal</th>
                                    <th>Keterangan</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $tx): ?>
                                    <tr>
                                        <td><?php echo date('d-m-Y', strtotime($tx['tanggal'])); ?></td>
                                        <td>
                                            <span class="badge <?php echo ($tx['tipe'] === 'Pemasukan') ? 'badge-income' : 'badge-expense'; ?>">
                                                <?php echo htmlspecialchars($tx['tipe']); ?>
                                            </span>
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($tx['kategori']); ?></strong></td>
                                        <td style="font-weight: 600; <?php echo ($tx['tipe'] === 'Pemasukan') ? 'color: var(--income-color);' : 'color: var(--expense-color);'; ?>">
                                            <?php echo ($tx['tipe'] === 'Pemasukan' ? '+' : '-') . ' ' . formatRupiah($tx['nominal']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($tx['keterangan'] ?: '-'); ?></td>
                                        <td style="text-align: center;">
                                            <form method="POST" action="transaksi.php" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?');" style="display: inline;">
                                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $tx['id']; ?>">
                                                <button type="submit" class="btn btn-danger" aria-label="Hapus Transaksi">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Column 2: Unified Input Form (1fr) -->
            <div class="section-panel">
                <h2 class="section-title">Tambah Transaksi Baru</h2>
                
                <form method="POST" action="transaksi.php">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="action" value="add">

                    <!-- Date Field -->
                    <div class="form-group">
                        <label for="tanggal">Tanggal Transaksi</label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <!-- Type Selector (Radio Buttons) -->
                    <div class="form-group">
                        <label>Tipe Transaksi</label>
                        <div class="transaction-type-selector">
                            <label class="type-option income-select">
                                <input type="radio" name="tipe" value="Pemasukan" checked required>
                                <span>Pemasukan</span>
                            </label>
                            <label class="type-option expense-select">
                                <input type="radio" name="tipe" value="Pengeluaran" required>
                                <span>Pengeluaran</span>
                            </label>
                        </div>
                    </div>

                    <!-- Category Field -->
                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" class="form-control" required>
                            <option value="" disabled selected>Pilih Kategori...</option>
                            <option value="Penjualan">Penjualan (Pemasukan)</option>
                            <option value="Modal">Modal Tambahan (Pemasukan)</option>
                            <option value="Operasional">Biaya Operasional (Pengeluaran)</option>
                            <option value="Keperluan Pribadi">Keperluan Pribadi / Prive (Pengeluaran)</option>
                            <option value="Gaji Karyawan">Gaji Karyawan (Pengeluaran)</option>
                            <option value="Stok Barang">Stok / Pembelian Barang (Pengeluaran)</option>
                            <option value="Lain-lain">Lain-lain</option>
                        </select>
                    </div>

                    <!-- Amount (Nominal) Field -->
                    <div class="form-group">
                        <label for="nominal">Nominal (Jumlah Uang)</label>
                        <input type="number" id="nominal" name="nominal" min="1" step="any" class="form-control" placeholder="Contoh: 150000" autocomplete="off" required>
                    </div>

                    <!-- Notes (Keterangan) Field -->
                    <div class="form-group">
                        <label for="keterangan">Keterangan / Catatan</label>
                        <textarea id="keterangan" name="keterangan" class="form-control" placeholder="Catatan tambahan seperti nama barang atau detail lainnya..."></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary" style="inline-size: 100%;">
                        Simpan Transaksi
                    </button>
                </form>
            </div>
            
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <strong>ClarityKas</strong>. Aplikasi Keuangan Bisnis Mandiri.</p>
        </div>
    </footer>

</body>
</html>
