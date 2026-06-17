<?php
require_once '../auth.php';
include '../components/header.php';
require_once '../Database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    $db = null;
}

// Inisialisasi variabel default jika data belum termuat
$nis_siswa = '-';
$nama_siswa = 'Siswa';
$kelas_siswa = '-';

$total_konseling = 0;
$status_terkini = "TIDAK ADA DATA";
$jadwal_terdekat = "-";
$waktu_terdekat = "-";
$riwayat_pengajuan = [];

if ($db && isset($_SESSION['user_id'])) {
    try {
        $user_id = (int)$_SESSION['user_id'];

        // 1. Ambil Profil Identitas Siswa dari Database (Tabel users & siswa)
        $stmt_user = $db->prepare('SELECT u.identifier, u.nama, s.kelas FROM users u LEFT JOIN siswa s ON s.user_id = u.id WHERE u.id = :user_id');
        $stmt_user->execute([':user_id' => $user_id]);
        $userData = $stmt_user->fetch(PDO::FETCH_ASSOC);

        if ($userData) {
            $nis_siswa = $userData['identifier'] ?? '-';
            $nama_siswa = $userData['nama'] ?? 'Siswa';
            $kelas_siswa = $userData['kelas'] ?? '-';
        }

        // 2. Ambil Total Sesi Konseling milik siswa yang bersangkutan
        $q_total = "SELECT COUNT(*) as total FROM pengajuan_konseling WHERE nis = :nis";
        $st_total = $db->prepare($q_total);
        $st_total->bindParam(':nis', $nis_siswa);
        $st_total->execute();
        $res_total = $st_total->fetch(PDO::FETCH_ASSOC);
        $total_konseling = $res_total['total'] ?? 0;

        // 3. Ambil Status Antrean Terkini (Pengajuan paling terakhir dimasukkan)
        $q_status = "SELECT status, tanggal_sesi, waktu_sesi FROM pengajuan_konseling WHERE nis = :nis ORDER BY created_at DESC LIMIT 1";
        $st_status = $db->prepare($q_status);
        $st_status->bindParam(':nis', $nis_siswa);
        $st_status->execute();
        $res_status = $st_status->fetch(PDO::FETCH_ASSOC);
        
        if ($res_status) {
            $status_terkini = strtoupper($res_status['status']);
            $jadwal_terdekat = date('d/m/Y', strtotime($res_status['tanggal_sesi']));
            $waktu_terdekat = date('H:i', strtotime($res_status['waktu_sesi'])) . " WIB";
        }

        // 4. Ambil Semua Riwayat Pengajuan Konseling Siswa untuk Tabel Riwayat
        $q_riwayat = "SELECT * FROM pengajuan_konseling WHERE nis = :nis ORDER BY created_at DESC";
        $st_riwayat = $db->prepare($q_riwayat);
        $st_riwayat->bindParam(':nis', $nis_siswa);
        $st_riwayat->execute();
        $riwayat_pengajuan = $st_riwayat->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        // Abaikan eror pemicu crash
    }
}
?>

<div class="flex h-screen w-screen bg-slate-50 overflow-hidden m-0 p-0">
    <?php include '../components/sidebar-siswa.php'; ?>

    <main class="flex-1 flex flex-col h-full w-full overflow-y-auto">
        
        <header class="w-full bg-white border-b border-slate-200 py-5 px-8 flex justify-between items-center shrink-0 sticky top-0 z-10">
            <div>
                <h1 id="pageTitle" class="text-xl font-bold text-slate-900 tracking-tight">Portal Layanan Siswa</h1>
                <p id="pageSubtitle" class="text-xs text-slate-500 mt-1 font-medium">NIS: <?= htmlspecialchars($nis_siswa); ?> | Kelas: <?= htmlspecialchars($kelas_siswa); ?></p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-slate-800 uppercase"><?= htmlspecialchars($nama_siswa); ?></p>
            </div>
        </header>

        <div id="section-dashboard" class="p-8 w-full space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Registrasi Sesi</p>
                    <p class="text-3xl font-bold text-slate-900 mt-2"><?= $total_konseling; ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm border-l-4 <?= ($status_terkini == 'MENUNGGU') ? 'border-l-amber-500' : (($status_terkini == 'SELESAI') ? 'border-l-emerald-500' : 'border-l-slate-300') ?>">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status Pemrosesan Terakhir</p>
                    <p class="text-lg font-bold mt-3 text-slate-900"><?= $status_terkini; ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Reservasi Terdekat</p>
                    <div class="mt-2">
                        <p class="text-sm font-bold text-slate-800">TGL: <span class="text-slate-600 font-medium"><?= $jadwal_terdekat; ?></span></p>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">JAM: <span class="text-slate-600 font-medium"><?= $waktu_terdekat; ?></span></p>
                    </div>
                </div>
            </div>

            <div class="w-full bg-slate-900 rounded-lg p-8 text-white flex flex-col md:flex-row justify-between items-start md:items-center gap-6 shadow-sm">
                <div class="space-y-2">
                    <h2 class="text-lg font-bold tracking-wide">Pengajuan Layanan Bimbingan Konseling</h2>
                    <p class="text-slate-400 text-sm max-w-2xl">Fasilitas pelaporan dan penjadwalan sesi konseling mandiri untuk memfasilitasi kebutuhan akademik, karir, maupun personal.</p>
                </div>
                <button type="button" onclick="showSection('pengajuan')" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-6 py-3 rounded text-xs uppercase tracking-wider transition-all shadow-md shrink-0">
                    Buat Pengajuan Baru
                </button>
            </div>
        </div>

        <div id="section-pengajuan" class="p-8 w-full flex-1 flex flex-col hidden">
            <div class="w-full bg-white rounded-lg border border-slate-200 shadow-sm flex-1 flex flex-col">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <h2 class="text-sm font-bold text-slate-800 tracking-wide uppercase">Formulir Pengajuan Sesi</h2>
                    <p class="text-xs text-slate-500 mt-1">Lengkapi data pengajuan layanan bimbingan konseling.</p>
                </div>
                
                <form id="formPengajuan" onsubmit="simpanPengajuan(event)" class="p-8 flex-1 flex flex-col space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 shrink-0">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-2">Estimasi Tanggal Sesi</label>
                            <input type="date" name="tanggal_sesi" required class="w-full p-3 rounded border border-slate-300 focus:border-slate-800 focus:ring-1 focus:ring-slate-800 outline-none transition-all text-slate-800 bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-2">Estimasi Waktu Sesi</label>
                            <input type="time" name="waktu_sesi" required class="w-full p-3 rounded border border-slate-300 focus:border-slate-800 focus:ring-1 focus:ring-slate-800 outline-none transition-all text-slate-800 bg-white text-sm">
                        </div>
                    </div>

                    <div class="shrink-0">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-2">Kategori Klasifikasi Masalah</label>
                        <select name="kategori" required class="w-full p-3 rounded border border-slate-300 focus:border-slate-800 focus:ring-1 focus:ring-slate-800 outline-none transition-all text-slate-800 bg-white text-sm">
                            <option value="" disabled selected>-- Pilih Kategori Utama --</option>
                            <option value="Pribadi">Pribadi / Internal</option>
                            <option value="Sosial">Sosial / Lingkungan</option>
                            <option value="Belajar">Akademik / Pembelajaran</option>
                            <option value="Karir">Perencanaan Karir / Lanjutan</option>
                        </select>
                    </div>

                    <div class="flex-1 flex flex-col">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-2">Uraian Ringkas Kendala</label>
                        <textarea name="deskripsi" required placeholder="Jabarkan poin-poin utama dari kendala yang dihadapi secara faktual..." class="w-full flex-1 p-4 rounded border border-slate-300 focus:border-slate-800 focus:ring-1 focus:ring-slate-800 outline-none transition-all text-slate-800 text-sm resize-none"></textarea>
                    </div>

                    <div class="pt-6 border-t border-slate-100 flex justify-end shrink-0">
                        <button type="submit" id="btnKirim" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-8 rounded text-xs uppercase tracking-wider transition-all shadow-md">
                            Transmisikan Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="section-riwayat" class="p-8 w-full hidden flex-1 flex flex-col">
            <div class="w-full bg-white rounded-lg border border-slate-200 shadow-sm flex-1 flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center shrink-0">
                    <h3 class="font-bold text-slate-800 text-sm tracking-wide uppercase">Basis Data Riwayat Pengajuan</h3>
                </div>
                
                <div class="w-full overflow-x-auto flex-1">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-white text-slate-500 border-b border-slate-200 sticky top-0 z-10">
                            <tr>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Tanggal & Waktu</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Kategori Masalah</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Deskripsi Laporan</th>
                                <th class="px-6 py-4 font-bold text-xs uppercase tracking-wider">Status Pemrosesan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php if (count($riwayat_pengajuan) > 0): ?>
                                <?php foreach ($riwayat_pengajuan as $row): ?>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 font-medium">
                                            <?= date('d/m/Y', strtotime($row['tanggal_sesi'])); ?>
                                            <span class="text-slate-400 ml-2 text-[11px]"><?= date('H:i', strtotime($row['waktu_sesi'])); ?> WIB</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-bold text-slate-600 text-xs uppercase tracking-wider">
                                                <?= htmlspecialchars($row['kategori']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 max-w-sm truncate" title="<?= htmlspecialchars($row['deskripsi']); ?>">
                                            <?= htmlspecialchars($row['deskripsi']); ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-bold text-xs uppercase tracking-wider <?= ($row['status'] == 'Menunggu') ? 'text-amber-600' : 'text-emerald-600' ?>">
                                                <?= htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-500 font-medium bg-slate-50/50">
                                        Sistem belum mencatat adanya riwayat pengajuan layanan atas identitas ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </main>
</div>

<script>
    function showSection(section) {
        document.getElementById('section-dashboard').classList.add('hidden');
        document.getElementById('section-pengajuan').classList.add('hidden');
        document.getElementById('section-riwayat').classList.add('hidden');
        
        document.getElementById('section-' + section).classList.remove('hidden');
        
        const navDashboard = document.getElementById('nav-dashboard');
        const navPengajuan = document.getElementById('nav-pengajuan');
        const navRiwayat = document.getElementById('nav-riwayat');
        
        const activeClass = "flex items-center gap-3 px-4 py-3 rounded-lg font-semibold text-sm transition-all bg-slate-800 border-l-4 border-indigo-500 text-white";
        const inactiveClass = "flex items-center gap-3 px-4 py-3 rounded-lg font-semibold text-sm transition-all text-slate-400 hover:bg-slate-800 hover:text-white border-l-4 border-transparent";
        
        if (navDashboard) navDashboard.className = (section === 'dashboard') ? activeClass : inactiveClass;
        if (navPengajuan) navPengajuan.className = (section === 'pengajuan') ? activeClass : inactiveClass;
        if (navRiwayat) navRiwayat.className = (section === 'riwayat') ? activeClass : inactiveClass;
    }

    function simpanPengajuan(e) {
        e.preventDefault();
        const btn = document.getElementById('btnKirim');
        const form = document.getElementById('formPengajuan');
        
        btn.innerHTML = "MEMPROSES DATA...";
        btn.classList.add('opacity-75');
        btn.disabled = true;
        
        const formData = new FormData(form);
        
        fetch('proses_pengajuan.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Sistem gagal merespons permintaan.');
            }
            return response.json();
        })
        .then(data => {
            btn.innerHTML = "TRANSMISIKAN PENGAJUAN";
            btn.classList.remove('opacity-75');
            btn.disabled = false;
            
            if (data.status === 'success') {
                form.reset();
                alert('STATUS BERHASIL: ' + data.message);
                window.location.reload(); 
            } else {
                alert('STATUS GAGAL: ' + data.message);
            }
        })
        .catch(error => {
            btn.innerHTML = "TRANSMISIKAN PENGAJUAN";
            btn.classList.remove('opacity-75');
            btn.disabled = false;
            console.error('Log Sistem:', error);
            alert('STATUS GAGAL: Terjadi galat jaringan pada sistem pusat.');
        });
    }
</script>

</body>
</html>