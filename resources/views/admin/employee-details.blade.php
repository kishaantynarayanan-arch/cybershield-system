@extends('layouts.admin')

@section('content')

<div class="employee-header">

    <h1 class="page-title">
        <i class="bi bi-person-badge-fill"></i>
        Employee Profile
    </h1>

    <p class="employee-subtitle">
        View employee information and account security status
    </p>

</div>

<div class="profile-grid">

    <!-- Employee Information -->
    <div class="profile-card">

        <div class="profile-header">

            <div class="profile-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>
                <h2>
                    {{ $employee->name }}
                </h2>

                <span>
                    Employee ID: #{{ $employee->id }}
                </span>
            </div>

        </div>

        <div class="profile-info">

            <div>

                <label>Email</label>

                <p>
                    {{ $employee->email }}
                </p>

            </div>

            <div>

                <label>Role</label>

                <p>
                    {{ ucfirst($employee->role) }}
                </p>

            </div>

            <div>

                <label>Status</label>

                @if($employee->status == "Blocked")

                    <span class="badge blocked">
                        <i class="bi bi-x-circle"></i>
                        Blocked
                    </span>

                @elseif($employee->status == "Rejected")

                    <span class="badge rejected">
                        <i class="bi bi-x-circle"></i>
                        Rejected
                    </span>

                @elseif($employee->status == "Pending")

                    <span class="badge pending">
                        <i class="bi bi-clock"></i>
                        Pending
                    </span>

                @elseif($employee->status == "Approved")

                    <span class="badge approved">
                        <i class="bi bi-check-circle"></i>
                        Approved
                    </span>

                @endif

            </div>

            <div>

                <label>Account Created</label>

                <p>
                    {{ $employee->created_at->format('d M Y') }}
                </p>

            </div>

        </div>
    </div>


    <!-- Security Information -->
    <div class="profile-card security-box">

        <h3>
            <i class="bi bi-shield-lock-fill"></i>
            Security Monitoring
        </h3>

        <!-- REAL AI RISK LEVEL -->
        <div class="security-row">

            <span>
                Risk Level
            </span>

            @if(strcasecmp((string) $behaviorRiskLevel, 'High') === 0)

                <strong class="text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    High Risk
                </strong>

            @elseif(strcasecmp((string) $behaviorRiskLevel, 'Medium') === 0)

                <strong class="text-warning">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>
                    Medium Risk
                </strong>

            @else

                <strong class="text-success">
                    <i class="bi bi-shield-check me-1"></i>
                    Low Risk
                </strong>

            @endif

        </div>


        <!-- REAL AI USER BEHAVIOUR STATUS -->
        <div class="security-row">

            <span>
                User Behaviour Status
            </span>

            @if(strcasecmp((string) $behaviorPrediction, 'Suspicious') === 0)

                <strong class="text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Suspicious
                </strong>

            @else

                <strong class="text-success">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Normal
                </strong>

            @endif

        </div>


        <!-- REAL AI RISK SCORE -->
        <div class="security-row">

            <span>
                AI Risk Score
            </span>

            <strong>
                {{ number_format((float) $behaviorRiskScore, 2) }}%
            </strong>

        </div>


        <!-- ACCOUNT STATUS -->
        <div class="security-row">

            <span>
                Account Status
            </span>

            @if($employee->status == "Approved")

                <strong class="text-success">
                    Active
                </strong>

            @elseif($employee->status == "Blocked")

                <strong class="text-danger">
                    Blocked
                </strong>

            @elseif($employee->status == "Pending")

                <strong class="text-warning">
                    Pending Approval
                </strong>

            @elseif($employee->status == "Rejected")

                <strong class="text-danger">
                    Rejected
                </strong>

            @else

                <strong>
                    {{ $employee->status }}
                </strong>

            @endif

        </div>


        <!-- SUSPICIOUS ACTIVITY NOW FOLLOWS THE AI RESULT -->
        <div class="security-row">

            <span>
                Suspicious Activity
            </span>

            @if(strcasecmp((string) $behaviorPrediction, 'Suspicious') === 0)

                <strong class="text-danger">
                    Detected
                </strong>

            @else

                <strong>
                    None
                </strong>

            @endif

        </div>


    </div>

</div>


<!-- Blocked Account Alert -->
@if($employee->status == "Blocked")

    <div class="alert alert-danger mt-4">

        <h5>
            <i class="bi bi-exclamation-triangle-fill"></i>
            Account Blocked
        </h5>

        <p class="mb-2">
            This employee account has been blocked and cannot currently access the system.
        </p>

        <strong>Administrator Action Required:</strong>

        <ul class="mb-0">
            <li>Review the employee account and security records.</li>
            <li>Unblock the account if the employee is cleared.</li>
        </ul>

    </div>

@endif


<!-- Actions -->
<div class="profile-actions">

    <!-- Back -->
    <a href="{{ route('admin.employees') }}"
       class="btn btn-secondary">

        <i class="bi bi-arrow-left"></i>
        Back

    </a>


    <!-- Pending Employee -->
    @if($employee->status == "Pending")

        <!-- Approve -->
        <form method="POST"
              action="{{ route('admin.approve',$employee->id) }}"
              style="display:inline">

            @csrf

            <button class="btn btn-success">

                <i class="bi bi-check-circle"></i>

                Approve Account

            </button>

        </form>


        <!-- Reject -->
        <form method="POST"
              action="{{ route('admin.reject',$employee->id) }}"
              style="display:inline">

            @csrf

            <button class="btn btn-danger">

                <i class="bi bi-x-circle"></i>

                Reject Account

            </button>

        </form>

    @endif


    <!-- Approved Employee -->
    @if($employee->status == "Approved")

        <form method="POST"
              action="{{ route('admin.employee.manual.block',$employee->id) }}"
              style="display:inline"
              onsubmit="return confirm('Are you sure you want to block this employee account?');">

            @csrf

            <button class="btn btn-danger">

                <i class="bi bi-slash-circle"></i>

                Block Account

            </button>

        </form>

    @endif


    <!-- Blocked Employee -->
    @if($employee->status == "Blocked")

        <form method="POST"
              action="{{ route('admin.employee.manual.release',$employee->id) }}"
              style="display:inline"
              onsubmit="return confirm('Are you sure you want to unblock this employee account?');">

            @csrf

            <button class="btn btn-success">

                <i class="bi bi-unlock"></i>

                Unblock Account

            </button>

        </form>

    @endif

</div>

@endsection
