@extends('layouts.admin')

@section('content')



<style>

.report-page{
    --navy:#0f1a2d;
    --navy2:#162641;
    --line:#2a4165;
    --muted:#9db2d1;
    color:#e7efff;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:#fff;
    border:1px solid #3b567c;
    background:#172844;
    padding:9px 14px;
    border-radius:10px;
    text-decoration:none;
    font-weight:700;
    margin-bottom:18px;
    transition:.18s ease;
}

.back-btn:hover{
    color:#fff;
    background:#203657;
    border-color:#5276a8;
}

.report-download-box{
    background:#101b2f;
    border:1px solid var(--line);
    border-radius:14px;
    padding:18px;
    box-shadow:0 8px 24px rgba(0,0,0,.18);
    margin-bottom:18px;
    color:#e7efff;
}

.report-download-row{
    display:flex;
    align-items:end;
    gap:12px;
    flex-wrap:wrap;
}

.report-download-row .form-group{
    min-width:180px;
}

.report-head{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:18px;
    flex-wrap:wrap;
    margin-bottom:22px;
}

.report-title{
    font-size:2rem;
    font-weight:800;
    color:#fff;
    margin:0;
}

.report-title i{
    color:#60a5fa;
}

.report-subtitle{
    color:#9fb0cc;
    margin-top:6px;
}

.period-bar{
    display:flex;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;
}

.period-btn{
    border:1px solid #304b72;
    background:#14223a;
    color:#dce7f7;
    padding:9px 15px;
    border-radius:10px;
    font-weight:700;
    text-decoration:none;
}

.period-btn:hover{
    background:#1b3150;
    color:#fff;
}

.period-btn.active{
    background:#2563eb;
    color:#fff;
    border-color:#2563eb;
}

.download-btn{
    border:0;
    background:#198754;
    color:#fff;
    padding:10px 16px;
    border-radius:10px;
    font-weight:700;
}

.metric-grid{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:14px;
    margin-bottom:18px;
}

.metric-card{
    background:#101b2f;
    border-radius:14px;
    padding:18px;
    border:1px solid var(--line);
    box-shadow:0 8px 24px rgba(0,0,0,.18);
}

.metric-card small{
    color:var(--muted);
    display:block;
    margin-bottom:7px;
}

.metric-card strong{
    font-size:1.7rem;
    color:#fff;
}

.chart-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
    margin-bottom:18px;
}

.chart-card,
.table-card{
    background:#101b2f;
    border:1px solid var(--line);
    border-radius:14px;
    box-shadow:0 8px 24px rgba(0,0,0,.18);
    color:#e7efff;
}

.chart-card{
    padding:18px;
    min-height:350px;
}

.chart-wrap{
    height:280px;
}

.card-heading{
    font-weight:800;
    color:#fff;
    margin-bottom:14px;
}

.table-card{
    overflow:hidden;
}

.table-card .table{
    margin:0;
    --bs-table-bg:#101b2f;
    --bs-table-color:#dce7f7;
    --bs-table-border-color:#263a59;
    --bs-table-hover-bg:#182844;
    --bs-table-hover-color:#fff;
}

.table-card th{
    background:#16243b !important;
    color:#b8c7e0 !important;
    border-color:#2a4165 !important;
}

.table-card td{
    background:#101b2f !important;
    color:#dce7f7 !important;
    border-color:#263a59 !important;
}

/* MAIN EMPLOYEE SELECTION CARD */
.report-page > .card.border-0.shadow-sm.mb-4{
    background:#101b2f !important;
    border:1px solid #2a4165 !important;
    box-shadow:0 8px 24px rgba(0,0,0,.18) !important;
}

.report-page > .card.border-0.shadow-sm.mb-4 > .card-body{
    background:#101b2f !important;
    color:#e7efff !important;
    border-radius:14px;
}

.report-page .form-label{
    color:#fff !important;
}

.report-page .form-select,
.report-page .form-control{
    background:#0a1528 !important;
    color:#fff !important;
    border:1px solid #304b72 !important;
}

.report-page .form-select:focus,
.report-page .form-control:focus{
    background:#0a1528 !important;
    color:#fff !important;
    border-color:#60a5fa !important;
    box-shadow:0 0 0 .2rem rgba(96,165,250,.12) !important;
}

.report-page .form-select option{
    background:#101b2f;
    color:#fff;
}

.report-page .btn-primary{
    background:#2563eb !important;
    border-color:#2563eb !important;
    color:#fff !important;
}

.report-page .btn-primary:hover{
    background:#1d4ed8 !important;
    border-color:#1d4ed8 !important;
}

.report-page .alert-info{
    background:#142a46 !important;
    color:#d7e8ff !important;
    border:1px solid #31598f !important;
}

.report-page .alert-secondary{
    background:#172844 !important;
    color:#dce7f7 !important;
    border:1px solid #304b72 !important;
}

.report-page .alert-danger{
    background:rgba(220,38,38,.14) !important;
    color:#fecaca !important;
    border:1px solid rgba(248,113,113,.30) !important;
}

.report-page .text-muted{
    color:#9db2d1 !important;
}

@media(max-width:992px){
    .metric-grid{grid-template-columns:repeat(2,1fr)}
    .chart-grid{grid-template-columns:1fr}
}

@media(max-width:576px){
    .metric-grid{grid-template-columns:1fr}
    .report-title{font-size:1.65rem}
}



/* ==========================================================
   PROFESSIONAL AI BEHAVIOUR PREDICTION HISTORY TABLE
   ========================================================== */

.prediction-history-card{
    overflow:hidden;
}

.prediction-history-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:16px 18px;
    background:#0e192c;
    border-bottom:1px solid #2a4165;
}

.prediction-history-title{
    display:flex;
    align-items:center;
    gap:9px;
    color:#ffffff;
    font-weight:800;
}

.prediction-history-title i{
    color:#60a5fa;
}

.prediction-history-count{
    padding:5px 10px;
    border-radius:999px;
    background:#172844;
    border:1px solid #304b72;
    color:#9fc3ff;
    font-size:.75rem;
    font-weight:700;
    white-space:nowrap;
}

.prediction-table-scroll{
    max-height:520px;
    overflow:auto;
}

.prediction-table{
    width:100%;
    min-width:900px;
    table-layout:fixed;
    margin:0!important;
}

.prediction-table thead th{
    position:sticky;
    top:0;
    z-index:2;
    padding:11px 14px!important;
    background:#16243b!important;
    color:#9db2d1!important;
    border-color:#2a4165!important;
    font-size:.72rem;
    font-weight:800;
    letter-spacing:.05em;
    text-transform:uppercase;
    white-space:nowrap;
}

.prediction-table tbody td{
    padding:12px 14px!important;
    vertical-align:middle!important;
    background:#101b2f!important;
    color:#dce7f7!important;
    border-color:#243957!important;
    font-size:.9rem;
}

.prediction-table tbody tr:hover td{
    background:#172844!important;
}

/* Column widths */
.prediction-table th:nth-child(1),
.prediction-table td:nth-child(1){width:28%}

.prediction-table th:nth-child(2),
.prediction-table td:nth-child(2){width:18%}

.prediction-table th:nth-child(3),
.prediction-table td:nth-child(3){width:16%}

.prediction-table th:nth-child(4),
.prediction-table td:nth-child(4){width:19%}

.prediction-table th:nth-child(5),
.prediction-table td:nth-child(5){width:19%}

/* Date */
.prediction-date{
    color:#f8fafc;
    font-weight:700;
    line-height:1.25;
}

.prediction-time{
    margin-top:3px;
    color:#8096b5;
    font-size:.76rem;
}

/* Pills */
.prediction-pill{
    display:inline-flex;
    align-items:center;
    gap:6px;
    width:fit-content;
    padding:5px 9px;
    border-radius:999px;
    font-size:.75rem;
    font-weight:800;
    white-space:nowrap;
}

.prediction-pill.normal{
    color:#34d399;
    background:rgba(52,211,153,.10);
    border:1px solid rgba(52,211,153,.28);
}

.prediction-pill.suspicious{
    color:#fb7185;
    background:rgba(251,113,133,.10);
    border:1px solid rgba(251,113,133,.28);
}

.prediction-pill.neutral{
    color:#a9bad3;
    background:#172844;
    border:1px solid #304b72;
}

.prediction-pill.low{
    color:#34d399;
    background:rgba(52,211,153,.10);
    border:1px solid rgba(52,211,153,.28);
}

.prediction-pill.medium{
    color:#fbbf24;
    background:rgba(251,191,36,.10);
    border:1px solid rgba(251,191,36,.28);
}

.prediction-pill.high{
    color:#f87171;
    background:rgba(248,113,113,.10);
    border:1px solid rgba(248,113,113,.28);
}

/* Score bars */
.score-cell{
    display:flex;
    align-items:center;
    gap:10px;
}

.score-track{
    width:88px;
    height:7px;
    border-radius:999px;
    background:#22324d;
    overflow:hidden;
    flex:0 0 auto;
}

.score-fill{
    height:100%;
    border-radius:999px;
}

.score-fill.risk-low{background:#34d399}
.score-fill.risk-medium{background:#fbbf24}
.score-fill.risk-high{background:#f87171}
.score-fill.confidence{background:#60a5fa}

.score-text{
    min-width:54px;
    color:#ffffff;
    font-size:.82rem;
    font-weight:800;
    white-space:nowrap;
}

.prediction-table-scroll::-webkit-scrollbar{
    width:8px;
    height:8px;
}

.prediction-table-scroll::-webkit-scrollbar-track{
    background:#0d1728;
}

.prediction-table-scroll::-webkit-scrollbar-thumb{
    background:#304b72;
    border-radius:999px;
}

</style>



<div class="container-fluid py-4 report-page">

    <a href="{{ route('admin.ai.assistant') }}" class="back-btn">

        <i class="bi bi-arrow-left"></i>

        Back to AI Security Assistant

    </a>

    <div class="report-head">

        <div>

            <h1 class="report-title"><i class="bi bi-person-badge me-2"></i>Employee Security Report</h1>

            <div class="report-subtitle">Investigate one employee's AI behaviour and activity.</div>

        </div>

    </div>



    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="POST" action="{{ route('admin.ai.employee.analyse') }}" class="row g-3 align-items-end">

                @csrf

                <div class="col-lg-5">

                    <label class="form-label fw-bold">Employee</label>

                    <select name="employee_id" class="form-select" required>

                        <option value="">Select employee</option>

                        @foreach($employees as $item)

                            <option value="{{ $item->id }}" {{ $employee && $employee->id === $item->id ? 'selected' : '' }}>

                                {{ $item->name }} - {{ $item->email }}

                            </option>

                        @endforeach

                    </select>

                </div>



                <div class="col-lg-4">

                    <label class="form-label fw-bold">Report Period</label>

                    <div class="period-bar">

                        @foreach(['day' => '1 Day', 'week' => '1 Week', 'month' => '1 Month'] as $key => $label)

                            <label class="period-btn {{ $period === $key ? 'active' : '' }}" style="cursor:pointer">

                                <input type="radio" name="period" value="{{ $key }}" {{ $period === $key ? 'checked' : '' }} hidden>

                                {{ $label }}

                            </label>

                        @endforeach

                    </div>

                </div>



                <div class="col-lg-3">

                    <button class="btn btn-primary w-100 fw-bold">Analyse Employee</button>

                </div>

            </form>

        </div>

    </div>



    @if($employee)



        <div class="report-download-box">



            <div class="card-heading mb-2">

                Generate Employee Report

            </div>



            <div class="text-muted mb-3">

                Generate a PDF report for {{ $employee->name }}.

            </div>



            <form

                method="POST"

                action="{{ route('admin.ai.employee.download') }}"

                class="report-download-row"

            >

                @csrf



                <input

                    type="hidden"

                    name="employee_id"

                    value="{{ $employee->id }}"

                >



                <input

                    type="hidden"

                    name="period"

                    value="{{ $period }}"

                >



                <div>



                    <button

                        type="submit"

                        class="download-btn"

                    >

                        <i class="bi bi-download me-1"></i>

                        Generate & Download Report

                    </button>



                </div>



            </form>



        </div>



        



        @if($securityOverrideActive ?? false)
            <div class="alert alert-danger border-0 shadow-sm mb-3">
                <div class="fw-bold mb-1">
                    <i class="bi bi-shield-exclamation me-1"></i>
                    Confirmed Malware Event — Employee High Risk
                </div>
                <div>{{ $effectiveRiskReason }}</div>
                <div class="mt-2">
                    The AI behaviour prediction is preserved, but the employee's
                    effective security risk is overridden by this confirmed
                    security event until the alert is reviewed or resolved.
                </div>
            </div>
        @endif

        <div class="metric-grid">
            <div class="metric-card">
                <small>Effective Security Status</small>
                <strong class="{{ ($effectivePrediction ?? '') === 'Suspicious' ? 'text-danger' : '' }}">
                    {{ $effectivePrediction ?? 'No Data' }}
                </strong>
            </div>
            <div class="metric-card">
                <small>Effective Risk Level</small>
                <strong class="{{ ($effectiveRiskLevel ?? '') === 'High' ? 'text-danger' : '' }}">
                    {{ $effectiveRiskLevel ?? 'No Data' }}
                </strong>
            </div>
            <div class="metric-card">
                <small>Effective Risk Score</small>
                <strong>{{ number_format((float)($effectiveRiskScore ?? 0), 2) }}%</strong>
            </div>
            <div class="metric-card">
                <small>AI Behaviour Confidence</small>
                <strong>{{ number_format((float)($latestPrediction->confidence ?? 0), 2) }}%</strong>
            </div>
        </div>

        @if($latestPrediction)
            <div class="alert alert-secondary border-0 mb-3">
                <strong>Raw AI Behaviour Model:</strong>
                {{ $latestPrediction->prediction }}
                / {{ $latestPrediction->risk_level }}
                / {{ number_format((float)$latestPrediction->risk_score, 2) }}%
            </div>
        @endif



        <div class="chart-grid">

            <div class="chart-card">

                <div class="card-heading">Effective Risk Score Trend</div>

                <div class="chart-wrap"><canvas id="riskTrend"></canvas></div>

            </div>



            <div class="chart-card">

                <div class="card-heading">Employee Activity</div>

                <div class="chart-wrap"><canvas id="activityChart"></canvas></div>

            </div>

        </div>



        <div class="table-card prediction-history-card">

            <div class="prediction-history-head">

                <div class="prediction-history-title">
                    <i class="bi bi-activity"></i>
                    AI Behaviour Prediction History
                </div>

                <div class="prediction-history-count">
                    {{ $predictions->count() }} records
                </div>

            </div>

            <div class="prediction-table-scroll">

                <table class="table prediction-table">

                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Prediction</th>
                            <th>Risk</th>
                            <th>Risk Score</th>
                            <th>Confidence</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($predictions->sortByDesc('predicted_at') as $row)

                            @php
                                $prediction = strtolower($row->prediction ?? 'no data');
                                $riskLevel = strtolower($row->risk_level ?? 'no data');
                                $riskScore = max(0, min(100, (float)($row->risk_score ?? 0)));
                                $confidence = max(0, min(100, (float)($row->confidence ?? 0)));
                            @endphp

                            <tr>

                                <td>
                                    @if($row->predicted_at)
                                        <div class="prediction-date">
                                            {{ optional($row->predicted_at)->format('d M Y') }}
                                        </div>

                                        <div class="prediction-time">
                                            {{ optional($row->predicted_at)->format('h:i A') }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if($prediction === 'normal')
                                        <span class="prediction-pill normal">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Normal
                                        </span>
                                    @elseif($prediction === 'suspicious')
                                        <span class="prediction-pill suspicious">
                                            <i class="bi bi-exclamation-triangle-fill"></i>
                                            Suspicious
                                        </span>
                                    @else
                                        <span class="prediction-pill neutral">
                                            {{ ucfirst($prediction) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($riskLevel === 'low')
                                        <span class="prediction-pill low">Low</span>
                                    @elseif($riskLevel === 'medium')
                                        <span class="prediction-pill medium">Medium</span>
                                    @elseif($riskLevel === 'high')
                                        <span class="prediction-pill high">High</span>
                                    @else
                                        <span class="prediction-pill neutral">
                                            {{ ucfirst($riskLevel) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="score-cell">

                                        <div class="score-track">
                                            <div
                                                class="score-fill {{ $riskLevel === 'high' ? 'risk-high' : ($riskLevel === 'medium' ? 'risk-medium' : 'risk-low') }}"
                                                style="width: {{ $riskScore }}%"
                                            ></div>
                                        </div>

                                        <span class="score-text">
                                            {{ number_format($riskScore, 2) }}%
                                        </span>

                                    </div>
                                </td>

                                <td>
                                    <div class="score-cell">

                                        <div class="score-track">
                                            <div
                                                class="score-fill confidence"
                                                style="width: {{ $confidence }}%"
                                            ></div>
                                        </div>

                                        <span class="score-text">
                                            {{ number_format($confidence, 2) }}%
                                        </span>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No AI behaviour predictions in this period.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        Chart.defaults.color = '#b8c7e0';
        Chart.defaults.borderColor = 'rgba(148,163,184,.16)';
        </script>

        <script>

        new Chart(document.getElementById('riskTrend'), {

            type:'line',

            data:{labels:@json($riskTrendLabels),datasets:[{label:'Effective Risk Score %',data:@json($riskTrendValues),tension:.3,borderColor:'#60a5fa',backgroundColor:'rgba(96,165,250,.18)',pointBackgroundColor:'#60a5fa',pointBorderColor:'#60a5fa'}]},

            options:{responsive:true,maintainAspectRatio:false,scales:{y:{beginAtZero:true,max:100}}}

        });



        new Chart(document.getElementById('activityChart'), {

            type:'bar',

            data:{

                labels:['Successful Login','Failed Login','Uploads','Downloads','Deletes','Permission Denied','Failed Keys','New IP','New Device','Malware Detected'],

                datasets:[{label:'Events',backgroundColor:'#3b82f6',borderColor:'#60a5fa',borderWidth:1,data:[

                    {{ $activitySummary['successful_logins'] }},

                    {{ $activitySummary['failed_logins'] }},

                    {{ $activitySummary['uploads'] }},

                    {{ $activitySummary['downloads'] }},

                    {{ $activitySummary['deletes'] }},

                    {{ $activitySummary['permission_denied'] }},

                    {{ $activitySummary['failed_keys'] }},

                    {{ $activitySummary['new_ip'] }},

                    {{ $activitySummary['new_device'] }},
                    {{ $activitySummary['malware_detected'] ?? 0 }}

                ]}]

            },

            options:{responsive:true,maintainAspectRatio:false,indexAxis:'y',plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,ticks:{precision:0}}}}

        });

        </script>

    @else

        <div class="alert alert-info">Select an employee and a reporting period to begin the analysis.</div>

    @endif

</div>



<script>

document.querySelectorAll('input[name="period"]').forEach(function(input){

    input.addEventListener('change', function(){

        document.querySelectorAll('input[name="period"]').forEach(function(i){

            i.closest('label').classList.toggle('active', i.checked);

        });

    });

});

</script>

@endsection
