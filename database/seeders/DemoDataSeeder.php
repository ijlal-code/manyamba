<?php
namespace Database\Seeders;

use App\Models\{DataAccessKey, Document, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash, Storage};
use Illuminate\Support\Str;
use RuntimeException;

/** Data contoh hanya untuk lingkungan lokal/testing, bukan untuk produksi. */
class DemoDataSeeder extends Seeder
{
 public function run(): void
 {
  if (!app()->environment(['local', 'testing'])) {
   throw new RuntimeException('DemoDataSeeder hanya untuk lingkungan local/testing. Jangan jalankan di produksi.');
  }
  $needsAdmin = !User::where('role', 'admin')->exists();
  $needsDusun = !User::where('role', 'dusun')->exists();
  $needsAccessKey = !DataAccessKey::whereKey(1)->exists();
  $needsDocument = !Document::exists();
  if ($needsAdmin && User::where('email','admin@contoh.test')->exists()) throw new RuntimeException('Email contoh admin sudah dipakai. Gunakan akun admin yang ada atau ganti email tersebut.');
  if ($needsDusun && User::where('email','dusun@contoh.test')->exists()) throw new RuntimeException('Email contoh dusun sudah dipakai. Gunakan akun dusun yang ada atau ganti email tersebut.');
  $this->command?->warn('Khusus pengembangan lokal: kata sandi password dan kunci buka diketahui umum. Jangan gunakan pada situs yang dapat diakses umum.');
  $demoPassword = 'password';
  $accessKey = 'buka';
  $documentKey = 'buka';
  $path = null;
  try {
   DB::transaction(function () use ($needsAdmin,$needsDusun,$needsAccessKey,$needsDocument,$demoPassword,$accessKey,$documentKey,&$path) {
    $this->call(DatabaseSeeder::class);
    if (class_exists(VillageDesignSeeder::class)) $this->call(VillageDesignSeeder::class);
    if ($needsAdmin) $this->createUser('Admin Contoh','admin@contoh.test',$demoPassword,'admin');
    if ($needsDusun) $this->createUser('Kepala Dusun Contoh','dusun@contoh.test',$demoPassword,'dusun');
    if ($needsAccessKey) DataAccessKey::create(['id'=>1,'key_hash'=>Hash::make($accessKey),'version'=>(string) Str::uuid(),'expires_at'=>now()->addMinutes(30)]);
    if ($needsDocument) {
     $path = 'protected-documents/contoh-'.Str::uuid().'.txt';
     Storage::disk('local')->put($path, "DOKUMEN CONTOH — BUKAN DOKUMEN RESMI\n\nIni adalah dokumen fiktif untuk menguji akses dan unduhan. Ganti atau hapus sebelum situs digunakan.\n");
     Document::create(['title'=>'Dokumen Contoh (Fiktif)','description'=>'Berkas contoh untuk pengujian, bukan dokumen resmi.','file_path'=>$path,'original_name'=>'dokumen-contoh.txt','key_hash'=>Hash::make($documentKey)]);
    }
   });
  } catch (\Throwable $error) {
   if ($path) Storage::disk('local')->delete($path);
   throw $error;
  }
  $this->command?->info('Selesai. Data contoh hanya dibuat pada bagian yang masih kosong; data yang ada tidak diganti.');
  if ($needsAdmin) $this->command?->info('Akun admin contoh: admin@contoh.test');
  if ($needsDusun) $this->command?->info('Akun kepala dusun contoh: dusun@contoh.test');
 }
 private function createUser(string $name, string $email, string $password, string $role): void
 {
  $user=new User; $user->name=$name; $user->email=$email; $user->password=Hash::make($password); $user->role=$role; $user->save();
 }
}
