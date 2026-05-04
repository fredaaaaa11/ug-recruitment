<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications — Admin</title>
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
        .btn-signout:hover{border-color:rgba(255,255,255,0.5);color:#fff}
        .content{flex:1;display:flex;flex-direction:column;overflow-x:hidden}
        .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:0 2rem;height:56px;display:flex;align-items:center;justify-content:space-between}
        .topbar h1{font-size:16px;font-weight:600;color:#111827}
        .main{padding:1.5rem 2rem}
        .filters{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:1rem 1.25rem;margin-bottom:1.25rem;display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap}
        .filter-field{display:flex;flex-direction:column;gap:4px}
        .filter-field label{font-size:11px;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:.04em}
        .filter-field select{border:1px solid #d1d5db;border-radius:6px;padding:7px 10px;font-size:13px;outline:none;background:#fff;color:#111;min-width:160px}
        .filter-field select:focus{border-color:#006B3C}
        .btn-filter{background:#006B3C;color:#fff;border:none;padding:8px 18px;border-radius:6px;font-size:13px;cursor:pointer;height:35px}
        .btn-reset{background:#fff;color:#6b7280;border:1px solid #d1d5db;padding:8px 14px;border-radius:6px;font-size:13px;text-decoration:none;height:35px;display:flex;align-items:center}
        .table-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden}
        table{width:100%;border-collapse:collapse}
        th{padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #e5e7eb;background:#f9fafb}
        td{padding:12px 14px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#f9fafb}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
        .badge-submitted{background:#f3f4f6;color:#374151}
        .badge-qualified_for_test{background:#dbeafe;color:#1d4ed8}
        .badge-test_scheduled{background:#dbeafe;color:#1d4ed8}
        .badge-qualified_for_interview{background:#fef3c7;color:#92400e}
        .badge-interview_scheduled{background:#fef3c7;color:#92400e}
        .badge-appointed{background:#dcfce7;color:#166534}
        .badge-unsuccessful,.badge-rejected{background:#fee2e2;color:#991b1b}
        .btn-sm{font-size:12px;padding:4px 12px;border-radius:5px;text-decoration:none;border:1px solid #d1d5db;color:#374151}
        .btn-sm:hover{background:#f3f4f6}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.25rem}
        .empty{text-align:center;padding:3rem;color:#9ca3af;font-size:13px}
        .pagination-wrap{margin-top:1rem}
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
        <h1>Applications</h1>
        <span style="font-size:12px;color:#6b7280">{{ $applications->total() }} total</span>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('admin.applications.index') }}">
            <div class="filters">
                <div class="filter-field">
                    <label>Posting</label>
                    <select name="posting_id">
                        <option value="">All Postings</option>
                        @foreach($postings as $posting)
                            <option value="{{ $posting->id }}" {{ request('posting_id') == $posting->id ? 'selected' : '' }}>
                                {{ $posting->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-field">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-filter">Filter</button>
                <a href="{{ route('admin.applications.index') }}" class="btn-reset">Reset</a>
            </div>
        </form>

        <div class="table-wrap">
            @if($applications->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Applicant</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Applied</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $app)
                    <tr>
                        <td style="color:#9ca3af">{{ $app->id }}</td>
                        <td>
                            <div style="font-weight:500;color:#111827">{{ $app->applicantProfile->user->name }}</div>
                            <div style="font-size:12px;color:#9ca3af">{{ $app->applicantProfile->user->email }}</div>
                        </td>
                        <td>{{ $app->posting->title }}</td>
                        <td>{{ $app->posting->department }}</td>
                        <td>{{ $app->applied_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $app->status }}">
                                {{ ucwords(str_replace('_', ' ', $app->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.applications.show', $app) }}" class="btn-sm">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <div class="empty">No applications found.</div>
            @endif
        </div>

        <div class="pagination-wrap">
            {{ $applications->withQueryString()->links() }}
        </div>

    </div>
</div>

</body>
</html>