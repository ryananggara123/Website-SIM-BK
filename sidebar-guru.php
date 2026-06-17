<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="w-72 bg-slate-900 text-white flex flex-col justify-between p-6 border-r border-slate-800 shrink-0 h-screen">
    <div>
        <div class="flex items-center gap-4 mb-10 px-2">
            <div class="w-10 h-10 rounded-lg bg-emerald-600 flex items-center justify-center font-bold text-white shadow-md">
                BK
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold mb-0.5">Portal Admin</p>
                <span class="text-sm font-bold tracking-tight text-slate-100">SIM-BK Guru</span>
            </div>
        </div>

        <nav class="space-y-1.5">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-lg font-semibold text-sm transition-all <?= ($current_page == 'dashboard.php') ? 'bg-slate-800 border-l-4 border-emerald-500 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white border-l-4 border-transparent' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            <a href="input-solusi.php" class="flex items-center gap-3 px-4 py-3 rounded-lg font-semibold text-sm transition-all <?= ($current_page == 'input-solusi.php') ? 'bg-slate-800 border-l-4 border-emerald-500 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white border-l-4 border-transparent' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Input Solusi
            </a>
            <a href="riwayat-sesi.php" class="flex items-center gap-3 px-4 py-3 rounded-lg font-semibold text-sm transition-all <?= ($current_page == 'riwayat-sesi.php') ? 'bg-slate-800 border-l-4 border-emerald-500 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white border-l-4 border-transparent' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Riwayat Sesi
            </a>
        </nav>
    </div>

    <div class="border-t border-slate-800 pt-4 flex items-center justify-between">
        <div>
            <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Terkoneksi Sebagai</p>
            <p class="text-sm font-semibold text-slate-200 mt-0.5">Ghea Chandra S.</p>
        </div>
        <a href="../index.php" class="text-slate-400 hover:text-rose-400 transition-colors p-2 rounded-md hover:bg-slate-800" title="Keluar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
        </a>
    </div>
</aside>