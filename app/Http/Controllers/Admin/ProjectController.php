<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Project; use Illuminate\Http\Request; use Illuminate\Support\Facades\Storage;
class ProjectController extends Controller {
 public function index(){ $projects=Project::latest()->paginate(10); return view('admin.projects.index',compact('projects')); }
 public function create(){ return view('admin.projects.form',['project'=>new Project]); }
 public function store(Request $r){$d=$r->validate(['title'=>'required|string|max:255','description'=>'required|string','teknologi'=>'nullable|string|max:255','status'=>'required|string|max:50','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']); if($r->hasFile('image'))$d['image']=$r->file('image')->store('projects','public'); Project::create($d); return redirect()->route('admin.projects.index')->with('success','Produk berhasil ditambahkan.');}
 public function edit(Project $project){return view('admin.projects.form',compact('project'));}
 public function update(Request $r,Project $project){$d=$r->validate(['title'=>'required|string|max:255','description'=>'required|string','teknologi'=>'nullable|string|max:255','status'=>'required|string|max:50','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']); if($r->hasFile('image')){if($project->image && !str_starts_with($project->image,'http'))Storage::disk('public')->delete($project->image);$d['image']=$r->file('image')->store('projects','public');} $project->update($d);return redirect()->route('admin.projects.index')->with('success','Produk berhasil diperbarui.');}
 public function destroy(Project $project){if($project->image && !str_starts_with($project->image,'http'))Storage::disk('public')->delete($project->image);$project->delete();return back()->with('success','Produk berhasil dihapus.');}
}
