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
<h1>CyberShield - Access Control Report</h1>
<div class="muted">Period: {{ $start->format('d M Y H:i') }} - {{ $end->format('d M Y H:i') }}</div>
<table class="summary">
<tr><td>Access Requests<br><strong>{{ $stats['submitted'] }}</strong></td><td>Approved<br><strong>{{ $stats['approved'] }}</strong></td><td>Rejected<br><strong>{{ $stats['rejected'] }}</strong></td><td>Pending<br><strong>{{ $stats['pending'] }}</strong></td></tr>
<tr><td>Permission Denied<br><strong>{{ $stats['permission_denied'] }}</strong></td><td>Failed Keys<br><strong>{{ $stats['failed_key'] }}</strong></td><td>Internal Access<br><strong>{{ $stats['internal_access'] }}</strong></td><td>Confidential Access<br><strong>{{ $stats['confidential_access'] }}</strong></td></tr>
</table>
<h2>Access Requests</h2>
<table class="data"><thead><tr><th>Employee</th><th>File</th><th>Classification</th><th>Status</th><th>Date</th></tr></thead><tbody>
@foreach($accessRequests as $row)
<tr><td>{{ optional($row->employee)->name ?? 'Unknown' }}</td><td>{{ optional($row->file)->file_name ?? 'Unknown' }}</td><td>{{ ucfirst(optional($row->file)->classification ?? '-') }}</td><td>{{ $row->status }}</td><td>{{ optional($row->created_at)->format('d M Y H:i') }}</td></tr>
@endforeach
</tbody></table>
</body></html>