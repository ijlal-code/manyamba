<?php
namespace App\Http\Controllers;
use App\Models\{Card, House, Document, VillageSetting, HomeSection};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Storage};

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
  // The landing page receives only totals, never household or document rows.
  $houseCount = House::count();
  $documentCount = Document::count();
  $hiddenSections = HomeSection::hiddenKeys();
  $customSections = HomeSection::custom()->where('is_hidden',false);
  return compact('settings','cards','houseCount','documentCount','hiddenSections','customSections');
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
 public function houses(Request $request) {
  $q = mb_substr(trim((string) $request->query('q','')), 0, 100);
  $houses = House::when($q, fn($query) => $query->where(fn($query) => $query->where('house_number','like','%'.$q.'%')->orWhere('head_name','like','%'.$q.'%')->orWhere('position','like','%'.$q.'%')))->orderBy('house_number')->paginate(10)->withQueryString();
  return view('houses', compact('houses','q'));
 }
 public function documents(Request $request) {
  $dq = mb_substr(trim((string) $request->query('dq','')), 0, 100);
  $documents = Document::when($dq, fn($query) => $query->where(fn($query) => $query->where('title','like','%'.$dq.'%')->orWhere('description','like','%'.$dq.'%')))->latest()->paginate(10)->withQueryString();
  return view('documents', compact('dq','documents'));
 }
 public function download(Request $request, Document $document) {
  $data = $request->validate(['key'=>'required|string|max:255']);
  if (!Hash::check($data['key'], $document->key_hash)) return back()->withErrors(['key'=>'Kunci dokumen tidak sesuai.']);
  abort_unless(Storage::disk('local')->exists($document->file_path), 404);
  return Storage::disk('local')->download($document->file_path, $document->original_name, ['X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, no-store']);
 }
}
