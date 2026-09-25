@extends('layouts.admin')

@section('content')

<style>
    .report-page {
        --navy: #0f1a2d;
        --navy2: #162641;
        --line: #dfe6ef;
        --muted: #6b7a90;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, .30);
        background: rgba(255, 255, 255, .06);
        padding: 9px 14px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        margin-bottom: 18px;
        transition: .18s ease;
    }

    .back-btn:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, .12);
        border-color: rgba(255, 255, 255, .45);
    }

    .report-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .report-title {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
    }

    .report-subtitle {
        color: #9fb0cc;
        margin-top: 6px;
    }

    .period-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .period-btn {
        border: 1px solid #dce3ed;
        background: #ffffff;
        color: #26364d;
        padding: 9px 15px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
    }

    .period-btn:hover {
        color: #26364d;
        background: #f4f7fb;
    }

    .period-btn.active {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }

    .download-btn {
        border: 0;
        background: #198754;
        color: #ffffff;
        padding: 10px 16px;
        border-radius: 10px;
        font-weight: 700;
    }

    .download-btn:hover {
        background: #157347;
    }

    .metric-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .metric-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 18px;
        border: 1px solid var(--line);
        box-shadow: 0 5px 18px rgba(15, 23, 42, .06);
    }

    .metric-card small {
        color: var(--muted);
        display: block;
        margin-bottom: 7px;
    }

    .metric-card strong {
        font-size: 1.7rem;
        color: #172b4d;
    }

    .chart-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }

    .chart-card,
    .table-card {
        background: #ffffff;
        border: 1px solid var(--line);
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .06);
    }

    .chart-card {
        padding: 18px;
        min-height: 350px;
    }

    .chart-wrap {
        height: 280px;
    }

    .card-heading {
        font-weight: 800;
        color: #172b4d;
        margin-bottom: 14px;
    }

    .chart-note {
        color: #6b7a90;
        font-size: .86rem;
        margin-top: 12px;
    }

    .classification-counts {
        display: flex;
        justify-content: center;
        gap: 18px;
        flex-wrap: wrap;
        margin-top: 10px;
        font-size: .9rem;
        color: #475569;
    }

    .classification-counts strong {
        color: #172b4d;
    }

    .table-card {
        overflow: hidden;
    }

    .table-card .table {
        margin: 0;
    }

    .table-card th {
        background: #f5f7fb;
        color: #334155;
    }

    @media (max-width: 992px) {
        .metric-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .chart-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .metric-grid {
            grid-template-columns: 1fr;
        }

        .report-title {
            font-size: 1.65rem;
        }
    }


/* ==========================================================
   CYBERSHIELD REPORT THEME + TOPBAR GAP FIX
   Changes appearance only. Report logic/data/routes unchanged.
   ========================================================== */

/* Fix the unwanted blue strip above the admin topbar on report pages */
body > .main {
    margin-top: 0 !important;
    padding-top: 0 !important;
    top: 0 !important;
}

body > .main > .topbar {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    top: 0 !important;
    transform: none !important;
    position: relative !important;
}

/* Report palette */
.report-page {
    --line: #2a4165 !important;
    --muted: #9db2d1 !important;
    color: #e7efff;
}

/* Header */
.report-title {
    color: #ffffff !important;
}

.report-title i {
    color: #60a5fa !important;
}

.report-subtitle {
    color: #9db2d1 !important;
}

/* Back button */
.back-btn {
    color: #ffffff !important;
    background: #172844 !important;
    border-color: #3b567c !important;
}

.back-btn:hover {
    color: #ffffff !important;
    background: #203657 !important;
    border-color: #5276a8 !important;
}

/* Period controls */
.period-btn {
    background: #14223a !important;
    color: #dce7f7 !important;
    border-color: #304b72 !important;
}

.period-btn:hover {
    background: #1b3150 !important;
    color: #ffffff !important;
}

.period-btn.active {
    background: #2563eb !important;
    color: #ffffff !important;
    border-color: #2563eb !important;
}

/* Main Bootstrap cards used by report forms */
.report-page > .card,
.report-page .card {
    background: #101b2f !important;
    color: #e7efff !important;
    border: 1px solid #2a4165 !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.18) !important;
}

.report-page .card-body {
    background: #101b2f !important;
    color: #e7efff !important;
}

.report-page .card-header {
    background: #0e192c !important;
    color: #ffffff !important;
    border-bottom: 1px solid #2a4165 !important;
}

/* Form labels and controls */
.report-page .form-label {
    color: #f8fafc !important;
}

.report-page .form-select,
.report-page .form-control {
    background-color: #0a1528 !important;
    border-color: #304b72 !important;
    color: #ffffff !important;
}

.report-page .form-select:focus,
.report-page .form-control:focus {
    background-color: #0a1528 !important;
    color: #ffffff !important;
    border-color: #60a5fa !important;
    box-shadow: 0 0 0 .2rem rgba(96,165,250,.12) !important;
}

.report-page .form-select option {
    background: #101b2f;
    color: #ffffff;
}

/* Metric cards */
.metric-card {
    background: #101b2f !important;
    color: #e7efff !important;
    border: 1px solid #2a4165 !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.18) !important;
}

.metric-card small {
    color: #9db2d1 !important;
}

.metric-card strong {
    color: #ffffff !important;
}

/* Charts and tables */
.chart-card,
.table-card,
.employee-card {
    background: #101b2f !important;
    color: #e7efff !important;
    border: 1px solid #2a4165 !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.18) !important;
}

.card-heading {
    color: #ffffff !important;
}

.employee-name {
    color: #ffffff !important;
}

.employee-email,
.report-page .text-muted {
    color: #9db2d1 !important;
}

/* Tables */
.table-card .table {
    --bs-table-bg: transparent;
    --bs-table-color: #dce7f7;
    --bs-table-border-color: #263a59;
    --bs-table-hover-bg: #182844;
    --bs-table-hover-color: #ffffff;
    color: #dce7f7 !important;
}

.table-card .table thead th,
.table-card th {
    background: #16243b !important;
    color: #b8c7e0 !important;
    border-color: #2a4165 !important;
}

.table-card .table tbody td {
    background: #101b2f !important;
    color: #dce7f7 !important;
    border-color: #263a59 !important;
}

.table-card .table tbody tr:hover td {
    background: #182844 !important;
    color: #ffffff !important;
}

/* Informational boxes */
.report-page .alert-info {
    background: #142a46 !important;
    border: 1px solid #31598f !important;
    color: #d7e8ff !important;
}

.report-page .alert-success {
    background: rgba(25,135,84,.14) !important;
    border: 1px solid rgba(52,211,153,.30) !important;
    color: #b8f7da !important;
}

.report-page .alert-warning {
    background: rgba(245,158,11,.14) !important;
    border: 1px solid rgba(245,158,11,.30) !important;
    color: #fde7a6 !important;
}

/* Buttons */
.analyse-btn,
.report-page .btn-primary {
    background: #2563eb !important;
    border-color: #2563eb !important;
    color: #ffffff !important;
}

.employee-report-btn,
.download-btn {
    background: #198754 !important;
    color: #ffffff !important;
}

/* Pagination */
.report-page .pagination .page-link {
    background: #14233b !important;
    border-color: #2a4165 !important;
    color: #9fc3ff !important;
}

.report-page .pagination .page-item.active .page-link {
    background: #2563eb !important;
    border-color: #2563eb !important;
    color: #ffffff !important;
}

.report-page .pagination .page-item.disabled .page-link {
    background: #0d1728 !important;
    color: #617491 !important;
}



/* ==========================================================
   PROFESSIONAL RECENT ACCESS REQUESTS TABLE
   Compact + readable, while keeping all existing data.
   ========================================================== */

.recent-requests-card {
    overflow: hidden;
}

.recent-requests-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 18px;
    border-bottom: 1px solid #2a4165;
    background: #0e192c;
}

.recent-requests-title {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #ffffff;
    font-size: 1rem;
    font-weight: 800;
}

.recent-requests-title i {
    color: #60a5fa;
}

.recent-requests-count {
    padding: 5px 10px;
    border-radius: 999px;
    background: #172844;
    border: 1px solid #304b72;
    color: #9fc3ff;
    font-size: .75rem;
    font-weight: 700;
    white-space: nowrap;
}

.request-table-scroll {
    max-height: 520px;
    overflow: auto;
}

.request-table {
    width: 100%;
    min-width: 860px;
    table-layout: fixed;
    margin: 0 !important;
}

.request-table thead th {
    position: sticky;
    top: 0;
    z-index: 3;
    padding: 11px 14px !important;
    background: #16243b !important;
    color: #9db2d1 !important;
    border-color: #2a4165 !important;
    font-size: .72rem;
    font-weight: 800;
    letter-spacing: .07em;
    text-transform: uppercase;
    white-space: nowrap;
}

.request-table tbody td {
    padding: 12px 14px !important;
    vertical-align: middle !important;
    border-color: #243957 !important;
    font-size: .9rem;
}

.request-table tbody tr {
    transition: background .15s ease;
}

.request-table tbody tr:hover td {
    background: #172844 !important;
}

/* Column sizing */
.request-table th:nth-child(1),
.request-table td:nth-child(1) {
    width: 20%;
}

.request-table th:nth-child(2),
.request-table td:nth-child(2) {
    width: 35%;
}

.request-table th:nth-child(3),
.request-table td:nth-child(3) {
    width: 15%;
}

.request-table th:nth-child(4),
.request-table td:nth-child(4) {
    width: 14%;
}

.request-table th:nth-child(5),
.request-table td:nth-child(5) {
    width: 16%;
}

/* Employee */
.request-user {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.request-user-icon {
    width: 34px;
    height: 34px;
    min-width: 34px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    background: #172844;
    border: 1px solid #2f4b73;
    color: #60a5fa;
}

.request-user-name {
    color: #f8fafc;
    font-weight: 700;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* File */
.request-file {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}

.request-file i {
    color: #60a5fa;
    flex: 0 0 auto;
}

.request-file-name {
    display: block;
    color: #dce7f7;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Badges */
.request-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
    padding: 5px 9px;
    border-radius: 999px;
    font-size: .75rem;
    font-weight: 800;
    white-space: nowrap;
}

.request-pill.internal {
    color: #facc15;
    background: rgba(250,204,21,.10);
    border: 1px solid rgba(250,204,21,.28);
}

.request-pill.confidential {
    color: #fb7185;
    background: rgba(251,113,133,.10);
    border: 1px solid rgba(251,113,133,.28);
}

.request-pill.public {
    color: #34d399;
    background: rgba(52,211,153,.10);
    border: 1px solid rgba(52,211,153,.28);
}

.request-pill.neutral {
    color: #a9bad3;
    background: #172844;
    border: 1px solid #304b72;
}

.request-pill.approved {
    color: #34d399;
    background: rgba(52,211,153,.10);
    border: 1px solid rgba(52,211,153,.28);
}

.request-pill.pending {
    color: #fbbf24;
    background: rgba(251,191,36,.10);
    border: 1px solid rgba(251,191,36,.28);
}

.request-pill.rejected,
.request-pill.denied {
    color: #f87171;
    background: rgba(248,113,113,.10);
    border: 1px solid rgba(248,113,113,.28);
}

/* Requested date */
.request-date {
    color: #f8fafc;
    font-weight: 700;
    font-size: .84rem;
    line-height: 1.25;
}

.request-time {
    margin-top: 2px;
    color: #8096b5;
    font-size: .75rem;
}

/* Scrollbar */
.request-table-scroll::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.request-table-scroll::-webkit-scrollbar-track {
    background: #0d1728;
}

.request-table-scroll::-webkit-scrollbar-thumb {
    background: #304b72;
    border-radius: 999px;
}

@media (max-width: 900px) {
    .recent-requests-count {
        display: none;
    }
}

</style>


<div class="container-fluid py-4 report-page">

    <a
        href="{{ route('admin.ai.assistant') }}"
        class="back-btn"
    >
        <i class="bi bi-arrow-left"></i>
        Back to AI Security Assistant
    </a>


    <div class="report-head">

        <div>

            <h1 class="report-title">
                <i class="bi bi-shield-lock me-2"></i>
                Access Control Report
            </h1>

            <div class="report-subtitle">
                Protected access requests, decisions and security events.
            </div>

        </div>


        <div class="d-flex gap-2 flex-wrap">

            <div class="period-bar">

                <a
                    class="period-btn {{ $period === 'day' ? 'active' : '' }}"
                    href="{{ route('admin.ai.access.report', ['period' => 'day']) }}"
                >
                    1 Day
                </a>

                <a
                    class="period-btn {{ $period === 'week' ? 'active' : '' }}"
                    href="{{ route('admin.ai.access.report', ['period' => 'week']) }}"
                >
                    1 Week
                </a>

                <a
                    class="period-btn {{ $period === 'month' ? 'active' : '' }}"
                    href="{{ route('admin.ai.access.report', ['period' => 'month']) }}"
                >
                    1 Month
                </a>

            </div>


            <form
                method="POST"
                action="{{ route('admin.ai.access.download') }}"
            >
                @csrf

                <input
                    type="hidden"
                    name="period"
                    value="{{ $period }}"
                >

                <button
                    type="submit"
                    class="download-btn"
                >
                    <i class="bi bi-download me-1"></i>
                    Generate & Download Report
                </button>

            </form>

        </div>

    </div>


    <div class="metric-grid">

        <div class="metric-card">
            <small>Access Requests</small>
            <strong>{{ $stats['submitted'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Approved</small>
            <strong>{{ $stats['approved'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Rejected</small>
            <strong>{{ $stats['rejected'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Pending</small>
            <strong>{{ $stats['pending'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Permission Denied</small>
            <strong>{{ $stats['permission_denied'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Failed One-Time Keys</small>
            <strong>{{ $stats['failed_key'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Direct Shares</small>
            <strong>{{ $stats['direct_share'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Protected Access</small>
            <strong>{{ $stats['internal_access'] + $stats['confidential_access'] }}</strong>
        </div>

    </div>


    <div class="chart-grid">

        <div class="chart-card">

            <div class="card-heading">
                Access Request Decisions
            </div>

            <div class="chart-wrap">
                <canvas id="decisionChart"></canvas>
            </div>

        </div>


        <div class="chart-card">

            <div class="card-heading">
                Protected File Access
            </div>

            <div class="chart-wrap">
                <canvas id="classificationChart"></canvas>
            </div>

            <div class="classification-counts">

                <span>
                    Internal:
                    <strong>{{ $stats['internal_access'] }}</strong>
                </span>

                <span>
                    Confidential:
                    <strong>{{ $stats['confidential_access'] }}</strong>
                </span>

            </div>

            <div class="chart-note">
                Counts actual protected file views/downloads in the selected period.
                The linked file classification is used when available.
            </div>

        </div>

    </div>




    <div class="table-card recent-requests-card">

        <div class="recent-requests-head">

            <div class="recent-requests-title">
                <i class="bi bi-shield-check"></i>
                Recent Access Requests
            </div>

            <div class="recent-requests-count">
                {{ min($accessRequests->count(), 30) }} shown
            </div>

        </div>

        <div class="request-table-scroll">

            <table class="table request-table">

                <thead>
                    <tr>
                        <th>User</th>
                        <th>File</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Requested</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($accessRequests->take(30) as $row)

                        @php
                            $classification = strtolower(optional($row->file)->classification ?? 'unknown');
                            $requestStatus = strtolower($row->status ?? 'unknown');
                            $requestedAt = optional($row->created_at);
                        @endphp

                        <tr>

                            <td>
                                <div class="request-user">

                                    <div class="request-user-icon">
                                        <i class="bi bi-person"></i>
                                    </div>

                                    <div
                                        class="request-user-name"
                                        title="{{ optional($row->employee)->name ?? 'Unknown' }}"
                                    >
                                        {{ optional($row->employee)->name ?? 'Unknown' }}
                                    </div>

                                </div>
                            </td>

                            <td>
                                <div class="request-file">

                                    <i class="bi bi-file-earmark"></i>

                                    <span
                                        class="request-file-name"
                                        title="{{ optional($row->file)->file_name ?? 'Unknown File' }}"
                                    >
                                        {{ optional($row->file)->file_name ?? 'Unknown File' }}
                                    </span>

                                </div>
                            </td>

                            <td>

                                @if($classification === 'internal')

                                    <span class="request-pill internal">
                                        <i class="bi bi-shield-fill"></i>
                                        Internal
                                    </span>

                                @elseif($classification === 'confidential')

                                    <span class="request-pill confidential">
                                        <i class="bi bi-lock-fill"></i>
                                        Confidential
                                    </span>

                                @elseif($classification === 'public')

                                    <span class="request-pill public">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Public
                                    </span>

                                @else

                                    <span class="request-pill neutral">
                                        {{ ucfirst($classification) }}
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($requestStatus === 'approved')

                                    <span class="request-pill approved">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Approved
                                    </span>

                                @elseif($requestStatus === 'pending')

                                    <span class="request-pill pending">
                                        <i class="bi bi-hourglass-split"></i>
                                        Pending
                                    </span>

                                @elseif(in_array($requestStatus, ['rejected', 'denied']))

                                    <span class="request-pill {{ $requestStatus }}">
                                        <i class="bi bi-x-circle-fill"></i>
                                        {{ ucfirst($requestStatus) }}
                                    </span>

                                @else

                                    <span class="request-pill neutral">
                                        {{ ucfirst($requestStatus) }}
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($requestedAt)

                                    <div class="request-date">
                                        {{ $requestedAt->format('d M Y') }}
                                    </div>

                                    <div class="request-time">
                                        {{ $requestedAt->format('h:i A') }}
                                    </div>

                                @else

                                    <span class="text-muted">-</span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                class="text-center py-4 text-muted"
                            >
                                No access requests for this period.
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
if (window.Chart) {
    Chart.defaults.color = '#b8c7e0';
    Chart.defaults.borderColor = 'rgba(148,163,184,.18)';
    Chart.defaults.font.family = "'Poppins', 'Segoe UI', Arial, sans-serif";
}
</script>


<script>
    new Chart(
        document.getElementById('decisionChart'),
        {
            type: 'bar',

            data: {
                labels: [
                    'Approved',
                    'Rejected',
                    'Pending'
                ],

                datasets: [{
                    label: 'Requests',

                    data: [
                        {{ $stats['approved'] }},
                        {{ $stats['rejected'] }},
                        {{ $stats['pending'] }}
                    ],

                    backgroundColor: [
                        '#22c55e',
                        '#ef4444',
                        '#f59e0b'
                    ],

                    borderColor: [
                        '#4ade80',
                        '#f87171',
                        '#fbbf24'
                    ],

                    borderWidth: 1,
                    borderRadius: 8,
                    maxBarThickness: 85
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
                            color: 'rgba(148, 163, 184, 0.10)'
                        }
                    },

                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            color: '#b8c7e0'
                        },

                        grid: {
                            color: 'rgba(148, 163, 184, 0.16)'
                        }
                    }
                }
            }
        }
    );


    const protectedLabels = [
        'Internal',
        'Confidential'
    ];

    const protectedValues = [
        {{ $stats['internal_access'] }},
        {{ $stats['confidential_access'] }}
    ];



    new Chart(
        document.getElementById('classificationChart'),
        {
            type: 'doughnut',

            data: {
                labels: protectedLabels,

                datasets: [{
                    data: protectedValues,

                    backgroundColor: [
                        '#3b82f6',
                        '#fb7185'
                    ],

                    borderColor: '#101b2f',
                    borderWidth: 4,

                    hoverBackgroundColor: [
                        '#60a5fa',
                        '#fda4af'
                    ]
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                cutout: '55%',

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
        }
    );



</script>

@endsection
