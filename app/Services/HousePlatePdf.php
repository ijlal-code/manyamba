<?php
namespace App\Services;

/** PDF plat nomor rumah, ditulis langsung (tanpa pustaka tambahan) dengan huruf bawaan Helvetica-Bold. */
class HousePlatePdf {
 private const W = 595.28; // lebar A5 mendatar = lebar A4 tegak
 private const H = 419.53; // tinggi A5 mendatar

 /** Satu rumah: halaman A5. Banyak rumah: A4, dua plat per halaman untuk dipotong. */
 public function render(iterable $houses, string $village, string $district): string {
  $plates = [];
  foreach ($houses as $house) $plates[] = $this->plate($house, $village, $district);
  $perPage = count($plates) > 1 ? 2 : 1;
  $height = self::H * $perPage;
  $objects = [1=>'<< /Type /Catalog /Pages 2 0 R >>', 3=>'<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>'];
  $kids = []; $id = 4;
  foreach (array_chunk($plates, $perPage) as $page) {
   $stream = '';
   foreach ($page as $i => $plate) $stream .= sprintf("q 1 0 0 1 0 %.2F cm\n%sQ\n", $height - self::H * ($i + 1), $plate);
   if ($perPage === 2) $stream .= sprintf("q 0.6 G 0.5 w [6 6] 0 d 0 %.2F m %.2F %.2F l S Q\n", self::H, self::W, self::H);
   $objects[$id] = sprintf('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R >> >> /Contents %d 0 R >>', self::W, $height, $id + 1);
   $objects[$id + 1] = '<< /Length '.strlen($stream)." >>\nstream\n".$stream."\nendstream";
   $kids[] = "$id 0 R"; $id += 2;
  }
  $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.count($kids).' >>';
  ksort($objects);
  $pdf = "%PDF-1.4\n"; $offsets = [];
  foreach ($objects as $n => $body) { $offsets[] = strlen($pdf); $pdf .= "$n 0 obj\n$body\nendobj\n"; }
  $xref = strlen($pdf);
  $pdf .= 'xref'."\n".'0 '.(count($objects) + 1)."\n0000000000 65535 f \n";
  foreach ($offsets as $offset) $pdf .= sprintf("%010d 00000 n \n", $offset);
  return $pdf.'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
 }

 private function plate(object $house, string $village, string $district): string {
  $green = '0.09 0.25 0.18';
  return "$green RG $green rg 8 w 24 24 547.28 371.53 re S 1.5 w 36 36 523.28 347.53 re S\n"
   ."36 303 523.28 80.53 re f 1 g\n"
   .$this->text(mb_strtoupper($village), 30, 345)
   .$this->text($district, 15, 318)
   ."$green rg\n"
   .$this->text('NOMOR RUMAH', 20, 268)
   .$this->text((string) $house->house_number, 170, 120)
   ."36 92 m 559 92 l S\n"
   .$this->text(mb_strtoupper((string) $house->head_name), 26, 57);
 }

 /** Teks rata tengah; ukuran dikecilkan bila melebihi lebar plat. */
 private function text(string $value, float $size, float $y): string {
  $value = (string) mb_convert_encoding($value, 'Windows-1252', 'UTF-8');
  // Lebar karakter Helvetica-Bold (kode 32-126), satuan per 1000.
  static $widths = [278,333,474,556,556,889,722,238,333,333,389,584,278,333,278,278,556,556,556,556,556,556,556,556,556,556,333,333,584,584,584,611,975,722,722,722,722,667,611,778,722,278,556,722,611,833,722,778,667,778,722,667,611,722,667,944,667,667,611,333,278,333,584,556,333,556,611,556,611,556,333,611,611,278,278,556,278,889,611,611,611,611,389,556,333,611,556,778,556,556,500,389,280,389,584];
  $units = 0;
  foreach (str_split($value) as $char) $units += $widths[ord($char) - 32] ?? 667;
  if ($units === 0) return '';
  $size = min($size, 490 * 1000 / $units);
  $escaped = strtr($value, ['\\'=>'\\\\', '('=>'\\(', ')'=>'\\)', "\r"=>' ', "\n"=>' ']);
  return sprintf("BT /F1 %.2F Tf %.2F %.2F Td (%s) Tj ET\n", $size, (self::W - $units * $size / 1000) / 2, $y, $escaped);
 }
}
