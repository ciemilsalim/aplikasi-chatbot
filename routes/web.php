<?php

use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

// Route untuk menampilkan halaman chat
Route::get('/', [ChatbotController::class, 'showChat']);

// Route untuk menerima permintaan chat
Route::post('/chat', [ChatbotController::class, 'sendMessage']);

// PERUBAHAN: Route baru untuk membersihkan riwayat chat
Route::post('/clear-chat', [ChatbotController::class, 'clearChat']);

// Tambahkan baris ini di file routes/web.php Anda
Route::post('/chat-with-file', [ChatbotController::class, 'sendMessageWithFile']);



