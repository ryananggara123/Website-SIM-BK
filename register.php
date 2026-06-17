<?php
header('Content-Type: application/json');
require_once 'Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Metode tidak valid']);
    exit;
}

$role = $_POST['role'] ?? 'siswa';
$identifier = trim($_POST['identifier'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$password = $_POST['password'] ?? '';
$kelas = trim($_POST['kelas'] ?? '');
$jk = $_POST['jk'] ?? '';

if (!in_array($role, ['siswa', 'guru', 'admin'], true)) {
    echo json_encode(['status' => 'error', 'message' => 'Role tidak valid']);
    exit;
}

if ($identifier === '' || $nama === '' || strlen($password) < 6) {
    echo json_encode(['status' => 'error', 'message' => 'Data pendaftaran belum lengkap atau password kurang dari 6 karakter']);
    exit;
}

if ($role === 'siswa' && ($kelas === '' || !in_array($jk, ['L', 'P'], true))) {
    echo json_encode(['status' => 'error', 'message' => 'Data siswa belum lengkap']);
    exit;
}

try {
    $db = (new Database())->getConnection();

    $check = $db->prepare('SELECT id FROM users WHERE identifier = :identifier');
    $check->execute([':identifier' => $identifier]);
    if ($check->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'Identitas sudah terdaftar']);
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $db->beginTransaction();
    $stmt = $db->prepare('INSERT INTO users (role, identifier, nama, password_hash) VALUES (:role, :identifier, :nama, :password_hash)');
    $stmt->execute([
        ':role' => $role,
        ':identifier' => $identifier,
        ':nama' => $nama,
        ':password_hash' => $password_hash,
    ]);
    $user_id = (int)$db->lastInsertId();

    if ($role === 'siswa') {
        $stmt2 = $db->prepare('INSERT INTO siswa (nis, user_id, kelas, jk) VALUES (:nis, :user_id, :kelas, :jk)');
        $stmt2->execute([
            ':nis' => $identifier,
            ':user_id' => $user_id,
            ':kelas' => $kelas,
            ':jk' => $jk,
        ]);
    }

    $db->commit();
    echo json_encode(['status' => 'success', 'message' => 'Pendaftaran berhasil']);
} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data pendaftaran']);
}
