<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Facades\Hash;
use App\Models\User; use App\Models\RiwayatAktivitas;
class AuthController extends Controller {
 public function show(){ return view('auth.login'); }
 public function login(Request $r){
  $data=$r->validate(['username'=>'required|string','password'=>'required|string']);
  $user=User::where('username',$data['username'])->first();
  if(!$user && filter_var($data['username'],FILTER_VALIDATE_EMAIL)) $user=User::where('email',$data['username'])->first();
  if(!$user || !Hash::check($data['password'],$user->password)){ return back()->withErrors(['username'=>'Username atau password salah.'])->onlyInput('username'); }
  Auth::login($user,$r->boolean('remember')); $r->session()->regenerate();
  RiwayatAktivitas::create(['user_id'=>$user->id,'aktivitas'=>'Login ke sistem','tanggal_aktivitas'=>now()]);
  return redirect()->route('dashboard');
 }
 public function logout(Request $r){ if(Auth::check()) RiwayatAktivitas::create(['user_id'=>Auth::id(),'aktivitas'=>'Logout dari sistem','tanggal_aktivitas'=>now()]); Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect()->route('login'); }
}
