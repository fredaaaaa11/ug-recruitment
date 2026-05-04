<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Application, JobPosting};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with(['posting', 'applicantProfile.user']);

        if ($request->filled('posting_id')) {
            $query->where('posting_id', $request->posting_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->latest()->paginate(20);
        $postings = JobPosting::orderBy('title')->get(['id', 'title']);
        $statuses = [
            'submitted', 'qualified_for_test', 'test_scheduled',
            'qualified_for_interview', 'interview_scheduled',
            'appointed', 'unsuccessful', 'rejected',
        ];

        return view('admin.applications.index', compact('applications', 'postings', 'statuses'));
    }

    public function show(Application $application)
    {
        $application->load([
            'posting',
            'applicantProfile.user',
            'applicantProfile.education',
            'applicantProfile.qualifications',
            'applicantProfile.employmentHistory',
            'applicantProfile.presentEmployment',
            'applicantProfile.referees',
        ]);

        return view('admin.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:submitted,qualified_for_test,test_scheduled,qualified_for_interview,interview_scheduled,appointed,unsuccessful,rejected',
        ]);

        $application->update([
            'status'     => $request->status,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->back()
            ->with('success', 'Status updated to "' . ucwords(str_replace('_', ' ', $request->status)) . '".');
    }


    public function printForm(Application $application)
{
    $application->load([
        'applicantProfile.children',
        'applicantProfile.education',
        'applicantProfile.qualifications',
        'applicantProfile.employmentHistory',
        'applicantProfile.presentEmployment',
        'applicantProfile.referees',
        'posting',
    ]);

    return view('admin.applications.print', compact('application'));
}
}