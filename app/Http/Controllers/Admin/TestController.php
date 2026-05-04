<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{JobPosting, TestSchedule, Application};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{
    public function show(JobPosting $posting)
    {
        $posting->load('testSchedule');

        $qualifiedApps = Application::where('posting_id', $posting->id)
            ->whereIn('status', ['qualified_for_test', 'test_scheduled'])
            ->with('applicantProfile.user')
            ->get();

        return view('admin.tests.show', compact('posting', 'qualifiedApps'));
    }

    public function schedule(Request $request, JobPosting $posting)
{
    $request->validate([
        'test_date' => 'required|date|after_or_equal:today',
        'test_time' => 'required',
        'venue'     => 'nullable|string|max:255',
        'platform'  => 'nullable|string|max:100',
    ]);

    $schedule = TestSchedule::updateOrCreate(
        ['posting_id' => $posting->id],
        [
            'test_date'  => $request->test_date,
            'test_time'  => $request->test_time,
            'venue'      => $request->venue,
            'platform'   => $request->platform,
            'created_by' => Auth::id(),
        ]
    );

    $apps = Application::where('posting_id', $posting->id)
        ->where('status', 'qualified_for_test')
        ->with('applicantProfile.user')
        ->get();

    foreach ($apps as $app) {
        $app->update(['status' => 'test_scheduled', 'updated_by' => Auth::id()]);
        $app->applicantProfile->user->notify(
            new \App\Notifications\TestScheduledNotification($app, $schedule)
        );
    }

    return redirect()->route('admin.tests.show', $posting)
        ->with('success', 'Test scheduled and applicants notified.');
}

    public function cancel(JobPosting $posting)
    {
        $posting->testSchedule?->delete();

        // Revert test_scheduled back to qualified_for_test
        Application::where('posting_id', $posting->id)
            ->where('status', 'test_scheduled')
            ->update(['status' => 'qualified_for_test', 'updated_by' => Auth::id()]);

        return redirect()->route('admin.tests.show', $posting)
            ->with('success', 'Test schedule cancelled.');
    }
}