<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\{BankDetail, ApplicantProfile};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ProfileController extends Controller
{
    public function show()
    {
        $profile = Auth::user()->applicantProfile()->with([
            'children', 'education', 'qualifications',
            'employmentHistory', 'presentEmployment', 'referees',
        ])->firstOrFail();

        return view('applicant.profile.show', compact('profile'));
    }

    public function edit()
    {
        $profile = Auth::user()->applicantProfile()->with([
            'children', 'education', 'qualifications',
            'employmentHistory', 'presentEmployment', 'referees',
        ])->firstOrFail();

        return view('applicant.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'address'        => 'required|string',
            'phone'          => 'required|string|max:20',
            'marital_status' => 'required|in:Single,Married,Divorced,Widowed',
            'spouse_name'    => 'nullable|string|max:100',
            'additional_info'=> 'nullable|string',
        ]);

        Auth::user()->applicantProfile()->update($validated);
        return redirect()->route('applicant.profile.show')->with('success', 'Profile updated.');
    }

    public function bankDetails()
    {
        $bankDetail = Auth::user()->bankDetail;

        $appointment = Auth::user()->applicantProfile
            ?->applications()
            ->where('status', 'appointed')
            ->with('appointment')
            ->first()
            ?->appointment;

        abort_if(!$appointment?->biographical_activated, 403, 'Not yet activated.');

        return view('applicant.bank-details', compact('bankDetail'));
    }

    public function storeBankDetails(Request $request)
    {
        $validated = $request->validate([
            'bank_name'      => 'required|string|max:100',
            'branch'         => 'required|string|max:100',
            'account_name'   => 'required|string|max:200',
            'account_number' => 'required|string|max:20',
            'sort_code'      => 'nullable|string|max:20',
        ]);

        BankDetail::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('applicant.bank-details')
            ->with('success', 'Bank details saved successfully.');
    }
}