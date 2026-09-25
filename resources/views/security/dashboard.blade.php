@extends('layouts.security')

@section('content')

<h1 class="page-title">

<i class="bi bi-shield-lock"></i>

Security Officer Dashboard

</h1>

<div class="dashboard-grid">



<div class="dashboard-card blue-card">

<div class="icon-box">

🚨

</div>


<h3>
Total Alerts
</h3>


<h1>
{{ $totalAlerts }}
</h1>


<p>
Detected security events
</p>


</div>

<div class="dashboard-card red-card">

<div class="icon-box">

⚠️

</div>


<h3>
High Risk Alerts
</h3>


<h1>
{{ $highRiskAlerts }}
</h1>


<p>
Require investigation
</p>


</div>

<a href="{{ route('security.create.alert') }}"
class="btn btn-danger btn-lg">

<i class="bi bi-plus-circle"></i>

Create Alert

</a>

</div>

<br>
@endsection