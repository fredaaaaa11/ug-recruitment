<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Results — {{ $posting->title }}</title>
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
        .topbar-actions{display:flex;gap:6px}
        .btn-back{background:#fff;color:#6b7280;border:1px solid #d1d5db;padding:5px 12px;border-radius:5px;font-size:12px;text-decoration:none}
        .main{padding:1.5rem 2rem}
        .section{background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden}
        .section-head{padding:1rem 1.5rem;border-bottom:1px solid #e5e7eb;background:#f9fafb;display:flex;justify-content:space-between;align-items:center}
        .section-head h3{font-size:14px;font-weight:600;color:#111827}
        .section-head p{font-size:12px;color:#6b7280}
        table{width:100%;border-collapse:collapse}
        th{padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #e5e7eb}
        td{padding:12px 14px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#f9fafb}
        .rank{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
        .rank-1{background:#FDB913;color:#1a2e22}
        .rank-2{background:#e5e7eb;color:#374151}
        .rank-3{background:#d4a76a;color:#fff}
        .rank-other{background:#f3f4f6;color:#6b7280}
        .score-bar-wrap{width:120px;background:#f3f4f6;border-radius:20px;height:8px;overflow:hidden}
        .score-bar{height:8px;border-radius:20px;background:#006B3C;transition:width .3s}
        .score-val{font-size:13px;font-weight:600;color:#111827;min-width:40px}
        .btn-score{font-size:12px;color:#1d4ed8;text-decoration:none;border:1px solid #bfdbfe;padding:4px 10px;border-radius:5px}
        .btn-score:hover{background:#eff6ff}
        .badge-interview_scheduled{background:#fef3c7;color:#92400e;font-size:11px;padding:3px 10px;border-radius:20px}
        .badge-appointed{background:#dcfce7;color:#166534;font-size:11px;padding:3px 10px;border-radius:20px}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
        .empty{text-align:center;padding:2.5rem;color:#9ca3af;font-size:13px}
        .no-score{color:#9ca3af;font-size:12px;font-style:italic}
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
        <h1>Interview Results — {{ $posting->title }}</h1>
        <div class="topbar-actions">
            <a href="{{ route('admin.interviews.show', $posting) }}" class="btn-back">←</a>
        </div>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="section">
            <div class="section-head">
                <div>
                    <h3>Ranked Candidates</h3>
                    <p>Sorted by average interview score — highest first</p>
                </div>
            </div>

            @if($applications->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Applicant</th>
                        <th>Avg Score</th>
                        <th>Scores</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $i => $app)
                    <tr>
                        <td>
                            <div class="rank {{ $i === 0 ? 'rank-1' : ($i === 1 ? 'rank-2' : ($i === 2 ? 'rank-3' : 'rank-other')) }}">
                                {{ $i + 1 }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:500;color:#111827">{{ $app->applicantProfile->fullName() }}</div>
                            <div style="font-size:12px;color:#9ca3af">{{ $app->applicantProfile->user->email }}</div>
                        </td>
                        <td>
                            @if($app->avg_score !== null)
                                <div style="display:flex;align-items:center;gap:8px">
                                    <span class="score-val">{{ number_format($app->avg_score, 1) }}</span>
                                    <div class="score-bar-wrap">
                                        <div class="score-bar" style="width:{{ $app->avg_score }}%"></div>
                                    </div>
                                </div>
                            @else
                                <span class="no-score">No scores yet</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:#6b7280">
                            {{ $app->interviewScores->count() }} panel member(s)
                        </td>
                        <td>
                            <span class="badge-{{ $app->status }}">
                                {{ ucwords(str_replace('_', ' ', $app->status)) }}
                            </span>
                        </td>
                        <td style="display:flex;gap:6px;align-items:center">
    <a href="{{ route('admin.interviews.scoreForm', $app) }}" class="btn-score">
        Enter Score
    </a>
    @if($app->status !== 'appointed')
    <form method="POST" action="{{ route('admin.appointments.appoint', $app) }}">
        @csrf
        <button type="submit"
            style="background:#006B3C;color:#fff;border:none;padding:4px 10px;border-radius:5px;font-size:11px;cursor:pointer"
            onclick="return confirm('Appoint this candidate?')">
            Appoint
        </button>
    </form>
    @else
        <span style="font-size:11px;color:#166534;font-weight:500">✓ Appointed</span>
    @endif
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <div class="empty">No candidates at interview stage yet.</div>
            @endif
        </div>

    </div>
</div>

</body>
</html>