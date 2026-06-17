<?php
require_once 'Database.php';

try {
    $db = (new Database())->getConnection();

    $adminIdentifier = 'admin_sekolah';
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);

    $stmt = $db->prepare('SELECT id FROM users WHERE identifier = :identifier');
    $stmt->execute([':identifier' => $adminIdentifier]);

    if ($stmt->fetch()) {
        echo "Admin sudah ada.\n";
    } else {
        $db->prepare(
            "INSERT INTO users (role, identifier, nama, password_hash) VALUES ('admin', :identifier, 'Administrator', :password_hash)"
        )->execute([
            ':identifier' => $adminIdentifier,
            ':password_hash' => $adminPassword,
        ]);
        echo "Admin default berhasil dibuat.\n";
    }
} catch (Throwable $e) {
    echo "ERROR:" . $e->getMessage() . "\n";
}