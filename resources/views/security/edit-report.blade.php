@extends('layouts.security')

@section('title','Edit Investigation Report')

@section('content')

<h2 class="page-title mb-1">
    Edit Investigation Report
</h2>

<p class="text-muted mb-4">
    Update the submitted investigation report before it is reviewed by the Administrator.
</p>

<div class="card shadow">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            Report Information

        </h5>
4
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('security.report.update', $report->id) }}">

            @csrf
            @method('PUT')

            <div class="row">

                <!-- Employee -->
                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        Employee
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $report->employee->name }}"
                        readonly>

                </div>

                <!-- Security Officer -->
                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        Security Officer
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $report->securityOfficer->name }}"
                        readonly>

                </div>

                <!-- AI Score -->
                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        AI Risk Score
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $report->sensitivity_score }}%"
                        readonly>

                </div>

                <!-- Risk Level -->
                <div class="col-md-6 mb-3">

                    <label class="fw-bold">
                        Risk Level
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $report->sensitivity_level }}"
                        readonly>

                </div>

                <!-- Remarks -->
                <div class="col-12 mb-4">

                    <label class="fw-bold">
                        Investigation Remarks
                    </label>

                    <textarea
                        name="remarks"
                        rows="6"
                        class="form-control @error('remarks') is-invalid @enderror"
                        required>{{ old('remarks', $report->remarks) }}</textarea>

                    @error('remarks')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <!-- Result -->
                <div class="col-12 mb-4">

                    <label class="fw-bold d-block mb-2">
                        Investigation Result
                    </label>

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="result"
                            value="Safe"
                            {{ old('result',$report->result)=='Safe' ? 'checked' : '' }}>

                        <label class="form-check-label">

                            Safe

                        </label>

                    </div>

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="result"
                            value="Suspicious"
                            {{ old('result',$report->result)=='Suspicious' ? 'checked' : '' }}>

                        <label class="form-check-label">

                            Suspicious

                        </label>

                    </div>

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="result"
                            value="Confirmed Threat"
                            {{ old('result',$report->result)=='Confirmed Threat' ? 'checked' : '' }}>

                        <label class="form-check-label">

                            Confirmed Threat

                        </label>

                    </div>

                    @error('result')

                        <div class="text-danger mt-2">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <!-- Action Taken -->
                <div class="col-12 mb-4">

                    <label class="fw-bold">
                        Action Taken
                    </label>

                    <select
                        name="action_taken"
                        class="form-select">

                        <option value="None"
                            {{ $report->action_taken=='None' ? 'selected' : '' }}>
                            None
                        </option>

                        <option value="Employee Warned"
                            {{ $report->action_taken=='Employee Warned' ? 'selected' : '' }}>
                            Employee Warned
                        </option>

                        <option value="Employee Temporarily Blocked"
                            {{ $report->action_taken=='Employee Temporarily Blocked' ? 'selected' : '' }}>
                            Employee Temporarily Blocked
                        </option>

                        <option value="Escalated to Administrator"
                            {{ $report->action_taken=='Escalated to Administrator' ? 'selected' : '' }}>
                            Escalated to Administrator
                        </option>

                    </select>

                </div>

            </div>

            <div class="text-end">

                <a href="{{ route('security.reports') }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Cancel

                </a>

                <button
                    type="submit"
                    class="btn btn-success">

                    <i class="bi bi-save"></i>

                    Update Report

                </button>

            </div>

        </form>

    </div>

</div>

@endsection