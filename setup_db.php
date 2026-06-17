<?php
require_once 'Database.php';

try {
    $db = (new Database())->getConnection();

    $queries = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            role ENUM('siswa','guru','admin') NOT NULL,
            identifier VARCHAR(50) NOT NULL UNIQUE,
            nama VARCHAR(100) NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS siswa (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL UNIQUE,
            nis VARCHAR(50) NOT NULL UNIQUE,
            kelas VARCHAR(50) DEFAULT NULL,
            jk ENUM('L','P') DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS pengajuan_konseling (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nis VARCHAR(50) NOT NULL,
            nama_siswa VARCHAR(100) NOT NULL,
            kelas VARCHAR(50) DEFAULT NULL,
            kategori VARCHAR(50) NOT NULL,
            tanggal_sesi DATE NOT NULL,
            waktu_sesi TIME NOT NULL,
            deskripsi TEXT NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS rekam_bimbingan (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nis VARCHAR(50) NOT NULL,
            nama_siswa VARCHAR(100) NOT NULL,
            kategori VARCHAR(50) NOT NULL,
            solusi TEXT NOT NULL,
            tindak_lanjut TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    ];

    foreach ($queries as $query) {
        $db->exec($query);
    }

    echo "Schema berhasil dibuat atau sudah ada.\n";
} catch (Throwable $e) {
    echo "ERROR:" . $e->getMessage() . "\n";
}