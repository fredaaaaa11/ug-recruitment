<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Auth::user()->applicantProfile
            ?->applications()->with('posting')->latest()->get();

        return view('applicant.applications.index', compact('applications'));
    }

   public function show(Application $application)
{
    abort_if(
        $application->applicantProfile->user_id !== Auth::id(),
        403
    );

    $application->load([
        'posting.testSchedule',
        'posting.interviewSchedule',
        'interviewScores',
        'appointment',
    ]);

    return view('applicant.applications.show', compact('application'));
}

public function accept(Application $application)
{
    abort_if($application->applicantProfile->user_id !== Auth::id(), 403);
    abort_if($application->status !== 'appointed', 422, 'No appointment to accept.');

    $application->appointment()->update(['accepted_at' => now()]);

    // Issue medical examination request
    $application->appointment()->update(['medical_requested_at' => now()]);

    return redirect()->back()->with('medical', true);
}
}