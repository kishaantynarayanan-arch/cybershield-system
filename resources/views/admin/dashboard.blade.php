@extends('layouts.admin')







@section('content')







<style>







    /* =========================================================



       ADMIN DASHBOARD — CYBERSHIELD SOC THEME



    ========================================================= */







    .admin-dashboard {



        padding: 4px 2px 10px;



    }











    /* ---------------------------------------------------------



       HEADER



    --------------------------------------------------------- */



    .dashboard-header {



        display: flex;



        justify-content: space-between;



        align-items: flex-start;



        flex-wrap: wrap;



        gap: 18px;



        margin-bottom: 28px;



        padding-bottom: 22px;



        border-bottom: 1px solid rgba(255, 255, 255, 0.06);



    }







    .dashboard-header-left {



        display: flex;



        align-items: flex-start;



        gap: 16px;



    }







    .dashboard-header-icon {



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







    .dashboard-header-icon i {



        font-size: 24px;



        color: #4dabf7;



    }







    .dashboard-title {



        color: #ffffff;



        font-size: 25px;



        font-weight: 700;



        margin: 0 0 6px;



        letter-spacing: 0.2px;



    }







    .dashboard-welcome {



        color: #cbd5e1;



        font-size: 14.5px;



        margin: 0 0 4px;



    }







    .dashboard-welcome strong {



        color: #ffffff;



        letter-spacing: 0.3px;



    }







    .dashboard-subtitle {



        color: #8fa1b8;



        font-size: 13px;



    }







    .dashboard-status {



        text-align: right;



    }







    .dashboard-status-label {



        color: #8fa1b8;



        font-size: 12px;



        text-transform: uppercase;



        letter-spacing: 0.5px;



        display: block;



        margin-bottom: 8px;



    }







    .status-badge-secure {



        display: inline-flex;



        align-items: center;



        gap: 8px;



        padding: 9px 18px;



        border-radius: 30px;



        font-size: 13.5px;



        font-weight: 700;



        letter-spacing: 0.3px;



        background: rgba(25, 135, 84, 0.15);



        color: #4ade80;



        border: 1px solid rgba(74, 222, 128, 0.35);



    }







    .status-badge-secure .status-dot {



        width: 8px;



        height: 8px;



        border-radius: 50%;



        background: #4ade80;



        box-shadow: 0 0 8px rgba(74, 222, 128, 0.9);



    }











    /* ---------------------------------------------------------



       KPI STAT CARDS



    --------------------------------------------------------- */



    .dashboard-grid {



        display: grid;



        grid-template-columns: repeat(4, 1fr);



        gap: 20px;



        margin-bottom: 22px;



    }







    .dashboard-grid.security-grid {



        grid-template-columns: repeat(3, 1fr);



    }







    .dashboard-stat-card {



        background: linear-gradient(180deg, #111c30 0%, #0d1626 100%);



        border-radius: 18px;



        padding: 22px;



        border: 1px solid rgba(255, 255, 255, 0.06);



        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);



        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;



        text-decoration: none;



        display: block;



        height: 100%;



    }







    .dashboard-stat-card:hover {



        transform: translateY(-3px);



        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.35);



    }







    .stat-icon-box {



        width: 46px;



        height: 46px;



        border-radius: 12px;



        display: flex;



        align-items: center;



        justify-content: center;



        margin-bottom: 16px;



        font-size: 20px;



    }







    .stat-card-label {



        color: #9fb3ca;



        font-size: 13px;



        font-weight: 600;



        text-transform: uppercase;



        letter-spacing: 0.5px;



        margin: 0 0 8px;



    }







    .stat-card-value {



        color: #ffffff;



        font-size: 32px;



        font-weight: 700;



        margin: 0 0 6px;



        line-height: 1;



    }







    .stat-card-desc {



        color: #64748b;



        font-size: 12.5px;



        margin: 0;



    }







    .blue-card { border-top: 3px solid #4dabf7; }



    .blue-card .stat-icon-box { background: rgba(77, 171, 247, 0.12); color: #4dabf7; border: 1px solid rgba(77, 171, 247, 0.25); }







    .green-card { border-top: 3px solid #22c55e; }



    .green-card .stat-icon-box { background: rgba(34, 197, 94, 0.12); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.25); }







    .yellow-card { border-top: 3px solid #f59e0b; }



    .yellow-card .stat-icon-box { background: rgba(245, 158, 11, 0.12); color: #ffca2c; border: 1px solid rgba(255, 202, 44, 0.25); }







    .red-card { border-top: 3px solid #ef4444; }



    .red-card .stat-icon-box { background: rgba(239, 68, 68, 0.12); color: #ff6b7a; border: 1px solid rgba(255, 107, 122, 0.25); }



    .red-card:hover { border-color: rgba(255, 107, 122, 0.4); }











    /* ---------------------------------------------------------



       SECURITY / AI / SYSTEM HEALTH PANELS



    --------------------------------------------------------- */



    .security-panel {



        background: linear-gradient(180deg, #111c30 0%, #0d1626 100%);



        border-radius: 18px;



        padding: 22px;



        border: 1px solid rgba(255, 255, 255, 0.06);



        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);



        height: 100%;



    }







    .security-panel-title {



        display: flex;



        align-items: center;



        gap: 10px;



        color: #ffffff;



        font-size: 16px;



        font-weight: 700;



        margin: 0 0 18px;



        padding-bottom: 14px;



        border-bottom: 1px solid rgba(255, 255, 255, 0.07);



    }







    .security-panel-title i {



        font-size: 17px;



    }







    .security-row {



        display: flex;



        justify-content: space-between;



        align-items: center;



        padding: 11px 0;



        border-bottom: 1px solid rgba(255, 255, 255, 0.045);



        font-size: 13.5px;



    }







    .security-row:last-child {



        border-bottom: none;



        padding-bottom: 0;



    }







    .security-row span {



        color: #9fb3ca;



    }







    .security-row strong {



        font-weight: 700;



        display: inline-flex;



        align-items: center;



        gap: 6px;



    }







    .status-dot-inline {



        width: 7px;



        height: 7px;



        border-radius: 50%;



        display: inline-block;



    }







    .status-dot-inline.dot-success { background: #4ade80; box-shadow: 0 0 6px rgba(74, 222, 128, 0.8); }



    .status-dot-inline.dot-warning { background: #ffca2c; box-shadow: 0 0 6px rgba(255, 202, 44, 0.8); }



    .status-dot-inline.dot-danger { background: #ff6b7a; box-shadow: 0 0 6px rgba(255, 107, 122, 0.8); }











    /* ---------------------------------------------------------



       THREAT CHART CARD



    --------------------------------------------------------- */



    .threat-chart-card {



        background: linear-gradient(180deg, #111c30 0%, #0d1626 100%);



        border-radius: 20px;



        padding: 24px;



        height: 100%;



        min-height: 460px;



        box-sizing: border-box;



        border: 1px solid rgba(255, 255, 255, 0.06);



        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);



    }







    .threat-chart-title {



        display: flex;



        align-items: center;



        gap: 10px;



        color: #ffffff;



        font-size: 16px;



        font-weight: 700;



        margin-bottom: 20px;



    }







    .threat-chart-title i {



        color: #4dabf7;



    }







    .threat-chart-canvas-wrap {



        position: relative;



        height: 350px;



        width: 100%;



    }











    /* ---------------------------------------------------------



       QUICK ACTIONS CARD



    --------------------------------------------------------- */



    .quick-actions-card {



        background: linear-gradient(180deg, #111c30 0%, #0d1626 100%);



        border-radius: 20px;



        padding: 24px;



        height: 100%;



        min-height: 460px;



        box-sizing: border-box;



        border: 1px solid rgba(255, 255, 255, 0.06);



        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);



        display: flex;



        flex-direction: column;



    }







    .quick-actions-title {



        display: flex;



        align-items: center;



        gap: 10px;



        color: #ffffff;



        font-size: 16px;



        font-weight: 700;



        margin-bottom: 20px;



    }







    .quick-actions-title i {



        color: #ffca2c;



    }







    .quick-action-btn {



        display: flex;



        align-items: center;



        gap: 14px;



        padding: 15px 16px;



        border-radius: 12px;



        background: #16233a;



        border: 1px solid rgba(255, 255, 255, 0.06);



        color: #e2e8f0;



        text-decoration: none;



        font-size: 14px;



        font-weight: 600;



        margin-bottom: 12px;



        transition: all 0.2s ease;



    }







    .quick-action-btn:last-child {



        margin-bottom: 0;



    }







    .quick-action-btn:hover {



        background: rgba(77, 171, 247, 0.1);



        border-color: rgba(77, 171, 247, 0.4);



        color: #ffffff;



        transform: translateX(3px);



    }







    .quick-action-icon {



        width: 38px;



        height: 38px;



        min-width: 38px;



        border-radius: 10px;



        background: rgba(77, 171, 247, 0.12);



        border: 1px solid rgba(77, 171, 247, 0.25);



        display: flex;



        align-items: center;



        justify-content: center;



        color: #4dabf7;



        font-size: 16px;



    }







    .quick-action-btn span {



        flex: 1;



    }







    .quick-action-arrow {



        color: #64748b;



        font-size: 14px;



        transition: transform 0.2s ease, color 0.2s ease;



    }







    .quick-action-btn:hover .quick-action-arrow {



        color: #4dabf7;



        transform: translateX(3px);



    }











    /* =========================================================



       RESPONSIVE



       ========================================================= */







    @media (max-width: 1200px) {







        .dashboard-grid {



            grid-template-columns: repeat(2, 1fr);



        }







        .dashboard-grid.security-grid {



            grid-template-columns: 1fr;



        }



    }







    @media (max-width: 768px) {







        .dashboard-header {



            flex-direction: column;



        }







        .dashboard-status {



            text-align: left;



        }







        .dashboard-title {



            font-size: 20px;



        }







        .dashboard-grid {



            grid-template-columns: 1fr;



        }







        .threat-chart-card,



        .quick-actions-card {



            min-height: auto;



        }







        .threat-chart-canvas-wrap {



            height: 280px;



        }



    }







</style>











<div class="admin-dashboard">







    {{-- ============================================================



         HEADER



    ============================================================ --}}







    <div class="dashboard-header">







        <div class="dashboard-header-left">







            <div class="dashboard-header-icon">



                <i class="bi bi-shield-lock-fill"></i>



            </div>







            <div>







                <h1 class="dashboard-title">



                    CyberShield Administrator Dashboard



                </h1>







                <p class="dashboard-welcome">



                    Welcome back,



                    <strong>{{ strtoupper(auth()->user()->name) }}</strong> 👋



                </p>







                <small class="dashboard-subtitle">



                    Monitor employee activities, AI threat detection and confidential file security.



                </small>







            </div>







        </div>







        <div class="dashboard-status">







            <small class="dashboard-status-label">



                System Status



            </small>







            <span class="status-badge-secure"

                  style="{{ ($systemOperational ?? false) ? '' : 'color:#ffca2c;border-color:rgba(255,202,44,.35);background:rgba(245,158,11,.12);' }}">

                <span class="status-dot"

                      style="{{ ($systemOperational ?? false) ? '' : 'background:#ffca2c;box-shadow:0 0 8px rgba(255,202,44,.9);' }}"></span>

                {{ $systemStatusLabel ?? 'Unknown' }}

            </span>







        </div>







    </div>











    {{-- ============================================================



         ROW 1 - STAT CARDS



    ============================================================ --}}







    <div class="dashboard-grid">







        {{-- Total Employees --}}



        <div class="dashboard-stat-card blue-card">







            <div class="stat-icon-box">



                <i class="bi bi-people"></i>



            </div>







            <p class="stat-card-label">Total Employees</p>







            <h1 class="stat-card-value">



                {{ $totalEmployees ?? 0 }}



            </h1>







            <p class="stat-card-desc">Registered users</p>







        </div>











        {{-- Approved Employees --}}



        <div class="dashboard-stat-card green-card">







            <div class="stat-icon-box">



                <i class="bi bi-check-circle"></i>



            </div>







            <p class="stat-card-label">Approved Employees</p>







            <h1 class="stat-card-value">



                {{ $approvedEmployees ?? 0 }}



            </h1>







            <p class="stat-card-desc">Active accounts</p>







        </div>











        {{-- Pending Approval --}}



        <div class="dashboard-stat-card yellow-card">







            <div class="stat-icon-box">



                <i class="bi bi-hourglass-split"></i>



            </div>







            <p class="stat-card-label">Pending Approval</p>







            <h1 class="stat-card-value">



                {{ $pendingEmployees ?? 0 }}



            </h1>







            <p class="stat-card-desc">Waiting for approval</p>







        </div>











        {{-- Virus Detection Files --}}

        <a href="{{ route('admin.reports') }}" class="dashboard-stat-card red-card">

            <div class="stat-icon-box">
                <i class="bi bi-virus2"></i>
            </div>

            <p class="stat-card-label">Virus Detection Files</p>

            <h1 class="stat-card-value">
                {{ $virusDetectedFiles ?? 0 }}
            </h1>

            <p class="stat-card-desc">
                Malicious file uploads detected and blocked
            </p>

        </a>







    </div>











    {{-- ============================================================



         ROW 2 - SECURITY MONITORING / AI SECURITY ASSISTANT / SYSTEM



    ============================================================ --}}







    <div class="dashboard-grid security-grid">











        {{-- Security Monitoring --}}



        <div class="security-panel">







            <h4 class="security-panel-title">



                <i class="bi bi-shield-lock-fill text-success"></i>



                Security Monitoring



            </h4>











            <div class="security-row">







                <span>System Status</span>







                <strong class="{{ ($systemOperational ?? false) ? 'text-success' : 'text-warning' }}">

                    <span class="status-dot-inline {{ ($systemOperational ?? false) ? 'dot-success' : 'dot-warning' }}"></span>

                    {{ ($systemOperational ?? false) ? 'Protected' : 'Attention' }}

                </strong>







            </div>











            <div class="security-row">







                <span>Approved Employees</span>







                <strong class="text-white">



                    {{ $approvedEmployees ?? 0 }}



                </strong>







            </div>











            <div class="security-row">

                <span>Virus Detection Files</span>

                <strong class="{{ ($virusDetectedFiles ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                    {{ $virusDetectedFiles ?? 0 }}
                </strong>

            </div>











            <div class="security-row">







                <span>Pending Employee Approvals</span>







                <strong class="text-warning">



                    {{ $pendingCount ?? 0 }}



                </strong>







            </div>







        </div>















        {{-- AI Security Assistant --}}



        <div class="security-panel">







            <h4 class="security-panel-title">



                <i class="bi bi-cpu text-primary"></i>



                AI Security Assistant



            </h4>











            <div class="security-row">







                <span>AI Detection Service</span>







                <strong class="{{ ($aiOnline ?? false) ? 'text-success' : 'text-danger' }}">

                    <span class="status-dot-inline {{ ($aiOnline ?? false) ? 'dot-success' : 'dot-danger' }}"></span>

                    {{ ($aiOnline ?? false) ? 'Online' : 'Offline' }}

                </strong>







            </div>











            <div class="security-row">







                <span>Employees Registered</span>







                <strong class="text-white">



                    {{ $totalEmployees ?? 0 }}



                </strong>







            </div>











            <div class="security-row">







                <span>AI Threat Findings</span>







                <strong class="{{ ($totalSecurityFindings ?? 0) > 0 ? 'text-danger' : 'text-success' }}">

                    {{ $totalSecurityFindings ?? 0 }}

                </strong>







            </div>











            <div class="security-row">







                <span>Behaviour Analysis</span>







                <strong class="{{ ($behaviorAnalysisActive ?? false) ? 'text-success' : 'text-danger' }}">

                    <span class="status-dot-inline {{ ($behaviorAnalysisActive ?? false) ? 'dot-success' : 'dot-danger' }}"></span>

                    {{ ($behaviorAnalysisActive ?? false) ? 'Active' : 'Unavailable' }}

                </strong>







            </div>











            <div class="security-row">







                <span>Document Classification</span>







                <strong class="{{ ($documentClassificationActive ?? false) ? 'text-success' : 'text-danger' }}">

                    <span class="status-dot-inline {{ ($documentClassificationActive ?? false) ? 'dot-success' : 'dot-danger' }}"></span>

                    {{ ($documentClassificationActive ?? false) ? 'Active' : 'Unavailable' }}

                </strong>







            </div>







        </div>















        {{-- System Health --}}



        <div class="security-panel">







            <h4 class="security-panel-title">



                <i class="bi bi-hdd-network"></i>



                System Health



            </h4>











            <div class="security-row">







                <span>Laravel Web System</span>







                <strong class="{{ ($laravelOnline ?? false) ? 'text-success' : 'text-danger' }}">

                    <span class="status-dot-inline {{ ($laravelOnline ?? false) ? 'dot-success' : 'dot-danger' }}"></span>

                    {{ ($laravelOnline ?? false) ? 'Online' : 'Offline' }}

                </strong>







            </div>











            <div class="security-row">







                <span>MySQL Database</span>







                <strong class="{{ ($databaseConnected ?? false) ? 'text-success' : 'text-danger' }}">

                    <span class="status-dot-inline {{ ($databaseConnected ?? false) ? 'dot-success' : 'dot-danger' }}"></span>

                    {{ ($databaseConnected ?? false) ? 'Connected' : 'Disconnected' }}

                </strong>







            </div>











            <div class="security-row">







                <span>Email OTP Service</span>







                <strong class="{{ ($mailConfigured ?? false) ? 'text-success' : 'text-danger' }}">

                    <span class="status-dot-inline {{ ($mailConfigured ?? false) ? 'dot-success' : 'dot-danger' }}"></span>

                    {{ ($mailConfigured ?? false) ? 'Configured' : 'Not Configured' }}

                </strong>







            </div>











            <div class="security-row">







                <span>AI Security Assistant</span>







                <strong class="{{ ($aiOnline ?? false) ? 'text-success' : 'text-danger' }}">

                    <span class="status-dot-inline {{ ($aiOnline ?? false) ? 'dot-success' : 'dot-danger' }}"></span>

                    {{ ($aiOnline ?? false) ? 'Online' : 'Offline' }}

                </strong>







            </div>











            <div class="security-row">







                <span>Flutter Administrator App</span>







                <strong class="{{ ($flutterApiAvailable ?? false) ? 'text-success' : 'text-warning' }}">

                    <span class="status-dot-inline {{ ($flutterApiAvailable ?? false) ? 'dot-success' : 'dot-warning' }}"></span>

                    {{ ($flutterApiAvailable ?? false) ? 'API Available' : 'API Not Detected' }}

                </strong>







            </div>







        </div>







    </div>







    {{-- ============================================================



         ROW 3 - THREAT DETECTION + QUICK ACTIONS



    ============================================================ --}}







    <div class="row g-4 mt-2 align-items-stretch">







        {{-- ========================================================



             LEFT - THREAT DETECTION OVERVIEW



        ========================================================= --}}







        <div class="col-lg-7">







            <div class="threat-chart-card">







                {{-- Threat Detection Header --}}



                <h4 class="threat-chart-title">







                    <i class="bi bi-bar-chart-fill"></i>







                    Threat Detection Overview







                </h4>











                {{-- Threat Detection Chart --}}



                <div class="threat-chart-canvas-wrap">







                    <canvas id="threatChart"></canvas>







                </div>







            </div>







        </div>











        {{-- ========================================================



             RIGHT - QUICK ACTIONS



        ========================================================= --}}







        <div class="col-lg-5">







            <div class="quick-actions-card">







                <h4 class="quick-actions-title">







                    <i class="bi bi-lightning-charge-fill"></i>







                    Quick Actions







                </h4>











                {{-- Employee Management --}}



                <a href="{{ route('admin.employees') }}" class="quick-action-btn">







                    <span class="quick-action-icon">



                        <i class="bi bi-people"></i>



                    </span>







                    <span>Employee Management</span>







                    <i class="bi bi-chevron-right quick-action-arrow"></i>







                </a>











                {{-- AI Investigation Reports --}}



                <a href="{{ route('admin.reports') }}" class="quick-action-btn">







                    <span class="quick-action-icon">



                        <i class="bi bi-file-earmark-text"></i>



                    </span>







                    <span>AI Investigation Reports</span>







                    <i class="bi bi-chevron-right quick-action-arrow"></i>







                </a>











                {{-- AI Security Findings --}}



                <a href="{{ route('admin.reports') }}" class="quick-action-btn">







                    <span class="quick-action-icon">



                        <i class="bi bi-shield-exclamation"></i>



                    </span>







                    <span>AI Security Findings</span>







                    <i class="bi bi-chevron-right quick-action-arrow"></i>







                </a>







            </div>







        </div>







    </div>







</div>







@endsection



















{{-- ============================================================



     CHART SCRIPT



\\============================================================ --}}







@push('scripts')







<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>







<script>







document.addEventListener('DOMContentLoaded', function () {







    const canvas = document.getElementById('threatChart');







    if (!canvas) {



        return;



    }











    const ctx = canvas.getContext('2d');











    new Chart(ctx, {







        type: 'bar',







        data: {







            labels: [



                'Low Risk',



                'Medium Risk',



                'High Risk'



            ],







            datasets: [







                {



                    label: 'AI Security Findings',







                    data: [







                    {{ $lowRisk ?? 0 }},







                    {{ $mediumRisk ?? 0 }},







                    {{ $highRisk ?? 0 }}







                    ],







                backgroundColor: [



                    '#22c55e',



                    '#f59e0b',



                    '#ef4444'



                ],



                borderColor: [



                    '#16a34a',



                    '#d97706',



                    '#dc2626'



                ],



                    borderWidth: 2







                }







            ]







        },











        options: {







            responsive: true,







            maintainAspectRatio: false,











            plugins: {







                legend: {







                    display: false







                }







            },











            scales: {







                y: {







                    beginAtZero: true,







                    ticks: {







                        precision: 0







                    }







                },







                x: {







                    ticks: {







                        color: '#9fb3ca'







                    },







                    grid: {







                        color: 'rgba(255, 255, 255, 0.05)'







                    }







                }







            }







        }







    });







});







</script>







@endpush
