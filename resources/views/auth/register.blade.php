<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f9fafb;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem 1rem}
        .wrap{width:100%;max-width:560px}
        .logo{width:56px;height:56px;border-radius:50%;background:#FDB913;color:#006B3C;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:16px;margin:0 auto 1rem}
        .head{text-align:center;margin-bottom:1.5rem}
        .head h1{font-size:18px;font-weight:600;color:#111827;margin-bottom:4px}
        .head p{font-size:13px;color:#6b7280}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:2rem;box-shadow:0 1px 3px rgba(0,0,0,0.06)}
        .steps{display:flex;justify-content:space-between;margin-bottom:2rem;position:relative}
        .steps::before{content:'';position:absolute;top:14px;left:10%;right:10%;height:2px;background:#e5e7eb;z-index:0}
        .step{display:flex;flex-direction:column;align-items:center;gap:6px;z-index:1}
        .step-dot{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;background:#e5e7eb;color:#6b7280;transition:all .2s}
        .step-dot.active{background:#006B3C;color:#fff}
        .step-dot.done{background:#006B3C;color:#fff}
        .step-label{font-size:11px;color:#9ca3af}
        .step-label.active{color:#006B3C;font-weight:500}
        .section-title{font-size:13px;font-weight:600;color:#006B3C;text-transform:uppercase;letter-spacing:.04em;margin-bottom:1rem;padding-bottom:6px;border-bottom:1px solid #d1fae5}
        .row{display:grid;gap:12px;margin-bottom:12px}
        .row.col2{grid-template-columns:1fr 1fr}
        .row.col3{grid-template-columns:1fr 1fr 1fr}
        .field{display:flex;flex-direction:column;gap:4px}
        .field label{font-size:12px;color:#4b5563}
        .field input,.field select,.field textarea{border:1px solid #d1d5db;border-radius:8px;padding:9px 12px;font-size:13px;outline:none;width:100%;font-family:sans-serif;background:#fff;color:#111}
        .field input:focus,.field select:focus,.field textarea:focus{border-color:#006B3C}
        .field textarea{resize:vertical;min-height:70px}
        .req{color:#dc2626;margin-left:2px}
        .nav{display:flex;justify-content:space-between;align-items:center;margin-top:1.5rem;padding-top:1rem;border-top:1px solid #f3f4f6}
        .btn-next{background:#006B3C;color:#fff;border:none;padding:9px 24px;border-radius:8px;font-size:13px;font-weight:500;cursor:pointer}
        .btn-next:hover{background:#005530}
        .btn-prev{background:#fff;color:#6b7280;border:1px solid #d1d5db;padding:9px 24px;border-radius:8px;font-size:13px;cursor:pointer}
        .btn-prev:hover{background:#f9fafb}
        .step-info{font-size:12px;color:#9ca3af}
        .error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:1rem}
        .add-btn{background:none;border:1px dashed #006B3C;color:#006B3C;padding:6px 14px;border-radius:6px;font-size:12px;cursor:pointer;margin-top:4px}
        .remove-btn{background:none;border:none;color:#dc2626;font-size:18px;cursor:pointer;padding:0 4px;line-height:1}
        .dynamic-row{display:grid;gap:8px;margin-bottom:8px;align-items:end}
        .login-link{text-align:center;font-size:13px;color:#6b7280;margin-top:1.5rem}
        .login-link a{color:#006B3C;font-weight:500;text-decoration:none}
    </style>
</head>
<body>
<div class="wrap">

    <div class="head">
        <div class="logo">UG</div>
        <h1>Create an Account</h1>
        <p>University of Ghana — Recruitment Portal</p>
    </div>

    <div class="card">

        {{-- Step indicators --}}
        <div class="steps">
            <div class="step">
                <div class="step-dot {{ $step >= 1 ? 'active' : '' }}">1</div>
                <span class="step-label {{ $step == 1 ? 'active' : '' }}">Account</span>
            </div>
            <div class="step">
                <div class="step-dot {{ $step >= 2 ? 'active' : '' }}">2</div>
                <span class="step-label {{ $step == 2 ? 'active' : '' }}">Personal</span>
            </div>
            <div class="step">
                <div class="step-dot {{ $step >= 3 ? 'active' : '' }}">3</div>
                <span class="step-label {{ $step == 3 ? 'active' : '' }}">Education</span>
            </div>
            <div class="step">
                <div class="step-dot {{ $step >= 4 ? 'active' : '' }}">4</div>
                <span class="step-label {{ $step == 4 ? 'active' : '' }}">Employment</span>
            </div>
            <div class="step">
                <div class="step-dot {{ $step >= 5 ? 'active' : '' }}">5</div>
                <span class="step-label {{ $step == 5 ? 'active' : '' }}">Referees</span>
            </div>
        </div>

        @if($errors->any())
    <div class="error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@if(session('error'))
    <div class="error">{{ session('error') }}</div>
@endif

        {{-- STEP 1: Account --}}
        @if($step == 1)
        <form method="POST" action="{{ route('register.account') }}">
            @csrf
            <div class="section-title">Account Details</div>
            <div class="row col2">
                <div class="field">
                    <label>Full Name <span class="req">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Ama Mensah">
                </div>
                <div class="field">
                    <label>Email Address <span class="req">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">
                </div>
            </div>
            <div class="row col2">
                <div class="field">
                    <label>Password <span class="req">*</span></label>
                    <input type="password" name="password" placeholder="Min. 8 characters">
                </div>
                <div class="field">
                    <label>Confirm Password <span class="req">*</span></label>
                    <input type="password" name="password_confirmation" placeholder="Repeat password">
                </div>
            </div>
            <div class="nav">
                <span class="step-info">Step 1 of 5</span>
                <button type="submit" class="btn-next">Continue →</button>
            </div>
        </form>

        {{-- STEP 2: Personal --}}
        @elseif($step == 2)
        <form method="POST" action="{{ route('register.personal') }}">
            @csrf
            <div class="section-title">Personal Particulars</div>
            <div class="row col3">
                <div class="field">
                    <label>Title</label>
                    <select name="title">
                        @foreach(['Mr','Mrs','Miss','Dr','Prof'] as $t)
                            <option {{ old('title') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field" style="grid-column:span 2">
                    <label>Surname (Block Letters) <span class="req">*</span></label>
                    <input type="text" name="surname" value="{{ old('surname') }}" placeholder="SURNAME" style="text-transform:uppercase">
                </div>
            </div>
            <div class="row col2">
                <div class="field">
                    <label>First Names <span class="req">*</span></label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}">
                </div>
                <div class="field">
                    <label>Former Names (if any)</label>
                    <input type="text" name="former_name" value="{{ old('former_name') }}">
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Present Address in Full <span class="req">*</span></label>
                    <textarea name="address">{{ old('address') }}</textarea>
                </div>
            </div>
            <div class="row col2">
                <div class="field">
                    <label>Telephone No. <span class="req">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}">
                </div>
                <div class="field">
                    <label>Date of Birth <span class="req">*</span></label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
                </div>
            </div>
            <div class="row col2">
                <div class="field">
                    <label>Place of Birth <span class="req">*</span></label>
                    <input type="text" name="place_of_birth" value="{{ old('place_of_birth') }}">
                </div>
                <div class="field">
                    <label>Nationality <span class="req">*</span></label>
                    <input type="text" name="nationality" value="{{ old('nationality') }}">
                </div>
            </div>
            <div class="row col2">
                <div class="field">
                    <label>Home Town <span class="req">*</span></label>
                    <input type="text" name="hometown" value="{{ old('hometown') }}">
                </div>
                <div class="field">
                    <label>Marital Status</label>
                    <select name="marital_status">
                        @foreach(['Single','Married','Divorced','Widowed'] as $s)
                            <option {{ old('marital_status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Name of Spouse (if married)</label>
                    <input type="text" name="spouse_name" value="{{ old('spouse_name') }}">
                </div>
            </div>
            <div class="nav">
                <span class="step-info">Step 2 of 5</span>
                <button type="submit" class="btn-next">Continue →</button>
            </div>
        </form>

        {{-- STEP 3: Education --}}
        @elseif($step == 3)
        <form method="POST" action="{{ route('register.education') }}">
            @csrf
            <div class="section-title">Education &amp; Qualifications</div>
            <p style="font-size:12px;color:#6b7280;margin-bottom:12px">Where Educated (Primary / Secondary / University)</p>
            <div id="schools">
                <div class="dynamic-row" style="grid-template-columns:2fr 1fr 1fr 1fr auto">
                    <div class="field"><label>Institution</label><input type="text" name="schools[0][institution]"></div>
                    <div class="field"><label>Level</label>
                        <select name="schools[0][level]">
                            <option>Primary</option><option>Secondary</option><option selected>Tertiary</option><option>Other</option>
                        </select>
                    </div>
                    <div class="field"><label>From</label><input type="date" name="schools[0][from_date]"></div>
                    <div class="field"><label>To</label><input type="date" name="schools[0][to_date]"></div>
                    <div class="field"><label>&nbsp;</label><button type="button" class="remove-btn" onclick="removeRow(this)">×</button></div>
                </div>
            </div>
            <button type="button" class="add-btn" onclick="addSchool()">+ Add Institution</button>

            <div style="margin-top:1.5rem">
                <div class="section-title">Qualifications</div>
                <div id="quals">
                    <div class="dynamic-row" style="grid-template-columns:2fr 2fr 1fr auto">
                        <div class="field"><label>Qualification</label><input type="text" name="qualifications[0][name]" placeholder="e.g. BSc Computer Science"></div>
                        <div class="field"><label>Awarding Institution</label><input type="text" name="qualifications[0][awarding_institution]"></div>
                        <div class="field"><label>Date Obtained</label><input type="date" name="qualifications[0][date]"></div>
                        <div class="field"><label>&nbsp;</label><button type="button" class="remove-btn" onclick="removeRow(this)">×</button></div>
                    </div>
                </div>
                <button type="button" class="add-btn" onclick="addQual()">+ Add Qualification</button>
            </div>

            <div class="nav">
                <span class="step-info">Step 3 of 5</span>
                <button type="submit" class="btn-next">Continue →</button>
            </div>
        </form>

        {{-- STEP 4: Employment --}}
        @elseif($step == 4)
        <form method="POST" action="{{ route('register.employment') }}">
            @csrf
            <div class="section-title">Previous Employment</div>
            <div id="jobs">
                <div class="dynamic-row" style="grid-template-columns:1fr 1fr 1fr 1fr auto;margin-bottom:4px">
                    <div class="field"><label>From</label><input type="date" name="previous_jobs[0][from_date]"></div>
                    <div class="field"><label>To</label><input type="date" name="previous_jobs[0][to_date]"></div>
                    <div class="field"><label>Employer</label><input type="text" name="previous_jobs[0][employer_name]"></div>
                    <div class="field"><label>Position</label><input type="text" name="previous_jobs[0][position]"></div>
                    <div class="field"><label>&nbsp;</label><button type="button" class="remove-btn" onclick="removeRow(this)">×</button></div>
                </div>
            </div>
            <button type="button" class="add-btn" onclick="addJob()">+ Add Employment</button>

            <div style="margin-top:1.5rem">
                <div class="section-title">Present Employment</div>
                <div class="row col2">
                    <div class="field">
                        <label>Date Employed</label>
                        <input type="date" name="present[date_employed]">
                    </div>
                    <div class="field">
                        <label>Employer Name</label>
                        <input type="text" name="present[employer_name]">
                    </div>
                </div>
                <div class="row col2">
                    <div class="field">
                        <label>Position Held</label>
                        <input type="text" name="present[position]">
                    </div>
                    <div class="field">
                        <label>Salary</label>
                        <input type="number" name="present[salary]" placeholder="e.g. 3000">
                    </div>
                </div>
                <div class="row">
                    <div class="field">
                        <label>Employer Address</label>
                        <textarea name="present[employer_address]"></textarea>
                    </div>
                </div>
            </div>

            <div class="nav">
                <span class="step-info">Step 4 of 5</span>
                <button type="submit" class="btn-next">Continue →</button>
            </div>
        </form>

        {{-- STEP 5: Referees --}}
        @elseif($step == 5)
        <form method="POST" action="{{ route('register.referees') }}">
            @csrf
            <div class="section-title">Referees</div>
            <p style="font-size:12px;color:#6b7280;margin-bottom:12px">Provide names and addresses of two referees</p>

            @foreach([0,1] as $i)
            <div style="margin-bottom:1rem;padding:1rem;background:#f9fafb;border-radius:8px;border:1px solid #e5e7eb">
                <p style="font-size:12px;font-weight:600;color:#374151;margin-bottom:8px">Referee {{ $i + 1 }}</p>
                <div class="row col2">
                    <div class="field">
                        <label>Full Name <span class="req">*</span></label>
                        <input type="text" name="referees[{{ $i }}][name]">
                    </div>
                    <div class="field">
                        <label>Address <span class="req">*</span></label>
                        <input type="text" name="referees[{{ $i }}][address]">
                    </div>
                </div>
            </div>
            @endforeach

            <div class="row">
                <div class="field">
                    <label>Additional Information</label>
                    <textarea name="additional_info" placeholder="Any other information you wish to provide..."></textarea>
                </div>
            </div>

            <div class="nav">
                <span class="step-info">Step 5 of 5</span>
                <button type="submit" class="btn-next" style="background:#FDB913;color:#006B3C">Submit Registration</button>
            </div>
        </form>
        @endif

    </div>

    <p class="login-link">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
</div>

<script>
let schoolCount = 1;
let qualCount = 1;
let jobCount = 1;

function addSchool() {
    const i = schoolCount++;
    const div = document.createElement('div');
    div.className = 'dynamic-row';
    div.style.gridTemplateColumns = '2fr 1fr 1fr 1fr auto';
    div.innerHTML = `
        <div class="field"><label>Institution</label><input type="text" name="schools[${i}][institution]"></div>
        <div class="field"><label>Level</label><select name="schools[${i}][level]"><option>Primary</option><option>Secondary</option><option selected>Tertiary</option><option>Other</option></select></div>
        <div class="field"><label>From</label><input type="date" name="schools[${i}][from_date]"></div>
        <div class="field"><label>To</label><input type="date" name="schools[${i}][to_date]"></div>
        <div class="field"><label>&nbsp;</label><button type="button" class="remove-btn" onclick="removeRow(this)">×</button></div>`;
    document.getElementById('schools').appendChild(div);
}

function addQual() {