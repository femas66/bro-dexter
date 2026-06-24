# ClarityKas 📊

**ClarityKas** adalah aplikasi web manajemen keuangan mandiri (self-hosted) yang dirancang untuk membantu pencatatan pemasukan dan pengeluaran secara instan, aman, dan mudah digunakan. Aplikasi ini sangat cocok untuk usaha mikro/kecil (UMKM), bisnis offline, maupun pencatatan keuangan pribadi.

Dengan antarmuka yang modern, responsif, dan performa yang sangat cepat karena menggunakan basis data SQLite yang ringan, ClarityKas memudahkan Anda memantau kesehatan finansial kapan saja.

---

## ✨ Fitur Utama

- 📈 **Dashboard Keuangan Real-Time**: Ringkasan total pemasukan, total pengeluaran, sisa saldo, serta status finansial (Surplus, Defisit, atau Seimbang).
- 📊 **Rasio Arus Kas (Cashflow Ratio)**: Visualisasi persentase perbandingan antara pemasukan dan pengeluaran menggunakan progress bar dinamis.
- 📝 **Pencatatan Transaksi Cepat**: Halaman khusus untuk mencatat transaksi baru (tanggal, tipe, kategori, nominal, dan keterangan) serta menghapus riwayat transaksi.
- 🛡️ **Keamanan CSRF**: Dilengkapi dengan validasi CSRF token pada setiap aksi transaksi untuk mencegah serangan keamanan.
- 💾 **Ekspor & Backup Data (CSV)**: Fitur ekspor seluruh data transaksi ke file CSV dengan enkripsi BOM UTF-8 yang kompatibel langsung dengan Microsoft Excel atau Google Sheets.
- 📱 **Desain Modern & Responsif**: Tampilan bersih, ramah pengguna, dan fully-responsive untuk diakses melalui smartphone, tablet, maupun komputer.

---

## 🛠️ Teknologi yang Digunakan

Aplikasi ini dibangun menggunakan teknologi native tanpa framework tambahan demi efisiensi dan kecepatan maksimal:

1. **Backend / Logic**: PHP (Native)
2. **Database**: SQLite (melalui PDO Driver)
3. **Frontend / UI**: HTML5 & CSS3 (Custom Responsive Layout)
4. **Keamanan**: Session-based CSRF Protection

---

## 📋 Persyaratan Sistem

Sebelum menjalankan proyek ini, pastikan komputer Anda telah terinstal:
- **PHP** versi 7.4 atau lebih baru (PHP 8.x sangat direkomendasikan).
- **Driver SQLite PDO** aktif di konfigurasi PHP Anda (biasanya terinstal secara bawaan).

---

## 🚀 Cara Menjalankan Proyek

Ikuti langkah mudah berikut untuk menjalankan ClarityKas di lingkungan lokal Anda:

### 1. Unduh / Clone Proyek
Pastikan semua file proyek berada dalam satu direktori:
```text
ClarityKas/
├── database.db    (Akan dibuat otomatis jika belum ada)
├── db.php
├── export.php
├── index.php
├── README.md
├── style.css
└── transaksi.php
```

### 2. Jalankan PHP Built-in Server
Buka terminal/command prompt, masuk ke direktori proyek tersebut, lalu jalankan perintah berikut:
```bash
php -S localhost:8000
```

### 3. Akses Aplikasi di Browser
Buka browser favorit Anda dan akses alamat berikut:
```text
http://localhost:8000
```
*Aplikasi siap digunakan! Database SQLite `database.db` akan dibuat secara otomatis saat Anda pertama kali mengakses aplikasi.*

---

## 📂 Struktur File

Berikut penjelasan singkat mengenai file-file yang ada dalam proyek ini:

| Nama File | Deskripsi |
| :--- | :--- |
| **[index.php](file:///Users/femasakbarfathurohim/Documents/Developments/PHP/ClarityKas/index.php)** | Halaman utama (Dashboard) berisi statistik keuangan, bagan rasio kas, dan 5 transaksi terbaru. |
| **[transaksi.php](file:///Users/femasakbarfathurohim/Documents/Developments/PHP/ClarityKas/transaksi.php)** | Halaman pengelolaan transaksi untuk melihat riwayat lengkap, menambah transaksi baru, dan menghapus transaksi. |
| **[db.php](file:///Users/femasakbarfathurohim/Documents/Developments/PHP/ClarityKas/db.php)** | Pengaturan koneksi database SQLite menggunakan PDO serta inisialisasi tabel otomatis. |
| **[export.php](file:///Users/femasakbarfathurohim/Documents/Developments/PHP/ClarityKas/export.php)** | Skrip backend untuk memproses unduhan (backup) seluruh data transaksi ke dalam format CSV. |
| **[style.css](file:///Users/femasakbarfathurohim/Documents/Developments/PHP/ClarityKas/style.css)** | Berisi seluruh gaya visual, variabel warna, layout responsif, dan transisi UI/UX. |
| **[database.db](file:///Users/femasakbarfathurohim/Documents/Developments/PHP/ClarityKas/database.db)** | File database SQLite tempat menyimpan data transaksi secara lokal. |
