<?php
require_once '../auth.php';
include '../components/header.php';
require_once '../Database.php';

$report_rows = [];
try {
    $db = (new Database())->getConnection();
    if ($db) {
        // Melakukan JOIN untuk mengambil Solusi
        $stmt = $db->query("SELECT p.*, r.solusi 
                            FROM pengajuan_konseling p 
                            LEFT JOIN rekam_bimbingan r ON p.id = r.id_pengajuan 
                            ORDER BY p.tanggal_sesi DESC, p.waktu_sesi DESC");
        $report_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {}
?>

<div class="flex h-screen w-screen bg-slate-50 overflow-hidden m-0 p-0 print:bg-white print:h-auto print:overflow-visible">
    <div class="print:hidden">
        <?php include '../components/sidebar-admin.php'; ?>
    </div>

    <main class="flex-1 flex flex-col h-full w-full overflow-y-auto print:overflow-visible">
        <header class="w-full bg-white border-b border-slate-200 py-5 px-8 flex justify-between items-center shrink-0 sticky top-0 z-10 print:hidden">
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Rekapitulasi Laporan</h1>
                <p class="text-xs text-slate-500 mt-1 font-medium">Monitoring data historis pengajuan dan sesi konseling lengkap dengan hasil</p>
            </div>
            <button onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-6 rounded text-xs uppercase tracking-wider transition-all shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Dokumen
            </button>
        </header>

        <div class="p-8 w-full flex-1 print:p-0">
            <div class="hidden print:block text-center mb-8 pb-4 border-b-2 border-slate-900">
                <h2 class="text-2xl font-bold uppercase text-black">Laporan Sesi Bimbingan Konseling</h2>
                <p class="text-sm mt-1 text-black">SIM-BK Sekolah Menengah Atas - Rekapan Sistem</p>
            </div>

            <div class="w-full bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden print:shadow-none print:border-none print:rounded-none">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center print:hidden">
                    <h3 class="font-bold text-slate-800 text-sm tracking-wide uppercase">TABEL DATA AUDIT (<?= count($report_rows) ?> RECORD)</h3>
                </div>
                
                <div class="w-full overflow-x-auto print:overflow-visible">
                    <table class="w-full text-left text-sm whitespace-nowrap print:whitespace-normal">
                        <thead class="bg-white text-slate-500 border-b border-slate-200 print:text-black print:border-b-2 print:border-black">
                            <tr>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider print:px-2">Waktu Sesi</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider print:px-2">Nama & Identitas</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider print:px-2">Kategori</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider print:px-2">Ringkasan Hasil / Solusi</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider print:px-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 print:text-black print:divide-slate-300">
                            <?php if (count($report_rows) > 0): ?>
                                <?php foreach ($report_rows as $row): ?>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 font-medium print:px-2">
                                            <?= date('d/m/Y', strtotime($row['tanggal_sesi'])); ?>
                                            <span class="text-slate-400 block text-[10px] print:inline print:ml-1"><?= date('H:i', strtotime($row['waktu_sesi'])); ?> WIB</span>
                                        </td>
                                        <td class="px-6 py-4 print:px-2">
                                            <p class="font-bold text-slate-900"><?= htmlspecialchars($row['nama_siswa']); ?></p>
                                            <p class="text-[11px] text-slate-500">NIS. <?= htmlspecialchars($row['nis']); ?></p>
                                        </td>
                                        <td class="px-6 py-4 print:px-2 uppercase text-[10px] tracking-wider font-bold text-slate-500">
                                            <?= htmlspecialchars($row['kategori']); ?>
                                        </td>
                                        <td class="px-6 py-4 max-w-xs print:max-w-none print:px-2">
                                            <?php if ($row['status'] == 'Selesai'): ?>
                                                <p class="text-sm text-slate-600 truncate print:whitespace-normal" title="<?= htmlspecialchars($row['solusi']); ?>">
                                                    <?= htmlspecialchars($row['solusi'] ?? 'Tidak ada catatan.'); ?>
                                                </p>
                                            <?php else: ?>
                                                <p class="text-sm text-slate-400 italic print:whitespace-normal">- Sesi Belum Dieksekusi -</p>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 font-bold print:px-2 <?= ($row['status'] == 'Menunggu') ? 'text-amber-600' : 'text-emerald-600' ?>">
                                            <?= htmlspecialchars($row['status']); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500 print:text-black">Belum ada data pengajuan dalam sistem.</td></tr>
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