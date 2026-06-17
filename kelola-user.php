<?php
require_once '../auth.php';
include '../components/header.php';
require_once '../Database.php';

$users = [];
$stats = ['siswa' => 0, 'guru' => 0, 'admin' => 0];

try {
    $db = (new Database())->getConnection();
    if ($db) {
        $stmt = $db->query("SELECT * FROM users ORDER BY role ASC, nama ASC");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($users as $u) {
            $role = strtolower($u['role'] ?? '');
            if (isset($stats[$role])) {
                $stats[$role]++;
            }
        }
    }
} catch (Exception $e) {}
?>

<div class="flex h-screen w-screen bg-slate-50 overflow-hidden m-0 p-0">
    <?php include '../components/sidebar-admin.php'; ?>

    <main class="flex-1 flex flex-col h-full w-full overflow-y-auto">
        <header class="w-full bg-white border-b border-slate-200 py-5 px-8 flex justify-between items-center shrink-0 sticky top-0 z-10">
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Pengguna</h1>
                <p class="text-xs text-slate-500 mt-1 font-medium">Daftar akun dan peran yang memiliki akses ke sistem</p>
            </div>
            <div class="w-10 h-10 rounded bg-slate-100 flex items-center justify-center font-bold text-slate-700 border border-slate-200">A</div>
        </header>

        <div class="p-8 w-full space-y-6">
            <!-- Box Informasi -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Akun Siswa</p>
                    <p class="text-2xl font-bold text-slate-900 mt-2"><?= $stats['siswa']; ?></p>
                </div>
                <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Akun Guru BK</p>
                    <p class="text-2xl font-bold text-slate-900 mt-2"><?= $stats['guru']; ?></p>
                </div>
                <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Administrator</p>
                    <p class="text-2xl font-bold text-slate-900 mt-2"><?= $stats['admin']; ?></p>
                </div>
            </div>

            <!-- Tabel Basis Data Dinamis -->
            <section class="w-full bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800 text-sm tracking-wide uppercase">Daftar Basis Data Akun</h3>
                    <button class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded transition-all shadow-sm">
                        + Tambah User
                    </button>
                </div>
                
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-white text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Nama & Identitas</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Peran Akses</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider text-right">Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php if (count($users) > 0): ?>
                                <?php foreach ($users as $row): ?>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-900"><?= htmlspecialchars($row['nama']); ?></p>
                                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">ID: <?= htmlspecialchars($row['identifier'] ?? '-'); ?></p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php 
                                                $roleBg = 'bg-slate-100 text-slate-700 border-slate-200';
                                                if(strtolower($row['role']) == 'admin') $roleBg = 'bg-blue-100 text-blue-700 border-blue-200';
                                                if(strtolower($row['role']) == 'guru') $roleBg = 'bg-purple-100 text-purple-700 border-purple-200';
                                            ?>
                                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded border <?= $roleBg; ?>">
                                                <?= htmlspecialchars($row['role']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-4">
                                            <button class="text-[11px] font-bold text-blue-600 hover:text-blue-800 uppercase tracking-wider transition-colors">Edit</button>
                                            <button class="text-[11px] font-bold text-rose-600 hover:text-rose-800 uppercase tracking-wider transition-colors">Hapus</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="px-6 py-8 text-center text-slate-500">Belum ada data pengguna.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>