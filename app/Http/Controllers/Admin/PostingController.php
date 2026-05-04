<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostingController extends Controller
{
    public function index()
    {
        $postings = JobPosting::withCount('applications')->latest()->paginate(20);
        return view('admin.postings.index', compact('postings'));
    }

    public function create()
    {
        return view('admin.postings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'department'       => 'required|string|max:255',
            'description'      => 'required|string',
            'responsibilities' => 'nullable|string',
            'deadline'         => 'nullable|date|after:today',
            'status'           => 'required|in:draft,active,closed',
        ]);

        JobPosting::create([
            ...$validated,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.postings.index')
            ->with('success', 'Posting created successfully.');
    }

   public function show(JobPosting $posting)
{
    $posting->load(['criteria', 'applications.applicantProfile.user', 'testSchedule', 'interviewSchedule']);
    return view('admin.postings.show', compact('posting'));
}

    public function edit(JobPosting $posting)
    {
        return view('admin.postings.edit', compact('posting'));
    }

    public function update(Request $request, JobPosting $posting)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'department'       => 'required|string|max:255',
            'description'      => 'required|string',
            'responsibilities' => 'nullable|string',
            'deadline'         => 'nullable|date',
            'status'           => 'required|in:draft,active,closed',
        ]);

        $posting->update($validated);

        return redirect()->route('admin.postings.show', $posting)
            ->with('success', 'Posting updated.');
    }

    public function destroy(JobPosting $posting)
    {
        $posting->delete();
        return redirect()->route('admin.postings.index')
            ->with('success', 'Posting deleted.');
    }

    public function storeCriteria(Request $request, JobPosting $posting)
{
    $request->validate([
        'field'    => 'required|string',
        'operator' => 'required|in:=,>=,<=,contains',
        'value'    => 'required|string',
    ]);

    $posting->criteria()->create($request->only('field', 'operator', 'value'));

    return redirect()->route('admin.postings.show', $posting)
        ->with('success', 'Criterion added.');
}

public function destroyCriteria(JobPosting $posting, \App\Models\PostingCriteria $criterion)
{
    $criterion->delete();
    return redirect()->route('admin.postings.show', $posting)
        ->with('success', 'Criterion removed.');
}
}