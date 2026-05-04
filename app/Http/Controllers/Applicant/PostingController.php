<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class PostingController extends Controller
{
    public function index()
    {
        $postings = JobPosting::active()->latest()->get();
        $appliedIds = Auth::user()->applicantProfile
            ?->applications()->pluck('posting_id')->toArray() ?? [];

        return view('applicant.postings.index', compact('postings', 'appliedIds'));
    }

    public function show(JobPosting $posting)
    {
        $alreadyApplied = Auth::user()->applicantProfile
            ?->applications()->where('posting_id', $posting->id)->exists();

        return view('applicant.postings.show', compact('posting', 'alreadyApplied'));
    }

    public function apply(JobPosting $posting)
{
    $profile = Auth::user()->applicantProfile;

    abort_if(
        $profile->applications()->where('posting_id', $posting->id)->exists(),
        422,
        'Already applied.'
    );

    $application = Application::create([
        'applicant_profile_id' => $profile->id,
        'posting_id'           => $posting->id,
        'status'               => 'submitted',
    ]);

    // Send acknowledgement email
    Auth::user()->notify(new \App\Notifications\ApplicationReceived($application));

    return redirect()->route('applicant.applications.index')
        ->with('success', "Application submitted for {$posting->title}.");
}
}