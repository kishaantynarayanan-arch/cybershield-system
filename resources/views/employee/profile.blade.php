@extends('layouts.employee')

@section('content')

<div class="container-fluid">

<h1 class="page-title">
    <i class="bi bi-person-circle"></i>
    My Profile
</h1>

<div class="row g-4">

    <!-- Left Card -->
<div class="col-lg-4">

    <div class="profile-card text-center">

        <!-- Avatar -->
        <div class="d-flex justify-content-center mb-4">

            <div class="position-relative">

                @if($employee->profile_photo)

                    <img
                        src="{{ asset('storage/'.$employee->profile_photo) }}"
                        class="rounded-circle shadow border border-3 border-primary"
                        width="150"
                        height="150"
                        style="object-fit:cover;">

                @else

                    <img
                        src="https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=2563eb&color=fff&size=200"
                        class="rounded-circle shadow border border-3 border-primary"
                        width="150"
                        height="150">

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

                        @if($employee->profile_photo)

                        <li>

                            <form
                                action="{{ route('employee.profile.photo.remove') }}"
                                method="POST">

                                @csrf

                                <button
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

        </div>

        <!-- Hidden Upload Form -->

        <form
            id="uploadForm"
            action="{{ route('employee.profile.photo') }}"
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

        <!-- Name -->
        <h3 class="fw-bold mb-1">
            {{ $employee->name }}
        </h3>

        <!-- Email -->
        <p class="text-secondary mb-3">
            {{ $employee->email }}
        </p>

        <!-- Status -->
        <div class="mb-4">

            <span class="badge approved px-4 py-2">
                Active
            </span>

        </div>

        <!-- Edit Profile -->
        <a href="{{ route('employee.profile.edit') }}"
            class="btn btn-primary w-100 mb-3">

            <i class="bi bi-pencil-square me-2"></i>
            Edit Profile
        </a>

        <!-- Change Password -->
        <a href="{{ route('employee.password.change') }}"
           class="btn btn-outline-light w-100">

            <i class="bi bi-key-fill me-2"></i>
            Change Password
        </a>

    </div>

</div>

    <!-- Right Card -->
    <div class="col-lg-8">

        <div class="profile-card">

            <h4 class="mb-4">
                Personal Information
            </h4>

            <div class="security-row">
                <span>Full Name</span>
                <strong>{{ $employee->name }}</strong>
            </div>

            <div class="security-row">
                <span>Email</span>
                <strong>{{ $employee->email }}</strong>
            </div>

            <div class="security-row">
                <span>Role</span>
                <strong>Employee</strong>
            </div>

            <div class="security-row">
                <span>Status</span>
                <strong class="text-success">Active</strong>
            </div>

            <div class="security-row">
                <span>Joined Date</span>
                <strong>{{ $employee->created_at->format('d M Y') }}</strong>
            </div>

            <div class="security-row">
                <span>Last Login</span>
                <strong>{{ now()->format('d M Y H:i') }}</strong>
            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

<div class="col-lg-6">

<div class="profile-card">

<h4 class="mb-4">

<i class="bi bi-shield-lock-fill"></i>

Security Information

</h4>

<div class="security-row">
<span>OTP Verification</span>
<strong class="text-success">Enabled</strong>
</div>

<div class="security-row">
<span>AES Encryption</span>
<strong class="text-success">Enabled</strong>
</div>

<div class="security-row">
<span>Account Protection</span>
<strong class="text-success">Protected</strong>
</div>

<div class="security-row">
<span>AI Monitoring</span>
<strong class="text-success">Ready</strong>
</div>

</div>

</div>

<div class="col-lg-6">

    <div class="profile-card">

        <h4>
            <i class="bi bi-bar-chart-fill me-2"></i>
             Statistics
        </h4>

        <hr>

       <div style="height:280px;">

    <canvas id="statsChart"></canvas>

</div>

    </div>

</div>

</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('statsChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Uploaded',
            'Secure',
            'Shared'
        ],

        datasets: [{

            label: 'Files',

            data: [

                {{ $totalFiles }},

                {{ $secureFiles }},

                {{ $sharedFiles }}

            ],

            backgroundColor: [

                '#3b82f6',
                '#22c55e',
                '#f59e0b'

            ],

            borderRadius:10

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,
       

        plugins:{

            legend:{
                display:false
            }

        },

        scales:{

            y:{
                beginAtZero:true,
                ticks:{
                    stepSize:1
                },
                grid:{
                    color:"rgba(255,255,255,.08)"
                }
            },

            x:{
                grid:{
                    display:false
                }
            }

        }

    }

});

</script>

@endsection