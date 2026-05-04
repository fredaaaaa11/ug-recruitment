@php use Illuminate\Support\Facades\Storage; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f9fafb;min-height:100vh}
        .nav{background:#006B3C;padding:0 2rem;display:flex;align-items:center;justify-content:space-between;height:60px}
        .nav-brand{display:flex;align-items:center;gap:10px}
        .nav-logo{width:36px;height:36px;border-radius:50%;background:#FDB913;color:#006B3C;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
        .nav-title{color:#fff;font-size:14px;font-weight:500}
        .nav-links{display:flex;gap:24px}
        .nav-links a{color:rgba(255,255,255,0.75);text-decoration:none;font-size:13px}
        .nav-links a:hover{color:#fff}
        .nav-user{display:flex;align-items:center;gap:12px}
        .nav-user span{color:rgba(255,255,255,0.75);font-size:13px}
        .btn-logout{background:none;border:1px solid rgba(255,255,255,0.3);color:rgba(255,255,255,0.75);padding:5px 14px;border-radius:6px;font-size:12px;cursor:pointer}
        .main{max-width:100%;padding:2rem 3rem}
        .back{font-size:13px;color:#006B3C;text-decoration:none;display:inline-block;margin-bottom:1.5rem}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:2rem;margin-bottom:1.25rem}
        .card-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:1rem}
        .card-section{background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:1.25rem;margin-bottom:1rem}
        .card-section h3{font-size:12px;font-weight:600;color:#006B3C;text-transform:uppercase;letter-spacing:.04em;margin-bottom:1rem;padding-bottom:6px;border-bottom:1px solid #d1fae5}
        .card-title{font-size:18px;font-weight:600;color:#111827;margin-bottom:6px}
        .card-dept{font-size:13px;color:#6b7280;margin-bottom:1.5rem}
        .status-bar{background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:1rem;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between}
        .status-label{font-size:12px;color:#6b7280}
        .badge{display:inline-block;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:500}
        .badge-submitted{background:#f3f4f6;color:#374151}
        .badge-qualified_for_test{background:#dbeafe;color:#1d4ed8}
        .badge-test_scheduled{background:#dbeafe;color:#1d4ed8}
        .badge-qualified_for_interview{background:#fef3c7;color:#92400e}
        .badge-interview_scheduled{background:#fef3c7;color:#92400e}
        .badge-appointed{background:#dcfce7;color:#166534}
        .badge-unsuccessful{background:#fee2e2;color:#991b1b}
        .badge-rejected{background:#fee2e2;color:#991b1b}
        .info-row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f3f4f6;font-size:13px}
        .info-row:last-child{border-bottom:none}
        .info-label{color:#6b7280}
        .info-value{color:#111827;font-weight:500}
        .timeline{margin-top:1.5rem}
        .timeline h2{font-size:14px;font-weight:600;color:#006B3C;text-transform:uppercase;letter-spacing:.04em;margin-bottom:1rem}
        .timeline-steps{display:flex;gap:0}
        .t-step{flex:1;text-align:center;position:relative}
        .t-step::before{content:'';position:absolute;top:12px;left:50%;right:-50%;height:2px;background:#e5e7eb;z-index:0}
        .t-step:last-child::before{display:none}
        .t-dot{width:24px;height:24px;border-radius:50%;background:#e5e7eb;margin:0 auto 6px;display:flex;align-items:center;justify-content:center;font-size:10px;color:#9ca3af;position:relative;z-index:1}
        .t-dot.done{background:#006B3C;color:#fff}
        .t-dot.current{background:#FDB913;color:#006B3C}
        .t-label{font-size:10px;color:#9ca3af}
        .t-label.done{color:#006B3C}
        .t-label.current{color:#92400e;font-weight:500}
    </style>
</head>
<body>

<nav class="nav">
    <div class="nav-brand">
        <div class="nav-logo">UG</div>
        <span class="nav-title">UG Recruitment Portal</span>
    </div>
    <div class="nav-links">
        <a href="{{ route('applicant.dashboard') }}">Dashboard</a>
        <a href="{{ route('applicant.postings.index') }}">Job Postings</a>
        <a href="{{ route('applicant.applications.index') }}">My Applications</a>
        <a href="{{ route('applicant.bank-details') }}">Bank Details</a>
    </div>
    <div class="nav-user">
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Sign out</button>
        </form>
    </div>
</nav>

<div class="main">
    <a href="{{ route('applicant.applications.index') }}" class="back">← Back to applications</a>

    <div class="card">
        <h1 class="card-title">{{ $application->posting->title }}</h1>
        <p class="card-dept">{{ $application->posting->department }}</p>

        <div class="status-bar">
            <span class="status-label">Current Status</span>
            <span class="badge badge-{{ $application->status }}">
                {{ ucwords(str_replace('_', ' ', $application->status)) }}
            </span>
        </div>

        {{-- Accept appointment --}}
        @if($application->status === 'appointed')
            @php $appointment = $application->appointment; @endphp
            <div style="background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:1.25rem;margin-bottom:1rem">
                <p style="font-size:14px;font-weight:600;color:#065f46;margin-bottom:4px">
                    Congratulations! You have been appointed.
                </p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:1rem">
                    <div style="background:#fff;border:1px solid #a7f3d0;border-radius:6px;padding:10px">
                        <p style="font-size:11px;color:#6b7280;margin-bottom:2px">Staff ID</p>
                        <p style="font-size:15px;font-weight:700;color:#006B3C;font-family:monospace">
                            {{ $appointment?->generated_staff_id }}
                        </p>
                    </div>
                    <div style="background:#fff;border:1px solid #a7f3d0;border-radius:6px;padding:10px">
                        <p style="font-size:11px;color:#6b7280;margin-bottom:2px">Temporary PIN</p>
                        <p style="font-size:15px;font-weight:700;color:#006B3C;font-family:monospace">
                            {{ $appointment?->temp_pin ?? '—' }}
                        </p>
                    </div>
                </div>
                <p style="font-size:12px;color:#6b7280;margin-bottom:1rem">
                    Use your Staff ID and PIN to log in as staff. Please keep these safe.
                </p>
                @if($appointment?->accepted_at)
                    <p style="font-size:13px;color:#166534;font-weight:500">
                        ✓ You accepted this appointment on {{ $appointment->accepted_at->format('d F Y') }}
                    </p>
                @else
                    <form method="POST" action="{{ route('applicant.applications.accept', $application) }}">
                        @csrf
                        <button type="submit"
                            style="background:#006B3C;color:#fff;border:none;padding:9px 24px;border-radius:6px;font-size:13px;font-weight:500;cursor:pointer"
                            onclick="return confirm('Accept this appointment?')">
                            Accept Appointment
                        </button>
                    </form>
                @endif
            </div>
        @endif

        <div class="card-grid">

            {{-- Left column --}}
            <div>
                <div class="card-section">
                    <h3>Application Details</h3>
                    <div class="info-row">
                        <span class="info-label">Reference</span>
                        <span class="info-value">#{{ $application->id }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date Applied</span>
                        <span class="info-value">{{ $application->applied_at->format('d F Y') }}</span>
                    </div>
                    @if($application->posting->deadline)
                    <div class="info-row">
                        <span class="info-label">Deadline</span>
                        <span class="info-value">{{ $application->posting->deadline->format('d F Y') }}</span>
                    </div>
                    @endif
                </div>

                {{-- Test Schedule --}}
                @if(in_array($application->status, ['qualified_for_test', 'test_scheduled']))
                    @php $testSchedule = $application->posting->testSchedule; @endphp
                    @if($testSchedule)
                    <div class="card-section" style="background:#eff6ff;border-color:#bfdbfe">
                        <h3 style="color:#1d4ed8;border-color:#bfdbfe">Aptitude Test Details</h3>
                        <div class="info-row">
                            <span class="info-label">Date</span>
                            <span class="info-value">{{ $testSchedule->test_date->format('l, d F Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Time</span>
                            <span class="info-value">{{ $testSchedule->test_time }}</span>
                        </div>
                        @if($testSchedule->venue)
                        <div class="info-row">
                            <span class="info-label">Venue</span>
                            <span class="info-value">{{ $testSchedule->venue }}</span>
                        </div>
                        @endif
                        @if($testSchedule->platform)
                        <div class="info-row">
                            <span class="info-label">Platform</span>
                            <span class="info-value">{{ $testSchedule->platform }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
                @endif

                {{-- Interview Schedule --}}
                @if(in_array($application->status, ['qualified_for_interview', 'interview_scheduled']))
                    @php $interviewSchedule = $application->posting->interviewSchedule; @endphp
                    @if($interviewSchedule)
                    <div class="card-section" style="background:#fffbeb;border-color:#fcd34d">
                        <h3 style="color:#92400e;border-color:#fcd34d">Interview Details</h3>
                        <div class="info-row">
                            <span class="info-label">Date</span>
                            <span class="info-value">{{ $interviewSchedule->interview_date->format('l, d F Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Time</span>
                            <span class="info-value">{{ $interviewSchedule->interview_time }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Venue</span>
                            <span class="info-value">{{ $interviewSchedule->venue }}</span>
                        </div>
                    </div>
                    @endif
                @endif

                {{-- Assumption Letter --}}
                @if(isset($appointment) && $appointment?->assumption_letter_path)
                <div class="card-section">
                    <h3>Assumption of Duty Letter</h3>
                    <p style="font-size:13px;color:#374151;margin-bottom:1rem">
                        Your assumption of duty letter has been uploaded.
                    </p>
                    <a href="{{ Storage::url($appointment->assumption_letter_path) }}"
                       target="_blank"
                       style="background:#006B3C;color:#fff;padding:8px 20px;border-radius:6px;font-size:13px;text-decoration:none;display:inline-block">
                        Download Letter
                    </a>
                    <p style="font-size:11px;color:#9ca3af;margin-top:6px">
                        Uploaded on {{ $appointment->assumption_uploaded_at->format('d F Y') }}
                    </p>
                </div>
                @endif
            </div>

            {{-- Right column --}}
            <div>
                {{-- Interview Score --}}
                @if(in_array($application->status, ['interview_scheduled', 'appointed', 'unsuccessful', 'rejected']))
                    @php $avgScore = $application->interviewScores->avg('score'); @endphp
                    @if($avgScore !== null)
                    <div class="card-section">
                        <h3>Interview Score</h3>
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px">
                            <span style="font-size:32px;font-weight:700;color:#006B3C">
                                {{ number_format($avgScore, 1) }}
                            </span>
                            <span style="font-size:13px;color:#6b7280">out of 100</span>
                        </div>
                        <div style="background:#e5e7eb;border-radius:20px;height:8px;overflow:hidden;margin-bottom:6px">
                            <div style="width:{{ $avgScore }}%;background:#006B3C;height:8px;border-radius:20px"></div>
                        </div>
                        <p style="font-size:11px;color:#6b7280">
                            Average from {{ $application->interviewScores->count() }} panel member(s)
                        </p>
                    </div>
                    @endif
                @endif

                {{-- Employee Record --}}
                @if(isset($appointment) && $appointment?->biographical_activated)
                <div class="card-section">
                    <h3>Employee Record</h3>
                    <p style="font-size:13px;color:#065f46;margin-bottom:8px">
                        Your biographical records and service record have been activated.
                    </p>
                    @if($appointment?->service_record_created)
                        <p style="font-size:12px;color:#166534;margin-bottom:8px">✓ Service record created</p>
                    @endif
                    @if($appointment?->employment_details_set)
                        <div class="info-row">
                            <span class="info-label">Department</span>
                            <span class="info-value">{{ $appointment->department }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Supervisor</span>
                            <span class="info-value">{{ $appointment->supervisor }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Salary Scale</span>
                            <span class="info-value">{{ $appointment->salary_scale }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Salary Notch</span>
                            <span class="info-value">{{ $appointment->salary_notch }}</span>
                        </div>
                    @else
                        <p style="font-size:12px;color:#9ca3af">Employment details not yet assigned.</p>
                    @endif
                </div>
                @endif

                {{-- Medical Examination --}}
                @if(isset($appointment) && $appointment?->accepted_at)
                <div class="card-section" style="background:#fffbeb;border-color:#fcd34d">
                    <h3 style="color:#92400e;border-color:#fcd34d">Medical Examination</h3>
                    <p style="font-size:13px;color:#78350f;margin-bottom:8px">
                        Please visit the University Health Services and present this notification.
                    </p>
                    <div style="background:#fff;border:1px solid #fcd34d;border-radius:6px;padding:10px;font-size:13px;color:#92400e">
                        <strong>UG Health Services</strong><br>
                        Reference: {{ $appointment->generated_staff_id }}
                    </div>
                </div>
                @endif


                {{-- UG Email --}}
@if(isset($appointment) && $appointment?->ug_email)
<div class="card-section">
    <h3>UG Email Account</h3>
    <div class="info-row">
        <span class="info-label">UG Email</span>
        <span class="info-value">{{ $appointment->ug_email }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Temporary Password</span>
        <span class="info-value" style="font-family:monospace">{{ $appointment->ug_temp_password }}</span>
    </div>
    <p style="font-size:11px;color:#9ca3af;margin-top:8px">
        Please change your password after first login.
    </p>
</div>
@endif
            </div>

        </div>

        {{-- Progress timeline --}}
        @php
            $stages = ['submitted','qualified_for_test','qualified_for_interview','appointed'];
            $statusMap = [
                'submitted'               => 0,
                'qualified_for_test'      => 1,
                'test_scheduled'          => 1,
                'qualified_for_interview' => 2,
                'interview_scheduled'     => 2,
                'appointed'               => 3,
                'unsuccessful'            => -1,
                'rejected'                => -1,
            ];
            $currentIndex = $statusMap[$application->status] ?? 0;
        @endphp

        <div class="timeline">
            <h2>Application Progress</h2>
            <div class="timeline-steps">
                @foreach($stages as $i => $stage)
                @php
    $isDone = $i < $currentIndex || ($currentIndex === 3 && $i === 3);
    $isCurrent = $i === $currentIndex && $currentIndex !== 3;
@endphp
                <div class="t-step">
                    <div class="t-dot {{ $isDone ? 'done' : ($isCurrent ? 'current' : '') }}">
                        {{ $isDone ? '✓' : $i+1 }}
                    </div>
                    <div class="t-label {{ $isDone ? 'done' : ($isCurrent ? 'current' : '') }}">
                        {{ ucwords(str_replace('_', ' ', $stage)) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

</body>
</html>