<?php

namespace App\Http\Controllers;

// PERUBAHAN: Hapus 'use App\Events\ChatMessageSent;' karena tidak lagi digunakan.
use App\Models\Message;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function showChat(Request $request)
    {
        $sessionId = $request->session()->get('chatbot_session_id');
        if (!$sessionId) {
            $sessionId = Str::uuid()->toString();
            $request->session()->put('chatbot_session_id', $sessionId);
        }
        $messages = Message::where('session_id', $sessionId)->orderBy('created_at')->get();
        return view('chatbot', ['messages' => $messages, 'sessionId' => $sessionId]);
    }

    public function sendMessage(Request $request)
    {
        $request->validate(['message' => 'required|string|max:2048']);
        $userMessage = $request->input('message');
        $sessionId = $request->session()->get('chatbot_session_id');

        if (!$sessionId) return response()->json(['error' => 'Sesi tidak valid'], 419);

        Message::create(['session_id' => $sessionId, 'sender' => 'user', 'message' => $userMessage]);

        $history = Message::where('session_id', $sessionId)->orderBy('created_at')->get();
        $contents = [];
        foreach ($history as $message) {
            $contents[] = ['role' => $message->sender === 'bot' ? 'model' : 'user', 'parts' => [['text' => $message->message]]];
        }
        
        try {
            $client = new Client(['timeout' => 60]);
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . env('GEMINI_API_KEY');
            $response = $client->post($url, ['json' => ['contents' => $contents]]);
            
            $body = json_decode($response->getBody()->getContents(), true);
            $botMessage = $body['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, saya tidak dapat memproses permintaan Anda saat ini.';

            Message::create(['session_id' => $sessionId, 'sender' => 'bot', 'message' => $botMessage]);

            // PERUBAHAN: Hapus semua kode broadcast.
            // broadcast(new ChatMessageSent($botMessage, $sessionId));

            // PERUBAHAN: Kembalikan balasan dari bot secara langsung dalam format JSON.
            return response()->json(['reply' => $botMessage]);

        } catch (\Exception $e) {
            Log::error("Error pada metode AJAX: " . $e->getMessage());
            $errorMessage = 'Maaf, terjadi masalah di pihak saya. Silakan coba lagi nanti.';
            // Kembalikan pesan error dalam format JSON.
            return response()->json(['reply' => $errorMessage], 500);
        }
    }
}
