<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\Gallery;use Illuminate\Http\Request;use Illuminate\Support\Facades\Storage;
class GalleryController extends Controller {
 public function index(){ $galleries=Gallery::latest()->paginate(12);return view('admin.galleries.index',compact('galleries')); }
 public function create(){return view('admin.galleries.form',['gallery'=>new Gallery]);}
 public function store(Request $r){$d=$r->validate(['title'=>'required|string|max:255','description'=>'nullable|string','image'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048']);$d['image']=$r->file('image')->store('galleries','public');Gallery::create($d);return redirect()->route('admin.galleries.index')->with('success','Foto galeri ditambahkan.');}
 public function edit(Gallery $gallery){return view('admin.galleries.form',compact('gallery'));}
 public function update(Request $r,Gallery $gallery){$d=$r->validate(['title'=>'required|string|max:255','description'=>'nullable|string','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);if($r->hasFile('image')){Storage::disk('public')->delete($gallery->image);$d['image']=$r->file('image')->store('galleries','public');}$gallery->update($d);return redirect()->route('admin.galleries.index')->with('success','Galeri diperbarui.');}
 public function destroy(Gallery $gallery){Storage::disk('public')->delete($gallery->image);$gallery->delete();return back()->with('success','Foto dihapus.');}
}
