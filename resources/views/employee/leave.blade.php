@extends('layouts.employee')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">🏖 Leave Request</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">

        <div class="card-header">
            Apply Leave
        </div>

        <div class="card-body">

            <form action="{{ route('employee.leave.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label>Start Date</label>
                    <input type="date"
                           class="form-control"
                           name="start_date"
                           required>
                </div>

                <div class="mb-3">
                    <label>End Date</label>
                    <input type="date"
                           class="form-control"
                           name="end_date"
                           required>
                </div>

                <div class="mb-3">
                    <label>Reason</label>
                    <textarea class="form-control"
                              name="reason"
                              rows="4"
                              required></textarea>
                </div>

                <button class="btn btn-primary">
                    Submit Leave Request
                </button>

            </form>

        </div>

    </div>

    <div class="card">

        <div class="card-header">
            Leave History
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                <tr>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>

                </thead>

                <tbody>

                @forelse($leaveRequests as $leave)

                    <tr>

                        <td>{{ $leave->start_date }}</td>
                        <td>{{ $leave->end_date }}</td>
                        <td>{{ $leave->reason }}</td>
                        <td>

                            @if($leave->status == 'Pending')
                                <span class="badge bg-warning">
                                    Pending
                                </span>

                            @elseif($leave->status == 'Approved')
                                <span class="badge bg-success">
                                    Approved
                                </span>

                            @else
                                <span class="badge bg-danger">
                                    Rejected
                                </span>
                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center">

                            No leave requests found.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection