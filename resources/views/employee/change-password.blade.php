@extends('layouts.employee')

@section('content')

<div class="container">

    <h1 class="page-title">

        <i class="bi bi-key-fill"></i>

        Change Password

    </h1>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="card shadow p-4">

        <form method="POST"
              action="{{ route('employee.password.update') }}">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">

                    Current Password

                </label>

                <input type="password"
                       name="current_password"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    New Password

                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Confirm Password

                </label>

                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       required>

            </div>

            <button class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Update Password

            </button>

            <a href="{{ route('employee.profile') }}"
               class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection