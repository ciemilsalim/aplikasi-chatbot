<?php

// File: database/migrations/YYYY_MM_DD_HHMMSS_create_messages_table.php
// Buka file migrasi yang baru dibuat dan ganti method `up()` dengan ini.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            // session_id untuk mengelompokkan pesan dalam satu sesi percakapan
            $table->string('session_id'); 
            // Pengirim pesan: 'user' atau 'bot'
            $table->string('sender'); 
            // Isi pesan
            $table->text('message'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};