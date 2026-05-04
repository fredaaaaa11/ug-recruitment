<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Postings — Admin</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f3f4f6;min-height:100vh;display:flex}
        .sidebar{width:220px;background:#1a2e22;min-height:100vh;flex-shrink:0;padding:1.5rem 1rem}
        .sidebar-brand{display:flex;align-items:center;gap:10px;margin-bottom:2rem;padding:0 6px}
        .sidebar-logo{width:36px;height:36px;border-radius:50%;background:#FDB913;color:#1a2e22;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0}
        .sidebar-title{color:#fff;font-size:13px;font-weight:500}
        .sidebar-section{font-size:10px;color:rgba(255,255,255,0.3);text-transform:uppercase;letter-spacing:.06em;padding:0 8px;margin:1.5rem 0 6px}
        .sidebar a{display:block;padding:8px 10px;border-radius:6px;color:rgba(255,255,255,0.65);text-decoration:none;font-size:13px;margin-bottom:2px;transition:all .15s}
        .sidebar a:hover,.sidebar a.active{background:rgba(255,255,255,0.1);color:#fff}
        .sidebar-bottom{margin-top:auto;padding-top:2rem}
        .btn-signout{width:100%;background:none;border:1px solid rgba(255,255,255,0.2);color:rgba(255,255,255,0.5);padding:7px;border-radius:6px;font-size:12px;cursor:pointer}
        .btn-signout:hover{border-color:rgba(255,255,255,0.5);color:#fff}
        .content{flex:1;display:flex;flex-direction:column}
        .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:0 2rem;height:56px;display:flex;align-items:center;justify-content:space-between}
        .topbar h1{font-size:16px;font-weight:600;color:#111827}
        .btn-new{background:#006B3C;color:#fff;border:none;padding:8px 18px;border-radius:6px;font-size:13px;text-decoration:none;cursor:pointer}
        .btn-new:hover{background:#005530}
        .main{padding:1.5rem 2rem}
        .table-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden}
        table{width:100%;border-collapse:collapse}
        th{padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #e5e7eb;background:#f9fafb}
        td{padding:13px 14px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#f9fafb}
        .badge-active{background:#dcfce7;color:#166534;font-size:11px;padding:3px 10px;border-radius:20px}
        .badge-draft{background:#f3f4f6;color:#374151;font-size:11px;padding:3px 10px;border-radius:20px}
        .badge-closed{background:#fee2e2;color:#991b1b;font-size:11px;padding:3px 10px;border-radius:20px}
        .btn-sm{font-size:12px;padding:4px 12px;border-radius:5px;text-decoration:none;border:1px solid #d1d5db;color:#374151;margin-right:4px}
        .btn-sm:hover{background:#f3f4f6}
        .btn-danger{border-color:#fca5a5;color:#dc2626}
        .btn-danger:hover{background:#fee2e2}
        .empty{text-align:center;padding:3rem;color:#9ca3af;font-size:13px}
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
        <h1>Job Postings</h1>
        <a href="{{ route('admin.postings.create') }}" class="btn-new">+ New Posting</a>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="table-wrap">
            @if($postings->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Applications</th>
                        <th>Deadline</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($postings as $posting)
                    <tr>
                        <td style="font-weight:500;color:#111827">{{ $posting->title }}</td>
                        <td>{{ $posting->department }}</td>
                        <td><span class="badge-{{ $posting->status }}">{{ ucfirst($posting->status) }}</span></td>
                        <td>{{ $posting->applications_count }}</td>
                        <td>{{ $posting->deadline?->format('d M Y') ?? '—' }}</td>
                        <td>
                            <a href="{{ route('admin.postings.show', $posting) }}" class="btn-sm">View</a>
                            <a href="{{ route('admin.postings.edit', $posting) }}" class="btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.postings.destroy', $posting) }}" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-sm btn-danger"
                                    onclick="return confirm('Delete this posting?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <div class="empty">No postings yet. <a href="{{ route('admin.postings.create') }}" style="color:#006B3C">Create the first one</a>.</div>
            @endif
        </div>

        <div style="margin-top:1rem">
            {{ $postings->links() }}
        </div>

    </div>
</div>

</body>
</html>