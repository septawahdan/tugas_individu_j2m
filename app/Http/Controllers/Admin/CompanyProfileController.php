<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\CompanyProfile;use Illuminate\Http\Request;use Illuminate\Support\Facades\Storage;
class CompanyProfileController extends Controller {
 public function edit(){ $profile=CompanyProfile::firstOrCreate([],['name'=>'J2M Custom Jok Motor']);return view('admin.profile.edit',compact('profile')); }
 public function update(Request $r){$profile=CompanyProfile::firstOrCreate([],['name'=>'J2M Custom Jok Motor']);$d=$r->validate(['name'=>'required|string|max:255','tagline'=>'nullable|string|max:255','about'=>'nullable|string','address'=>'nullable|string','phone'=>'nullable|string|max:30','email'=>'nullable|email|max:255','logo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);if($r->hasFile('logo')){if($profile->logo)Storage::disk('public')->delete($profile->logo);$d['logo']=$r->file('logo')->store('company','public');}$profile->update($d);return back()->with('success','Profil perusahaan diperbarui.');}
}
