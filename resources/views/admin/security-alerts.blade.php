@extends('layouts.admin')

@section('content')

    <div class="employee-header">
        <h1 class="page-title">
            <i class="bi bi-shield-exclamation"></i>
            Security Alerts
        </h1>

        <p class="employee-subtitle">
            Monitor AI-generated security findings detected by the AI Security Assistant
        </p>
    </div>

    <div class="security-alert-card">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($alerts->count() > 0)

            <div class="table-responsive">

                <table class="security-table">

    <thead>
        <tr>

            <th>
                Alert
            </th>

            <th>
                Employee
            </th>

            <th>
                Previous IP
            </th>

            <th>
                New IP
            </th>

            <th>
                Device
            </th>

            <th>
                Risk Level
            </th>

            <th>
                Risk Score
            </th>

            <th>
                Status
            </th>

            <th>
                Date & Time
            </th>

        </tr>
    </thead>


    <tbody>

        @foreach($alerts as $alert)

            <tr>

                {{-- Alert Type --}}
                <td>
                    <strong>
                        {{ $alert->alert_type }}
                    </strong>
                </td>


                {{-- Employee --}}
                <td>
                    {{ $alert->employee->name ?? 'Unknown Employee' }}
                </td>


                {{-- Previous IP --}}
                <td>
                    {{ $alert->previous_ip ?? '-' }}
                </td>


                {{-- New IP --}}
                <td>
                    {{ $alert->ip_address ?? '-' }}
                </td>


                {{-- Device --}}
                <td>
                    <span
                        title="{{ $alert->device ?? 'Unknown Device' }}"
                    >
                        {{ \Illuminate\Support\Str::limit(
                            $alert->device ?? 'Unknown Device',
                            35
                        ) }}
                    </span>
                </td>


                {{-- Risk Level --}}
                <td>

                    @if($alert->sensitivity_level === 'High')

                        <span class="badge bg-danger">
                            High
                        </span>

                    @elseif($alert->sensitivity_level === 'Medium')

                        <span class="badge bg-warning text-dark">
                            Medium
                        </span>

                    @else

                        <span class="badge bg-success">
                            Low
                        </span>

                    @endif

                </td>


                {{-- Risk Score --}}
                <td>
                    {{ number_format((float) $alert->sensitivity_score, 2) }}%
                </td>


                {{-- Status --}}
                <td>

                    @if($alert->status === 'New')

                        <span class="badge bg-warning text-dark">
                            New
                        </span>

                    @else

                        <span class="badge bg-success">
                            Resolved
                        </span>

                    @endif

                </td>


                {{-- Date & Time --}}
                <td>
                    {{ $alert->created_at->format('d M Y h:i A') }}
                </td>

            </tr>

        @endforeach

    </tbody>

</table>

            </div>

        @else
            <div class="text-center py-5">

                <i
                    class="bi bi-shield-check"
                    style="font-size: 50px;"
                ></i>

                <h4 class="mt-3">
                    No Security Alerts
                </h4>

                <p class="text-muted">
                    The AI Security Assistant has not detected any
                    confidential document findings yet.
                </p>

            </div>

        @endif

    </div>
    @endsection