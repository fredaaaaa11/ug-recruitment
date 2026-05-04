<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{JobPosting, InterviewSchedule, Application};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\InterviewScore;

class InterviewController extends Controller
{
    public function show(JobPosting $posting)
    {
        $posting->load('interviewSchedule');

        $qualifiedApps = Application::where('posting_id', $posting->id)
            ->whereIn('status', ['qualified_for_interview', 'interview_scheduled'])
            ->with('applicantProfile.user')
            ->get();

        return view('admin.interviews.show', compact('posting', 'qualifiedApps'));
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
            ->where('status', 'test_scheduled')
            ->first();

        if ($app) {
            $app->update([
                'status'     => 'qualified_for_interview',
                'updated_by' => Auth::id(),
            ]);
            $app->applicantProfile->user->notify(
                new \App\Notifications\QualifiedForInterview($app)
            );
            $count++;
        }
    }

    return redirect()->route('admin.interviews.show', $posting)
        ->with('success', "{$count} applicant(s) qualified for interview.");
}

public function schedule(Request $request, JobPosting $posting)
{
    $request->validate([
        'interview_date' => 'required|date|after_or_equal:today',
        'interview_time' => 'required',
        'venue'          => 'required|string|max:255',
    ]);

    $schedule = InterviewSchedule::updateOrCreate(
        ['posting_id' => $posting->id],
        [
            'interview_date' => $request->interview_date,
            'interview_time' => $request->interview_time,
            'venue'          => $request->venue,
            'created_by'     => Auth::id(),
        ]
    );

    $apps = Application::where('posting_id', $posting->id)
        ->where('status', 'qualified_for_interview')
        ->with('applicantProfile.user')
        ->get();

    foreach ($apps as $app) {
        $app->update(['status' => 'interview_scheduled', 'updated_by' => Auth::id()]);
        $app->applicantProfile->user->notify(
            new \App\Notifications\InterviewScheduledNotification($app, $schedule)
        );
    }

    return redirect()->route('admin.interviews.show', $posting)
        ->with('success', 'Interview scheduled and candidates notified.');
}

    public function cancel(JobPosting $posting)
    {
        $posting->interviewSchedule?->delete();

        Application::where('posting_id', $posting->id)
            ->where('status', 'interview_scheduled')
            ->update(['status' => 'qualified_for_interview', 'updated_by' => Auth::id()]);

        return redirect()->route('admin.interviews.show', $posting)
            ->with('success', 'Interview schedule cancelled.');
    }

   

    public function scoreForm(Application $application)
{
    $existing = InterviewScore::where('application_id', $application->id)
        ->where('panel_member_id', Auth::id())
        ->first();

    $application->load('posting', 'applicantProfile.user');
    return view('admin.interviews.score', compact('application', 'existing'));
}

public function storeScore(Request $request, Application $application)
{
    $request->validate([
        'score'   => 'required|numeric|min:0|max:100',
        'remarks' => 'nullable|string',
    ]);

    InterviewScore::updateOrCreate(
        ['application_id' => $application->id, 'panel_member_id' => Auth::id()],
        ['score' => $request->score, 'remarks' => $request->remarks]
    );

    return redirect()->route('admin.interviews.results', $application->posting)
        ->with('success', 'Score recorded successfully.');
}

public function results(JobPosting $posting)
{
    $applications = Application::where('posting_id', $posting->id)
        ->whereIn('status', ['interview_scheduled', 'appointed', 'unsuccessful'])
        ->with(['applicantProfile.user', 'interviewScores.panelMember'])
        ->get()
        ->map(function ($app) {
            $app->avg_score = $app->interviewScores->avg('score');
            return $app;
        })
        ->sortByDesc('avg_score')
        ->values();

    return view('admin.interviews.results', compact('posting', 'applications'));
}
}