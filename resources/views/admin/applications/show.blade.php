<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application — Admin</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f3f4f6;min-height:100vh;display:flex}
        .sidebar{width:220px;background:#1a2e22;min-height:100vh;flex-shrink:0;padding:1.5rem 1rem}
        .sidebar-brand{display:flex;align-items:center;gap:10px;margin-bottom:2rem;padding:0 6px}
        .sidebar-logo{width:36px;height:36px;border-radius:50%;background:#FDB913;color:#1a2e22;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
        .sidebar-title{color:#fff;font-size:13px;font-weight:500}
        .sidebar-section{font-size:10px;color:rgba(255,255,255,0.3);text-transform:uppercase;letter-spacing:.06em;padding:0 8px;margin:1.5rem 0 6px}
        .sidebar a{display:block;padding:8px 10px;border-radius:6px;color:rgba(255,255,255,0.65);text-decoration:none;font-size:13px;margin-bottom:2px}
        .sidebar a:hover,.sidebar a.active{background:rgba(255,255,255,0.1);color:#fff}
        .sidebar-bottom{margin-top:auto;padding-top:2rem}
        .btn-signout{width:100%;background:none;border:1px solid rgba(255,255,255,0.2);color:rgba(255,255,255,0.5);padding:7px;border-radius:6px;font-size:12px;cursor:pointer}
        .content{flex:1;display:flex;flex-direction:column;overflow-x:hidden}
        .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:0 2rem;height:56px;display:flex;align-items:center;justify-content:space-between}
        .topbar h1{font-size:16px;font-weight:600;color:#111827}
        .topbar-actions{display:flex;gap:8px;align-items:center}
        .btn-back{background:#fff;color:#6b7280;border:1px solid #d1d5db;padding:7px 14px;border-radius:6px;font-size:13px;text-decoration:none}
        .main{padding:1.5rem 2rem}
        .grid2{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:1.5rem;margin-bottom:1.25rem}
        .card h2{font-size:12px;font-weight:600;color:#006B3C;text-transform:uppercase;letter-spacing:.05em;margin-bottom:1rem;padding-bottom:6px;border-bottom:1px solid #f0faf5}
        .info-row{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f3f4f6;font-size:13px}
        .info-row:last-child{border-bottom:none}
        .info-label{color:#6b7280}
        .info-value{color:#111827;font-weight:500}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
        .badge-submitted{background:#f3f4f6;color:#374151}
        .badge-qualified_for_test{background:#dbeafe;color:#1d4ed8}
        .badge-test_scheduled{background:#dbeafe;color:#1d4ed8}
        .badge-qualified_for_interview{background:#fef3c7;color:#92400e}
        .badge-interview_scheduled{background:#fef3c7;color:#92400e}
        .badge-appointed{background:#dcfce7;color:#166534}
        .badge-unsuccessful,.badge-rejected{background:#fee2e2;color:#991b1b}
        table{width:100%;border-collapse:collapse}
        th{padding:9px 12px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #e5e7eb}
        td{padding:10px 12px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        .status-form{display:flex;gap:8px;align-items:center}
        .status-form select{border:1px solid #d1d5db;border-radius:6px;padding:7px 10px;font-size:13px;outline:none;color:#111}
        .status-form select:focus{border-color:#006B3C}
        .btn-update{background:#006B3C;color:#fff;border:none;padding:8px 16px;border-radius:6px;font-size:13px;cursor:pointer}
        .btn-update:hover{background:#005530}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.25rem}
        .empty{color:#9ca3af;font-size:13px;font-style:italic}
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo">UG</div>
        <div class="sidebar-title">RPS Admin</div>
    </div>
    <div class="sidebar-section">Overview</div>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <div class="sidebar-section">Recruitment</div>
<a href="{{ route('admin.postings.index') }}" class="{{ request()->routeIs('admin.postings.*') ? 'active' : '' }}">Job Postings</a>
<a href="{{ route('admin.applications.index') }}" class="{{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">Applications</a>
<a href="{{ route('admin.appointments.index') }}" class="{{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">Appointments</a>
<a href="{{ route('admin.bank-details.index') }}" class="{{ request()->routeIs('admin.bank-details.*') ? 'active' : '' }}">Bank Details</a>
    <div class="sidebar-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-signout">Sign out</button>
        </form>
    </div>
</aside>

<div class="content">
    <div class="topbar">
        <h1>Application #{{ $application->id }}</h1>
        <div class="topbar-actions">
            <a href="{{ route('admin.applications.index') }}" class="btn-back">← Back</a>
            <a href="{{ route('admin.applications.print', $application) }}"
   target="_blank"
   style="background:#006B3C;color:#fff;padding:5px 12px;border-radius:5px;font-size:12px;text-decoration:none">
    Print Form
</a>
        </div>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="grid2">

            {{-- Applicant Info --}}
            <div class="card">
                <h2>Applicant</h2>
                <div class="info-row">
                    <span class="info-label">Full Name</span>
                    <span class="info-value">{{ $application->applicantProfile->fullName() }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $application->applicantProfile->user->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone</span>
                    <span class="info-value">{{ $application->applicantProfile->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nationality</span>
                    <span class="info-value">{{ $application->applicantProfile->nationality }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date of Birth</span>
                    <span class="info-value">{{ $application->applicantProfile->date_of_birth->format('d M Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Address</span>
                    <span class="info-value">{{ $application->applicantProfile->address }}</span>
                </div>
            </div>

            {{-- Application Status --}}
            <div class="card">
                <h2>Application</h2>
                <div class="info-row">
                    <span class="info-label">Position</span>
                    <span class="info-value">{{ $application->posting->title }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Department</span>
                    <span class="info-value">{{ $application->posting->department }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Applied</span>
                    <span class="info-value">{{ $application->applied_at->format('d M Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Current Status</span>
                    <span class="badge badge-{{ $application->status }}">
                        {{ ucwords(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>

                @if(auth()->user()->isHeadRps())
                <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #f3f4f6">
                    <p style="font-size:12px;color:#6b7280;margin-bottom:8px">Update Status</p>
                    <form method="POST" action="{{ route('admin.applications.status', $application) }}" class="status-form">
                        @csrf
                        @method('PATCH')
                        <select name="status">
                            @foreach(['submitted','qualified_for_test','test_scheduled','qualified_for_interview','interview_scheduled','appointed','unsuccessful','rejected'] as $s)
                                <option value="{{ $s }}" {{ $application->status === $s ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $s)) }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-update">Update</button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        {{-- Education --}}
        <div class="card">
            <h2>Education</h2>
            @if($application->applicantProfile->education->count() > 0)
            <table>
                <thead>
                    <tr><th>Institution</th><th>Level</th><th>From</th><th>To</th></tr>
                </thead>
                <tbody>
                    @foreach($application->applicantProfile->education as $edu)
                    <tr>
                        <td>{{ $edu->institution }}</td>
                        <td>{{ $edu->level }}</td>
                        <td>{{ $edu->from_date->format('Y') }}</td>
                        <td>{{ $edu->to_date?->format('Y') ?? 'Present' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="empty">No education records.</p>
            @endif
        </div>

        {{-- Qualifications --}}
        <div class="card">
            <h2>Qualifications</h2>
            @if($application->applicantProfile->qualifications->count() > 0)
            <table>
                <thead>
                    <tr><th>Qualification</th><th>Awarding Institution</th><th>Date Obtained</th></tr>
                </thead>
                <tbody>
                    @foreach($application->applicantProfile->qualifications as $q)
                    <tr>
                        <td>{{ $q->qualification }}</td>
                        <td>{{ $q->awarding_institution ?? '—' }}</td>
                        <td>{{ $q->date_obtained->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="empty">No qualifications recorded.</p>
            @endif
        </div>

        {{-- Employment History --}}
        <div class="card">
            <h2>Employment History</h2>
            @if($application->applicantProfile->employmentHistory->count() > 0)
            <table>
                <thead>
                    <tr><th>Employer</th><th>Position</th><th>From</th><th>To</th></tr>
                </thead>
                <tbody>
                    @foreach($application->applicantProfile->employmentHistory as $job)
                    <tr>
                        <td>{{ $job->employer_name }}</td>
                        <td>{{ $job->position }}</td>
                        <td>{{ $job->from_date->format('M Y') }}</td>
                        <td>{{ $job->to_date?->format('M Y') ?? 'Present' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="empty">No employment history.</p>
            @endif
        </div>

        {{-- Referees --}}
        <div class="card">
            <h2>Referees</h2>
            @if($application->applicantProfile->referees->count() > 0)
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                    @foreach($application->applicantProfile->referees as $ref)
                    <div style="background:#f9fafb;border-radius:6px;padding:12px">
                        <p style="font-weight:500;font-size:13px;color:#111827">{{ $ref->name }}</p>
                        <p style="font-size:12px;color:#6b7280;margin-top:4px">{{ $ref->address }}</p>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="empty">No referees recorded.</p>
            @endif
        </div>

    </div>
</div>

</body>
</html>