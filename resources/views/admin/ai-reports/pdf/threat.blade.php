<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>CyberShield Threat Security Report</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #222;
            line-height: 1.55;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: normal;
        }

        .header p {
            margin: 3px 0;
            color: #666;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            margin-top: 22px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #aaa;
        }

        .paragraph {
            text-align: justify;
            margin-bottom: 10px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            border: 1px solid #ccc;
            padding: 7px;
        }

        .label {
            width: 30%;
            font-weight: bold;
            background: #f3f3f3;
        }

        .statistics {
            width: 100%;
            border-collapse: collapse;
        }

        .statistics td {
            width: 25%;
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        .stat-title {
            font-size: 9px;
            color: #666;
        }

        .stat-value {
            font-size: 17px;
            font-weight: bold;
            margin-top: 4px;
        }

        .danger {
            color: #b02a37;
        }

        .warning {
            color: #997404;
        }

        .success {
            color: #146c43;
        }

        .alerts {
            width: 100%;
            border-collapse: collapse;
        }

        .alerts th {
            background: #343a40;
            color: white;
            border: 1px solid #222;
            padding: 6px;
            font-size: 8px;
            text-align: left;
        }

        .alerts td {
            border: 1px solid #ccc;
            padding: 6px;
            font-size: 8.5px;
            vertical-align: top;
        }

        .badge {
            font-weight: bold;
            padding: 3px 5px;
            font-size: 8px;
        }

        .high {
            background: #f8d7da;
            color: #842029;
        }

        .medium {
            background: #fff3cd;
            color: #664d03;
        }

        .low {
            background: #d1e7dd;
            color: #0f5132;
        }

        .recommendation {
            border-left: 3px solid #555;
            padding: 7px 10px;
            margin-bottom: 7px;
            background: #f7f7f7;
        }

        .footer {
            margin-top: 25px;
            padding-top: 8px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 8px;
            color: #777;
        }
    </style>
</head>

<body>

    {{-- =========================================================
         REPORT HEADER
    ========================================================== --}}

    <div class="header">

        <h1>CyberShield</h1>

        <h2>Threat Security Report</h2>

        <p>
            AI Security Assistant Threat Analysis
        </p>

        <p>
            Report Date:
            {{ $generatedAt->format('d M Y') }}
        </p>


    </div>


    {{-- =========================================================
         1. REPORT INFORMATION
    ========================================================== --}}

    <div class="section-title">
        1. Report Information
    </div>

    <table class="info-table">

        <tr>
            <td class="label">
                Report Type
            </td>

            <td>
                Threat Security Report
            </td>
        </tr>

        <tr>
            <td class="label">
                Analysis Scope
            </td>

            <td>
                High, Critical and Medium Risk Security Findings
            </td>
        </tr>

        <tr>
            <td class="label">
                Total Threat Findings
            </td>

            <td>
                {{ $statistics['total'] ?? 0 }}
            </td>
        </tr>

        <tr>
            <td class="label">
                Employees Affected
            </td>

            <td>
                {{ $statistics['employees'] ?? 0 }}
            </td>
        </tr>

        <tr>
            <td class="label">
                Report Generated
            </td>

            <td>
                {{ $generatedAt->format('d M Y') }}
            </td>
        </tr>

    </table>


    {{-- =========================================================
         2. EXECUTIVE SUMMARY
    ========================================================== --}}

    <div class="section-title">
        2. Executive Summary
    </div>

    <p class="paragraph">

        This Threat Security Report provides a consolidated analysis
        of security findings classified by the CyberShield AI Security
        Assistant as high, critical or medium risk. A total of
        <strong>{{ $statistics['total'] ?? 0 }}</strong>
        threat-related finding(s) are included within the current
        report scope.

    </p>

    <p class="paragraph">

        Of the findings included in this analysis,
        <strong>{{ $statistics['high'] ?? 0 }}</strong>
        were classified as high or critical risk and
        <strong>{{ $statistics['medium'] ?? 0 }}</strong>
        were classified as medium risk. High and critical-risk
        findings represent
        <strong>{{ $statistics['percentageHigh'] ?? 0 }}%</strong>
        of the findings included in this report, while medium-risk
        findings represent
        <strong>{{ $statistics['percentageMedium'] ?? 0 }}%</strong>.

    </p>

    <p class="paragraph">

        The purpose of this report is to provide the Administrator
        with a detailed record of identified threat-related security
        events. The individual findings contained in this document
        should be reviewed together with their recorded risk level,
        alert type, affected employee, timestamp, current status and
        complete security description before any administrative
        decision is made.

    </p>


    {{-- =========================================================
         3. THREAT STATISTICS
    ========================================================== --}}

    <div class="section-title">
        3. Threat Statistics
    </div>

    <table class="statistics">

        <tr>

            <td>

                <div class="stat-title">
                    Total Threat Findings
                </div>

                <div class="stat-value">
                    {{ $statistics['total'] ?? 0 }}
                </div>

            </td>

            <td>

                <div class="stat-title">
                    High / Critical
                </div>

                <div class="stat-value danger">
                    {{ $statistics['high'] ?? 0 }}
                </div>

            </td>

            <td>

                <div class="stat-title">
                    Medium Risk
                </div>

                <div class="stat-value warning">
                    {{ $statistics['medium'] ?? 0 }}
                </div>

            </td>

            <td>

                <div class="stat-title">
                    Active / Pending
                </div>

                <div class="stat-value">
                    {{ $statistics['active'] ?? 0 }}
                </div>

            </td>

        </tr>

    </table>


    {{-- =========================================================
         4. THREAT RISK DISTRIBUTION
    ========================================================== --}}

    <div class="section-title">
        4. Threat Risk Distribution
    </div>

    <p class="paragraph">

        The threat risk distribution identifies the severity of the
        security findings included in this report. High and critical
        findings are treated as priority security concerns because
        their recorded classification indicates a greater level of
        potential security significance. Medium-risk findings remain
        relevant to the organisation's security posture and should
        be monitored and reviewed according to the circumstances
        recorded for each event.

    </p>

    <table class="info-table">

        <tr>

            <td class="label">
                High / Critical Risk
            </td>

            <td>
                {{ $statistics['high'] ?? 0 }}
                finding(s)
                -
                {{ $statistics['percentageHigh'] ?? 0 }}%
            </td>

        </tr>

        <tr>

            <td class="label">
                Medium Risk
            </td>

            <td>
                {{ $statistics['medium'] ?? 0 }}
                finding(s)
                -
                {{ $statistics['percentageMedium'] ?? 0 }}%
            </td>

        </tr>

        <tr>

            <td class="label">
                Active / Pending Findings
            </td>

            <td>
                {{ $statistics['active'] ?? 0 }}
                finding(s)
            </td>

        </tr>

        <tr>

            <td class="label">
                Employees Affected
            </td>

            <td>
                {{ $statistics['employees'] ?? 0 }}
                employee(s)
            </td>

        </tr>

    </table>


    {{-- =========================================================
         5. DETAILED THREAT FINDINGS
    ========================================================== --}}

    <div class="section-title">
        5. Detailed Threat Findings
    </div>

    <p class="paragraph">

        The following table contains the individual security findings
        included within the threat analysis. The descriptions shown
        below are taken directly from the recorded security alert
        information. The original finding description is retained
        rather than being replaced with a shortened summary so that
        the report provides an accurate administrative record of the
        identified security events.

    </p>

    @if($alerts->count() > 0)

        <table class="alerts">

            <thead>

                <tr>

                    <th style="width:4%;">
                        #
                    </th>

                    <th style="width:12%;">
                        Date
                    </th>

                    <th style="width:11%;">
                        Risk
                    </th>

                    <th style="width:14%;">
                        Alert Type
                    </th>

                    <th style="width:15%;">
                        Employee
                    </th>

                    <th style="width:10%;">
                        Status
                    </th>

                    <th style="width:34%;">
                        Complete Threat Description
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($alerts as $index => $alert)

                    @php

                        $risk = strtolower(
                            (string) $alert->sensitivity_level
                        );

                        if (
                            $risk === 'high' ||
                            $risk === 'critical'
                        ) {

                            $riskClass = 'high';

                        } elseif (
                            $risk === 'medium'
                        ) {

                            $riskClass = 'medium';

                        } else {

                            $riskClass = 'low';

                        }

                    @endphp

                    <tr>

                        <td>
                            {{ $index + 1 }}
                        </td>

                        <td>

                            @if($alert->created_at)

                                {{ $alert->created_at->format('d M Y') }}

                            @else
                                N/A
                            @endif

                        </td>

                        <td>

                            <span class="badge {{ $riskClass }}">

                                {{ ucfirst($alert->sensitivity_level ?? 'Unknown') }}

                            </span>

                        </td>

                        <td>

                            {{ $alert->alert_type ?? 'Security Threat' }}

                        </td>

                        <td>

                            @if($alert->employee)

                                {{ $alert->employee->name }}

                            @else

                                Unknown Employee

                            @endif

                        </td>

                        <td>

                            {{ $alert->status ?? 'Unknown' }}

                        </td>

                        <td>

                            {{ $alert->description ?? 'No threat description available.' }}

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <p class="paragraph">

            No high, critical or medium-risk security findings were
            recorded in the current threat analysis scope.

        </p>

    @endif


    {{-- =========================================================
         6. THREAT ASSESSMENT
    ========================================================== --}}

    <div class="section-title">
        6. Threat Assessment
    </div>

    <p class="paragraph">

        The findings recorded in this report represent security events
        that have been classified above the low-risk level. The
        classification of each event should be considered together
        with the complete security description and associated system
        information. A high or critical classification should receive
        priority attention, while medium-risk events should be
        monitored and evaluated to determine whether further
        investigation or corrective action is necessary.

    </p>

    <p class="paragraph">

        Where multiple findings are associated with the same employee,
        alert type or recurring security activity, the Administrator
        should consider the relationship between those findings rather
        than assessing each event in isolation. Repeated or related
        findings may provide additional information regarding the
        organisation's overall threat exposure and may require
        additional administrative investigation.

    </p>


    {{-- =========================================================
         7. POTENTIAL SECURITY IMPACT
    ========================================================== --}}

    <div class="section-title">
        7. Potential Security Impact
    </div>

    <p class="paragraph">

         Security findings included in this report may indicate
        circumstances requiring further investigation to determine
        whether organisational information, employee accounts,
        documents or system resources could be exposed to security
        risks. The actual impact of each finding cannot be determined
        solely from its security classification and should therefore be
        assessed using the complete event information recorded by
        the CyberShield system.

    </p>

    <p class="paragraph">

        Findings that remain active or pending require particular
        attention because they have not yet reached a final recorded
        status. The Administrator should review the current status
        and supporting information associated with such findings and
        take appropriate action based on the organisation's security
        procedures.

    </p>


    {{-- =========================================================
         8. RECOMMENDED MITIGATION ACTIONS
    ========================================================== --}}

    <div class="section-title">
        8. Recommended Mitigation Actions
    </div>

    <div class="recommendation">

        <strong>
            1. Prioritise high and critical-risk findings.
        </strong>

        <br>

        High and critical-risk findings should be reviewed first by
        the Administrator to determine the appropriate response and
        whether additional investigation or containment is required.

    </div>

    <div class="recommendation">

        <strong>
            2. Investigate active and pending findings.
        </strong>

        <br>

        Findings that remain active or pending should be reviewed
        until an appropriate final status or administrative action
        has been recorded.

    </div>

    <div class="recommendation">

        <strong>
            3. Examine repeated security events.
        </strong>

        <br>

        Where multiple findings involve the same employee or similar
        security activity, the Administrator should examine the
        events collectively to determine whether a recurring pattern
        exists.

    </div>

    <div class="recommendation">

        <strong>
            4. Preserve complete security records.
        </strong>

        <br>

        The original descriptions, timestamps, security classification,
        statuses and associated employee information should be
        retained as part of the organisation's security audit trail.

    </div>

    <div class="recommendation">

        <strong>
            5. Reassess unresolved threats.
        </strong>

        <br>

        Security findings that remain unresolved should be reassessed
        periodically to determine whether their risk level or
        required administrative response has changed.

    </div>


    {{-- =========================================================
         9. CONCLUSION
    ========================================================== --}}

    <div class="section-title">
        9. Conclusion
    </div>

    <p class="paragraph">

        This Threat Security Report documents
        <strong>{{ $statistics['total'] ?? 0 }}</strong>
        high, critical or medium-risk security finding(s) identified
        within the CyberShield system. The findings include
        <strong>{{ $statistics['high'] ?? 0 }}</strong>
        high or critical-risk finding(s) and
        <strong>{{ $statistics['medium'] ?? 0 }}</strong>
        medium-risk finding(s), providing the Administrator with a
        consolidated view of the currently recorded threat-related
        security activity.

    </p>

    <p class="paragraph">

        The report should be used as an administrative security
        reference for reviewing identified threats, prioritising
        security findings and determining appropriate follow-up
        actions. Final decisions regarding investigation, mitigation,
        containment, approval, rejection or other administrative
        action should be based on the complete information associated
        with each individual security finding.

    </p>


    {{-- =========================================================
         FOOTER
    ========================================================== --}}

    <div class="footer">

        CyberShield AI Security Assistant

        <br>

        Official Threat Security Report

        <br>

        Generated automatically by the CyberShield system on
        {{ $generatedAt->format('d M Y') }}

    </div>

</body>
</html>