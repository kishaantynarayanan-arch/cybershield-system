<!doctype html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#222}
h1{font-size:20px;margin-bottom:4px}
h2{font-size:14px;margin-top:20px}
.muted{color:#666}
.summary{width:100%;border-collapse:collapse;margin:15px 0}
.summary td{border:1px solid #ddd;padding:8px}
table.data{width:100%;border-collapse:collapse;margin-top:10px}
table.data th,table.data td{border:1px solid #ddd;padding:6px;text-align:left}
table.data th{background:#eef2f7}
</style></head><body>
<h1>CyberShield - User Behaviour Report</h1>
<div class="muted">Period: {{ $start->format('d M Y H:i') }} - {{ $end->format('d M Y H:i') }}</div>
<table class="summary"><tr><td>Employees<br><strong>{{ $statistics['employees'] }}</strong></td><td>Total Predictions<br><strong>{{ $statistics['total'] }}</strong></td><td>Normal<br><strong>{{ $statistics['normal'] }}</strong></td><td>Suspicious<br><strong>{{ $statistics['suspicious'] }}</strong></td></tr></table>
<h2>Employee Behaviour Summary</h2>
<table class="data"><thead><tr><th>Employee</th><th>Latest</th><th>Risk Level</th><th>Total</th><th>Suspicious</th><th>Average Risk</th></tr></thead><tbody>
@foreach($employeeBehaviour as $row)<tr><td>{{ $row['employee']->name }}</td><td>{{ $row['latest']->prediction ?? 'No Data' }}</td><td>{{ $row['latest']->risk_level ?? 'No Data' }}</td><td>{{ $row['total'] }}</td><td>{{ $row['suspicious'] }}</td><td>{{ number_format((float)$row['average_risk'],2) }}%</td></tr>@endforeach
</tbody></table>
</body></html>