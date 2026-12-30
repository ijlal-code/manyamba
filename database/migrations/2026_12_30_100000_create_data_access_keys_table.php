<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void {
  Schema::create('data_access_keys', function (Blueprint $table) {
   $table->id();
   $table->string('key_hash');
   $table->uuid('version');
   $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('data_access_keys'); }
};
