<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Details — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f9fafb;min-height:100vh}
        .nav{background:#006B3C;padding:0 2rem;display:flex;align-items:center;justify-content:space-between;height:60px}
        .nav-brand{display:flex;align-items:center;gap:10px}
        .nav-logo{width:36px;height:36px;border-radius:50%;background:#FDB913;color:#006B3C;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
        .nav-title{color:#fff;font-size:14px;font-weight:500}
        .nav-links{display:flex;gap:24px}
        .nav-links a{color:rgba(255,255,255,0.75);text-decoration:none;font-size:13px}
        .nav-links a:hover{color:#fff}
        .nav-user{display:flex;align-items:center;gap:12px}
        .nav-user span{color:rgba(255,255,255,0.75);font-size:13px}
        .btn-logout{background:none;border:1px solid rgba(255,255,255,0.3);color:rgba(255,255,255,0.75);padding:5px 14px;border-radius:6px;font-size:12px;cursor:pointer}
        .main{max-width:600px;margin:0 auto;padding:2rem 1.5rem}
        .page-head{margin-bottom:1.5rem}
        .page-head h1{font-size:20px;font-weight:600;color:#111827;margin-bottom:4px}
        .page-head p{font-size:13px;color:#6b7280}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:2rem}
        .field{margin-bottom:1.25rem}
        .field label{display:block;font-size:13px;color:#374151;font-weight:500;margin-bottom:5px}
        .field input{width:100%;border:1px solid #d1d5db;border-radius:8px;padding:9px 12px;font-size:13px;outline:none;color:#111}
        .field input:focus{border-color:#006B3C}
        .row2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .req{color:#dc2626;margin-left:2px}
        .btn-save{background:#006B3C;color:#fff;border:none;padding:10px 28px;border-radius:8px;font-size:13px;font-weight:500;cursor:pointer}
        .btn-save:hover{background:#005530}
        .alert{background:#f0faf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:13px;color:#065f46;margin-bottom:1.5rem}
        .error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:1rem}
        .approved-badge{background:#dcfce7;color:#166534;font-size:12px;padding:4px 12px;border-radius:20px;display:inline-block;margin-bottom:1rem}
        .pending-badge{background:#fef3c7;color:#92400e;font-size:12px;padding:4px 12px;border-radius:20px;display:inline-block;margin-bottom:1rem}
        .info-row{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f3f4f6;font-size:13px}
        .info-row:last-child{border-bottom:none}
        .info-label{color:#6b7280}
        .info-value{color:#111827;font-weight:500}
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

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="page-head">
        <h1>Bank Details</h1>
        <p>Provide your bank account information for salary payments.</p>
    </div>

    @if($bankDetail)
        <div class="card" style="margin-bottom:1.5rem">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
                <h2 style="font-size:14px;font-weight:600;color:#111827">Current Bank Details</h2>
                @if($bankDetail->approved)
                    <span class="approved-badge">✓ Approved</span>
                @else
                    <span class="pending-badge">Pending Approval</span>
                @endif
            </div>
            <div class="info-row">
                <span class="info-label">Bank Name</span>
                <span class="info-value">{{ $bankDetail->bank_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Branch</span>
                <span class="info-value">{{ $bankDetail->branch }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Account Name</span>
                <span class="info-value">{{ $bankDetail->account_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Account Number</span>
                <span class="info-value">{{ $bankDetail->account_number }}</span>
            </div>
            @if($bankDetail->sort_code)
            <div class="info-row">
                <span class="info-label">Sort Code</span>
                <span class="info-value">{{ $bankDetail->sort_code }}</span>
            </div>
            @endif
            @if($bankDetail->approved)
            <div class="info-row">
                <span class="info-label">Approved on</span>
                <span class="info-value">{{ $bankDetail->approved_at->format('d F Y') }}</span>
            </div>
            @endif
        </div>
    @endif

    @if(!$bankDetail || !$bankDetail->approved)
    <div class="card">
        <h2 style="font-size:14px;font-weight:600;color:#111827;margin-bottom:1.5rem">
            {{ $bankDetail ? 'Update Bank Details' : 'Add Bank Details' }}
        </h2>
        <form method="POST" action="{{ route('applicant.bank-details.store') }}">
            @csrf
            <div class="row2">
                <div class="field">
                    <label>Bank Name <span class="req">*</span></label>
                    <input type="text" name="bank_name"
                           value="{{ old('bank_name', $bankDetail?->bank_name) }}"
                           placeholder="e.g. GCB Bank">
                </div>
                <div class="field">
                    <label>Branch <span class="req">*</span></label>
                    <input type="text" name="branch"
                           value="{{ old('branch', $bankDetail?->branch) }}"
                           placeholder="e.g. Legon Branch">
                </div>
            </div>
            <div class="field">
                <label>Account Name <span class="req">*</span></label>
                <input type="text" name="account_name"
                       value="{{ old('account_name', $bankDetail?->account_name) }}"
                       placeholder="Full name as it appears on account">
            </div>
            <div class="row2">
                <div class="field">
                    <label>Account Number <span class="req">*</span></label>
                    <input type="text" name="account_number"
                           value="{{ old('account_number', $bankDetail?->account_number) }}"
                           placeholder="e.g. 1234567890">
                </div>
                <div class="field">
                    <label>Sort Code</label>
                    <input type="text" name="sort_code"
                           value="{{ old('sort_code', $bankDetail?->sort_code) }}"
                           placeholder="Optional">
                </div>
            </div>
            <button type="submit" class="btn-save">Save Bank Details</button>
        </form>
    </div>
    @endif

</div>

</body>
</html>