<?php
namespace App\Services;

use App\Models\House;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use OpenSpout\Common\Entity\Cell\FormulaCell;
use OpenSpout\Reader\XLSX\Options;
use OpenSpout\Reader\XLSX\Reader;
use ZipArchive;

class HouseSpreadsheetImporter {
 private function fail(string $message): never { throw ValidationException::withMessages(['spreadsheet'=>$message]); }
 private function inspectArchive(string $path): void {
  $zip=new ZipArchive;
  if($zip->open($path)!==true) $this->fail('Berkas bukan XLSX yang dapat dibaca.');
  try {
   if($zip->numFiles>512) $this->fail('Berkas memiliki terlalu banyak bagian.');
   $total=0;
   for($i=0;$i<$zip->numFiles;$i++) {
    $stat=$zip->statIndex($i);
    if(!$stat || !isset($stat['name'],$stat['size'])) $this->fail('Struktur XLSX tidak valid.');
    $name=str_replace('\\','/',$stat['name']);
    if(str_starts_with($name,'/') || preg_match('#(^|/)\.\.(/|$)#',$name) || str_contains(strtolower($name),'vbaproject.bin') || str_starts_with(strtolower($name),'xl/externallinks/')) $this->fail('Berkas berisi bagian yang tidak didukung.');
    $size=(int)$stat['size']; $total+=$size;
    if($size>12*1024*1024 || $total>24*1024*1024) $this->fail('Isi XLSX terlalu besar setelah dibuka.');
   }
   if($zip->locateName('[Content_Types].xml')===false || $zip->locateName('xl/workbook.xml')===false) $this->fail('Struktur workbook XLSX tidak lengkap.');
  } finally { $zip->close(); }
 }
 private function normalizeHeader(mixed $value): string {
  if(!is_string($value)) return '';
  return mb_strtolower(trim(preg_replace('/[\s_\-]+/u',' ',$value)));
 }
 private function readCell(array $cells, ?int $index, int $row, string $label): string {
  if($index===null || !isset($cells[$index])) return '';
  $cell=$cells[$index];
  if($cell instanceof FormulaCell) $this->fail("Baris {$row}: {$label} tidak boleh berisi rumus. Salin sebagai nilai terlebih dahulu.");
  $value=$cell->getValue();
  if($value===null) return '';
  if(!is_string($value) && !is_int($value) && !is_float($value)) $this->fail("Baris {$row}: {$label} harus berupa teks atau angka.");
  if(is_float($value) && (!is_finite($value) || floor($value)!==$value || abs($value)>=1e15)) $this->fail("Baris {$row}: simpan {$label} sebagai teks di Excel.");
  return trim((string)$value);
 }
 /** @return array{imported:int,skipped:int} */
 public function import(UploadedFile $file): array {
  if(!class_exists(ZipArchive::class)) $this->fail('Ekstensi PHP zip belum aktif. Aktifkan zip dan XMLReader terlebih dahulu.');
  $path=$file->getRealPath(); if(!$path) $this->fail('Berkas tidak dapat dibaca.');
  $this->inspectArchive($path);
  $options=new Options; $options->SHOULD_PRESERVE_EMPTY_ROWS=true;
  $reader=new Reader($options); $opened=false; $rows=[]; $seen=[]; $headerFound=false; $sheetFound=false;
  try {
   $reader->open($path); $opened=true;
   foreach($reader->getSheetIterator() as $sheet) {
    $sheetFound=true; $columns=[];
    foreach($sheet->getRowIterator() as $rowNumber=>$row) {
     if($rowNumber>5001) $this->fail('Maksimal 5.000 baris data per impor.');
     $cells=$row->getCells();
     if($rowNumber===1) {
      foreach($cells as $index=>$cell) {
       if($cell instanceof FormulaCell) $this->fail('Judul kolom tidak boleh berupa rumus.');
       $header=$this->normalizeHeader($cell->getValue());
       $field=match($header){'nomor rumah','no rumah','house number'=>'house_number','kepala keluarga','nama kepala keluarga','head name'=>'head_name','jabatan','jabatan di desa','position'=>'position',default=>null};
       if($field!==null) {if(isset($columns[$field])) $this->fail('Terdapat judul kolom yang sama.');$columns[$field]=$index;}
      }
      if(!isset($columns['house_number'],$columns['head_name'])) $this->fail('Baris pertama wajib memiliki kolom Nomor Rumah dan Kepala Keluarga.');
      $headerFound=true; continue;
     }
     $number=$this->readCell($cells,$columns['house_number'],$rowNumber,'nomor rumah');
     $name=$this->readCell($cells,$columns['head_name'],$rowNumber,'kepala keluarga');
     $position=$this->readCell($cells,$columns['position']??null,$rowNumber,'jabatan');
     if($number==='' && $name==='' && $position==='') continue;
     if($number==='' || $name==='') $this->fail("Baris {$rowNumber}: nomor rumah dan kepala keluarga wajib diisi.");
     if(mb_strlen($number)>100 || mb_strlen($name)>255 || mb_strlen($position)>255) $this->fail("Baris {$rowNumber}: salah satu nilai terlalu panjang.");
     $key=mb_strtolower($number);
     if(isset($seen[$key])) $this->fail("Baris {$rowNumber}: nomor rumah duplikat di dalam file.");
     $seen[$key]=true;$rows[]=['house_number'=>$number,'head_name'=>$name,'position'=>$position!==''?$position:null];
    }
    break; // Only the first worksheet, as stated in the interface.
   }
  } catch(ValidationException $e) { throw $e; }
    catch(\Throwable $e) { report($e); $this->fail('XLSX tidak dapat dibaca. Periksa format lalu coba lagi.'); }
    finally { if($opened) $reader->close(); }
  if(!$sheetFound || !$headerFound || !$rows) $this->fail('Tidak ada baris data yang dapat diimpor pada lembar pertama.');
  return DB::transaction(function() use($rows) {
   $existing=[];
   foreach(array_chunk(array_column($rows,'house_number'),500) as $chunk) {
    foreach(House::whereIn('house_number',$chunk)->pluck('house_number') as $number) $existing[mb_strtolower($number)]=true;
   }
   $insert=[]; $skipped=0; $now=now();
   foreach($rows as $row){ if(isset($existing[mb_strtolower($row['house_number'])])) {$skipped++;continue;} $row['created_at']=$now;$row['updated_at']=$now;$insert[]=$row; }
   foreach(array_chunk($insert,250) as $chunk) House::insert($chunk);
   return ['imported'=>count($insert),'skipped'=>$skipped];
  });
 }
}
