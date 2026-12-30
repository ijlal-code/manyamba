<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
return new class extends Migration {
 public function up(): void {
  Schema::table('cards',function(Blueprint $table){$table->string('display_type')->nullable();});
  DB::table('cards')->where('category','layanan')->update(['display_type'=>'dropdown']);
  DB::table('cards')->where('category','layanan')->whereIn('title',['Musyawarah','APB Desa','Pelaksanaan','Pelaporan'])->update(['display_type'=>'flow']);
 }
 public function down(): void { Schema::table('cards',function(Blueprint $table){$table->dropColumn('display_type');}); }
};
