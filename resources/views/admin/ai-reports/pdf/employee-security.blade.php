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
<h1>CyberShield - Employee Security Report</h1>
<div class="muted">Employee: {{ $employee->name }} ({{ $employee->email }})</div>
<div class="muted">Period: {{ $start->format('d M Y H:i') }} - {{ $end->format('d M Y H:i') }}</div>
<table class="summary">
<tr><td>Latest Prediction<br><strong>{{ $latestPrediction->prediction ?? 'No Data' }}</strong></td><td>Risk Level<br><strong>{{ $latestPrediction->risk_level ?? 'No Data' }}</strong></td><td>Average Risk<br><strong>{{ number_format($predictionStats['averageRisk'],2) }}%</strong></td><td>Suspicious<br><strong>{{ $predictionStats['suspicious'] }}</strong></td></tr>
</table>
<h2>Activity Summary</h2>
<table class="data"><tbody>
@foreach($activitySummary as $key => $value)<tr><th>{{ ucwords(str_replace('_',' ',$key)) }}</th><td>{{ $value }}</td></tr>@endforeach
</tbody></table>
<h2>AI Prediction History</h2>
<table class="data"><thead><tr><th>Date</th><th>Prediction</th><th>Risk</th><th>Score</th><th>Confidence</th></tr></thead><tbody>
@foreach($predictions as $row)<tr><td>{{ optional($row->predicted_at)->format('d M Y H:i') }}</td><td>{{ $row->prediction }}</td><td>{{ $row->risk_level }}</td><td>{{ number_format((float)$row->risk_score,2) }}%</td><td>{{ number_format((float)$row->confidence,2) }}%</td></tr>@endforeach
</tbody></table>
</body></html>