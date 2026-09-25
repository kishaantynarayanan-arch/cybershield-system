@extends('layouts.security')

@section('title','View Investigation Report')

@section('content')

<h2 class="page-title mb-1">
    Investigation Report
</h2>

    <p class="mb-4 text-white" style="color:white !important;">
    Review investigation reports submitted by Security Officers.
</p>

<div class="row">

    <!-- Report Information -->
    <div class="col-lg-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-header fw-bold">

                <i class="bi bi-file-earmark-text"></i>

                Report Information

            </div>

            <div class="card-body">

                <table class="table table-borderless">

                    <tr>

                        <th width="40%">
                            Report ID
                        </th>

                        <td>
                            REP-{{ str_pad($report->id,4,'0',STR_PAD_LEFT) }}
                        </td>

                    </tr>

                    <tr>

                        <th>
                            Submitted Date
                        </th>

                        <td>
                            {{ $report->created_at->format('d M Y h:i A') }}
                        </td>

                    </tr>

                    <tr>

                        <th>
                            Status
                        </th>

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

                    </tr>

                    <tr>

                        <th>
                            Security Officer
                        </th>

                        <td>

                            {{ $report->securityOfficer->name }}

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

    <!-- Employee -->
    <div class="col-lg-6 mb-4">

        <div class="card shadow-sm">

            <div class="card-header fw-bold">

                <i class="bi bi-person"></i>

                Employee Information

            </div>

            <div class="card-body">

                <table class="table table-borderless">

                    <tr>

                        <th width="40%">
                            Employee Name
                        </th>

                        <td>

                            {{ $report->employee->name }}

                        </td>

                    </tr>

                    <tr>

                        <th>
                            Employee ID
                        </th>

                        <td>

                            {{ $report->employee->id }}

                        </td>

                    </tr>

                    <tr>

                        <th>
                            Email
                        </th>

                        <td>

                            {{ $report->employee->email }}

                        </td>

                    </tr>

                    <tr>

                        <th>
                            Account Status
                        </th>

                        <td>

                            {{ $report->employee->status }}

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

    <!-- AI Analysis -->
    <div class="col-12 mb-4">

        <div class="card shadow-sm">

            <div class="card-header fw-bold">

                <i class="bi bi-cpu"></i>

                AI Security Analysis

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4 text-center">

                        <h6>

                            AI Risk Score

                        </h6>

                        <h2 class="text-danger">

                            {{ $report->risk_ssensitivity_scorecore }}%

                        </h2>

                    </div>

                    <div class="col-md-4 text-center">

                        <h6>

                            Risk Level

                        </h6>

                        @if($report->sensitivity_level == 'High')

                            <span class="badge bg-danger fs-6">

                                High Risk

                            </span>

                        @elseif($report->sensitivity_level == 'Medium')

                            <span class="badge bg-warning text-dark fs-6">

                                Medium Risk

                            </span>

                        @elseif($report->sensitivity_level == 'Low')

                            <span class="badge bg-info text-dark fs-6">

                                Low Risk

                            </span>

                        @else

                            <span class="badge bg-success fs-6">

                                No Risk

                            </span>

                        @endif

                    </div>

                    <div class="col-md-4 text-center">

                        <h6>

                            Investigation Result

                        </h6>

                        @if($report->result == 'Confirmed Threat')

                            <span class="badge bg-danger fs-6">

                                Confirmed Threat

                            </span>

                        @elseif($report->result == 'Suspicious')

                            <span class="badge bg-warning text-dark fs-6">

                                Suspicious

                            </span>

                        @else

                            <span class="badge bg-success fs-6">

                                Safe

                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

  <!-- Investigation Details -->
<div class="col-12">

    <div class="card shadow-sm">

        <div class="card-header fw-bold">

            <i class="bi bi-journal-text"></i>

            Investigation Details

        </div>

        <div class="card-body">

            <div class="mb-4">

                <label class="fw-bold">

                    Investigation Remarks

                </label>

                <textarea
                    class="form-control"
                    rows="6"
                    readonly>{{ $report->remarks }}</textarea>

            </div>

            <div class="mb-4">

                <label class="fw-bold">

                    Action Taken

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $report->action_taken }}"
                    readonly>

            </div>

            <div class="d-flex justify-content-end gap-2">

                @if(auth()->user()->role == 'admin')

                    @if($report->status == 'Submitted')

                        <form
                            action="{{ route('admin.report.review', $report->id) }}"
                            method="POST">

                            @csrf

                            <button
                                type="submit"
                                class="btn btn-success">

                                <i class="bi bi-check-circle"></i>

                                Mark as Reviewed

                            </button>

                        </form>

                    @endif

                    <a href="{{ route('admin.reports') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>

                        Back

                    </a>

                @else

                    <a href="{{ route('security.reports') }}"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>

                        Back

                    </a>

                @endif

            </div>

        </div>

    </div>

</div>

</div>

@endsection