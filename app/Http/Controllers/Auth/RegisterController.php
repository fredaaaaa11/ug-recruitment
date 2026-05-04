<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ApplicantProfile;
use App\Models\ApplicantEducation;
use App\Models\ApplicantQualification;
use App\Models\ApplicantEmploymentHistory;
use App\Models\ApplicantPresentEmployment;
use App\Models\ApplicantReferee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Log};

class RegisterController extends Controller
{
    public function showStep(Request $request)
    {
        $step = $request->session()->get('register_step', 1);
        return view('auth.register', compact('step'));
    }

    public function storeAccount(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $request->session()->put('register_data.account', $request->only('name', 'email', 'password'));
        $request->session()->put('register_step', 2);
        return redirect()->route('register');
    }

    public function storePersonal(Request $request)
    {
        $request->validate([
            'surname'        => 'required|string|max:100',
            'first_name'     => 'required|string|max:100',
            'address'        => 'required|string',
            'phone'          => 'required|string|max:20',
            'date_of_birth'  => 'required|date|before:today',
            'place_of_birth' => 'required|string|max:100',
            'nationality'    => 'required|string|max:100',
            'hometown'       => 'required|string|max:100',
        ]);

        $request->session()->put('register_data.personal', $request->except('_token'));
        $request->session()->put('register_step', 3);
        return redirect()->route('register');
    }

    public function storeEducation(Request $request)
    {
        $request->session()->put('register_data.education', $request->except('_token'));
        $request->session()->put('register_step', 4);
        return redirect()->route('register');
    }

    public function storeEmployment(Request $request)
    {
        $request->session()->put('register_data.employment', $request->except('_token'));
        $request->session()->put('register_step', 5);
        return redirect()->route('register');
    }

    public function storeReferees(Request $request)
    {
        $request->validate([
            'referees.0.name'    => 'required|string',
            'referees.0.address' => 'required|string',
            'referees.1.name'    => 'required|string',
            'referees.1.address' => 'required|string',
        ]);

        $data = $request->session()->get('register_data', []);
        $data['referees'] = $request->except('_token');

        try {
            DB::transaction(function () use ($data) {
                $account  = $data['account'];
                $personal = $data['personal'];
                $edu      = $data['education'] ?? [];
                $emp      = $data['employment'] ?? [];
                $refs     = $data['referees'];

                // 1. Create user
                $user = User::create([
                    'name'     => $account['name'],
                    'email'    => $account['email'],
                    'password' => Hash::make($account['password']),
                    'role'     => 'applicant',
                ]);

                // 2. Create applicant profile
                $profile = ApplicantProfile::create([
                    'user_id'        => $user->id,
                    'title'          => $personal['title'] ?? 'Mr',
                    'surname'        => strtoupper($personal['surname']),
                    'first_name'     => $personal['first_name'],
                    'former_name'    => $personal['former_name'] ?? null,
                    'address'        => $personal['address'],
                    'phone'          => $personal['phone'],
                    'date_of_birth'  => $personal['date_of_birth'],
                    'place_of_birth' => $personal['place_of_birth'],
                    'nationality'    => $personal['nationality'],
                    'hometown'       => $personal['hometown'],
                    'marital_status' => $personal['marital_status'] ?? 'Single',
                    'spouse_name'    => $personal['spouse_name'] ?? null,
                    'additional_info'=> $refs['additional_info'] ?? null,
                ]);

                // 3. Save education
                foreach ($edu['schools'] ?? [] as $school) {
                    if (empty($school['institution'])) continue;
                    ApplicantEducation::create([
                        'applicant_profile_id' => $profile->id,
                        'institution'          => $school['institution'],
                        'level'                => $school['level'] ?? 'Tertiary',
                        'from_date'            => $school['from_date'],
                        'to_date'              => $school['to_date'] ?? null,
                    ]);
                }

                // 4. Save qualifications
                foreach ($edu['qualifications'] ?? [] as $q) {
                    if (empty($q['name'])) continue;
                    ApplicantQualification::create([
                        'applicant_profile_id' => $profile->id,
                        'qualification'        => $q['name'],
                        'date_obtained'        => $q['date'],
                        'awarding_institution' => $q['awarding_institution'] ?? null,
                    ]);
                }

                // 5. Save previous employment
                foreach ($emp['previous_jobs'] ?? [] as $job) {
                    if (empty($job['employer_name'])) continue;
                    ApplicantEmploymentHistory::create([
                        'applicant_profile_id' => $profile->id,
                        'from_date'            => $job['from_date'],
                        'to_date'              => $job['to_date'] ?? null,
                        'employer_name'        => $job['employer_name'],
                        'employer_address'     => $job['employer_address'] ?? null,
                        'position'             => $job['position'],
                        'salary'               => $job['salary'] ?? null,
                    ]);
                }

                // 6. Save present employment
                $present = $emp['present'] ?? [];
                if (!empty($present['employer_name'])) {
                    ApplicantPresentEmployment::create([
                        'applicant_profile_id' => $profile->id,
                        'date_employed'        => $present['date_employed'],
                        'employer_name'        => $present['employer_name'],
                        'employer_address'     => $present['employer_address'] ?? null,
                        'position'             => $present['position'],
                        'salary'               => $present['salary'] ?? null,
                    ]);
                }

                // 7. Save referees
                foreach ($refs['referees'] as $i => $ref) {
                    if (empty($ref['name'])) continue;
                    ApplicantReferee::create([
                        'applicant_profile_id' => $profile->id,
                        'name'                 => $ref['name'],
                        'address'              => $ref['address'],
                        'order_no'             => $i + 1,
                    ]);
                }

                Auth::login($user);
            });

            request()->session()->forget(['register_data', 'register_step']);
            return redirect()->route('applicant.dashboard')
                ->with('success', 'Registration complete. Welcome!');

        } catch (\Throwable $e) {
            Log::error('Registration failed: ' . $e->getMessage());
            return back()->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }
}