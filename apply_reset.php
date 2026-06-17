<?php
require_once 'Database.php';

$log = [];

try {
    $db = (new Database())->getConnection();

    $accounts = [
        ['role' => 'admin', 'password' => 'admin123'],
        ['role' => 'guru', 'password' => 'guru123'],
    ];

    foreach ($accounts as $account) {
        $hash = password_hash($account['password'], PASSWORD_DEFAULT);
        $stmt = $db->prepare(
            "UPDATE users SET password_hash = :hash WHERE role = :role"
        );
        $stmt->execute([
            ':hash' => $hash,
            ':role' => $account['role']
        ]);

        $count = $stmt->rowCount();
        $log[] = [
            'role' => $account['role'],
            'password' => $account['password'],
            'updated_rows' => $count,
            'status' => 'ok'
        ];
    }

    file_put_contents('reset_log.json', json_encode($log, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    echo json_encode($log, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    file_put_contents('reset_log.json', json_encode(['status' => 'error', 'message' => $e->getMessage()]));
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}