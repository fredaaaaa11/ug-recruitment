<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shortlist — {{ $posting->title }}</title>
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
        .btn-back{background:#fff;color:#6b7280;border:1px solid #d1d5db;padding:7px 14px;border-radius:6px;font-size:13px;text-decoration:none}
        .main{padding:1.5rem 2rem}
        .posting-info{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:1.25rem 1.5rem;margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center}
        .posting-info h2{font-size:15px;font-weight:600;color:#111827}
        .posting-info p{font-size:13px;color:#6b7280;margin-top:2px}
        .stats{display:flex;gap:12px}
        .stat{text-align:center;background:#f9fafb;border:1px solid #e5e7eb;border-radius:6px;padding:8px 16px}
        .stat .val{font-size:20px;font-weight:700;color:#111827}
        .stat .lbl{font-size:11px;color:#9ca3af}
        .section{background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;margin-bottom:1.5rem}
        .section-head{padding:1rem 1.5rem;border-bottom:1px solid #e5e7eb;display:flex;justify-content:space-between;align-items:center;background:#f9fafb}
        .section-head h3{font-size:14px;font-weight:600;color:#111827}
        .section-head p{font-size:12px;color:#6b7280}
        table{width:100%;border-collapse:collapse}
        th{padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #e5e7eb}
        td{padding:12px 14px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#fafafa}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
        .badge-submitted{background:#f3f4f6;color:#374151}
        .badge-qualified_for_test{background:#dbeafe;color:#1d4ed8}
        .badge-unsuccessful{background:#fee2e2;color:#991b1b}
        .form-actions{padding:1rem 1.5rem;border-top:1px solid #e5e7eb;display:flex;gap:8px}
        .btn-qualify{background:#006B3C;color:#fff;border:none;padding:8px 20px;border-radius:6px;font-size:13px;font-weight:500;cursor:pointer}
        .btn-qualify:hover{background:#005530}
        .btn-reject{background:#fff;color:#dc2626;border:1px solid #fca5a5;padding:8px 20px;border-radius:6px;font-size:13px;cursor:pointer}
        .btn-reject:hover{background:#fef2f2}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
        .alert-warn{background:#fffbeb;border-color:#fcd34d;color:#92400e}
        .empty{text-align:center;padding:2.5rem;color:#9ca3af;font-size:13px}
        .check-all{cursor:pointer}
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
        <h1>Shortlisting</h1>
        <a href="{{ route('admin.postings.show', $posting) }}" class="btn-back">← Back to Posting</a>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="posting-info">
            <div>
                <h2>{{ $posting->title }}</h2>
                <p>{{ $posting->department }}</p>
            </div>
            <div class="stats">
                <div class="stat">
                    <div class="val">{{ $submitted->count() }}</div>
                    <div class="lbl">Pending</div>
                </div>
                <div class="stat">
                    <div class="val">{{ $shortlisted->count() }}</div>
                    <div class="lbl">Shortlisted</div>
                </div>
            </div>
        </div>

        {{-- Submitted applications awaiting shortlisting --}}
        <div class="section">
            <div class="section-head">
                <div>
                    <h3>Pending Applications</h3>
                    <p>Select applicants to shortlist for the aptitude test or mark as unsuccessful</p>
                </div>
            </div>

            @if($submitted->count() > 0)
            <form id="shortlist-form">
                @csrf
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px">
                                <input type="checkbox" id="check-all" class="check-all">
                            </th>
                            <th>Applicant</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Applied</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submitted as $app)
                        <tr>
                            <td>
                                <input type="checkbox" name="application_ids[]"
                                       value="{{ $app->id }}" class="app-check">
                            </td>
                            <td style="font-weight:500;color:#111827">
                                {{ $app->applicantProfile->fullName() }}
                            </td>
                            <td>{{ $app->applicantProfile->user->email }}</td>
                            <td>{{ $app->applicantProfile->phone }}</td>
                            <td>{{ $app->applied_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-submitted">Submitted</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="form-actions">
                    <button type="button" class="btn-qualify"
                        onclick="submitForm('{{ route('admin.shortlist.qualify', $posting) }}')">
                        Shortlist Selected for Test
                    </button>
                    <button type="button" class="btn-reject"
                        onclick="submitForm('{{ route('admin.shortlist.reject', $posting) }}')">
                        Mark Selected as Unsuccessful
                    </button>
                </div>
            </form>
            @else
                <div class="empty">No pending applications to shortlist.</div>
            @endif
        </div>

        {{-- Already shortlisted --}}
        @if($shortlisted->count() > 0)
        <div class="section">
            <div class="section-head">
                <div>
                    <h3>Shortlisted for Test</h3>
                    <p>These applicants have been qualified for the aptitude test</p>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Shortlisted</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shortlisted as $app)
                    <tr>
                        <td style="font-weight:500;color:#111827">
                            {{ $app->applicantProfile->fullName() }}
                        </td>
                        <td>{{ $app->applicantProfile->user->email }}</td>
                        <td>{{ $app->applicantProfile->phone }}</td>
                        <td>{{ $app->updated_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-qualified_for_test">
                                {{ ucwords(str_replace('_', ' ', $app->status)) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </div>
</div>

<script>
document.getElementById('check-all').addEventListener('change', function() {
    document.querySelectorAll('.app-check').forEach(cb => cb.checked = this.checked);
});

function submitForm(action) {
    const checked = document.querySelectorAll('.app-check:checked');
    if (checked.length === 0) {
        alert('Please select at least one applicant.');
        return;
    }
    const form = document.getElementById('shortlist-form');
    form.action = action;
    form.method = 'POST';
    form.submit();
}
</script>

</body>
</html>