<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Card, VillageSetting};

class VillageDesignSeeder extends Seeder
{
 public function run(): void
 {
  $settings = [
   'hero_slide2_title' => 'Desa yang tumbuh dari tanahnya',
   'hero_slide2_image' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=70',
   'hero_slide3_title' => 'Bersama warga, membangun desa',
   'hero_slide3_image' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1600&q=70',
   'village_name'=>'Desa Manyamba','eyebrow'=>'Kecamatan Tammerodo Sendana · Kabupaten Majene','hero_title'=>'Selamat Datang di Desa Manyamba','hero_text'=>'Sumber informasi Desa Manyamba, Kecamatan Tammerodo Sendana, Kabupaten Majene.','hero_image'=>'/hero.jpg','hero_caption'=>'Desa, ruang untuk tumbuh bersama','intro_title'=>'Lebih dekat dengan','intro_em'=>'Desa Manyamba.','intro_text'=>'Satu ruang untuk mengenal desa, menemukan layanan, dan mengikuti cerita yang tumbuh bersama warga.',
   'kecamatan'=>'Tammerodo Sendana','kabupaten'=>'Majene','kode_pos'=>'91450','kode_wilayah'=>'76.05.06.2006',
   'profil_heading'=>'Mengenal asal, merawat masa depan.','pemerintahan_heading'=>'Bekerja bersama untuk warga.','layanan_heading'=>'Layanan yang lebih dekat.','kesehatan_heading'=>'Keluarga sehat, desa kuat.','potensi_heading'=>'Tumbuh dari tanah sendiri.','dokumentasi_heading'=>'Cerita dalam setiap langkah.','rumah_heading'=>'Temukan nomor rumah.','dokumen_heading'=>'Dokumen penting, lebih mudah dijangkau.',
   'profil_intro'=>'Perjalanan desa dari masa ke masa. Keterangan waktu masih perkiraan dan akan disempurnakan bersama tokoh masyarakat.',
   'pemerintahan_intro'=>'Susunan pemerintah desa dan tugas pokoknya. Nama pejabat menyusul setelah dikonfirmasi.',
   'layanan_intro'=>'Siapkan berkas sebelum ke kantor desa. Persyaratan bersifat umum, pastikan kembali kepada perangkat desa.',
   'kesehatan_intro'=>'Panduan sederhana untuk keluarga. Untuk keluhan kesehatan, hubungi bidan desa atau puskesmas.',
   'potensi_intro'=>'Langkah merawat kebun dan mengolah biji agar hasilnya lebih baik.',
   'dokumentasi_intro'=>'Kegiatan mahasiswa KKN Reguler XXVII bersama warga, Desember 2026. Foto masih ilustrasi.',
   'rumah_intro'=>'Contoh data sementara, bukan data penduduk sebenarnya. Konfirmasi ke kantor desa untuk informasi resmi.',
   'dokumen_intro'=>'Dokumen dapat diunduh setelah masuk menggunakan akun yang diberikan desa dan memasukkan kunci dokumen.',
   'address'=>'Desa Manyamba, Kecamatan Tammerodo Sendana, Kabupaten Majene, Sulawesi Barat 91450',
   'contact'=>'Datang langsung ke Kantor Desa Manyamba pada hari dan jam kerja.',
   'footer_note'=>'Disusun bersama mahasiswa KKN Reguler XXVII.'
  ];
  foreach ($settings as $key => $value) {
   VillageSetting::firstOrCreate(['key' => $key], ['value' => $value]);
  }
  // Only repair the known, unmodified initial three-card government dataset.
  $original = ['Sekretaris Desa', 'Kaur dan Kasi', 'Kepala Dusun'];
  $gov = Card::where('category', 'pemerintahan');
  if ((clone $gov)->count() === 3 && (clone $gov)->whereIn('title', $original)->distinct()->count('title') === 3) {
   Card::firstOrCreate(['category' => 'pemerintahan', 'title' => 'Kepala Desa'], ['body' => 'Memimpin penyelenggaraan pemerintahan desa', 'position' => 0]);
   Card::firstOrCreate(['category' => 'pemerintahan', 'title' => 'Badan Permusyawaratan Desa'], ['body' => 'Menampung aspirasi dan mengawasi', 'position' => 1]);
  }
 }
}
