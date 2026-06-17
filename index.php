<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal SIM-BK Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> 
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; } 
    </style>
</head>
<body class="bg-slate-50 h-screen w-screen overflow-hidden">

    <div class="flex h-full w-full overflow-hidden">
        
        <div class="hidden lg:flex lg:w-1/2 bg-[#0f172a] relative flex-col justify-center items-start p-10 lg:p-16 h-full overflow-hidden">
            <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-indigo-600 rounded-full mix-blend-screen filter blur-[100px] opacity-40 pointer-events-none"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-blue-500 rounded-full mix-blend-screen filter blur-[100px] opacity-30 pointer-events-none"></div>
            
            <div class="relative z-10 w-full max-w-lg">
                <div class="inline-flex items-center gap-4 mb-8 bg-slate-800/50 p-3 rounded-2xl border border-slate-700 shadow-xl">
                    <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shrink-0 overflow-hidden border-2 border-slate-300 relative">
                        <img src="assets/logo-simbk.png" alt="Logo SIM-BK" class="absolute inset-0 w-full h-full object-cover scale-[1.1]">
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white tracking-wider">SIM-BK</h1>
                    </div>
                </div>

                <h1 class="text-3xl lg:text-4xl font-bold text-white mb-6 leading-tight">
                    Portal Bimbingan<br><span class="text-indigo-400">Konseling Terpadu</span>
                </h1>
                <p class="text-slate-300 text-sm leading-relaxed mb-8">
                    Sistem Informasi Manajemen Bimbingan Konseling modern yang mendampingi Anda dalam setiap langkah perjalanan akademik dan personal.
                </p>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3 text-slate-300 text-sm">
                        <div class="w-7 h-7 rounded-full bg-indigo-600/20 flex items-center justify-center text-indigo-400 text-xs border border-indigo-500/30 shrink-0">✓</div>
                        <span>Konsultasi Akademik & Karir Profesional</span>
                    </div>
                    <div class="flex items-center gap-3 text-slate-300 text-sm">
                        <div class="w-7 h-7 rounded-full bg-indigo-600/20 flex items-center justify-center text-indigo-400 text-xs border border-indigo-500/30 shrink-0">✓</div>
                        <span>Keamanan Data & Privasi Terjamin</span>
                    </div>
                    <div class="flex items-center gap-3 text-slate-300 text-sm">
                        <div class="w-7 h-7 rounded-full bg-indigo-600/20 flex items-center justify-center text-indigo-400 text-xs border border-indigo-500/30 shrink-0">✓</div>
                        <span>Akses 24/7 dari Mana Saja</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex flex-col items-center justify-center bg-white relative py-2 px-6 h-full overflow-hidden">
            
            <div id="alertSuccess" class="hidden absolute top-4 w-full max-w-sm px-4 z-50">
                <div class="p-2 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium rounded-xl flex items-center justify-center gap-2 shadow-md">
                    <span class="text-sm">🎉</span> Pendaftaran berhasil! Silakan masuk.
                </div>
            </div>

            <div class="w-full max-w-sm flex flex-col justify-center h-full max-h-screen py-2">
                
                <div class="mb-4 flex flex-col items-center justify-center z-20 shrink-0">
                    <div class="w-16 h-16 bg-white border border-slate-200 shadow-sm rounded-full flex items-center justify-center mb-2 overflow-hidden ring-4 ring-slate-50 relative">
                         <img src="assets/logo-simbk.png" alt="Logo" class="absolute inset-0 w-full h-full object-cover scale-[1.1]">
                    </div>
                    <h2 class="text-lg font-bold text-slate-900 leading-tight">SIM-BK</h2>
                    <p class="text-[9px] text-slate-500 text-center uppercase tracking-widest mt-0.5">Sistem Informasi Manajemen<br>Bimbingan Konseling</p>
                </div>

                <div id="formLogin" class="w-full animate-fade-in block">
                    <div class="mb-3 text-center">
                        <h3 class="text-base font-bold text-slate-900">Masuk ke Akun</h3>
                    </div>

                    <form id="loginForm" onsubmit="handleLogin(event)" class="space-y-3">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-700 mb-1 uppercase tracking-wider">Masuk Sebagai</label>
                            <select id="roleSelection" name="role" onchange="sesuaikanInput()" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-100 outline-none text-xs text-slate-900 bg-slate-50 focus:bg-white transition-all cursor-pointer">
                                <option value="siswa">Siswa</option>
                                <option value="guru">Guru BK</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        <div>
                            <label id="labelIdentitas" class="block text-[10px] font-bold text-slate-700 mb-1 uppercase tracking-wider">NIS</label>
                            <input type="text" id="inputIdentitas" name="identifier" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-100 outline-none text-xs text-slate-700 bg-slate-50 focus:bg-white transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-700 mb-1 uppercase tracking-wider">Password</label>
                            <input type="password" id="passwordLogin" name="password" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-100 outline-none text-xs text-slate-700 bg-slate-50 focus:bg-white transition-all">
                        </div>
                        <div class="pt-2">
                            <button type="submit" id="btnLoginSubmit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-lg shadow-sm shadow-indigo-200 transition-all text-xs uppercase tracking-wide">
                                Masuk
                            </button>
                        </div>
                    </form>

                    <div class="mt-4 text-center">
                        <p class="text-[11px] text-slate-600">
                            Belum punya akun? <button onclick="toggleView('register')" type="button" class="text-indigo-600 font-bold hover:text-indigo-800 hover:underline cursor-pointer transition-colors">Daftar Sekarang</button>
                        </p>
                    </div>
                </div>

                <div id="formRegister" class="w-full animate-fade-in hidden">
                    <div class="mb-3 text-center">
                        <h3 class="text-base font-bold text-slate-900">Daftar Akun</h3>
                        <p class="text-slate-500 text-[10px] mt-0.5">Isi data di bawah ini dengan lengkap</p>
                    </div>

                    <form id="registerForm" onsubmit="handleRegister(event)" class="space-y-2.5">
                        <div>
                            <label class="block text-[9px] font-bold text-slate-700 mb-1 uppercase tracking-wider">NIS</label>
                            <input name="identifier" type="text" required placeholder="Contoh: 2413025074" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-100 outline-none text-xs bg-slate-50 focus:bg-white transition-all">
                        </div>
                        <div>
                            <label class="block text-[9px] font-bold text-slate-700 mb-1 uppercase tracking-wider">Nama Lengkap</label>
                            <input name="nama" type="text" required placeholder="Masukkan nama..." class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-100 outline-none text-xs bg-slate-50 focus:bg-white transition-all">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[9px] font-bold text-slate-700 mb-1 uppercase tracking-wider">Kelas</label>
                                <input name="kelas" type="text" required placeholder="Contoh: XII IPA 1" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-100 outline-none text-xs bg-slate-50 focus:bg-white transition-all">
                            </div>
                            <div>
                                <label class="block text-[9px] font-bold text-slate-700 mb-1 uppercase tracking-wider">JK</label>
                                <select name="jk" required class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-100 outline-none text-xs bg-slate-50 focus:bg-white transition-all">
                                    <option value="">Pilih...</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[9px] font-bold text-slate-700 mb-1 uppercase tracking-wider">Password</label>
                            <input name="password" type="password" required placeholder="Minimal 6 karakter..." class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-100 outline-none text-xs bg-slate-50 focus:bg-white transition-all">
                        </div>
                        <div class="pt-1.5">
                            <button type="submit" id="btnRegisterSubmit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm shadow-indigo-200 transition-all text-[11px] uppercase tracking-wide">
                                Daftar Akun
                            </button>
                        </div>
                    </form>

                    <div class="mt-3 text-center">
                        <p class="text-[11px] text-slate-600">
                            Sudah punya akun? <button onclick="toggleView('login')" type="button" class="text-indigo-600 font-bold hover:text-indigo-800 hover:underline cursor-pointer transition-colors">Masuk di sini</button>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function toggleView(target) {
            const formLogin = document.getElementById('formLogin');
            const formRegister = document.getElementById('formRegister');
            
            if(target === 'register') {
                formLogin.classList.add('hidden');
                formLogin.classList.remove('block');
                formRegister.classList.remove('hidden');
                formRegister.classList.add('block');
            } else {
                formRegister.classList.add('hidden');
                formRegister.classList.remove('block');
                formLogin.classList.remove('hidden');
                formLogin.classList.add('block');
            }
        }

        function sesuaikanInput() {
            const role = document.getElementById('roleSelection').value;
            const label = document.getElementById('labelIdentitas');
            const input = document.getElementById('inputIdentitas');

            if (role === 'siswa') {
                label.innerText = "NIS";
                input.placeholder = "Masukkan NIS Anda...";
                input.value = "2413025074";
            } else if (role === 'guru') {
                label.innerText = "NIP";
                input.placeholder = "Masukkan NIP Anda...";
                input.value = "19850101201001";
            } else if (role === 'admin') {
                label.innerText = "Username";
                input.placeholder = "Masukkan Username...";
                input.value = "admin_sekolah";
            }
        }
        window.onload = sesuaikanInput;

        function handleRegister(event) {
            event.preventDefault();
            const btn = document.getElementById('btnRegisterSubmit');
            const form = document.getElementById('registerForm');
            const alertBox = document.getElementById('alertSuccess');
            const formData = new FormData(form);

            btn.innerHTML = "Memproses...";
            btn.classList.add('opacity-75');
            btn.disabled = true;

            fetch('register.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    toggleView('login');
                    alertBox.classList.remove('hidden');
                    setTimeout(() => alertBox.classList.add('hidden'), 3000);
                } else {
                    alert(data.message || 'Pendaftaran gagal');
                }
            })
            .catch(() => {
                alert('Terjadi kesalahan saat mendaftar.');
            })
            .finally(() => {
                btn.innerHTML = "Daftar Akun";
                btn.classList.remove('opacity-75');
                btn.disabled = false;
            });
        }

        function handleLogin(event) {
            event.preventDefault();
            const form = document.getElementById('loginForm');
            const btn = document.getElementById('btnLoginSubmit');
            const formData = new FormData(form);

            btn.innerHTML = "Memeriksa...";
            btn.classList.add('opacity-75');
            btn.disabled = true;

            fetch('login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    if (data.role === 'siswa') window.location.href = 'siswa/dashboard.php';
                    else if (data.role === 'guru') window.location.href = 'guru/dashboard.php';
                    else if (data.role === 'admin') window.location.href = 'admin/dashboard.php';
                } else {
                    alert(data.message || 'Login gagal');
                }
            })
            .catch(() => {
                alert('Terjadi kesalahan saat login.');
            })
            .finally(() => {
                btn.innerHTML = "Masuk";
                btn.classList.remove('opacity-75');
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>