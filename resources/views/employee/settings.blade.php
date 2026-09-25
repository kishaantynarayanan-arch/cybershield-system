@extends('layouts.employee')

@section('content')

<style>
    .settings-page {
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        padding-bottom: 40px;
    }

    .settings-header {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:26px;
    }

    .settings-heading {
        display:flex;
        align-items:center;
        gap:14px;
    }

    .settings-heading-icon {
        width:58px;
        height:58px;
        display:grid;
        place-items:center;
        border-radius:16px;
        background:linear-gradient(135deg,#2563eb,#3b82f6);
        color:#fff;
        font-size:26px;
        box-shadow:0 10px 24px rgba(37,99,235,.28);
    }

    .settings-title {
        color:#fff;
        font-size:34px;
        font-weight:800;
        margin:0;
        line-height:1.1;
    }

    .settings-subtitle {
        color:#8fa5c1;
        font-size:13px;
        margin-top:6px;
    }

    .settings-status {
        display:inline-flex;
        align-items:center;
        gap:7px;
        padding:8px 12px;
        border-radius:999px;
        background:rgba(34,197,94,.12);
        border:1px solid rgba(34,197,94,.25);
        color:#86efac;
        font-size:12px;
        font-weight:700;
    }

    .settings-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:20px;
    }

    .settings-card {
        background:#111827;
        border:1px solid rgba(148,163,184,.10);
        border-radius:18px;
        overflow:hidden;
        box-shadow:0 12px 30px rgba(0,0,0,.18);
    }

    .settings-card-header {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        padding:18px 20px;
        border-bottom:1px solid rgba(148,163,184,.10);
    }

    .settings-card-title-wrap {
        display:flex;
        align-items:center;
        gap:12px;
    }

    .settings-card-icon {
        width:40px;
        height:40px;
        display:grid;
        place-items:center;
        border-radius:12px;
        background:rgba(59,130,246,.12);
        color:#60a5fa;
        font-size:18px;
    }

    .settings-card-title {
        color:#f8fafc;
        font-size:16px;
        font-weight:700;
        margin:0;
    }

    .settings-card-description {
        color:#71829d;
        font-size:11px;
        margin-top:3px;
    }

    .settings-card-body {
        padding:20px;
    }

    .settings-row {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:18px;
        padding:14px 0;
        border-bottom:1px solid rgba(148,163,184,.10);
    }

    .settings-row:first-child { padding-top:0; }
    .settings-row:last-child { border-bottom:0; padding-bottom:0; }

    .settings-label {
        color:#8fa5c1;
        font-size:12px;
    }

    .settings-value {
        color:#f8fafc;
        font-size:13px;
        font-weight:700;
        text-align:right;
        word-break:break-word;
    }

    .status-pill {
        display:inline-flex;
        align-items:center;
        gap:6px;
        border-radius:999px;
        padding:6px 10px;
        font-size:11px;
        font-weight:700;
    }

    .pill-success {
        background:rgba(34,197,94,.12);
        color:#86efac;
        border:1px solid rgba(34,197,94,.22);
    }

    .pill-warning {
        background:rgba(245,158,11,.12);
        color:#fcd34d;
        border:1px solid rgba(245,158,11,.22);
    }

    .pill-blue {
        background:rgba(59,130,246,.12);
        color:#93c5fd;
        border:1px solid rgba(59,130,246,.22);
    }

    .settings-action {
        margin-top:18px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        width:100%;
        padding:11px 14px;
        border-radius:10px;
        font-size:13px;
        font-weight:700;
        text-decoration:none;
        transition:.18s ease;
    }

    .action-primary {
        background:#2563eb;
        color:#fff;
        border:1px solid #2563eb;
    }

    .action-primary:hover {
        background:#1d4ed8;
        color:#fff;
    }

    .action-outline {
        background:rgba(255,255,255,.02);
        color:#dbeafe;
        border:1px solid rgba(148,163,184,.24);
    }

    .action-outline:hover {
        background:rgba(59,130,246,.12);
        color:#fff;
        border-color:rgba(59,130,246,.35);
    }

    .storage-head {
        display:flex;
        align-items:end;
        justify-content:space-between;
        gap:12px;
        margin-bottom:10px;
    }

    .storage-used {
        color:#f8fafc;
        font-size:24px;
        font-weight:800;
        line-height:1;
    }

    .storage-limit {
        color:#7f93ad;
        font-size:11px;
        margin-top:5px;
    }

    .storage-percent {
        color:#60a5fa;
        font-size:14px;
        font-weight:800;
    }

    .storage-track {
        height:9px;
        border-radius:999px;
        overflow:hidden;
        background:#1e293b;
        margin-bottom:18px;
    }

    .storage-fill {
        height:100%;
        border-radius:inherit;
        background:linear-gradient(90deg,#2563eb,#06b6d4);
    }

    .metric-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:12px;
        margin-top:6px;
    }

    .metric-box {
        background:#0f172a;
        border:1px solid rgba(148,163,184,.10);
        border-radius:12px;
        padding:14px;
    }

    .metric-label {
        color:#71829d;
        font-size:10px;
        text-transform:uppercase;
        letter-spacing:.05em;
    }

    .metric-value {
        color:#f8fafc;
        font-size:18px;
        font-weight:800;
        margin-top:6px;
    }

    .notice-panel {
        display:flex;
        align-items:flex-start;
        gap:12px;
        padding:14px;
        border-radius:12px;
        background:rgba(59,130,246,.08);
        border:1px solid rgba(59,130,246,.16);
        color:#b9c9dc;
        font-size:12px;
        line-height:1.55;
        margin-top:16px;
    }

    .notice-panel i {
        color:#60a5fa;
        margin-top:1px;
    }

    @media(max-width:992px) {
        .settings-grid { grid-template-columns:1fr; }
    }

    @media(max-width:576px) {
        .settings-title { font-size:28px; }

        .settings-row {
            align-items:flex-start;
            flex-direction:column;
            gap:6px;
        }

        .settings-value { text-align:left; }
    }
</style>

<div class="container-fluid settings-page">

    <div class="settings-header">
        <div class="settings-heading">
            <div class="settings-heading-icon">
                <i class="bi bi-gear-fill"></i>
            </div>

            <div>
                <h1 class="settings-title">Settings</h1>
                <div class="settings-subtitle">
                    Manage your account, security information, notifications and storage.
                </div>
            </div>
        </div>

        <div class="settings-status">
            <i class="bi bi-shield-check"></i>
            {{ ucfirst((string) $accountStatus) }} Account
        </div>
    </div>

    <div class="settings-grid">

        <section class="settings-card">
            <div class="settings-card-header">
                <div class="settings-card-title-wrap">
                    <div class="settings-card-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    <div>
                        <h2 class="settings-card-title">Account Information</h2>
                        <div class="settings-card-description">
                            Your current CyberShield employee account details.
                        </div>
                    </div>
                </div>
            </div>

            <div class="settings-card-body">
                <div class="settings-row">
                    <span class="settings-label">Full Name</span>
                    <span class="settings-value">{{ $employee->name }}</span>
                </div>

                <div class="settings-row">
                    <span class="settings-label">Email Address</span>
                    <span class="settings-value">{{ $employee->email }}</span>
                </div>

                <div class="settings-row">
                    <span class="settings-label">Role</span>
                    <span class="status-pill pill-blue">
                        <i class="bi bi-person-badge"></i>
                        {{ ucfirst((string) $employee->role) }}
                    </span>
                </div>

                <div class="settings-row">
                    <span class="settings-label">Account Status</span>
                    <span class="status-pill {{ strtolower((string) $accountStatus) === 'blocked' ? 'pill-warning' : 'pill-success' }}">
                        <i class="bi bi-circle-fill" style="font-size:6px;"></i>
                        {{ ucfirst((string) $accountStatus) }}
                    </span>
                </div>

                <a href="{{ route('employee.profile') }}" class="settings-action action-primary">
                    <i class="bi bi-pencil-square"></i>
                    Edit Profile
                </a>
            </div>
        </section>

        <section class="settings-card">
            <div class="settings-card-header">
                <div class="settings-card-title-wrap">
                    <div class="settings-card-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div>
                        <h2 class="settings-card-title">Security</h2>
                        <div class="settings-card-description">
                            Account verification and file-protection status.
                        </div>
                    </div>
                </div>
            </div>

            <div class="settings-card-body">
                <div class="settings-row">
                    <span class="settings-label">OTP Verification</span>

                    @if($otpVerified)
                        <span class="status-pill pill-success">
                            <i class="bi bi-check-circle-fill"></i>
                            Verified
                        </span>
                    @else
                        <span class="status-pill pill-warning">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            Not Verified
                        </span>
                    @endif
                </div>

                <div class="settings-row">
                    <span class="settings-label">Password</span>
                    <span class="settings-value">••••••••</span>
                </div>

                <div class="settings-row">
                    <span class="settings-label">Encrypted Files</span>
                    <span class="settings-value">
                        {{ $encryptedFiles }} / {{ $totalFiles }}
                    </span>
                </div>

                <div class="settings-row">
                    <span class="settings-label">File Protection</span>

                    @if($encryptedFiles > 0)
                        <span class="status-pill pill-success">
                            <i class="bi bi-lock-fill"></i>
                            AES Protected
                        </span>
                    @else
                        <span class="status-pill pill-blue">
                            <i class="bi bi-shield"></i>
                            No Encrypted Files
                        </span>
                    @endif
                </div>

                <a href="{{ route('employee.password.change') }}" class="settings-action action-outline">
                    <i class="bi bi-key"></i>
                    Change Password
                </a>
            </div>
        </section>

        <section class="settings-card">
            <div class="settings-card-header">
                <div class="settings-card-title-wrap">
                    <div class="settings-card-icon">
                        <i class="bi bi-bell"></i>
                    </div>
                    <div>
                        <h2 class="settings-card-title">Notification Center</h2>
                        <div class="settings-card-description">
                            Real notification information for your account.
                        </div>
                    </div>
                </div>
            </div>

            <div class="settings-card-body">
                <div class="metric-grid">
                    <div class="metric-box">
                        <div class="metric-label">Unread</div>
                        <div class="metric-value">{{ $unreadNotifications }}</div>
                    </div>

                    <div class="metric-box">
                        <div class="metric-label">Total</div>
                        <div class="metric-value">{{ $totalNotifications }}</div>
                    </div>
                </div>

                <div class="notice-panel">
                    <i class="bi bi-info-circle-fill"></i>
                    <div>
                        Notification values are read from your actual CyberShield notification records.
                    </div>
                </div>
            </div>
        </section>

        <section class="settings-card">
            <div class="settings-card-header">
                <div class="settings-card-title-wrap">
                    <div class="settings-card-icon">
                        <i class="bi bi-device-ssd"></i>
                    </div>
                    <div>
                        <h2 class="settings-card-title">Storage</h2>
                        <div class="settings-card-description">
                            Calculated from files currently stored in your account.
                        </div>
                    </div>
                </div>
            </div>

            <div class="settings-card-body">
                <div class="storage-head">
                    <div>
                        <div class="storage-used">
                            {{ number_format($usedStorage / 1024 / 1024, 2) }} MB
                        </div>
                        <div class="storage-limit">
                            of {{ number_format($storageLimitMb) }} MB configured limit
                        </div>
                    </div>

                    <div class="storage-percent">
                        {{ $storagePercentage }}%
                    </div>
                </div>

                <div class="storage-track">
                    <div class="storage-fill" style="width: {{ min($storagePercentage, 100) }}%;"></div>
                </div>

                <div class="settings-row">
                    <span class="settings-label">
                        <i class="bi bi-hdd me-2"></i>
                        Used Space
                    </span>
                    <span class="settings-value">
                        {{ number_format($usedStorage / 1024 / 1024, 2) }} MB
                    </span>
                </div>

                <div class="settings-row">
                    <span class="settings-label">
                        <i class="bi bi-folder2-open me-2"></i>
                        Available Space
                    </span>
                    <span class="settings-value">
                        {{ number_format($remainingStorage / 1024 / 1024, 2) }} MB
                    </span>
                </div>

                <div class="settings-row">
                    <span class="settings-label">
                        <i class="bi bi-database me-2"></i>
                        Storage Limit
                    </span>
                    <span class="settings-value">
                        {{ number_format($storageLimitMb) }} MB
                    </span>
                </div>
            </div>
        </section>

    </div>
</div>

@endsection
