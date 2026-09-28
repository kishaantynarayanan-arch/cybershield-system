@extends('layouts.admin')

@section('content')

<style>
/* =========================================================
   ADMIN FILES — CYBERSHIELD
========================================================= */

.admin-files-page {
    padding: 14px 0 30px;
}

/* ===================== HEADER ===================== */

.admin-files-header {
    margin-bottom: 22px;
}

.admin-files-title {
    color: #ffffff !important;
    font-size: 20px;
    font-weight: 700;
    line-height: 1.3;
    margin: 0 0 4px;
    display: flex;
    align-items: center;
    gap: 7px;
}

.admin-files-title i {
    color: #4f8cff;
}

.admin-files-subtitle {
    color: #ffffff !important;
    font-size: 16px;
    font-weight: 400;
    line-height: 1.5;
    margin: 0;
}


/* ===================== CARD ===================== */

.admin-files-card {
    background: #101b2f !important;
    border: 1px solid #2b3f63 !important;
    border-radius: 10px !important;
    overflow: hidden;
    box-shadow: none !important;
}

.admin-files-card .card-header {
    background: #101b2f !important;
    color: #ffffff !important;
    border-bottom: 1px solid #2b3f63 !important;
    padding: 12px 16px;
}

.admin-files-card .card-body {
    background: #101b2f !important;
    color: #ffffff;
}

.admin-section-title {
    color: #ffffff !important;
    font-size: 17px;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.admin-section-title i {
    color: #55a0ff;
}

.admin-section-description {
    color: #9eb2cf !important;
    font-size: 14px;
    margin: 3px 0 0;
}


/* ===================== UPLOAD ===================== */

.upload-label {
    color: #ffffff;
    font-weight: 700;
    margin-bottom: 7px;
}

.admin-file-input {
    min-height: 38px;
    background: #0b1628 !important;
    color: #ffffff !important;
    border: 1px solid #314968 !important;
    border-radius: 6px !important;
}

.admin-file-input:focus {
    background: #0b1628 !important;
    color: #ffffff !important;
    border-color: #4f8cff !important;
    box-shadow: 0 0 0 .2rem rgba(79, 140, 255, .12) !important;
}

.admin-file-input::file-selector-button {
    background: #162844 !important;
    color: #e8f0ff !important;
    border: 0 !important;
    border-right: 1px solid #314968 !important;
    height: 38px;
}

.admin-file-help {
    color: #9eb2cf !important;
    font-size: 13px;
    margin-top: 6px;
}

.admin-upload-btn {
    background: #2f6fed !important;
    border-color: #2f6fed !important;
    color: #ffffff !important;
    font-weight: 600;
}

.admin-upload-btn:hover {
    background: #255ed0 !important;
    border-color: #255ed0 !important;
}


/* ===================== COUNT BADGE ===================== */

.file-count-badge {
    background: #1677ff;
    color: #ffffff;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    padding: 7px 14px;
    white-space: nowrap;
}


/* ===================== TABLE ===================== */

.admin-files-table {
    margin: 0;
    width: 100%;
    min-width: 1050px;
    color: #e9f1ff !important;
    border-color: #2b3f63 !important;
    table-layout: auto;
}

.admin-files-table thead th {
    background: #14223a !important;
    color: #dbe7f7 !important;
    border-color: #2b3f63 !important;
    font-weight: 700;
    padding: 11px 10px;
    vertical-align: middle;
    white-space: nowrap;
}

.admin-files-table tbody td {
    background: #101b2f !important;
    color: #ffffff !important;
    border-color: #2b3f63 !important;
    padding: 10px;
    vertical-align: middle;
}

.admin-files-table tbody tr:hover td {
    background: #142641 !important;
}

/* Column widths */

.admin-files-table th:nth-child(1),
.admin-files-table td:nth-child(1) {
    width: 55px;
    min-width: 55px;
}

.admin-files-table th:nth-child(2),
.admin-files-table td:nth-child(2) {
    min-width: 270px;
}

.admin-files-table th:nth-child(3),
.admin-files-table td:nth-child(3) {
    width: 110px;
    min-width: 110px;
}

.admin-files-table th:nth-child(4),
.admin-files-table td:nth-child(4) {
    width: 155px;
    min-width: 155px;
}

.admin-files-table th:nth-child(5),
.admin-files-table td:nth-child(5) {
    width: 135px;
    min-width: 135px;
}

.admin-files-table th:nth-child(6),
.admin-files-table td:nth-child(6) {
    width: 275px;
    min-width: 275px;
}


/* ===================== FILE NAME ===================== */

.admin-file-name-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.admin-file-icon {
    color: #ef4444;
    font-size: 28px;
    flex: 0 0 auto;
}

.admin-file-name-content {
    min-width: 0;
}

.admin-file-name {
    color: #ffffff;
    font-weight: 700;
    line-height: 1.3;
    overflow-wrap: anywhere;
    word-break: normal;
}

.admin-file-owner {
    color: #9eb2cf;
    font-size: 13px;
    margin-top: 3px;
}


/* ===================== BADGES ===================== */

.file-type-badge {
    background: #667180;
    color: #ffffff;
    border-radius: 999px;
    padding: 6px 14px;
    min-width: 58px;
    display: inline-block;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
}

.classification-badge {
    display: inline-block;
    border-radius: 999px;
    padding: 6px 14px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.classification-public {
    background: #138a59;
    color: #ffffff;
}

.classification-internal {
    background: #2563eb;
    color: #ffffff;
}

.classification-confidential {
    background: #df3545;
    color: #ffffff;
}

.classification-default {
    background: #667180;
    color: #ffffff;
}

.upload-date {
    color: #ffffff;
    line-height: 1.35;
    white-space: nowrap;
}


/* ===================== ACTIONS ===================== */

.admin-actions {
    display: inline-flex;
    align-items: stretch;
    white-space: nowrap;
}

.admin-actions .btn,
.admin-actions form .btn {
    min-height: 38px;
    border-radius: 0 !important;
    padding: 6px 12px;
    font-size: 14px;
    white-space: nowrap;
}

.admin-actions > :first-child,
.admin-actions > :first-child .btn {
    border-top-left-radius: 5px !important;
    border-bottom-left-radius: 5px !important;
}

.admin-actions > :last-child,
.admin-actions > :last-child .btn {
    border-top-right-radius: 5px !important;
    border-bottom-right-radius: 5px !important;
}

.admin-actions form {
    display: inline-flex;
    margin: 0;
}

.btn-admin-view {
    color: #69a0ff !important;
    background: transparent !important;
    border: 1px solid #4f8cff !important;
}

.btn-admin-view:hover {
    color: #ffffff !important;
    background: #2f6fed !important;
}

.btn-admin-download {
    color: #62dfa8 !important;
    background: transparent !important;
    border: 1px solid #35b77a !important;
    border-left-width: 0 !important;
}

.btn-admin-download:hover {
    color: #ffffff !important;
    background: #179764 !important;
}

.btn-admin-delete {
    color: #ff7e8a !important;
    background: transparent !important;
    border: 1px solid #df3545 !important;
    border-left-width: 0 !important;
}

.btn-admin-delete:hover {
    color: #ffffff !important;
    background: #df3545 !important;
}


/* =========================================================
   CYBERSHIELD CUSTOM PAGINATION
========================================================= */

.admin-pagination {
    padding: 17px 16px;
    border-top: 1px solid #2b3f63;
    background: #101b2f;
    display: flex;
    justify-content: center;
}

.admin-pagination-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.cyber-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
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

    background: #14223a;
    border: 1px solid #2b3f63;
    border-radius: 8px;

    color: #9abfff !important;
    font-size: 13px;
    font-weight: 600;
    line-height: 1;

    text-decoration: none !important;

    transition: .18s ease;
}

.cyber-page-btn:hover {
    background: #1c3152;
    border-color: #4f8cff;
    color: #ffffff !important;
    transform: translateY(-1px);
}

.cyber-page-btn.active {
    background: #2f6fed;
    border-color: #2f6fed;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(47, 111, 237, .25);
}

.cyber-page-btn.disabled {
    opacity: .38;
    pointer-events: none;
}

.cyber-page-arrow {
    min-width: auto;
    gap: 6px;
    padding-left: 15px;
    padding-right: 15px;
}

.cyber-pagination-dots {
    min-width: 25px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #738aa8;
    font-weight: 700;
}

.pagination-information {
    color: #8299b8;
    font-size: 12px;
    text-align: center;
}

.pagination-information strong {
    color: #b4cbed;
}


/* ===================== EMPTY STATE ===================== */

.admin-empty-state {
    color: #9eb2cf;
    text-align: center;
    padding: 38px 16px !important;
}

.admin-empty-state i {
    color: #4f8cff;
    font-size: 38px;
}

.admin-empty-state h5 {
    color: #ffffff;
    margin-top: 10px;
    margin-bottom: 5px;
}


/* ===================== RESPONSIVE ===================== */

@media (max-width: 1200px) {

    .admin-files-table {
        min-width: 1000px;
    }

    .admin-files-card .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
}

@media (max-width: 991px) {

    .admin-actions {
        display: flex;
        flex-direction: column;
        gap: 6px;
        width: 100%;
    }

    .admin-actions > a,
    .admin-actions form {
        width: 100%;
    }

    .admin-actions .btn,
    .admin-actions form .btn {
        width: 100%;
        border-radius: 5px !important;
        border-width: 1px !important;
        justify-content: center;
    }

    .btn-admin-download,
    .btn-admin-delete {
        border-left-width: 1px !important;
    }
}

@media (max-width: 600px) {

    .admin-files-title {
        font-size: 19px;
    }

    .admin-files-subtitle {
        font-size: 14px;
    }

    .cyber-pagination {
        gap: 5px;
    }

    .cyber-page-btn {
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        font-size: 12px;
    }

    .cyber-page-arrow {
        width: 36px;
        padding: 0;
    }

    .cyber-page-arrow span {
        display: none;
    }

    .cyber-pagination-dots {
        height: 36px;
        min-width: 20px;
    }
}
</style>


<div class="container-fluid admin-files-page">

    {{-- ================= PAGE HEADER ================= --}}

    <div class="admin-files-header">

        <h2 class="admin-files-title">
            <i class="bi bi-folder-fill"></i>
            Admin Files
        </h2>

        <p class="admin-files-subtitle">
            Upload and manage files stored by the Administrator.
        </p>

    </div>


    {{-- ================= MESSAGES ================= --}}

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


    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            {{ session('error') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif



    {{-- ================= UPLOAD FILE ================= --}}

    <div class="card admin-files-card mb-4">

        <div class="card-header">

            <h5 class="admin-section-title">

                <i class="bi bi-cloud-arrow-up"></i>

                Upload File

            </h5>

        </div>


        <div class="card-body p-3">

            <form
                method="POST"
                action="{{ route('admin.files.upload') }}"
                enctype="multipart/form-data">

                @csrf


                <div class="row g-3 align-items-end">


                    <div class="col-md-9">

                        <label class="upload-label">
                            Select File
                        </label>

                        <input
                            type="file"
                            name="file"
                            class="form-control admin-file-input"
                            required>


                        <div class="admin-file-help">
                            Select the file you want to upload.
                        </div>


                        @error('file')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div class="col-md-3">

                        <button
                            type="submit"
                            class="btn admin-upload-btn w-100">

                            <i class="bi bi-upload me-1"></i>

                            Upload File

                        </button>

                    </div>


                </div>

            </form>

        </div>

    </div>



    {{-- ================= UPLOADED FILES ================= --}}

    <div class="card admin-files-card">

        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">

                <div>

                    <h5 class="admin-section-title">

                        <i class="bi bi-files"></i>

                        Uploaded Admin Files

                    </h5>

                    <p class="admin-section-description">
                        Files uploaded directly by the Administrator.
                    </p>

                </div>


                <span class="file-count-badge">

                    {{ method_exists($files, 'total')
                        ? $files->total()
                        : $files->count() }}

                    File(s)

                </span>

            </div>

        </div>



        <div class="card-body p-0">


            <div class="table-responsive">


                <table class="table admin-files-table align-middle mb-0">


                    <thead>

                        <tr>

                            <th>#</th>

                            <th>File</th>

                            <th>Type</th>

                            <th>Classification</th>

                            <th>Uploaded On</th>

                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>


                    @forelse($files as $index => $file)


                        @php

                            $classification =
                                strtolower(
                                    $file->classification
                                    ?? 'unknown'
                                );


                            if ($classification === 'public') {

                                $classificationClass =
                                    'classification-public';

                            } elseif ($classification === 'internal') {

                                $classificationClass =
                                    'classification-internal';

                            } elseif ($classification === 'confidential') {

                                $classificationClass =
                                    'classification-confidential';

                            } else {

                                $classificationClass =
                                    'classification-default';

                            }

                        @endphp



                        <tr>


                            {{-- NUMBER --}}
                            <td>

                                {{ method_exists($files, 'firstItem')
                                    && $files->firstItem()
                                        ? $files->firstItem() + $index
                                        : $index + 1 }}

                            </td>



                            {{-- FILE --}}
                            <td>

                                <div class="admin-file-name-wrap">


                                    <div class="admin-file-icon">

                                        @if(
                                            strtolower(
                                                $file->file_type ?? ''
                                            ) === 'pdf'
                                        )

                                            <i class="bi bi-file-earmark-pdf-fill"></i>

                                        @else

                                            <i class="bi bi-file-earmark-fill"></i>

                                        @endif

                                    </div>


                                    <div class="admin-file-name-content">

                                        <div class="admin-file-name">

                                            {{ $file->file_name }}

                                        </div>

                                        <div class="admin-file-owner">

                                            Administrator File

                                        </div>

                                    </div>


                                </div>

                            </td>



                            {{-- TYPE --}}
                            <td>

                                <span class="file-type-badge">

                                    {{ strtoupper(
                                        $file->file_type
                                        ?? 'FILE'
                                    ) }}

                                </span>

                            </td>



                            {{-- CLASSIFICATION --}}
                            <td>

                                <span class="classification-badge {{ $classificationClass }}">

                                    {{ ucfirst($classification) }}

                                </span>

                            </td>



                            {{-- UPLOAD DATE --}}
                            <td>

                                <div class="upload-date">

                                    {{ $file->created_at
                                        ? $file->created_at->format('d M Y')
                                        : '-' }}

                                </div>

                            </td>



                            {{-- ACTIONS --}}
                            <td>

                                <div class="admin-actions">


                                    {{-- VIEW --}}

                                    <a
                                        href="{{ route(
                                            'admin.files.view',
                                            $file->id
                                        ) }}"
                                        target="_blank"
                                        class="btn btn-admin-view">

                                        <i class="bi bi-eye"></i>

                                        View

                                    </a>



                                    {{-- DOWNLOAD --}}

                                    <a
                                        href="{{ route(
                                            'admin.files.download',
                                            $file->id
                                        ) }}"
                                        class="btn btn-admin-download">

                                        <i class="bi bi-download"></i>

                                        Download

                                    </a>



                                    {{-- DELETE --}}

                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'admin.files.delete',
                                            $file->id
                                        ) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this administrator file?');">

                                        @csrf

                                        @method('DELETE')


                                        <button
                                            type="submit"
                                            class="btn btn-admin-delete">

                                            <i class="bi bi-trash"></i>

                                            Delete

                                        </button>


                                    </form>


                                </div>

                            </td>


                        </tr>


                    @empty


                        <tr>

                            <td
                                colspan="6"
                                class="admin-empty-state">

                                <i class="bi bi-folder2-open"></i>

                                <h5>
                                    No Admin Files
                                </h5>

                                <p class="mb-0">
                                    Upload an administrator file to see it here.
                                </p>

                            </td>

                        </tr>


                    @endforelse


                    </tbody>


                </table>


            </div>



            {{-- =================================================
                 CUSTOM CYBERSHIELD PAGINATION
            ================================================== --}}

            @if(
                method_exists($files, 'hasPages')
                && $files->hasPages()
            )


                @php

                    $files->appends(
                        request()->except('page')
                    );


                    $currentPage =
                        $files->currentPage();


                    $lastPage =
                        $files->lastPage();


                    $startPage =
                        max(
                            1,
                            $currentPage - 2
                        );


                    $endPage =
                        min(
                            $lastPage,
                            $currentPage + 2
                        );


                    if (($endPage - $startPage) < 4) {

                        if ($startPage === 1) {

                            $endPage =
                                min(
                                    $lastPage,
                                    5
                                );

                        } elseif ($endPage === $lastPage) {

                            $startPage =
                                max(
                                    1,
                                    $lastPage - 4
                                );

                        }

                    }

                @endphp



                <div class="admin-pagination">


                    <div class="admin-pagination-container">


                        <div class="cyber-pagination">


                            {{-- PREVIOUS --}}

                            @if($files->onFirstPage())


                                <span
                                    class="cyber-page-btn cyber-page-arrow disabled"
                                    aria-disabled="true">

                                    <i class="bi bi-chevron-left"></i>

                                    <span>
                                        Previous
                                    </span>

                                </span>


                            @else


                                <a
                                    href="{{ $files->previousPageUrl() }}"
                                    class="cyber-page-btn cyber-page-arrow"
                                    rel="prev">

                                    <i class="bi bi-chevron-left"></i>

                                    <span>
                                        Previous
                                    </span>

                                </a>


                            @endif



                            {{-- FIRST PAGE --}}

                            @if($startPage > 1)


                                <a
                                    href="{{ $files->url(1) }}"
                                    class="cyber-page-btn">

                                    1

                                </a>


                                @if($startPage > 2)

                                    <span class="cyber-pagination-dots">
                                        ...
                                    </span>

                                @endif


                            @endif



                            {{-- PAGE NUMBERS --}}

                            @for(
                                $page = $startPage;
                                $page <= $endPage;
                                $page++
                            )


                                @if($page === $currentPage)


                                    <span
                                        class="cyber-page-btn active"
                                        aria-current="page">

                                        {{ $page }}

                                    </span>


                                @else


                                    <a
                                        href="{{ $files->url($page) }}"
                                        class="cyber-page-btn">

                                        {{ $page }}

                                    </a>


                                @endif


                            @endfor



                            {{-- LAST PAGE --}}

                            @if($endPage < $lastPage)


                                @if(
                                    $endPage <
                                    ($lastPage - 1)
                                )

                                    <span class="cyber-pagination-dots">
                                        ...
                                    </span>

                                @endif


                                <a
                                    href="{{ $files->url($lastPage) }}"
                                    class="cyber-page-btn">

                                    {{ $lastPage }}

                                </a>


                            @endif



                            {{-- NEXT --}}

                            @if($files->hasMorePages())


                                <a
                                    href="{{ $files->nextPageUrl() }}"
                                    class="cyber-page-btn cyber-page-arrow"
                                    rel="next">

                                    <span>
                                        Next
                                    </span>

                                    <i class="bi bi-chevron-right"></i>

                                </a>


                            @else


                                <span
                                    class="cyber-page-btn cyber-page-arrow disabled"
                                    aria-disabled="true">

                                    <span>
                                        Next
                                    </span>

                                    <i class="bi bi-chevron-right"></i>

                                </span>


                            @endif


                        </div>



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


        </div>


    </div>


</div>

@endsection