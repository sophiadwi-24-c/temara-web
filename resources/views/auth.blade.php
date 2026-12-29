<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk / Daftar — Temara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#DCEBFA] via-[#E6F0FA] to-[#CFE4FA] text-slate-900 flex items-center justify-center p-4 sm:p-6">

    <div class="max-w-5xl w-full bg-[#F5FAFF] rounded-3xl shadow-2xl shadow-blue-900/15 overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-blue-200">
        
        <!-- Panel Kiri: Branding Temara -->
        <div class="bg-gradient-to-br from-[#1E40AF] via-[#2563EB] to-[#0284C7] p-8 md:p-11 text-white flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3.5 mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-2xl shadow-sm">
                        💙
                    </div>
                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight text-white">Temara</h1>
                        <p class="text-sm font-bold text-sky-100">Teman Cerita Mahasiswa Indonesia</p>
                    </div>
                </div>

                <h2 class="text-2xl md:text-3xl font-extrabold leading-snug mb-4 text-white">
                    Ruang Aman untuk Cerita, Pulih, dan Bertumbuh.
                </h2>
                <p class="text-blue-50 text-base font-medium leading-relaxed mb-6">
                    Terhubung dengan Hermes AI 24/7, jadwalkan sesi curhat bersama konselor sebaya, catat perkembangan mood harianmu, dan latih ketenangan pikiranmu.
                </p>
            </div>

            <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-5 border border-white/25 text-sm space-y-1.5">
                <div class="font-extrabold text-white flex items-center gap-2">🔒 Privasi & Keamanan Terjaga</div>
                <p class="text-blue-50 font-medium leading-relaxed">Setiap sesi percakapan dan catatan mood harianmu bersifat rahasia dan hanya dapat diakses oleh akunmu sendiri.</p>
            </div>
        </div>

        <!-- Panel Kanan: Form Login & Register -->
        <div class="p-8 md:p-11 bg-[#F5FAFF] flex flex-col justify-center">
            <div class="mb-6">
                <h3 class="text-2xl font-extrabold text-slate-900" id="auth-title">Selamat Datang di Temara 👋</h3>
                <p class="text-sm font-semibold text-slate-600 mt-1" id="auth-subtitle">Silakan masuk atau daftar akun baru untuk melanjutkan.</p>
            </div>

            <!-- Tab Switcher -->
            <div class="flex bg-blue-100 p-1.5 rounded-2xl mb-6 border border-blue-200">
                <button type="button" onclick="switchAuthTab('login')" id="btn-tab-login"
                    class="w-1/2 py-3 text-sm font-extrabold rounded-xl bg-blue-600 text-white shadow-sm transition">
                    Masuk Akun
                </button>
                <button type="button" onclick="switchAuthTab('register')" id="btn-tab-register"
                    class="w-1/2 py-3 text-sm font-extrabold rounded-xl text-slate-700 hover:text-blue-800 transition">
                    Daftar Baru
                </button>
            </div>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-rose-100 border border-rose-300 text-rose-800 text-sm font-bold">
                    ⚠️ {{ $errors->first() }}
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form id="form-login" action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-extrabold text-slate-800 mb-2">Email Mahasiswa</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@kampus.ac.id"
                        class="w-full px-4 py-3.5 rounded-xl bg-white border border-blue-300 text-base font-semibold text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-extrabold text-slate-800 mb-2">Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full px-4 py-3.5 rounded-xl bg-white border border-blue-300 text-base font-semibold text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-base shadow-lg shadow-blue-600/25 transition">
                    Masuk ke Temara →
                </button>
            </form>

            <!-- FORM REGISTER -->
            <form id="form-register" action="{{ route('register.post') }}" method="POST" class="space-y-4 hidden">
                @csrf
                <div>
                    <label class="block text-sm font-extrabold text-slate-800 mb-1.5">Nama Panggilan / Samaran</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Sophia / Anonim"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-blue-300 text-base font-semibold text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-extrabold text-slate-800 mb-1.5">Email Mahasiswa</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@kampus.ac.id"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-blue-300 text-base font-semibold text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-extrabold text-slate-800 mb-1.5">Password (Min. 6 Karakter)</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-blue-300 text-base font-semibold text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-extrabold text-slate-800 mb-1.5">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-blue-300 text-base font-semibold text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-base shadow-lg shadow-blue-600/25 transition">
                    Buat Akun & Mulai →
                </button>
            </form>
        </div>
    </div>

    <script>
        function switchAuthTab(tab) {
            const loginForm = document.getElementById('form-login');
            const registerForm = document.getElementById('form-register');
            const btnLogin = document.getElementById('btn-tab-login');
            const btnRegister = document.getElementById('btn-tab-register');

            if (tab === 'login') {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
                btnLogin.className = "w-1/2 py-3 text-sm font-extrabold rounded-xl bg-blue-600 text-white shadow-sm transition";
                btnRegister.className = "w-1/2 py-3 text-sm font-extrabold rounded-xl text-slate-700 hover:text-blue-800 transition";
            } else {
                registerForm.classList.remove('hidden');
                loginForm.classList.add('hidden');
                btnRegister.className = "w-1/2 py-3 text-sm font-extrabold rounded-xl bg-blue-600 text-white shadow-sm transition";
                btnLogin.className = "w-1/2 py-3 text-sm font-extrabold rounded-xl text-slate-700 hover:text-blue-800 transition";
            }
        }
    </script>
</body>
</html>