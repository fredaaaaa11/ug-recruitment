<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Schedule — {{ $posting->title }}</title>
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
        .topbar-actions{display:flex;gap:8px}
        .btn-back{background:#fff;color:#6b7280;border:1px solid #d1d5db;padding:7px 14px;border-radius:6px;font-size:13px;text-decoration:none}
        .main{padding:1.5rem 2rem}
        .grid2{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:1.5rem}
        .card h2{font-size:12px;font-weight:600;color:#006B3C;text-transform:uppercase;letter-spacing:.05em;margin-bottom:1rem;padding-bottom:6px;border-bottom:1px solid #f0faf5}
        .field{margin-bottom:1rem}
        .field label{display:block;font-size:12px;color:#374151;font-weight:500;margin-bottom:4px}
        .field input{width:100%;border:1px solid #d1d5db;border-radius:6px;padding:8px 12px;font-size:13px;outline:none;color:#111}
        .field input:focus{border-color:#006B3C}
        .row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .btn-save{background:#006B3C;color:#fff;border:none;padding:9px 22px;border-radius:6px;font-size:13px;font-weight:500;cursor:pointer}
        .btn-save:hover{background:#005530}
        .btn-cancel-schedule{background:#fff;color:#dc2626;border:1px solid #fca5a5;padding:9px 18px;border-radius:6px;font-size:13px;cursor:pointer}
        .btn-cancel-schedule:hover{background:#fef2f2}
        .scheduled-box{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:1.25rem}
        .scheduled-box h3{font-size:14px;font-weight:600;color:#065f46;margin-bottom:1rem}
        .info-row{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #d1fae5;font-size:13px}
        .info-row:last-child{border-bottom:none}
        .info-label{color:#065f46}
        .info-value{color:#111827;font-weight:500}
        .section{background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;margin-bottom:1.5rem}
        .section-head{padding:1rem 1.5rem;border-bottom:1px solid #e5e7eb;background:#f9fafb;display:flex;justify-content:space-between;align-items:center}
        .section-head h3{font-size:14px;font-weight:600;color:#111827}
        .section-head p{font-size:12px;color:#6b7280}
        table{width:100%;border-collapse:collapse}
        th{padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #e5e7eb}
        td{padding:12px 14px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
        .badge-qualified_for_interview{background:#fef3c7;color:#92400e}
        .badge-interview_scheduled{background:#dcfce7;color:#166534}
        .badge-test_scheduled{background:#dbeafe;color:#1d4ed8}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
        .empty{text-align:center;padding:2.5rem;color:#9ca3af;font-size:13px}
        .req{color:#dc2626;margin-left:2px}
        .form-actions{padding:1rem 1.5rem;border-top:1px solid #e5e7eb;display:flex;gap:8px}
        .btn-qualify{background:#006B3C;color:#fff;border:none;padding:8px 20px;border-radius:6px;font-size:13px;font-weight:500;cursor:pointer}
        .btn-qualify:hover{background:#005530}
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
        <h1>Interview Schedule — {{ $posting->title }}</h1>
        <div class="topbar-actions">
            <a href="{{ route('admin.postings.show', $posting) }}" class="btn-back">← Back to Posting</a>
        </div>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="grid2">

            {{-- Schedule form or current schedule --}}
            <div class="card">
                <h2>{{ $posting->interviewSchedule ? 'Current Schedule' : 'Schedule Interview' }}</h2>

                @if($posting->interviewSchedule)
                    <div class="scheduled-box">
                        <h3>Interview Scheduled</h3>
                        <div class="info-row">
                            <span class="info-label">Date</span>
                            <span class="info-value">{{ $posting->interviewSchedule->interview_date->format('l, d F Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Time</span>
                            <span class="info-value">{{ $posting->interviewSchedule->interview_time }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Venue</span>
                            <span class="info-value">{{ $posting->interviewSchedule->venue }}</span>
                        </div>
                    </div>

                    <div style="margin-top:1rem">
                        <form method="POST" action="{{ route('admin.interviews.cancel', $posting) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-cancel-schedule"
                                onclick="return confirm('Cancel this interview schedule?')">
                                Cancel Schedule
                            </button>
                        </form>
                    </div>

                @else
                    <form method="POST" action="{{ route('admin.interviews.schedule', $posting) }}">
                        @csrf
                        <div class="row2">
                            <div class="field">
                                <label>Interview Date <span class="req">*</span></label>
                                <input type="date" name="interview_date" value="{{ old('interview_date') }}" min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="field">
                                <label>Interview Time <span class="req">*</span></label>
                                <input type="time" name="interview_time" value="{{ old('interview_time') }}">
                            </div>
                        </div>
                        <div class="field">
                            <label>Venue <span class="req">*</span></label>
                            <input type="text" name="venue" value="{{ old('venue') }}" placeholder="e.g. Senate House, Legon">
                        </div>
                        <button type="submit" class="btn-save">Schedule Interview</button>
                    </form>
                @endif
            </div>

            {{-- Summary --}}
            <div class="card">
                <h2>Summary</h2>
                <div class="info-row" style="border-bottom:1px solid #f3f4f6">
                    <span style="color:#6b7280;font-size:13px">Qualified for Interview</span>
                    <span style="font-weight:600;font-size:15px;color:#92400e">
                        {{ $qualifiedApps->where('status','qualified_for_interview')->count() }}
                    </span>
                </div>
                <div class="info-row" style="border-bottom:none;margin-top:8px">
                    <span style="color:#6b7280;font-size:13px">Interview Scheduled</span>
                    <span style="font-weight:600;font-size:15px;color:#166534">
                        {{ $qualifiedApps->where('status','interview_scheduled')->count() }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Qualify from test -- pick who passed the test --}}
        @php
            $testDone = \App\Models\Application::where('posting_id', $posting->id)
                ->where('status', 'test_scheduled')->with('applicantProfile.user')->get();
        @endphp

        @if($testDone->count() > 0)
        <div class="section" style="margin-bottom:1.5rem">
            <div class="section-head">
                <div>
                    <h3>Passed the Test</h3>
                    <p>Select applicants who passed the aptitude test to qualify for interview</p>
                </div>
            </div>
            <form id="qualify-form">
                @csrf
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px"><input type="checkbox" id="check-all"></th>
                            <th>Applicant</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($testDone as $app)
                        <tr>
                            <td><input type="checkbox" name="application_ids[]" value="{{ $app->id }}" class="app-check"></td>
                            <td style="font-weight:500;color:#111827">{{ $app->applicantProfile->fullName() }}</td>
                            <td>{{ $app->applicantProfile->user->email }}</td>
                            <td>{{ $app->applicantProfile->phone }}</td>
                            <td><span class="badge badge-test_scheduled">Test Scheduled</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="form-actions">
                    <button type="button" class="btn-qualify"
                        onclick="submitQualify('{{ route('admin.interviews.qualify', $posting) }}')">
                        Qualify Selected for Interview
                    </button>
                </div>
            </form>
        </div>
        @endif

        {{-- Qualified for interview list --}}
        <div class="section">
            <div class="section-head">
                <div>
                    <h3>Qualified for Interview</h3>
                    <p>Applicants who passed the test and are scheduled for interview</p>
                </div>
            </div>

            @if($qualifiedApps->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($qualifiedApps as $app)
                    <tr>
                        <td style="font-weight:500;color:#111827">{{ $app->applicantProfile->fullName() }}</td>
                        <td>{{ $app->applicantProfile->user->email }}</td>
                        <td>{{ $app->applicantProfile->phone }}</td>
                        <td>
                            <span class="badge badge-{{ $app->status }}">
                                {{ ucwords(str_replace('_', ' ', $app->status)) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <div class="empty">
                    No applicants qualified for interview yet.
                </div>
            @endif
        </div>

    </div>
</div>

<script>
document.getElementById('check-all')?.addEventListener('change', function() {
    document.querySelectorAll('.app-check').forEach(cb => cb.checked = this.checked);
});

function submitQualify(action) {
    const checked = document.querySelectorAll('.app-check:checked');
    if (checked.length === 0) {
        alert('Please select at least one applicant.');
        return;
    }
    const form = document.getElementById('qualify-form');
    form.action = action;
    form.method = 'POST';
    form.submit();
}
</script>

</body>
</html>