<?php 
require_once '../auth.php';
include '../components/header.php'; 
require_once '../Database.php';

$id_pengajuan = $_GET['id'] ?? null;
$detail = null;

if ($id_pengajuan) {
    try {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT * FROM pengajuan_konseling WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id_pengajuan]);
        $detail = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {}
}
?>

<div class="flex h-screen w-screen bg-slate-50 overflow-hidden m-0 p-0">
    <?php include '../components/sidebar-guru.php'; ?>

    <main class="flex-1 flex flex-col h-full w-full overflow-y-auto">
        <header class="w-full bg-white border-b border-slate-200 py-5 px-8 flex justify-between items-center shrink-0 sticky top-0 z-10">
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Pencatatan Rekam Solusi</h1>
                <p class="text-xs text-slate-500 mt-1 font-medium">Input Dokumen Terapi & Tindak Lanjut</p>
            </div>
            <a href="dashboard.php" class="text-sm font-semibold text-slate-500 hover:text-slate-800 flex items-center gap-1 transition-colors">
                &larr; Kembali ke Antrean
            </a>
        </header>

        <div class="p-8 w-full flex-1 flex flex-col">
            <?php if ($detail): ?>
            <form id="formSolusi" onsubmit="simpanSolusi(event)" class="bg-white p-8 rounded-lg border border-slate-200 shadow-sm flex-1 flex flex-col space-y-7">
                <input type="hidden" name="id_pengajuan" value="<?= htmlspecialchars($detail['id']); ?>">
                <input type="hidden" name="nis" value="<?= htmlspecialchars($detail['nis']); ?>">
                <input type="hidden" name="nama_siswa" value="<?= htmlspecialchars($detail['nama_siswa']); ?>">
                <input type="hidden" name="kategori" value="<?= htmlspecialchars($detail['kategori']); ?>">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-6 border-b border-slate-100 shrink-0">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">NIS / Identitas</label>
                        <input type="text" value="<?= htmlspecialchars($detail['nis']); ?>" readonly class="w-full p-3 bg-slate-50 border border-slate-200 rounded text-slate-700 font-semibold outline-none text-sm cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Siswa</label>
                        <input type="text" value="<?= htmlspecialchars($detail['nama_siswa']); ?>" readonly class="w-full p-3 bg-slate-50 border border-slate-200 rounded text-slate-900 font-bold outline-none text-sm cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Kategori Masalah</label>
                        <input type="text" value="<?= htmlspecialchars($detail['kategori']); ?>" readonly class="w-full p-3 bg-slate-50 border border-slate-200 rounded text-slate-700 font-semibold outline-none text-sm cursor-not-allowed">
                    </div>
                </div>

                <div class="shrink-0 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r">
                    <p class="text-[10px] font-bold text-blue-800 uppercase tracking-wider mb-1">Deskripsi Keluhan Siswa:</p>
                    <p class="text-sm text-blue-900 font-medium italic">"<?= htmlspecialchars($detail['deskripsi']); ?>"</p>
                </div>

                <div class="flex-1 flex flex-col gap-6 mt-4">
                    <div class="flex-1 flex flex-col">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Solusi & Tindak Lanjut <span class="text-rose-500">*</span></label>
                        <!-- Textarea diperbesar untuk menampung kedua informasi -->
                        <textarea name="solusi" required placeholder="Tuliskan rangkuman sesi, poin penyelesaian, dan rencana kontrol berikutnya di sini..." class="w-full flex-1 min-h-[250px] p-4 border border-slate-300 rounded focus:border-slate-800 focus:ring-1 focus:ring-slate-800 outline-none transition-all text-slate-800 text-sm resize-none"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-slate-100 shrink-0 mt-auto">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="selesai" checked disabled class="w-4 h-4 text-slate-800 rounded border-slate-300">
                        <label for="selesai" class="text-sm font-medium text-slate-500">Status otomatis diubah ke "Selesai"</label>
                    </div>
                    
                    <button type="submit" id="btnSimpan" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-10 rounded text-xs uppercase tracking-wider transition-all shadow-md">
                        Simpan Dokumen
                    </button>
                </div>
            </form>
            <?php else: ?>
                <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-12 text-center text-slate-500">
                    <p class="font-bold text-lg text-slate-700">Data Tidak Ditemukan</p>
                    <p class="mt-2 text-sm">Pastikan Anda memilih pengajuan dari menu Dashboard antrean.</p>
                    <a href="dashboard.php" class="inline-block mt-4 text-blue-600 font-bold hover:underline">Kembali ke Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<script>
    function simpanSolusi(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSimpan');
        const form = document.getElementById('formSolusi');
        
        btn.innerHTML = "MENYIMPAN DATA...";
        btn.classList.add('opacity-75');
        btn.disabled = true;
        
        const formData = new FormData(form);
        
        fetch('proses_solusi.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            btn.innerHTML = "SIMPAN DOKUMEN";
            btn.classList.remove('opacity-75');
            btn.disabled = false;
            
            if (data.status === 'success') {
                form.reset();
                alert('STATUS BERHASIL: ' + data.message);
                window.location.href = 'dashboard.php';
            } else {
                alert('STATUS GAGAL: ' + data.message);
            }
        })
        .catch(error => {
            btn.innerHTML = "SIMPAN DOKUMEN";
            btn.classList.remove('opacity-75');
            btn.disabled = false;
            console.error('Error:', error);
            alert('STATUS GAGAL: Terjadi galat jaringan pada sistem.');
        });
    }
</script>

</body>
</html>