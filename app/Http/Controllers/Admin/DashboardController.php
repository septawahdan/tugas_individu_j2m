<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Article;
use App\Models\Gallery;
class DashboardController extends Controller {
 public function index(){ return view('admin.dashboard', ['projectCount'=>Project::count(),'articleCount'=>Article::count(),'galleryCount'=>Gallery::count()]); }
}
