@extends('layouts.admin')
@section('content')

<style>
.report-page{
    --card:#101b2f;
    --card2:#14223a;
    --line:#2a4165;
    --muted:#9db2d1;
    --text:#e7efff;
    --blue:#2563eb;
    color:var(--text);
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
    background:var(--card);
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
    background:var(--card);
    border:1px solid var(--line);
    border-radius:14px;
    box-shadow:0 8px 24px rgba(0,0,0,.18);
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

/* Professional employee summary table */
.table-card{
    overflow:hidden;
}

.behaviour-table-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:16px 18px;
    background:#0e192c;
    border-bottom:1px solid var(--line);
}

.behaviour-table-title{
    display:flex;
    align-items:center;
    gap:9px;
    color:#fff;
    font-weight:800;
}

.behaviour-table-title i{
    color:#60a5fa;
}

.behaviour-table-count{
    padding:5px 10px;
    border-radius:999px;
    background:#172844;
    border:1px solid #304b72;
    color:#9fc3ff;
    font-size:.75rem;
    font-weight:700;
    white-space:nowrap;
}

.behaviour-table-scroll{
    max-height:480px;
    overflow:auto;
}

.behaviour-table{
    width:100%;
    min-width:1050px;
    table-layout:fixed;
    margin:0!important;
}

.behaviour-table thead th{
    position:sticky;
    top:0;
    z-index:2;
    background:#16243b!important;
    color:#9db2d1!important;
    border-color:#2a4165!important;
    padding:11px 14px!important;
    font-size:.72rem;
    font-weight:800;
    letter-spacing:.05em;
    text-transform:uppercase;
    white-space:normal;
    line-height:1.2;
}

.behaviour-table tbody td{
    background:#101b2f!important;
    color:#dce7f7!important;
    border-color:#243957!important;
    padding:12px 14px!important;
    vertical-align:middle!important;
    font-size:.9rem;
}

.behaviour-table tbody tr:hover td{
    background:#172844!important;
}

.behaviour-table th:nth-child(1),
.behaviour-table td:nth-child(1){width:23%}

.behaviour-table th:nth-child(2),
.behaviour-table td:nth-child(2){width:16%}

.behaviour-table th:nth-child(3),
.behaviour-table td:nth-child(3){width:12%}

.behaviour-table th:nth-child(4),
.behaviour-table td:nth-child(4){width:15%}

.behaviour-table th:nth-child(5),
.behaviour-table td:nth-child(5){width:18%}

.behaviour-table th:nth-child(6),
.behaviour-table td:nth-child(6){width:16%}

.employee-cell{
    display:flex;
    align-items:center;
    gap:10px;
    min-width:0;
}

.employee-icon{
    width:34px;
    height:34px;
    min-width:34px;
    border-radius:10px;
    display:grid;
    place-items:center;
    background:#172844;
    border:1px solid #2f4b73;
    color:#60a5fa;
}

.employee-name{
    color:#f8fafc;
    font-weight:700;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.data-pill{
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

.pred-normal{
    color:#34d399;
    background:rgba(52,211,153,.10);
    border:1px solid rgba(52,211,153,.28);
}

.pred-suspicious{
    color:#fb7185;
    background:rgba(251,113,133,.10);
    border:1px solid rgba(251,113,133,.28);
}

.pred-neutral{
    color:#a9bad3;
    background:#172844;
    border:1px solid #304b72;
}

.risk-low{
    color:#34d399;
    background:rgba(52,211,153,.10);
    border:1px solid rgba(52,211,153,.28);
}

.risk-medium{
    color:#fbbf24;
    background:rgba(251,191,36,.10);
    border:1px solid rgba(251,191,36,.28);
}

.risk-high{
    color:#f87171;
    background:rgba(248,113,113,.10);
    border:1px solid rgba(248,113,113,.28);
}

.count-value{
    color:#fff;
    font-weight:800;
}

.suspicious-count{
    color:#fb7185;
    font-weight:800;
}

.risk-score{
    display:flex;
    align-items:center;
    gap:8px;
}

.risk-score-bar{
    width:62px;
    height:6px;
    border-radius:999px;
    background:#22324d;
    overflow:hidden;
}

.risk-score-fill{
    height:100%;
    border-radius:999px;
    background:#60a5fa;
}

.risk-score-text{
    color:#fff;
    font-weight:800;
    font-size:.82rem;
    white-space:nowrap;
}

.empty-row{
    text-align:center;
    color:#9db2d1!important;
    padding:24px!important;
}

.behaviour-table-scroll::-webkit-scrollbar{
    width:8px;
    height:8px;
}

.behaviour-table-scroll::-webkit-scrollbar-track{
    background:#0d1728;
}

.behaviour-table-scroll::-webkit-scrollbar-thumb{
    background:#304b72;
    border-radius:999px;
}

@media(max-width:992px){
    .metric-grid{grid-template-columns:repeat(2,1fr)}
    .chart-grid{grid-template-columns:1fr}
}

@media(max-width:576px){
    .metric-grid{grid-template-columns:1fr}
    .report-title{font-size:1.65rem}
}


/* Final alignment correction for Behaviour Summary */
.behaviour-table th:nth-child(3),
.behaviour-table th:nth-child(4),
.behaviour-table th:nth-child(5),
.behaviour-table th:nth-child(6),
.behaviour-table td:nth-child(3),
.behaviour-table td:nth-child(4),
.behaviour-table td:nth-child(5),
.behaviour-table td:nth-child(6){
    text-align:center;
}

.behaviour-table td:nth-child(6) .risk-score{
    justify-content:center;
}

</style>

<div class="container-fluid py-4 report-page">
    <a href="{{ route('admin.ai.assistant') }}" class="back-btn">
        <i class="bi bi-arrow-left"></i>
        Back to AI Security Assistant
    </a>
    <div class="report-head">
        <div>
            <h1 class="report-title"><i class="bi bi-people me-2"></i>User Behaviour Report</h1>
            <div class="report-subtitle">Compare AI behaviour predictions and risk across employees.</div>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <div class="period-bar">
                <a class="period-btn {{ $period === 'day' ? 'active' : '' }}" href="{{ route('admin.ai.threat.report', ['period' => 'day']) }}">1 Day</a>
                <a class="period-btn {{ $period === 'week' ? 'active' : '' }}" href="{{ route('admin.ai.threat.report', ['period' => 'week']) }}">1 Week</a>
                <a class="period-btn {{ $period === 'month' ? 'active' : '' }}" href="{{ route('admin.ai.threat.report', ['period' => 'month']) }}">1 Month</a>
            </div>

            <form method="POST" action="{{ route('admin.ai.threat.download') }}">
                @csrf
                <input type="hidden" name="period" value="{{ $period }}">
                <button class="download-btn"><i class="bi bi-download me-1"></i>Generate & Download Report</button>
            </form>
        </div>
    </div>

    <div class="metric-grid">
        <div class="metric-card"><small>Monitored Employees</small><strong>{{ $statistics['employees'] }}</strong></div>
        <div class="metric-card"><small>Total Predictions</small><strong>{{ $statistics['total'] }}</strong></div>
        <div class="metric-card"><small>Normal Behaviour</small><strong>{{ $statistics['normal'] }}</strong></div>
        <div class="metric-card"><small>Suspicious Behaviour</small><strong>{{ $statistics['suspicious'] }}</strong></div>
    </div>

    <div class="chart-grid">
        <div class="chart-card">
            <div class="card-heading">AI Behaviour Distribution</div>
            <div class="chart-wrap"><canvas id="behaviourChart"></canvas></div>
        </div>

        <div class="chart-card">
            <div class="card-heading">Risk Level Distribution</div>
            <div class="chart-wrap"><canvas id="riskChart"></canvas></div>
        </div>
    </div>

    <div class="chart-card mb-4">
        <div class="card-heading">Employee Average Risk Comparison</div>
        <div class="chart-wrap"><canvas id="employeeRiskChart"></canvas></div>
    </div>

    <div class="table-card">

        <div class="behaviour-table-head">

            <div class="behaviour-table-title">
                <i class="bi bi-people-fill"></i>
                Employee Behaviour Summary
            </div>

            <div class="behaviour-table-count">
                {{ $employeeBehaviour->count() }} employees
            </div>

        </div>

        <div class="behaviour-table-scroll">

            <table class="table behaviour-table">

                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Prediction</th>
                        <th>Risk</th>
                        <th>Total Predictions</th>
                        <th>Suspicious Predictions</th>
                        <th>Avg. Risk</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($employeeBehaviour as $row)

                        @php
                            $prediction = strtolower($row['latest']->prediction ?? 'no data');
                            $riskLevel = strtolower($row['latest']->risk_level ?? 'no data');
                            $averageRisk = max(0, min(100, (float)($row['average_risk'] ?? 0)));
                        @endphp

                        <tr>

                            <td>
                                <div class="employee-cell">
                                    <div class="employee-icon">
                                        <i class="bi bi-person"></i>
                                    </div>

                                    <div
                                        class="employee-name"
                                        title="{{ $row['employee']->name }}"
                                    >
                                        {{ $row['employee']->name }}
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($prediction === 'normal')
                                    <span class="data-pill pred-normal">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Normal
                                    </span>
                                @elseif($prediction === 'suspicious')
                                    <span class="data-pill pred-suspicious">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                        Suspicious
                                    </span>
                                @else
                                    <span class="data-pill pred-neutral">
                                        {{ ucfirst($prediction) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($riskLevel === 'low')
                                    <span class="data-pill risk-low">Low</span>
                                @elseif($riskLevel === 'medium')
                                    <span class="data-pill risk-medium">Medium</span>
                                @elseif($riskLevel === 'high')
                                    <span class="data-pill risk-high">High</span>
                                @else
                                    <span class="data-pill pred-neutral">
                                        {{ ucfirst($riskLevel) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="count-value">
                                    {{ $row['total'] }}
                                </span>
                            </td>

                            <td>
                                <span class="suspicious-count">
                                    {{ $row['suspicious'] }}
                                </span>
                            </td>

                            <td>
                                <div class="risk-score">
                                    <div class="risk-score-bar">
                                        <div
                                            class="risk-score-fill"
                                            style="width: {{ $averageRisk }}%"
                                        ></div>
                                    </div>

                                    <span class="risk-score-text">
                                        {{ number_format($averageRisk, 1) }}%
                                    </span>
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-row">
                                No employee behaviour data for this reporting period.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
Chart.defaults.color = '#b8c7e0';
Chart.defaults.borderColor = 'rgba(148,163,184,.16)';
Chart.defaults.font.family = "'Poppins', 'Segoe UI', Arial, sans-serif";

new Chart(document.getElementById('behaviourChart'), {
    type: 'doughnut',

    data: {
        labels: ['Normal', 'Suspicious'],

        datasets: [{
            data: [
                {{ $statistics['normal'] }},
                {{ $statistics['suspicious'] }}
            ],

            backgroundColor: [
                '#3b82f6',
                '#fb7185'
            ],

            hoverBackgroundColor: [
                '#60a5fa',
                '#fda4af'
            ],

            borderColor: '#101b2f',
            borderWidth: 4
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '56%',

        plugins: {
            legend: {
                position: 'top',

                labels: {
                    color: '#b8c7e0',
                    usePointStyle: true,
                    pointStyle: 'circle',
                    padding: 18
                }
            }
        }
    }
});

new Chart(document.getElementById('riskChart'), {
    type: 'bar',

    data: {
        labels: ['Low', 'Medium', 'High'],

        datasets: [{
            label: 'Predictions',

            data: [
                {{ $statistics['low'] }},
                {{ $statistics['medium'] }},
                {{ $statistics['high'] }}
            ],

            backgroundColor: [
                '#22c55e',
                '#f59e0b',
                '#ef4444'
            ],

            borderColor: [
                '#4ade80',
                '#fbbf24',
                '#f87171'
            ],

            borderWidth: 1,
            borderRadius: 8,
            maxBarThickness: 90
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false
            }
        },

        scales: {
            x: {
                ticks: {
                    color: '#b8c7e0'
                },

                grid: {
                    color: 'rgba(148,163,184,.08)'
                }
            },

            y: {
                beginAtZero: true,

                ticks: {
                    precision: 0,
                    color: '#b8c7e0'
                },

                grid: {
                    color: 'rgba(148,163,184,.16)'
                }
            }
        }
    }
});

new Chart(document.getElementById('employeeRiskChart'), {
    type: 'bar',

    data: {
        labels: @json($employeeBehaviour->pluck('employee.name')->values()),

        datasets: [{
            label: 'Average Risk %',

            data: @json($employeeBehaviour->pluck('average_risk')->values()),

            backgroundColor: [
                '#3b82f6',
                '#22c55e',
                '#f59e0b',
                '#ef4444',
                '#8b5cf6',
                '#06b6d4',
                '#ec4899',
                '#84cc16',
                '#f97316',
                '#14b8a6'
            ].slice(0, @json($employeeBehaviour->count())),

            borderColor: [
                '#60a5fa',
                '#4ade80',
                '#fbbf24',
                '#f87171',
                '#a78bfa',
                '#22d3ee',
                '#f472b6',
                '#a3e635',
                '#fb923c',
                '#2dd4bf'
            ].slice(0, @json($employeeBehaviour->count())),

            borderWidth: 1,
            borderRadius: 8,
            maxBarThickness: 28
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',

        plugins: {
            legend: {
                display: false
            }
        },

        scales: {
            x: {
                beginAtZero: true,
                max: 100,

                ticks: {
                    color: '#b8c7e0',
                    callback: function(value) {
                        return value + '%';
                    }
                },

                grid: {
                    color: 'rgba(148,163,184,.16)'
                }
            },

            y: {
                ticks: {
                    color: '#b8c7e0'
                },

                grid: {
                    display: false
                }
            }
        }
    }
});
</script>

@endsection
