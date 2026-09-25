@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-calendar3 text-primary"></i>
                Monthly AI Behaviour Summary
            </h2>
            <p class="text-white mb-0">
                Review AI behaviour predictions and risk trends for a selected period.
            </p>
        </div>

        <a href="{{ route('admin.ai.assistant') }}" class="btn btn-primary px-4">
            <i class="bi bi-arrow-left"></i>
            Back to AI Security Assistant
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-calendar-range"></i>
                Report Period
            </h5>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('admin.ai.monthly.report') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date"
                               name="start_date"
                               class="form-control"
                               value="{{ $start->format('Y-m-d') }}"
                               max="{{ now()->format('Y-m-d') }}">
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date"
                               name="end_date"
                               class="form-control"
                               value="{{ $end->format('Y-m-d') }}"
                               max="{{ now()->format('Y-m-d') }}">
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-funnel"></i>
                            Apply
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card report-stat-card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">AI Predictions</small>
                    <h2 class="fw-bold mb-0">{{ $statistics['total'] ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card report-stat-card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Normal Behaviour</small>
                    <h2 class="fw-bold text-success mb-0">{{ $statistics['normal'] ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card report-stat-card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Suspicious Behaviour</small>
                    <h2 class="fw-bold text-danger mb-0">{{ $statistics['suspicious'] ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card report-stat-card shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Average Risk Score</small>
                    <h2 class="fw-bold text-warning mb-0">{{ number_format($statistics['averageRisk'] ?? 0, 2) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100"><div class="card-body">
                <small class="text-muted">Employees Analysed</small>
                <h3 class="fw-bold">{{ $statistics['employees'] ?? 0 }}</h3>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100"><div class="card-body">
                <small class="text-muted">High Risk</small>
                <h3 class="fw-bold text-danger">{{ $statistics['high'] ?? 0 }}</h3>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100"><div class="card-body">
                <small class="text-muted">Medium Risk</small>
                <h3 class="fw-bold text-warning">{{ $statistics['medium'] ?? 0 }}</h3>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100"><div class="card-body">
                <small class="text-muted">Blocked Accounts</small>
                <h3 class="fw-bold text-danger">{{ $statistics['blockedAccounts'] ?? 0 }}</h3>
            </div></div>
        </div>
    </div>

    <div class="card report-table-card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-people"></i>
                Employee Behaviour Summary
            </h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Employee</th>
                        <th>Total Predictions</th>
                        <th>Normal</th>
                        <th>Suspicious</th>
                        <th>Average Risk</th>
                        <th>Latest Result</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employeeSummary as $row)
                        <tr>
                            <td class="px-4">
                                <strong>{{ $row['user']->name ?? 'Unknown Employee' }}</strong>
                                <div class="small text-muted">{{ $row['user']->email ?? '' }}</div>
                            </td>
                            <td>{{ $row['total'] }}</td>
                            <td><span class="badge bg-success">{{ $row['normal'] }}</span></td>
                            <td><span class="badge bg-danger">{{ $row['suspicious'] }}</span></td>
                            <td>{{ number_format($row['average_risk'], 2) }}</td>
                            <td>
                                @if(($row['latest_prediction'] ?? '') === 'Suspicious')
                                    <span class="badge bg-danger">Suspicious</span>
                                @elseif(($row['latest_prediction'] ?? '') === 'Normal')
                                    <span class="badge bg-success">Normal</span>
                                @else
                                    <span class="badge bg-secondary">No Data</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                No AI behaviour predictions were recorded for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>


<style>
.report-stat-card { border:0; border-radius:16px; }
.report-table-card { border:0; border-radius:16px; overflow:hidden; }
.metric-icon { font-size:32px; }
.table thead th { white-space:nowrap; }
</style>

@endsection
