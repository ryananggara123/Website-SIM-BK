<?php
require_once 'Database.php';

try {
    $db = (new Database())->getConnection();

    $accounts = [
        ['role' => 'admin', 'identifier' => 'admin_sekolah', 'password' => 'admin123'],
        ['role' => 'guru', 'identifier' => '19850101201001', 'password' => 'guru123'],
    ];

    foreach ($accounts as $account) {
        $hash = password_hash($account['password'], PASSWORD_DEFAULT);
        $stmt = $db->prepare('UPDATE users SET password_hash = :hash WHERE role = :role AND identifier = :identifier');
        $stmt->execute([
            ':hash' => $hash,
            ':role' => $account['role'],
            ':identifier' => $account['identifier'],
        ]);
        echo 'RESET_OK ' . $account['role'] . ' ' . $account['identifier'] . ' => ' . $account['password'] . PHP_EOL;
    }
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}