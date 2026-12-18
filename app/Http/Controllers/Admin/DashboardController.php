<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'unreadCount' => Enquiry::where('is_read', false)->count(),
            'totalCount' => Enquiry::count(),
            'projectCount' => Project::count(),
            'latest' => Enquiry::latest()->limit(5)->get(),
        ]);
    }
}