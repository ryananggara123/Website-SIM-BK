<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="w-72 bg-slate-900 text-white flex flex-col justify-between p-6 border-r border-slate-800 shrink-0 h-screen">
    <div>
        <div class="flex items-center gap-4 mb-10 px-2">
            <div class="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white shadow-md">
                AD
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold mb-0.5">Sistem Pusat</p>
                <span class="text-sm font-bold tracking-tight text-slate-100">SIM-BK Admin</span>
            </div>
        </div>

        <nav class="space-y-1.5">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-lg font-semibold text-sm transition-all <?= ($current_page == 'dashboard.php') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white border-l-4 border-transparent' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            <a href="kelola-user.php" class="flex items-center gap-3 px-4 py-3 rounded-lg font-semibold text-sm transition-all <?= ($current_page == 'kelola-user.php') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white border-l-4 border-transparent' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Kelola User
            </a>
            <a href="laporan.php" class="flex items-center gap-3 px-4 py-3 rounded-lg font-semibold text-sm transition-all <?= ($current_page == 'laporan.php') ? 'bg-slate-800 border-l-4 border-blue-500 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white border-l-4 border-transparent' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Rekap Laporan
            </a>
        </nav>
    </div>

    <div class="border-t border-slate-800 pt-4 flex items-center justify-between">
        <div>
            <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Hak Akses</p>
            <p class="text-sm font-semibold text-slate-200 mt-0.5">Administrator</p>
        </div>
        <a href="../index.php" class="text-slate-400 hover:text-rose-400 transition-colors p-2 rounded-md hover:bg-slate-800" title="Keluar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
        </a>
    </div>
</aside>