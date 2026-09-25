@extends('layouts.security')

@section('title','Security Officer Profile')

@section('content')

<h2 class="page-title">
    Security Officer Profile
</h2>

<p class="text-white mb-5">
    View your account information.
</p>

<div class="row">

    <!-- Profile Card -->
    <div class="col-lg-4">

        <div class="card shadow-sm bg-dark text-white border-0">

            <div class="card-body text-center py-5">

                <div class="position-relative d-inline-block">

                    @if($user->profile_photo)

                        <img
                            src="{{ asset('storage/'.$user->profile_photo) }}"
                            class="rounded-circle border border-3 border-primary shadow"
                            width="170"
                            height="170"
                            style="object-fit:cover;">

                    @else

                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2563EB&color=fff&size=250"
                            class="rounded-circle border border-3 border-primary shadow"
                            width="170"
                            height="170">

                    @endif

                    <!-- Camera Button -->
                    <div class="dropdown position-absolute"
                         style="bottom:0;right:0;">

                        <button
                            class="btn btn-primary rounded-circle shadow"
                            type="button"
                            data-bs-toggle="dropdown">

                            <i class="bi bi-camera-fill"></i>

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow">

                            <li>

                                <button
                                    class="dropdown-item"
                                    type="button"
                                    onclick="document.getElementById('profile_photo').click();">

                                    <i class="bi bi-upload me-2"></i>
                                    Upload Photo

                                </button>

                            </li>

                            @if($user->profile_photo)

                            <li>

                                <form
                                    action="{{ route('security.profile.photo.remove') }}"
                                    method="POST">

                                    @csrf

                                    <button
                                        type="submit"
                                        class="dropdown-item text-danger">

                                        <i class="bi bi-trash me-2"></i>
                                        Remove Photo

                                    </button>

                                </form>

                            </li>

                            @endif

                        </ul>

                    </div>

                </div>

                <!-- Hidden Upload Form -->

                <form
                    id="uploadForm"
                    action="{{ route('security.profile.photo') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    style="display:none;">

                    @csrf

                    <input
                        type="file"
                        id="profile_photo"
                        name="profile_photo"
                        accept="image/*"
                        onchange="document.getElementById('uploadForm').submit();">

                </form>

                <h3 class="fw-bold mt-4">
                    {{ $user->name }}
                </h3>

                <p class="text-white mb-4">
                    Security Officer
                </p>

                @if($user->status == 'Approved')

                    <span class="badge bg-success">
                        Active
                    </span>

                @elseif($user->status == 'Blocked')

                    <span class="badge bg-danger">
                        Blocked
                    </span>

                @else

                    <span class="badge bg-secondary">
                        {{ ucfirst($user->status) }}
                    </span>

                @endif

            </div>

        </div>

    </div>

    <!-- Information -->
    <div class="col-lg-8">

        <div class="card shadow-sm bg-dark text-white border-0">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">
                    Account Information
                </h5>

            </div>

            <div class="card-body">

                <div class="row mb-4">

                    <div class="col-md-4 fw-bold">
                        Full Name
                    </div>

                    <div class="col-md-8">
                        {{ $user->name }}
                    </div>

                </div>

                <div class="row mb-4">

                    <div class="col-md-4 fw-bold">
                        Officer ID
                    </div>

                    <div class="col-md-8">
                        SO-{{ str_pad($user->id,4,'0',STR_PAD_LEFT) }}
                    </div>

                </div>

                <div class="row mb-4">

                    <div class="col-md-4 fw-bold">
                        Email Address
                    </div>

                    <div class="col-md-8">

                        <a href="mailto:{{ $user->email }}"
                           class="text-info text-decoration-none">

                            {{ $user->email }}

                        </a>

                    </div>

                </div>

                <div class="row mb-4">

                    <div class="col-md-4 fw-bold">
                        Role
                    </div>

                    <div class="col-md-8">
                        Security Officer
                    </div>

                </div>

                <div class="row mb-4">

                    <div class="col-md-4 fw-bold">
                        Account Status
                    </div>

                    <div class="col-md-8">

                        @if($user->status == 'Approved')

                            <span class="badge bg-success">
                                Approved
                            </span>

                        @elseif($user->status == 'Blocked')

                            <span class="badge bg-danger">
                                Blocked
                            </span>

                        @else

                            <span class="badge bg-secondary">
                                {{ ucfirst($user->status) }}
                            </span>

                        @endif

                    </div>

                </div>

                <div class="row mb-4">

                    <div class="col-md-4 fw-bold">
                        Joined Date
                    </div>

                    <div class="col-md-8">
                        {{ $user->created_at->format('d M Y') }}
                    </div>

                </div>

                <hr class="border-secondary">

                <div class="text-end">

                    <a href="{{ route('security.settings') }}"
                       class="btn btn-success">

                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Profile

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection