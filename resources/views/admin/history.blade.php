@extends('layouts.admin')

@section('content')

<style>
    .history-wrap {
        padding: 28px 28px 36px;
    }

    .history-header {
        margin-bottom: 24px;
    }

    .history-title {
        color: #ffffff;
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .history-title i {
        color: #60a5fa;
    }

    .history-subtitle {
        color: #b8c7e0;
        margin: 0;
        font-size: 1rem;
    }

    .history-summary-card,
    .history-table-card {
        background: linear-gradient(180deg, #0f1e36 0%, #0b1730 100%);
        border: 1px solid #243b63;
        border-radius: 18px;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.22);
    }

    .history-summary-card {
        padding: 24px;
        height: 100%;
    }

    .summary-top {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 18px;
    }

    .summary-icon {
        width: 62px;
        height: 62px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }

    .summary-icon.blue {
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
    }

    .summary-icon.red {
        background: rgba(239, 68, 68, 0.15);
        color: #f87171;
    }

    .summary-title {
        color: #ffffff;
        font-size: 1.35rem;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .summary-subtitle {
        color: #9eb2cf;
        margin: 0;
    }

    .summary-count {
        color: #ffffff;
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 6px;
    }

    .summary-label {
        color: #8ea4c4;
        font-size: 0.92rem;
    }

    .retention-box {
        margin-top: 16px;
        margin-bottom: 16px;
        background: rgba(59, 130, 246, 0.12);
        border: 1px solid rgba(59, 130, 246, 0.24);
        color: #d8e9ff;
        border-radius: 14px;
        padding: 14px 16px;
        line-height: 1.55;
    }

    .history-btn {
        border-radius: 12px;
        font-weight: 700;
        padding: 11px 18px;
        border: none;
    }

    .history-table-card {
        padding: 22px;
        margin-top: 24px;
    }

    .history-section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .history-section-title {
        color: #ffffff;
        font-size: 1.3rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .history-section-title i {
        color: #60a5fa;
        margin-right: 8px;
    }

    .history-section-subtitle {
        color: #9eb2cf;
        margin: 0;
    }

    .history-back-btn {
        border: 1px solid #31517e;
        color: #d8e9ff;
        background: transparent;
        border-radius: 12px;
        padding: 10px 16px;
        font-weight: 700;
    }

    .history-back-btn:hover {
        background: rgba(59, 130, 246, 0.1);
        color: #ffffff;
    }

    .history-table-wrap {
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        color: #e5eefc;
    }

    .history-table thead th {
        background: #0b1730;
        color: #9fb4d3;
        text-transform: uppercase;
        font-size: 0.86rem;
        letter-spacing: 0.04em;
        font-weight: 700;
        padding: 16px 14px;
        border-bottom: 1px solid #243b63;
    }

    .history-table tbody td {
        padding: 16px 14px;
        border-bottom: 1px solid rgba(36, 59, 99, 0.75);
        background: rgba(11, 23, 48, 0.45);
        vertical-align: middle;
    }

    .history-table tbody tr:hover td {
        background: rgba(20, 38, 74, 0.7);
    }

    .history-item {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .history-item-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(59, 130, 246, 0.14);
        color: #60a5fa;
    }

    .history-item-title {
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 2px;
        line-height: 1.35;
    }

    .history-item-meta {
        color: #8ea4c4;
        font-size: 0.88rem;
    }

    .days-badge,
    .type-badge,
    .class-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 0.82rem;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .days-danger, .class-confidential {
        background: rgba(239, 68, 68, 0.14);
        color: #fca5a5;
        border-color: rgba(239, 68, 68, 0.24);
    }

    .days-warning, .class-internal {
        background: rgba(245, 158, 11, 0.14);
        color: #fcd34d;
        border-color: rgba(245, 158, 11, 0.24);
    }

    .days-success, .class-public {
        background: rgba(34, 197, 94, 0.14);
        color: #86efac;
        border-color: rgba(34, 197, 94, 0.24);
    }

    .type-badge, .class-default {
        background: rgba(148, 163, 184, 0.14);
        color: #d4dbe8;
        border-color: rgba(148, 163, 184, 0.22);
    }

    .expiry-note {
        color: #8ea4c4;
        font-size: 0.85rem;
        margin-top: 6px;
    }

    .empty-history {
        text-align: center;
        padding: 52px 20px;
        color: #b8c7e0;
    }

    .empty-history i {
        font-size: 3rem;
        color: #60a5fa;
        margin-bottom: 12px;
        display: inline-block;
    }

    @media (max-width: 768px) {
        .history-wrap {
            padding: 20px 14px 28px;
        }

        .history-title {
            font-size: 1.8rem;
        }
    }
</style>

<div class="container-fluid history-wrap">

    <div class="history-header">
        <h1 class="history-title">
            <i class="bi bi-clock-history"></i>
            History
        </h1>
        <p class="history-subtitle">
            Manage deleted employee accounts and administrator files with a consistent system theme.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="history-summary-card">
                <div class="summary-top">
                    <div class="summary-icon blue">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="summary-title">Deleted Employees</div>
                        <p class="summary-subtitle">Deleted employee accounts</p>
                    </div>
                </div>

                <div class="summary-count">{{ $employeeCount }}</div>
                <div class="summary-label">Deleted account(s)</div>

                <div class="retention-box">
                    <i class="bi bi-info-circle me-2"></i>
                    Restorable for 30 days. Permanently deleted automatically when the retention period expires.
                </div>

                <button type="button"
                        class="btn btn-primary history-btn w-100"
                        onclick="showHistorySection('employees')">
                    <i class="bi bi-arrow-right-circle me-2"></i>
                    View Deleted Employees
                </button>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="history-summary-card">
                <div class="summary-top">
                    <div class="summary-icon red">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>
                    <div>
                        <div class="summary-title">Deleted Admin Files</div>
                        <p class="summary-subtitle">Deleted administrator files</p>
                    </div>
                </div>

                <div class="summary-count">{{ $fileCount }}</div>
                <div class="summary-label">Deleted file(s)</div>

                <div class="retention-box">
                    <i class="bi bi-info-circle me-2"></i>
                    Restorable for 30 days. Permanently deleted automatically when the retention period expires.
                </div>

                <button type="button"
                        class="btn btn-danger history-btn w-100"
                        onclick="showHistorySection('files')">
                    <i class="bi bi-arrow-right-circle me-2"></i>
                    View Deleted Admin Files
                </button>
            </div>
        </div>
    </div>

    <div id="employeeHistory" class="history-section" style="display:none;">
        <div class="history-table-card">
            <div class="history-section-header">
                <div>
                    <h4 class="history-section-title">
                        <i class="bi bi-people-fill"></i>
                        Deleted Employees
                    </h4>
                    <p class="history-section-subtitle">
                        Deleted employee accounts can be restored within 30 days.
                    </p>
                </div>

                <button type="button"
                        class="history-back-btn"
                        onclick="hideHistorySections()">
                    <i class="bi bi-arrow-left me-2"></i>
                    Back
                </button>
            </div>

            <div class="history-table-wrap">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Email</th>
                            <th>Deleted Date</th>
                            <th>Days Remaining</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($employees as $employee)
                        @php
                            $deletedDate = \Carbon\Carbon::parse($employee->deleted_at);
                            $expiryDate = $deletedDate->copy()->addDays(30);
                            $secondsRemaining = now()->diffInSeconds($expiryDate, false);
                            $daysRemaining = max(1, (int) ceil(max(0, $secondsRemaining) / 86400));

                            $daysClass = $daysRemaining <= 5 ? 'days-danger' : ($daysRemaining <= 10 ? 'days-warning' : 'days-success');
                        @endphp

                        <tr>
                            <td>
                                <div class="history-item">
                                    <div class="history-item-icon">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div>
                                        <div class="history-item-title">{{ $employee->name }}</div>
                                        <div class="history-item-meta">Employee ID: #{{ $employee->id }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $employee->email }}</td>

                            <td>{{ $deletedDate->format('d M Y') }}</td>

                            <td>
                                <span class="days-badge {{ $daysClass }}">
                                    {{ floor($daysRemaining) }} days
                                </span>
                                <div class="expiry-note">
                                    Expires: {{ $expiryDate->format('d M Y, h:i A') }}
                                </div>
                            </td>

                            <td>
                                <div class="d-flex gap-2 flex-wrap">
                                    <form action="{{ route('admin.history.employee.restore', $employee->id) }}"
                                          method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-success btn-sm"
                                                onclick="return confirm('Are you sure you want to restore this employee account?')">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                                            Restore
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.history.employee.force-delete', $employee->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('WARNING: This will permanently delete the employee account. This action cannot be undone. Continue?')">
                                            <i class="bi bi-trash3 me-1"></i>
                                            Delete Permanently
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-history">
                                    <i class="bi bi-inbox"></i>
                                    <h5 class="text-white fw-bold">No Deleted Employees</h5>
                                    <p class="mb-0">There are currently no deleted employee accounts.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="fileHistory" class="history-section" style="display:none;">
        <div class="history-table-card">
            <div class="history-section-header">
                <div>
                    <h4 class="history-section-title">
                        <i class="bi bi-file-earmark-text-fill"></i>
                        Deleted Admin Files
                    </h4>
                    <p class="history-section-subtitle">
                        Deleted administrator files can be restored within 30 days.
                    </p>
                </div>

                <button type="button"
                        class="history-back-btn"
                        onclick="hideHistorySections()">
                    <i class="bi bi-arrow-left me-2"></i>
                    Back
                </button>
            </div>

            <div class="history-table-wrap">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>File</th>
                            <th>Type</th>
                            <th>Classification</th>
                            <th>Deleted Date</th>
                            <th>Days Remaining</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($files as $file)
                        @php
                            $deletedDate = \Carbon\Carbon::parse($file->deleted_at);
                            $expiryDate = $deletedDate->copy()->addDays(30);
                            $secondsRemaining = now()->diffInSeconds($expiryDate, false);
                            $daysRemaining = max(1, (int) ceil(max(0, $secondsRemaining) / 86400));
                            $daysClass = $daysRemaining <= 5 ? 'days-danger' : ($daysRemaining <= 10 ? 'days-warning' : 'days-success');

                            $classification = strtolower($file->classification ?? 'unknown');
                            $classBadge =
                                $classification === 'public' ? 'class-public' :
                                ($classification === 'internal' ? 'class-internal' :
                                ($classification === 'confidential' ? 'class-confidential' : 'class-default'));
                        @endphp

                        <tr>
                            <td>
                                <div class="history-item">
                                    <div class="history-item-icon">
                                        <i class="bi bi-file-earmark-fill"></i>
                                    </div>
                                    <div>
                                        <div class="history-item-title">{{ $file->file_name }}</div>
                                        <div class="history-item-meta">Admin File</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="type-badge">
                                    {{ strtoupper($file->file_type) }}
                                </span>
                            </td>

                            <td>
                                <span class="class-badge {{ $classBadge }}">
                                    {{ ucfirst($classification) }}
                                </span>
                                <div class="expiry-note">
                                    Expires: {{ $expiryDate->format('d M Y, h:i A') }}
                                </div>
                            </td>

                            <td>{{ $deletedDate->format('d M Y') }}</td>

                            <td>
                                <span class="days-badge {{ $daysClass }}">
                                    {{ floor($daysRemaining) }} days
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-2 flex-wrap">
                                    <form action="{{ route('admin.history.file.restore', $file->id) }}"
                                          method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-success btn-sm"
                                                onclick="return confirm('Are you sure you want to restore this file?')">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                                            Restore
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.history.file.force-delete', $file->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('WARNING: This will permanently delete the file and its stored data. This action cannot be undone. Continue?')">
                                            <i class="bi bi-trash3 me-1"></i>
                                            Delete Permanently
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-history">
                                    <i class="bi bi-folder-x"></i>
                                    <h5 class="text-white fw-bold">No Deleted Admin Files</h5>
                                    <p class="mb-0">There are currently no deleted administrator files.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    function showHistorySection(section) {
        document.getElementById('employeeHistory').style.display = 'none';
        document.getElementById('fileHistory').style.display = 'none';

        if (section === 'employees') {
            document.getElementById('employeeHistory').style.display = 'block';
        }

        if (section === 'files') {
            document.getElementById('fileHistory').style.display = 'block';
        }

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    function hideHistorySections() {
        document.getElementById('employeeHistory').style.display = 'none';
        document.getElementById('fileHistory').style.display = 'none';

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>

@endsection