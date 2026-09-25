@extends('layouts.admin')

@section('content')

<style>
.report-page {
    --card: #101b2f;
    --card2: #14223a;
    --line: #2a4165;
    --muted: #9db2d1;
    --text: #e7efff;
    --blue: #2563eb;
    color: var(--text);
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #fff;
    border: 1px solid #3b567c;
    background: #172844;
    padding: 9px 14px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 700;
    margin-bottom: 18px;
}

.back-btn:hover {
    color: #fff;
    background: #203657;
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
    color: #fff;
    margin: 0;
}

.report-title i {
    color: #60a5fa;
}

.report-subtitle {
    color: #9fb0cc;
    margin-top: 6px;
}

.period-bar {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.period-btn {
    border: 1px solid #304b72;
    background: #14223a;
    color: #dce7f7;
    padding: 9px 15px;
    border-radius: 10px;
    font-weight: 700;
    text-decoration: none;
}

.period-btn:hover {
    background: #1b3150;
    color: #fff;
}

.period-btn.active {
    background: #2563eb;
    color: #fff;
    border-color: #2563eb;
}

.download-btn {
    border: 0;
    background: #198754;
    color: #fff;
    padding: 10px 16px;
    border-radius: 10px;
    font-weight: 700;
}

.metric-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 18px;
}

.metric-card {
    background: #101b2f;
    border-radius: 14px;
    padding: 18px;
    border: 1px solid #2a4165;
}

.metric-card small {
    color: #9db2d1;
    display: block;
    margin-bottom: 7px;
}

.metric-card strong {
    font-size: 1.7rem;
    color: #fff;
}

.chart-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin-bottom: 18px;
}

.chart-card,
.table-card {
    background: #101b2f;
    border: 1px solid #2a4165;
    border-radius: 14px;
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
    color: #fff;
    margin-bottom: 14px;
}

.table-card {
    overflow: hidden;
}

.table-card .table {
    margin: 0;
    --bs-table-bg: transparent;
    --bs-table-color: #dce7f7;
    --bs-table-border-color: #263a59;
}

.table-card th {
    background: #16243b !important;
    color: #b8c7e0 !important;
    border-color: #2a4165 !important;
}

.table-card td {
    background: #101b2f !important;
    color: #dce7f7 !important;
    border-color: #263a59 !important;
}

.file-name-text {
    display: block;
    max-width: 260px;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
    font-weight: 700;
    color: #fff;
}

.status-pill {
    display: inline-flex;
    padding: 5px 9px;
    border-radius: 999px;
    font-size: .74rem;
    font-weight: 800;
}

.pill-public,
.pill-approved,
.pill-clean,
.pill-encrypted,
.pill-low {
    color: #34d399;
    background: rgba(52,211,153,.10);
    border: 1px solid rgba(52,211,153,.28);
}

.pill-internal {
    color: #60a5fa;
    background: rgba(96,165,250,.10);
    border: 1px solid rgba(96,165,250,.28);
}

.pill-confidential {
    color: #fb7185;
    background: rgba(251,113,133,.10);
    border: 1px solid rgba(251,113,133,.28);
}

.pill-medium,
.pill-pending {
    color: #fbbf24;
    background: rgba(251,191,36,.10);
    border: 1px solid rgba(251,191,36,.28);
}

.pill-high,
.pill-rejected,
.pill-malicious,
.pill-error {
    color: #f87171;
    background: rgba(248,113,113,.10);
    border: 1px solid rgba(248,113,113,.28);
}

.pill-normal,
.pill-neutral {
    color: #a9bad3;
    background: #172844;
    border: 1px solid #304b72;
}

@media(max-width:992px) {
    .metric-grid {
        grid-template-columns: repeat(2,1fr);
    }

    .chart-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="container-fluid py-4 report-page">

    <a href="{{ route('admin.ai.assistant') }}" class="back-btn">
        <i class="bi bi-arrow-left"></i>
        Back to AI Security Assistant
    </a>

    <div class="report-head">

        <div>
            <h1 class="report-title">
                <i class="bi bi-file-earmark-lock me-2"></i>
                File Security Report
            </h1>

            <div class="report-subtitle">
                Review AI classification, approval, encryption and malware status.
            </div>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            <div class="period-bar">

                <a
                    class="period-btn {{ $period === 'day' ? 'active' : '' }}"
                    href="{{ route('admin.ai.file.report', ['period' => 'day']) }}"
                >
                    1 Day
                </a>

                <a
                    class="period-btn {{ $period === 'week' ? 'active' : '' }}"
                    href="{{ route('admin.ai.file.report', ['period' => 'week']) }}"
                >
                    1 Week
                </a>

                <a
                    class="period-btn {{ $period === 'month' ? 'active' : '' }}"
                    href="{{ route('admin.ai.file.report', ['period' => 'month']) }}"
                >
                    1 Month
                </a>

            </div>

            <form method="POST" action="{{ route('admin.ai.file.download') }}">
                @csrf

                <input
                    type="hidden"
                    name="period"
                    value="{{ $period }}"
                >

                <button class="download-btn">
                    <i class="bi bi-download me-1"></i>
                    Generate & Download Report
                </button>
            </form>

        </div>

    </div>


    <div class="metric-grid">

        <div class="metric-card">
            <small>Files Analysed</small>
            <strong>{{ $statistics['total'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Public</small>
            <strong>{{ $statistics['public'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Internal</small>
            <strong>{{ $statistics['internal'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Confidential</small>
            <strong>{{ $statistics['confidential'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Encrypted</small>
            <strong>{{ $statistics['encrypted'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Approved</small>
            <strong>{{ $statistics['approved'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Rejected</small>
            <strong>{{ $statistics['rejected'] }}</strong>
        </div>

        <div class="metric-card">
            <small>Malicious</small>
            <strong>{{ $statistics['malicious'] }}</strong>
        </div>

    </div>


    <div class="chart-grid">

        <div class="chart-card">

            <div class="card-heading">
                AI Classification
            </div>

            <div class="chart-wrap">
                <canvas id="classificationChart"></canvas>
            </div>

        </div>


        <div class="chart-card">

            <div class="card-heading">
                Approval Status
            </div>

            <div class="chart-wrap">
                <canvas id="approvalChart"></canvas>
            </div>

        </div>

    </div>


    <div class="chart-card mb-4">

        <div class="card-heading">
            Malware Scan Results
        </div>

        <div class="chart-wrap">
            <canvas id="malwareChart"></canvas>
        </div>

    </div>


    <div class="table-card">

        <div class="p-3 card-heading mb-0">
            Files
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>File</th>
                        <th>Owner</th>
                        <th>Classification</th>
                        <th>Risk</th>
                        <th>Approval</th>
                        <th>Encryption</th>
                        <th>Malware</th>
                        <th>Uploaded</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($files as $file)

                        @php
                            $classification = strtolower((string)($file->classification ?? 'unknown'));
                            $risk = strtolower((string)($file->sensitivity_level ?? 'unknown'));
                            $approval = strtolower((string)($file->approval_status ?? 'unknown'));
                            $malware = strtolower((string)($file->malware_status ?? 'unknown'));
                        @endphp

                        <tr>

                            <td>
                                <span
                                    class="file-name-text"
                                    title="{{ $file->file_name }}"
                                >
                                    {{ $file->file_name }}
                                </span>
                            </td>

                            <td>
                                {{ optional($file->user)->name ?? 'Unknown' }}
                            </td>

                            <td>
                                <span class="status-pill
                                    {{ $classification === 'public'
                                        ? 'pill-public'
                                        : ($classification === 'internal'
                                            ? 'pill-internal'
                                            : ($classification === 'confidential'
                                                ? 'pill-confidential'
                                                : 'pill-neutral')) }}
                                ">
                                    {{ ucfirst($classification) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-pill
                                    {{ $risk === 'low'
                                        ? 'pill-low'
                                        : ($risk === 'medium'
                                            ? 'pill-medium'
                                            : ($risk === 'high'
                                                ? 'pill-high'
                                                : 'pill-neutral')) }}
                                ">
                                    {{ ucfirst($risk) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-pill
                                    {{ $approval === 'approved'
                                        ? 'pill-approved'
                                        : ($approval === 'pending'
                                            ? 'pill-pending'
                                            : ($approval === 'rejected'
                                                ? 'pill-rejected'
                                                : 'pill-neutral')) }}
                                ">
                                    {{ ucfirst($approval) }}
                                </span>
                            </td>

                            <td>

                                @if($file->is_encrypted)

                                    <span class="status-pill pill-encrypted">
                                        Encrypted
                                    </span>

                                @else

                                    <span class="status-pill pill-normal">
                                        Normal
                                    </span>

                                @endif

                            </td>

                            <td>
                                <span class="status-pill
                                    {{ $malware === 'clean'
                                        ? 'pill-clean'
                                        : ($malware === 'malicious'
                                            ? 'pill-malicious'
                                            : ($malware === 'pending'
                                                ? 'pill-pending'
                                                : ($malware === 'error'
                                                    ? 'pill-error'
                                                    : 'pill-neutral'))) }}
                                ">
                                    {{ ucfirst($malware) }}
                                </span>
                            </td>

                            <td>
                                {{ optional($file->created_at)->format('d M Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="8"
                                class="text-center py-4 text-muted"
                            >
                                No files uploaded in this period.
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


new Chart(
    document.getElementById('classificationChart'),
    {
        type: 'doughnut',

        data: {

            labels: [
                'Public',
                'Internal',
                'Confidential'
            ],

            datasets: [
                {
                    data: [
                        {{ $statistics['public'] }},
                        {{ $statistics['internal'] }},
                        {{ $statistics['confidential'] }}
                    ],

                    backgroundColor: [
                        '#22c55e',
                        '#3b82f6',
                        '#fb7185'
                    ],

                    hoverBackgroundColor: [
                        '#4ade80',
                        '#60a5fa',
                        '#fda4af'
                    ],

                    borderColor: '#101b2f',

                    borderWidth: 4
                }
            ]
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


new Chart(
    document.getElementById('approvalChart'),
    {
        type: 'bar',

        data: {

            labels: [
                'Approved',
                'Pending',
                'Rejected'
            ],

            datasets: [
                {
                    label: 'Files',

                    data: [
                        {{ $statistics['approved'] }},
                        {{ $statistics['pending'] }},
                        {{ $statistics['rejected'] }}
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
                }
            ]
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
                    }
                },

                y: {

                    beginAtZero: true,

                    ticks: {
                        precision: 0,
                        color: '#b8c7e0'
                    }
                }
            }
        }
    }
);


new Chart(
    document.getElementById('malwareChart'),
    {
        type: 'bar',

        data: {

            labels: [
                'Clean',
                'Malicious',
                'Pending',
                'Error'
            ],

            datasets: [
                {
                    label: 'Files',

                    data: [
                        {{ $statistics['clean'] }},
                        {{ $statistics['malicious'] }},
                        {{ $statistics['malware_pending'] }},
                        {{ $statistics['malware_error'] }}
                    ],

                    backgroundColor: [
                        '#22c55e',
                        '#ef4444',
                        '#f59e0b',
                        '#8b5cf6'
                    ],

                    borderColor: [
                        '#4ade80',
                        '#f87171',
                        '#fbbf24',
                        '#a78bfa'
                    ],

                    borderWidth: 1,

                    borderRadius: 8,

                    maxBarThickness: 90
                }
            ]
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
                    }
                },

                y: {

                    beginAtZero: true,

                    ticks: {
                        precision: 0,
                        color: '#b8c7e0'
                    }
                }
            }
        }
    }
);

</script>

@endsection