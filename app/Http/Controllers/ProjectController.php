<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Halaman utama Portfolio (Public)
    public function index()
    {
        $projects = Project::latest()->get();
        return view('portfolio.index', compact('projects'));
    }

    // Halaman Admin List
    public function adminIndex()
    {
        $projects = Project::latest()->get();
        return view('admin.index', compact('projects'));
    }

    // Form Tambah Project
    public function create()
    {
        return view('admin.create');
    }

    // Simpan Project Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tech_stack' => 'required|string',
            'image' => 'nullable|url',
            'live_url' => 'nullable|url',
            'github_url' => 'nullable|url',
        ]);

        Project::create($validated);
        return redirect()->route('admin.index')->with('success', 'Project berhasil ditambahkan!');
    }

    // Form Edit Project
    public function edit(Project $project)
    {
        return view('admin.edit', compact('project'));
    }

    // Update Project
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tech_stack' => 'required|string',
            'image' => 'nullable|url',
            'live_url' => 'nullable|url',
            'github_url' => 'nullable|url',
        ]);

        $project->update($validated);
        return redirect()->route('admin.index')->with('success', 'Project berhasil diperbarui!');
    }

    // Hapus Project
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.index')->with('success', 'Project berhasil dihapus!');
    }
}
