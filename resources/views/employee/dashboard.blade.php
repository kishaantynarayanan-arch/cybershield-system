@extends('layouts.employee')

@section('content')

<style>

    /* =========================================================
       EMPLOYEE DASHBOARD — CYBERSHIELD ENTERPRISE THEME
    ========================================================= */

    .employee-dashboard {
        --panel: #111c30;
        --panel-soft: #16233a;
        --line: rgba(255, 255, 255, 0.08);
        --muted: #94a7c4;
        --text: #f8fbff;
        --blue: #4dabf7;
    }


    /* ---------------------------------------------------------
       HEADER
    --------------------------------------------------------- */
    .employee-dashboard .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 22px;
        margin-bottom: 26px;
        flex-wrap: wrap;
    }

    .employee-dashboard .dashboard-title-wrap {
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }

    .employee-dashboard .dashboard-title-icon {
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

    .employee-dashboard .dashboard-title-icon i {
        font-size: 22px;
        color: var(--blue);
    }

    .employee-dashboard .dashboard-title-wrap h1 {
        margin: 0;
        font-size: 1.7rem;
        font-weight: 800;
        color: var(--text);
        display: flex;
        align-items: center;
    }

    .employee-dashboard .dashboard-title-wrap h1 i {
        display: none;
    }

    .employee-dashboard .dashboard-title-wrap p {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: 0.92rem;
    }


    /* Risk status card in header */
    .employee-dashboard .risk-status-card {
        min-width: 260px;
        border-radius: 16px;
        padding: 16px 20px;
        background: linear-gradient(180deg, var(--panel) 0%, #0d1626 100%);
        border: 1px solid var(--line);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.25);
    }

    .employee-dashboard .risk-status-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .employee-dashboard .risk-label {
        color: var(--muted);
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 700;
    }

    .employee-dashboard .risk-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .employee-dashboard .risk-success {
        color: #4ade80;
        background: rgba(34, 197, 94, 0.12);
        border: 1px solid rgba(74, 222, 128, 0.35);
    }

    .employee-dashboard .risk-warning {
        color: #ffca2c;
        background: rgba(255, 193, 7, 0.12);
        border: 1px solid rgba(255, 202, 44, 0.32);
    }

    .employee-dashboard .risk-danger {
        color: #ff6b7a;
        background: rgba(220, 53, 69, 0.13);
        border: 1px solid rgba(255, 107, 122, 0.35);
    }

    .employee-dashboard .risk-score-line {
        margin-top: 11px;
        color: #d9e4f7;
        font-size: 0.86rem;
    }


    /* ---------------------------------------------------------
       BLOCKED ACCOUNT ALERT
    --------------------------------------------------------- */
    .employee-dashboard .cs-alert-danger {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.14), rgba(220, 53, 69, 0.05));
        border: 1px solid rgba(255, 107, 122, 0.35);
        border-left: 4px solid #ef4444;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 24px;
        box-shadow: 0 8px 22px rgba(220, 53, 69, 0.12);
    }

    .employee-dashboard .cs-alert-danger .cs-alert-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 11px;
        background: rgba(220, 53, 69, 0.18);
        border: 1px solid rgba(255, 107, 122, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ff6b7a;
        font-size: 18px;
    }

    .employee-dashboard .cs-alert-danger h5 {
        color: #ffffff;
        font-weight: 800;
        margin: 0 0 6px;
        font-size: 1rem;
    }

    .employee-dashboard .cs-alert-danger p {
        color: #f4c6cb;
        margin: 0 0 4px;
        font-size: 0.88rem;
        line-height: 1.55;
    }

    .employee-dashboard .cs-alert-danger small {
        color: #e0a5ac;
        font-size: 0.78rem;
    }


    /* ---------------------------------------------------------
       STAT CARDS
    --------------------------------------------------------- */
    .employee-dashboard .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .employee-dashboard .stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        padding: 22px;
        min-height: 168px;
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .employee-dashboard .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
    }

    .employee-dashboard .stat-card::after {
        content: "";
        position: absolute;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        right: -34px;
        top: -36px;
        background: rgba(255, 255, 255, 0.09);
    }

    .employee-dashboard .stat-blue { background: linear-gradient(135deg, #3478f6, #1d4ed8); }
    .employee-dashboard .stat-cyan { background: linear-gradient(135deg, #14b8a6, #0d9488); }
    .employee-dashboard .stat-purple { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
    .employee-dashboard .stat-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }

    .employee-dashboard .stat-icon {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.16);
        font-size: 1.45rem;
        margin-bottom: 14px;
        position: relative;
        z-index: 1;
    }

    .employee-dashboard .stat-title {
        font-size: 0.96rem;
        font-weight: 700;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }

    .employee-dashboard .stat-number {
        font-size: 2.35rem;
        line-height: 1;
        font-weight: 800;
        margin: 8px 0 6px;
        position: relative;
        z-index: 1;
    }

    .employee-dashboard .stat-subtitle {
        margin: 0;
        font-size: 0.84rem;
        opacity: 0.88;
        position: relative;
        z-index: 1;
    }


    /* ---------------------------------------------------------
       PANEL (shared base)
    --------------------------------------------------------- */
    .employee-dashboard .panel {
        background: linear-gradient(180deg, var(--panel) 0%, #0d1626 100%);
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.2);
    }

    .employee-dashboard .panel-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: white;
        font-size: 1.02rem;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .employee-dashboard .panel-title i {
        color: var(--blue);
        font-size: 1.05rem;
    }


    /* ---------------------------------------------------------
       STORAGE PANEL
    --------------------------------------------------------- */
    .employee-dashboard .storage-panel {
        margin-top: 4px;
        margin-bottom: 22px;
    }

    .employee-dashboard .storage-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .employee-dashboard .storage-head-desc {
        color: var(--muted);
        font-size: 0.86rem;
        margin-top: 4px;
    }

    .employee-dashboard .storage-percent {
        font-size: 1.5rem;
        color: white;
        font-weight: 800;
    }

    .employee-dashboard .storage-track {
        height: 12px;
        border-radius: 999px;
        background: #1c2c47;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .employee-dashboard .storage-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.4s ease;
    }

    .employee-dashboard .storage-meta {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-top: 18px;
    }

    .employee-dashboard .storage-item {
        padding: 14px;
        background: var(--panel-soft);
        border-radius: 12px;
        border: 1px solid var(--line);
    }

    .employee-dashboard .storage-item small {
        display: block;
        color: var(--muted);
        margin-bottom: 5px;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .employee-dashboard .storage-item strong {
        color: white;
        font-size: 1.02rem;
    }


    /* ---------------------------------------------------------
       CONTENT GRID (My Info + AI Security)
    --------------------------------------------------------- */
    .employee-dashboard .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-top: 4px;
    }


    /* My Information panel */
    .employee-dashboard .profile-avatar-row {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--line);
    }

    .employee-dashboard .profile-avatar {
        width: 54px;
        height: 54px;
        min-width: 54px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(77, 171, 247, 0.22), rgba(13, 110, 253, 0.1));
        border: 1px solid rgba(77, 171, 247, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--blue);
        font-size: 1.3rem;
    }

    .employee-dashboard .profile-avatar-name {
        color: #ffffff;
        font-weight: 700;
        font-size: 1rem;
    }

    .employee-dashboard .profile-avatar-role {
        color: var(--muted);
        font-size: 0.8rem;
        margin-top: 2px;
    }

    .employee-dashboard .info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid var(--line);
    }

    .employee-dashboard .info-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .employee-dashboard .info-key {
        color: var(--muted);
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.88rem;
    }

    .employee-dashboard .info-key i {
        color: #64748b;
        font-size: 0.9rem;
    }

    .employee-dashboard .info-value {
        color: white;
        text-align: right;
        font-weight: 700;
        word-break: break-word;
        font-size: 0.9rem;
    }

    .employee-dashboard .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .employee-dashboard .status-pill.success {
        color: #4ade80;
        background: rgba(34, 197, 94, 0.12);
        border: 1px solid rgba(74, 222, 128, 0.3);
    }

    .employee-dashboard .status-pill.danger {
        color: #ff6b7a;
        background: rgba(220, 53, 69, 0.13);
        border: 1px solid rgba(255, 107, 122, 0.3);
    }


    /* AI Behaviour Security panel */
    .employee-dashboard .ai-risk-box {
        padding: 18px;
        border-radius: 14px;
        margin-bottom: 16px;
        border: 1px solid var(--line);
        background: var(--panel-soft);
    }

    .employee-dashboard .ai-risk-main {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .employee-dashboard .ai-risk-score {
        font-size: 1.75rem;
        font-weight: 800;
        color: white;
    }

    .employee-dashboard .mini-progress {
        height: 9px;
        background: #1c2c47;
        border-radius: 999px;
        overflow: hidden;
        margin-top: 14px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .employee-dashboard .mini-progress > div {
        height: 100%;
        border-radius: 999px;
        transition: width 0.4s ease;
    }


    /* ---------------------------------------------------------
       QUICK ACTIONS
    --------------------------------------------------------- */
    .employee-dashboard .quick-actions {
        margin-top: 22px;
    }

    .employee-dashboard .quick-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .employee-dashboard .quick-btn {
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 14px;
        color: #f7fbff;
        background: var(--panel-soft);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 16px;
        transition: all 0.2s ease;
    }

    .employee-dashboard .quick-btn:hover {
        color: white;
        background: rgba(77, 171, 247, 0.1);
        border-color: rgba(77, 171, 247, 0.4);
        transform: translateY(-3px);
    }

    .employee-dashboard .quick-btn-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 11px;
        background: rgba(77, 171, 247, 0.14);
        border: 1px solid rgba(77, 171, 247, 0.28);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--blue);
        font-size: 1.1rem;
    }

    .employee-dashboard .quick-btn-text {
        flex: 1;
        min-width: 0;
    }

    .employee-dashboard .quick-btn-title {
        font-weight: 700;
        font-size: 0.92rem;
        display: block;
    }

    .employee-dashboard .quick-btn-desc {
        color: var(--muted);
        font-size: 0.76rem;
        display: block;
        margin-top: 2px;
    }

    .employee-dashboard .quick-btn-arrow {
        color: #64748b;
        font-size: 1rem;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .employee-dashboard .quick-btn:hover .quick-btn-arrow {
        color: var(--blue);
        transform: translateX(3px);
    }


    /* =========================================================
       RESPONSIVE
       ========================================================= */

    @media (max-width: 1100px) {

        .employee-dashboard .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .employee-dashboard .quick-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .employee-dashboard .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {

        .employee-dashboard .stats-grid,
        .employee-dashboard .storage-meta,
        .employee-dashboard .quick-grid {
            grid-template-columns: 1fr;
        }

        .employee-dashboard .risk-status-card {
            width: 100%;
        }

        .employee-dashboard .dashboard-title-wrap h1 {
            font-size: 1.4rem;
        }

        .employee-dashboard .panel {
            padding: 18px;
        }
    }

</style>

<div class="container-fluid employee-dashboard py-4">

    {{-- ============================================================
         HEADER
    ============================================================ --}}

    <div class="dashboard-header">

        <div class="dashboard-title-wrap">

            <div class="dashboard-title-icon">
                <i class="bi bi-person-workspace"></i>
            </div>

            <div>

                <h1><i class="bi bi-person-workspace me-2"></i>CyberShield Employee Dashboard</h1>

                <p>
                    Welcome back, <strong>{{ $employee->name }}</strong>. Monitor your files, access activity and security status from one place.
                </p>

            </div>

        </div>

        <div class="risk-status-card">

            <div class="risk-status-top">

                <span class="risk-label">Your AI Behaviour Status</span>

                <span class="risk-badge risk-{{ $employeeSecurityClass }}">
                    <i class="bi {{ $employeeSecurityIcon }}"></i>
                    {{ $employeeSecurityStatus }}
                </span>

            </div>

            <div class="risk-score-line">
                Risk Score: <strong>{{ number_format($behaviorRiskScore, 2) }}%</strong>
                @if($latestBehaviorPrediction)
                    <span class="ms-2">• {{ $behaviorRiskLevel }} Risk</span>
                @else
                    <span class="ms-2">• Awaiting first AI analysis</span>
                @endif
            </div>

        </div>

    </div>


    {{-- ============================================================
         BLOCKED ACCOUNT ALERT
    ============================================================ --}}

    @if(auth()->user()->status === 'Blocked')

        <div class="cs-alert-danger">

            <div class="cs-alert-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <div>

                <h5>Account Temporarily Restricted</h5>

                <p>Your account is currently restricted by the Administrator while a security investigation is being completed.</p>

                <small>Uploading, downloading and requesting file access are temporarily unavailable.</small>

            </div>

        </div>

    @endif


    {{-- ============================================================
         STAT CARDS
    ============================================================ --}}

    <div class="stats-grid">

        <div class="stat-card stat-blue">
            <div class="stat-icon"><i class="bi bi-folder2-open"></i></div>
            <div>
                <div class="stat-title">My Files</div>
                <div class="stat-number">{{ $totalFiles }}</div>
                <p class="stat-subtitle">Files currently stored in your account</p>
            </div>
        </div>

        <div class="stat-card stat-cyan">
            <div class="stat-icon"><i class="bi bi-shield-lock"></i></div>
            <div>
                <div class="stat-title">Secure Files</div>
                <div class="stat-number">{{ $secureFiles }}</div>
                <p class="stat-subtitle">Files currently protected with encryption</p>
            </div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-icon"><i class="bi bi-inbox"></i></div>
            <div>
                <div class="stat-title">Requests For My Files</div>
                <div class="stat-number">{{ $sharedFiles }}</div>
                <p class="stat-subtitle">Active access activity involving your files</p>
            </div>
        </div>

        <div class="stat-card stat-amber">
            <div class="stat-icon"><i class="bi bi-send"></i></div>
            <div>
                <div class="stat-title">My Requests</div>
                <div class="stat-number">{{ $sharedWithMe }}</div>
                <p class="stat-subtitle">Active files currently shared with you</p>
            </div>
        </div>

    </div>


    {{-- ============================================================
         STORAGE USAGE PANEL
    ============================================================ --}}

    <div class="panel storage-panel">

        <div class="storage-head">

            <div>
                <div class="panel-title mb-0"><i class="bi bi-cloud-check"></i>Storage Usage</div>
                <div class="storage-head-desc">Personal storage allocation</div>
            </div>

            <div class="storage-percent">{{ $storagePercentage }}%</div>

        </div>

        <div class="storage-track">
            <div class="storage-fill {{ $storageColor }}" style="width: {{ $storagePercentage }}%;"></div>
        </div>

        <div class="storage-meta">

            <div class="storage-item">
                <small>Used</small>
                <strong>{{ number_format($usedStorage / 1024 / 1024, 2) }} MB</strong>
            </div>

            <div class="storage-item">
                <small>Available</small>
                <strong>{{ number_format($remainingStorage / 1024 / 1024, 2) }} MB</strong>
            </div>

            <div class="storage-item">
                <small>Storage Limit</small>
                <strong>{{ number_format($storageLimit / 1024 / 1024, 2) }} MB</strong>
            </div>

        </div>

    </div>


    {{-- ============================================================
         MY INFORMATION + AI BEHAVIOUR SECURITY
    ============================================================ --}}

    <div class="content-grid">

        {{-- My Information --}}
        <div class="panel">

            <div class="panel-title"><i class="bi bi-person-circle"></i>My Information</div>

            <div class="profile-avatar-row">

                <div class="profile-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <div class="profile-avatar-name">{{ $employee->name }}</div>
                    <div class="profile-avatar-role">{{ ucfirst($employee->role) }}</div>
                </div>

            </div>

            <div class="info-row">
                <span class="info-key"><i class="bi bi-person"></i>Name</span>
                <span class="info-value">{{ $employee->name }}</span>
            </div>

            <div class="info-row">
                <span class="info-key"><i class="bi bi-envelope"></i>Email</span>
                <span class="info-value">{{ $employee->email }}</span>
            </div>

            <div class="info-row">
                <span class="info-key"><i class="bi bi-briefcase"></i>Role</span>
                <span class="info-value">{{ ucfirst($employee->role) }}</span>
            </div>

            <div class="info-row">
                <span class="info-key"><i class="bi bi-shield-check"></i>Account Status</span>
                @if($employee->status === 'Blocked')
                    <span class="status-pill danger">
                        <i class="bi bi-x-circle-fill"></i>
                        Blocked
                    </span>
                @else
                    <span class="status-pill success">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ $employee->status }}
                    </span>
                @endif
            </div>

        </div>


        {{-- AI Behaviour Security --}}
        <div class="panel">

            <div class="panel-title"><i class="bi bi-robot"></i>AI Behaviour Security</div>

            <div class="ai-risk-box">

                <div class="ai-risk-main">

                    <div>
                        <div class="risk-label">Current Status</div>
                        <div class="mt-2">
                            <span class="risk-badge risk-{{ $employeeSecurityClass }}">
                                <i class="bi {{ $employeeSecurityIcon }}"></i>
                                {{ $employeeSecurityStatus }}
                            </span>
                        </div>
                    </div>

                    <div class="text-end">
                        <div class="risk-label">Risk Score</div>
                        <div class="ai-risk-score">{{ number_format($behaviorRiskScore, 2) }}%</div>
                    </div>

                </div>

                <div class="mini-progress">
                    <div
                        class="@if($employeeSecurityClass === 'danger') bg-danger @elseif($employeeSecurityClass === 'warning') bg-warning @else bg-success @endif"
                        style="width: {{ min(100, max(0, $behaviorRiskScore)) }}%;"
                    ></div>
                </div>

            </div>

            <div class="info-row">
                <span class="info-key"><i class="bi bi-graph-up-arrow"></i>AI Risk Level</span>
                <span class="info-value">{{ $behaviorRiskLevel }}</span>
            </div>

            <div class="info-row">
                <span class="info-key"><i class="bi bi-activity"></i>Behaviour Prediction</span>
                <span class="info-value">{{ $behaviorPrediction }}</span>
            </div>

            <div class="info-row">
                <span class="info-key"><i class="bi bi-percent"></i>AI Confidence</span>
                <span class="info-value">
                    @if($behaviorConfidence !== null)
                        {{ number_format((float) $behaviorConfidence, 2) }}%
                    @else
                        No Data
                    @endif
                </span>
            </div>

            <div class="info-row">
                <span class="info-key"><i class="bi bi-clock-history"></i>Last AI Analysis</span>
                <span class="info-value">
                    @if($latestBehaviorPrediction && $latestBehaviorPrediction->predicted_at)
                        {{ $latestBehaviorPrediction->predicted_at->format('d M Y, h:i A') }}
                    @else
                        No Analysis Yet
                    @endif
                </span>
            </div>

            <div class="info-row">
                <span class="info-key"><i class="bi bi-lock"></i>File Encryption</span>
                <span class="info-value text-success">
                    <i class="bi bi-shield-check me-1"></i>Enabled
                </span>
            </div>

        </div>

    </div>


    {{-- ============================================================
         QUICK ACTIONS
    ============================================================ --}}

    <div class="panel quick-actions">

        <div class="panel-title"><i class="bi bi-lightning-charge-fill"></i>Quick Actions</div>

        <div class="quick-grid">

            <a href="{{ route('employee.files') }}" class="quick-btn">
                <span class="quick-btn-icon"><i class="bi bi-folder2-open"></i></span>
                <span class="quick-btn-text">
                    <span class="quick-btn-title">My Files</span>
                    <span class="quick-btn-desc">Manage and view your files</span>
                </span>
                <i class="bi bi-chevron-right quick-btn-arrow"></i>
            </a>

            <a href="{{ route('employee.shared') }}" class="quick-btn">
                <span class="quick-btn-icon"><i class="bi bi-send"></i></span>
                <span class="quick-btn-text">
                    <span class="quick-btn-title">My Requests</span>
                    <span class="quick-btn-desc">Files currently shared with you</span>
                </span>
                <i class="bi bi-chevron-right quick-btn-arrow"></i>
            </a>

            <a href="{{ route('employee.file.history') }}" class="quick-btn">
                <span class="quick-btn-icon"><i class="bi bi-clock-history"></i></span>
                <span class="quick-btn-text">
                    <span class="quick-btn-title">File History</span>
                    <span class="quick-btn-desc">View your recent file activity</span>
                </span>
                <i class="bi bi-chevron-right quick-btn-arrow"></i>
            </a>

            <a href="{{ route('employee.requests') }}" class="quick-btn">
                <span class="quick-btn-icon"><i class="bi bi-inbox"></i></span>
                <span class="quick-btn-text">
                    <span class="quick-btn-title">Requests For My Files</span>
                    <span class="quick-btn-desc">Review access requests from others</span>
                </span>
                <i class="bi bi-chevron-right quick-btn-arrow"></i>
            </a>

        </div>

    </div>

</div>

@endsection
