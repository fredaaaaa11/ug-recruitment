<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\{Application, Appointment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with([
            'application.posting',
            'application.applicantProfile.user',
        ])->latest()->paginate(20);

        return view('admin.appointments.index', compact('appointments'));
    }

   public function appoint(Application $application)
{
    abort_if($application->status === 'appointed', 422, 'Already appointed.');

    $staffId = Appointment::generateStaffId();
    $tempPin = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

    $appointment = Appointment::create([
        'application_id'     => $application->id,
        'generated_staff_id' => $staffId,
        'appointed_by'       => Auth::id(),
        'temp_pin'           => $tempPin,
    ]);

    $application->update([
        'status'     => 'appointed',
        'updated_by' => Auth::id(),
    ]);

    $application->load('applicantProfile.user');
    $user = $application->applicantProfile->user;
    $user->staff_id = $staffId;
    $user->pin = bcrypt($tempPin);
    $user->save();

    // Send appointment notification
    $user->notify(new \App\Notifications\AppointmentMade($appointment, $tempPin));

    return redirect()->route('admin.appointments.index')
        ->with('success', "Appointed. Staff ID: {$staffId} — Temporary PIN: {$tempPin}");
}

public function uploadAssumption(Request $request, \App\Models\Appointment $appointment)
{
    $request->validate([
        'letter' => 'required|file|mimes:pdf|max:5120',
    ]);

    $path = $request->file('letter')->store('assumption_letters', 'public');

    $appointment->update([
        'assumption_letter_path'  => $path,
        'assumption_uploaded_at'  => now(),
    ]);

    return redirect()->back()
        ->with('success', 'Assumption of duty letter uploaded successfully.');
}
public function setEmploymentDetails(Request $request, \App\Models\Appointment $appointment)
{
    $request->validate([
        'department'   => 'required|string|max:255',
        'supervisor'   => 'required|string|max:255',
        'salary_scale' => 'required|string|max:100',
        'salary_notch' => 'required|string|max:100',
    ]);

    $appointment->update([
        'department'            => $request->department,
        'supervisor'            => $request->supervisor,
        'salary_scale'          => $request->salary_scale,
        'salary_notch'          => $request->salary_notch,
        'employment_details_set'=> true,
    ]);

    return redirect()->back()
        ->with('success', 'Employment details set successfully.');
}


public function createUgEmail(\App\Models\Appointment $appointment)
{
    $user = $appointment->application->applicantProfile->user;
    $profile = $appointment->application->applicantProfile;

    // Generate UG email from name
    $firstName  = strtolower(preg_replace('/\s+/', '', $profile->first_name));
    $surname    = strtolower(preg_replace('/\s+/', '', $profile->surname));
    $baseEmail  = "{$firstName}.{$surname}@ug.edu.gh";

    // Check if email exists and add number if needed
    $email = $baseEmail;
    $count = 1;
    while (\App\Models\User::where('email', $email)->exists()) {
        $email = "{$firstName}.{$surname}{$count}@ug.edu.gh";
        $count++;
    }

    $tempPassword = substr(str_shuffle('ABCDEFGHJKMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789'), 0, 8);

    $appointment->update([
        'ug_email'           => $email,
        'ug_temp_password'   => $tempPassword,
        'ug_email_created_at'=> now(),
    ]);

    // Update user's contact info with UG email
    

    return redirect()->back()
        ->with('success', "UG email created: {$email} — Temporary password: {$tempPassword}");
}

}