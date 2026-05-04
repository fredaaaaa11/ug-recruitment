<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f9fafb;min-height:100vh}
        .nav{background:#006B3C;padding:0 2rem;display:flex;align-items:center;justify-content:space-between;height:60px}
        .nav-brand{display:flex;align-items:center;gap:10px}
        .nav-logo{width:36px;height:36px;border-radius:50%;background:#FDB913;color:#006B3C;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
        .nav-title{color:#fff;font-size:14px;font-weight:500}
        .nav-links{display:flex;gap:24px}
        .nav-links a{color:rgba(255,255,255,0.75);text-decoration:none;font-size:13px}
        .nav-links a:hover,.nav-links a.active{color:#fff;font-weight:500}
        .nav-user{display:flex;align-items:center;gap:12px}
        .nav-user span{color:rgba(255,255,255,0.75);font-size:13px}
        .btn-logout{background:none;border:1px solid rgba(255,255,255,0.3);color:rgba(255,255,255,0.75);padding:5px 14px;border-radius:6px;font-size:12px;cursor:pointer}
        .main{max-width:900px;margin:0 auto;padding:2rem 1.5rem}
        .page-head{margin-bottom:1.5rem}
        .page-head h1{font-size:20px;font-weight:600;color:#111827;margin-bottom:4px}
        .page-head p{font-size:13px;color:#6b7280}
        .table-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden}
        table{width:100%;border-collapse:collapse}
        thead{background:#f9fafb}
        th{padding:12px 16px;text-align:left;font-size:12px;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;border-bottom:1px solid #e5e7eb}
        td{padding:14px 16px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#f9fafb}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
        .badge-submitted{background:#f3f4f6;color:#374151}
        .badge-qualified_for_test{background:#dbeafe;color:#1d4ed8}
        .badge-test_scheduled{background:#dbeafe;color:#1d4ed8}
        .badge-qualified_for_interview{background:#fef3c7;color:#92400e}
        .badge-interview_scheduled{background:#fef3c7;color:#92400e}
        .badge-appointed{background:#dcfce7;color:#166534}
        .badge-unsuccessful{background:#fee2e2;color:#991b1b}
        .badge-rejected{background:#fee2e2;color:#991b1b}
        .btn-view{font-size:12px;color:#006B3C;text-decoration:none;border:1px solid #006B3C;padding:4px 12px;border-radius:6px}
        .btn-view:hover{background:#006B3C;color:#fff}
        .empty{text-align:center;padding:4rem;color:#9ca3af;font-size:14px}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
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
        <a href="{{ route('applicant.applications.index') }}" class="active">My Applications</a>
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

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="page-head">
        <h1>My Applications</h1>
        <p>Track the status of all your job applications.</p>
    </div>

    <div class="table-wrap">
        @if($applications && $applications->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Applied</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr>
                    <td style="font-weight:500;color:#111827">{{ $app->posting->title }}</td>
                    <td>{{ $app->posting->department }}</td>
                    <td>{{ $app->applied_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge badge-{{ $app->status }}">
                            {{ ucwords(str_replace('_', ' ', $app->status)) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('applicant.applications.show', $app) }}" class="btn-view">
                            View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <div class="empty">
                No applications yet.
                <a href="{{ route('applicant.postings.index') }}" style="color:#006B3C">Browse job postings</a>
                to get started.
            </div>
        @endif
    </div>

</div>

</body>
</html>