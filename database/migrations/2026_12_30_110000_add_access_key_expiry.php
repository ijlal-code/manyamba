<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
return new class extends Migration {
 public function up(): void {
  Schema::table('data_access_keys', function(Blueprint $table){ $table->timestamp('expires_at')->nullable()->index(); });
  // Older keys had no expiry; expire them rather than leave them valid forever.
  DB::table('data_access_keys')->whereNull('expires_at')->update(['expires_at'=>now()]);
 }
 public function down(): void { Schema::table('data_access_keys',function(Blueprint $table){$table->dropIndex(['expires_at']);$table->dropColumn('expires_at');}); }
};
