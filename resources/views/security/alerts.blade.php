@extends('layouts.security')

@section('title','Security Alerts')

@section('content')

<h2 class="page-title">
    Security Alerts
</h2>

<!-- Security Alerts -->

<div class="card shadow mb-4">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            AI Detected Security Alerts

        </h5>

    </div>

    <div class="card-body">

        @if($alerts->count() > 0)

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Employee</th>

                            <th>Risk Level</th>

                            <th>AI Score</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($alerts as $alert)

                        <tr>

                            <td>{{ $alert->id }}</td>

                            <td>{{ $alert->employee->name }}</td>

                            <td>

                                @if($alert->sensitivity_level == 'High')

                                    <span class="badge bg-danger">

                                        High Risk

                                    </span>

                                @elseif($alert->sensitivity_level == 'Medium')

                                    <span class="badge bg-warning text-dark">

                                        Medium Risk

                                    </span>

                                @elseif($alert->sensitivity_level == 'Low')

                                    <span class="badge bg-info text-dark">

                                        Low Risk

                                    </span>

                                @else

                                    <span class="badge bg-success">

                                        No Risk

                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ $alert->sensitivity_score }}%

                            </td>

                            <td>

                                <span class="badge bg-primary">

                                    {{ $alert->status }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('security.investigation', $alert->id) }}"
                                class="btn btn-primary btn-sm">
                                    Investigate
                                </a>
                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="text-center py-5">

                <i class="bi bi-shield-check text-success"
                   style="font-size:70px;"></i>

                <h3 class="text-success mt-3">

                    No Security Alerts Today

                </h3>

                <p class="text-muted mb-0">

                    No suspicious activities have been detected today.

                    <br>

                    The AI monitoring system continues to analyze uploaded
                    files and will automatically notify Security Officers if
                    a <strong>Medium</strong> or
                    <strong>High Risk</strong> threat is detected.

                </p>

            </div>

        @endif

    </div>

</div>

<!-- AI Risk Score Classification -->

<div class="card shadow">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            AI Risk Score Classification

        </h5>

    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-lg-3 col-md-6">

                <div class="border border-success rounded text-center p-4 h-100">

                    <i class="bi bi-shield-check text-success"
                       style="font-size:40px;"></i>

                    <h5 class="text-success mt-3">

                        No Risk

                    </h5>

                    <h4>

                        0 - 19

                    </h4>

                    <small class="text-muted">

                        No suspicious activity detected.

                    </small>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="border border-info rounded text-center p-4 h-100">

                    <i class="bi bi-shield text-info"
                       style="font-size:40px;"></i>

                    <h5 class="text-info mt-3">

                        Low Risk

                    </h5>

                    <h4>

                        20 - 49

                    </h4>

                    <small class="text-muted">

                        Minor concerns detected.

                    </small>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="border border-warning rounded text-center p-4 h-100">

                    <i class="bi bi-shield-exclamation text-warning"
                       style="font-size:40px;"></i>

                    <h5 class="text-warning mt-3">

                        Medium Risk

                    </h5>

                    <h4>

                        50 - 79

                    </h4>

                    <small class="text-muted">

                        Requires investigation.

                    </small>

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <div class="border border-danger rounded text-center p-4 h-100">

                    <i class="bi bi-shield-fill-exclamation text-danger"
                       style="font-size:40px;"></i>

                    <h5 class="text-danger mt-3">
                        High Risk
                    </h5>

                    <h4>
                        80 - 100
                    </h4>

                    <small class="text-muted">

                        Immediate action required.

                    </small>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection