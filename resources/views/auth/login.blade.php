<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f9fafb;min-height:100vh;display:flex;align-items:center;justify-content:center}
        .wrap{width:100%;max-width:420px;padding:1rem}
        .logo{width:64px;height:64px;border-radius:50%;background:#FDB913;color:#006B3C;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:18px;margin:0 auto 1rem}
        .head{text-align:center;margin-bottom:2rem}
        .head h1{font-size:18px;font-weight:600;color:#111827;margin-bottom:4px}
        .head p{font-size:13px;color:#6b7280}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:2rem;box-shadow:0 1px 3px rgba(0,0,0,0.06)}
        .tabs{display:flex;background:#f3f4f6;border-radius:8px;padding:4px;margin-bottom:1.5rem;gap:4px}
        .tab{flex:1;padding:8px;border:none;border-radius:6px;font-size:13px;font-weight:500;cursor:pointer;background:transparent;color:#6b7280;transition:all .15s}
        .tab.active{background:#006B3C;color:#fff}
        .field{margin-bottom:1rem}
        .field label{display:block;font-size:13px;color:#374151;margin-bottom:5px}
        .field input{width:100%;border:1px solid #d1d5db;border-radius:8px;padding:10px 14px;font-size:14px;outline:none;transition:border .15s}
        .field input:focus{border-color:#006B3C}
        .btn{width:100%;padding:11px;border:none;border-radius:8px;background:#006B3C;color:#fff;font-size:14px;font-weight:500;cursor:pointer;margin-top:8px;transition:background .15s}
        .btn:hover{background:#005530}
        .footer{text-align:center;font-size:13px;color:#6b7280;margin-top:1.5rem}
        .footer a{color:#006B3C;font-weight:500;text-decoration:none}
        .error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:1rem}
        .hidden{display:none}
    </style>
</head>
<body>
<div class="wrap">

    <div class="head">
        <div class="logo">UG</div>
        <h1>UG Recruitment Portal</h1>
        <p>University of Ghana — Office of the Registrar</p>
    </div>

    <div class="card">

        <div class="tabs">
            <button type="button" class="tab active" id="tab-non_staff" onclick="switchTab('non_staff')">
                Non-Staff
            </button>
            <button type="button" class="tab" id="tab-staff" onclick="switchTab('staff')">
                UG Staff
            </button>
        </div>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <input type="hidden" name="login_type" id="login_type" value="non_staff">

            <div id="non_staff_fields">
                <div class="field">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">
                </div>
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••">
                </div>
            </div>

            <div id="staff_fields" class="hidden">
                <div class="field">
                    <label>Staff ID</label>
                    <input type="text" name="staff_id" value="{{ old('staff_id') }}" placeholder="e.g. UG2024001">
                </div>
                <div class="field">
                    <label>PIN</label>
                    <input type="password" name="pin" placeholder="••••">
                </div>
            </div>

            <button type="submit" class="btn">Sign In</button>
        </form>

        <p class="footer">
            New applicant?
            <a href="{{ route('register') }}">Create an account</a>
        </p>

    </div>
</div>

<script>
function switchTab(type) {
    document.getElementById('login_type').value = type;
    document.getElementById('non_staff_fields').classList.toggle('hidden', type !== 'non_staff');
    document.getElementById('staff_fields').classList.toggle('hidden', type === 'non_staff');
    document.getElementById('tab-non_staff').classList.toggle('active', type === 'non_staff');
    document.getElementById('tab-staff').classList.toggle('active', type === 'staff');
}
</script>

</body>
</html>