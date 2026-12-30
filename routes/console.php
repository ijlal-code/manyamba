<?php
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
Artisan::command('desa:admin', function () {
 $name = $this->ask('Nama admin'); $email = $this->ask('Email admin'); $password = $this->secret('Kata sandi admin (minimal 12 karakter)');
 if (!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || !is_string($password) || strlen($password)<12 || User::where('email',$email)->exists()) { $this->error('Data tidak valid, kata sandi terlalu pendek, atau email sudah digunakan.'); return 1; }
 $u=new User; $u->name=$name; $u->email=$email; $u->password=Hash::make($password); $u->role='admin'; $u->save(); $this->info('Admin dibuat.'); return 0;
})->purpose('Membuat akun admin pertama secara aman');

Artisan::command('desa:bersihkan-kunci', function () { $count=\App\Models\DataAccessKey::pruneExpired(); $this->info("Kunci kedaluwarsa yang dihapus: {$count}"); })->purpose('Menghapus kunci akses yang telah kedaluwarsa');
\Illuminate\Support\Facades\Schedule::command('desa:bersihkan-kunci')->everyMinute()->withoutOverlapping();
