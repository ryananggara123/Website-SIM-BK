<?php 
require_once '../auth.php';
include '../components/header.php'; 
require_once '../Database.php';

try {
    $db = (new Database())->getConnection();
    // JOIN data pengajuan dengan tabel rekam_bimbingan untuk mengambil 'solusi'
    $query = "SELECT p.*, r.solusi 
              FROM pengajuan_konseling p 
              LEFT JOIN rekam_bimbingan r ON p.id = r.id_pengajuan 
              WHERE p.status = 'Selesai' 
              ORDER BY p.tanggal_sesi DESC, p.waktu_sesi DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $riwayat_sesi = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $riwayat_sesi = [];
}
?>

<div class="flex h-screen w-screen bg-slate-50 overflow-hidden m-0 p-0">
    <?php include '../components/sidebar-guru.php'; ?>

    <main class="flex-1 flex flex-col h-full w-full overflow-y-auto">
        <header class="w-full bg-white border-b border-slate-200 py-5 px-8 flex justify-between items-center shrink-0 sticky top-0 z-10">
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Riwayat Sesi BK</h1>
                <p class="text-xs text-slate-500 mt-1 font-medium">Daftar rekapan sesi yang telah selesai ditangani beserta hasilnya</p>
            </div>
            <div class="w-10 h-10 rounded bg-slate-100 flex items-center justify-center font-bold text-slate-700 border border-slate-200">G</div>
        </header>

        <div class="p-8 w-full flex-1 flex flex-col">
            <div class="w-full bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden flex-1 flex flex-col">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center shrink-0">
                    <h3 class="font-bold text-slate-800 text-sm tracking-wide uppercase">REKAMAN RIWAYAT (<?= count($riwayat_sesi); ?> Sesi)</h3>
                </div>

                <div class="w-full overflow-x-auto flex-1">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-white text-slate-500 border-b border-slate-200 sticky top-0 z-10">
                            <tr>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Identitas Siswa</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Waktu Selesai</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider w-1/3">Hasil / Solusi Diberikan</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php if (count($riwayat_sesi) > 0): ?>
                                <?php foreach ($riwayat_sesi as $row): ?>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-900"><?= htmlspecialchars($row['nama_siswa']); ?></p>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="text-[10px] text-slate-500">NIS: <?= htmlspecialchars($row['nis']); ?></span>
                                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[9px] font-bold uppercase border border-slate-200">
                                                    <?= htmlspecialchars($row['kategori']); ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-medium text-slate-900">
                                            <p class="text-sm"><?= date('d/m/Y', strtotime($row['tanggal_sesi'])); ?></p>
                                            <p class="text-[11px] text-slate-500 mt-0.5">Jam <?= date('H:i', strtotime($row['waktu_sesi'])); ?> WIB</p>
                                        </td>
                                        <td class="px-6 py-4 max-w-sm">
                                            <p class="text-sm text-slate-600 truncate" title="<?= htmlspecialchars($row['solusi'] ?? 'Tidak ada catatan solusi.'); ?>">
                                                <?= htmlspecialchars($row['solusi'] ?? '-'); ?>
                                            </p>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 rounded border border-emerald-200">
                                                <?= htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan=\"4\" class=\"px-6 py-12 text-center text-slate-500 font-medium bg-slate-50/50\">\r\n                                        Data riwayat sesi masih kosong.\r\n                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>