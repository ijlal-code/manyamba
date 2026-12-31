<?php
namespace App\Http\Controllers;
use App\Models\{Card,House,Document,VillageSetting,User,DataAccessKey,HomeSection};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash,Storage};
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
class AdminController extends Controller {
 private array $categories=['profil','pemerintahan','layanan','kesehatan','potensi','dokumentasi'];
 private function validateAdmin(Request $request, array $rules): array {
  return $request->validate($rules,
   ['required'=>':attribute wajib diisi.','string'=>':attribute harus berupa teks.','integer'=>':attribute harus berupa angka bulat.','email'=>':attribute harus berupa alamat email yang valid.','url'=>':attribute harus berupa URL yang valid.','unique'=>':attribute sudah digunakan.','confirmed'=>'Konfirmasi :attribute tidak cocok.','image'=>':attribute harus berupa gambar.','mimes'=>'Format :attribute tidak didukung.','file'=>':attribute harus berupa berkas.','array'=>':attribute tidak valid.','min.string'=>':attribute minimal :min karakter.','max.string'=>':attribute maksimal :max karakter.','min.numeric'=>':attribute minimal :min.','max.numeric'=>':attribute maksimal :max.','max.file'=>'Ukuran :attribute terlalu besar.'],
   ['title'=>'Judul','body'=>'Isi informasi','category'=>'Bagian','position'=>'Urutan','image'=>'Foto','image_url'=>'URL foto','house_number'=>'Nomor rumah','head_name'=>'Nama kepala keluarga','description'=>'Keterangan','file'=>'Berkas','name'=>'Nama','email'=>'Email','password'=>'Kata sandi','access_key'=>'Kunci akses','hero_upload_1'=>'Foto slide 1','hero_upload_2'=>'Foto slide 2','hero_upload_3'=>'Foto slide 3','spreadsheet'=>'File Excel','intro'=>'Pengantar']);
 }
 public function index(Request $r) {
  $tab=$r->query('tab','pengaturan');
  if(!in_array($tab,['pengaturan','card','rumah','dokumen','akun'],true)) $tab='pengaturan';
  $customSections=HomeSection::custom();
  $hiddenSections=HomeSection::hiddenKeys();
  $sections=array_diff(array_merge(['beranda','kontak'],HomeSection::REMOVABLE,$customSections->pluck('key')->all()),$hiddenSections);
  $section=$r->query('section');
  if(!in_array($section,$sections,true)) $section=null;
  $settings=VillageSetting::orderBy('id')->get();
  $settingsByKey=$settings->pluck('value','key');
  $cardCounts=Card::selectRaw('category, COUNT(*) as total')->groupBy('category')->pluck('total','category');
  $cards=Card::where('category',in_array($section,$this->cardCategories(),true)?$section:'__none__')->orderBy('position')->orderBy('id')->paginate(10,['*'],'card_page')->withQueryString();
  $houses=House::orderBy('house_number')->paginate(10,['*'],'house_page')->withQueryString();
  $documents=Document::latest()->paginate(10,['*'],'doc_page')->withQueryString();
  $users=User::where('role','dusun')->orderBy('name')->paginate(10,['*'],'user_page')->withQueryString();
  DataAccessKey::pruneExpired();
  $activeAccess=DataAccessKey::find(1);
  $accessKeyConfigured=(bool)$activeAccess;
  return view('admin.index',compact('tab','section','settings','settingsByKey','cardCounts','cards','houses','documents','users','accessKeyConfigured','activeAccess','customSections','hiddenSections'));
 }
 /** Kategori card: bagian bawaan ditambah bagian buatan admin. */
 private function cardCategories(): array {
  return array_merge($this->categories,HomeSection::where('is_custom',true)->pluck('key')->all());
 }
 public function createSection(Request $r) {
  $data=$this->validateAdmin($r,['title'=>'required|string|max:255','intro'=>'nullable|string|max:3000']);
  $section=HomeSection::create(['key'=>'bagian-'.Str::lower(Str::random(8)),'title'=>$data['title'],'intro'=>$data['intro']??null,'is_custom'=>true]);
  return redirect(route('admin.index',['tab'=>'card']).'#tile-'.$section->key)->with('status','Bagian baru ditambahkan.');
 }
 public function updateSection(Request $r, string $key) {
  $section=HomeSection::where('key',$key)->where('is_custom',true)->firstOrFail();
  $data=$this->validateAdmin($r,['title'=>'required|string|max:255','intro'=>'nullable|string|max:3000']);
  $section->update(['title'=>$data['title'],'intro'=>$data['intro']??null]);
  return redirect()->route('admin.index',['tab'=>'card','section'=>$key])->with('status','Bagian diperbarui.');
 }
 /** Menghapus dari beranda tanpa membuang isinya, sehingga bisa dipulihkan. */
 public function hideSection(string $key) {
  if(in_array($key,HomeSection::REMOVABLE,true)) HomeSection::updateOrCreate(['key'=>$key],['is_hidden'=>true]);
  else HomeSection::where('key',$key)->where('is_custom',true)->firstOrFail()->update(['is_hidden'=>true]);
  return redirect()->route('admin.index',['tab'=>'card'])->with('status','Bagian dihapus dari beranda.');
 }
 public function restoreSection(string $key) {
  HomeSection::where('key',$key)->firstOrFail()->update(['is_hidden'=>false]);
  return redirect(route('admin.index',['tab'=>'card']).'#tile-'.$key)->with('status','Bagian dipulihkan.');
 }
 /** Hanya bagian buatan admin yang sudah dihapus yang bisa dibuang permanen. */
 public function destroySection(string $key) {
  $section=HomeSection::where('key',$key)->where('is_custom',true)->where('is_hidden',true)->firstOrFail();
  $images=Card::where('category',$key)->whereNotNull('image_path')->pluck('image_path')->all();
  DB::transaction(function() use($section,$key) { Card::where('category',$key)->delete(); $section->delete(); });
  Storage::disk('public')->delete($images);
  return redirect()->route('admin.index',['tab'=>'card'])->with('status','Bagian dan isinya dihapus permanen.');
 }
 public function settings(Request $r) {
  $homeKeys=['village_name','hero_title','hero_text','hero_image','hero_slide2_title','hero_slide2_image','hero_slide3_title','hero_slide3_image','intro_text','kecamatan','kabupaten','kode_pos','kode_wilayah','profil_heading','profil_intro','pemerintahan_heading','pemerintahan_intro','layanan_heading','layanan_intro','kesehatan_heading','kesehatan_intro','potensi_heading','potensi_intro','dokumentasi_heading','dokumentasi_intro','rumah_heading','dokumen_heading','address','contact','footer_note'];
  $slots=[1=>'hero_image_path',2=>'hero_slide2_image_path',3=>'hero_slide3_image_path'];
  $allowed=array_diff(array_unique(array_merge($homeKeys,VillageSetting::pluck('key')->all())),array_values($slots));
  $rules=['settings'=>'required|array'];
  foreach($allowed as $key) $rules['settings.'.$key]='sometimes|nullable|string|max:3000';
  foreach($slots as $number=>$pathKey) {
   $rules['hero_upload_'.$number]='nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
   $rules['remove_hero_upload_'.$number]='nullable|boolean';
  }
  $data=$this->validateAdmin($r,$rules);
  $newPaths=[]; $oldPaths=[];
  try {
   DB::transaction(function() use($r,$data,$allowed,$slots,&$newPaths,&$oldPaths) {
    foreach($allowed as $key) if(array_key_exists($key,$data['settings'])) VillageSetting::updateOrCreate(['key'=>$key],['value'=>$data['settings'][$key]]);
    foreach($slots as $number=>$pathKey) {
     $upload='hero_upload_'.$number; $remove='remove_hero_upload_'.$number;
     if(!$r->hasFile($upload) && !$r->boolean($remove)) continue;
     $old=VillageSetting::where('key',$pathKey)->value('value');
     $path=null;
     if($r->hasFile($upload)) {
      $path=$r->file($upload)->store('hero-slides','public');
      if(!$path) throw new \RuntimeException('Foto tidak dapat disimpan.');
      $newPaths[]=$path;
     }
     VillageSetting::updateOrCreate(['key'=>$pathKey],['value'=>$path]);
     if(is_string($old) && preg_match('#^hero-slides/[A-Za-z0-9_-]+\\.(jpg|jpeg|png|webp)$#i',$old)) $oldPaths[]=$old;
    }
   });
  } catch (\Throwable $error) {
   foreach($newPaths as $path) Storage::disk('public')->delete($path);
   throw $error;
  }
  foreach($oldPaths as $path) Storage::disk('public')->delete($path);
  return back()->with('status','Informasi umum diperbarui.');
 }
 public function generateAccessKey() {
  $key=Str::random(40); $expires=now()->addMinutes(30);
  DataAccessKey::updateOrCreate(['id'=>1],['key_hash'=>Hash::make($key),'version'=>(string) Str::uuid(),'expires_at'=>$expires]);
  return response()->json(['key'=>$key,'expires_at'=>$expires->toIso8601String(),'expires_in'=>1800])->header('Cache-Control','private, no-store')->header('Pragma','no-cache');
 }
 public function deleteAccessKey() {
  DataAccessKey::whereKey(1)->delete();
  return redirect()->route('admin.index',['tab'=>'pengaturan'])->with('status','Kunci akses dinonaktifkan. Akun admin dan dusun tetap dapat masuk.');
 }
 public function saveCard(Request $r, ?Card $card=null){$data=$this->validateAdmin($r,['category'=>['required',Rule::in($this->cardCategories())],'title'=>'required|string|max:255','body'=>'nullable|string|max:10000','position'=>'required|integer|min:0|max:9999','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120','image_url'=>'nullable|url:http,https|max:2048','remove_image'=>'nullable|boolean','display_type'=>['nullable',Rule::in(['dropdown','flow'])]]);$card=$card??new Card;$old=$card->image_path;$priorCategory=$card->category;$priorType=$card->display_type;$card->fill(collect($data)->only(['category','title','body','position','image_url'])->all());$card->display_type=$card->category==='layanan'?($data['display_type']??($priorCategory==='layanan'?$priorType:null)??'dropdown'):null;if($r->hasFile('image'))$card->image_path=$r->file('image')->store('village-images','public');elseif($r->boolean('remove_image'))$card->image_path=null;$card->save();if($old && $old!==$card->image_path)Storage::disk('public')->delete($old);return redirect()->route('admin.index',['tab'=>'card','section'=>$card->category])->with('status','Card disimpan.');}
 public function deleteCard(Card $card){if($card->image_path)Storage::disk('public')->delete($card->image_path);$card->delete();return back()->with('status','Card dihapus.');}
 public function saveHouse(Request $r, ?House $house=null){$data=$this->validateAdmin($r,['house_number'=>'required|string|max:100','head_name'=>'required|string|max:255','position'=>'nullable|string|max:255']);($house??new House)->fill($data)->save();return redirect()->route('admin.index',['tab'=>'rumah'])->with('status','Data rumah disimpan.');}
 public function importHouses(Request $r, \App\Services\HouseSpreadsheetImporter $importer) {
  $this->validateAdmin($r,['spreadsheet'=>'required|file|mimes:xlsx|max:2048']);
  $result=$importer->import($r->file('spreadsheet'));
  return redirect()->route('admin.index',['tab'=>'rumah'])->with('status',"Impor selesai: {$result['imported']} data ditambahkan, {$result['skipped']} nomor yang sudah ada dilewati.");
 }
 public function deleteAllHouses(){$total=\App\Models\House::query()->delete();return redirect()->route('admin.index',['tab'=>'rumah'])->with('status',$total.' data rumah dihapus.');}
 public function deleteHouse(House $house){$house->delete();return back()->with('status','Data rumah dihapus.');}
 public function saveDocument(Request $r, ?Document $document=null){$data=$this->validateAdmin($r,['title'=>'required|string|max:255','description'=>'nullable|string|max:3000','file'=>($document?'nullable':'required').'|file|mimes:pdf,doc,docx,xls,xlsx,zip|max:20480']);$document=$document??new Document;$old=$document->file_path;$document->title=$data['title'];$document->description=$data['description']??null;if($r->hasFile('file')){$document->file_path=$r->file('file')->store('protected-documents','local');$document->original_name=basename(str_replace('\\','/',$r->file('file')->getClientOriginalName()));}$document->save();if($old&&$old!==$document->file_path)Storage::disk('local')->delete($old);return redirect()->route('admin.index',['tab'=>'dokumen'])->with('status','Dokumen disimpan.');}
 public function deleteDocument(Document $document){Storage::disk('local')->delete($document->file_path);$document->delete();return back()->with('status','Dokumen dihapus.');}
 public function saveUser(Request $r, ?User $user=null){$data=$this->validateAdmin($r,['name'=>'required|string|max:255','email'=>['required','email','max:255',Rule::unique('users')->ignore($user?->id)],'password'=>($user?'nullable':'required').'|string|min:12|max:255']);$user=$user??new User;if($user->exists && $user->role!=='dusun')abort(403);$user->name=$data['name'];$user->email=$data['email'];$user->role='dusun';if(!empty($data['password']))$user->password=Hash::make($data['password']);$user->save();return redirect()->route('admin.index',['tab'=>'akun'])->with('status','Akun kepala dusun disimpan.');}
 public function deleteUser(User $user){abort_if($user->role!=='dusun'||$user->id===auth()->id(),403);$user->delete();return back()->with('status','Akun dihapus.');}
}
