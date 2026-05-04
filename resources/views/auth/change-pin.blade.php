<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change PIN — UG Recruitment</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:sans-serif;background:#f9fafb;min-height:100vh;display:flex;align-items:center;justify-content:center}
        .wrap{width:100%;max-width:420px;padding:1rem}
        .logo{width:64px;height:64px;border-radius:50%;background:#FDB913;color:#006B3C;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:18px;margin:0 auto 1rem}
        .head{text-align:center;margin-bottom:2rem}
        .head h1{font-size:18px;font-weight:600;color:#111827;margin-bottom:4px}
        .head p{font-size:13px;color:#6b7280}
        .card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:2rem;box-shadow:0 1px 3px rgba(0,0,0,0.06)}
        .warning{background:#fffbeb;border:1px solid #fcd34d;border-radius:8px;padding:10px 14px;font-size:13px;color:#92400e;margin-bottom:1.5rem}
        .field{margin-bottom:1rem}
        .field label{display:block;font-size:13px;color:#374151;margin-bottom:5px}
        .field input{width:100%;border:1px solid #d1d5db;border-radius:8px;padding:10px 14px;font-size:14px;outline:none}
        .field input:focus{border-color:#006B3C}
        .error-text{font-size:12px;color:#dc2626;margin-top:4px}
        .btn{width:100%;padding:11px;border:none;border-radius:8px;background:#006B3C;color:#fff;font-size:14px;font-weight:500;cursor:pointer;margin-top:8px}
        .btn:hover{background:#005530}
        .error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:1rem}
    </style>
</head>
<body>
<div class="wrap">
    <div class="head">
        <div class="logo">UG</div>
        <h1>Change Your PIN</h1>
        <p>University of Ghana — Recruitment Portal</p>
    </div>

    <div class="card">

        @if(session('warning'))
            <div class="warning">{{ session('warning') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <p style="font-size:13px;color:#6b7280;margin-bottom:1.5rem">
            You are required to change your temporary PIN before continuing.
        </p>

        <form method="POST" action="{{ route('change-pin.update') }}">
            @csrf
            <div class="field">
                <label>Current PIN</label>
                <input type="password" name="current_pin" placeholder="Enter your temporary PIN">
            </div>
            <div class="field">
                <label>New PIN</label>
                <input type="password" name="new_pin" placeholder="Choose a new PIN (min 4 digits)">
            </div>
            <div class="field">
                <label>Confirm New PIN</label>
                <input type="password" name="new_pin_confirmation" placeholder="Repeat new PIN">
            </div>
            <button type="submit" class="btn">Change PIN</button>
        </form>
    </div>
</div>
</body>
</html>