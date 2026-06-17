<?php
session_start();
header('Content-Type: application/json');

require_once 'Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Metode tidak valid']);
    exit;
}

$role = strtolower(trim($_POST['role'] ?? ''));
$identifier = trim($_POST['identifier'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!in_array($role, ['siswa', 'guru', 'admin'], true) || $identifier === '' || $password === '') {
    echo json_encode(['status' => 'error', 'message' => 'Data login tidak lengkap']);
    exit;
}

try {
    $db = (new Database())->getConnection();

    $stmt = $db->prepare(
        "SELECT id, role, identifier, nama, password_hash FROM users WHERE role = :role AND identifier = :identifier"
    );
    $stmt->execute([
        ':role' => $role,
        ':identifier' => $identifier,
    ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $stmt = $db->prepare(
            "SELECT id, role, identifier, nama, password_hash FROM users WHERE identifier = :identifier"
        );
        $stmt->execute([
            ':identifier' => $identifier,
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $passwordOk = false;
    if ($user) {
        if (password_verify($password, $user['password_hash'])) {
            $passwordOk = true;
        } elseif ($user['password_hash'] === $password) {
            $passwordOk = true;
        }
    }

    if (!$user || !$passwordOk) {
        echo json_encode(['status' => 'error', 'message' => 'Identitas atau password salah']);
        exit;
    }

    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['identifier'] = $user['identifier'];
    $_SESSION['nama'] = $user['nama'];

    echo json_encode([
        'status' => 'success',
        'role' => $user['role'],
        'message' => 'Login berhasil'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
    ]);
}
