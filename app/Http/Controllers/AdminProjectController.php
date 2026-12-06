<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminProjectController extends Controller
{
    // Menampilkan semua project
    public function index()
    {
        $projects = Project::latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    // Menampilkan form tambah project
    public function create()
    {
        return view('admin.projects.create');
    }

    // Menyimpan project baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi' => 'nullable|string',
            'status' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $project = new Project();

        $project->title = $request->title;
        $project->description = $request->description;
        $project->teknologi = $request->teknologi;
        $project->status = $request->status;

        // Upload gambar
        if ($request->hasFile('image')) {
            $imageName = $request->file('image')->hashName();

            $request->file('image')->move(
                public_path('images'),
                $imageName
            );

            $project->image = $imageName;
        }

        $project->save();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil ditambahkan!');
    }

    // Menampilkan detail project
    public function show(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.show', compact('project'));
    }

    // Menampilkan form edit project
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.edit', compact('project'));
    }

    // Memperbarui data project
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi' => 'nullable|string',
            'status' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $project = Project::findOrFail($id);

        $project->title = $request->title;
        $project->description = $request->description;
        $project->teknologi = $request->teknologi;
        $project->status = $request->status;

        // Mengganti gambar lama
        if ($request->hasFile('image')) {

            if (
                $project->image &&
                file_exists(public_path('images/' . $project->image))
            ) {
                unlink(public_path('images/' . $project->image));
            }

            $imageName = $request->file('image')->hashName();

            $request->file('image')->move(
                public_path('images'),
                $imageName
            );

            $project->image = $imageName;
        }

        $project->save();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil diperbarui!');
    }

    // Menghapus project
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        if (
            $project->image &&
            file_exists(public_path('images/' . $project->image))
        ) {
            unlink(public_path('images/' . $project->image));
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil dihapus!');
    }

    public function exportPdf()
{
    $project = Project::all();

    $pdf = Pdf::loadView('admin.projects.pdf', compact('project'))
        ->setPaper('A4', 'landscape');

    return $pdf->stream('projects.pdf');
}

public function exportPdfById($id)
{
    $project = Project::findOrFail($id);

    $pdf = Pdf::loadView(
        'admin.projects.pdf_single',
        compact('project')
    )->setPaper('A4', 'portrait');

    return $pdf->stream('laporan-project-' . $project->id . '.pdf');
}

}