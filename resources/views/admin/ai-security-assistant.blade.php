@extends('layouts.admin')







@section('content')







<style>

.ai-security-page-title {
    color: #ffffff !important;
    font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    font-size: 34px;
    font-weight: 800 !important;
    letter-spacing: -0.4px;
}

.ai-security-page-title i {
    color: #4f8cff !important;
}

.ai-security-page-subtitle {
    color: #b8c7e0 !important;
    font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    font-size: 14px;
    font-weight: 500;
}








.ai-summary-row > [class*="col-"] { display:flex; }
.ai-summary-card{
    width:100%;
    min-height:155px;
    border-radius:18px !important;
    overflow:hidden;
}
.ai-summary-card .card-body{
    width:100%;
    display:flex;
    align-items:center;
}
.ai-summary-card .summary-content{
    width:100%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:24px;
}
.ai-summary-card .summary-label{
    color:#64748b;
    font-size:14px;
    font-weight:600;
    margin-bottom:7px;
}
.ai-summary-card .summary-number{
    font-size:38px;
    font-weight:800;
    line-height:1;
    margin-bottom:10px;
    color:#0f172a;
}
.ai-summary-card .summary-description{
    color:#64748b;
    font-size:13px;
    line-height:1.5;
    margin:0;
}
.ai-summary-icon{
    width:62px;
    height:62px;
    min-width:62px;
    border-radius:16px;
    display:grid;
    place-items:center;
    font-size:30px;
}
.ai-summary-icon.blue{
    background:rgba(37,99,235,.10);
    color:#2563eb;
}
.ai-summary-icon.red{
    background:rgba(239,68,68,.10);
    color:#ef4444;
}
.ai-reports-card{
    border-radius:18px !important;
    overflow:hidden;
}
.ai-reports-card .card-body{
    padding:20px;
}
.ai-report-grid{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:16px;
}
.ai-report-grid > a{ height:100%; }
.ai-report-grid .report-card{
    width:100%;
    height:100%;
    min-height:185px;
    margin:0 !important;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
}
@media(max-width:1199px){
    .ai-report-grid{ grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media(max-width:767px){
    .ai-report-grid{ grid-template-columns:1fr; }
    .ai-summary-card .summary-content{ align-items:flex-start; }
}

.recent-security-findings-card {



    cursor: pointer;



    transition: all 0.2s ease;



}







.recent-security-findings-card:hover {



    transform: translateY(-2px);



    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12) !important;



}



</style>







<div class="container-fluid py-4">







    {{-- =========================================================



         PAGE HEADER



    ========================================================== --}}







    <div class="d-flex justify-content-between align-items-center mb-4">







        <div>



            <h2 class="fw-bold mb-1 ai-security-page-title">



                <i class="bi bi-robot text-primary"></i>



                AI Security Assistant



            </h2>







            <p class="mb-0 ai-security-page-subtitle">



                AI-powered security monitoring, analysis and reporting.



            </p>



        </div>







        <div>







            <span id="aiAssistantStatus"



            class="badge rounded-pill bg-secondary px-3 py-2">







            <i id="aiAssistantStatusDot"



            class="bi bi-circle-fill me-1"



            style="font-size:8px;"></i>







            <span id="aiAssistantStatusText">



                Checking AI Assistant...



            </span>







        </span>



        </div>







    </div>











    {{-- =========================================================
         SUMMARY CARDS
    ========================================================== --}}

    <div class="row g-4 mb-4 ai-summary-row">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm ai-summary-card">
                <div class="card-body p-4">
                    <div class="summary-content">
                        <div>
                            <div class="summary-label">Monitored Employees</div>
                            <div class="summary-number">{{ $totalEmployees }}</div>
                            <p class="summary-description">
                                Employees currently monitored by CyberShield
                            </p>
                        </div>

                        <div class="ai-summary-icon blue">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm ai-summary-card">
                <div class="card-body p-4">
                    <div class="summary-content">
                        <div>
                            <div class="summary-label">Blocked Accounts</div>
                            <div class="summary-number text-danger">
                                {{ $blockedAccounts ?? 0 }}
                            </div>
                            <p class="summary-description">
                                Employee accounts currently blocked by administrators
                            </p>
                        </div>

                        <div class="ai-summary-icon red">
                            <i class="bi bi-person-x-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


{{-- =========================================================
         AI GENERATED REPORTS
    ========================================================== --}}

    <div class="card border-0 shadow-sm mb-4 ai-reports-card">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-bar-chart-line text-primary"></i>
                AI Generated Reports
            </h5>

            <small class="text-muted">
                Open focused reports for access control, employee risk,
                organisation-wide behaviour and file security.
            </small>
        </div>

        <div class="card-body">

            <div class="ai-report-grid">

                <a href="{{ route('admin.ai.access.report') }}"
                   class="report-card text-decoration-none">

                    <div class="report-card-icon text-primary">
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <div class="report-card-title">
                        Access Control Report
                    </div>

                    <div class="report-card-description">
                        Review protected access requests, decisions,
                        denied attempts and one-time-key failures.
                    </div>
                </a>

                <a href="{{ route('admin.ai.employee.report') }}"
                   class="report-card report-card-blue text-decoration-none">

                    <div class="report-card-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>

                    <div class="report-card-title">
                        Employee Security Report
                    </div>

                    <div class="report-card-description">
                        Investigate one employee's AI behaviour,
                        activity and risk trend.
                    </div>
                </a>

                <a href="{{ route('admin.ai.threat.report') }}"
                   class="report-card text-decoration-none">

                    <div class="report-card-icon text-danger">
                        <i class="bi bi-people"></i>
                    </div>

                    <div class="report-card-title">
                        User Behaviour Report
                    </div>

                    <div class="report-card-description">
                        Compare AI behaviour predictions and risk
                        across all monitored employees.
                    </div>
                </a>

                <a href="{{ route('admin.ai.file.report') }}"
                   class="report-card text-decoration-none">

                    <div class="report-card-icon text-success">
                        <i class="bi bi-file-earmark-lock"></i>
                    </div>

                    <div class="report-card-title">
                        File Security Report
                    </div>

                    <div class="report-card-description">
                        Review document classification, approval,
                        encryption and malware results.
                    </div>
                </a>

            </div>

        </div>
    </div>


{{-- =========================================================
         LIVE SECURITY MONITORING
========================================================= --}}

<div class="live-security-panel mb-4">

    <div class="live-security-header">

        <div>
            <div class="live-security-title">
                <span class="live-security-title-icon">
                    <i class="bi bi-activity"></i>
                </span>

                <span>Live Security Monitoring</span>
            </div>

            <div class="live-security-subtitle">
                Compare real AI-classified normal and suspicious employee behaviour.
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">

            <span class="live-range-pill">
                <i class="bi bi-calendar3 me-1"></i>
                Last 7 Days
            </span>

            <span class="live-monitoring-pill">
                <span class="live-monitoring-dot"></span>
                Monitoring
            </span>

        </div>

    </div>


    <div class="live-security-metrics">

        <div class="live-metric-card">
            <div class="live-metric-icon normal">
                <i class="bi bi-shield-check"></i>
            </div>

            <div>
                <div class="live-metric-label">
                    Normal Behaviour
                </div>

                <div class="live-metric-value"
                     id="normalBehaviourCount">
                    0
                </div>
            </div>
        </div>


        <div class="live-metric-card">
            <div class="live-metric-icon suspicious">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <div>
                <div class="live-metric-label">
                    Suspicious Behaviour
                </div>

                <div class="live-metric-value"
                     id="suspiciousBehaviourCount">
                    0
                </div>
            </div>
        </div>


        <div class="live-metric-card">
            <div class="live-metric-icon total">
                <i class="bi bi-cpu"></i>
            </div>

            <div>
                <div class="live-metric-label">
                    Total AI Events
                </div>

                <div class="live-metric-value"
                     id="totalBehaviourCount">
                    0
                </div>
            </div>
        </div>

    </div>


    <div class="live-chart-shell">

        <div class="live-chart-topline">

            <div>
                <div class="live-chart-heading">
                    AI Behaviour Trend
                </div>

                <div class="live-chart-caption">
                    Real behaviour predictions stored by CyberShield
                </div>
            </div>

            <div class="live-chart-legend">

                <span>
                    <i class="legend-dot legend-normal"></i>
                    Normal Behaviour
                </span>

                <span>
                    <i class="legend-dot legend-suspicious"></i>
                    Suspicious Behaviour
                </span>

            </div>

        </div>


        <div class="monitoring-box">

            <canvas id="liveSecurityChart"></canvas>

        </div>

    </div>

</div>


{{-- =========================================================



     SECURITY ALERT VIEW BUTTON



    ========================================================= --}}







@php



   $unviewedAlerts = $securityAlerts;



@endphp







<div class="mt-3">







    <button



        type="button"



        id="viewSecurityAlertButton"



        class="btn btn-success position-relative w-100"



        style="



            border: 1px solid rgba(255,255,255,0.12);&#x20;



            padding: 13px 20px;



            border-radius: 10px;



            font-weight: 600;



           ">







        <i class="bi bi-shield-exclamation me-2"></i>







        View Security Alert







        @if($unviewedAlerts->count() > 0)







            <span



                class="position-absolute top-0 start-100 translate-middle



                       badge rounded-pill bg-danger"



                id="securityAlertBadge"



            >



                {{ $unviewedAlerts->count() }}



            </span>







        @endif







    </button>







</div>











{{-- =========================================================



     SECURITY ALERT CARDS



========================================================= --}}







<div



    id="securityAlertCards"



    class="mt-4"



    style="display:none;"



>







    @if($unviewedAlerts->count() > 0)







        <div class="row g-4">







            @foreach($unviewedAlerts as $alert)







                <div



                  class="col-md-6 security-alert-card"



                    id="security-alert-{{ $alert->id }}"



                >







                    <div



                        class="card h-100"



                        style="



                            background:#050505;



                            color:#ffffff;



                            border:1px solid rgba(255,255,255,0.12);



                            border-radius:14px;



                            box-shadow:0 8px 25px rgba(0,0,0,0.35);



                        "



                    >







                        <div class="card-body p-4">







                            <div class="d-flex justify-content-between align-items-center mb-3">







                                <h5



                                    class="mb-0"



                                    style="color:#ffffff;"



                                >



                                    <i class="bi bi-shield-exclamation text-danger me-2"></i>







                                    Security Alert Details



                                </h5>







                                <span



                                    class="badge bg-danger"



                                >



                                    {{ $alert->sensitivity_level ?? 'High' }}



                                </span>







                            </div>











                            <div class="mb-2">







                                <strong>Employee:</strong>







                                <span class="text-light">







                                    {{ optional($alert->employee)->name ?? 'Unknown Employee' }}







                                </span>







                            </div>











                            <div class="mb-2">







                                <strong>Alert:</strong>







                                <span class="text-light">







                                    {{ $alert->alert_type ?? $alert->title ?? 'Security Alert' }}







                                </span>







                            </div>











                            <div class="mb-3">







                                <strong>Detected:</strong>







                                <span class="text-light">







                                    {{ optional($alert->created_at)->format('d M Y, h:i A') }}







                                </span>







                            </div>











                            <div class="mb-3">







                                <strong>AI Analysis:</strong>







                                <p



                                    class="mt-1 mb-0"



                                    style="color:#d0d0d0;"



                                >







                                    {{ $alert->description



                                        ?? $alert->analysis



                                        ?? 'Unusual security behaviour was detected.' }}







                                </p>







                            </div>











                            <div class="mb-4">







                                <strong>Recommendation:</strong>







                                <p



                                    class="mt-1 mb-0"



                                    style="color:#d0d0d0;"



                                >







                                    {{ $alert->recommendation



                                        ?? 'Review the employee’s recent activity.' }}







                                </p>







                            </div>











                            <form



                                method="POST"



                                action="{{ route('admin.ai.alert.viewed', $alert->id) }}"



                                class="viewed-alert-form"



                                data-alert-id="{{ $alert->id }}"



                            >







                                @csrf







                                <button



                                    type="button"



                                    class="btn btn-outline-success viewed-alert-btn  w-100"



                                      >







                                    <i class="bi bi-check-circle me-2"></i>







                                    Viewed







                                </button>







                            </form>







                        </div>







                    </div>







                </div>







            @endforeach







        </div>







    @else







        <div



            class="card"



            style="



                background:#050505;



                color:#ffffff;



                border:1px solid rgba(255,255,255,0.12);



                border-radius:14px;



            "



        >







            <div class="card-body text-center py-5">







                <i



                    class="bi bi-shield-check"



                    style="



                        font-size:45px;



                        color:#28a745;



                    "



                ></i>







                <h5



                    class="mt-3"



                    style="color:#ffffff;"



                >



                    No Security Alerts Today



                </h5>







                <p



                    class="mb-0"



                    style="color:#aaaaaa;"



                >



                    No security alerts are currently waiting for your review.



                </p>







            </div>







        </div>







    @endif







</div>







    {{-- =========================================================



     RECENT SECURITY ALERTS



    ========================================================= --}}



        <a href="{{ route('admin.audit.logs') }}"



        class="text-decoration-none text-dark">







            <div class="card border-0 shadow-sm mt-4 mb-5 recent-security-findings-card">







                <div class="card-header bg-white py-3">







                    <div class="d-flex justify-content-between align-items-center">







                        <div>







                            <h5 class="fw-bold mb-1">







                                <i class="bi bi-shield-exclamation text-danger"></i>







                                Recent Security Findings







                            </h5>







                            <small class="text-muted">







                                Latest security findings detected by CyberShield.







                            </small>







                        </div>







                        <span class="badge bg-danger">







                            {{ $activeAlerts }} Active







                        </span>







                    </div>







                </div>











        <div class="card-body p-0">







            @if($alerts->count() > 0)







                <div class="table-responsive">







                    <table



                        class="table table-hover align-middle mb-0"



                        id="securityFindingsTable"



                    >







                        <thead class="table-light">







                            <tr>







                                <th class="px-4">



                                    Employee



                                </th>







                                <th>



                                    Alert



                                </th>







                                <th>



                                    Risk Level



                                </th>







                                <th>



                                    Status



                                </th>







                                <th>



                                    Date



                                </th>







                            </tr>







                        </thead>











                        <tbody id="securityFindingsBody">







                            @foreach($alerts as $alert)







                                <tr class="security-alert-row">







                                    {{-- EMPLOYEE --}}



                                    <td class="px-4">







                                        @if($alert->employee)







                                            {{ $alert->employee->name }}







                                        @else







                                            Unknown Employee







                                        @endif







                                    </td>











                                    {{-- ALERT --}}



                                    <td>







                                        {{ $alert->alert_type ?? 'Security Finding' }}







                                    </td>











                                    {{-- RISK LEVEL --}}



                                    <td>







                                        @php







                                            $risk = strtolower(



                                                (string) $alert->sensitivity_level



                                            );







                                        @endphp











                                        @if(in_array($risk, ['high', 'critical']))







                                            <span class="badge bg-danger">







                                                {{ ucfirst($alert->sensitivity_level) }}







                                            </span>







                                        @elseif($risk === 'medium')







                                            <span class="badge bg-warning text-dark">







                                                Medium







                                            </span>







                                        @else







                                            <span class="badge bg-success">







                                                {{ ucfirst($alert->sensitivity_level ?? 'Low') }}







                                            </span>







                                        @endif







                                    </td>











                                    {{-- STATUS --}}



                                    <td>







                                        {{ ucfirst($alert->status ?? 'Unknown') }}







                                    </td>











                                    {{-- DATE ONLY --}}



                                    <td>







                                        {{ $alert->created_at



                                            ? $alert->created_at->format('d M Y')



                                            : '-' }}







                                    </td>







                                </tr>







                            @endforeach







                        </tbody>







                    </table>







                </div>











                {{-- =================================================



                    PAGINATION



                ================================================== --}}







                <div



                    class="security-pagination-wrapper px-4 py-3"



                    id="securityPaginationWrapper"



                >







                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">







                        <small



                            class="text-muted"



                            id="securityPaginationInfo"



                        ></small>











                        <nav aria-label="Security findings pagination">







                            <ul



                                class="pagination pagination-sm mb-0"



                                id="securityPagination"



                            ></ul>







                        </nav>







                    </div>







                </div>











            @else







                <div class="text-center py-5">







                    <i



                        class="bi bi-shield-check text-success"



                        style="font-size:60px;"



                    ></i>







                    <h5 class="fw-bold mt-3">







                        No Security Findings







                    </h5>







                    <p class="text-muted mb-0">







                        No security alerts have been recorded yet.







                    </p>







                </div>







            @endif







          </div>







    </div>







</a>











{{-- =============================================================



     CSS



============================================================= --}}







<style>







/* =============================================================
   LIVE SECURITY MONITORING - CYBERSHIELD DASHBOARD STYLE
============================================================= */

.live-security-panel {
    background: linear-gradient(145deg, #0d1a30 0%, #10213d 55%, #0d1a30 100%);
    border: 1px solid #294263;
    border-radius: 18px;
    padding: 20px;
    box-shadow: 0 16px 34px rgba(0,0,0,.18);
}

.live-security-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 18px;
}

.live-security-title {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #f8fbff;
    font-size: 18px;
    font-weight: 800;
}

.live-security-title-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(79,140,255,.14);
    border: 1px solid rgba(79,140,255,.24);
    color: #69a0ff;
    font-size: 17px;
}

.live-security-subtitle {
    margin-top: 6px;
    color: #90a6c5;
    font-size: 13px;
    font-weight: 500;
}

.live-range-pill,
.live-monitoring-pill {
    min-height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    padding: 7px 11px;
    font-size: 12px;
    font-weight: 700;
}

.live-range-pill {
    color: #b9c8dc;
    background: #132540;
    border: 1px solid #2b4465;
}

.live-monitoring-pill {
    color: #dcffec;
    background: rgba(25,184,102,.12);
    border: 1px solid rgba(36,211,125,.26);
}

.live-monitoring-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #30d17c;
    box-shadow: 0 0 10px rgba(48,209,124,.75);
    margin-right: 7px;
}

.live-security-metrics {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 12px;
    margin-bottom: 16px;
}

.live-metric-card {
    min-height: 76px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 14px;
    border-radius: 13px;
    background: rgba(9,23,42,.72);
    border: 1px solid #29415f;
}

.live-metric-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    font-size: 20px;
}

.live-metric-icon.normal {
    color: #54a0ff;
    background: rgba(54,137,255,.13);
}

.live-metric-icon.suspicious {
    color: #ff9f43;
    background: rgba(255,159,67,.12);
}

.live-metric-icon.total {
    color: #52d7c7;
    background: rgba(82,215,199,.12);
}

.live-metric-label {
    color: #8fa5c2;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 2px;
}

.live-metric-value {
    color: #ffffff;
    font-size: 24px;
    line-height: 1;
    font-weight: 800;
}

.live-chart-shell {
    background: #09172a;
    border: 1px solid #29415f;
    border-radius: 15px;
    padding: 16px;
}

.live-chart-topline {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 10px;
}

.live-chart-heading {
    color: #f4f8ff;
    font-size: 14px;
    font-weight: 800;
}

.live-chart-caption {
    color: #7289a8;
    font-size: 11px;
    margin-top: 2px;
}

.live-chart-legend {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    color: #a8bad1;
    font-size: 11px;
    font-weight: 600;
}

.live-chart-legend span {
    display: inline-flex;
    align-items: center;
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 6px;
}

.legend-normal {
    background: #3f8cff;
    box-shadow: 0 0 8px rgba(63,140,255,.55);
}

.legend-suspicious {
    background: #ff9f43;
    box-shadow: 0 0 8px rgba(255,159,67,.45);
}

.monitoring-box {
    height: 340px;
    padding: 4px 2px 0;
    background: transparent !important;
    border: 0 !important;
    border-radius: 0;
}

#liveSecurityChart {
    width: 100% !important;
    height: 100% !important;
}

@media (max-width: 900px) {
    .live-security-metrics {
        grid-template-columns: 1fr;
    }

    .live-security-header,
    .live-chart-topline {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* =========================================================



   SECURITY ALERT SECTION



========================================================= */







.security-alert-section {



    background: #000;



    border: 1px solid #202020;



    border-radius: 18px;



    padding: 24px;



    color: #fff;



}











/* HEADER */







.security-alert-header {



    display: flex;



    align-items: center;



    justify-content: space-between;



    gap: 20px;



    margin-bottom: 20px;



}











.security-alert-header h4 {



    margin: 0;



    color: #fff;



    font-weight: 700;



}











.security-alert-header h4 i {



    color: #ff3344;



}











.security-alert-header p {



    margin: 6px 0 0;



    color: #aaa;



}











/* VIEW ALERT BUTTON */







.view-security-alert-btn {



    border: 1px solid #555;



    background: #151515;



    color: #fff;



    border-radius: 10px;



    padding: 12px 18px;



    font-weight: 700;



    cursor: pointer;



    transition: .2s;



}











.view-security-alert-btn:hover {



    background: #222;



}











.view-security-alert-btn.has-alert {



    background: #dc2638;



    border-color: #dc2638;



    color: #fff;



}











.view-security-alert-btn.has-alert:hover {



    background: #b91d2d;



}











.alert-count {



    display: inline-flex;



    align-items: center;



    justify-content: center;







    min-width: 24px;



    height: 24px;







    margin-left: 7px;







    border-radius: 50%;







    background: #fff;



    color: #dc2638;







    font-size: 12px;



    font-weight: 800;



}











/* =========================================================



   ALERT GRID



========================================================= */







.security-alert-grid {



    display: grid;







    grid-template-columns:



        repeat(2, minmax(0, 1fr));







    gap: 28px;







    margin-top: 20px;



}











/* =========================================================



   ALERT CARD



========================================================= */







.security-alert-card {







    background: #080808;







    border: 1px solid #292929;







    border-left: 4px solid #dc2638;







    border-radius: 14px;







    padding: 20px;







    color: #fff;







    box-shadow:



        0 8px 25px rgba(0, 0, 0, .35);







    transition: .2s;



}











.security-alert-card:hover {



    border-color: #444;



    transform: translateY(-2px);



}











/* CARD HEADER */







.security-alert-card-header {







    display: flex;







    align-items: center;







    justify-content: space-between;







    gap: 10px;







    margin-bottom: 18px;



}











.security-alert-card-header h5 {







    margin: 0;







    color: #fff;







    font-weight: 700;







}











.security-alert-card-header h5 i {







    color: #ff3344;







    margin-right: 7px;







}











/* UNVIEWED */







.unviewed-badge {







    background: rgba(220, 38, 56, .15);







    color: #ff5b68;







    border: 1px solid rgba(220, 38, 56, .4);







    padding: 5px 10px;







    border-radius: 20px;







    font-size: 11px;







    font-weight: 700;







}











/* =========================================================



   DETAILS



========================================================= */







.security-alert-details {







    display: flex;







    flex-direction: column;







    gap: 9px;







}











.alert-detail-row {







    display: grid;







    grid-template-columns: 100px 1fr;







    gap: 10px;







}











.alert-detail-row span {







    color: #888;







    font-size: 14px;







}











.alert-detail-row strong {







    color: #fff;







    font-size: 14px;







}











/* =========================================================



   RISK



========================================================= */







.risk-badge {







    display: inline-flex;







    width: fit-content;







    padding: 4px 10px;







    border-radius: 20px;







    font-size: 12px;







    font-weight: 700;







}











.risk-high {







    background: #dc2638;







    color: #fff;







}











.risk-medium {







    background: #f5b400;







    color: #111;







}











.risk-low {







    background: #198754;







    color: #fff;







}











/* =========================================================



   AI ANALYSIS



========================================================= */







.ai-alert-analysis {







    display: grid;







    grid-template-columns: 1fr 1fr;







    gap: 15px;







    margin-top: 18px;







    padding: 14px;







    background: #111;







    border: 1px solid #222;







    border-radius: 10px;







}











.ai-alert-analysis strong {







    display: block;







    color: #4da3ff;







    font-size: 13px;







    margin-bottom: 6px;







}











.ai-alert-analysis strong i {







    margin-right: 5px;







}











.ai-alert-analysis p {







    margin: 0;







    color: #ccc;







    font-size: 13px;







    line-height: 1.5;







}











/* =========================================================



   VIEWED BUTTON



========================================================= */







.security-alert-actions {







    display: flex;







    justify-content: flex-end;







    margin-top: 15px;







}











.viewed-alert-btn {







    border: 1px solid #444;







    background: #111;







    color: #fff;







    border-radius: 8px;







    padding: 8px 15px;







    font-weight: 600;







    cursor: pointer;







    transition: .2s;







}











.viewed-alert-btn:hover {







    background: #00FF00;







    border-color: #00FF00;







}











/* =========================================================



   NO ALERT



========================================================= */







.no-security-alert {







    text-align: center;







    padding: 35px 20px;







    color: #777;







    font-size: 15px;







}











.no-security-alert i {







    color: #198754;







    margin-right: 7px;







}











/* =========================================================



   MOBILE



========================================================= */







@media (max-width: 900px) {







    .security-alert-grid {







        grid-template-columns: 1fr;







    }







}











@media (max-width: 600px) {







    .security-alert-header {







        flex-direction: column;







        align-items: stretch;







    }











    .view-security-alert-btn {







        width: 100%;







    }











    .ai-alert-analysis {







        grid-template-columns: 1fr;







    }







}











/* =============================================================



   AI GENERATED REPORT CARDS



============================================================= */







.report-card {



    display: block;



    min-height: 150px;



    padding: 22px 18px;



    border: 1px solid #dbe3ef;



    border-radius: 10px;



    background: #ffffff;



    text-align: center;



    transition: all 0.2s ease;



}







.report-card:hover {



    transform: translateY(-2px);



    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);



}







.report-card-icon {



    font-size: 30px;



    margin-bottom: 10px;



}







.report-card-title {



    font-size: 17px;



    font-weight: 600;



    margin-bottom: 6px;



}







.report-card-description {



    font-size: 13px;



    color: #6c757d;



    line-height: 1.4;



}







.report-card-blue {



    border-color: #2f6fed;



    color: #2f6fed;



}







.report-card-blue .report-card-icon {



    color: #2f6fed;



}







.report-card-red {



    border-color: #dc3545;



    color: #dc3545;



}







.report-card-red .report-card-icon {



    color: #dc3545;



}







.report-card-green {



    border-color: #198754;



    color: #198754;



}







.report-card-green .report-card-icon {



    color: #198754;



}







    /* =========================================================



    SECURITY FINDINGS PAGINATION



    ========================================================= */







    .security-pagination-wrapper {



        background: #ffffff;



        border-top: 1px solid #e5e7eb;



    }







    #securityPagination {



        display: flex;



        align-items: center;



        gap: 4px;



    }







    #securityPagination .page-item .page-link {



        border-radius: 8px;



        border: 1px solid #dee2e6;



        color: #2563eb;



        min-width: 34px;



        height: 34px;







        display: flex;



        align-items: center;



        justify-content: center;







        font-size: 13px;



        font-weight: 600;







        padding: 0 10px;







        transition: all 0.2s ease;



    }







    #securityPagination .page-item .page-link:hover {



        background: #eff6ff;



        border-color: #2563eb;



        color: #1d4ed8;



    }







    #securityPagination .page-item.active .page-link {



        background: #2563eb;



        border-color: #2563eb;



        color: white;



    }







    #securityPagination .page-item.disabled .page-link {



        color: #adb5bd;



        background: #f8f9fa;



        border-color: #dee2e6;



        cursor: not-allowed;



    }







    .security-alert-row {



        transition: background-color 0.2s ease;



    }







</style>


<style>
/* ============================================================
   CYBERSHIELD APP THEME OVERRIDE
   Keeps all existing functionality; changes visual colours only.
============================================================ */

:root {
    --cs-card: #101a2d;
    --cs-card-2: #13213a;
    --cs-card-hover: #182a48;
    --cs-border: #2b3f63;
    --cs-text: #f4f7fc;
    --cs-muted: #9fb0ca;
    --cs-primary: #4f8cff;
}

/* Summary cards */
.ai-summary-card {
    background: var(--cs-card) !important;
    border: 1px solid var(--cs-border) !important;
    box-shadow: 0 10px 28px rgba(0, 0, 0, .16) !important;
}

.ai-summary-card .summary-label {
    color: var(--cs-muted) !important;
}

.ai-summary-card .summary-number {
    color: var(--cs-text) !important;
}

.ai-summary-card .summary-number.text-danger {
    color: #ff5d6c !important;
}

.ai-summary-card .summary-description {
    color: var(--cs-muted) !important;
}

.ai-summary-icon.blue {
    background: rgba(79, 140, 255, .14) !important;
    color: #69a0ff !important;
    border: 1px solid rgba(79, 140, 255, .20);
}

.ai-summary-icon.red {
    background: rgba(255, 93, 108, .12) !important;
    color: #ff6675 !important;
    border: 1px solid rgba(255, 93, 108, .18);
}

/* AI Generated Reports wrapper */
.ai-reports-card {
    background: var(--cs-card) !important;
    border: 1px solid var(--cs-border) !important;
    box-shadow: 0 10px 28px rgba(0, 0, 0, .16) !important;
}

.ai-reports-card > .card-header.bg-white {
    background: var(--cs-card) !important;
    border-bottom: 1px solid var(--cs-border) !important;
    color: var(--cs-text) !important;
}

.ai-reports-card > .card-header h5 {
    color: var(--cs-text) !important;
}

.ai-reports-card > .card-header .text-muted,
.ai-reports-card > .card-header small {
    color: var(--cs-muted) !important;
}

.ai-reports-card > .card-body {
    background: var(--cs-card) !important;
}

/* Individual report cards */
.ai-report-grid .report-card {
    background: var(--cs-card-2) !important;
    border: 1px solid var(--cs-border) !important;
    color: var(--cs-text) !important;
    box-shadow: none !important;
}

.ai-report-grid .report-card:hover {
    background: var(--cs-card-hover) !important;
    border-color: #4f8cff !important;
    box-shadow: 0 10px 24px rgba(0, 0, 0, .20) !important;
}

.ai-report-grid .report-card-blue {
    background: #14284b !important;
    border-color: #4f8cff !important;
}

.ai-report-grid .report-card-title {
    color: var(--cs-text) !important;
}

.ai-report-grid .report-card-description {
    color: var(--cs-muted) !important;
}

/* Live Security Monitoring main card */
.container-fluid > .card.border-0.shadow-sm.mb-4:not(.ai-reports-card) {
    background: var(--cs-card) !important;
    border: 1px solid var(--cs-border) !important;
    box-shadow: 0 10px 28px rgba(0, 0, 0, .16) !important;
}

.container-fluid > .card.border-0.shadow-sm.mb-4:not(.ai-reports-card) > .card-header.bg-white {
    background: var(--cs-card) !important;
    border-bottom: 1px solid var(--cs-border) !important;
}

.container-fluid > .card.border-0.shadow-sm.mb-4:not(.ai-reports-card) > .card-header h5 {
    color: var(--cs-text) !important;
}

.container-fluid > .card.border-0.shadow-sm.mb-4:not(.ai-reports-card) > .card-header .text-muted,
.container-fluid > .card.border-0.shadow-sm.mb-4:not(.ai-reports-card) > .card-header small {
    color: var(--cs-muted) !important;
}

.container-fluid > .card.border-0.shadow-sm.mb-4:not(.ai-reports-card) > .card {
    background: var(--cs-card) !important;
    border: 0 !important;
}

.container-fluid > .card.border-0.shadow-sm.mb-4:not(.ai-reports-card) > .card > .card-body {
    background: var(--cs-card) !important;
}

/* Keep graph dark, but match CyberShield blue/navy instead of pure black */
.monitoring-box {
    background: #0b1527 !important;
    border: 1px solid var(--cs-border) !important;
}

/* Recent Security Findings */
.recent-security-findings-card {
    background: var(--cs-card) !important;
    border: 1px solid var(--cs-border) !important;
    overflow: hidden;
}

.recent-security-findings-card .card-header.bg-white {
    background: var(--cs-card) !important;
    border-bottom: 1px solid var(--cs-border) !important;
}

.recent-security-findings-card .card-header h5 {
    color: var(--cs-text) !important;
}

.recent-security-findings-card .card-header .text-muted,
.recent-security-findings-card .card-header small {
    color: var(--cs-muted) !important;
}

.recent-security-findings-card .card-body {
    background: var(--cs-card) !important;
}

.recent-security-findings-card .table {
    --bs-table-bg: transparent;
    --bs-table-color: #dce7f7;
    --bs-table-border-color: #263a59;
    --bs-table-hover-bg: #182844;
    --bs-table-hover-color: #ffffff;
    color: #dce7f7 !important;
    margin-bottom: 0;
}

.recent-security-findings-card .table thead th {
    background: #13213a !important;
    color: #aebdd2 !important;
    border-color: #263a59 !important;
}

.recent-security-findings-card .table tbody td {
    color: #dce7f7 !important;
    border-color: #263a59 !important;
}

/* Make Bootstrap muted text readable on dark cards */
.ai-summary-card .text-muted,
.ai-reports-card .text-muted,
.recent-security-findings-card .text-muted {
    color: var(--cs-muted) !important;
}

/* Keep page's status colours meaningful */
.text-primary {
    color: #5b93ff !important;
}

@media (max-width: 767px) {
    .ai-summary-card,
    .ai-reports-card,
    .recent-security-findings-card {
        border-radius: 14px !important;
    }
}
</style>
















{{-- =============================================================



     BOOTSTRAP ICONS



============================================================= --}}







<link



    rel="stylesheet"



    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"



>











<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>











<script>











document.addEventListener('DOMContentLoaded', function () {







    /* =========================================================



    REAL AI ASSISTANT HEALTH STATUS



    ========================================================= */







    const aiAssistantStatus =



        document.getElementById('aiAssistantStatus');







    const aiAssistantStatusDot =



        document.getElementById('aiAssistantStatusDot');







    const aiAssistantStatusText =



        document.getElementById('aiAssistantStatusText');











    async function checkAiAssistantStatus() {







        if (!aiAssistantStatus ||



            !aiAssistantStatusDot ||



            !aiAssistantStatusText) {







            return;



        }







        try {







            const response = await fetch(



                "{{ url('/ai-health') }}",



                {



                    method: 'GET',



                    headers: {



                        'Accept': 'application/json'



                    },



                    cache: 'no-store'



                }



            );







            const data = await response.json();







            if (



                response.ok &&



                data.success === true



            ) {







                aiAssistantStatus.classList.remove(



                    'bg-secondary',



                    'bg-danger'



                );







                aiAssistantStatus.classList.add(



                    'bg-success'



                );







                aiAssistantStatusDot.className =



                    'bi bi-circle-fill me-1';







                aiAssistantStatusDot.style.fontSize =



                    '8px';







                aiAssistantStatusText.textContent =



                    'AI Assistant Online';







            } else {







                throw new Error(



                    'AI service unavailable'



                );







            }







        } catch (error) {







            console.error(



                'AI health check failed:',



                error



            );







            aiAssistantStatus.classList.remove(



                'bg-secondary',



                'bg-success'



            );







            aiAssistantStatus.classList.add(



                'bg-danger'



            );







            aiAssistantStatusDot.className =



                'bi bi-circle-fill me-1';







            aiAssistantStatusDot.style.fontSize =



                '8px';







            aiAssistantStatusText.textContent =



                'AI Assistant Offline';



        }



    }











    /*



    * Check immediately when page loads.



    */



    checkAiAssistantStatus();











    /*



    * Check again every 30 seconds.



    */



    setInterval(



        checkAiAssistantStatus,



        30000



    );







    /* =========================================================
       LIVE SECURITY GRAPH
    ========================================================= */

    const liveChartCanvas =
        document.getElementById('liveSecurityChart');

    if (!liveChartCanvas || typeof Chart === 'undefined') {
        return;
    }

    const normalBehaviourCount =
        document.getElementById('normalBehaviourCount');

    const suspiciousBehaviourCount =
        document.getElementById('suspiciousBehaviourCount');

    const totalBehaviourCount =
        document.getElementById('totalBehaviourCount');


    let graphLabels =
        @json($graphLabels ?? []);

    let normalBehaviour =
        @json($normalBehaviour ?? []);

    let suspiciousBehaviour =
        @json($suspiciousBehaviour ?? []);


    if (!Array.isArray(graphLabels)) {
        graphLabels = [];
    }

    if (!Array.isArray(normalBehaviour)) {
        normalBehaviour = [];
    }

    if (!Array.isArray(suspiciousBehaviour)) {
        suspiciousBehaviour = [];
    }


    function updateBehaviourCounters() {

        const normalTotal =
            normalBehaviour.reduce(
                (sum, value) => sum + Number(value || 0),
                0
            );

        const suspiciousTotal =
            suspiciousBehaviour.reduce(
                (sum, value) => sum + Number(value || 0),
                0
            );

        if (normalBehaviourCount) {
            normalBehaviourCount.textContent = normalTotal;
        }

        if (suspiciousBehaviourCount) {
            suspiciousBehaviourCount.textContent = suspiciousTotal;
        }

        if (totalBehaviourCount) {
            totalBehaviourCount.textContent =
                normalTotal + suspiciousTotal;
        }
    }


    updateBehaviourCounters();


    const chartContext =
        liveChartCanvas.getContext('2d');

    const normalGradient =
        chartContext.createLinearGradient(0, 0, 0, 340);

    normalGradient.addColorStop(
        0,
        'rgba(63, 140, 255, 0.34)'
    );

    normalGradient.addColorStop(
        1,
        'rgba(63, 140, 255, 0.01)'
    );


    const suspiciousGradient =
        chartContext.createLinearGradient(0, 0, 0, 340);

    suspiciousGradient.addColorStop(
        0,
        'rgba(255, 159, 67, 0.25)'
    );

    suspiciousGradient.addColorStop(
        1,
        'rgba(255, 159, 67, 0.01)'
    );


    const liveSecurityChart =
        new Chart(
            chartContext,
            {
                type: 'line',

                data: {
                    labels: graphLabels,

                    datasets: [
                        {
                            label: 'Normal Behaviour',
                            data: normalBehaviour,
                            borderColor: '#3f8cff',
                            backgroundColor: normalGradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.38,
                            pointRadius: 3,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#3f8cff',
                            pointBorderColor: '#dbeafe',
                            pointBorderWidth: 1.5
                        },

                        {
                            label: 'Suspicious Behaviour',
                            data: suspiciousBehaviour,
                            borderColor: '#ff9f43',
                            backgroundColor: suspiciousGradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.38,
                            pointRadius: 3,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#ff9f43',
                            pointBorderColor: '#fff1df',
                            pointBorderWidth: 1.5
                        }
                    ]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    animation: {
                        duration: 450
                    },

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            backgroundColor: '#0b1628',
                            titleColor: '#ffffff',
                            bodyColor: '#d8e5f7',
                            borderColor: '#324b6e',
                            borderWidth: 1,
                            padding: 11,
                            displayColors: true
                        }
                    },

                    scales: {
                        x: {
                            ticks: {
                                color: '#7f96b5',
                                maxRotation: 0,
                                autoSkip: true,
                                font: {
                                    size: 10
                                }
                            },

                            border: {
                                display: false
                            },

                            grid: {
                                color: 'rgba(116,146,184,0.10)',
                                drawBorder: false
                            }
                        },

                        y: {
                            beginAtZero: true,

                            ticks: {
                                color: '#7f96b5',
                                precision: 0,
                                stepSize: 1,
                                font: {
                                    size: 10
                                }
                            },

                            border: {
                                display: false
                            },

                            grid: {
                                color: 'rgba(116,146,184,0.12)',
                                drawBorder: false
                            }
                        }
                    }
                }
            }
        );


/* =========================================================

       LIVE UPDATE - REAL DATABASE POLLING

    ========================================================= */



    async function refreshLiveSecurityGraph() {



        try {



            const response = await fetch(

                "{{ route('admin.ai.live.data') }}",

                {

                    method: 'GET',

                    headers: {

                        'Accept': 'application/json',

                        'X-Requested-With': 'XMLHttpRequest'

                    },

                    credentials: 'same-origin'

                }

            );



            if (!response.ok) {

                throw new Error(

                    'Unable to retrieve live security data.'

                );

            }



            const data = await response.json();



            if (!data.success) {

                return;

            }



            graphLabels =

                Array.isArray(data.labels)

                    ? data.labels

                    : [];



            normalBehaviour =

                Array.isArray(data.normalBehaviour)

                    ? data.normalBehaviour

                    : [];



            suspiciousBehaviour =

                Array.isArray(data.suspiciousBehaviour)

                    ? data.suspiciousBehaviour

                    : [];



            liveSecurityChart.data.labels =

                graphLabels;



            liveSecurityChart.data.datasets[0].data =

                normalBehaviour;



            liveSecurityChart.data.datasets[1].data =

                suspiciousBehaviour;



            updateBehaviourCounters();

            liveSecurityChart.update();



            console.log(

                'Live security graph updated:',

                data.updatedAt

            );



        } catch (error) {



            console.error(

                'Live security graph error:',

                error

            );



        }

    }



    /* First refresh immediately */

    refreshLiveSecurityGraph();



    /* Refresh from Laravel database every 10 seconds */

    setInterval(

        refreshLiveSecurityGraph,

        10000

    );











/* =========================================================



   SECURITY ALERT VIEW SYSTEM



   ========================================================= */







const viewSecurityAlertButton =



    document.getElementById('viewSecurityAlertButton');







const securityAlertCards =



    document.getElementById('securityAlertCards');







const noSecurityAlertMessage =



    document.getElementById('noSecurityAlertMessage');











/* =========================================================



   RESTORE ALERT SECTION AFTER PAGE REFRESH



   ========================================================= */







if (securityAlertCards && sessionStorage.getItem('securityAlertsOpen') === 'true') {







    securityAlertCards.style.display = 'block';







}











/* =========================================================



   VIEW / CLOSE SECURITY ALERTS



   ========================================================= */







if (viewSecurityAlertButton) {







    viewSecurityAlertButton.addEventListener('click', function () {







        const cards =



            securityAlertCards



                ?.querySelectorAll('.security-alert-card');











        /* No alerts available */



        if (!cards || cards.length === 0) {







            if (noSecurityAlertMessage) {



                noSecurityAlertMessage.style.display = 'block';



            }







            return;



        }











        /* =====================================================



           IF ALERTS ARE CURRENTLY OPEN → CLOSE THEM



           ===================================================== */







        if (securityAlertCards.style.display === 'block') {







            securityAlertCards.style.display = 'none';







            sessionStorage.removeItem('securityAlertsOpen');







            return;



        }











        /* =====================================================



           OPEN ALERTS



           ===================================================== */







        securityAlertCards.style.display = 'block';







        sessionStorage.setItem(



            'securityAlertsOpen',



            'true'



        );











        /* Scroll to alerts */







        setTimeout(function () {







            securityAlertCards.scrollIntoView({



                behavior: 'smooth',



                block: 'start'



            });







        }, 100);







    });







}







/* =========================================================



   MARK SECURITY ALERT AS VIEWED



========================================================= */







document



    .querySelectorAll('.viewed-alert-form')



    .forEach(function (form) {







        const button =



            form.querySelector('button');







        if (!button) {



            return;



        }







        button.addEventListener('click', function () {







            form.submit();







        });







    });







/* =========================================================



   SECURITY FINDINGS TABLE PAGINATION



========================================================= */







const securityRows = Array.from(



    document.querySelectorAll('.security-alert-row')



);







const securityPagination =



    document.getElementById('securityPagination');







const securityPaginationInfo =



    document.getElementById('securityPaginationInfo');







const securityPaginationWrapper =



    document.getElementById('securityPaginationWrapper');







const rowsPerPage = 5;







let currentSecurityPage = 1;







const totalSecurityRows = securityRows.length;







const totalSecurityPages = Math.ceil(



    totalSecurityRows / rowsPerPage



);











/* =========================================================



   DISPLAY SECURITY ROWS



========================================================= */







function displaySecurityRows() {







    const startIndex =



        (currentSecurityPage - 1) * rowsPerPage;







    const endIndex =



        startIndex + rowsPerPage;











    securityRows.forEach(function (row, index) {







        if (



            index >= startIndex &&



            index < endIndex



        ) {







            row.style.display = '';







        } else {







            row.style.display = 'none';







        }







    });











    updateSecurityPaginationInfo();







    buildSecurityPagination();







}











/* =========================================================



   PAGINATION INFORMATION



========================================================= */







function updateSecurityPaginationInfo() {







    if (!securityPaginationInfo) {



        return;



    }











    const start =



        totalSecurityRows === 0



            ? 0



            : ((currentSecurityPage - 1) * rowsPerPage) + 1;











    const end =



        Math.min(



            currentSecurityPage * rowsPerPage,



            totalSecurityRows



        );











    securityPaginationInfo.textContent =



        'Showing ' +



        start +



        ' to ' +



        end +



        ' of ' +



        totalSecurityRows +



        ' findings';







}











/* =========================================================



   BUILD PAGINATION BUTTONS



========================================================= */







function buildSecurityPagination() {







    if (!securityPagination) {



        return;



    }











    securityPagination.innerHTML = '';











    /*



    If only one page exists,



    hide pagination.



    */







    if (totalSecurityPages <= 1) {







        if (securityPaginationWrapper) {







            securityPaginationWrapper.style.display =



                'none';







        }







        return;







    }











    if (securityPaginationWrapper) {







        securityPaginationWrapper.style.display =



            'block';







    }











    /* PREVIOUS BUTTON */







    const previousItem =



        document.createElement('li');







    previousItem.className =



        'page-item' +



        (currentSecurityPage === 1



            ? ' disabled'



            : '');











    const previousLink =



        document.createElement('button');







    previousLink.type = 'button';







    previousLink.className =



        'page-link';







    previousLink.innerHTML =



        '<i class="bi bi-chevron-left"></i>';











    previousLink.addEventListener(



        'click',



        function () {







            if (currentSecurityPage > 1) {







                currentSecurityPage--;







                displaySecurityRows();







            }







        }



    );











    previousItem.appendChild(previousLink);







    securityPagination.appendChild(previousItem);











    /* PAGE NUMBERS */







    for (



        let page = 1;



        page <= totalSecurityPages;



        page++



    ) {







        const pageItem =



            document.createElement('li');











        pageItem.className =



            'page-item' +



            (



                page === currentSecurityPage



                    ? ' active'



                    : ''



            );











        const pageLink =



            document.createElement('button');











        pageLink.type = 'button';







        pageLink.className =



            'page-link';







        pageLink.textContent =



            page;











        pageLink.addEventListener(



            'click',



            function () {







                currentSecurityPage = page;







                displaySecurityRows();







            }



        );











        pageItem.appendChild(pageLink);







        securityPagination.appendChild(pageItem);







    }











    /* NEXT BUTTON */







    const nextItem =



        document.createElement('li');











    nextItem.className =



        'page-item' +



        (



            currentSecurityPage === totalSecurityPages



                ? ' disabled'



                : ''



        );











    const nextLink =



        document.createElement('button');











    nextLink.type = 'button';







    nextLink.className =



        'page-link';











    nextLink.innerHTML =



        '<i class="bi bi-chevron-right"></i>';











    nextLink.addEventListener(



        'click',



        function () {







            if (



                currentSecurityPage <



                totalSecurityPages



            ) {







                currentSecurityPage++;







                displaySecurityRows();







            }







        }



    );











    nextItem.appendChild(nextLink);







    securityPagination.appendChild(nextItem);







}











/* =========================================================



   START PAGINATION



========================================================= */







if (securityRows.length > 0) {







    displaySecurityRows();







}



});







</script>







@endsection


<style>
/* ============================================================
   CYBERSHIELD DARK PAGINATION FIX
============================================================ */
.recent-security-findings-card .security-pagination-wrapper,
#securityPaginationWrapper {
    background: #101a2d !important;
    border-top: 1px solid #2b3f63 !important;
    color: #dce7f7 !important;
}

#securityPaginationInfo {
    color: #9fb0ca !important;
}

#securityPagination .page-item .page-link {
    background: #13213a !important;
    border: 1px solid #2b3f63 !important;
    color: #8fb4ff !important;
    box-shadow: none !important;
}

#securityPagination .page-item .page-link:hover {
    background: #182a48 !important;
    border-color: #4f8cff !important;
    color: #ffffff !important;
}

#securityPagination .page-item.active .page-link {
    background: #2563eb !important;
    border-color: #3b82f6 !important;
    color: #ffffff !important;
}

#securityPagination .page-item.disabled .page-link {
    background: #0d1728 !important;
    border-color: #243653 !important;
    color: #5f718d !important;
    opacity: 1 !important;
}
</style>

