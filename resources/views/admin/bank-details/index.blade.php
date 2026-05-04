<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Details — Admin</title>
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
        .main{padding:1.5rem 2rem}
        .table-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden}
        table{width:100%;border-collapse:collapse}
        th{padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #e5e7eb;background:#f9fafb}
        td{padding:12px 14px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#f9fafb}
        .badge-approved{background:#dcfce7;color:#166534;font-size:11px;padding:3px 10px;border-radius:20px}
        .badge-pending{background:#fef3c7;color:#92400e;font-size:11px;padding:3px 10px;border-radius:20px}
        .btn-approve{background:#006B3C;color:#fff;border:none;padding:4px 12px;border-radius:5px;font-size:12px;cursor:pointer}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
        .empty{text-align:center;padding:3rem;color:#9ca3af;font-size:13px}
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
        <h1>Bank Details</h1>
        <span style="font-size:12px;color:#6b7280">{{ $bankDetails->total() }} total</span>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="table-wrap">
            @if($bankDetails->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Bank Name</th>
                        <th>Branch</th>
                        <th>Account Name</th>
                        <th>Account Number</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bankDetails as $bd)
                    <tr>
                        <td>
                            <div style="font-weight:500;color:#111827">{{ $bd->user->name }}</div>
                            <div style="font-size:12px;color:#9ca3af">{{ $bd->user->email }}</div>
                        </td>
                        <td>{{ $bd->bank_name }}</td>
                        <td>{{ $bd->branch }}</td>
                        <td>{{ $bd->account_name }}</td>
                        <td style="font-family:monospace">{{ $bd->account_number }}</td>
                        <td>
                            @if($bd->approved)
                                <span class="badge-approved">✓ Approved</span>
                            @else
                                <span class="badge-pending">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if(!$bd->approved)
                            <form method="POST" action="{{ route('admin.bank-details.approve', $bd) }}">
                                @csrf
                                <button type="submit" class="btn-approve"
                                    onclick="return confirm('Approve these bank details?')">
                                    Approve
                                </button>
                            </form>
                            @else
                                <span style="font-size:12px;color:#9ca3af">
                                    {{ $bd->approved_at->format('d M Y') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <div class="empty">No bank details submitted yet.</div>
            @endif
        </div>

        <div style="margin-top:1rem">{{ $bankDetails->links() }}</div>

    </div>
</div>

</body>
</html>