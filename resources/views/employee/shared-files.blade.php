@extends('layouts.employee')

@section('content')

<style>
    .shared-files-page {
        padding: 0 0 40px;
    }

    .shared-files-heading {
        margin-bottom: 26px;
    }

    .shared-files-title {
        color: #ffffff;
        font-size: 42px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .shared-files-description {
        color: #8fa6c8;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.45;
        margin: 7px 0 0 57px;
    }

    .shared-card {
        background: #111827;
        border: 1px solid rgba(148, 163, 184, .10);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .20);
    }

    .shared-card-header {
        padding: 22px 24px 18px;
        border-bottom: 1px solid rgba(148, 163, 184, .10);
    }

    .shared-card-title {
        color: #f8fafc;
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    .shared-card-subtitle {
        margin-top: 5px;
        color: #7f93ad;
        font-size: 13px;
    }

    .shared-card-body {
        padding: 24px;
    }

    .shared-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid rgba(148, 163, 184, .10);
        border-radius: 14px;
    }

    .shared-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        color: #dbe5f3;
        background: #0f172a;
    }

    .shared-table thead th {
        background: #1e293b;
        color: #9fb5d1;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        padding: 16px 14px;
        border-bottom: 1px solid rgba(148, 163, 184, .10);
        white-space: nowrap;
    }

    .shared-table tbody td {
        padding: 16px 14px;
        border-bottom: 1px solid rgba(148, 163, 184, .09);
        color: #dbe5f3;
        font-size: 13px;
        vertical-align: middle;
        background: #0f172a;
    }

    .shared-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .shared-table tbody tr:hover td {
        background: #131e31;
    }

    .shared-table tbody tr.shared-highlight td {
        background: rgba(37, 99, 235, .12) !important;
    }

    .shared-file-name {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #f8fafc;
        font-weight: 600;
        min-width: 260px;
    }

    .shared-file-name i {
        color: #3b82f6;
    }

    .shared-person-name {
        color: #f8fafc;
        font-weight: 600;
    }

    .shared-person-email {
        margin-top: 3px;
        color: #7086a5;
        font-size: 11px;
    }

    .pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .classification-public {
        background: rgba(16, 185, 129, .14);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, .24);
    }

    .classification-internal {
        background: rgba(245, 158, 11, .13);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, .24);
    }

    .classification-confidential {
        background: rgba(244, 63, 94, .13);
        color: #fb7185;
        border: 1px solid rgba(244, 63, 94, .24);
    }

    .permission-view {
        background: rgba(37, 99, 235, .16);
        color: #70a8ff;
    }

    .permission-download {
        background: rgba(13, 148, 136, .17);
        color: #45d4c5;
    }

    .status-active {
        background: rgba(34, 197, 94, .14);
        color: #4ade80;
    }

    .status-expired,
    .status-revoked {
        background: rgba(100, 116, 139, .18);
        color: #94a3b8;
    }

    .shared-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 82px;
        padding: 7px 12px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
    }

    .shared-action-view {
        color: #5eead4;
        border: 1px solid rgba(20, 184, 166, .45);
        background: rgba(20, 184, 166, .08);
    }

    .shared-action-download {
        color: #5eead4;
        border: 1px solid rgba(20, 184, 166, .45);
        background: rgba(20, 184, 166, .08);
    }

    .shared-action:hover {
        background: rgba(37, 99, 235, .18);
        color: #ffffff;
        border-color: #3159d9;
    }

    .no-access {
        color: #8294ae;
        font-size: 12px;
    }

    .empty-shared {
        text-align: center;
        padding: 45px 20px !important;
        color: #7f93ad !important;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .shared-files-title {
            font-size: 32px;
        }

        .shared-files-description {
            margin-left: 0;
        }

        .shared-card-body {
            padding: 16px;
        }
    }
</style>

@php
    $shareCollection = $sharedFiles ?? $shares;
@endphp

<div class="container-fluid shared-files-page">

    <div class="shared-files-heading">

        <h1 class="shared-files-title">
            <i class="bi bi-folder-symlink"></i>
            Shared Files
        </h1>

        <p class="shared-files-description">
            View files shared directly with you by other employees and access them based on the granted permission.
        </p>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="shared-card">

        <div class="shared-card-header">
            <h2 class="shared-card-title">
                Files Shared With You
            </h2>

            <div class="shared-card-subtitle">
                Internal and Confidential files directly shared with you by another employee.
            </div>
        </div>

        <div class="shared-card-body">

            <div class="shared-table-wrap">

                <table class="shared-table">
                    <thead>
                        <tr>
                            <th>File</th>
                            <th>Shared By</th>
                            <th>Classification</th>
                            <th>Permission</th>
                            <th>Shared Date</th>
                            <th>Expiry</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($shareCollection as $share)

                        @php
                            $file = $share->file;
                            $classification = strtolower((string) ($file->classification ?? ''));
                            $permission = strtolower((string) ($share->permission ?? ''));
                            $shareStatus = strtolower((string) ($share->status ?? 'active'));

                            $isExpired = false;

                            if ($share->expiry_date) {
                                try {
                                    $isExpired = \Carbon\Carbon::parse($share->expiry_date)->isPast();
                                } catch (\Throwable $e) {
                                    $isExpired = false;
                                }
                            }

                            if ($shareStatus === 'expired') {
                                $isExpired = true;
                            }

                            $isRevoked = $shareStatus === 'revoked';
                            $hasAccess = !$isExpired && !$isRevoked && $shareStatus === 'active';

                            $rowHighlighted =
                                isset($selectedFileId) &&
                                $selectedFileId &&
                                (int) ($file->id ?? 0) === (int) $selectedFileId;
                        @endphp

                        <tr class="{{ $rowHighlighted ? 'shared-highlight' : '' }}">

                            <td>
                                <div class="shared-file-name">
                                    <i class="bi bi-file-earmark-text"></i>
                                    {{ $file->file_name ?? 'Unknown File' }}
                                </div>
                            </td>

                            <td>
                                <div class="shared-person-name">
                                    {{ $share->owner->name ?? $file->user->name ?? 'Unknown Employee' }}
                                </div>
                                <div class="shared-person-email">
                                    {{ $share->owner->email ?? $file->user->email ?? '-' }}
                                </div>
                            </td>

                            <td>
                                @if($classification === 'confidential')
                                    <span class="pill classification-confidential">
                                        <i class="bi bi-shield-lock-fill"></i>
                                        Confidential
                                    </span>
                                @elseif($classification === 'internal')
                                    <span class="pill classification-internal">
                                        <i class="bi bi-shield-lock-fill"></i>
                                        Internal
                                    </span>
                                @elseif($classification === 'public')
                                    <span class="pill classification-public">
                                        <i class="bi bi-globe"></i>
                                        Public
                                    </span>
                                @else
                                    <span class="pill status-expired">
                                        {{ ucfirst($classification ?: 'Unknown') }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($permission === 'download')
                                    <span class="pill permission-download">
                                        <i class="bi bi-download"></i>
                                        Download
                                    </span>
                                @else
                                    <span class="pill permission-view">
                                        <i class="bi bi-eye"></i>
                                        View
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $share->created_at
                                    ? $share->created_at->format('d M Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                @if($share->expiry_date)
                                    {{ \Carbon\Carbon::parse($share->expiry_date)->format('d M Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($isRevoked)
                                    <span class="pill status-revoked">
                                        Revoked
                                    </span>
                                @elseif($isExpired)
                                    <span class="pill status-expired">
                                        Expired
                                    </span>
                                @else
                                    <span class="pill status-active">
                                        Active
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if(!$hasAccess)
                                    <span class="no-access">No access</span>
                                @elseif($permission === 'download')
                                    <a
                                        href="{{ route('employee.shared.download', $share->id) }}"
                                        class="shared-action shared-action-download"
                                    >
                                        <i class="bi bi-download"></i>
                                        Download
                                    </a>
                                @else
                                    <a
                                        href="{{ route('employee.shared.view', $share->id) }}"
                                        class="shared-action shared-action-view"
                                        target="_blank"
                                    >
                                        <i class="bi bi-eye"></i>
                                        View
                                    </a>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-shared">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No files have been shared directly with you yet.
                            </td>
                        </tr>

                    @endforelse
                    </tbody>
                </table>

            </div>

            @if(method_exists($shareCollection, 'hasPages') && $shareCollection->hasPages())
                <div class="pagination-wrapper">
                    {{ $shareCollection->links() }}
                </div>
            @endif

        </div>

    </div>

</div>

@endsection
