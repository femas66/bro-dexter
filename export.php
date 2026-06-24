<?php
require_once __DIR__ . '/db.php';

try {
    // Fetch all transactions ordered chronologically
    $stmt = $pdo->query("SELECT id, tanggal, tipe, kategori, nominal, keterangan FROM transactions ORDER BY tanggal ASC, id ASC");
    $transactions = $stmt->fetchAll();

    // Set filename with current timestamp
    $filename = "claritykas_backup_" . date('Ymd_His') . ".csv";

    // Set headers for file download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    // Open php output stream
    $output = fopen('php://output', 'w');

    // Add UTF-8 BOM for Excel alignment and compatibility
    fwrite($output, "\xEF\xBB\xBF");

    // Add header row
    fputcsv($output, ['ID', 'Tanggal', 'Tipe', 'Kategori', 'Nominal', 'Keterangan'], ',', '"', '\\');

    // Add data rows
    foreach ($transactions as $row) {
        fputcsv($output, [
            $row['id'],
            $row['tanggal'],
            $row['tipe'],
            $row['kategori'],
            (float)$row['nominal'],
            $row['keterangan']
        ], ',', '"', '\\');
    }

    fclose($output);
    exit;
} catch (PDOException $e) {
    die("Export failed: " . $e->getMessage());
}
