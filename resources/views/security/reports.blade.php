@extends('layouts.security')

@section('title','Investigation Reports')

@section('content')

<h2 class="page-title">
    Submitted Investigation Reports
</h2>

<div class="card shadow">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            Submitted Investigation Reports

        </h5>

    </div>

    <div class="card-body">

        @if($reports->count() > 0)

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>Report ID</th>
                            <th>Employee</th>
                            <th>Risk Level</th>
                            <th>AI Score</th>
                            <th>Result</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th width="180">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($reports as $report)

                        <tr>

                            <td>
                                REP-{{ str_pad($report->id,4,'0',STR_PAD_LEFT) }}
                            </td>

                            <td>
                                {{ $report->employee->name }}
                            </td>

                            <td>

                                @if($report->sensitivity_level == 'High')

                                    <span class="badge bg-danger">
                                        High Risk
                                    </span>

                                @elseif($report->sensitivity_level == 'Medium')

                                    <span class="badge bg-warning text-dark">
                                        Medium Risk
                                    </span>

                                @elseif($report->sensitivity_level == 'Low')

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

                                {{ $report->sensitivity_score }}%

                            </td>

                            <td>

                                @if($report->result == 'Confirmed Threat')

                                    <span class="badge bg-danger">

                                        Confirmed Threat

                                    </span>

                                @else

                                    <span class="badge bg-success">

                                        Safe

                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ $report->created_at->format('d M Y') }}

                            </td>

                            <td>

                                @if($report->status == 'Reviewed')

                                    <span class="badge bg-success">

                                        Reviewed

                                    </span>

                                @else

                                    <span class="badge bg-primary">

                                        Submitted

                                    </span>

                                @endif

                            </td>

                           <td>
                                <a href="{{ route('security.report.view', $report->id) }}"
                                class="btn btn-primary btn-sm">

                                    <i class="bi bi-eye"></i>
                                    View

                                </a>

                                @if($report->status == 'Submitted')

                                    <a href="{{ route('security.report.edit', $report->id) }}"
                                    class="btn btn-warning btn-sm">

                                        <i class="bi bi-pencil-square"></i>
                                        Edit

                                    </a>

                                @endif

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="text-center py-5">

                <i class="bi bi-file-earmark-text text-secondary"
                   style="font-size:70px;"></i>

                <h3 class="mt-3">

                    No Investigation Reports

                </h3>

                <p class="text-muted">

                    Investigation reports submitted by Security Officers
                    will appear here.

                </p>

            </div>

        @endif

    </div>

</div>

@endsection