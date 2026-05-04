<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments — Admin</title>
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
        .table-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow-x:auto}
        table{width:100%;border-collapse:collapse}
        th{padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #e5e7eb;background:#f9fafb}
        td{padding:13px 14px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#f9fafb}
        .staff-id{font-family:monospace;background:#f3f4f6;padding:3px 8px;border-radius:4px;font-size:12px;color:#111827}
        .badge-appointed{background:#dcfce7;color:#166534;font-size:11px;padding:3px 10px;border-radius:20px}
        .badge-accepted{background:#006B3C;color:#fff;font-size:11px;padding:3px 10px;border-radius:20px}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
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
        <h1>Appointments</h1>
        <span style="font-size:12px;color:#6b7280">{{ $appointments->total() }} total</span>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="table-wrap">
            @if($appointments->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Staff ID</th>
                        <th>Appointed</th>
                        <th>Accepted</th>
                        <th>Status</th>
                        <th>Assumption Letter</th>
                        <th>Bio Records</th>
                        <th>Employment Details</th>
                        <th>UG Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $apt)
                    <tr>
                        <td>
                            <div style="font-weight:500;color:#111827">
                                {{ $apt->application->applicantProfile->fullName() }}
                            </div>
                            <div style="font-size:12px;color:#9ca3af">
                                {{ $apt->application->applicantProfile->user->email }}
                            </div>
                        </td>
                        <td>{{ $apt->application->posting->title }}</td>
                        <td>{{ $apt->application->posting->department }}</td>
                        <td><span class="staff-id">{{ $apt->generated_staff_id }}</span></td>
                        <td>{{ $apt->appointed_at->format('d M Y') }}</td>
                        <td>
                            @if($apt->accepted_at)
                                {{ $apt->accepted_at->format('d M Y') }}
                            @else
                                <span style="color:#9ca3af;font-size:12px">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($apt->accepted_at)
                                <span class="badge-accepted">Accepted</span>
                            @else
                                <span class="badge-appointed">Appointed</span>
                            @endif
                        </td>
                        <td>
    @if($apt->assumption_letter_path)
        <span style="color:#166534;font-size:12px">✓ Uploaded</span>
        <div style="font-size:11px;color:#9ca3af">
            {{ $apt->assumption_uploaded_at->format('d M Y') }}
        </div>
    @else
        <form method="POST" action="{{ route('admin.appointments.assumption', $apt) }}"
              enctype="multipart/form-data" style="display:flex;gap:6px;align-items:center">
            @csrf
            <input type="file" name="letter" accept=".pdf"
                   style="font-size:11px;color:#374151;max-width:160px">
            <button type="submit"
                style="background:#006B3C;color:#fff;border:none;padding:4px 10px;border-radius:5px;font-size:11px;cursor:pointer">
                Upload
            </button>
        </form>
    @endif
</td>

            <td>
    @if($apt->biographical_activated)
        <span style="color:#166534;font-size:12px">✓ Activated</span>
    @else
        <span style="color:#9ca3af;font-size:12px">Pending</span>
    @endif
</td>

<td>
    @if($apt->employment_details_set)
        <div style="font-size:12px;color:#166534">✓ Set</div>
        <div style="font-size:11px;color:#9ca3af">{{ $apt->department }}</div>
    @else
        <form method="POST" action="{{ route('admin.appointments.employment', $apt) }}"
              style="display:grid;gap:4px;min-width:200px">
            @csrf
            <input type="text" name="department" placeholder="Department"
                   style="border:1px solid #d1d5db;border-radius:4px;padding:4px 8px;font-size:11px;outline:none">
            <input type="text" name="supervisor" placeholder="Supervisor"
                   style="border:1px solid #d1d5db;border-radius:4px;padding:4px 8px;font-size:11px;outline:none">
            <input type="text" name="salary_scale" placeholder="Salary Scale e.g. SS4"
                   style="border:1px solid #d1d5db;border-radius:4px;padding:4px 8px;font-size:11px;outline:none">
            <input type="text" name="salary_notch" placeholder="Notch e.g. 1"
                   style="border:1px solid #d1d5db;border-radius:4px;padding:4px 8px;font-size:11px;outline:none">
            <button type="submit"
                style="background:#006B3C;color:#fff;border:none;padding:4px;border-radius:4px;font-size:11px;cursor:pointer">
                Set Details
            </button>
        </form>
    @endif
</td>


<td>
    @if($apt->ug_email)
        <div style="font-size:12px;color:#166534">✓ {{ $apt->ug_email }}</div>
        <div style="font-size:11px;color:#9ca3af">
            Temp pw: {{ $apt->ug_temp_password }}
        </div>
    @else
        <form method="POST" action="{{ route('admin.appointments.ug-email', $apt) }}">
            @csrf
            <button type="submit"
                style="background:#1d4ed8;color:#fff;border:none;padding:4px 10px;border-radius:5px;font-size:11px;cursor:pointer"
                onclick="return confirm('Generate UG email for this employee?')">
                Create UG Email
            </button>
        </form>
    @endif
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <div class="empty">No appointments yet.</div>
            @endif
        </div>

        <div class="pagination-wrap">
            {{ $appointments->links() }}
        </div>

    </div>
</div>

</body>
</html>