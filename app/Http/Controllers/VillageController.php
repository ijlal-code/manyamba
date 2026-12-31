<?php
namespace App\Http\Controllers;
use App\Models\{Card, House, Document, VillageSetting, HomeSection};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VillageController extends Controller {
 public function index() {
  return view('home', $this->homeData());
 }
 /** Beranda yang hanya menampilkan satu bagian, untuk cuplikan di panel admin. */
 public function preview(string $section) {
  $known = array_merge(['beranda','kontak'], HomeSection::REMOVABLE, HomeSection::where('is_custom',true)->pluck('key')->all());
  abort_unless(in_array($section,$known,true) && !in_array($section,HomeSection::hiddenKeys(),true),404);
  return response()->view('home', $this->homeData() + ['previewSection' => $section])->header('Cache-Control','private, no-store')->header('X-Robots-Tag','noindex, nofollow');
 }
 private function homeData(): array {
  $settings = VillageSetting::pluck('value','key');
  $cards = Card::orderBy('position')->orderBy('id')->get()->groupBy('category');
  $documentCount = Document::count();
  $hiddenSections = HomeSection::hiddenKeys();
  $customSections = HomeSection::custom()->where('is_hidden',false);
  return compact('settings','cards','documentCount','hiddenSections','customSections');
 }
 /** Halaman khusus nomor rumah; data ini tampil untuk umum, dokumen tidak. */
 public function houses() {
  $cari = $this->houseSearch();
  $houses = $this->houseQuery($cari)->paginate(10, ['*'], 'hal_rumah')->appends($cari !== '' ? ['cari'=>$cari] : []);
  $settings = VillageSetting::pluck('value','key');
  return view('houses', compact('settings','houses','cari'));
 }
 public function houseSuggestions() {
  $cari = $this->houseSearch();
  return response()->json($cari === '' ? [] : $this->houseQuery($cari)->limit(8)->get()->map->only(['house_number','head_name','position']));
 }
 public function housePdf(House $house) {
  return $this->platePdf([$house], 'nomor-rumah-'.(\Illuminate\Support\Str::slug($house->house_number) ?: $house->id).'.pdf');
 }
 public function allHousePdf() {
  $houses = $this->houseQuery($this->houseSearch())->get();
  abort_if($houses->isEmpty(), 404);
  return $this->platePdf($houses, 'nomor-rumah.pdf');
 }
 private function houseSearch(): string {
  $cari = request()->query('cari','');
  return is_string($cari) ? mb_substr(trim($cari), 0, 100) : '';
 }
 private function houseQuery(string $cari) {
  return House::select(['id','house_number','head_name','position'])
   ->when($cari !== '', fn($query) => $query->where(fn($q) => $q->where('head_name','like','%'.$cari.'%')->orWhere('position','like','%'.$cari.'%')->orWhere('house_number','like','%'.$cari.'%')))
   ->orderBy('house_number')->orderBy('id');
 }
 private function platePdf(iterable $houses, string $name) {
  $settings = VillageSetting::pluck('value','key');
  $district = 'Kecamatan '.($settings['kecamatan'] ?? 'Tammerodo Sendana').', Kabupaten '.($settings['kabupaten'] ?? 'Majene');
  $pdf = (new \App\Services\HousePlatePdf)->render($houses, $settings['village_name'] ?? 'Desa Manyamba', $district);
  return response($pdf, 200, ['Content-Type'=>'application/pdf','Content-Disposition'=>'attachment; filename="'.$name.'"','X-Content-Type-Options'=>'nosniff']);
 }
 public function image(Card $card) {
  abort_unless($card->image_path && Storage::disk('public')->exists($card->image_path),404);
  return Storage::disk('public')->response($card->image_path, null, ['X-Content-Type-Options'=>'nosniff','Cache-Control'=>'public, max-age=86400']);
 }
 public function heroImage(string $slide) {
  $keys=['1'=>'hero_image_path','2'=>'hero_slide2_image_path','3'=>'hero_slide3_image_path'];
  abort_unless(isset($keys[$slide]),404);
  $path=VillageSetting::where('key',$keys[$slide])->value('value');
  abort_unless(is_string($path) && preg_match('#^hero-slides/[A-Za-z0-9_-]+\\.(jpg|jpeg|png|webp)$#i',$path) && Storage::disk('public')->exists($path),404);
  return Storage::disk('public')->response($path,null,['X-Content-Type-Options'=>'nosniff','Cache-Control'=>'public, no-cache']);
 }
 public function documents(Request $request) {
  $dq = mb_substr(trim((string) $request->query('dq','')), 0, 100);
  $documents = Document::when($dq, fn($query) => $query->where(fn($query) => $query->where('title','like','%'.$dq.'%')->orWhere('description','like','%'.$dq.'%')))->latest()->paginate(10)->withQueryString();
  return view('documents', compact('dq','documents'));
 }
 public function download(Document $document) {
  abort_unless(Storage::disk('local')->exists($document->file_path), 404);
  return Storage::disk('local')->download($document->file_path, $document->original_name, ['X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, no-store']);
 }
}
