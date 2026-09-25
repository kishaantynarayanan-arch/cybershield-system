@extends('layouts.employee')

@section('content')

<div class="container py-4">

    <h1 class="page-title mb-4">
        <i class="bi bi-person-lock"></i>
        Access Requests
    </h1>

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">
                File :
                <strong>{{ $file->file_name }}</strong>
            </h5>

        </div>

        <div class="card-body">

            {{-- Success Message --}}
            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif


            {{-- Error Message --}}
            @if(session('error'))

                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>

            @endif


            @if($requests->count())

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>Employee</th>

                                <th>Reason</th>

                                <th>Requested On</th>

                                <th>Status</th>

                                <th width="350">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        @foreach($requests as $request)

                            <tr>

                                {{-- Employee --}}
                                <td>

                                    <strong>
                                        {{ $request->employee->name }}
                                    </strong>

                                </td>


                                {{-- Reason --}}
                                <td>

                                    {{ $request->reason }}

                                </td>


                                {{-- Requested Date --}}
                                <td>

                                    {{ \Carbon\Carbon::parse($request->requested_at)->format('d M Y H:i') }}

                                </td>


                                {{-- Status --}}
                                <td>

                                    @if($request->status == 'Pending')

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @elseif($request->status == 'Approved')

                                        <span class="badge bg-success">
                                            Approved
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>

                                    @endif

                                </td>


                                {{-- Action --}}
                                <td>

                                    @if($request->status == 'Pending')

                                        {{-- APPROVE FORM --}}
                                        <form
                                            action="{{ route('employee.request.approve', $request->id) }}"
                                            method="POST"
                                        >

                                            @csrf


                                            {{-- Permission --}}
                                            <div class="mb-2">

                                                <label class="form-label fw-bold">

                                                    Permission

                                                </label>

                                                <select
                                                    name="permission"
                                                    class="form-select"
                                                    required
                                                >

                                                    <option value="view">
                                                        View Only
                                                    </option>

                                                    <option value="download">
                                                        View & Download
                                                    </option>

                                                </select>

                                            </div>

                                            {{-- Open Date --}}
                                            <div class="mb-2">

                                                <label class="form-label fw-bold">

                                                    Open Date

                                                </label>

                                                <input
                                                    type="date"
                                                    name="start_date"
                                                    class="form-control"
                                                    min="{{ date('Y-m-d') }}"
                                                    required
                                                >

                                            </div>


                                            {{-- Open Time --}}
                                            <div class="mb-2">

                                                <label class="form-label fw-bold">

                                                    Open Time

                                                </label>

                                                <input
                                                    type="time"
                                                    name="start_time"
                                                    class="form-control"
                                                    required
                                                >

                                            </div>


                                            {{-- Closed Date --}}
                                            <div class="mb-2">

                                                <label class="form-label fw-bold">

                                                    Closed Date

                                                </label>

                                                <input
                                                    type="date"
                                                    name="expiry_date"
                                                    class="form-control"
                                                    min="{{ date('Y-m-d') }}"
                                                    required
                                                >

                                            </div>


                                            {{-- Closed Time --}}
                                            <div class="mb-3">

                                                <label class="form-label fw-bold">

                                                    Closed Time

                                                </label>

                                                <input
                                                    type="time"
                                                    name="expiry_time"
                                                    class="form-control"
                                                    required
                                                >

                                            </div>
                                           
                                           
                                            <div class="d-flex gap-2">

                                                {{-- Approve --}}
                                                <button
                                                    type="submit"
                                                    class="btn btn-success btn-sm"
                                                >

                                                    <i class="bi bi-check-circle"></i>

                                                    Approve

                                                </button>

                                            </div>

                                        </form>


                                        {{-- REJECT FORM --}}
                                        <form
                                            action="{{ route('employee.request.reject', $request->id) }}"
                                            method="POST"
                                            class="mt-2"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                            >

                                                <i class="bi bi-x-circle"></i>

                                                Reject

                                            </button>

                                        </form>


                                    @elseif($request->status == 'Approved')

                                        <span class="badge bg-success">

                                            <i class="bi bi-check-circle"></i>

                                            Access Granted

                                        </span>


                                    @else

                                        <span class="badge bg-danger">

                                            <i class="bi bi-x-circle"></i>

                                            Access Rejected

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-5">

                    <i class="bi bi-folder-x display-4 text-secondary"></i>

                    <h4 class="mt-3">
                        No Access Requests
                    </h4>

                    <p class="text-muted">
                        No employee has requested access to this file.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection