<?php
// Prevent direct access to this file if desired, though we'll include it in other scripts.
try {
    $db_path = __DIR__ . '/database.db';
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Create transactions table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        tanggal TEXT NOT NULL,
        tipe TEXT NOT NULL,
        kategori TEXT NOT NULL,
        nominal REAL NOT NULL,
        keterangan TEXT
    )");
} catch (PDOException $e) {
    die("Error Database: " . $e->getMessage());
}
