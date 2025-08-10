<?php

use App\Events\ChatMessageSent;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

// Route untuk menampilkan halaman chat
Route::get('/', [ChatbotController::class, 'showChat']);

// Route untuk menerima permintaan chat
Route::post('/chat', [ChatbotController::class, 'sendMessage']);


/*
|--------------------------------------------------------------------------
| RUTE PENGUJIAN REAL-TIME
|--------------------------------------------------------------------------
| Rute ini digunakan untuk menguji koneksi broadcast ke Pusher
| secara langsung, tanpa melalui controller atau AI.
*/
Route::get('/test-broadcast', function () {
    // Periksa apakah sesi chatbot sudah ada.
    if (!session()->has('chatbot_session_id')) {
        return "Gagal: Silakan buka halaman chat utama ('/') terlebih dahulu untuk membuat sesi.";
    }

    $sessionId = session('chatbot_session_id');
    $testMessage = "Ini adalah pesan tes real-time. Jika Anda melihat ini, koneksi berhasil! 🎉";

    try {
        // Siarkan event secara langsung.
        broadcast(new ChatMessageSent($testMessage, $sessionId));
        
        Log::info("Event siaran tes berhasil dikirim ke channel: private-chat.{$sessionId}");
        
        return "BERHASIL: Event siaran tes telah dikirim ke channel: private-chat.{$sessionId}";

    } catch (\Exception $e) {
        Log::error("GAGAL mengirim siaran tes: " . $e->getMessage());
        return "GAGAL mengirim siaran: " . $e->getMessage();
    }
});
