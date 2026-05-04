
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f9fafb;min-height:100vh}
        .nav{background:#006B3C;padding:0 2rem;display:flex;align-items:center;justify-content:space-between;height:60px}
        .nav-brand{display:flex;align-items:center;gap:10px}
        .nav-logo{width:36px;height:36px;border-radius:50%;background:#FDB913;color:#006B3C;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0}
        .nav-title{color:#fff;font-size:14px;font-weight:500}
        .nav-links{display:flex;align-items:center;gap:24px}
        .nav-links a{color:rgba(255,255,255,0.75);text-decoration:none;font-size:13px;transition:color .15s}
        .nav-links a:hover{color:#fff}
        .nav-links a.active{color:#fff;font-weight:500}
        .nav-user{display:flex;align-items:center;gap:12px}
        .nav-user span{color:rgba(255,255,255,0.75);font-size:13px}
        .btn-logout{background:none;border:1px solid rgba(255,255,255,0.3);color:rgba(255,255,255,0.75);padding:5px 14px;border-radius:6px;font-size:12px;cursor:pointer;transition:all .15s}
        .btn-logout:hover{border-color:#fff;color:#fff}
        .main{max-width:1100px;margin:0 auto;padding:2rem 1.5rem}
        .welcome{margin-bottom:2rem}
        .welcome h1{font-size:20px;font-weight:600;color:#111827;margin-bottom:4px}
        .welcome p{font-size:13px;color:#6b7280}
        .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:2rem}
        .stat-card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:1.25rem}
        .stat-card .label{font-size:12px;color:#6b7280;margin-bottom:6px}
        .stat-card .value{font-size:24px;font-weight:600;color:#111827}
        .stat-card .sub{font-size:12px;color:#9ca3af;margin-top:2px}
        .section{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:1.5rem;margin-bottom:1.5rem}
        .section-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem}
        .section-head h2{font-size:15px;font-weight:600;color:#111827}
        .section-head a{font-size:13px;color:#006B3C;text-decoration:none}
        .empty{text-align:center;padding:2rem;color:#9ca3af;font-size:13px}
        .app-item{display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid #f3f4f6}
        .app-item:last-child{border-bottom:none}
        .app-title{font-size:14px;font-weight:500;color:#111827}
        .app-dept{font-size:12px;color:#6b7280;margin-top:2px}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
        .badge-submitted{background:#f3f4f6;color:#374151}
        .badge-qualified_for_test{background:#dbeafe;color:#1d4ed8}
        .badge-test_scheduled{background:#dbeafe;color:#1d4ed8}
        .badge-qualified_for_interview{background:#fef3c7;color:#92400e}
        .badge-interview_scheduled{background:#fef3c7;color:#92400e}
        .badge-appointed{background:#dcfce7;color:#166534}
        .badge-unsuccessful{background:#fee2e2;color:#991b1b}
        .badge-rejected{background:#fee2e2;color:#991b1b}
        .quick-links{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .quick-link{display:block;padding:1rem;border:1px solid #e5e7eb;border-radius:8px;text-decoration:none;transition:all .15s}
        .quick-link:hover{border-color:#006B3C;background:#f0faf5}
        .quick-link .ql-title{font-size:14px;font-weight:500;color:#111827;margin-bottom:2px}
        .quick-link .ql-desc{font-size:12px;color:#6b7280}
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
        <a href="{{ route('applicant.dashboard') }}" class="active">Dashboard</a>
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

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="welcome">
        <h1>Welcome back, {{ auth()->user()->applicantProfile->first_name ?? auth()->user()->name }}</h1>
        <p>Track your applications and explore new job opportunities at the University of Ghana.</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="label">Total Applications</div>
            <div class="value">{{ auth()->user()->applicantProfile?->applications()->count() ?? 0 }}</div>
            <div class="sub">All time</div>
        </div>
        <div class="stat-card">
            <div class="label">In Progress</div>
            <div class="value">{{ auth()->user()->applicantProfile?->applications()->whereNotIn('status', ['appointed','unsuccessful','rejected'])->count() ?? 0 }}</div>
            <div class="sub">Active applications</div>
        </div>
        <div class="stat-card">
            <div class="label">Appointed</div>
            <div class="value">{{ auth()->user()->applicantProfile?->applications()->where('status','appointed')->count() ?? 0 }}</div>
            <div class="sub">Successful</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem">

        <div class="section">
            <div class="section-head">
                <h2>Recent Applications</h2>
                <a href="{{ route('applicant.applications.index') }}">View all →</a>
            </div>

            @php
                $apps = auth()->user()->applicantProfile?->applications()->with('posting')->latest()->take(5)->get();
            @endphp

            @if($apps && $apps->count() > 0)
                @foreach($apps as $app)
                <div class="app-item">
                    <div>
                        <div class="app-title">{{ $app->posting->title }}</div>
                        <div class="app-dept">{{ $app->posting->department }}</div>
                    </div>
                    <span class="badge badge-{{ $app->status }}">
                        {{ ucwords(str_replace('_', ' ', $app->status)) }}
                    </span>
                </div>
                @endforeach
            @else
                <div class="empty">No applications yet. Browse job postings to get started.</div>
            @endif
        </div>

        <div class="section">
            <div class="section-head">
                <h2>Quick Links</h2>
            </div>
            <div class="quick-links">
                <a href="{{ route('applicant.postings.index') }}" class="quick-link">
                    <div class="ql-title">Browse Jobs</div>
                    <div class="ql-desc">View eligible postings</div>
                </a>
                <a href="{{ route('applicant.applications.index') }}" class="quick-link">
                    <div class="ql-title">My Applications</div>
                    <div class="ql-desc">Track your status</div>
                </a>
                <a href="{{ route('applicant.profile.show') }}" class="quick-link">
                    <div class="ql-title">My Profile</div>
                    <div class="ql-desc">View your details</div>
                </a>
            </div>
        </div>

    </div>
</div>

</body>
</html>