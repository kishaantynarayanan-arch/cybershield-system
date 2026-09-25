@extends('layouts.admin')

@section('content')

<style>

    /* =========================================================
       AUDIT LOGS PAGE — CYBERSHIELD SOC THEME
       (scoped to .audit-page only)
    ========================================================= */

    .audit-page {
        padding: 24px 28px 40px;
        --panel: #111c30;
        --panel-soft: #16233a;
        --line: rgba(255, 255, 255, 0.08);
        --muted: #94a7c4;
    }


    /* ---------------------------------------------------------
       HEADER
    --------------------------------------------------------- */
    .audit-header {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 24px;
    }

    .audit-header-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(77, 171, 247, 0.18), rgba(13, 110, 253, 0.08));
        border: 1px solid rgba(77, 171, 247, 0.35);
        box-shadow: 0 0 22px rgba(77, 171, 247, 0.15);
    }

    .audit-header-icon i {
        font-size: 22px;
        color: #4dabf7;
    }

    .audit-title {
        color: #ffffff;
        font-size: 26px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .audit-subtitle {
        color: #94a7c4;
        font-size: 13.5px;
        margin: 0;
    }


    /* ---------------------------------------------------------
       ALERTS
    --------------------------------------------------------- */
    .audit-page .cs-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        font-size: 13.5px;
    }

    .audit-page .cs-alert i {
        font-size: 16px;
    }

    .audit-page .cs-alert-success {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.14), rgba(34, 197, 94, 0.04));
        border-color: rgba(74, 222, 128, 0.3);
        color: #bbf7d0;
    }

    .audit-page .cs-alert-success i {
        color: #4ade80;
    }

    .audit-page .cs-alert-danger {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.14), rgba(220, 53, 69, 0.04));
        border-color: rgba(255, 107, 122, 0.3);
        color: #fecaca;
    }

    .audit-page .cs-alert-danger i {
        color: #ff6b7a;
    }


    /* ---------------------------------------------------------
       FILTER PANEL
    --------------------------------------------------------- */
    .audit-filter-card {
        background: linear-gradient(180deg, var(--panel) 0%, #0d1626 100%);
        border-radius: 18px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.25);
        border: 1px solid var(--line);
        overflow: hidden;
    }

    .audit-filter-label {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #ffffff;
        font-weight: 700;
        font-size: 13.5px;
        margin-bottom: 16px;
    }

    .audit-filter-label i {
        color: #4dabf7;
    }

    .audit-filter-row {
        display: grid;
        grid-template-columns:
            minmax(260px, 1.35fr)
            minmax(190px, 0.95fr)
            minmax(200px, 0.95fr)
            auto
            auto;
        gap: 14px;
        align-items: center;
        width: 100%;
    }

    .audit-filter-field {
        min-width: 0;
        position: relative;
    }

    .audit-filter-field i.field-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 14px;
        pointer-events: none;
    }

    .audit-filter-card .form-control,
    .audit-filter-card .form-select {
        width: 100%;
        height: 50px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        color: #e2e8f0;
        background: #0f172a;
        font-size: 14px;
        box-shadow: none;
    }

    .audit-filter-card .form-control {
        padding: 0 15px 0 38px;
    }

    .audit-filter-card .form-select {
        padding-left: 15px;
        padding-right: 38px;
    }

    .audit-filter-card .form-control::placeholder {
        color: #64748b;
    }

    .audit-filter-card .form-control:focus,
    .audit-filter-card .form-select:focus {
        border-color: #4dabf7;
        box-shadow: 0 0 0 3px rgba(77, 171, 247, 0.18);
        background: #0f172a;
        color: #ffffff;
    }

    .audit-filter-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: max-content;
    }

    .audit-filter-card .btn-filter,
    .audit-filter-card .btn-clear {
        height: 50px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        margin: 0;
    }

    .audit-filter-card .btn-filter {
        min-width: 124px;
        padding: 0 20px;
        background: linear-gradient(135deg, #4dabf7, #0d6efd);
        border: none;
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 4px 14px rgba(13, 110, 253, 0.3);
        transition: all 0.2s ease;
    }

    .audit-filter-card .btn-filter:hover {
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(13, 110, 253, 0.45);
    }

    .audit-filter-card .btn-clear {
        min-width: 88px;
        padding: 0 18px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: var(--panel-soft);
        color: #cbd5e1;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .audit-filter-card .btn-clear:hover {
        background: #1c2c47;
        border-color: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    @media (max-width: 1180px) {
        .audit-filter-row {
            grid-template-columns: 1fr 1fr;
        }

        .audit-filter-search {
            grid-column: 1 / -1;
        }

        .audit-filter-actions {
            grid-column: 1 / -1;
            justify-content: flex-end;
        }
    }

    @media (max-width: 650px) {
        .audit-filter-row {
            grid-template-columns: 1fr;
        }

        .audit-filter-search,
        .audit-filter-actions {
            grid-column: auto;
        }

        .audit-filter-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
        }

        .audit-filter-card .btn-filter,
        .audit-filter-card .btn-clear {
            width: 100%;
            min-width: 0;
        }
    }


    /* ---------------------------------------------------------
       LOGS CARD
    --------------------------------------------------------- */
    .audit-card {
        background: linear-gradient(180deg, var(--panel) 0%, #0d1626 100%);
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid var(--line);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.22);
    }

    .audit-card-header {
        background: #16233a;
        color: #ffffff;
        padding: 18px 22px;
        font-size: 15.5px;
        font-weight: 800;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
    }

    .audit-card-header i {
        color: #4dabf7;
    }


    /* ---------------------------------------------------------
       TABLE
    --------------------------------------------------------- */
    .audit-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .audit-table thead th {
        background: #16233a;
        color: #9fb3ca;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 14px 18px;
        text-align: left;
        border: 0;
        border-bottom: 1px solid var(--line);
    }

    .audit-table tbody td {
        padding: 16px 18px;
        color: #e2e8f0;
        font-size: 13.5px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        vertical-align: middle;
    }

    .audit-table tbody tr:hover td {
        background: rgba(77, 171, 247, 0.05);
    }

    .audit-table tbody tr:last-child td {
        border-bottom: none;
    }

    .audit-date {
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .audit-date-icon {
        width: 34px;
        height: 34px;
        min-width: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(77, 171, 247, 0.1);
        border: 1px solid rgba(77, 171, 247, 0.2);
        color: #4dabf7;
        font-size: 14px;
    }

    .audit-date-day {
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        line-height: 1.2;
    }

    .audit-date-month-year {
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .audit-user {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #f1f5f9;
        font-weight: 600;
    }

    .audit-user i {
        color: #64748b;
        font-size: 15px;
    }

    .audit-role-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border: 1px solid transparent;
    }

    .audit-role-admin {
        background: rgba(77, 171, 247, 0.14);
        color: #4dabf7;
        border-color: rgba(77, 171, 247, 0.3);
    }

    .audit-role-employee {
        background: rgba(34, 197, 94, 0.14);
        color: #4ade80;
        border-color: rgba(74, 222, 128, 0.3);
    }

    .audit-role-system {
        background: rgba(148, 163, 184, 0.14);
        color: #cbd5e1;
        border-color: rgba(148, 163, 184, 0.28);
    }

    .audit-activity {
        color: #d6e1f0;
        line-height: 1.5;
    }

    .audit-empty {
        padding: 60px 20px !important;
        text-align: center;
        color: #64748b !important;
    }

    .audit-empty-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(77, 171, 247, 0.08);
        border: 1px solid rgba(77, 171, 247, 0.18);
        margin: 0 auto 14px;
    }

    .audit-empty-icon i {
        font-size: 28px;
        color: #4dabf7;
    }

    .audit-empty h6 {
        color: #cbd5e1;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .audit-empty p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .audit-table-wrapper {
        overflow-x: auto;
    }


    /* ---------------------------------------------------------
       PAGINATION
    --------------------------------------------------------- */
    .audit-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 18px 22px;
        background: var(--panel);
        border-top: 1px solid var(--line);
        color: #94a7c4;
        border-radius: 0 0 18px 18px;
    }

    .audit-pagination-summary {
        color: #94a7c4;
        font-size: 12.5px;
        white-space: nowrap;
    }

    .audit-pagination-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        min-width: 0;
    }

    .audit-pagination-result-text {
        color: #94a7c4;
        font-size: 12.5px;
        white-space: nowrap;
    }

    .audit-pagination nav {
        flex-shrink: 0;
    }

    .audit-pagination nav .pagination {
        display: flex;
        align-items: center;
        gap: 4px;
        margin: 0;
        flex-wrap: nowrap;
    }

    .audit-pagination .page-link {
        min-width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border: 1px solid var(--line);
        background: var(--panel-soft);
        color: #9fb3ca;
        font-size: 13px;
        font-weight: 500;
        border-radius: 8px !important;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .audit-pagination .page-link:hover {
        background: #1c2c47;
        border-color: rgba(77, 171, 247, 0.35);
        color: #ffffff;
    }

    .audit-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #4dabf7, #0d6efd);
        border-color: #0d6efd;
        color: #ffffff;
    }

    .audit-pagination .page-item.disabled .page-link {
        background: #0d1626;
        border-color: var(--line);
        color: #475569;
    }

    .audit-pagination .page-item.disabled .page-link.ellipsis {
        background: transparent;
        border-color: transparent;
        color: #64748b;
        cursor: default;
    }


    @media (max-width: 900px) {

        .audit-page {
            padding: 18px 15px 30px;
        }

        .audit-title {
            font-size: 21px;
        }

        .audit-table {
            min-width: 760px;
        }

        .audit-pagination {
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .audit-pagination-summary,
        .audit-pagination-right {
            width: 100%;
            justify-content: center;
            text-align: center;
        }

        .audit-pagination-right {
            flex-wrap: wrap;
        }

    }

</style>

<div class="audit-page">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    <div class="audit-header">

        <div class="audit-header-icon">
            <i class="bi bi-shield-lock-fill"></i>
        </div>

        <div>

            <h1 class="audit-title">Audit Logs</h1>

            <p class="audit-subtitle">
                Monitor and review system activities, user actions, and security-related events.
            </p>

        </div>

    </div>


    {{-- =========================================================
         SUCCESS / ERROR MESSAGES
    ========================================================== --}}

    @if(session('success'))

        <div class="cs-alert cs-alert-success">

            <i class="bi bi-check-circle-fill"></i>

            {{ session('success') }}

        </div>

    @endif


    @if(session('error'))

        <div class="cs-alert cs-alert-danger">

            <i class="bi bi-exclamation-triangle-fill"></i>

            {{ session('error') }}

        </div>

    @endif


    {{-- =========================================================
         FILTERS
    ========================================================== --}}

    <form method="GET" action="{{ route('admin.audit.logs') }}" class="audit-filter-card">

        <div class="audit-filter-label">
            <i class="bi bi-funnel-fill"></i>
            Audit Log Filters
        </div>

        <div class="audit-filter-row">

            <div class="audit-filter-field audit-filter-search">
                <i class="bi bi-search field-icon"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Search user or activity...">
            </div>


            <div class="audit-filter-field">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>
                    <option value="employee" {{ request('role') === 'employee' ? 'selected' : '' }}>
                        Employee
                    </option>
                </select>
            </div>


            <div class="audit-filter-field">
                <input
                    type="date"
                    name="date"
                    value="{{ request('date') }}"
                    class="form-control"
                    style="padding-left: 15px;">
            </div>


            <div class="audit-filter-actions">

                <button type="submit" class="btn btn-filter">
                    <i class="bi bi-search me-1"></i>
                    Filter
                </button>

                <a
                    href="{{ route('admin.audit.logs') }}"
                    class="btn btn-clear"
                >
                    <i class="bi bi-x-lg me-1"></i>
                    Clear
                </a>

            </div>

        </div>

    </form>


    {{-- =========================================================
         LOGS TABLE
    ========================================================== --}}

    <div class="audit-card">

        <div class="audit-card-header">

            <i class="bi bi-journal-text me-2"></i>

            System Activity Logs

        </div>


        <div class="audit-table-wrapper">

            <table class="audit-table">

                <thead>

                    <tr>

                        <th>Date</th>

                        <th>User</th>

                        <th>Role</th>

                        <th>Activity</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($logs as $log)

                        <tr>

                            <td>

                                <div class="audit-date">

                                    <div class="audit-date-icon">
                                        <i class="bi bi-calendar3"></i>
                                    </div>

                                    <div>

                                        <div class="audit-date-day">
                                            {{ optional($log->created_at)->format('d') }}
                                        </div>

                                        <div class="audit-date-month-year">
                                            {{ optional($log->created_at)->format('M') }} {{ optional($log->created_at)->format('Y') }}
                                        </div>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <div class="audit-user">
                                    <i class="bi bi-person-circle"></i>
                                    {{ optional($log->user)->name ?? 'System' }}
                                </div>

                            </td>


                            <td>

                                @php
                                    $auditRole = strtolower(optional($log->user)->role ?? 'System');
                                @endphp

                                <span class="audit-role-badge
                                    @if($auditRole === 'admin') audit-role-admin
                                    @elseif($auditRole === 'employee') audit-role-employee
                                    @else audit-role-system
                                    @endif
                                ">
                                    {{ ucfirst(optional($log->user)->role ?? 'System') }}
                                </span>

                            </td>


                            <td>

                                <span class="audit-activity">
                                    {{ $log->description ?: ($log->action ?: '-') }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="audit-empty">

                                <div class="audit-empty-icon">
                                    <i class="bi bi-journal-x"></i>
                                </div>

                                <h6>No Audit Logs Found</h6>

                                <p>There is no matching activity recorded for the selected filters.</p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        @if($logs->hasPages())

            <div class="audit-pagination">



                <div class="audit-pagination-summary">

                    Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} audit logs

                </div>



                <div class="audit-pagination-right">

                    <span class="audit-pagination-result-text">

                        Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} results

                    </span>



                    <nav aria-label="Audit log pagination">

                        <ul class="pagination mb-0">

                            <li class="page-item {{ $logs->onFirstPage() ? 'disabled' : '' }}">

                                @if($logs->onFirstPage())

                                    <span class="page-link">&lsaquo;</span>

                                @else

                                    <a class="page-link" href="{{ $logs->previousPageUrl() }}">&lsaquo;</a>

                                @endif

                            </li>



                            {{-- First page --}}

                            <li class="page-item {{ $logs->currentPage() == 1 ? 'active' : '' }}">

                                <a class="page-link" href="{{ $logs->url(1) }}">1</a>

                            </li>



                            @if($logs->lastPage() > 1)

                                @if($logs->currentPage() > 3)

                                    <li class="page-item disabled">

                                        <span class="page-link ellipsis">...</span>

                                    </li>

                                @endif



                                @php

                                    $startPage = max(2, $logs->currentPage() - 1);

                                    $endPage = min($logs->lastPage() - 1, $logs->currentPage() + 1);

                                @endphp



                                @for($page = $startPage; $page <= $endPage; $page++)

                                    <li class="page-item {{ $logs->currentPage() == $page ? 'active' : '' }}">

                                        <a class="page-link" href="{{ $logs->url($page) }}">{{ $page }}</a>

                                    </li>

                                @endfor



                                @if($logs->currentPage() < $logs->lastPage() - 2)

                                    <li class="page-item disabled">

                                        <span class="page-link ellipsis">...</span>

                                    </li>

                                @endif



                                <li class="page-item {{ $logs->currentPage() == $logs->lastPage() ? 'active' : '' }}">

                                    <a class="page-link" href="{{ $logs->url($logs->lastPage()) }}">{{ $logs->lastPage() }}</a>

                                </li>

                            @endif



                            <li class="page-item {{ $logs->currentPage() == $logs->lastPage() ? 'disabled' : '' }}">

                                @if($logs->currentPage() == $logs->lastPage())

                                    <span class="page-link">&rsaquo;</span>

                                @else

                                    <a class="page-link" href="{{ $logs->nextPageUrl() }}">&rsaquo;</a>

                                @endif

                            </li>

                        </ul>

                    </nav>

                </div>



            </div>

        @endif



    </div>



</div>



@endsection
