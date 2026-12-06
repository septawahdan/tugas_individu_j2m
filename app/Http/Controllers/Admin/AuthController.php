<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
 public function showLogin(){return view('admin.auth.login');}
 public function login(Request $r){$d=$r->validate(['email'=>'required|email','password'=>'required|string']);$u=User::where('email',$d['email'])->first();if(!$u||!Hash::check($d['password'],$u->password))return back()->withInput($r->only('email'))->with('error','Email atau password salah.');$r->session()->regenerate();$r->session()->put(['admin_id'=>$u->id,'admin_name'=>$u->name]);return redirect()->intended(route('admin.dashboard'))->with('success','Login berhasil.');}
 public function logout(Request $r){$r->session()->forget(['admin_id','admin_name']);$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('admin.login')->with('success','Berhasil logout.');}
}
