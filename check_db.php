<?php
require_once 'Database.php';

try {
    $db = (new Database())->getConnection();
    echo "Koneksi database berhasil\n";

    $tables = [
        'users',
        'siswa',
        'pengajuan_konseling',
        'rekam_bimbingan'
    ];

    foreach ($tables as $table) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "TABLE_EXISTS:$table\n";
            $cols = $db->query("SHOW COLUMNS FROM `$table`");
            foreach ($cols as $col) {
                echo "COLUMN:$table:" . $col['Field'] . ':' . $col['Type'] . "\n";
            }
        } else {
            echo "TABLE_MISSING:$table\n";
        }
    }
} catch (Throwable $e) {
    echo "ERROR:" . $e->getMessage() . "\n";
}