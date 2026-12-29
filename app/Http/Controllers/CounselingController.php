<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatMessage;
use App\Models\CounselingBooking;
use App\Models\MoodLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class CounselingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $sessionId = Session::get('chat_session_id', 'mhs_user_' . $user->id);
        Session::put('chat_session_id', $sessionId);

        $messages = ChatMessage::where('session_id', $sessionId)
            ->orderBy('created_at', 'asc')
            ->get();

        $bookings = CounselingBooking::where('user_id', $user->id)
            ->orderBy('booking_date', 'asc')
            ->get();

        $moodLogs = MoodLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('counseling', compact('messages', 'bookings', 'moodLogs', 'user'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'mood' => 'nullable|string'
        ]);

        $sessionId = Session::get('chat_session_id', 'mhs_user_' . Auth::id());
        $userMessage = $request->input('message');
        $mood = $request->input('mood', 'Netral');

        // 1. Simpan pesan mahasiswa ke database
        ChatMessage::create([
            'session_id' => $sessionId,
            'sender' => 'user',
            'message' => $userMessage,
            'mood' => $mood,
        ]);

        $webhookUrl = env('N8N_WEBHOOK_URL');
        $aiReply = 'Maaf, Hermes AI belum memberikan respon.';
        
        try {
            $response = Http::timeout(30)->post($webhookUrl, [
                'session_id' => $sessionId,
                'message' => "[Mood saat ini: $mood] " . $userMessage,
                'mood' => $mood
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $rawBody = trim($response->body());
                
                if (isset($data['choices'][0]['message']['content'])) {
                    $aiReply = $data['choices'][0]['message']['content'];
                } elseif (isset($data[0]['choices'][0]['message']['content'])) {
                    $aiReply = $data[0]['choices'][0]['message']['content'];
                } elseif (isset($data['reply'])) {
                    $aiReply = $data['reply'];
                } elseif (isset($data[0]['reply'])) {
                    $aiReply = $data[0]['reply'];
                } elseif (!empty($rawBody)) {
                    $aiReply = $rawBody;
                } else {
                    $aiReply = "n8n merespon sukses, tetapi teks yang dikirim kosong.";
                }
            } else {
                $aiReply = "Error dari n8n (Status " . $response->status() . "): " . $response->body();
            }
        } catch (\Exception $e) {
            $aiReply = "Error Koneksi: " . $e->getMessage();
        }

        // 2. Simpan balasan AI ke database
        ChatMessage::create([
            'session_id' => $sessionId,
            'sender' => 'ai',
            'message' => $aiReply,
            'mood' => $mood,
        ]);

        return response()->json([
            'status' => 'success',
            'user_message' => $userMessage,
            'ai_reply' => $aiReply
        ]);
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'counselor_name' => 'required|string',
            'topic' => 'required|string',
            'booking_date' => 'required|date',
            'booking_time' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        CounselingBooking::create([
            'user_id' => Auth::id(),
            'counselor_name' => $request->counselor_name,
            'topic' => $request->topic,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'notes' => $request->notes,
            'status' => 'Terjadwal',
        ]);

        return redirect()->route('counseling.index')->with('active_tab', 'jadwal')->with('success', 'Sesi curhat berhasil dijadwalkan!');
    }

    public function cancelBooking($id)
    {
        $booking = CounselingBooking::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $booking->delete();

        return redirect()->route('counseling.index')->with('active_tab', 'jadwal')->with('success', 'Jadwal konseling berhasil dibatalkan.');
    }

    public function storeMood(Request $request)
    {
        $request->validate([
            'mood' => 'required|string',
            'note' => 'nullable|string|max:500',
        ]);

        MoodLog::create([
            'user_id' => Auth::id(),
            'mood' => $request->mood,
            'note' => $request->note,
        ]);

        return redirect()->route('counseling.index')->with('active_tab', 'mood')->with('success', 'Jurnal mood hari ini berhasil disimpan!');
    }

    public function clearChat()
    {
        $sessionId = 'mhs_user_' . Auth::id();
        ChatMessage::where('session_id', $sessionId)->delete();
        return redirect()->route('counseling.index')->with('active_tab', 'chatbot');
    }
}