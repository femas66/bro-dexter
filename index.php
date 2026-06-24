<?php
require_once __DIR__ . '/db.php';

// Format helper
function formatRupiah($value) {
    return 'Rp ' . number_format($value, 0, ',', '.');
}

// Fetch totals
try {
    $stmt = $pdo->query("SELECT SUM(nominal) as total FROM transactions WHERE tipe = 'Pemasukan'");
    $total_pemasukan = (float)($stmt->fetch()['total'] ?? 0);

    $stmt = $pdo->query("SELECT SUM(nominal) as total FROM transactions WHERE tipe = 'Pengeluaran'");
    $total_pengeluaran = (float)($stmt->fetch()['total'] ?? 0);

    $total_saldo = $total_pemasukan - $total_pengeluaran;

    // Calculate ratio breakdown
    $total_flow = $total_pemasukan + $total_pengeluaran;
    if ($total_flow > 0) {
        $income_share = ($total_pemasukan / $total_flow) * 100;
        $expense_share = ($total_pengeluaran / $total_flow) * 100;
    } else {
        $income_share = 0;
        $expense_share = 0;
    }

    // Fetch 5 most recent transactions
    $stmt = $pdo->query("SELECT id, tanggal, tipe, kategori, nominal, keterangan FROM transactions ORDER BY tanggal DESC, id DESC LIMIT 5");
    $recent_transactions = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database query failed: " . $e->getMessage());
}

$active_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Keuangan ClarityKas - Catat pemasukan dan pengeluaran bisnis offline Anda secara instan.">
    <title>Dashboard - ClarityKas Financial Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container navbar-container">
            <a href="index.php" class="logo">ClarityKas</a>
            <div class="nav-links">
                <a href="index.php" class="active">Dashboard</a>
                <a href="transaksi.php">Transaksi</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <div class="page-header">
            <div>
                <h1>Dashboard Keuangan</h1>
                <p>Ringkasan performa finansial bisnis Anda hari ini.</p>
            </div>
            <div>
                <a href="export.php" class="btn btn-secondary" id="export-csv-btn">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Backup Data (CSV)
                </a>
                <a href="transaksi.php" class="btn btn-primary">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Transaksi
                </a>
            </div>
        </div>

        <!-- Statistics Grid -->
        <div class="stats-grid">
            <div class="card">
                <div class="card-title">Total Pemasukan</div>
                <div class="card-value pemasukan"><?php echo formatRupiah($total_pemasukan); ?></div>
                <div class="card-meta">
                    <span style="color: var(--income-color);">▲</span> Akumulasi uang masuk
                </div>
            </div>
            
            <div class="card">
                <div class="card-title">Total Pengeluaran</div>
                <div class="card-value pengeluaran"><?php echo formatRupiah($total_pengeluaran); ?></div>
                <div class="card-meta">
                    <span style="color: var(--expense-color);">▼</span> Akumulasi uang keluar
                </div>
            </div>

            <div class="card">
                <div class="card-title">Total Saldo (Sisa Uang)</div>
                <div class="card-value saldo"><?php echo formatRupiah($total_saldo); ?></div>
                <div class="card-meta">
                    <strong>Status:</strong> 
                    <?php if ($total_saldo > 0): ?>
                        <span style="color: var(--income-color); font-weight: 600;">Surplus</span>
                    <?php elseif ($total_saldo < 0): ?>
                        <span style="color: var(--expense-color); font-weight: 600;">Defisit</span>
                    <?php else: ?>
                        <span style="color: var(--text-muted); font-weight: 600;">Seimbang</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Visual Cashflow Breakdown Progress Bar -->
        <div class="breakdown-card">
            <div class="breakdown-header">
                <h2>Rasio Arus Kas</h2>
                <div class="breakdown-percentage">
                    <?php if ($total_flow > 0): ?>
                        Pemasukan <?php echo round($income_share); ?>% vs Pengeluaran <?php echo round($expense_share); ?>%
                    <?php else: ?>
                        Belum ada aktivitas transaksi
                    <?php endif; ?>
                </div>
            </div>
            <div class="multi-progress">
                <?php if ($total_flow > 0): ?>
                    <div class="progress-income" style="width: <?php echo $income_share; ?>%;" title="Pemasukan (<?php echo round($income_share); ?>%)"></div>
                    <div class="progress-expense" style="width: <?php echo $expense_share; ?>%;" title="Pengeluaran (<?php echo round($expense_share); ?>%)"></div>
                <?php else: ?>
                    <div style="width: 100%; background-color: var(--border-color);" title="Tidak Ada Data"></div>
                <?php endif; ?>
            </div>
            <div class="breakdown-legend">
                <div class="legend-item">
                    <span class="legend-dot income"></span>
                    <span>Pemasukan (<?php echo formatRupiah($total_pemasukan); ?>)</span>
                </div>
                <div class="legend-item">
                    <span class="legend-dot expense"></span>
                    <span>Pengeluaran (<?php echo formatRupiah($total_pengeluaran); ?>)</span>
                </div>
            </div>
        </div>

        <!-- Sections Layout -->
        <div class="dashboard-sections">
            <!-- Recent Transactions Column -->
            <div class="section-panel">
                <div class="section-title">
                    <span>Aktivitas Terbaru</span>
                    <a href="transaksi.php" style="font-size: 0.85rem; font-weight: 600; color: var(--primary-blue); text-decoration: none;">Lihat Semua</a>
                </div>

                <?php if (empty($recent_transactions)): ?>
                    <div class="empty-state">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        <p>Belum ada data transaksi tercatat. Silakan tambahkan transaksi baru.</p>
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
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_transactions as $tx): ?>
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
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Side Tip Panel -->
            <div class="section-panel" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h2 class="section-title">Tips Keuangan</h2>
                    <p style="font-size: 0.925rem; color: var(--text-main); margin-bottom: 1rem; line-height: 1.6;">
                        <strong>Jaga Rasio Pengeluaran!</strong> Usahakan total pengeluaran operasional dan pribadi bisnis Anda tidak melebihi 60% dari total pemasukan agar aliran kas bisnis tetap sehat (Surplus).
                    </p>
                    <p style="font-size: 0.925rem; color: var(--text-muted); line-height: 1.6;">
                        Gunakan tombol <strong>Backup Data</strong> secara berkala untuk mengunduh laporan keuangan berformat CSV. Data ini bisa dibuka langsung di Microsoft Excel, Google Sheets, atau aplikasi sejenis.
                    </p>
                </div>
                <div style="margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem; text-align: center;">
                    <span style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); display: block; margin-bottom: 0.5rem;">Mode Aplikasi</span>
                    <span class="badge badge-income" style="font-size: 0.85rem; padding: 0.4rem 0.85rem; display: inline-flex; align-items: center; gap: 0.35rem;">
                        <span style="display: inline-block; width: 8px; height: 8px; background-color: var(--income-color); border-radius: 50%;"></span>
                        100% Offline (Lokal)
                    </span>
                </div>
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
