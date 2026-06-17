<?php
session_start();
header('Content-Type: application/json');

require_once '../Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid.']);
    exit;
}

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'siswa') {
    echo json_encode(['status' => 'error', 'message' => 'Anda harus login sebagai siswa terlebih dahulu.']);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$tanggal_sesi = $_POST['tanggal_sesi'] ?? '';
$waktu_sesi = $_POST['waktu_sesi'] ?? '';
$kategori = $_POST['kategori'] ?? '';
$deskripsi = $_POST['deskripsi'] ?? '';

if (empty($tanggal_sesi) || empty($waktu_sesi) || empty($kategori) || empty($deskripsi)) {
    echo json_encode(['status' => 'error', 'message' => 'Semua kolom formulir wajib diisi!']);
    exit;
}

try {
    $stmt = $db->prepare(
        'SELECT u.identifier, u.nama, s.kelas FROM users u LEFT JOIN siswa s ON s.user_id = u.id WHERE u.id = :user_id'
    );
    $stmt->execute([':user_id' => $user_id]);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$userData) {
        echo json_encode(['status' => 'error', 'message' => 'Data siswa tidak ditemukan.']);
        exit;
    }

    $nis = $userData['identifier'];
    $nama_siswa = $userData['nama'];
    $kelas = $userData['kelas'] ?? '';

    $query = "INSERT INTO pengajuan_konseling (nis, nama_siswa, kelas, kategori, tanggal_sesi, waktu_sesi, deskripsi, status)
              VALUES (:nis, :nama_siswa, :kelas, :kategori, :tanggal_sesi, :waktu_sesi, :deskripsi, 'Menunggu')";

    $stmt = $db->prepare($query);
    $stmt->execute([
        ':nis' => $nis,
        ':nama_siswa' => $nama_siswa,
        ':kelas' => $kelas,
        ':kategori' => $kategori,
        ':tanggal_sesi' => $tanggal_sesi,
        ':waktu_sesi' => $waktu_sesi,
        ':deskripsi' => $deskripsi,
    ]);

    echo json_encode(['status' => 'success', 'message' => 'Pengajuan konseling berhasil dikirim ke Guru BK!']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error database: ' . $e->getMessage()]);
}
