<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
 public function form(){return view('login');}
 public function login(Request $r){$credentials=$r->validate(['email'=>'required|email','password'=>'required|string']); if(Auth::attempt($credentials)){ $r->session()->regenerate(); return redirect()->intended(auth()->user()->role==='admin'?route('admin.index'):route('documents')); } return back()->withErrors(['email'=>'Email atau kata sandi tidak sesuai.'])->onlyInput('email');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('home');}
}
