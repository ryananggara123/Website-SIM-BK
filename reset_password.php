<?php
require_once 'Database.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $role = strtolower(trim($_POST['role'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if ($identifier === '' || $role === '' || $password === '') {
        $message = 'Semua field wajib diisi.';
        $messageType = 'error';
    } else {
        try {
            $db = (new Database())->getConnection();
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $db->prepare(
                'SELECT id, role, identifier, nama FROM users WHERE identifier = :identifier'
            );
            $stmt->execute([
                ':identifier' => $identifier,
            ]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                $message = 'Akun tidak ditemukan. Periksa kembali identifier.';
                $messageType = 'error';
            } else {
                $stmt = $db->prepare(
                    'UPDATE users SET password_hash = :password_hash, role = :role WHERE identifier = :identifier'
                );
                $stmt->execute([
                    ':password_hash' => $hash,
                    ':role' => $role,
                    ':identifier' => $identifier,
                ]);

                $message = "Password berhasil diubah untuk akun {$role} ({$identifier}).";
                $messageType = 'success';
            }
        } catch (Throwable $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h1 class="text-xl font-bold text-slate-900 mb-1">Reset Password Akun</h1>
        <p class="text-sm text-slate-500 mb-4">Pilih akun lalu isi password baru.</p>

        <?php if ($message !== ''): ?>
            <div class="mb-4 rounded-xl px-3 py-2 text-sm <?= $messageType === 'success' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Role</label>
                <select name="role" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    <option value="admin">Administrator</option>
                    <option value="guru">Guru BK</option>
                    <option value="siswa">Siswa</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Identifier</label>
                <input type="text" name="identifier" placeholder="Contoh: admin_sekolah atau NIP" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru</label>
                <input type="text" name="password" placeholder="Password yang ingin dipakai" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" required>
            </div>
            <button type="submit" class="w-full rounded-xl bg-indigo-600 text-white font-semibold py-2.5 text-sm">
                Simpan Password Baru
            </button>
        </form>
    </div>
</body>
</html>mas