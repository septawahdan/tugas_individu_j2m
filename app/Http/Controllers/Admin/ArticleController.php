<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Article; use Illuminate\Http\Request; use Illuminate\Support\Facades\Storage;
class ArticleController extends Controller {
 public function index(){ $articles=Article::latest()->paginate(10);return view('admin.articles.index',compact('articles')); }
 public function create(){return view('admin.articles.form',['article'=>new Article]);}
 public function store(Request $r){$d=$r->validate(['title'=>'required|string|max:255','content'=>'required|string','published_at'=>'nullable|date','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);if($r->hasFile('image'))$d['image']=$r->file('image')->store('articles','public');Article::create($d);return redirect()->route('admin.articles.index')->with('success','Artikel ditambahkan.');}
 public function edit(Article $article){return view('admin.articles.form',compact('article'));}
 public function update(Request $r,Article $article){$d=$r->validate(['title'=>'required|string|max:255','content'=>'required|string','published_at'=>'nullable|date','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);if($r->hasFile('image')){if($article->image)Storage::disk('public')->delete($article->image);$d['image']=$r->file('image')->store('articles','public');}$article->update($d);return redirect()->route('admin.articles.index')->with('success','Artikel diperbarui.');}
 public function destroy(Article $article){if($article->image)Storage::disk('public')->delete($article->image);$article->delete();return back()->with('success','Artikel dihapus.');}
}
