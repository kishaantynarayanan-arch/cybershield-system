@extends('layouts.security')

<style>

.form-control{

    background:#1f2937;

    border:1px solid #374151;

    color:white;

}

.form-control:focus{

    background:#1f2937;

    color:white;

    border-color:#3b82f6;

    box-shadow:none;

}

.form-control::placeholder{

    color:#9ca3af;

}

</style>

@section('title','Security Settings')

@section('content')

<h2 class="page-title">
    Security Settings
</h2>

<p class="text-white mb-4">
    Update your account information and password.
</p>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    <i class="bi bi-check-circle-fill me-2"></i>

    {{ session('success') }}

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>

</div>

@endif

<form method="POST"
      action="{{ route('security.settings.update') }}">

    @csrf

<div class="card shadow bg-dark text-white border-0 mb-4">

    <div class="card-header bg-dark">

        <h5 class="mb-0">
            <i class="bi bi-person-circle me-2"></i>
            Account Information
        </h5>

    </div>

    <div class="card-body">

        <div class="mb-3">

            <label class="form-label">

                Full Name

            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name',auth()->user()->name) }}"
                class="form-control">

        </div>

        <div class="mb-3">

            <label class="form-label">

                Email Address

            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email',auth()->user()->email) }}"
                class="form-control">

        </div>

    </div>

</div>


<div class="card shadow bg-dark text-white border-0">

    <div class="card-header bg-dark">

        <h5 class="mb-0">
            <i class="bi bi-key-fill me-2"></i>
            Change Password
        </h5>
    </div>

    <div class="card-body">

        <div class="mb-3">

            <label class="form-label">

                Current Password

            </label>

            <input
                type="password"
                name="current_password"
                class="form-control">

        </div>

        <div class="mb-3">

            <label class="form-label">

                New Password

            </label>

            <input
                type="password"
                name="password"
                class="form-control">

        </div>

        <div class="mb-4">

            <label class="form-label">

                Confirm Password

            </label>

            <input
                type="password"
                name="password_confirmation"
                class="form-control">

        </div>

        <div class="text-end">

            <button type="submit"
        class="btn btn-success">
                <i class="bi bi-save"></i>
                Save Changes
            </button>

        </div>

    </div>

</div>

</form>

@endsection