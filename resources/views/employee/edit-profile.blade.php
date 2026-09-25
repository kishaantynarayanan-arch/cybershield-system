@extends('layouts.employee')

@section('content')

<div class="container">

    <h1 class="page-title">
        <i class="bi bi-pencil-square"></i>
        Edit Profile
    </h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow p-4">

        <form method="POST"
              action="{{ route('employee.profile.update') }}">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">
                    Full Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name',$employee->name) }}"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email',$employee->email) }}"
                       required>

            </div>

            <button class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Save Changes

            </button>

            <a href="{{ route('employee.profile') }}"
               class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection