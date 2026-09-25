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
<h1>CyberShield - File Security Report</h1>
<div class="muted">Period: {{ $start->format('d M Y H:i') }} - {{ $end->format('d M Y H:i') }}</div>
<table class="summary"><tr><td>Total<br><strong>{{ $statistics['total'] }}</strong></td><td>Public<br><strong>{{ $statistics['public'] }}</strong></td><td>Internal<br><strong>{{ $statistics['internal'] }}</strong></td><td>Confidential<br><strong>{{ $statistics['confidential'] }}</strong></td></tr></table>
<h2>Files</h2>
<table class="data"><thead><tr><th>File</th><th>Owner</th><th>Classification</th><th>Risk</th><th>Approval</th><th>Encryption</th><th>Malware</th></tr></thead><tbody>
@foreach($files as $file)<tr><td>{{ $file->file_name }}</td><td>{{ optional($file->user)->name ?? 'Unknown' }}</td><td>{{ ucfirst($file->classification ?? '-') }}</td><td>{{ $file->sensitivity_level ?? '-' }}</td><td>{{ $file->approval_status ?? '-' }}</td><td>{{ $file->is_encrypted ? 'Encrypted' : 'Normal' }}</td><td>{{ $file->malware_status ?? '-' }}</td></tr>@endforeach
</tbody></table>
</body></html>