<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{JobPosting, Application};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_postings'     => JobPosting::count(),
            'active_postings'    => JobPosting::where('status', 'active')->count(),
            'total_applications' => Application::count(),
            'pending'            => Application::where('status', 'submitted')->count(),
        ];

        $recentApplications = Application::with(['posting', 'applicantProfile.user'])
            ->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentApplications'));
    }
}