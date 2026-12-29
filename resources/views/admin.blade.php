<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin — Temara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade { animation: fadeIn 0.25s ease-out forwards; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#E6F0FA] via-[#EDF5FC] to-[#DCEBFA] min-h-screen text-slate-900">

    <!-- ========================================== -->
    <!-- TOP NAVBAR ADMIN TEMARA                    -->
    <!-- ========================================== -->
    <header class="bg-[#F5FAFF]/95 backdrop-blur-md border-b border-blue-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
            
            <!-- Brand Admin -->
            <div class="flex items-center gap-3 shrink-0">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-700 to-sky-600 flex items-center justify-center text-white text-2xl shadow-md">
                    🛡️
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="font-extrabold text-slate-900 text-lg leading-tight">Temara Admin</h1>
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-600 text-white text-xs font-extrabold uppercase">Administrator</span>
                    </div>
                    <p class="text-xs font-bold text-blue-700">Pusat Kendali Konseling & Kesejahteraan Mahasiswa</p>
                </div>
            </div>

            <!-- Menu Navigasi Atas (Desktop) -->
            <nav class="hidden lg:flex items-center gap-2 bg-blue-100/80 p-1.5 rounded-2xl border border-blue-200">
                <button onclick="openAdminTab('overview')" id="tab-overview" class="admin-nav px-4 py-2.5 rounded-xl text-sm font-bold bg-blue-600 text-white shadow-sm transition-all">
                    📊 Ringkasan Utama
                </button>
                <button onclick="openAdminTab('bookings')" id="tab-bookings" class="admin-nav px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all">
                    📅 Kelola Booking ({{ $totalBookings }})
                </button>
                <button onclick="openAdminTab('moods')" id="tab-moods" class="admin-nav px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all">
                    💙 Pantau Mood Mahasiswa
                </button>
                <button onclick="openAdminTab('users')" id="tab-users" class="admin-nav px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all">
                    👥 Data Pengguna ({{ $users->count() }})
                </button>
            </nav>

            <!-- Tombol Lihat Web User & Logout -->
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('counseling.index') }}" class="px-4 py-2.5 rounded-xl bg-blue-100 hover:bg-blue-200 text-blue-900 text-sm font-extrabold transition">
                    🌐 Mode Mahasiswa
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 text-sm font-extrabold transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Menu Navigasi Mobile -->
        <div class="flex lg:hidden overflow-x-auto gap-2 px-4 py-3 bg-blue-50 border-t border-blue-200 text-sm font-bold">
            <button onclick="openAdminTab('overview')" class="px-4 py-2 rounded-xl bg-blue-600 text-white shrink-0">📊 Ringkasan</button>
            <button onclick="openAdminTab('bookings')" class="px-4 py-2 rounded-xl bg-white border border-blue-200 text-slate-700 shrink-0">📅 Booking ({{ $totalBookings }})</button>
            <button onclick="openAdminTab('moods')" class="px-4 py-2 rounded-xl bg-white border border-blue-200 text-slate-700 shrink-0">💙 Mood</button>
            <button onclick="openAdminTab('users')" class="px-4 py-2 rounded-xl bg-white border border-blue-200 text-slate-700 shrink-0">👥 Pengguna ({{ $users->count() }})</button>
        </div>
    </header>

    <!-- ========================================== -->
    <!-- KONTEN UTAMA DASHBOARD ADMIN               -->
    <!-- ========================================== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-blue-600 text-white text-sm font-bold shadow-md flex items-center justify-between animate-fade">
                <span>✅ {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white">✕</button>
            </div>
        @endif

        <!-- ========================================== -->
        <!-- TAB 1: RINGKASAN & STATISTIK               -->
        <!-- ========================================== -->
        <section id="section-overview" class="admin-section space-y-6 animate-fade">
            
            <!-- Banner Admin -->
            <div class="bg-gradient-to-r from-[#1E3A8A] via-[#1D4ED8] to-[#0284C7] rounded-3xl p-8 sm:p-10 text-white shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <span class="px-3.5 py-1.5 rounded-full bg-white/20 text-xs font-extrabold text-sky-100">Panel Kontrol Admin Temara</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold">Selamat Bertugas, {{ $admin->name }} 👋</h2>
                    <p class="text-blue-100 text-sm sm:text-base font-medium">Pantau antrean konseling sebaya, setujui jadwal pertemuan, dan kelola pengguna aplikasi Temara.</p>
                </div>
                <button onclick="openAdminTab('bookings')" class="px-6 py-4 bg-white text-blue-900 font-extrabold rounded-2xl text-sm shadow-lg hover:bg-blue-50 transition shrink-0">
                    📅 Cek {{ $pendingBookings }} Booking Menunggu →
                </button>
            </div>

            <!-- 4 Kartu Metrik Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-[#F5FAFF] p-6 rounded-2xl border border-blue-200 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-2xl mb-3">🎓</div>
                    <p class="text-sm font-extrabold text-slate-600">Total Mahasiswa</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalUsers }} <span class="text-sm font-semibold text-slate-500">Akun</span></p>
                </div>

                <div class="bg-[#F5FAFF] p-6 rounded-2xl border border-blue-200 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mb-3">⏳</div>
                    <p class="text-sm font-extrabold text-slate-600">Perlu Konfirmasi</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $pendingBookings }} <span class="text-sm font-semibold text-slate-500">Jadwal</span></p>
                </div>

                <div class="bg-[#F5FAFF] p-6 rounded-2xl border border-blue-200 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-2xl mb-3">🤖</div>
                    <p class="text-sm font-extrabold text-slate-600">Interaksi AI Chat</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalChats }} <span class="text-sm font-semibold text-slate-500">Pesan</span></p>
                </div>

                <div class="bg-[#F5FAFF] p-6 rounded-2xl border border-blue-200 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-2xl mb-3">📊</div>
                    <p class="text-sm font-extrabold text-slate-600">Jurnal Mood Masuk</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalMoods }} <span class="text-sm font-semibold text-slate-500">Catatan</span></p>
                </div>
            </div>

            <!-- Tabel Ringkas 5 Booking Terbaru -->
            <div class="bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-extrabold text-xl text-slate-900">Pengajuan Konseling Sebaya Terbaru</h3>
                    <button onclick="openAdminTab('bookings')" class="text-sm font-extrabold text-blue-700 hover:underline">Lihat Semua →</button>
                </div>

                @if($bookings->isEmpty())
                    <p class="text-sm font-bold text-slate-600 py-8 text-center">Belum ada data pengajuan konseling dari mahasiswa.</p>
                @else
                    <div class="overflow-x-auto bg-white rounded-2xl border border-blue-200">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-blue-50 border-b border-blue-200 text-blue-950 font-extrabold uppercase text-xs">
                                    <th class="py-4 px-5">Mahasiswa</th>
                                    <th class="py-4 px-5">Konselor Tujuan</th>
                                    <th class="py-4 px-5">Topik</th>
                                    <th class="py-4 px-5">Jadwal</th>
                                    <th class="py-4 px-5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-blue-100 font-semibold">
                                @foreach($bookings->take(5) as $item)
                                    <tr class="hover:bg-blue-50/40">
                                        <td class="py-4 px-5 font-extrabold text-slate-900">{{ $item->user->name ?? 'Mahasiswa' }}</td>
                                        <td class="py-4 px-5 text-slate-800">{{ $item->counselor_name }}</td>
                                        <td class="py-4 px-5 text-slate-700">{{ $item->topic }}</td>
                                        <td class="py-4 px-5 text-slate-700">{{ $item->booking_date }} ({{ $item->booking_time }})</td>
                                        <td class="py-4 px-5">
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-900 font-extrabold text-xs">{{ $item->status }}</span>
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
        <!-- TAB 2: KELOLA BOOKING KONSELING            -->
        <!-- ========================================== -->
        <section id="section-bookings" class="admin-section hidden animate-fade">
            <div class="bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm">
                <div class="mb-6">
                    <h3 class="font-extrabold text-xl text-slate-900">Manajemen Jadwal & Persetujuan Konseling</h3>
                    <p class="text-sm font-medium text-slate-600 mt-1">Ubah status jadwal konseling mahasiswa (Terjadwal, Disetujui, Selesai, atau Dibatalkan).</p>
                </div>

                @if($bookings->isEmpty())
                    <div class="text-center py-14 bg-white rounded-2xl border border-dashed border-blue-200">
                        <p class="text-base font-extrabold text-slate-700">Belum Ada Data Booking</p>
                    </div>
                @else
                    <div class="overflow-x-auto bg-white rounded-2xl border border-blue-200">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-blue-50 border-b border-blue-200 text-blue-950 font-extrabold uppercase text-xs">
                                    <th class="py-4 px-5">Mahasiswa</th>
                                    <th class="py-4 px-5">Konselor & Topik</th>
                                    <th class="py-4 px-5">Waktu Pertemuan</th>
                                    <th class="py-4 px-5">Catatan</th>
                                    <th class="py-4 px-5">Ubah Status</th>
                                    <th class="py-4 px-5 text-right">Hapus</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-blue-100 font-medium">
                                @foreach($bookings as $item)
                                    <tr class="hover:bg-blue-50/40">
                                        <td class="py-4 px-5">
                                            <div class="font-extrabold text-slate-900">{{ $item->user->name ?? 'Anonim' }}</div>
                                            <div class="text-xs font-semibold text-slate-500">{{ $item->user->email ?? '-' }}</div>
                                        </td>
                                        <td class="py-4 px-5">
                                            <div class="font-extrabold text-blue-800">{{ $item->counselor_name }}</div>
                                            <div class="text-slate-700 font-semibold">{{ $item->topic }}</div>
                                        </td>
                                        <td class="py-4 px-5">
                                            <div class="font-extrabold text-slate-900">{{ $item->booking_date }}</div>
                                            <div class="text-xs font-semibold text-slate-600">{{ $item->booking_time }}</div>
                                        </td>
                                        <td class="py-4 px-5 text-slate-700 max-w-xs">{{ $item->notes ?: '-' }}</td>
                                        <td class="py-4 px-5">
                                            <form action="{{ route('admin.booking.status', $item->id) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="px-3 py-2 rounded-xl border border-blue-300 bg-blue-50/60 text-sm font-extrabold text-slate-800">
                                                    <option value="Terjadwal" {{ $item->status === 'Terjadwal' ? 'selected' : '' }}>⏳ Terjadwal</option>
                                                    <option value="Disetujui" {{ $item->status === 'Disetujui' ? 'selected' : '' }}>✅ Disetujui</option>
                                                    <option value="Selesai" {{ $item->status === 'Selesai' ? 'selected' : '' }}>🎉 Selesai</option>
                                                    <option value="Dibatalkan" {{ $item->status === 'Dibatalkan' ? 'selected' : '' }}>❌ Dibatalkan</option>
                                                </select>
                                                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-extrabold shadow-sm">
                                                    Simpan
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-4 px-5 text-right">
                                            <form action="{{ route('admin.booking.delete', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data jadwal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 text-sm font-extrabold">
                                                    Hapus
                                                </button>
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
        <!-- TAB 3: PANTAU MOOD MAHASISWA               -->
        <!-- ========================================== -->
        <section id="section-moods" class="admin-section hidden animate-fade">
            <div class="bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm">
                <div class="mb-6">
                    <h3 class="font-extrabold text-xl text-slate-900">Monitoring Tren Mood & Jurnal Harian Mahasiswa</h3>
                    <p class="text-sm font-medium text-slate-600 mt-1">Memantau kondisi emosional mahasiswa secara berkala untuk evaluasi layanan konseling kampus.</p>
                </div>

                @if($moodLogs->isEmpty())
                    <p class="text-sm font-bold text-slate-600 py-10 text-center">Belum ada catatan jurnal mood yang masuk.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach($moodLogs as $log)
                            <div class="p-5 rounded-2xl bg-white border border-blue-200 shadow-sm flex flex-col justify-between gap-3">
                                <div class="flex items-center justify-between">
                                    <span class="font-extrabold text-sm text-slate-900">👤 {{ $log->user->name ?? 'Mahasiswa' }}</span>
                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-900 font-extrabold text-xs">{{ $log->mood }}</span>
                                </div>
                                <p class="text-sm font-semibold text-slate-800 leading-relaxed bg-blue-50/60 p-4 rounded-xl border border-blue-100">
                                    "{{ $log->note }}"
                                </p>
                                <span class="text-xs font-bold text-slate-500 text-right">{{ $log->created_at->format('d M Y • H:i') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- ========================================== -->
        <!-- TAB 4: KELOLA DATA PENGGUNA & ROLE         -->
        <!-- ========================================== -->
        <section id="section-users" class="admin-section hidden animate-fade">
            <div class="bg-[#F5FAFF] p-7 rounded-2xl border border-blue-200 shadow-sm">
                <div class="mb-6">
                    <h3 class="font-extrabold text-xl text-slate-900">Manajemen Pengguna & Hak Akses (Role)</h3>
                    <p class="text-sm font-medium text-slate-600 mt-1">Kelola daftar akun mahasiswa dan ubah hak akses menjadi Admin atau User biasa.</p>
                </div>

                <div class="overflow-x-auto bg-white rounded-2xl border border-blue-200">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-blue-50 border-b border-blue-200 text-blue-950 font-extrabold uppercase text-xs">
                                <th class="py-4 px-5">Nama Pengguna</th>
                                <th class="py-4 px-5">Email</th>
                                <th class="py-4 px-5">Role Saat Ini</th>
                                <th class="py-4 px-5">Tanggal Daftar</th>
                                <th class="py-4 px-5 text-right">Aksi Pengaturan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-blue-100 font-semibold">
                            @foreach($users as $u)
                                <tr class="hover:bg-blue-50/40">
                                    <td class="py-4 px-5 font-extrabold text-slate-900">{{ $u->name }}</td>
                                    <td class="py-4 px-5 text-slate-700">{{ $u->email }}</td>
                                    <td class="py-4 px-5">
                                        @if($u->role === 'admin')
                                            <span class="px-3 py-1 rounded-full bg-blue-600 text-white font-extrabold text-xs uppercase">🛡️ Admin</span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-800 font-extrabold text-xs uppercase">🎓 Mahasiswa</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-slate-600">{{ $u->created_at->format('d M Y') }}</td>
                                    <td class="py-4 px-5 text-right flex items-center justify-end gap-2.5">
                                        @if($u->id !== $admin->id)
                                            <form action="{{ route('admin.users.role', $u->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-blue-100 hover:bg-blue-200 text-blue-900 text-xs font-extrabold">
                                                    Ubah ke {{ $u->role === 'admin' ? 'User' : 'Admin' }}
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.users.delete', $u->id) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-extrabold">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs font-bold text-slate-500 italic">Akun Kamu</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

    <script>
        function openAdminTab(tabName) {
            document.querySelectorAll('.admin-section').forEach(sec => sec.classList.add('hidden'));
            document.getElementById('section-' + tabName).classList.remove('hidden');

            document.querySelectorAll('.admin-nav').forEach(btn => {
                btn.className = "admin-nav px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-blue-800 hover:bg-white/80 transition-all";
            });
            const activeBtn = document.getElementById('tab-' + tabName);
            if (activeBtn) {
                activeBtn.className = "admin-nav px-4 py-2.5 rounded-xl text-sm font-bold bg-blue-600 text-white shadow-sm transition-all";
            }
        }

        @if(session('active_tab'))
            openAdminTab("{{ session('active_tab') }}");
        @endif
    </script>
</body>
</html>