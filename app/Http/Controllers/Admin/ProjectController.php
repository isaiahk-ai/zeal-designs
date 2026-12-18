<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        return view('admin.projects.index', [
            'projects' => Project::orderBy('sort_order')->orderByDesc('id')->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.projects.create', [
            'project' => new Project(),
        ]);
    }

    public function store(StoreProjectRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['image_path'] = $request->file('image')->store('projects', 'public');

        unset($data['image']);

        $project = Project::create($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Project "' . $project->title . '" created.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', [
            'project' => $project,
        ]);
    }

    public function update(StoreProjectRequest $request, Project $project)
    {
        $data = $request->validated();

        unset($data['image']);

        if ($request->hasFile('image')) {
            $this->deleteImage($project);
            $data['image_path'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $this->deleteImage($project);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Project deleted.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function deleteImage(Project $project): void
    {
        if ($project->image_path) {
            Storage::disk('public')->delete($project->image_path);
        }
    }
}