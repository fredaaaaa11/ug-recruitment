<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Postings — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f9fafb;min-height:100vh}
        .nav{background:#006B3C;padding:0 2rem;display:flex;align-items:center;justify-content:space-between;height:60px}
        .nav-brand{display:flex;align-items:center;gap:10px}
        .nav-logo{width:36px;height:36px;border-radius:50%;background:#FDB913;color:#006B3C;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
        .nav-title{color:#fff;font-size:14px;font-weight:500}
        .nav-links{display:flex;align-items:center;gap:24px}
        .nav-links a{color:rgba(255,255,255,0.75);text-decoration:none;font-size:13px}
        .nav-links a:hover,.nav-links a.active{color:#fff;font-weight:500}
        .nav-user{display:flex;align-items:center;gap:12px}
        .nav-user span{color:rgba(255,255,255,0.75);font-size:13px}
        .btn-logout{background:none;border:1px solid rgba(255,255,255,0.3);color:rgba(255,255,255,0.75);padding:5px 14px;border-radius:6px;font-size:12px;cursor:pointer}
        .btn-logout:hover{border-color:#fff;color:#fff}
        .main{max-width:1100px;margin:0 auto;padding:2rem 1.5rem}
        .page-head{margin-bottom:1.5rem}
        .page-head h1{font-size:20px;font-weight:600;color:#111827;margin-bottom:4px}
        .page-head p{font-size:13px;color:#6b7280}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:1.5rem;display:flex;flex-direction:column;gap:12px;transition:border-color .15s}
        .card:hover{border-color:#006B3C}
        .card-head{display:flex;justify-content:space-between;align-items:flex-start;gap:8px}
        .card-title{font-size:15px;font-weight:600;color:#111827}
        .card-dept{font-size:12px;color:#6b7280;margin-top:3px}
        .badge-active{background:#dcfce7;color:#166534;font-size:11px;padding:3px 10px;border-radius:20px;white-space:nowrap}
        .card-desc{font-size:13px;color:#4b5563;line-height:1.6;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
        .card-meta{display:flex;gap:16px;font-size:12px;color:#9ca3af}
        .card-footer{display:flex;justify-content:space-between;align-items:center;margin-top:4px}
        .btn-view{background:none;border:1px solid #006B3C;color:#006B3C;padding:7px 16px;border-radius:6px;font-size:13px;text-decoration:none;transition:all .15s}
        .btn-view:hover{background:#006B3C;color:#fff}
        .btn-apply{background:#006B3C;border:none;color:#fff;padding:7px 16px;border-radius:6px;font-size:13px;cursor:pointer;transition:background .15s}
        .btn-apply:hover{background:#005530}
        .btn-applied{background:#f3f4f6;border:none;color:#9ca3af;padding:7px 16px;border-radius:6px;font-size:13px;cursor:default}
        .empty{text-align:center;padding:4rem;color:#9ca3af;font-size:14px;background:#fff;border:1px solid #e5e7eb;border-radius:10px}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
        .alert-error{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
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
        <a href="{{ route('applicant.postings.index') }}" class="active">Job Postings</a>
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
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="page-head">
        <h1>Job Postings</h1>
        <p>Browse available positions at the University of Ghana.</p>
    </div>

    @if($postings->count() > 0)
        <div class="grid">
            @foreach($postings as $posting)
            <div class="card">
                <div class="card-head">
                    <div>
                        <div class="card-title">{{ $posting->title }}</div>
                        <div class="card-dept">{{ $posting->department }}</div>
                    </div>
                    <span class="badge-active">Active</span>
                </div>

                <div class="card-desc">{{ $posting->description }}</div>

                <div class="card-meta">
                    @if($posting->deadline)
                        <span>Deadline: {{ $posting->deadline->format('d M Y') }}</span>
                    @else
                        <span>No deadline set</span>
                    @endif
                </div>

                <div class="card-footer">
                    <a href="{{ route('applicant.postings.show', $posting) }}" class="btn-view">
                        View Details
                    </a>

                    @if(in_array($posting->id, $appliedIds))
                        <span class="btn-applied">Applied</span>
                    @else
                        <form method="POST" action="{{ route('applicant.postings.apply', $posting) }}">
                            @csrf
                            <button type="submit" class="btn-apply">Apply Now</button>
                        </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty">
            No active job postings at the moment. Check back soon.
        </div>
    @endif

</div>

</body>
</html>