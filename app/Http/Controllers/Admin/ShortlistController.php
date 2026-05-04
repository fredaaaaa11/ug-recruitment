<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{JobPosting, Application};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShortlistController extends Controller
{
    public function index(JobPosting $posting)
    {
        $posting->load('applications.applicantProfile.user');

        $submitted = $posting->applications->where('status', 'submitted')->values();
        $shortlisted = $posting->applications
            ->whereIn('status', ['qualified_for_test', 'test_scheduled'])
            ->values();

        return view('admin.shortlist.index', compact('posting', 'submitted', 'shortlisted'));
    }

    public function qualify(Request $request, JobPosting $posting)
{
    $request->validate([
        'application_ids'   => 'required|array|min:1',
        'application_ids.*' => 'exists:applications,id',
    ]);

    $count = 0;
    foreach ($request->application_ids as $id) {
        $app = Application::where('id', $id)
            ->where('posting_id', $posting->id)
            ->where('status', 'submitted')
            ->first();

        if ($app) {
            $app->update([
                'status'     => 'qualified_for_test',
                'updated_by' => Auth::id(),
            ]);
            $app->applicantProfile->user->notify(
                new \App\Notifications\QualifiedForTest($app)
            );
            $count++;
        }
    }

    return redirect()->route('admin.shortlist.index', $posting)
        ->with('success', "{$count} applicant(s) shortlisted for test.");
}

    

    public function reject(Request $request, JobPosting $posting)
{
    $request->validate([
        'application_ids'   => 'required|array|min:1',
        'application_ids.*' => 'exists:applications,id',
    ]);

    $count = 0;
    foreach ($request->application_ids as $id) {
        $app = Application::where('id', $id)
            ->where('posting_id', $posting->id)
            ->where('status', 'submitted')
            ->first();

        if ($app) {
            $app->update([
                'status'     => 'unsuccessful',
                'updated_by' => Auth::id(),
            ]);
            $app->applicantProfile->user->notify(
                new \App\Notifications\ApplicationUnsuccessful($app)
            );
            $count++;
        }
    }

    return redirect()->route('admin.shortlist.index', $posting)
        ->with('success', "{$count} applicant(s) marked unsuccessful.");
}

public function autoShortlist(JobPosting $posting)
{
    $posting->load('criteria');

    $submitted = Application::where('posting_id', $posting->id)
        ->where('status', 'submitted')
        ->with([
            'applicantProfile.education',
            'applicantProfile.qualifications',
            'applicantProfile.employmentHistory',
        ])
        ->get();

    $qualified = 0;
    $rejected  = 0;

    foreach ($submitted as $app) {
        if ($posting->isEligible($app->applicantProfile)) {
            $app->update(['status' => 'qualified_for_test', 'updated_by' => Auth::id()]);
            $app->applicantProfile->user->notify(
                new \App\Notifications\QualifiedForTest($app)
            );
            $qualified++;
        } else {
            $app->update(['status' => 'unsuccessful', 'updated_by' => Auth::id()]);
            $app->applicantProfile->user->notify(
                new \App\Notifications\ApplicationUnsuccessful($app)
            );
            $rejected++;
        }
    }

    return redirect()->route('admin.shortlist.index', $posting)
        ->with('success', "{$qualified} qualified, {$rejected} unsuccessful.");
}
}