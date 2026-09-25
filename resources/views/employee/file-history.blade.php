@extends('layouts.employee')

@section('title', 'File History')

@section('content')

<style>
    /* =========================================================
       FILE HISTORY PAGE
       ========================================================= */

    .file-history-page {
        padding-bottom: 30px;
    }


    /* =========================================================
       PAGE HEADER
       ========================================================= */

    .file-history-header {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 24px;
    }

    .file-history-icon {
        width: 76px;
        height: 76px;
        border-radius: 16px;
        background: rgba(37, 99, 235, 0.18);
        border: 1px solid rgba(59, 130, 246, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #60a5fa;
        font-size: 42px;
        flex-shrink: 0;
    }

    .file-history-header h2 {
        color: #f8fafc;
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .file-history-header p {
        color: #94a3b8 !important;
        margin: 0;
        font-size: 15px;
    }


    /* =========================================================
       MAIN CARD
       ========================================================= */

    .deleted-files-card {
        background: rgba(15, 23, 42, 0.82);
        border: 1px solid rgba(148, 163, 184, 0.20);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.18);
    }


    /* =========================================================
       CARD HEADER
       ========================================================= */

    .deleted-files-header {
        padding: 18px 24px;
        background: rgba(15, 23, 42, 0.72);
        border-bottom: 1px solid rgba(148, 163, 184, 0.16);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .deleted-files-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .deleted-files-title-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background: rgba(37, 99, 235, 0.17);
        border: 1px solid rgba(59, 130, 246, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3b82f6;
        font-size: 25px;
    }

    .deleted-files-title h5 {
        color: #f8fafc;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 3px;
    }

    .deleted-files-title p {
        color: #94a3b8 !important;
        font-size: 13px;
        margin: 0;
    }


    /* =========================================================
       FILE COUNT
       ========================================================= */

    .file-count-badge {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        padding: 8px 17px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }


    /* =========================================================
       TABLE WRAPPER
       ========================================================= */

    .file-history-table-wrapper {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
    }


    /* =========================================================
       TABLE
       ========================================================= */

    .file-history-table {
        width: 100%;
        min-width: 1120px;
        margin: 0;
        border-collapse: collapse;
        table-layout: fixed;
        color: #e2e8f0 !important;
    }


    /* FIXED COLUMN WIDTHS */

    .file-history-table th:nth-child(1),
    .file-history-table td:nth-child(1) {
        width: 29%;
    }

    .file-history-table th:nth-child(2),
    .file-history-table td:nth-child(2) {
        width: 8%;
    }

    .file-history-table th:nth-child(3),
    .file-history-table td:nth-child(3) {
        width: 15%;
    }

    .file-history-table th:nth-child(4),
    .file-history-table td:nth-child(4) {
        width: 12%;
    }

    .file-history-table th:nth-child(5),
    .file-history-table td:nth-child(5) {
        width: 19%;
    }

    .file-history-table th:nth-child(6),
    .file-history-table td:nth-child(6) {
        width: 17%;
    }


    /* =========================================================
       TABLE HEADER
       ========================================================= */

    .file-history-table thead th {
        background: rgba(30, 41, 59, 0.95) !important;
        color: #cbd5e1 !important;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 15px 20px;
        border: none !important;
        white-space: nowrap;
        vertical-align: middle;
    }


    /* =========================================================
       TABLE ROWS
       ========================================================= */

    .file-history-table tbody tr {
        background: rgba(15, 23, 42, 0.55) !important;
        border-bottom: 1px solid rgba(148, 163, 184, 0.13);
        transition: background 0.2s ease;
    }

    .file-history-table tbody tr:hover {
        background: rgba(30, 41, 59, 0.75) !important;
    }

    .file-history-table tbody tr:last-child {
        border-bottom: none;
    }

    .file-history-table tbody td {
        color: #e2e8f0 !important;
        padding: 14px 20px;
        vertical-align: middle;
        border: none !important;
        overflow: hidden;
    }


    /* =========================================================
       FILE NAME
       ========================================================= */

    .history-file-info {
        display: flex;
        align-items: center;
        gap: 14px;
        width: 100%;
        min-width: 0;
    }

    .history-file-icon {
        width: 58px;
        height: 58px;
        border-radius: 12px;
        background: rgba(59, 130, 246, 0.12);
        border: 1px solid rgba(96, 165, 250, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #60a5fa;
        font-size: 25px;
        flex-shrink: 0;
    }

    .history-file-info > div:last-child {
        min-width: 0;
        max-width: 100%;
    }

    .history-file-name {
        color: #f8fafc !important;
        font-weight: 600;
        font-size: 14px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .history-file-subtitle {
        color: #94a3b8 !important;
        font-size: 12px;
        margin-top: 3px;
    }


    /* =========================================================
       FILE TYPE
       ========================================================= */

    .history-file-type {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 52px;
        padding: 7px 12px;
        border-radius: 8px;
        background: rgba(71, 85, 105, 0.45);
        color: #f1f5f9 !important;
        font-weight: 700;
        font-size: 13px;
        white-space: nowrap;
    }


    /* =========================================================
       CLASSIFICATION
       ========================================================= */

    .classification-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        max-width: 100%;
    }

    .classification-confidential {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(248, 113, 113, 0.35);
        color: #fca5a5 !important;
    }

    .classification-internal {
        background: rgba(245, 158, 11, 0.13);
        border: 1px solid rgba(251, 191, 36, 0.30);
        color: #fbbf24 !important;
    }

    .classification-public {
        background: rgba(34, 197, 94, 0.13);
        border: 1px solid rgba(74, 222, 128, 0.30);
        color: #86efac !important;
    }


    /* =========================================================
       DELETED DATE
       ========================================================= */

    .deleted-date {
        min-width: 0;
    }

    .deleted-date-main {
        color: #cbd5e1 !important;
        font-size: 13px;
        white-space: nowrap;
    }

    .deleted-date-time {
        color: #94a3b8 !important;
        font-size: 12px;
        margin-top: 4px;
        white-space: nowrap;
    }


    /* =========================================================
       AUTO DELETE
       ========================================================= */

    .auto-delete {
        width: 100%;
        min-width: 0;
    }

    .auto-delete-days {
        color: #fbbf24 !important;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .auto-delete-date {
        color: #94a3b8 !important;
        font-size: 12px;
        margin-top: 4px;
        white-space: nowrap;
    }

    .auto-delete-icon {
        color: #fbbf24 !important;
        margin-right: 7px;
    }


    /* =========================================================
       ACTION BUTTONS
       ========================================================= */

    .history-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        width: 100%;
        white-space: nowrap;
    }

    .history-actions form {
        margin: 0;
        flex-shrink: 0;
    }

    .history-restore-btn {
        color: #86efac !important;
        background: rgba(34, 197, 94, 0.10) !important;
        border: 1px solid rgba(34, 197, 94, 0.40) !important;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .history-restore-btn:hover {
        color: #bbf7d0 !important;
        background: rgba(34, 197, 94, 0.18) !important;
        border-color: rgba(34, 197, 94, 0.65) !important;
    }

    .history-delete-btn {
        color: #fca5a5 !important;
        background: rgba(239, 68, 68, 0.10) !important;
        border: 1px solid rgba(239, 68, 68, 0.40) !important;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .history-delete-btn:hover {
        color: #fecaca !important;
        background: rgba(239, 68, 68, 0.18) !important;
        border-color: rgba(239, 68, 68, 0.65) !important;
    }


    /* =========================================================
       PAGINATION FOOTER
       ========================================================= */

    .history-pagination-footer {
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-top: 1px solid rgba(148, 163, 184, 0.14);
        background: rgba(15, 23, 42, 0.70);
    }

    .history-pagination-info {
        color: #94a3b8 !important;
        font-size: 13px;
    }

    .history-pagination .pagination {
        margin: 0;
        gap: 6px;
    }

    .history-pagination .page-item .page-link {
        min-width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px !important;
        background: rgba(15, 23, 42, 0.75) !important;
        border: 1px solid rgba(148, 163, 184, 0.18) !important;
        color: #cbd5e1 !important;
        font-size: 13px;
        box-shadow: none !important;
    }

    .history-pagination .page-item .page-link:hover {
        background: rgba(37, 99, 235, 0.18) !important;
        color: #60a5fa !important;
        border-color: rgba(59, 130, 246, 0.35) !important;
    }

    .history-pagination .page-item.active .page-link {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
    }

    .history-pagination .page-item.disabled .page-link {
        opacity: 0.45;
        color: #64748b !important;
        background: rgba(15, 23, 42, 0.55) !important;
    }


    /* =========================================================
       EMPTY STATE
       ========================================================= */

    .history-empty-state {
        padding: 70px 20px;
        text-align: center;
    }

    .history-empty-icon {
        width: 85px;
        height: 85px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: rgba(71, 85, 105, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 42px;
    }

    .history-empty-state h4 {
        color: #f8fafc !important;
        font-weight: 600;
    }

    .history-empty-state p {
        color: #94a3b8 !important;
        margin-bottom: 0;
    }


    /* =========================================================
       RESPONSIVE
       ========================================================= */

    @media (max-width: 992px) {

        .deleted-files-header {
            align-items: flex-start;
            gap: 15px;
        }

        .file-count-badge {
            margin-top: 5px;
        }

        .history-pagination-footer {
            flex-direction: column;
            align-items: flex-start;
        }
    }


    @media (max-width: 576px) {

        .file-history-header {
            align-items: flex-start;
        }

        .file-history-icon {
            width: 60px;
            height: 60px;
            font-size: 32px;
        }

        .file-history-header h2 {
            font-size: 21px;
        }

        .deleted-files-header {
            padding: 15px;
        }

        .deleted-files-title-icon {
            width: 45px;
            height: 45px;
            font-size: 21px;
        }
    }
</style>


<div class="container-fluid file-history-page">


    {{-- =========================================================
         PAGE HEADER
         ========================================================= --}}

    <div class="file-history-header">

        <div class="file-history-icon">
            <i class="bi bi-clock-history"></i>
        </div>

        <div>

            <h2>
                File History
            </h2>

            <p>
                Restore or permanently delete your previously deleted files.
            </p>

        </div>

    </div>


    {{-- =========================================================
         SUCCESS MESSAGE
         ========================================================= --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show mb-4">

            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- =========================================================
         DELETED FILES CARD
         ========================================================= --}}

    <div class="deleted-files-card">


        {{-- CARD HEADER --}}

        <div class="deleted-files-header">

            <div class="deleted-files-title">

                <div class="deleted-files-title-icon">

                    <i class="bi bi-trash3"></i>

                </div>

                <div>

                    <h5>
                        Deleted Files
                    </h5>

                    <p>
                        Deleted files are automatically removed after 30 days.
                    </p>

                </div>

            </div>


            {{-- DYNAMIC FILE COUNT --}}

            <div class="file-count-badge">

                {{ $files->total() }}

                File{{ $files->total() != 1 ? 's' : '' }}

            </div>

        </div>


        {{-- =====================================================
             FILE TABLE
             ===================================================== --}}

        @if($files->count())

            <div class="file-history-table-wrapper">

                <table class="file-history-table">

                    <thead>

                        <tr>

                            <th>
                                File
                            </th>

                            <th>
                                Type
                            </th>

                            <th>
                                Classification
                            </th>

                            <th>
                                Deleted On
                            </th>

                            <th>
                                Auto Delete
                            </th>

                            <th class="text-end">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($files as $file)

                            @php

                                /*
                                 * Calculate automatic deletion date
                                 * dynamically from deleted_at.
                                 */
                                $autoDeleteDate = \Carbon\Carbon::parse(
                                    $file->deleted_at
                                )->addDays(30);


                                /*
                                 * Calculate remaining days dynamically.
                                 *
                                 * Convert the result to a whole number
                                 * so values such as 15.647... are not shown.
                                 */
                                $remainingDays = max(
                                    0,
                                    (int) now()->diffInDays(
                                        $autoDeleteDate,
                                        false
                                    )
                                );

                            @endphp


                            <tr>


                                {{-- =================================================
                                     FILE
                                     ================================================= --}}

                                <td>

                                    <div class="history-file-info">

                                        <div class="history-file-icon">

                                            <i class="bi bi-file-earmark-text"></i>

                                        </div>


                                        <div>

                                            <div
                                                class="history-file-name"
                                                title="{{ $file->file_name }}">

                                                {{ $file->file_name }}

                                            </div>

                                            <div class="history-file-subtitle">

                                                Deleted file

                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- =================================================
                                     TYPE
                                     ================================================= --}}

                                <td>

                                    <span class="history-file-type">

                                        {{ strtoupper($file->file_type) }}

                                    </span>

                                </td>


                                {{-- =================================================
                                     CLASSIFICATION
                                     ================================================= --}}

                                <td>

                                    @if(strtolower($file->classification) === 'confidential')

                                        <span class="classification-badge classification-confidential">

                                            <i class="bi bi-shield-lock"></i>

                                            Confidential

                                        </span>

                                    @elseif(strtolower($file->classification) === 'internal')

                                        <span class="classification-badge classification-internal">

                                            <i class="bi bi-shield"></i>

                                            Internal

                                        </span>

                                    @else

                                        <span class="classification-badge classification-public">

                                            <i class="bi bi-shield-check"></i>

                                            Public

                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                     DELETED ON
                                     ================================================= --}}

                                <td>

                                    <div class="deleted-date">

                                        <div class="deleted-date-main">

                                            <i class="bi bi-calendar3 me-1"></i>

                                            {{ $file->deleted_at->format('d M Y') }}

                                        </div>

                                        <div class="deleted-date-time">

                                            {{ $file->deleted_at->format('h:i A') }}

                                        </div>

                                    </div>

                                </td>


                                {{-- =================================================
                                     AUTO DELETE
                                     ================================================= --}}

                                <td>

                                    <div class="auto-delete">

                                        @if($remainingDays > 0)

                                            <div class="auto-delete-days">

                                                <i class="bi bi-hourglass-split auto-delete-icon"></i>

                                                {{ $remainingDays }}
                                                day{{ $remainingDays != 1 ? 's' : '' }}
                                                remaining

                                            </div>

                                        @else

                                            <div class="auto-delete-days">

                                                <i class="bi bi-hourglass-bottom auto-delete-icon"></i>

                                                Deleting soon

                                            </div>

                                        @endif


                                        <div class="auto-delete-date">

                                            {{ $autoDeleteDate->format('d M Y') }}

                                        </div>

                                    </div>

                                </td>


                                {{-- =================================================
                                     ACTION
                                     ================================================= --}}

                                <td>

                                    <div class="history-actions">


                                        {{-- RESTORE --}}

                                        <form
                                            action="{{ route('employee.file.restore', $file->id) }}"
                                            method="POST">

                                            @csrf

                                            <button
                                                type="submit"
                                                class="btn btn-sm history-restore-btn">

                                                <i class="bi bi-arrow-counterclockwise me-1"></i>

                                                Restore

                                            </button>

                                        </form>


                                        {{-- DELETE FOREVER --}}

                                        <form
                                            action="{{ route('employee.file.forceDelete', $file->id) }}"
                                            method="POST">

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm history-delete-btn"
                                                onclick="return confirm('Delete this file permanently?')">

                                                <i class="bi bi-trash3 me-1"></i>

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- =================================================
                 PAGINATION FOOTER
                 ================================================= --}}

            <div class="history-pagination-footer">

                <div class="history-pagination-info">

                    Showing
                    {{ $files->firstItem() ?? 0 }}
                    to
                    {{ $files->lastItem() ?? 0 }}
                    of
                    {{ $files->total() }}
                    deleted files

                </div>


                <div class="history-pagination">

                    {{ $files->links() }}

                </div>

            </div>


        @else


            {{-- =================================================
                 EMPTY STATE
                 ================================================= --}}

            <div class="history-empty-state">

                <div class="history-empty-icon">

                    <i class="bi bi-clock-history"></i>

                </div>

                <h4>
                    No Deleted Files
                </h4>

                <p>
                    Your deleted files will appear here.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection