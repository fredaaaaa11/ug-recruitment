<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $posting->title }} — Admin</title>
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
        .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:0 1.5rem;height:52px;display:flex;align-items:center;justify-content:space-between}
        .topbar h1{font-size:15px;font-weight:600;color:#111827}
        .btn-edit{background:#006B3C;color:#fff;border:none;padding:4px 10px;border-radius:5px;font-size:11px;text-decoration:none}
        .btn-back{background:#fff;color:#6b7280;border:1px solid #d1d5db;padding:4px 10px;border-radius:5px;font-size:11px;text-decoration:none}
        .topbar-actions{display:flex;gap:5px;align-items:center}
        .main{padding:1.5rem 2rem}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:1.5rem}
        .card h2{font-size:13px;font-weight:600;color:#006B3C;text-transform:uppercase;letter-spacing:.04em;margin-bottom:1rem;padding-bottom:6px;border-bottom:1px solid #f0faf5}
        .info-row{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f3f4f6;font-size:13px}
        .info-row:last-child{border-bottom:none}
        .info-label{color:#6b7280}
        .info-value{color:#111827;font-weight:500}
        .desc{font-size:13px;color:#374151;line-height:1.7}
        .badge-active{background:#dcfce7;color:#166534;font-size:11px;padding:3px 10px;border-radius:20px}
        .badge-draft{background:#f3f4f6;color:#374151;font-size:11px;padding:3px 10px;border-radius:20px}
        .badge-closed{background:#fee2e2;color:#991b1b;font-size:11px;padding:3px 10px;border-radius:20px}
        table{width:100%;border-collapse:collapse}
        th{padding:9px 12px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;border-bottom:1px solid #e5e7eb}
        td{padding:11px 12px;font-size:13px;color:#374151;border-bottom:1px solid #f3f4f6}
        tr:last-child td{border-bottom:none}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500}
        .badge-submitted{background:#f3f4f6;color:#374151}
        .badge-qualified_for_test{background:#dbeafe;color:#1d4ed8}
        .badge-qualified_for_interview{background:#fef3c7;color:#92400e}
        .badge-appointed{background:#dcfce7;color:#166534}
        .badge-unsuccessful,.badge-rejected{background:#fee2e2;color:#991b1b}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
        .empty{color:#9ca3af;font-size:13px;text-align:center;padding:2rem}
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
        <h1>{{ $posting->title }}</h1>
       <div class="topbar-actions">
    <a href="{{ route('admin.postings.edit', $posting) }}" class="btn-edit">Edit</a>
    <a href="{{ route('admin.shortlist.index', $posting) }}"
       style="background:#FDB913;color:#1a2e22;padding:4px 10px;border-radius:5px;font-size:11px;text-decoration:none;font-weight:500">
        Shortlist
    </a>
    <a href="{{ route('admin.tests.show', $posting) }}"
       style="background:#006B3C;color:#fff;padding:4px 10px;border-radius:5px;font-size:11px;text-decoration:none">
        Test
    </a>
    <a href="{{ route('admin.interviews.show', $posting) }}"
       style="background:#1d4ed8;color:#fff;padding:4px 10px;border-radius:5px;font-size:11px;text-decoration:none">
        Interview
    </a>
    <a href="{{ route('admin.interviews.results', $posting) }}"
       style="background:#7c3aed;color:#fff;padding:4px 10px;border-radius:5px;font-size:11px;text-decoration:none">
        Results
    </a>
    <a href="{{ route('admin.postings.index') }}" class="btn-back">←</a>
</div>
    </div>

    <div class="main">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="grid" style="margin-bottom:1.5rem">
            <div class="card">
                <h2>Posting Details</h2>
                <div class="info-row">
                    <span class="info-label">Department</span>
                    <span class="info-value">{{ $posting->department }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="badge-{{ $posting->status }}">{{ ucfirst($posting->status) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Deadline</span>
                    <span class="info-value">{{ $posting->deadline?->format('d M Y') ?? '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Applications</span>
                    <span class="info-value">{{ $posting->applications->count() }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Created</span>
                    <span class="info-value">{{ $posting->created_at->format('d M Y') }}</span>
                </div>
            </div>

            <div class="card">
                <h2>Description</h2>
                <p class="desc">{{ $posting->description }}</p>
                @if($posting->responsibilities)
                    <h2 style="margin-top:1rem">Responsibilities</h2>
                    <p class="desc">{{ $posting->responsibilities }}</p>
                @endif
            </div>
        </div>

        <div class="card">
            <h2>Applications ({{ $posting->applications->count() }})</h2>
            @if($posting->applications->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Email</th>
                        <th>Applied</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posting->applications as $app)
                    <tr>
                        <td style="font-weight:500;color:#111827">{{ $app->applicantProfile->user->name }}</td>
                        <td>{{ $app->applicantProfile->user->email }}</td>
                        <td>{{ $app->applied_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $app->status }}">
                                {{ ucwords(str_replace('_',' ',$app->status)) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <div class="empty">No applications yet for this posting.</div>
            @endif
        </div>

        {{-- Shortlisting Criteria --}}
<div class="card" style="margin-top:1.5rem">
    <h2>Shortlisting Criteria</h2>
    <p style="font-size:12px;color:#6b7280;margin-bottom:1rem">
        Define criteria for auto-shortlisting. Applicants must meet ALL criteria to qualify.
        Leave empty to manually shortlist.
    </p>

    @if($posting->criteria->count() > 0)
    <table style="margin-bottom:1rem">
        <thead>
            <tr>
                <th>Field</th>
                <th>Operator</th>
                <th>Value</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posting->criteria as $criterion)
            <tr>
                <td>{{ ucwords(str_replace('_', ' ', $criterion->field)) }}</td>
                <td>{{ $criterion->operator }}</td>
                <td>{{ $criterion->value }}</td>
                <td>
                    <form method="POST"
                          action="{{ route('admin.postings.criteria.destroy', [$posting, $criterion]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            style="background:none;border:1px solid #fca5a5;color:#dc2626;padding:3px 10px;border-radius:4px;font-size:11px;cursor:pointer"
                            onclick="return confirm('Remove this criterion?')">
                            Remove
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Auto shortlist button --}}
    <form method="POST" action="{{ route('admin.shortlist.auto', $posting) }}" style="margin-bottom:1.5rem">
        @csrf
        <button type="submit"
            style="background:#FDB913;color:#1a2e22;border:none;padding:8px 20px;border-radius:6px;font-size:13px;font-weight:500;cursor:pointer"
            onclick="return confirm('Auto-shortlist all submitted applicants based on these criteria?')">
            Run Auto-Shortlist
        </button>
    </form>
    @else
        <p style="font-size:12px;color:#9ca3af;margin-bottom:1rem">No criteria defined yet.</p>
    @endif

    {{-- Add criterion form --}}
    <form method="POST" action="{{ route('admin.postings.criteria.store', $posting) }}">
        @csrf
        <div style="display:grid;grid-template-columns:2fr 1fr 2fr auto;gap:8px;align-items:end">
            <div>
                <label style="font-size:12px;color:#374151;display:block;margin-bottom:4px">Field</label>
                <select name="field"
                    style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:7px 10px;font-size:13px;outline:none">
                    <option value="nationality">Nationality</option>
                    <option value="min_experience_years">Min Experience (years)</option>
                    <option value="education_level">Education Level (1=Primary, 2=Secondary, 3=Tertiary)</option>
                    <option value="required_qualification">Required Qualification</option>
                </select>
            </div>
            <div>
                <label style="font-size:12px;color:#374151;display:block;margin-bottom:4px">Operator</label>
                <select name="operator"
                    style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:7px 10px;font-size:13px;outline:none">
                    <option value="=">=</option>
                    <option value=">=">>=</option>
                    <option value="<="><=</option>
                    <option value="contains">contains</option>
                </select>
            </div>
            <div>
                <label style="font-size:12px;color:#374151;display:block;margin-bottom:4px">Value</label>
                <input type="text" name="value" placeholder="e.g. Ghanaian or 2 or BSc"
                    style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:7px 10px;font-size:13px;outline:none">
            </div>
            <div>
                <button type="submit"
                    style="background:#006B3C;color:#fff;border:none;padding:8px 16px;border-radius:6px;font-size:13px;cursor:pointer;white-space:nowrap">
                    Add Criterion
                </button>
            </div>
        </div>
    </form>
</div>

    </div>
</div>

</body>
</html>