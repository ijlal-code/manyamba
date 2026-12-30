<?php
namespace App\Http\Controllers;
use App\Models\DataAccessKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AccessController extends Controller {
 public function form() { return response()->view('access')->header('Cache-Control','private, no-store')->header('X-Robots-Tag','noindex, nofollow'); }
 public function grant(Request $request) {
  $data=$request->validate(['key'=>'required|string|max:72']);
  DataAccessKey::pruneExpired();
  $access=DataAccessKey::find(1);
  if(!$access || !$access->expires_at || $access->expires_at->lte(now()) || !Hash::check($data['key'],$access->key_hash)) return back()->withErrors(['key'=>'Kunci akses tidak sesuai atau sudah kedaluwarsa.']);
  $request->session()->regenerate();
  $request->session()->put('data_access_version',$access->version);
  $request->session()->put('data_access_expires_at',$access->expires_at->timestamp);
  return redirect()->intended(route('houses.index'));
 }
 public function leave(Request $request) {
  $request->session()->forget(['data_access_version','data_access_expires_at']);$request->session()->regenerate();
  return redirect()->route('home')->with('status','Akses dengan kunci telah ditutup.');
 }
}
