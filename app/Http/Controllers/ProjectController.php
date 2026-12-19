<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')->orderByDesc('id')->get();

        return view('work.index', [
            'projects' => $projects,
        ]);
    }

    public function show(Project $project)
    {
        $imgDims = null;

        if ($project->image_path) {
            $path = public_path('storage/' . ltrim($project->image_path, '/'));

            if (is_file($path)) {
                $info = getimagesize($path);
                $imgDims = [$info[0], $info[1]];
            }
        }

        return view('work.show', [
            'project' => $project,
            'imgDims' => $imgDims,
            'portrait' => $imgDims !== null && $imgDims[1] > $imgDims[0],
        ]);
    }
}