<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CounselingBooking;
use App\Models\MoodLog;
use App\Models\ChatMessage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak. Halaman ini khusus Admin Temara.');
        }
    }

    public function index()
    {
        $this->checkAdmin();

        $admin = Auth::user();
        $totalUsers = User::where('role', 'user')->count();
        $totalBookings = CounselingBooking::count();
        $pendingBookings = CounselingBooking::where('status', 'Terjadwal')->count();
        $totalChats = ChatMessage::count();
        $totalMoods = MoodLog::count();

        $bookings = CounselingBooking::with('user')
            ->orderBy('booking_date', 'desc')
            ->get();

        $users = User::orderBy('created_at', 'desc')->get();

        $moodLogs = MoodLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        return view('admin', compact(
            'admin',
            'totalUsers',
            'totalBookings',
            'pendingBookings',
            'totalChats',
            'totalMoods',
            'bookings',
            'users',
            'moodLogs'
        ));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $this->checkAdmin();

        $request->validate([
            'status' => 'required|in:Terjadwal,Disetujui,Selesai,Dibatalkan'
        ]);

        $booking = CounselingBooking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return redirect()->route('admin.dashboard')
            ->with('active_tab', 'bookings')
            ->with('success', 'Status konseling mahasiswa berhasil diperbarui menjadi: ' . $request->status);
    }

    public function deleteBooking($id)
    {
        $this->checkAdmin();

        $booking = CounselingBooking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.dashboard')
            ->with('active_tab', 'bookings')
            ->with('success', 'Data jadwal konseling berhasil dihapus.');
    }

    public function toggleUserRole($id)
    {
        $this->checkAdmin();

        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return back()->with('success', 'Kamu tidak dapat mengubah role akunmu sendiri.');
        }

        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();

        return redirect()->route('admin.dashboard')
            ->with('active_tab', 'users')
            ->with('success', "Role untuk {$user->name} berhasil diubah menjadi " . strtoupper($user->role));
    }

    public function deleteUser($id)
    {
        $this->checkAdmin();

        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return back()->with('success', 'Kamu tidak dapat menghapus akunmu sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.dashboard')
            ->with('active_tab', 'users')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}