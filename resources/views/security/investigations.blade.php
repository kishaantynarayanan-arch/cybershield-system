@extends('layouts.security')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Investigation')

@section('content')

<h2 class="page-title mb-1">
    Investigation
</h2>

<p class="text-white mb-4">
    Review AI-detected security incidents and take appropriate action.
</p>

<div class="row">

    <!-- Investigation Summary -->
    <div class="col-lg-6 mb-4">

        <div class="card shadow-sm h-100">

            <div class="card-header fw-bold">
                <i class="bi bi-search"></i> Investigation Summary
            </div>

            <div class="card-body">
            
            <form method="POST"
            action="{{ route('security.report.store', $alert->id) }}">

            @csrf

                <table class="table table-borderless mb-0">

                    <tr>
                        <th width="40%">Investigation ID</th>
                        <td>INV-{{ str_pad($alert->id, 4, '0', STR_PAD_LEFT) }}</td>
                    </tr>

                    <tr>
                        <th>Alert Date</th>
                        <td>{{ $alert->created_at->format('d M Y') }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-warning text-dark">
                                Pending Investigation
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Assigned Officer</th>
                        <td>{{ auth()->user()->name }}</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

    <!-- Employee Information -->
    <div class="col-lg-6 mb-4">

        <div class="card shadow-sm h-100">

            <div class="card-header fw-bold">
                <i class="bi bi-person"></i> Employee Information
            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>
                        <th width="40%">Employee Name</th>
                        <td>{{ $alert->employee->name }}</td>
                    </tr>

                    <tr>
                        <th>Employee ID</th>
                        <td>EMP-{{ str_pad($alert->employee->id,4,'0',STR_PAD_LEFT) }}</td>

                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $alert->employee->email }}</td>
                    </tr>

                    <tr>

                        <th>Account Status</th>
                        <td>

                            @if($alert->employee->status == 'Approved')

                                <span class="badge bg-success">
                                    Approved
                                </span>

                            @elseif($alert->employee->status == 'Blocked')

                                <span class="badge bg-warning text-dark">
                                    Blocked
                                </span>
                            
                                @elseif($alert->employee->status == 'Rejected')

                                <span class="badge bg-danger">
                                    Rejected
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ $alert->employee->status }}
                                </span>

                            @endif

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
                <i class="bi bi-cpu"></i> AI Security Analysis
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4">

                        <label class="fw-bold">
                            AI Risk Score
                        </label>

                        <h3 class="text-danger">
                            {{ $alert->sensitivity_score }} / 100
                        </h3>

                    </div>

                    <div class="col-md-4">

                        <label class="fw-bold">
                            Risk Level
                        </label>

                        <br>

                        @if($alert->sensitivity_level == 'High')

                        <span class="badge bg-danger fs-6">
                            High
                        </span>

                    @elseif($alert->sensitivity_level == 'Medium')

                        <span class="badge bg-warning text-dark fs-6">
                            Medium
                        </span>

                    @elseif($alert->sensitivity_level == 'Low')

                        <span class="badge bg-info text-dark fs-6">
                            Low
                        </span>

                    @else

                        <span class="badge bg-success fs-6">
                            No Risk
                        </span>

                    @endif

                    </div>

                    <div class="col-md-4">

                        <label class="fw-bold">
                            Recommendation
                        </label>

                        <p class="mb-0">
                            Possible confidential information detected.
                        </p>

                    </div>

                </div>

                <hr>

                <label class="fw-bold mb-2">
                    Detected Indicators
                </label>

                <ul class="mb-0">

                    <li>Personal Data</li>

                    <li>Financial Information</li>

                    <li>Source Code</li>

                    <li>Password</li>

                </ul>

            </div>

        </div>

    </div>

    <!-- Uploaded File -->
    <div class="col-12 mb-4">

        <div class="card shadow-sm">

            <div class="card-header fw-bold">
                <i class="bi bi-file-earmark-text"></i> Uploaded File
            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>
    <th width="25%">Filename</th>
    <td>{{ $alert->file->file_name ?? 'N/A' }}</td>
</tr>

<tr>
    <th>File Size</th>
    <td>
        @if($alert->file && Storage::exists($alert->file->file_path))
            {{ round(Storage::size($alert->file->file_path) / 1024 / 1024, 2) }} MB
        @else
            N/A
        @endif
    </td>
</tr>

<tr>
    <th>Upload Date</th>
    <td>
        {{ optional($alert->file)->created_at?->format('d M Y') ?? 'N/A' }}
    </td>
</tr>

            <tr>
                <th>Classification</th>
                <td>
                    @if($alert->file)

                        @if($alert->file->classification == 'confidential')
                            <span class="badge bg-danger">
                                {{ ucfirst($alert->file->classification) }}
                            </span>

                        @elseif($alert->file->classification == 'internal')
                            <span class="badge bg-warning text-dark">
                                {{ ucfirst($alert->file->classification) }}
                            </span>

                        @else
                            <span class="badge bg-success">
                                {{ ucfirst($alert->file->classification) }}
                            </span>
                        @endif

                    @else
                        N/A
                    @endif
                </td>
            </tr>

                </table>

            </div>

        </div>

    </div>

    <!-- Investigation -->
<div class="col-12">

    <div class="card shadow-sm">

        <div class="card-header fw-bold">
            <i class="bi bi-journal-text"></i> Investigation
        </div>

        <div class="card-body">

                <div class="mb-4">

                    <label class="fw-bold mb-2">
                        Investigation Remarks
                    </label>

                    <textarea
                        name="remarks"
                        class="form-control @error('remarks') is-invalid @enderror"
                        rows="6"
                        placeholder="Enter your investigation findings..."
                        required>{{ old('remarks') }}</textarea>

                    @error('remarks')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-4">

                    <label class="fw-bold mb-2">
                        Investigation Result
                    </label>

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="result"
                            value="Safe"
                            {{ old('result') == 'Safe' ? 'checked' : '' }}
                            required>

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
                            {{ old('result') == 'Suspicious' ? 'checked' : '' }}>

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
                            {{ old('result') == 'Confirmed Threat' ? 'checked' : '' }}>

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

                <input
                    type="hidden"
                    name="action_taken"
                    value="None">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('security.dashboard') }}"
                       class="btn btn-secondary">
                        Back
                    </a>

                    <button
                        type="submit"
                        class="btn btn-success">

                        <i class="bi bi-check-circle"></i>

                        Submit Investigation

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection