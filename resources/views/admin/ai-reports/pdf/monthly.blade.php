<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>CyberShield Monthly Security Report</title>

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

        .sub-title {
            font-size: 12px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 6px;
        }

        .paragraph {
            text-align: justify;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            border: 1px solid #ccc;
            padding: 7px;
        }

        .label {
            width: 28%;
            font-weight: bold;
            background: #f3f3f3;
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

        <h2>Monthly Security Report</h2>

        <p>
            AI Security Assistant Security Analysis
        </p>

        <p>
           Report Date:
            {{ $generatedAt->format('d M Y') }}
        </p>

    </div>


    {{-- =========================================================
         DOCUMENT CONTROL
    ========================================================== --}}

    <div class="section-title">
        1. Report Information
    </div>

    <table class="info-table">

        <tr>
            <td class="label">Report Type</td>
            <td>Monthly Security Report</td>
        </tr>

        <tr>
            <td class="label">Reporting Period</td>
            <td>
                {{ $start->format('d M Y') }}
                -
                {{ $end->format('d M Y') }}
            </td>
        </tr>

        <tr>
            <td class="label">Generated At</td>
            <td>
                {{ $generatedAt->format('d M Y') }}
            </td>
        </tr>

        <tr>
            <td class="label">System</td>
            <td>CyberShield AI Security Assistant</td>
        </tr>

    </table>


    {{-- =========================================================
         EXECUTIVE SUMMARY
    ========================================================== --}}

    <div class="section-title">
        2. Executive Summary
    </div>

    <p class="paragraph">

        During the reporting period from
        <strong>{{ $start->format('d M Y') }}</strong>
        to
        <strong>{{ $end->format('d M Y') }}</strong>,
        the CyberShield AI Security Assistant recorded
        <strong>{{ $statistics['total'] ?? 0 }}</strong>
        security finding(s) within the system. The findings were
        analysed according to their recorded security classification,
        current status, affected employee information and associated
        security event descriptions.

    </p>

    <p class="paragraph">

        The recorded findings consisted of
        <strong>{{ $statistics['high'] ?? 0 }}</strong>
        high or critical-risk finding(s),
        <strong>{{ $statistics['medium'] ?? 0 }}</strong>
        medium-risk finding(s), and
        <strong>{{ $statistics['low'] ?? 0 }}</strong>
        low-risk finding(s). High and critical-risk findings
        represented
        <strong>{{ $statistics['percentageHigh'] ?? 0 }}%</strong>
        of the findings recorded during the reporting period,
        while medium-risk and low-risk findings represented
        <strong>{{ $statistics['percentageMedium'] ?? 0 }}%</strong>
        and
        <strong>{{ $statistics['percentageLow'] ?? 0 }}%</strong>
        respectively.

    </p>

    <p class="paragraph">

        At the time this report was generated,
        <strong>{{ $statistics['active'] ?? 0 }}</strong>
        security finding(s) were recorded as active or pending.
        These findings require appropriate administrative attention
        according to their severity, status and associated security
        information. The purpose of this report is to provide the
        Administrator with a consolidated record of the security
        activity identified during the selected reporting period.

    </p>


    {{-- =========================================================
         SECURITY STATISTICS
    ========================================================== --}}

    <div class="section-title">
        3. Security Statistics
    </div>

    <table class="statistics">

        <tr>

            <td>
                <div class="stat-title">
                    Total Findings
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
                    Medium
                </div>

                <div class="stat-value warning">
                    {{ $statistics['medium'] ?? 0 }}
                </div>
            </td>

            <td>
                <div class="stat-title">
                    Low
                </div>

                <div class="stat-value success">
                    {{ $statistics['low'] ?? 0 }}
                </div>
            </td>

        </tr>

    </table>


    {{-- =========================================================
         RISK DISTRIBUTION
    ========================================================== --}}

    <div class="section-title">
        4. Risk Distribution
    </div>

    <p class="paragraph">

        The risk distribution provides an overview of the severity
        classification of security findings recorded during the
        reporting period. The classification is based on the risk
        level stored for each security alert in the CyberShield
        system.

    </p>

    <table class="info-table">

        <tr>
            <td class="label">High / Critical Risk</td>
            <td>
                {{ $statistics['high'] ?? 0 }}
                finding(s)
                ({{ $statistics['percentageHigh'] ?? 0 }}%)
            </td>
        </tr>

        <tr>
            <td class="label">Medium Risk</td>
            <td>
                {{ $statistics['medium'] ?? 0 }}
                finding(s)
                ({{ $statistics['percentageMedium'] ?? 0 }}%)
            </td>
        </tr>

        <tr>
            <td class="label">Low Risk</td>
            <td>
                {{ $statistics['low'] ?? 0 }}
                finding(s)
                ({{ $statistics['percentageLow'] ?? 0 }}%)
            </td>
        </tr>

        <tr>
            <td class="label">Active / Pending</td>
            <td>
                {{ $statistics['active'] ?? 0 }}
                finding(s)
            </td>
        </tr>

        <tr>
            <td class="label">Employees Affected</td>
            <td>
                {{ $statistics['employees'] ?? 0 }}
                employee(s)
            </td>
        </tr>

    </table>


    {{-- =========================================================
         SECURITY FINDINGS
    ========================================================== --}}

    <div class="section-title">
        5. Detailed Security Findings
    </div>

    <p class="paragraph">

        The following section provides the detailed security findings
        recorded during the reporting period. The information shown
        below is retrieved from the CyberShield security alert records
        and is presented without replacing or shortening the original
        security finding description.

    </p>

    @if($alerts->count() > 0)

        <table class="alerts">

            <thead>

                <tr>
                    <th style="width:4%;">#</th>
                    <th style="width:12%;">Date</th>
                    <th style="width:11%;">Risk</th>
                    <th style="width:15%;">Alert Type</th>
                    <th style="width:16%;">Employee</th>
                    <th style="width:42%;">Security Finding Description</th>
                </tr>

            </thead>

            <tbody>

                @foreach($alerts as $index => $alert)

                    @php
                        $risk = strtolower((string) $alert->sensitivity_level);

                        if ($risk === 'high' || $risk === 'critical') {
                            $riskClass = 'high';
                        } elseif ($risk === 'medium') {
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
                                {{ ucfirst($alert->sensitivity_level ?? 'Low') }}
                            </span>

                        </td>

                        <td>
                            {{ $alert->alert_type ?? 'Security Alert' }}
                        </td>

                        <td>

                            @if($alert->employee)
                                {{ $alert->employee->name }}
                            @else
                                Unknown Employee
                            @endif

                        </td>

                        <td>
                            {{ $alert->description ?? 'No description available.' }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <p class="paragraph">

            No security findings were recorded during the selected
            reporting period.

        </p>

    @endif


    {{-- =========================================================
         SECURITY ASSESSMENT
    ========================================================== --}}

    <div class="section-title">
        6. Security Assessment
    </div>

    <p class="paragraph">

        Based on the security findings recorded during the reporting
        period, CyberShield identified
        <strong>{{ $statistics['total'] ?? 0 }}</strong>
        security finding(s) requiring classification and monitoring.
        The presence of high or critical-risk findings indicates that
        certain recorded security events may require priority
        administrative review, while medium-risk findings require
        appropriate monitoring and follow-up based on their
        circumstances.

    </p>

    <p class="paragraph">

        Low-risk findings remain part of the overall security record
        and should not be disregarded, as repeated low-risk events
        may provide useful information when evaluating broader
        security activity. The Administrator should therefore
        consider the individual finding descriptions, affected
        employees, timestamps and current statuses when determining
        the appropriate response.

    </p>


    {{-- =========================================================
         RECOMMENDED ACTIONS
    ========================================================== --}}

    <div class="section-title">
        7. Recommended Administrative Actions
    </div>

    <div class="recommendation">

        <strong>1. Review high and critical-risk findings.</strong>

        High and critical-risk findings should receive priority
        administrative review to determine whether additional
        investigation, containment or corrective action is required.

    </div>

    <div class="recommendation">

        <strong>2. Monitor active and pending findings.</strong>

        Active and pending findings should be reviewed regularly
        until an appropriate security status or resolution has been
        recorded.

    </div>

    <div class="recommendation">

        <strong>3. Review affected employee activity.</strong>

        Where employee information is associated with a finding,
        the Administrator should review the relevant security event
        and determine whether additional controls or follow-up are
        necessary.

    </div>

    <div class="recommendation">

        <strong>4. Maintain security records.</strong>

        Security findings should remain properly documented so that
        historical activity can be used for future security analysis,
        auditing and administrative decision-making.

    </div>


    {{-- =========================================================
         CONCLUSION
    ========================================================== --}}

    <div class="section-title">
        8. Conclusion
    </div>

    <p class="paragraph">

        This Monthly Security Report provides a consolidated record
        of the security findings identified by the CyberShield AI
        Security Assistant during the reporting period from
        <strong>{{ $start->format('d M Y') }}</strong>
        to
        <strong>{{ $end->format('d M Y') }}</strong>.
        A total of
        <strong>{{ $statistics['total'] ?? 0 }}</strong>
        finding(s) were recorded, with the risk distribution and
        individual security findings documented within this report.

    </p>

    <p class="paragraph">

        The information contained in this report should be used by
        the Administrator as part of the organisation's security
        monitoring and decision-making process. Any required
        investigation, approval, rejection, containment or other
        corrective action should be determined based on the actual
        security circumstances associated with each finding.

    </p>
    {{-- =========================================================
         FOOTER
    ========================================================== --}}

    <div class="footer">
        CyberShield AI Security Assistant
        <br>

        Official Monthly Security Report

        <br>

        Report generated by the CyberShield system on
        {{ $generatedAt->format('d M Y') }}
    </div>

</body>
</html>