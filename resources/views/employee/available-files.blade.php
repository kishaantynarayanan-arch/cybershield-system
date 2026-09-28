@extends('layouts.employee')

@section('content')

<style>
    .employee-files-page {
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }

    .employee-files-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 30px;
    }

    .employee-files-header-icon {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #60a5fa;
        border: 1px solid rgba(96, 165, 250, .35);
        background: rgba(37, 99, 235, .10);
        font-size: 27px;
        flex-shrink: 0;
    }

    .employee-files-title {
        margin: 0;
        color: #ffffff;
        font-size: 31px;
        line-height: 1.15;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .employee-files-subtitle {
        margin: 7px 0 0;
        color: #9fb5d1;
        font-size: 15px;
        font-weight: 400;
    }

    .employee-files-card {
        background: #101b2d;
        border: 1px solid rgba(148, 163, 184, .10);
        border-radius: 20px;
        padding: 26px 28px;
        box-shadow: 0 16px 36px rgba(0, 0, 0, .10);
    }

    .employee-files-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        overflow: hidden;
        border-radius: 14px;
    }

    .employee-files-table thead th {
        background: #1b2940;
        color: #9fc1ee;
        padding: 17px 20px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .55px;
        text-transform: uppercase;
        border-bottom: 1px solid #2a3950;
    }

    .employee-files-table tbody td {
        color: #d9e5f4;
        padding: 18px 20px;
        border-bottom: 1px solid #213047;
        vertical-align: middle;
        font-size: 14px;
    }

    .employee-files-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .employee-files-table tbody tr {
        transition: background-color .18s ease;
    }

    .employee-files-table tbody tr:hover {
        background: rgba(59, 130, 246, .045);
    }

    .file-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 250px;
    }

    .file-cell-icon {
        width: 38px;
        height: 38px;
        border: 1px solid rgba(96, 165, 250, .28);
        background: rgba(59, 130, 246, .08);
        color: #60a5fa;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .file-cell-name {
        color: #ffffff;
        font-weight: 600;
        word-break: break-word;
    }

    .owner-cell {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #d8e4f3;
        font-weight: 500;
    }

    .owner-cell i {
        color: #7694bb;
    }

    .classification-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        white-space: nowrap;
    }

    .classification-public {
        color: #5ee0b1;
        background: rgba(16, 185, 129, .10);
        border: 1px solid rgba(16, 185, 129, .35);
    }

    .classification-internal {
        color: #f8cc49;
        background: rgba(234, 179, 8, .10);
        border: 1px solid rgba(234, 179, 8, .35);
    }

    .classification-confidential {
        color: #ff7187;
        background: rgba(244, 63, 94, .10);
        border: 1px solid rgba(244, 63, 94, .35);
    }

    .employee-files-action {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .18s ease;
        white-space: nowrap;
    }

    .action-view {
        color: #50ddb1;
        border: 1px solid rgba(16, 185, 129, .45);
        background: rgba(16, 185, 129, .08);
    }

    .action-view:hover {
        color: #ffffff;
        background: rgba(16, 185, 129, .18);
    }

    .action-request {
        color: #f6cf46;
        border: 1px solid rgba(234, 179, 8, .45);
        background: rgba(234, 179, 8, .08);
    }

    .action-request:hover {
        color: #ffffff;
        background: rgba(234, 179, 8, .18);
    }

    .empty-state {
        text-align: center;
        padding: 54px 20px;
        color: #8fa8c8;
    }

    .empty-state i {
        display: block;
        font-size: 42px;
        color: #5d7ea9;
        margin-bottom: 12px;
    }


    /* =========================================================
       CYBERSHIELD CUSTOM PAGINATION
       Does NOT depend on Laravel default pagination CSS
    ========================================================== */

    .pagination-wrap {
        margin-top: 26px;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .pagination-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 11px;
    }

    .cyber-pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .cyber-page-btn {
        min-width: 40px;
        height: 40px;
        padding: 0 13px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        background: #111c2f;
        border: 1px solid #2c4160;
        border-radius: 9px;

        color: #a9c5e8 !important;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;

        text-decoration: none !important;

        transition:
            background-color .18s ease,
            border-color .18s ease,
            color .18s ease,
            transform .18s ease,
            box-shadow .18s ease;
    }

    .cyber-page-btn:hover {
        background: #1a2b45;
        border-color: #3b82f6;
        color: #ffffff !important;
        transform: translateY(-1px);
        text-decoration: none !important;
    }

    .cyber-page-btn.active {
        background: #2563eb;
        border-color: #3b82f6;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(37, 99, 235, .30);
    }

    .cyber-page-btn.disabled {
        opacity: .38;
        cursor: default;
        pointer-events: none;
    }

    .cyber-page-arrow {
        min-width: auto;
        padding-left: 15px;
        padding-right: 15px;
        gap: 6px;
    }

    .cyber-pagination-dots {
        min-width: 30px;
        height: 40px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color: #7189a8;
        font-size: 14px;
        font-weight: 700;
    }

    .pagination-information {
        color: #7890ad;
        font-size: 12px;
        font-weight: 500;
        text-align: center;
    }

    .pagination-information strong {
        color: #a8c4e7;
        font-weight: 600;
    }


    .employee-alert {
        border-radius: 12px;
        padding: 13px 16px;
        margin-bottom: 18px;
        font-size: 14px;
        font-weight: 500;
    }

    .employee-alert-success {
        color: #baf7dc;
        background: rgba(16, 185, 129, .12);
        border: 1px solid rgba(16, 185, 129, .30);
    }

    .employee-alert-danger {
        color: #fecaca;
        background: rgba(239, 68, 68, .10);
        border: 1px solid rgba(239, 68, 68, .30);
    }

    .request-modal .modal-content {
        background: #111c2f;
        border: 1px solid #3b4d68;
        border-radius: 16px;
        color: #f8fafc;
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }

    .request-modal .modal-header,
    .request-modal .modal-footer {
        border-color: #2b3b54;
    }

    .request-modal .modal-title {
        color: #ffffff !important;
        font-size: 19px;
        font-weight: 700;
        letter-spacing: -0.2px;
    }

    .request-modal .modal-header .small {
        color: #cbd5e1 !important;
        font-size: 13px;
        font-weight: 500;
    }

    .request-modal .form-label {
        color: #ffffff !important;
        font-size: 15px;
        font-weight: 600;
    }

    .request-modal .form-control {
        background: #0b1526 !important;
        color: #ffffff !important;
        border: 1px solid #4b607e;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
    }

    .request-modal .form-control::placeholder {
        color: #94a3b8 !important;
        opacity: 1;
    }

    .request-modal .form-control:focus {
        background: #0d1728;
        color: #ffffff;
        border-color: #60a5fa;
        box-shadow: 0 0 0 .2rem rgba(96, 165, 250, .14);
    }

    .request-modal .form-text {
        color: #c0cee0 !important;
        font-size: 13px;
        line-height: 1.55;
    }

    .request-modal .modal-body .small {
        color: #e2e8f0 !important;
        font-size: 13px;
    }

    .request-modal .modal-body .small strong {
        color: #ffffff !important;
    }

    .request-modal .btn-outline-secondary {
        color: #e2e8f0;
        border-color: #64748b;
    }

    .request-modal .btn-outline-secondary:hover {
        color: #ffffff;
        background: #334155;
        border-color: #94a3b8;
    }


    @media (max-width: 900px) {
        .employee-files-card {
            padding: 18px;
        }

        .employee-files-title {
            font-size: 27px;
        }
    }


    @media (max-width: 600px) {
        .cyber-pagination {
            gap: 5px;
        }

        .cyber-page-btn {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            font-size: 12px;
        }

        .cyber-page-arrow span {
            display: none;
        }

        .cyber-page-arrow {
            width: 36px;
            padding: 0;
        }

        .cyber-pagination-dots {
            min-width: 22px;
            height: 36px;
        }
    }
</style>


<div class="container-fluid employee-files-page">

    <div class="employee-files-header">

        <div class="employee-files-header-icon">
            <i class="bi bi-buildings"></i>
        </div>

        <div>
            <h1 class="employee-files-title">
                Employee Files
            </h1>

            <p class="employee-files-subtitle">
                Browse files shared across the organization and request secure access when required.
            </p>
        </div>

    </div>


    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="employee-alert employee-alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif


    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="employee-alert employee-alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="employee-alert employee-alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ $errors->first() }}
        </div>
    @endif



    <div class="employee-files-card">

        @if($files->count() > 0)

            <div class="table-responsive">

                <table class="employee-files-table">

                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Owner</th>
                            <th>Classification</th>
                            <th>Action</th>
                        </tr>
                    </thead>


                    <tbody>

                        @foreach($files as $file)

                            @php

                                $classification =
                                    strtolower((string) ($file->classification ?? ''));


                                $badgeClass =
                                    $classification === 'public'
                                        ? 'classification-public'
                                        : (
                                            $classification === 'internal'
                                                ? 'classification-internal'
                                                : 'classification-confidential'
                                        );


                                $badgeIcon =
                                    $classification === 'public'
                                        ? 'bi-check-circle-fill'
                                        : (
                                            $classification === 'internal'
                                                ? 'bi-exclamation-circle-fill'
                                                : 'bi-shield-lock-fill'
                                        );

                            @endphp


                            <tr>

                                {{-- FILE NAME --}}
                                <td>

                                    <div class="file-cell">

                                        <div class="file-cell-icon">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </div>

                                        <div class="file-cell-name">
                                            {{ $file->file_name }}
                                        </div>

                                    </div>

                                </td>


                                {{-- OWNER --}}
                                <td>

                                    <div class="owner-cell">

                                        <i class="bi bi-person-circle"></i>

                                        <span>
                                            {{ $file->user->name ?? 'Unknown Employee' }}
                                        </span>

                                    </div>

                                </td>


                                {{-- CLASSIFICATION --}}
                                <td>

                                    <span class="classification-badge {{ $badgeClass }}">

                                        <i class="bi {{ $badgeIcon }}"></i>

                                        {{ ucfirst($classification) }}

                                    </span>

                                </td>


                                {{-- ACTION --}}
                                <td>

                                    @if($classification === 'public')

                                        <a
                                            href="{{ route('employee.public.view', $file->id) }}"
                                            class="employee-files-action action-view"
                                            target="_blank"
                                        >
                                            <i class="bi bi-eye"></i>
                                            View
                                        </a>

                                    @else

                                        <button
                                            type="button"
                                            class="employee-files-action action-request"
                                            style="cursor:pointer;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#requestAccessModal{{ $file->id }}"
                                        >
                                            <i class="bi bi-shield-lock"></i>
                                            Request Access
                                        </button>

                                    @endif

                                </td>

                            </tr>



                            {{-- REQUEST ACCESS MODAL --}}
                            @if($classification !== 'public')

                                <div
                                    class="modal fade request-modal"
                                    id="requestAccessModal{{ $file->id }}"
                                    tabindex="-1"
                                    aria-labelledby="requestAccessModalLabel{{ $file->id }}"
                                    aria-hidden="true"
                                >

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content">


                                            <form
                                                method="POST"
                                                action="{{ route('employee.request', $file->id) }}"
                                            >

                                                @csrf


                                                <div class="modal-header">

                                                    <div>

                                                        <h5
                                                            class="modal-title"
                                                            id="requestAccessModalLabel{{ $file->id }}"
                                                        >
                                                            Request File Access
                                                        </h5>

                                                        <div class="small text-muted mt-1">
                                                            {{ $file->file_name }}
                                                        </div>

                                                    </div>


                                                    <button
                                                        type="button"
                                                        class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Close"
                                                    ></button>

                                                </div>


                                                <div class="modal-body">

                                                    <div class="mb-3">

                                                        <label
                                                            for="reason_{{ $file->id }}"
                                                            class="form-label"
                                                        >
                                                            Reason for Request
                                                        </label>


                                                        <textarea
                                                            id="reason_{{ $file->id }}"
                                                            name="reason"
                                                            class="form-control"
                                                            rows="4"
                                                            maxlength="500"
                                                            placeholder="Explain why you need access to this file..."
                                                            required
                                                        ></textarea>


                                                        <div class="form-text">
                                                            The file owner will review your reason before approving or rejecting the request.
                                                        </div>

                                                    </div>


                                                    <div class="small">

                                                        <strong>
                                                            Classification:
                                                        </strong>

                                                        {{ ucfirst($classification) }}

                                                    </div>

                                                </div>


                                                <div class="modal-footer">

                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-secondary"
                                                        data-bs-dismiss="modal"
                                                    >
                                                        Cancel
                                                    </button>


                                                    <button
                                                        type="submit"
                                                        class="btn btn-warning"
                                                    >
                                                        <i class="bi bi-send me-1"></i>
                                                        Send Request
                                                    </button>

                                                </div>


                                            </form>

                                        </div>

                                    </div>

                                </div>

                            @endif


                        @endforeach

                    </tbody>

                </table>

            </div>



            {{-- =====================================================
                 CUSTOM CYBERSHIELD PAGINATION
            ====================================================== --}}

            @if(
                method_exists($files, 'hasPages') &&
                $files->hasPages()
            )

                @php

                    /*
                    |--------------------------------------------------------------------------
                    | Preserve existing query parameters
                    |--------------------------------------------------------------------------
                    |
                    | Example:
                    | /employee/available-files?search=abc&page=2
                    |
                    | This prevents filters/search parameters from disappearing
                    | when changing pagination pages.
                    |
                    */

                    $files->appends(request()->except('page'));


                    $currentPage = $files->currentPage();

                    $lastPage = $files->lastPage();


                    /*
                    |--------------------------------------------------------------------------
                    | Display maximum 5 nearby page buttons
                    |--------------------------------------------------------------------------
                    */

                    $startPage = max(
                        1,
                        $currentPage - 2
                    );


                    $endPage = min(
                        $lastPage,
                        $currentPage + 2
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Make sure we display up to 5 page numbers where possible
                    |--------------------------------------------------------------------------
                    */

                    if (($endPage - $startPage) < 4) {

                        if ($startPage === 1) {

                            $endPage = min(
                                $lastPage,
                                5
                            );

                        } elseif ($endPage === $lastPage) {

                            $startPage = max(
                                1,
                                $lastPage - 4
                            );

                        }

                    }

                @endphp



                <div class="pagination-wrap">

                    <div class="pagination-container">


                        <div class="cyber-pagination">


                            {{-- ==============================
                                 PREVIOUS BUTTON
                            =============================== --}}

                            @if($files->onFirstPage())

                                <span
                                    class="cyber-page-btn cyber-page-arrow disabled"
                                    aria-disabled="true"
                                >
                                    <i class="bi bi-chevron-left"></i>

                                    <span>
                                        Previous
                                    </span>
                                </span>

                            @else

                                <a
                                    href="{{ $files->previousPageUrl() }}"
                                    class="cyber-page-btn cyber-page-arrow"
                                    rel="prev"
                                >
                                    <i class="bi bi-chevron-left"></i>

                                    <span>
                                        Previous
                                    </span>
                                </a>

                            @endif



                            {{-- ==============================
                                 FIRST PAGE
                            =============================== --}}

                            @if($startPage > 1)

                                <a
                                    href="{{ $files->url(1) }}"
                                    class="cyber-page-btn"
                                >
                                    1
                                </a>


                                @if($startPage > 2)

                                    <span class="cyber-pagination-dots">
                                        ...
                                    </span>

                                @endif

                            @endif



                            {{-- ==============================
                                 PAGE NUMBER BUTTONS
                            =============================== --}}

                            @for(
                                $page = $startPage;
                                $page <= $endPage;
                                $page++
                            )

                                @if($page === $currentPage)

                                    <span
                                        class="cyber-page-btn active"
                                        aria-current="page"
                                    >
                                        {{ $page }}
                                    </span>

                                @else

                                    <a
                                        href="{{ $files->url($page) }}"
                                        class="cyber-page-btn"
                                    >
                                        {{ $page }}
                                    </a>

                                @endif

                            @endfor



                            {{-- ==============================
                                 LAST PAGE
                            =============================== --}}

                            @if($endPage < $lastPage)

                                @if($endPage < ($lastPage - 1))

                                    <span class="cyber-pagination-dots">
                                        ...
                                    </span>

                                @endif


                                <a
                                    href="{{ $files->url($lastPage) }}"
                                    class="cyber-page-btn"
                                >
                                    {{ $lastPage }}
                                </a>

                            @endif



                            {{-- ==============================
                                 NEXT BUTTON
                            =============================== --}}

                            @if($files->hasMorePages())

                                <a
                                    href="{{ $files->nextPageUrl() }}"
                                    class="cyber-page-btn cyber-page-arrow"
                                    rel="next"
                                >

                                    <span>
                                        Next
                                    </span>

                                    <i class="bi bi-chevron-right"></i>

                                </a>

                            @else

                                <span
                                    class="cyber-page-btn cyber-page-arrow disabled"
                                    aria-disabled="true"
                                >

                                    <span>
                                        Next
                                    </span>

                                    <i class="bi bi-chevron-right"></i>

                                </span>

                            @endif


                        </div>



                        {{-- PAGINATION INFORMATION --}}

                        <div class="pagination-information">

                            Showing

                            <strong>
                                {{ $files->firstItem() }}
                            </strong>

                            to

                            <strong>
                                {{ $files->lastItem() }}
                            </strong>

                            of

                            <strong>
                                {{ $files->total() }}
                            </strong>

                            files

                        </div>


                    </div>

                </div>

            @endif



        @else


            {{-- EMPTY STATE --}}

            <div class="empty-state">

                <i class="bi bi-folder-x"></i>

                <div class="fw-semibold text-white mb-1">
                    No employee files available
                </div>

                <div>
                    Files from other employees will appear here when available.
                </div>

            </div>


        @endif

    </div>

</div>

@endsection