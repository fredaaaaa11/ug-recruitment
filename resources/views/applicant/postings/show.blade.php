<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $posting->title }} — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f9fafb;min-height:100vh}
        .nav{background:#006B3C;padding:0 2rem;display:flex;align-items:center;justify-content:space-between;height:60px}
        .nav-brand{display:flex;align-items:center;gap:10px}
        .nav-logo{width:36px;height:36px;border-radius:50%;background:#FDB913;color:#006B3C;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
        .nav-title{color:#fff;font-size:14px;font-weight:500}
        .nav-links{display:flex;align-items:center;gap:24px}
        .nav-links a{color:rgba(255,255,255,0.75);text-decoration:none;font-size:13px}
        .nav-links a:hover{color:#fff}
        .nav-user{display:flex;align-items:center;gap:12px}
        .nav-user span{color:rgba(255,255,255,0.75);font-size:13px}
        .btn-logout{background:none;border:1px solid rgba(255,255,255,0.3);color:rgba(255,255,255,0.75);padding:5px 14px;border-radius:6px;font-size:12px;cursor:pointer}
        .main{max-width:800px;margin:0 auto;padding:2rem 1.5rem}
        .back{font-size:13px;color:#006B3C;text-decoration:none;display:inline-block;margin-bottom:1.5rem}
        .back:hover{text-decoration:underline}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:2rem}
        .card-header{margin-bottom:1.5rem;padding-bottom:1.5rem;border-bottom:1px solid #f3f4f6}
        .card-title{font-size:22px;font-weight:600;color:#111827;margin-bottom:6px}
        .card-meta{display:flex;gap:16px;font-size:13px;color:#6b7280;flex-wrap:wrap}
        .section{margin-bottom:1.5rem}
        .section h2{font-size:14px;font-weight:600;color:#006B3C;text-transform:uppercase;letter-spacing:.04em;margin-bottom:8px}
        .section p{font-size:14px;color:#374151;line-height:1.7}
        .footer{margin-top:2rem;padding-top:1.5rem;border-top:1px solid #f3f4f6;display:flex;justify-content:space-between;align-items:center}
        .btn-apply{background:#006B3C;border:none;color:#fff;padding:10px 28px;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer}
        .btn-apply:hover{background:#005530}
        .btn-applied{background:#f3f4f6;border:1px solid #e5e7eb;color:#9ca3af;padding:10px 28px;border-radius:8px;font-size:14px}
        .badge-active{background:#dcfce7;color:#166534;font-size:12px;padding:4px 12px;border-radius:20px}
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
    <a href="{{ route('applicant.postings.index') }}" class="back">← Back to postings</a>

    <div class="card">
        <div class="card-header">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <h1 class="card-title">{{ $posting->title }}</h1>
                    <div class="card-meta">
                        <span>{{ $posting->department }}</span>
                        @if($posting->deadline)
                            <span>Deadline: {{ $posting->deadline->format('d M Y') }}</span>
                        @endif
                    </div>
                </div>
                <span class="badge-active">Active</span>
            </div>
        </div>

        <div class="section">
            <h2>Description</h2>
            <p>{{ $posting->description }}</p>
        </div>

        @if($posting->responsibilities)
        <div class="section">
            <h2>Responsibilities</h2>
            <p>{{ $posting->responsibilities }}</p>
        </div>
        @endif

        <div class="footer">
            <a href="{{ route('applicant.postings.index') }}" style="font-size:13px;color:#6b7280;text-decoration:none">
                ← Back to all postings
            </a>

            @if($alreadyApplied)
                <span class="btn-applied">Already Applied</span>
            @else
                <form method="POST" action="{{ route('applicant.postings.apply', $posting) }}">
                    @csrf
                    <button type="submit" class="btn-apply">Apply for this Position</button>
                </form>
            @endif
        </div>
    </div>
</div>

</body>
</html>