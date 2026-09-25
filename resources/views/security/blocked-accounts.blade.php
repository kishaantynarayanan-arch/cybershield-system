@extends('layouts.security')

@section('content')

<h1 class="page-title">

    <i class="bi bi-person-lock"></i>

    Blocked Accounts

</h1>

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card p-4">

    <div class="table-responsive">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($blockedEmployees as $employee)

                <tr>

                    <td>{{ $employee->id }}</td>

                    <td>{{ $employee->name }}</td>

                    <td>{{ $employee->email }}</td>

                    <td>

                        @if($employee->status == 'Rejected')

                        <span class="badge bg-danger">
                            Permanently Blocked
                        </span>

                    @else

                        <span class="badge bg-warning text-dark">
                            Under Investigation
                        </span>

                @endif

                    </td>

                    <td>

                        <a href="{{ route('security.reports') }}"
                           class="btn btn-primary btn-sm">

                            <i class="bi bi-file-earmark-text"></i>

                            View Reports

                        </a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        No blocked employees found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection