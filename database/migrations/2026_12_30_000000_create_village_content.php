<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', function(Blueprint $t){ $t->string('role')->default('dusun'); });
  Schema::create('village_settings',function(Blueprint $t){$t->id();$t->string('key')->unique();$t->text('value')->nullable();$t->timestamps();});
  Schema::create('cards',function(Blueprint $t){$t->id();$t->string('category');$t->string('title');$t->text('body')->nullable();$t->text('image_url')->nullable();$t->string('image_path')->nullable();$t->unsignedInteger('position')->default(0);$t->timestamps();});
  Schema::create('houses',function(Blueprint $t){$t->id();$t->string('house_number');$t->string('head_name');$t->string('position')->nullable();$t->timestamps();});
  Schema::create('documents',function(Blueprint $t){$t->id();$t->string('title');$t->text('description')->nullable();$t->string('file_path');$t->string('original_name');$t->string('key_hash');$t->timestamps();});
 }
 public function down(): void {Schema::dropIfExists('documents');Schema::dropIfExists('houses');Schema::dropIfExists('cards');Schema::dropIfExists('village_settings');Schema::table('users',fn(Blueprint $t)=>$t->dropColumn('role'));}
};
