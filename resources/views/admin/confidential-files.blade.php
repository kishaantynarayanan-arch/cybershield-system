@extends('layouts.admin')

@section('content')

<style>
    .review-wrap {
        padding: 28px 28px 36px;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .review-title {
        color: #ffffff;
        font-size: 2.05rem;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .review-subtitle {
        color: #b8c7e0;
        margin: 0;
        font-size: 1rem;
    }

    .review-stat-pill {
        background: linear-gradient(135deg, #f59e0b 0%, #facc15 100%);
        color: #1f2937;
        font-weight: 800;
        border-radius: 999px;
        padding: 10px 18px;
        white-space: nowrap;
    }

    .review-card {
        background: linear-gradient(180deg, #0f1e36 0%, #0b1730 100%);
        border: 1px solid #243b63;
        border-radius: 18px;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.22);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .review-card.selected-file {
        border-color: #f87171;
        box-shadow:
            0 0 0 4px rgba(248, 113, 113, 0.14),
            0 14px 32px rgba(0, 0, 0, 0.24);
    }

    .review-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #243b63;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .review-file-title {
        color: #ffffff;
        font-size: 1.22rem;
        font-weight: 800;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .review-file-title i {
        color: #f87171;
    }

    .review-file-subtext {
        color: #9db1cf;
        font-size: 0.95rem;
    }

    .review-card-body {
        padding: 22px;
    }

    .review-panel {
        background: rgba(9, 20, 38, 0.76);
        border: 1px solid #243b63;
        border-radius: 16px;
        padding: 18px;
        height: 100%;
    }

    .review-panel-title {
        color: #ffffff;
        font-size: 1.08rem;
        font-weight: 700;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .review-panel-title i {
        color: #60a5fa;
    }

    .info-row {
        margin-bottom: 14px;
    }

    .info-label {
        color: #dce7f7;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .info-value {
        color: #9eb2cf;
    }

    .cyber-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 0.84rem;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .badge-confidential {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
        border-color: rgba(239, 68, 68, 0.25);
    }

    .badge-internal {
        background: rgba(59, 130, 246, 0.16);
        color: #93c5fd;
        border-color: rgba(59, 130, 246, 0.25);
    }

    .badge-warning-soft {
        background: rgba(245, 158, 11, 0.16);
        color: #fcd34d;
        border-color: rgba(245, 158, 11, 0.25);
    }

    .badge-success-soft {
        background: rgba(34, 197, 94, 0.16);
        color: #86efac;
        border-color: rgba(34, 197, 94, 0.25);
    }

    .badge-danger-soft {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
        border-color: rgba(239, 68, 68, 0.25);
    }

    .progress.cyber-progress {
        height: 24px;
        background: #152845;
        border-radius: 999px;
        overflow: hidden;
    }

    .progress.cyber-progress .progress-bar {
        font-weight: 700;
    }

    .analysis-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid #243b63;
        border-radius: 14px;
        padding: 14px 15px;
        color: #d7e4f7;
        line-height: 1.6;
    }

    .review-alert {
        margin-top: 18px;
        background: rgba(245, 158, 11, 0.12);
        border: 1px solid rgba(245, 158, 11, 0.24);
        border-radius: 14px;
        padding: 16px 18px;
        color: #f4e7b0;
    }

    .review-alert strong {
        color: #fde68a;
    }

    .review-card-footer {
        padding: 18px 22px;
        border-top: 1px solid #243b63;
        background: rgba(9, 20, 38, 0.5);
    }

    .action-btn {
        border-radius: 12px;
        font-weight: 700;
        padding: 10px 16px;
        border: none;
    }

    .review-empty {
        background: linear-gradient(180deg, #0f1e36 0%, #0b1730 100%);
        border: 1px solid #243b63;
        border-radius: 18px;
        padding: 52px 24px;
        text-align: center;
        color: #b8c7e0;
    }

    .review-empty i {
        font-size: 3.2rem;
        color: #60a5fa;
        margin-bottom: 14px;
        display: inline-block;
    }

    @media (max-width: 768px) {
        .review-wrap {
            padding: 20px 14px 28px;
        }

        .review-title {
            font-size: 1.7rem;
        }
    }
</style>

<div class="container-fluid review-wrap">

    <div class="review-header">
        <div>
            <h1 class="review-title">
                Internal & Confidential File Review
            </h1>

            <p class="review-subtitle">
                Review documents identified by the AI Security Assistant that require administrator approval.
            </p>
        </div>

        <div class="review-stat-pill">
            {{ $files->count() }} Pending Review
        </div>
    </div>


    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif


    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif


    @if($files->count() > 0)

        @foreach($files as $file)

            @php
                $classification =
                    strtolower(
                        $file->classification ?? ''
                    );

                $sensitivityScore =
                    (float) (
                        $file->sensitivity_score ?? 0
                    );

                $sensitivityLevel =
                    $file->sensitivity_level ?? 'Medium';

                $classificationClass =
                    $classification === 'confidential'
                        ? 'badge-confidential'
                        : 'badge-internal';

                $classificationIcon =
                    $classification === 'confidential'
                        ? 'bi-shield-lock-fill'
                        : 'bi-shield-fill';

                $riskBadge =
                    $sensitivityLevel === 'High'
                        ? 'badge-danger-soft'
                        : (
                            $sensitivityLevel === 'Medium'
                                ? 'badge-warning-soft'
                                : 'badge-success-soft'
                        );

                $progressClass =
                    $sensitivityLevel === 'High'
                        ? 'bg-danger'
                        : (
                            $sensitivityLevel === 'Medium'
                                ? 'bg-warning text-dark'
                                : 'bg-success'
                        );
            @endphp


            <div
                id="file-{{ $file->id }}"
                class="review-card {{ isset($selectedFileId) && $selectedFileId == $file->id ? 'selected-file' : '' }}"
            >

                <div class="review-card-header">

                    <div>
                        <div class="review-file-title">
                            <i class="bi bi-file-earmark-lock-fill"></i>

                            {{ $file->file_name }}
                        </div>

                        <div class="review-file-subtext">
                            Uploaded by:

                            <strong class="text-white">
                                {{ $file->user->name ?? 'Unknown Employee' }}
                            </strong>
                        </div>
                    </div>


                    <div class="d-flex gap-2 flex-wrap">

                        <span class="cyber-badge {{ $classificationClass }}">
                            <i class="bi {{ $classificationIcon }}"></i>

                            {{ ucfirst($classification) }}
                        </span>


                        @if(
                            isset($selectedFileId) &&
                            $selectedFileId == $file->id
                        )

                            <span class="cyber-badge badge-danger-soft">
                                <i class="bi bi-bell-fill"></i>

                                Notification Selected
                            </span>

                        @endif

                    </div>

                </div>


                <div class="review-card-body">

                    <div class="row g-4">

                        <div class="col-lg-6">

                            <div class="review-panel">

                                <h5 class="review-panel-title">
                                    <i class="bi bi-file-earmark-text-fill"></i>

                                    File Information
                                </h5>


                                <div class="info-row">

                                    <div class="info-label">
                                        File Name
                                    </div>

                                    <div class="info-value">
                                        {{ $file->file_name }}
                                    </div>

                                </div>


                                <div class="info-row">

                                    <div class="info-label">
                                        File Type
                                    </div>

                                    <div class="info-value text-uppercase">
                                        {{ $file->file_type }}
                                    </div>

                                </div>


                                <div class="info-row">

                                    <div class="info-label">
                                        Classification
                                    </div>

                                    <div>
                                        <span class="cyber-badge {{ $classificationClass }}">
                                            <i class="bi {{ $classificationIcon }}"></i>

                                            {{ ucfirst($classification) }}
                                        </span>
                                    </div>

                                </div>


                                <div class="info-row">

                                    <div class="info-label">
                                        Approval Status
                                    </div>

                                    <div>
                                        <span class="cyber-badge badge-warning-soft">
                                            {{ $file->approval_status }}
                                        </span>
                                    </div>

                                </div>


                                <div class="info-row mb-0">

                                    <div class="info-label">
                                        Uploaded
                                    </div>

                                    <div class="info-value">
                                        {{ $file->created_at->format('d M Y, h:i A') }}
                                    </div>

                                </div>

                            </div>

                        </div>


                        <div class="col-lg-6">

                            <div class="review-panel">

                                <h5 class="review-panel-title">
                                    <i class="bi bi-robot"></i>

                                    AI Security Assistant Analysis
                                </h5>


                                <div class="info-row">

                                    <div class="info-label">
                                        AI Risk Score
                                    </div>

                                    <div class="progress cyber-progress mt-2">

                                        <div
                                            class="progress-bar {{ $progressClass }}"
                                            role="progressbar"
                                            style="width: {{ min(max($sensitivityScore, 0), 100) }}%;"
                                        >
                                            {{ number_format($sensitivityScore, 2) }}%
                                        </div>

                                    </div>

                                </div>


                                <div class="info-row">

                                    <div class="info-label">
                                        Sensitivity Level
                                    </div>

                                    <div>
                                        <span class="cyber-badge {{ $riskBadge }}">
                                            {{ $sensitivityLevel }}
                                        </span>
                                    </div>

                                </div>


                                <div class="info-row mb-0">

                                    <div class="info-label">
                                        AI Analysis
                                    </div>

                                    <div class="analysis-box">
                                        <i class="bi bi-cpu me-2"></i>

                                        {{ $file->ai_description
                                            ?? 'No AI security analysis is available for this document.' }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="review-alert">

                        <i class="bi bi-exclamation-triangle-fill me-2"></i>

                        <strong>
                            Administrator Review Required
                        </strong>

                        <br>

                        The AI Security Assistant classified this document as

                        <strong>
                            {{ ucfirst($classification) }}
                        </strong>

                        with a

                        <strong>
                            {{ $sensitivityLevel }}
                        </strong>

                        risk level.

                        Please review the AI analysis before approving or rejecting the document.

                    </div>

                </div>


                <div class="review-card-footer">

                    <div class="d-flex justify-content-end gap-2 flex-wrap">

                        {{-- VIEW FILE --}}
                        <a
                            href="{{ route('admin.file.review.view', $file->id) }}"
                            target="_blank"
                            class="btn btn-primary action-btn"
                        >
                            <i class="bi bi-eye me-1"></i>

                            View File
                        </a>


                        {{-- REJECT FILE --}}
                        <form
                            method="POST"
                            action="{{ route('admin.file.reject', $file->id) }}"
                            onsubmit="return confirm('Are you sure you want to reject this {{ ucfirst($classification) }} file?');"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="btn btn-danger action-btn"
                            >
                                <i class="bi bi-x-circle me-1"></i>

                                Reject File
                            </button>
                        </form>


                        {{-- APPROVE FILE --}}
                        <form
                            method="POST"
                            action="{{ route('admin.file.approve', $file->id) }}"
                            onsubmit="return confirm('Are you sure you want to approve this {{ ucfirst($classification) }} file?');"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="btn btn-success action-btn"
                            >
                                <i class="bi bi-check-circle me-1"></i>

                                Approve File
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @endforeach


    @else

        <div class="review-empty">

            <i class="bi bi-shield-check"></i>

            <h4 class="text-white fw-bold">
                No Protected Files Pending Review
            </h4>

            <p class="mb-0">
                The AI Security Assistant has no Internal or Confidential
                documents waiting for administrator approval.
            </p>

        </div>

    @endif

</div>


@if(isset($selectedFileId) && $selectedFileId)

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const selectedFile =
            document.getElementById(
                'file-{{ $selectedFileId }}'
            );

        if (selectedFile) {

            selectedFile.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        }

    }
);

</script>

@endif

@endsection
