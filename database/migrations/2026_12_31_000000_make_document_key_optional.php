<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Dokumen tidak lagi memakai kunci sendiri; kolom lama dibiarkan agar data aman. */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('documents', fn (Blueprint $table) => $table->string('key_hash')->nullable()->change());
    }

    public function down(): void
    {
        // Sengaja dikosongkan: dokumen baru tidak punya kunci untuk mengisi kolom wajib.
    }
};
