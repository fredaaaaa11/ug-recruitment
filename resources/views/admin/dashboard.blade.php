
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f3f4f6;min-height:100vh;display:flex}
        .sidebar{width:220px;background:#1a2e22;min-height:100vh;flex-shrink:0;padding:1.5rem 1rem}
        .sidebar-brand{display:flex;align-items:center;gap:10px;margin-bottom:2rem;padding:0 6px}
        .sidebar-logo{width:36px;height:36px;border-radius:50%;background:#FDB913;color:#1a2e22;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0}
        .sidebar-title{color:#fff;font-size:13px;font-weight:500;line-height:1.3}
        .sidebar-section{font-size:10px;color:rgba(255,255,255,0.3);text-transform:uppercase;letter-spacing:.06em;padding:0 8px;margin:1.5rem 0 6px}
        .sidebar a{display:block;padding:8px 10px;border-radius:6px;color:rgba(255,255,255,0.65);text-decoration:none;font-size:13px;margin-bottom:2px;transition:all .15s}
        .sidebar a:hover,.sidebar a.active{background:rgba(255,255,255,0.1);color:#fff}
        .sidebar-bottom{margin-top:auto;padding-top:2rem}
        .btn-signout{width:100%;background:none;border:1px solid rgba(255,255,255,0.2);color:rgba(255,255,255,0.5);padding:7px;border-radius:6px;font-size:12px;cursor:pointer;text-align:center}
        .btn-signout:hover{border-color:rgba(255,255,255,0.5);color:#fff}
        .content{flex:1;display:flex;flex-direction:column;min-height:100vh;overflow-x:hidden}
        .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:0 2rem;height:56px;display:flex;align-items:center;justify-content:space-between}
        .topbar h1{font-size:16px;font-weight:600;color:#111827}
        .role-badge{font-size:11px;padding:3px 10px;border-radius:20px;background:#dcfce7;color:#166534}
        .main{padding:1.5rem 2rem;flex:1}
        .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:1.5rem}
        .stat{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:1.25rem}
        .stat .label{font-size:12px;color:#6b7280;margin-bottom:6px}
        .stat .value{font-size:26px;font-weight:700;color:#111827}
        .stat .sub{font-size:11px;color:#9ca3af;margin-top:2px}
        .section{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:1.5rem}
        .section-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem}
        .section-head h2{font-size:14px;font-weight:600;color:#111827}
        .section-head a{font-size:12px;color:#006B3C;text-decoration:none}
        table{width:100%;border-collapse:collapse}
        th{padding:10px 12px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;border-bottom:1px solid #e5e7eb}
        td{padding:12px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
        .badge-submitted{background:#f3f4f6;color:#374151}
        .badge-qualified_for_test{background:#dbeafe;color:#1d4ed8}
        .badge-test_scheduled{background:#dbeafe;color:#1d4ed8}
        .badge-qualified_for_interview{background:#fef3c7;color:#92400e}
        .badge-interview_scheduled{background:#fef3c7;color:#92400e}
        .badge-appointed{background:#dcfce7;color:#166534}
        .badge-unsuccessful,.badge-rejected{background:#fee2e2;color:#991b1b}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo">UG</div>
        <div class="sidebar-title">RPS Admin</div>
    </div>

    <div class="sidebar-section">Overview</div>
    <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>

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
        <h1>Dashboard</h1>
        <span class="role-badge">{{ ucfirst(str_replace('_',' ', auth()->user()->role)) }}</span>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="stats">
            <div class="stat">
                <div class="label">Total Postings</div>
                <div class="value">{{ $stats['total_postings'] }}</div>
                <div class="sub">All time</div>
            </div>
            <div class="stat">
                <div class="label">Active Postings</div>
                <div class="value">{{ $stats['active_postings'] }}</div>
                <div class="sub">Open for applications</div>
            </div>
            <div class="stat">
                <div class="label">Total Applications</div>
                <div class="value">{{ $stats['total_applications'] }}</div>
                <div class="sub">All postings</div>
            </div>
            <div class="stat">
                <div class="label">Pending Review</div>
                <div class="value">{{ $stats['pending'] }}</div>
                <div class="sub">Awaiting shortlist</div>
            </div>
        </div>

        <div class="section">
            <div class="section-head">
                <h2>Recent Applications</h2>
                <a href="{{ route('admin.postings.index') }}">View postings →</a>
            </div>

            @if($recentApplications->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Applied</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentApplications as $app)
                    <tr>
                        <td style="font-weight:500;color:#111827">
                            {{ $app->applicantProfile->user->name }}
                        </td>
                        <td>{{ $app->posting->title }}</td>
                        <td>{{ $app->posting->department }}</td>
                        <td>{{ $app->applied_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $app->status }}">
                                {{ ucwords(str_replace('_',' ', $app->status)) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p style="color:#9ca3af;font-size:13px;text-align:center;padding:2rem">No applications yet.</p>
            @endif
        </div>

    </div>
</div>

</body>
</html>