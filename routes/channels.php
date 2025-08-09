<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

/**
 * Otorisasi channel chat privat.
 *
 * Fungsi ini akan memeriksa apakah session_id dari pengguna yang mencoba
 * terhubung sama dengan session_id yang ada di nama channel.
 * Ini memastikan hanya pengguna yang benar yang bisa mendengarkan.
 *
 * Parameter $user adalah placeholder, kita tidak memerlukannya karena
 * kita tidak punya sistem login user.
 *
 * @param mixed $user
 * @param string $sessionId
 * @return bool
 */
Broadcast::channel('chat.{sessionId}', function ($user, $sessionId) {
    // Membandingkan sessionId dari URL dengan sessionId yang ada di session pengguna.
    // Ini adalah kunci keamanan untuk Private Channel.
    return request()->session()->get('chatbot_session_id') === $sessionId;
});
