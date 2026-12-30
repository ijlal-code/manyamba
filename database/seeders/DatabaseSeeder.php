<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Card,House,VillageSetting};
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $settings = [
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
  foreach($settings as $key=>$value) VillageSetting::firstOrCreate(['key'=>$key],['value'=>$value]);
  if(!Card::exists()) foreach(json_decode(file_get_contents(database_path('data/cards.json')),true) as $row) Card::create($row);
  if(!House::exists()) for($i=1;$i<=25;$i++) House::create(['house_number'=>sprintf('CONTOH-%03d',$i),'head_name'=>'Kepala Keluarga Contoh '.$i,'position'=>$i===1?'Ketua RT (contoh)':null]);
 }
}
