<?php

use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

// Route untuk menampilkan halaman chat (sekarang ditangani oleh method showChat)
Route::get('/', [ChatbotController::class, 'showChat']);

// Route untuk menerima permintaan chat (tetap sama)
Route::post('/chat', [ChatbotController::class, 'sendMessage']);