<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Posting — Admin</title>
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
        .content{flex:1;display:flex;flex-direction:column}
        .topbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:0 2rem;height:56px;display:flex;align-items:center}
        .topbar h1{font-size:16px;font-weight:600;color:#111827}
        .main{padding:1.5rem 2rem}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:2rem;max-width:700px}
        .field{margin-bottom:1.25rem}
        .field label{display:block;font-size:13px;color:#374151;font-weight:500;margin-bottom:5px}
        .field input,.field select,.field textarea{width:100%;border:1px solid #d1d5db;border-radius:7px;padding:9px 12px;font-size:13px;outline:none;font-family:sans-serif;color:#111}
        .field input:focus,.field select:focus,.field textarea:focus{border-color:#006B3C}
        .field textarea{resize:vertical;min-height:100px}
        .row2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .req{color:#dc2626;margin-left:2px}
        .actions{display:flex;gap:10px;margin-top:1.5rem}
        .btn-save{background:#006B3C;color:#fff;border:none;padding:9px 24px;border-radius:7px;font-size:13px;font-weight:500;cursor:pointer}
        .btn-save:hover{background:#005530}
        .btn-cancel{background:#fff;color:#6b7280;border:1px solid #d1d5db;padding:9px 20px;border-radius:7px;font-size:13px;text-decoration:none}
        .error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:7px;padding:10px 14px;font-size:13px;margin-bottom:1rem}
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
        <h1>New Job Posting</h1>
    </div>

    <div class="main">
        @if($errors->any())
            <div class="error" style="max-width:700px;margin-bottom:1rem">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <form method="POST" action="{{ route('admin.postings.store') }}">
                @csrf

                <div class="row2">
                    <div class="field">
                        <label>Job Title <span class="req">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Administrative Assistant">
                    </div>
                    <div class="field">
                        <label>Department <span class="req">*</span></label>
                        <input type="text" name="department" value="{{ old('department') }}" placeholder="e.g. Finance">
                    </div>
                </div>

                <div class="field">
                    <label>Description <span class="req">*</span></label>
                    <textarea name="description" placeholder="Describe the role...">{{ old('description') }}</textarea>
                </div>

                <div class="field">
                    <label>Responsibilities</label>
                    <textarea name="responsibilities" placeholder="Key responsibilities...">{{ old('responsibilities') }}</textarea>
                </div>

                <div class="row2">
                    <div class="field">
                        <label>Status <span class="req">*</span></label>
                        <select name="status">
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Application Deadline</label>
                        <input type="date" name="deadline" value="{{ old('deadline') }}">
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn-save">Create Posting</button>
                    <a href="{{ route('admin.postings.index') }}" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>