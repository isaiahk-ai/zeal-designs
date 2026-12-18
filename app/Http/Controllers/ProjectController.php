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
        return view('work.show', [
            'project' => $project,
        ]);
    }
}