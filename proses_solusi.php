<?php
header('Content-Type: application/json');

require_once '../Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid.']);
    exit;
}

try {
    $database = new Database();
    $conn = $database->getConnection();
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    exit;
}

$id_pengajuan = $_POST['id_pengajuan'] ?? '';
$nis = $_POST['nis'] ?? '';
$nama_siswa = $_POST['nama_siswa'] ?? '';
$kategori = $_POST['kategori'] ?? '';
$solusi = $_POST['solusi'] ?? '';

// Karena kolom tindak_lanjut dihapus dari form, kita beri nilai default strip (-) 
// agar database tidak error karena kekurangan parameter.
$tindak_lanjut = '-'; 

if (empty($nis) || empty($nama_siswa) || empty($solusi) || empty($id_pengajuan)) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap atau catatan solusi kosong!']);
    exit;
}

try {
    $conn->beginTransaction();

    $query1 = "INSERT INTO rekam_bimbingan (id_pengajuan, nis, nama_siswa, kategori, solusi, tindak_lanjut)
               VALUES (:id_pengajuan, :nis, :nama_siswa, :kategori, :solusi, :tindak_lanjut)";
    $stmt1 = $conn->prepare($query1);
    $stmt1->bindParam(':id_pengajuan', $id_pengajuan);
    $stmt1->bindParam(':nis', $nis);
    $stmt1->bindParam(':nama_siswa', $nama_siswa);
    $stmt1->bindParam(':kategori', $kategori);
    $stmt1->bindParam(':solusi', $solusi);
    $stmt1->bindParam(':tindak_lanjut', $tindak_lanjut);
    $stmt1->execute();

    $query2 = "UPDATE pengajuan_konseling SET status = 'Selesai' WHERE id = :id_pengajuan";
    $stmt2 = $conn->prepare($query2);
    $stmt2->bindParam(':id_pengajuan', $id_pengajuan);
    $stmt2->execute();

    $conn->commit();

    echo json_encode(['status' => 'success', 'message' => 'Sesi konseling telah berhasil diselesaikan dan direkam.']);

} catch (PDOException $e) {
    $conn->rollBack();
    echo json_encode(['status' => 'error', 'message' => 'Error eksekusi database: ' . $e->getMessage()]);
}