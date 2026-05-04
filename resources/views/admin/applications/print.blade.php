<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Form — {{ $application->applicantProfile->fullName() }}</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:Arial,sans-serif;font-size:11pt;color:#000;background:#fff}
        .page{max-width:210mm;margin:0 auto;padding:20mm 18mm}
        h1{font-size:13pt;font-weight:bold;text-align:center;margin-bottom:4px}
        h2{font-size:11pt;font-weight:bold;text-align:center;margin-bottom:16px}
        .subtitle{text-align:center;font-size:10pt;margin-bottom:4px}
        .section{margin-bottom:18px}
        .section-title{font-weight:bold;font-size:11pt;border-bottom:1px solid #000;padding-bottom:2px;margin-bottom:8px}
        .field-row{display:flex;gap:4px;margin-bottom:6px;align-items:baseline}
        .field-label{font-size:10pt;min-width:160px;color:#444}
        .field-value{font-size:10pt;border-bottom:1px dotted #999;flex:1;padding-bottom:1px}
        .field-row.block{flex-direction:column}
        .field-row.block .field-value{border-bottom:none;border:1px solid #ccc;padding:4px;min-height:36px}
        table{width:100%;border-collapse:collapse;font-size:10pt;margin-top:6px}
        table th{background:#f0f0f0;padding:5px 6px;text-align:left;border:1px solid #ccc;font-size:9.5pt}
        table td{padding:5px 6px;border:1px solid #ccc;vertical-align:top}
        .posting-header{border:1.5px solid #006B3C;border-radius:4px;padding:8px 12px;margin-bottom:16px;background:#f0f7f3}
        .posting-header strong{font-size:12pt;display:block;color:#006B3C}
        .posting-header p{font-size:10pt}
        .signature-block{margin-top:24px;display:flex;justify-content:space-between}
        .sig-line{border-top:1px solid #000;min-width:200px;padding-top:4px;font-size:10pt}
        .no-print{text-align:center;padding:20px}
        .no-print button{background:#006B3C;color:#fff;padding:10px 24px;border:none;border-radius:6px;cursor:pointer;font-size:14px}
        @media print{.no-print{display:none}}
    </style>
</head>
<body>
<div class="page">

    <h1>UNIVERSITY OF GHANA</h1>
    <h2>APPLICATION TO JUNIOR AND SENIOR STAFF POSITIONS</h2>
    <p class="subtitle">This form is to be completed and returned to the Registrar, University of Ghana, P.O. Box LG 25, Legon.</p>

    <br>
    <div class="posting-header">
        <strong>{{ $application->posting->title }}</strong>
        <p>Department / Organisation: {{ $application->posting->department }}</p>
        <p style="margin-top:4px;font-size:9.5pt;color:#555">
            Application Ref: #{{ $application->id }} &nbsp;|&nbsp;
            Applied: {{ $application->applied_at->format('d F Y') }} &nbsp;|&nbsp;
            Status: {{ ucwords(str_replace('_', ' ', $application->status)) }}
        </p>
    </div>

    @php $p = $application->applicantProfile; @endphp

    {{-- Section 1: Personal Particulars --}}
    <div class="section">
        <div class="section-title">1. Personal Particulars</div>
        <div class="field-row">
            <span class="field-label">(a) Surname (Mr/Mrs/Miss):</span>
            <span class="field-value">{{ $p->title }} {{ strtoupper($p->surname) }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">(b) First Names:</span>
            <span class="field-value">{{ $p->first_name }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">(c) Former Names:</span>
            <span class="field-value">{{ $p->former_name ?? '—' }}</span>
        </div>
        <div class="field-row block">
            <span class="field-label">(d) Present Address in full:</span>
            <span class="field-value">{{ $p->address }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">(e) Telephone No:</span>
            <span class="field-value">{{ $p->phone }}</span>
            <span class="field-label" style="margin-left:16px">Email:</span>
            <span class="field-value">{{ $p->user->email }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">(f) Date and place of birth:</span>
            <span class="field-value">{{ $p->date_of_birth->format('d F Y') }}, {{ $p->place_of_birth }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">(g) Nationality:</span>
            <span class="field-value">{{ $p->nationality }}</span>
            <span class="field-label" style="margin-left:16px">Home Town:</span>
            <span class="field-value">{{ $p->hometown }}</span>
        </div>
        <div class="field-row">
            <span class="field-label">(i) Marital Status:</span>
            <span class="field-value">{{ $p->marital_status }}</span>
        </div>
        @if($p->spouse_name)
        <div class="field-row">
            <span class="field-label">(j) Name of Spouse:</span>
            <span class="field-value">{{ $p->spouse_name }}</span>
        </div>
        @endif
        @if($p->children->count() > 0)
        <div style="margin-top:6px">
            <span style="font-size:10pt">(k) Children:</span>
            <table style="margin-top:4px">
                <tr><th>Child's Name</th><th>Date of Birth</th></tr>
                @foreach($p->children as $child)
                <tr>
                    <td>{{ $child->name }}</td>
                    <td>{{ $child->date_of_birth->format('d F Y') }}</td>
                </tr>
                @endforeach
            </table>
        </div>
        @endif
    </div>

    {{-- Section 2: Education --}}
    <div class="section">
        <div class="section-title">2. Education and Training</div>
        <div style="font-size:10pt;margin-bottom:4px">(a) Where Educated:</div>
        <table>
            <tr><th>Institution</th><th>Level</th><th>From</th><th>To</th></tr>
            @forelse($p->education as $edu)
            <tr>
                <td>{{ $edu->institution }}</td>
                <td>{{ $edu->level }}</td>
                <td>{{ $edu->from_date->format('Y') }}</td>
                <td>{{ $edu->to_date?->format('Y') ?? 'Present' }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:#999">None recorded</td></tr>
            @endforelse
        </table>

        @if($p->qualifications->count() > 0)
        <div style="font-size:10pt;margin-top:10px;margin-bottom:4px">(b) Qualifications:</div>
        <table>
            <tr><th>Qualification</th><th>Awarding Institution</th><th>Date Obtained</th></tr>
            @foreach($p->qualifications as $q)
            <tr>
                <td>{{ $q->qualification }}</td>
                <td>{{ $q->awarding_institution ?? '—' }}</td>
                <td>{{ $q->date_obtained->format('d F Y') }}</td>
            </tr>
            @endforeach
        </table>
        @endif
    </div>

    {{-- Section 3: Previous Employment --}}
    <div class="section">
        <div class="section-title">3. Previous Employment</div>
        @if($p->employmentHistory->count() > 0)
        <table>
            <tr><th>From</th><th>To</th><th>Employer Name &amp; Address</th><th>Position</th><th>Salary</th></tr>
            @foreach($p->employmentHistory as $job)
            <tr>
                <td>{{ $job->from_date->format('M Y') }}</td>
                <td>{{ $job->to_date?->format('M Y') ?? 'Present' }}</td>
                <td>{{ $job->employer_name }}<br><small>{{ $job->employer_address }}</small></td>
                <td>{{ $job->position }}</td>
                <td>{{ $job->salary ? number_format($job->salary) : '—' }}</td>
            </tr>
            @endforeach
        </table>
        @else
            <p style="font-size:10pt;color:#555">None indicated.</p>
        @endif
    </div>

    {{-- Section 4: Present Employment --}}
    <div class="section">
        <div class="section-title">4. Present Employment</div>
        @if($p->presentEmployment)
            @php $pe = $p->presentEmployment; @endphp
            <div class="field-row">
                <span class="field-label">Date Employed:</span>
                <span class="field-value">{{ $pe->date_employed->format('d F Y') }}</span>
            </div>
            <div class="field-row">
                <span class="field-label">Name of Employer:</span>
                <span class="field-value">{{ $pe->employer_name }}</span>
            </div>
            <div class="field-row block">
                <span class="field-label">Address of Employer:</span>
                <span class="field-value">{{ $pe->employer_address }}</span>
            </div>
            <div class="field-row">
                <span class="field-label">Position Held:</span>
                <span class="field-value">{{ $pe->position }}</span>
                <span class="field-label" style="margin-left:16px">Salary:</span>
                <span class="field-value">{{ $pe->salary ? number_format($pe->salary) : '—' }}</span>
            </div>
        @else
            <p style="font-size:10pt;color:#555">None indicated.</p>
        @endif

        <div style="margin-top:10px;font-size:10pt;font-weight:bold">(b) Names and Addresses of Two Referees:</div>
        @foreach($p->referees as $i => $ref)
        <div style="margin-top:6px">
            <span style="font-size:10pt">({{ ['i','ii'][$i] ?? $i+1 }}) {{ $ref->name }}</span><br>
            <span style="font-size:10pt;color:#555;margin-left:20px">{{ $ref->address }}</span>
        </div>
        @endforeach
    </div>

    {{-- Section 5: Additional Information --}}
    @if($p->additional_info)
    <div class="section">
        <div class="section-title">5. Additional Information</div>
        <div style="font-size:10pt;border:1px solid #ccc;padding:6px;min-height:40px">
            {{ $p->additional_info }}
        </div>
    </div>
    @endif

    {{-- Section 6: Declaration --}}
    <div class="section" style="margin-top:20px">
        <div class="section-title">6. Declaration</div>
        <p style="font-size:10pt">I certify that the information given on this form is correct.</p>
        <div class="signature-block" style="margin-top:24px">
            <div><div class="sig-line">Date</div></div>
            <div><div class="sig-line">Signature of Applicant</div></div>
        </div>
    </div>

    {{-- Office use --}}
    <div style="margin-top:24px;border-top:1px solid #ccc;padding-top:8px;font-size:9pt;color:#555">
        <strong>For Office Use Only</strong> &nbsp;|&nbsp;
        Status: {{ ucwords(str_replace('_', ' ', $application->status)) }}
        @if($application->averageScore()) &nbsp;|&nbsp; Average Interview Score: {{ number_format($application->averageScore(), 1) }}/100 @endif
    </div>

</div>

<div class="no-print">
    <button onclick="window.print()">Print / Save as PDF</button>
</div>
</body>
</html>