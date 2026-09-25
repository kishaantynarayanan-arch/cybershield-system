@extends('layouts.admin')

@section('title','Investigation Reports')

@section('content')

<h2 class="page-title">
    Investigation Reports
</h2>

<p class="text-white mb-4">
    Review investigation reports submitted by Security Officers.
</p>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    <i class="bi bi-check-circle-fill me-2"></i>

    {{ session('success') }}

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif

<div class="card shadow">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            Investigation Report Records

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

                        <th>Security Officer</th>

                        <th>Risk Level</th>

                        <th>AI Score</th>

                        <th>Result</th>

                        <th>Status</th>

                        <th style="width:250px;">
                         Action
                        </th>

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

                        {{ $report->securityOfficer->name }}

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

                        @elseif($report->result == 'Suspicious')

                            <span class="badge bg-warning text-dark">

                                Suspicious

                            </span>

                        @else

                            <span class="badge bg-success">

                                Safe

                            </span>

                        @endif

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

 <td style="min-width:220px;">

    <div class="d-grid gap-2">

        <a href="{{ route('admin.report.view',$report->id) }}"
           class="btn btn-primary btn-sm">
            <i class="bi bi-eye"></i>
            View Report
        </a>

@if($report->status == 'Submitted')

    <form action="{{ route('admin.report.review',$report->id) }}"
          method="POST">
        @csrf
        <button class="btn btn-success btn-sm w-100">
            <i class="bi bi-check-circle"></i>
            Review Report
        </button>
    </form>

@else

    <button class="btn btn-secondary btn-sm w-100" disabled>
        <i class="bi bi-check2-all"></i>
        Reviewed
    </button>

@endif


    </div>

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