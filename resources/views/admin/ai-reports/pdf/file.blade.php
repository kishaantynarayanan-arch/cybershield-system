<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>File Security Report</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            font-size: 11px;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #162d55;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #162d55;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 10px;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            background: #162d55;
            color: #ffffff;
            padding: 8px 10px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table td {
            width: 25%;
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        .summary-label {
            display: block;
            color: #666;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .summary-value {
            display: block;
            font-size: 20px;
            font-weight: bold;
        }

        .total {
            color: #0d6efd;
        }

        .high {
            color: #dc3545;
        }

        .medium {
            color: #f0ad00;
        }

        .low {
            color: #198754;
        }

        .risk-table {
            width: 100%;
            border-collapse: collapse;
        }

        .risk-table th,
        .risk-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .risk-table th {
            background: #f3f4f6;
            text-align: left;
        }

        .risk-bar-container {
            width: 100%;
            height: 10px;
            background: #e9ecef;
        }

        .risk-bar-high {
            height: 10px;
            background: #dc3545;
        }

        .risk-bar-medium {
            height: 10px;
            background: #ffc107;
        }

        .risk-bar-low {
            height: 10px;
            background: #198754;
        }

        .findings-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        .findings-table th {
            background: #162d55;
            color: #ffffff;
            padding: 7px;
            border: 1px solid #162d55;
            text-align: left;
        }

        .findings-table td {
            padding: 7px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        .findings-table tr:nth-child(even) {
            background: #f8f9fa;
        }

        .badge {
            display: inline-block;
            padding: 3px 7px;
            font-size: 8px;
            font-weight: bold;
            border-radius: 4px;
        }

        .badge-high {
            background: #dc3545;
            color: #ffffff;
        }

        .badge-medium {
            background: #ffc107;
            color: #000000;
        }

        .badge-low {
            background: #198754;
            color: #ffffff;
        }

        .badge-status {
            background: #e9ecef;
            color: #333;
        }

        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            text-align: center;
            color: #777;
            font-size: 8px;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        .generated {
            text-align: right;
            color: #666;
            font-size: 9px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    {{-- =========================================================
         REPORT HEADER
    ========================================================== --}}

    <div class="header">

        <h1>CyberShield</h1>

        <div style="font-size: 16px; font-weight: bold; margin-top: 5px;">
            File Security Report
        </div>

        <p>
            File and document-related security findings detected by
            the AI Security Assistant.
        </p>

    </div>


    {{-- =========================================================
         GENERATED DATE
    ========================================================== --}}

    <div class="generated">

        Generated on:

        {{ isset($generatedAt)
            ? $generatedAt->format('d M Y, h:i A')
            : now()->format('d M Y, h:i A') }}

    </div>


    {{-- =========================================================
         SECURITY SUMMARY
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            Security Summary
        </div>

        <table class="summary-table">

            <tr>

                <td>
                    <span class="summary-label">
                        Total Findings
                    </span>

                    <span class="summary-value total">
                        {{ $statistics['total'] ?? 0 }}
                    </span>
                </td>

                <td>
                    <span class="summary-label">
                        High / Critical
                    </span>

                    <span class="summary-value high">
                        {{ $statistics['high'] ?? 0 }}
                    </span>

                    <span style="font-size: 9px; color: #666;">
                        {{ $statistics['percentageHigh'] ?? 0 }}%
                    </span>
                </td>

                <td>
                    <span class="summary-label">
                        Medium Risk
                    </span>

                    <span class="summary-value medium">
                        {{ $statistics['medium'] ?? 0 }}
                    </span>

                    <span style="font-size: 9px; color: #666;">
                        {{ $statistics['percentageMedium'] ?? 0 }}%
                    </span>
                </td>

                <td>
                    <span class="summary-label">
                        Low Risk
                    </span>

                    <span class="summary-value low">
                        {{ $statistics['low'] ?? 0 }}
                    </span>

                    <span style="font-size: 9px; color: #666;">
                        {{ $statistics['percentageLow'] ?? 0 }}%
                    </span>
                </td>

            </tr>

        </table>

    </div>


    {{-- =========================================================
         RISK DISTRIBUTION
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            File Security Risk Distribution
        </div>

        <table class="risk-table">

            <thead>
                <tr>
                    <th style="width: 25%;">
                        Risk Level
                    </th>

                    <th style="width: 15%;">
                        Findings
                    </th>

                    <th style="width: 45%;">
                        Distribution
                    </th>

                    <th style="width: 15%;">
                        Percentage
                    </th>
                </tr>
            </thead>

            <tbody>

                {{-- HIGH / CRITICAL --}}

                <tr>

                    <td>
                        <strong style="color: #dc3545;">
                            High / Critical
                        </strong>
                    </td>

                    <td>
                        {{ $statistics['high'] ?? 0 }}
                    </td>

                    <td>

                        <div class="risk-bar-container">

                            <div class="risk-bar-high"
                                 style="width: {{ min((float)($statistics['percentageHigh'] ?? 0), 100) }}%;">
                            </div>

                        </div>

                    </td>

                    <td>
                        {{ $statistics['percentageHigh'] ?? 0 }}%
                    </td>

                </tr>


                {{-- MEDIUM --}}

                <tr>

                    <td>
                        <strong style="color: #d99a00;">
                            Medium
                        </strong>
                    </td>

                    <td>
                        {{ $statistics['medium'] ?? 0 }}
                    </td>

                    <td>

                        <div class="risk-bar-container">

                            <div class="risk-bar-medium"
                                 style="width: {{ min((float)($statistics['percentageMedium'] ?? 0), 100) }}%;">
                            </div>

                        </div>

                    </td>

                    <td>
                        {{ $statistics['percentageMedium'] ?? 0 }}%
                    </td>

                </tr>


                {{-- LOW --}}

                <tr>

                    <td>
                        <strong style="color: #198754;">
                            Low
                        </strong>
                    </td>

                    <td>
                        {{ $statistics['low'] ?? 0 }}
                    </td>

                    <td>

                        <div class="risk-bar-container">

                            <div class="risk-bar-low"
                                 style="width: {{ min((float)($statistics['percentageLow'] ?? 0), 100) }}%;">
                            </div>

                        </div>

                    </td>

                    <td>
                        {{ $statistics['percentageLow'] ?? 0 }}%
                    </td>

                </tr>

            </tbody>

        </table>

    </div>


    {{-- =========================================================
         SECURITY FINDINGS
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            File Security Findings
        </div>


        @if(isset($alerts) && $alerts->count() > 0)

            <table class="findings-table">

                <thead>

                    <tr>

                        <th style="width: 5%;">
                            #
                        </th>

                        <th style="width: 18%;">
                            Employee
                        </th>

                        <th style="width: 28%;">
                            File / Document
                        </th>

                        <th style="width: 15%;">
                            Risk Level
                        </th>

                        <th style="width: 14%;">
                            Status
                        </th>

                        <th style="width: 20%;">
                            Date
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($alerts as $index => $alert)

                        @php

                            $risk = strtolower(
                                (string) ($alert->sensitivity_level ?? '')
                            );

                            $status = $alert->status ?? 'Unknown';

                        @endphp

                        <tr>

                            {{-- NUMBER --}}

                            <td>
                                {{ $index + 1 }}
                            </td>


                            {{-- EMPLOYEE --}}

                            <td>

                                @if($alert->employee)

                                    {{ $alert->employee->name }}

                                @else

                                    Unknown Employee

                                @endif

                            </td>


                            {{-- FILE --}}

                            <td>

                                @if($alert->file)

                                    {{ $alert->file->filename
                                        ?? $alert->file->name
                                        ?? 'Uploaded File' }}

                                @else

                                    File / Document

                                @endif

                            </td>


                            {{-- RISK --}}

                            <td>

                                @if($risk === 'high' || $risk === 'critical')

                                    <span class="badge badge-high">
                                        {{ ucfirst($alert->sensitivity_level) }}
                                    </span>

                                @elseif($risk === 'medium')

                                    <span class="badge badge-medium">
                                        Medium
                                    </span>

                                @elseif($risk === 'low')

                                    <span class="badge badge-low">
                                        Low
                                    </span>

                                @else

                                    <span class="badge badge-status">
                                        {{ $alert->sensitivity_level ?? 'Unknown' }}
                                    </span>

                                @endif

                            </td>


                            {{-- STATUS --}}

                            <td>

                                <span class="badge badge-status">
                                    {{ ucfirst($status) }}
                                </span>

                            </td>


                            {{-- DATE --}}

                            <td>

                                @if($alert->created_at)

                                    {{ $alert->created_at->format('d M Y') }}

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <div class="empty">

                No file or document-related security findings
                have been detected.

            </div>

        @endif

    </div>


    {{-- =========================================================
         REPORT SUMMARY
    ========================================================== --}}

    <div class="section">

        <div class="section-title">
            Security Assessment
        </div>

        <p>
            This report summarises the file and document-related
            security findings detected by the AI Security Assistant.
        </p>

        <p>
            High and Critical findings should receive priority review
            by the Administrator. Medium-risk findings should be
            reviewed according to their potential impact, while
            Low-risk findings should continue to be monitored.
        </p>

    </div>


    {{-- =========================================================
         FOOTER
    ========================================================== --}}

    <div class="footer">

        CyberShield AI Security Assistant —
        File Security Report

    </div>

</body>
</html>