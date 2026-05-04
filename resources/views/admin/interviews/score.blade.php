<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Score — {{ $application->applicantProfile->fullName() }}</title>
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
        .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:0 2rem;height:52px;display:flex;align-items:center;justify-content:space-between}
        .topbar h1{font-size:15px;font-weight:600;color:#111827}
        .btn-back{background:#fff;color:#6b7280;border:1px solid #d1d5db;padding:5px 12px;border-radius:5px;font-size:12px;text-decoration:none}
        .main{padding:1.5rem 2rem;max-width:600px}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:1.5rem;margin-bottom:1.25rem}
        .card h2{font-size:12px;font-weight:600;color:#006B3C;text-transform:uppercase;letter-spacing:.05em;margin-bottom:1rem;padding-bottom:6px;border-bottom:1px solid #f0faf5}
        .info-row{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f3f4f6;font-size:13px}
        .info-row:last-child{border-bottom:none}
        .info-label{color:#6b7280}
        .info-value{color:#111827;font-weight:500}
        .field{margin-bottom:1.25rem}
        .field label{display:block;font-size:13px;color:#374151;font-weight:500;margin-bottom:5px}
        .field input,.field textarea{width:100%;border:1px solid #d1d5db;border-radius:6px;padding:9px 12px;font-size:13px;outline:none;color:#111;font-family:sans-serif}
        .field input:focus,.field textarea:focus{border-color:#006B3C}
        .field textarea{resize:vertical;min-height:80px}
        .score-hint{font-size:11px;color:#9ca3af;margin-top:4px}
        .btn-save{background:#006B3C;color:#fff;border:none;padding:9px 24px;border-radius:6px;font-size:13px;font-weight:500;cursor:pointer}
        .btn-save:hover{background:#005530}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.25rem}
        .existing-score{background:#fffbeb;border:1px solid #fcd34d;border-radius:8px;padding:1rem;margin-bottom:1.25rem}
        .existing-score p{font-size:13px;color:#92400e}
        .req{color:#dc2626;margin-left:2px}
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
        <h1>Enter Interview Score</h1>
        <a href="{{ route('admin.interviews.results', $application->posting) }}" class="btn-back">←</a>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if($existing)
            <div class="existing-score">
                <p>You have already scored this applicant <strong>{{ $existing->score }}/100</strong>. Submitting again will update your score.</p>
            </div>
        @endif

        <div class="card">
            <h2>Applicant</h2>
            <div class="info-row">
                <span class="info-label">Name</span>
                <span class="info-value">{{ $application->applicantProfile->fullName() }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Position</span>
                <span class="info-value">{{ $application->posting->title }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Department</span>
                <span class="info-value">{{ $application->posting->department }}</span>
            </div>
        </div>

        <div class="card">
            <h2>Score Entry</h2>
            <form method="POST" action="{{ route('admin.interviews.storeScore', $application) }}">
                @csrf
                <div class="field">
                    <label>Score (out of 100) <span class="req">*</span></label>
                    <input type="number" name="score" min="0" max="100" step="0.5"
                           value="{{ old('score', $existing?->score) }}" placeholder="e.g. 78.5">
                    <p class="score-hint">Enter a score between 0 and 100. Decimals allowed.</p>
                </div>
                <div class="field">
                    <label>Remarks</label>
                    <textarea name="remarks" placeholder="Optional comments about the candidate...">{{ old('remarks', $existing?->remarks) }}</textarea>
                </div>
                <button type="submit" class="btn-save">
                    {{ $existing ? 'Update Score' : 'Submit Score' }}
                </button>
            </form>
        </div>

    </div>
</div>

</body>
</html>