<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Temara — Teman Cerita Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .breathing-orb { transition: all 4s cubic-bezier(0.4, 0, 0.2, 1); }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade { animation: fadeIn 0.25s ease-out forwards; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: #93c5fd; border-radius: 9999px; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#E6F0FA] via-[#EDF5FC] to-[#DCEBFA] text-slate-900">

    <!-- ========================================== -->
    <!-- TOP NAVBAR (MENU DI ATAS)                  -->
    <!-- ========================================== -->
    <header class="bg-[#F5FAFF]/95 backdrop-blur-md border-b border-blue-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
            
            <!-- Brand Logo Temara -->
            <div class="flex items-center gap-3 shrink-0">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-700 to-sky-500 flex items-center justify-center text-white text-2xl shadow-md">
                    💙
                </div>
                <div>
                    <h1 class="font-extrabold text-slate-900 text-lg leading-tight">Temara</h1>
                    <p class="text-xs font-bold text-blue-700">Teman Cerita Mahasiswa 24/7</p>
                </div>
            </div>

            <!-- Menu Navigasi Atas (Desktop) -->
            <nav class="hidden lg:flex items-center gap-2 bg-blue-100/80 p-1.5 rounded-2xl border border-blue-200">
                <button onclick="openMenu('home')" id="nav-home" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-bold bg-blue-600 text-white shadow-sm transition-all">
                    🏠 Menu Utama
                </button>
                <button onclick="openMenu('chatbot')" id="nav-chatbot" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all">
                    🤖 Chatbot AI
                </button>
                <button onclick="openMenu('booking')" id="nav-booking" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all">
                    👥 Booking Curhat
                </button>
                <button onclick="openMenu('jadwal')" id="nav-jadwal" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all">
                    📅 Jadwal ({{ $bookings->count() }})
                </button>
                <button onclick="openMenu('mood')" id="nav-mood" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all">
                    📊 Mood Harian
                </button>
                <button onclick="openMenu('exercise')" id="nav-exercise" class="nav-btn px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all">
                    🧘‍♂️ Exercise Psikologi
                </button>
            </nav>

            <!-- Info User & Logout -->
            <div class="flex items-center gap-3 shrink-0">
                <div class="hidden sm:flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-blue-100/70 border border-blue-200">
                    <div class="w-7 h-7 rounded-lg bg-blue-600 text-white font-extrabold text-xs flex items-center justify-center">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <span class="text-sm font-extrabold text-slate-800">{{ $user->name }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 text-sm font-bold transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Menu Navigasi Atas (Mobile & Tablet) -->
        <div class="flex lg:hidden overflow-x-auto gap-2 px-4 py-3 bg-blue-50 border-t border-blue-200 text-sm font-bold">
            <button onclick="openMenu('home')" class="px-4 py-2 rounded-xl bg-blue-600 text-white shrink-0">🏠 Menu</button>
            <button onclick="openMenu('chatbot')" class="px-4 py-2 rounded-xl bg-white border border-blue-200 text-slate-700 shrink-0">🤖 Chatbot</button>
            <button onclick="openMenu('booking')" class="px-4 py-2 rounded-xl bg-white border border-blue-200 text-slate-700 shrink-0">👥 Booking</button>
            <button onclick="openMenu('jadwal')" class="px-4 py-2 rounded-xl bg-white border border-blue-200 text-slate-700 shrink-0">📅 Jadwal ({{ $bookings->count() }})</button>
            <button onclick="openMenu('mood')" class="px-4 py-2 rounded-xl bg-white border border-blue-200 text-slate-700 shrink-0">📊 Mood</button>
            <button onclick="openMenu('exercise')" class="px-4 py-2 rounded-xl bg-white border border-blue-200 text-slate-700 shrink-0">🧘‍♂️ Exercise</button>
        </div>
    </header>

    <!-- ========================================== -->
    <!-- KONTEN UTAMA TEMARA                        -->
    <!-- ========================================== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-blue-600 text-white text-sm font-bold shadow-md flex items-center justify-between animate-fade">
                <span>✨ {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white">✕</button>
            </div>
        @endif

        <!-- ========================================== -->
        <!-- 0. HALAMAN MENU UTAMA                      -->
        <!-- ========================================== -->
        <section id="section-home" class="menu-section space-y-6 animate-fade">
            
            <!-- Banner Sambutan -->
            <div class="bg-gradient-to-r from-[#1E40AF] via-[#2563EB] to-[#0284C7] rounded-3xl p-8 sm:p-10 text-white shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-3 max-w-xl">
                    <span class="px-3.5 py-1.5 rounded-full bg-white/20 backdrop-blur-sm text-xs font-bold text-sky-100">
                        ✨ Selamat Datang di Temara
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight">
                        Hai {{ $user->name }}, apa yang sedang kamu butuhkan hari ini?
                    </h2>
                    <p class="text-blue-100 text-sm sm:text-base leading-relaxed font-medium">
                        Pilih layanan pendampingan kesehatan mental di bawah ini. Temara siap mendengarkan cerita dan menemani langkah pemulihanmu.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <button onclick="openMenu('chatbot')" class="px-6 py-4 bg-white text-blue-800 hover:bg-blue-50 font-extrabold rounded-2xl text-sm shadow-lg transition">
                        💬 Mulai Curhat ke AI
                    </button>
                    <button onclick="openMenu('mood')" class="px-5 py-4 bg-blue-900/40 hover:bg-blue-900/60 border border-white/30 text-white font-bold rounded-2xl text-sm transition">
                        + Catat Mood
                    </button>
                </div>
            </div>

            <!-- Kartu Statistik Ringkas -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-[#F5FAFF] p-6 rounded-2xl border border-blue-200 shadow-sm flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center text-2xl font-bold">💬</div>
                    <div>
                        <p class="text-sm font-bold text-slate-600">Riwayat Obrolan AI</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $messages->count() }} <span class="text-xs font-semibold text-slate-500">Pesan</span></p>
                    </div>
                </div>
                <div class="bg-[#F5FAFF] p-6 rounded-2xl border border-blue-200 shadow-sm flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center text-2xl font-bold">📅</div>
                    <div>
                        <p class="text-sm font-bold text-slate-600">Jadwal Konseling Aktif</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $bookings->count() }} <span class="text-xs font-semibold text-slate-500">Sesi</span></p>
                    </div>
                </div>
                <div class="bg-[#F5FAFF] p-6 rounded-2xl border border-blue-200 shadow-sm flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-2xl font-bold">📊</div>
                    <div>
                        <p class="text-sm font-bold text-slate-600">Jurnal Mood Tercatat</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $moodLogs->count() }} <span class="text-xs font-semibold text-slate-500">Catatan</span></p>
                    </div>
                </div>
            </div>

            <!-- Grid 5 Kartu Menu Utama -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Kartu 1 -->
                <div onclick="openMenu('chatbot')" class="cursor-pointer group bg-[#F5FAFF] hover:bg-white p-7 rounded-2xl border border-blue-200 hover:border-blue-500 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl shadow-sm">🤖</div>
                            <span class="px-3.5 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-extrabold">● Online 24/7</span>
                        </div>
                        <h3 class="font-extrabold text-xl text-slate-900 mb-2">Chatbot Hermes AI</h3>
                        <p class="text-sm font-medium text-slate-700 leading-relaxed">Teman curhat virtual 24/7 di Temara yang siap mendengarkan keluh kesahmu kapan saja secara empatik dan rahasia.</p>
                    </div>
                    <span class="mt-6 inline-flex items-center text-sm font-extrabold text-blue-700 group-hover:translate-x-1.5 transition">Buka Chatbot →</span>
                </div>

                <!-- Kartu 2 -->
                <div onclick="openMenu('booking')" class="cursor-pointer group bg-[#F5FAFF] hover:bg-white p-7 rounded-2xl border border-blue-200 hover:border-blue-500 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 rounded-2xl bg-sky-600 text-white flex items-center justify-center text-2xl shadow-sm">👥</div>
                            <span class="px-3.5 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-extrabold">3 Konselor Aktif</span>
                        </div>
                        <h3 class="font-extrabold text-xl text-slate-900 mb-2">Booking Curhat Sebaya</h3>
                        <p class="text-sm font-medium text-slate-700 leading-relaxed">Pilih konselor sebaya dari mahasiswa Psikologi & BK terlatih untuk sesi ngobrol tatap muka atau online.</p>
                    </div>
                    <span class="mt-6 inline-flex items-center text-sm font-extrabold text-sky-700 group-hover:translate-x-1.5 transition">Pilih Konselor →</span>
                </div>

                <!-- Kartu 3 -->
                <div onclick="openMenu('jadwal')" class="cursor-pointer group bg-[#F5FAFF] hover:bg-white p-7 rounded-2xl border border-blue-200 hover:border-blue-500 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-2xl mb-4 font-bold">📅</div>
                        <h3 class="font-extrabold text-xl text-slate-900 mb-2">Jadwal Konseling</h3>
                        <p class="text-sm font-medium text-slate-700 leading-relaxed">Lihat daftar antrean dan riwayat jadwal sesi konseling sebaya yang sudah kamu pesan di Temara.</p>
                    </div>
                    <span class="mt-6 inline-flex items-center text-sm font-extrabold text-indigo-700 group-hover:translate-x-1.5 transition">Lihat Jadwal ({{ $bookings->count() }}) →</span>
                </div>

                <!-- Kartu 4 -->
                <div onclick="openMenu('mood')" class="cursor-pointer group bg-[#F5FAFF] hover:bg-white p-7 rounded-2xl border border-blue-200 hover:border-blue-500 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-cyan-100 text-cyan-800 flex items-center justify-center text-2xl mb-4 font-bold">📊</div>
                        <h3 class="font-extrabold text-xl text-slate-900 mb-2">Jurnal & Mood Harian</h3>
                        <p class="text-sm font-medium text-slate-700 leading-relaxed">Catat perasaanmu setiap hari beserta pemicunya untuk memantau pola kesehatan emosionalmu.</p>
                    </div>
                    <span class="mt-6 inline-flex items-center text-sm font-extrabold text-cyan-800 group-hover:translate-x-1.5 transition">Catat Mood Hari Ini →</span>
                </div>

                <!-- Kartu 5 -->
                <div onclick="openMenu('exercise')" class="cursor-pointer group bg-[#F5FAFF] hover:bg-white p-7 rounded-2xl border border-blue-200 hover:border-blue-500 shadow-sm hover:shadow-md transition flex flex-col justify-between md:col-span-2 lg:col-span-2">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center text-2xl mb-4 font-bold">🧘‍♂️</div>
                        <h3 class="font-extrabold text-xl text-slate-900 mb-2">Exercise Psikologi (Relaksasi Napas & Grounding)</h3>
                        <p class="text-sm font-medium text-slate-700 leading-relaxed">Latihan pernapasan terpandu 4-7-8 untuk meredakan panik/cemas seketika, teknik Grounding 5-4-3-2-1, serta panduan menyusun ulang pikiran negatif (Cognitive Reframing).</p>
                    </div>
                    <span class="mt-6 inline-flex items-center text-sm font-extrabold text-blue-700 group-hover:translate-x-1.5 transition">Mulai Latihan Relaksasi →</span>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 1. FITUR CHATBOT HERMES AI                 -->
        <!-- ========================================== -->
        <section id="section-chatbot" class="menu-section hidden animate-fade">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Kiri: Mood & Prompt -->
                <div class="space-y-5">
                    <div class="bg-[#F5FAFF] p-6 rounded-2xl border border-blue-200 shadow-sm">
                        <h3 class="font-extrabold text-base text-slate-900 mb-1">Gimana perasaanmu saat ini?</h3>
                        <p class="text-sm text-slate-600 mb-4">Pilih mood agar Hermes AI lebih mengerti kondisimu.</p>
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" onclick="selectChatMood('Senang 😊', this)" class="mood-btn p-3.5 rounded-xl bg-white border border-blue-200 text-center hover:border-blue-500 transition">
                                <div class="text-2xl mb-1">😊</div>
                                <div class="text-sm font-bold text-slate-800">Senang</div>
                            </button>
                            <button type="button" onclick="selectChatMood('Cemas 😰', this)" class="mood-btn p-3.5 rounded-xl border-2 border-blue-600 bg-blue-100 text-blue-900 text-center transition">
                                <div class="text-2xl mb-1">😰</div>
                                <div class="text-sm font-extrabold">Cemas</div>
                            </button>
                            <button type="button" onclick="selectChatMood('Burnout 🤯', this)" class="mood-btn p-3.5 rounded-xl bg-white border border-blue-200 text-center hover:border-blue-500 transition">
                                <div class="text-2xl mb-1">🤯</div>
                                <div class="text-sm font-bold text-slate-800">Burnout</div>
                            </button>
                            <button type="button" onclick="selectChatMood('Sedih 😢', this)" class="mood-btn p-3.5 rounded-xl bg-white border border-blue-200 text-center hover:border-blue-500 transition">
                                <div class="text-2xl mb-1">😢</div>
                                <div class="text-sm font-bold text-slate-800">Sedih</div>
                            </button>
                        </div>
                    </div>

                    <div class="bg-[#F5FAFF] p-6 rounded-2xl border border-blue-200 shadow-sm">
                        <h4 class="font-extrabold text-xs uppercase tracking-wider text-blue-800 mb-3">Contoh Kalimat Mulai Curhat</h4>
                        <div class="space-y-2.5">
                            <button type="button" onclick="fillPrompt('Aku lagi burnout banget sama tugas kuliah yang numpuk...')" class="w-full text-left p-3.5 rounded-xl bg-white hover:bg-blue-50 border border-blue-200 text-sm font-semibold text-slate-800 transition">
                                💬 "Aku lagi burnout sama tugas kuliah..."
                            </button>
                            <button type="button" onclick="fillPrompt('Akhir-akhir ini aku sering cemas dan overthinking soal masa depan.')" class="w-full text-left p-3.5 rounded-xl bg-white hover:bg-blue-50 border border-blue-200 text-sm font-semibold text-slate-800 transition">
                                💬 "Aku sering overthinking soal masa depan..."
                            </button>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-700 to-sky-700 text-white p-6 rounded-2xl space-y-2 shadow-sm">
                        <div class="font-extrabold text-sm flex items-center gap-2">🛡️ Ruang Curhat Aman Temara</div>
                        <p class="text-sm text-blue-100 leading-relaxed font-medium">Percakapanmu terhubung dengan Hermes AI melalui n8n Webhook dan dijaga kerahasiaannya.</p>
                    </div>
                </div>

                <!-- Kanan: Chat Window -->
                <div class="lg:col-span-2 bg-[#F5FAFF] rounded-2xl border border-blue-200 shadow-sm flex flex-col h-[640px] overflow-hidden">
                    
                    <!-- Header Chat (Padding px-6 py-4 agar lega & proporsional) -->
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-700 to-sky-600 text-white flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-white/20 flex items-center justify-center text-2xl shadow-inner">🤖</div>
                            <div>
                                <h4 class="font-extrabold text-base sm:text-lg leading-snug">Hermes AI — Teman Curhat Virtual Temara</h4>
                                <p class="text-xs font-semibold text-blue-100 mt-0.5">● Online • Merespon secara instan</p>
                            </div>
                        </div>
                        <form action="{{ route('counseling.clear') }}" method="POST" onsubmit="return confirm('Bersihkan riwayat chat ini?')">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-xs sm:text-sm text-white font-bold transition">
                                ↻ Reset Sesi
                            </button>
                        </form>
                    </div>

                    <!-- Area Isi Chat (Balon chat diperlebar dengan max-w-2xl) -->
                    <div id="chat-box" class="flex-1 p-6 overflow-y-auto space-y-5 bg-[#EBF3FA]">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center text-base shrink-0 font-bold shadow-sm">🤖</div>
                            <div class="bg-white border border-blue-200 rounded-2xl rounded-tl-none p-5 text-sm sm:text-base font-medium text-slate-800 leading-relaxed max-w-2xl shadow-sm">
                                Halo <strong>{{ $user->name }}</strong>! Aku <strong>Temara AI</strong> 💙<br>
                                Kuliah kadang memang bikin capek, tugas numpuk, atau lagi ada masalah pribadi? Ceritain aja semuanya di sini, aku siap dengerin kamu tanpa menghakimi. 😊
                            </div>
                        </div>

                        @foreach($messages as $msg)
                            @if($msg->sender === 'user')
                                <div class="flex justify-end">
                                    <div class="bg-gradient-to-r from-blue-600 to-sky-600 text-white rounded-2xl rounded-tr-none p-4 sm:p-5 text-sm sm:text-base font-medium max-w-xl shadow-sm">
                                        <div class="text-xs text-blue-100 font-bold mb-1">Mood: {{ $msg->mood }}</div>
                                        <div class="leading-relaxed">{{ $msg->message }}</div>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-start gap-3.5">
                                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center text-base shrink-0 font-bold shadow-sm">🤖</div>
                                    <div class="bg-white border border-blue-200 rounded-2xl rounded-tl-none p-4 sm:p-5 text-sm sm:text-base font-medium text-slate-800 leading-relaxed max-w-2xl shadow-sm whitespace-pre-line">{{ $msg->message }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Input Chat -->
                    <form id="chat-form" class="p-4 sm:p-5 bg-[#F5FAFF] border-t border-blue-200 flex gap-3">
                        <input type="hidden" id="selected-mood" value="Cemas 😰">
                        <input type="text" id="chat-input" required placeholder="Ketik curhatanmu di sini..."
                            class="flex-1 px-5 py-3.5 rounded-xl bg-white border border-blue-200 text-sm sm:text-base font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" id="send-btn" class="px-7 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-sm sm:text-base shadow-md transition shrink-0">
                            Kirim ➤
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 2. FITUR BOOKING CURHAT TEMAN SEBAYA       -->
        <!-- ========================================== -->
        <section id="section-booking" class="menu-section hidden animate-fade">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Daftar Konselor -->
                <div class="lg:col-span-1 space-y-4">
                    <h3 class="font-extrabold text-base text-slate-900">Klik Konselor Sebaya Pilihanmu</h3>
                    
                    <div onclick="chooseCounselor('Alya Putri (Psikologi \'23)', this)" class="counselor-card cursor-pointer bg-[#F5FAFF] p-5 rounded-2xl border-2 border-blue-600 space-y-2.5 shadow-sm transition">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-full bg-blue-600 text-white font-extrabold flex items-center justify-center text-base">AP</div>
                            <div>
                                <h4 class="font-extrabold text-sm text-slate-900">Alya Putri (Psikologi '23)</h4>
                                <p class="text-xs font-bold text-blue-700">● Spesialis Akademik & Kecemasan</p>
                            </div>
                        </div>
                        <p class="text-xs font-semibold text-slate-700 leading-relaxed">Pendengar yang hangat untuk masalah burnout kuliah, skripsi, dan adaptasi kampus.</p>
                    </div>

                    <div onclick="chooseCounselor('Raka Pratama (BK \'22)', this)" class="counselor-card cursor-pointer bg-[#F5FAFF] p-5 rounded-2xl border border-blue-200 hover:border-blue-500 space-y-2.5 shadow-sm transition">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-full bg-sky-600 text-white font-extrabold flex items-center justify-center text-base">RP</div>
                            <div>
                                <h4 class="font-extrabold text-sm text-slate-900">Raka Pratama (BK '22)</h4>
                                <p class="text-xs font-bold text-sky-700">● Spesialis Karir & Relasi Sosial</p>
                            </div>
                        </div>
                        <p class="text-xs font-semibold text-slate-700 leading-relaxed">Siap menemani diskusi soal organisasi, pertemanan, keluarga, dan perencanaan masa depan.</p>
                    </div>

                    <div onclick="chooseCounselor('Nadia Kusuma (Psikologi \'22)', this)" class="counselor-card cursor-pointer bg-[#F5FAFF] p-5 rounded-2xl border border-blue-200 hover:border-blue-500 space-y-2.5 shadow-sm transition">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-full bg-indigo-600 text-white font-extrabold flex items-center justify-center text-base">NK</div>
                            <div>
                                <h4 class="font-extrabold text-sm text-slate-900">Nadia Kusuma (Psikologi '22)</h4>
                                <p class="text-xs font-bold text-indigo-700">● Spesialis Regulasi Emosi & Diri</p>
                            </div>
                        </div>
                        <p class="text-xs font-semibold text-slate-700 leading-relaxed">Membantu mengelola overthinking, kesepian di perantauan, dan membangun kepercayaan diri.</p>
                    </div>
                </div>

                <!-- Form Booking -->
                <div class="lg:col-span-2 bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm">
                    <h3 class="font-extrabold text-xl text-slate-900 mb-1">Formulir Booking Sesi Curhat Sebaya</h3>
                    <p class="text-sm font-medium text-slate-600 mb-6">Isi jadwal di bawah ini untuk memesan sesi ngobrol privat bersama konselor sebaya Temara.</p>

                    <form action="{{ route('counseling.booking.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-extrabold text-slate-800 mb-2">Konselor Sebaya Terpilih</label>
                                <select name="counselor_name" id="counselor-select" required class="w-full px-4 py-3.5 rounded-xl bg-white border border-blue-200 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500">
                                    <option value="Alya Putri (Psikologi '23)">Alya Putri (Psikologi '23)</option>
                                    <option value="Raka Pratama (BK '22)">Raka Pratama (BK '22)</option>
                                    <option value="Nadia Kusuma (Psikologi '22)">Nadia Kusuma (Psikologi '22)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-extrabold text-slate-800 mb-2">Topik Pembahasan</label>
                                <select name="topic" required class="w-full px-4 py-3.5 rounded-xl bg-white border border-blue-200 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500">
                                    <option value="Akademik & Tugas Kuliah">Akademik & Tugas Kuliah</option>
                                    <option value="Relasi Pertemanan / Percintaan">Relasi Pertemanan / Percintaan</option>
                                    <option value="Masalah Keluarga">Masalah Keluarga</option>
                                    <option value="Karir, Magang & Organisasi">Karir, Magang & Organisasi</option>
                                    <option value="Kecemasan & Overthinking">Kecemasan & Overthinking</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-extrabold text-slate-800 mb-2">Tanggal Konseling</label>
                                <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}"
                                    class="w-full px-4 py-3.5 rounded-xl bg-white border border-blue-200 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-extrabold text-slate-800 mb-2">Sesi Waktu</label>
                                <select name="booking_time" required class="w-full px-4 py-3.5 rounded-xl bg-white border border-blue-200 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500">
                                    <option value="09:00 - 10:00 WIB (Online Meet)">09:00 - 10:00 WIB (Online Meet)</option>
                                    <option value="13:00 - 14:00 WIB (Ruang Konseling Kampus)">13:00 - 14:00 WIB (Ruang Konseling Kampus)</option>
                                    <option value="15:30 - 16:30 WIB (Online Meet)">15:30 - 16:30 WIB (Online Meet)</option>
                                    <option value="19:00 - 20:00 WIB (Online Voice Call)">19:00 - 20:00 WIB (Online Voice Call)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-extrabold text-slate-800 mb-2">Catatan Singkat (Opsional)</label>
                            <textarea name="notes" rows="3" placeholder="Ceritakan sedikit gambaran hal yang ingin kamu diskusikan..."
                                class="w-full px-4 py-3.5 rounded-xl bg-white border border-blue-200 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>

                        <button type="submit" class="px-7 py-4 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-sm shadow-md transition">
                            📅 Konfirmasi Jadwal Booking
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 3. FITUR JADWAL KONSELING                  -->
        <!-- ========================================== -->
        <section id="section-jadwal" class="menu-section hidden animate-fade">
            <div class="bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-extrabold text-xl text-slate-900">Jadwal Konseling Sebaya Kamu</h3>
                        <p class="text-sm font-medium text-slate-600">Daftar sesi temu yang telah kamu jadwalkan di Temara.</p>
                    </div>
                    <button onclick="openMenu('booking')" class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-extrabold transition">
                        + Buat Jadwal Baru
                    </button>
                </div>

                @if($bookings->isEmpty())
                    <div class="text-center py-14 bg-white rounded-2xl border border-dashed border-blue-200">
                        <div class="text-4xl mb-2">📭</div>
                        <p class="text-base font-extrabold text-slate-800">Belum Ada Jadwal Konseling</p>
                        <p class="text-sm font-medium text-slate-600 mt-1">Kamu belum memesan sesi curhat dengan konselor sebaya.</p>
                    </div>
                @else
                    <div class="overflow-x-auto bg-white rounded-2xl border border-blue-100">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-blue-200 bg-blue-50 text-xs uppercase text-blue-900 font-extrabold">
                                    <th class="py-4 px-5">Konselor</th>
                                    <th class="py-4 px-5">Topik</th>
                                    <th class="py-4 px-5">Tanggal & Waktu</th>
                                    <th class="py-4 px-5">Catatan</th>
                                    <th class="py-4 px-5">Status</th>
                                    <th class="py-4 px-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-blue-50 font-medium">
                                @foreach($bookings as $item)
                                    <tr class="hover:bg-blue-50/40">
                                        <td class="py-4 px-5 font-bold text-slate-900">{{ $item->counselor_name }}</td>
                                        <td class="py-4 px-5 text-slate-700 font-semibold">{{ $item->topic }}</td>
                                        <td class="py-4 px-5 text-slate-700">
                                            <div class="font-bold text-slate-900">{{ $item->booking_date }}</div>
                                            <div class="text-xs font-semibold text-slate-500">{{ $item->booking_time }}</div>
                                        </td>
                                        <td class="py-4 px-5 text-slate-600">{{ $item->notes ?: '-' }}</td>
                                        <td class="py-4 px-5">
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-extrabold text-xs">
                                                {{ $item->status }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-5 text-right">
                                            <form action="{{ route('counseling.booking.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan jadwal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:underline font-extrabold text-sm">Batalkan</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 4. FITUR MOOD HARIAN                       -->
        <!-- ========================================== -->
        <section id="section-mood" class="menu-section hidden animate-fade">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Input Mood -->
                <div class="bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm h-fit">
                    <h3 class="font-extrabold text-xl text-slate-900 mb-1">Catat Mood Hari Ini</h3>
                    <p class="text-sm font-medium text-slate-600 mb-5">Mengenali emosi adalah langkah awal menjaga kesehatan mental.</p>

                    <form action="{{ route('counseling.mood.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-sm font-extrabold text-slate-800 mb-2">Pilih Emosi Dominanmu:</label>
                            <select name="mood" required class="w-full px-4 py-3.5 rounded-xl bg-white border border-blue-200 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500">
                                <option value="😊 Senang & Bersemangat">😊 Senang & Bersemangat</option>
                                <option value="😌 Tenang & Bersyukur">😌 Tenang & Bersyukur</option>
                                <option value="😐 Biasa Saja / Netral">😐 Biasa Saja / Netral</option>
                                <option value="😰 Cemas & Gelisah">😰 Cemas & Gelisah</option>
                                <option value="😢 Sedih & Murung">😢 Sedih & Murung</option>
                                <option value="🤯 Lelah / Burnout">🤯 Lelah / Burnout</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-extrabold text-slate-800 mb-2">Jurnal Singkat Hari Ini</label>
                            <textarea name="note" rows="4" required placeholder="Apa hal yang membuatmu merasakan emosi tersebut hari ini?"
                                class="w-full px-4 py-3.5 rounded-xl bg-white border border-blue-200 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-xl text-sm shadow-md transition">
                            💾 Simpan Jurnal Mood
                        </button>
                    </form>
                </div>

                <!-- Riwayat Mood Harian -->
                <div class="lg:col-span-2 bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm">
                    <h3 class="font-extrabold text-xl text-slate-900 mb-1">Riwayat Jurnal Mood Kamu</h3>
                    <p class="text-sm font-medium text-slate-600 mb-5">10 catatan perasaan terakhir yang kamu rekam di Temara.</p>

                    @if($moodLogs->isEmpty())
                        <div class="text-center py-14 bg-white rounded-2xl border border-dashed border-blue-200">
                            <p class="text-sm font-bold text-slate-700">Belum ada catatan mood.</p>
                            <p class="text-xs font-semibold text-slate-500 mt-1">Yuk mulai tulis jurnal pertamamu di sebelah kiri!</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($moodLogs as $log)
                                <div class="p-5 rounded-xl bg-white border border-blue-100 flex items-start justify-between gap-4 shadow-sm">
                                    <div class="space-y-1.5">
                                        <span class="inline-block px-3 py-1 rounded-full bg-blue-100 text-blue-900 font-extrabold text-xs">
                                            {{ $log->mood }}
                                        </span>
                                        <p class="text-sm font-semibold text-slate-800 leading-relaxed">{{ $log->note }}</p>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 shrink-0">{{ $log->created_at->format('d M Y, H:i') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 5. FITUR EXERCISE PSIKOLOGI                -->
        <!-- ========================================== -->
        <section id="section-exercise" class="menu-section hidden animate-fade">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Latihan 1: Pernapasan 4-7-8 -->
                <div class="bg-gradient-to-br from-[#1E3A8A] via-[#1D4ED8] to-[#0284C7] text-white p-8 rounded-2xl shadow-xl flex flex-col items-center justify-between text-center">
                    <div>
                        <span class="px-3.5 py-1.5 rounded-full bg-white/20 text-sky-100 text-xs font-extrabold">Latihan 1 • Relaksasi Napas</span>
                        <h3 class="font-extrabold text-2xl mt-3 mb-2">Teknik Pernapasan 4-7-8</h3>
                        <p class="text-sm font-medium text-blue-100 max-w-md">Efektif menurunkan detak jantung saat kamu mengalami cemas berlebih, panik, atau sulit tidur.</p>
                    </div>

                    <div class="relative w-56 h-56 flex items-center justify-center my-6">
                        <div id="breath-glow" class="breathing-orb absolute w-36 h-36 rounded-full bg-sky-300/25 blur-xl"></div>
                        <div id="breath-circle" class="breathing-orb relative w-36 h-36 rounded-full bg-white/20 border-4 border-sky-200 flex items-center justify-center px-3 backdrop-blur-sm">
                            <span id="breath-text" class="text-sm font-extrabold text-white">Siap Mulai</span>
                        </div>
                    </div>

                    <button onclick="toggleBreathing()" id="breath-btn" class="px-7 py-4 bg-white text-blue-900 hover:bg-blue-50 rounded-xl text-sm font-extrabold shadow-md transition">
                        ▶ Mulai Panduan Napas
                    </button>
                </div>

                <!-- Latihan 2 & 3: Grounding & Reframing -->
                <div class="space-y-6">
                    <div class="bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm">
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-extrabold">Latihan 2 • Mengatasi Overthinking</span>
                        <h3 class="font-extrabold text-lg text-slate-900 mt-2 mb-2">Metode Grounding 5-4-3-2-1</h3>
                        <p class="text-sm font-medium text-slate-600 mb-4">Centang satu per satu untuk mengembalikan fokus pikiranmu ke saat ini:</p>
                        <div class="space-y-3 text-sm font-bold text-slate-800">
                            <label class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-blue-200 cursor-pointer">
                                <input type="checkbox" class="accent-blue-600 w-5 h-5">
                                <span>👀 Sebutkan <strong>5 benda</strong> yang bisa kamu lihat sekarang.</span>
                            </label>
                            <label class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-blue-200 cursor-pointer">
                                <input type="checkbox" class="accent-blue-600 w-5 h-5">
                                <span>✋ Rasakan <strong>4 tekstur benda</strong> yang bisa kamu sentuh.</span>
                            </label>
                            <label class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-blue-200 cursor-pointer">
                                <input type="checkbox" class="accent-blue-600 w-5 h-5">
                                <span>👂 Dengarkan <strong>3 suara</strong> di sekelilingmu.</span>
                            </label>
                            <label class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-blue-200 cursor-pointer">
                                <input type="checkbox" class="accent-blue-600 w-5 h-5">
                                <span>👃 Kenali <strong>2 aroma</strong> di dekatmu.</span>
                            </label>
                            <label class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-blue-200 cursor-pointer">
                                <input type="checkbox" class="accent-blue-600 w-5 h-5">
                                <span>💙 Sebutkan <strong>1 hal positif</strong> tentang dirimu hari ini.</span>
                            </label>
                        </div>
                    </div>

                    <div class="bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm">
                        <span class="px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-extrabold">Latihan 3 • CBT Self-Help</span>
                        <h3 class="font-extrabold text-lg text-slate-900 mt-2 mb-2">Cognitive Reframing (Mengubah Pikiran Negatif)</h3>
                        <p class="text-sm font-medium text-slate-700 leading-relaxed">
                            Ganti kalimat menghakimi diri seperti <em>"Aku gagal dan tertinggal dari teman-temanku"</em> menjadi kalimat yang lebih berbelas kasih: <strong class="text-blue-700 font-extrabold">"Aku sedang berproses dengan waktuku sendiri, dan satu kesulitan tidak menghapus seluruh usahaku."</strong>
                        </p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- ========================================== -->
    <!-- SCRIPT INTERAKTIF TEMARA                   -->
    <!-- ========================================== -->
    <script>
        function openMenu(menuName) {
            document.querySelectorAll('.menu-section').forEach(sec => sec.classList.add('hidden'));
            document.getElementById('section-' + menuName).classList.remove('hidden');

            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.className = "nav-btn px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all";
            });
            const activeBtn = document.getElementById('nav-' + menuName);
            if (activeBtn) {
                activeBtn.className = "nav-btn px-4 py-2.5 rounded-xl text-sm font-bold bg-blue-600 text-white shadow-sm transition-all";
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        @if(session('active_tab'))
            openMenu("{{ session('active_tab') }}");
        @endif

        function selectChatMood(mood, btnElement) {
            document.getElementById('selected-mood').value = mood;
            document.querySelectorAll('.mood-btn').forEach(btn => {
                btn.className = "mood-btn p-3.5 rounded-xl bg-white border border-blue-200 text-center hover:border-blue-500 transition";
            });
            btnElement.className = "mood-btn p-3.5 rounded-xl border-2 border-blue-600 bg-blue-100 text-blue-900 text-center transition";
        }

        function fillPrompt(text) {
            const input = document.getElementById('chat-input');
            input.value = text;
            input.focus();
        }

        function chooseCounselor(name, cardElement) {
            document.getElementById('counselor-select').value = name;
            document.querySelectorAll('.counselor-card').forEach(card => {
                card.className = "counselor-card cursor-pointer bg-[#F5FAFF] p-5 rounded-2xl border border-blue-200 hover:border-blue-500 space-y-2.5 shadow-sm transition";
            });
            cardElement.className = "counselor-card cursor-pointer bg-[#F5FAFF] p-5 rounded-2xl border-2 border-blue-600 space-y-2.5 shadow-sm transition";
        }

        const chatForm = document.getElementById('chat-form');
        const chatBox = document.getElementById('chat-box');
        const chatInput = document.getElementById('chat-input');
        const sendBtn = document.getElementById('send-btn');

        chatForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const message = chatInput.value.trim();
            const mood = document.getElementById('selected-mood').value;
            if (!message) return;

            chatBox.innerHTML += `
                <div class="flex justify-end animate-fade">
                    <div class="bg-gradient-to-r from-blue-600 to-sky-600 text-white rounded-2xl rounded-tr-none p-4 text-sm font-medium max-w-md shadow-sm">
                        <div class="text-xs text-blue-100 font-bold mb-1">Mood: ${mood}</div>
                        <div class="leading-relaxed">${message}</div>
                    </div>
                </div>
            `;
            chatInput.value = '';
            chatBox.scrollTop = chatBox.scrollHeight;
            sendBtn.disabled = true;
            sendBtn.innerText = 'Mengetik...';

            const typingId = 'typing-' + Date.now();
            chatBox.innerHTML += `
                <div id="${typingId}" class="flex items-start gap-3 animate-fade">
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm shrink-0 font-bold">🤖</div>
                    <div class="bg-white border border-blue-200 rounded-2xl rounded-tl-none px-4 py-3 text-sm text-slate-500 italic shadow-sm">
                        Hermes AI sedang mengetik...
                    </div>
                </div>
            `;
            chatBox.scrollTop = chatBox.scrollHeight;

            try {
                const response = await fetch("{{ route('counseling.send') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ message, mood })
                });

                const data = await response.json();
                document.getElementById(typingId)?.remove();

                chatBox.innerHTML += `
                    <div class="flex items-start gap-3 animate-fade">
                        <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm shrink-0 font-bold">🤖</div>
                        <div class="bg-white border border-blue-200 rounded-2xl rounded-tl-none p-4 text-sm font-medium text-slate-800 leading-relaxed max-w-lg shadow-sm whitespace-pre-line">${data.ai_reply}</div>
                    </div>
                `;
                chatBox.scrollTop = chatBox.scrollHeight;
            } catch (err) {
                document.getElementById(typingId)?.remove();
                alert('Gagal mengirim pesan. Pastikan server berjalan.');
            } finally {
                sendBtn.disabled = false;
                sendBtn.innerText = 'Kirim ➤';
            }
        });

        let breathingInterval = null;
        let isBreathing = false;

        function toggleBreathing() {
            const circle = document.getElementById('breath-circle');
            const glow = document.getElementById('breath-glow');
            const text = document.getElementById('breath-text');
            const btn = document.getElementById('breath-btn');

            if (isBreathing) {
                clearInterval(breathingInterval);
                isBreathing = false;
                circle.style.transform = 'scale(1)';
                glow.style.transform = 'scale(1)';
                text.innerText = 'Siap Mulai';
                btn.innerText = '▶ Mulai Panduan Napas';
                return;
            }

            isBreathing = true;
            btn.innerText = '⏹ Hentikan Latihan';

            const runCycle = () => {
                text.innerText = 'Tarik Napas... (4 dtk)';
                circle.style.transform = 'scale(1.45)';
                glow.style.transform = 'scale(1.65)';
                setTimeout(() => {
                    if (!isBreathing) return;
                    text.innerText = 'Tahan Napas... (7 dtk)';
                }, 4000);
                setTimeout(() => {
                    if (!isBreathing) return;
                    text.innerText = 'Hembuskan Perlahan... (8 dtk)';
                    circle.style.transform = 'scale(1)';
                    glow.style.transform = 'scale(1)';
                }, 11000);
            };

            runCycle();
            breathingInterval = setInterval(runCycle, 19000);
        }
    </script>
</body>
</html>