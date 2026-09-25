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



        <!-- PROFESSIONAL_HISTORY_TABLE_V6 -->

<style id="professional-history-v6">

.prof-history-card {
    background: #101b2f;
    border: 1px solid #2a4165;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 20px;
}

.prof-history-header {
    background: #0e192c;
    border-bottom: 1px solid #2a4165;
    padding: 16px 18px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.prof-history-title {
    color: #ffffff;
    font-weight: 800;
    font-size: 16px;

    display: flex;
    align-items: center;
    gap: 9px;
}

.prof-history-title i {
    color: #60a5fa;
}

.prof-history-count {
    background: #172844;
    border: 1px solid #304b72;
    color: #9fc3ff;

    padding: 5px 10px;
    border-radius: 999px;

    font-size: 12px;
    font-weight: 700;
}

.prof-history-scroll {
    max-height: 520px;
    overflow-y: auto;
    overflow-x: auto;
}

.prof-history-table {
    width: 100%;
    min-width: 900px;
    margin: 0 !important;
    table-layout: fixed;
}

.prof-history-table thead th {
    position: sticky;
    top: 0;
    z-index: 5;

    background: #16243b !important;
    color: #9db2d1 !important;

    border-color: #2a4165 !important;

    padding: 12px 15px !important;

    font-size: 12px;
    font-weight: 800;

    text-transform: uppercase;
    letter-spacing: .04em;
}

.prof-history-table tbody td {
    background: #101b2f !important;
    color: #dce7f7 !important;

    border-color: #243957 !important;

    padding: 13px 15px !important;
    vertical-align: middle !important;

    font-size: 14px;
}

.prof-history-table tbody tr:hover td {
    background: #172844 !important;
}


/* COLUMN WIDTHS */

.prof-history-table th:nth-child(1),
.prof-history-table td:nth-child(1) {
    width: 27%;
}

.prof-history-table th:nth-child(2),
.prof-history-table td:nth-child(2) {
    width: 18%;
}

.prof-history-table th:nth-child(3),
.prof-history-table td:nth-child(3) {
    width: 15%;
}

.prof-history-table th:nth-child(4),
.prof-history-table td:nth-child(4) {
    width: 20%;
}

.prof-history-table th:nth-child(5),
.prof-history-table td:nth-child(5) {
    width: 20%;
}


/* DATE */

.history-date {
    color: #ffffff;
    font-weight: 700;
}

.history-time {
    color: #8096b5;
    font-size: 12px;
    margin-top: 3px;
}


/* BADGES */

.history-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    padding: 5px 10px;

    border-radius: 999px;

    font-size: 12px;
    font-weight: 800;
}

.history-normal {
    color: #34d399;
    background: rgba(52, 211, 153, .10);
    border: 1px solid rgba(52, 211, 153, .30);
}

.history-suspicious {
    color: #fb7185;
    background: rgba(251, 113, 133, .10);
    border: 1px solid rgba(251, 113, 133, .30);
}

.history-low {
    color: #34d399;
    background: rgba(52, 211, 153, .10);
    border: 1px solid rgba(52, 211, 153, .30);
}

.history-medium {
    color: #fbbf24;
    background: rgba(251, 191, 36, .10);
    border: 1px solid rgba(251, 191, 36, .30);
}

.history-high {
    color: #f87171;
    background: rgba(248, 113, 113, .10);
    border: 1px solid rgba(248, 113, 113, .30);
}

.history-neutral {
    color: #a9bad3;
    background: #172844;
    border: 1px solid #304b72;
}


/* SCORE BARS */

.history-score {
    display: flex;
    align-items: center;
    gap: 10px;
}

.history-track {
    width: 90px;
    height: 7px;

    background: #22324d;
    border-radius: 999px;

    overflow: hidden;
}

.history-fill {
    height: 100%;
    border-radius: 999px;
}

.history-fill-low {
    background: #34d399;
}

.history-fill-medium {
    background: #fbbf24;
}

.history-fill-high {
    background: #f87171;
}

.history-fill-confidence {
    background: #60a5fa;
}

.history-number {
    min-width: 58px;

    color: #ffffff;

    font-size: 13px;
    font-weight: 800;
}


/* SCROLLBAR */

.prof-history-scroll::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.prof-history-scroll::-webkit-scrollbar-track {
    background: #0d1728;
}

.prof-history-scroll::-webkit-scrollbar-thumb {
    background: #304b72;
    border-radius: 999px;
}

</style>


<div class="prof-history-card">

    <div class="prof-history-header">

        <div class="prof-history-title">

            <i class="bi bi-activity"></i>

            AI Behaviour Prediction History

        </div>


        <div class="prof-history-count">

            {{ $predictions->count() }} records

        </div>

    </div>


    <div class="prof-history-scroll">


        <table class="table prof-history-table">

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


                @forelse(
                    $predictions->sortByDesc('predicted_at')
                    as $row
                )


                    @php

                        $predictionText =
                            strtolower(
                                (string)
                                ($row->prediction ?? 'no data')
                            );


                        $riskText =
                            strtolower(
                                (string)
                                ($row->risk_level ?? 'no data')
                            );


                        $riskValue =
                            max(
                                0,
                                min(
                                    100,
                                    (float)
                                    ($row->risk_score ?? 0)
                                )
                            );


                        $confidenceValue =
                            max(
                                0,
                                min(
                                    100,
                                    (float)
                                    ($row->confidence ?? 0)
                                )
                            );

                    @endphp


                    <tr>


                        <!-- DATE -->

                        <td>

                            <div class="history-date">

                                {{
                                    optional(
                                        $row->predicted_at
                                    )->format('d M Y')
                                }}

                            </div>


                            <div class="history-time">

                                {{
                                    optional(
                                        $row->predicted_at
                                    )->format('h:i A')
                                }}

                            </div>

                        </td>



                        <!-- PREDICTION -->

                        <td>


                            @if(
                                $predictionText === 'normal'
                            )

                                <span
                                    class="history-badge history-normal"
                                >

                                    <i
                                        class="bi bi-check-circle-fill"
                                    ></i>

                                    Normal

                                </span>


                            @elseif(
                                $predictionText === 'suspicious'
                            )

                                <span
                                    class="history-badge history-suspicious"
                                >

                                    <i
                                        class="bi bi-exclamation-triangle-fill"
                                    ></i>

                                    Suspicious

                                </span>


                            @else

                                <span
                                    class="history-badge history-neutral"
                                >

                                    {{
                                        ucfirst(
                                            $predictionText
                                        )
                                    }}

                                </span>

                            @endif


                        </td>



                        <!-- RISK LEVEL -->

                        <td>


                            @if(
                                $riskText === 'low'
                            )

                                <span
                                    class="history-badge history-low"
                                >

                                    Low

                                </span>


                            @elseif(
                                $riskText === 'medium'
                            )

                                <span
                                    class="history-badge history-medium"
                                >

                                    Medium

                                </span>


                            @elseif(
                                $riskText === 'high'
                            )

                                <span
                                    class="history-badge history-high"
                                >

                                    High

                                </span>


                            @else

                                <span
                                    class="history-badge history-neutral"
                                >

                                    {{
                                        ucfirst(
                                            $riskText
                                        )
                                    }}

                                </span>

                            @endif


                        </td>



                        <!-- RISK SCORE -->

                        <td>


                            <div class="history-score">


                                <div class="history-track">


                                    <div
                                        class="
                                            history-fill

                                            {{
                                                $riskText === 'high'
                                                ? 'history-fill-high'
                                                :
                                                (
                                                    $riskText === 'medium'
                                                    ? 'history-fill-medium'
                                                    : 'history-fill-low'
                                                )
                                            }}
                                        "

                                        style="
                                            width:
                                            {{ $riskValue }}%
                                        "
                                    ></div>


                                </div>


                                <span class="history-number">

                                    {{
                                        number_format(
                                            $riskValue,
                                            2
                                        )
                                    }}%

                                </span>


                            </div>


                        </td>



                        <!-- CONFIDENCE -->

                        <td>


                            <div class="history-score">


                                <div class="history-track">


                                    <div
                                        class="
                                            history-fill
                                            history-fill-confidence
                                        "

                                        style="
                                            width:
                                            {{ $confidenceValue }}%
                                        "
                                    ></div>


                                </div>


                                <span class="history-number">

                                    {{
                                        number_format(
                                            $confidenceValue,
                                            2
                                        )
                                    }}%

                                </span>


                            </div>


                        </td>


                    </tr>


                @empty


                    <tr>

                        <td
                            colspan="5"
                            class="
                                text-center
                                py-4
                                text-muted
                            "
                        >

                            No AI behaviour predictions
                            in this period.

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

