@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <h2 class="page-title mb-4">
        Administrator Profile
    </h2>

    <div class="row">

        <!-- LEFT CARD -->
        <div class="col-lg-5">

            <div class="card bg-dark text-white shadow border-0">

                <div class="card-body text-center py-4">

                    <div class="position-relative d-inline-block">

                        @if($admin->profile_photo)

                            <img
                                src="{{ asset('storage/'.$admin->profile_photo) }}"
                                class="rounded-circle border border-3 border-primary shadow"
                                width="180"
                                height="180"
                                style="object-fit:cover;">

                        @else

                            <img
                                src="https://ui-avatars.com/api/?name={{ urlencode($admin->name) }}&background=2563EB&color=fff&size=250"
                                class="rounded-circle border border-3 border-primary shadow"
                                width="180"
                                height="180">

                        @endif

                        <!-- Camera Dropdown -->
                        <div class="dropdown position-absolute"
                             style="bottom:8px;right:8px;">

                            <button
                                class="btn btn-primary rounded-circle shadow"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                style="width:50px;height:50px;">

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

                                @if($admin->profile_photo)

                                <li>

                                    <form
                                        action="{{ route('admin.profile.photo.remove') }}"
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
                        action="{{ route('admin.profile.photo') }}"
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

                        {{ $admin->name }}

                    </h3>

                    <span class="badge bg-primary rounded-pill px-4 py-2">

                        Administrator

                    </span>

                    <p class="mt-4 mb-2">

                        <i class="bi bi-envelope-fill text-info me-2"></i>

                        {{ $admin->email }}

                    </p>

                    <p class="mb-2">

                        <i class="bi bi-check-circle-fill text-success me-2"></i>

                        Active

                    </p>

                    <p class="text-secondary mb-0">

                        <i class="bi bi-calendar-event-fill text-warning me-2"></i>

                        Joined {{ $admin->created_at->format('d M Y') }}

                    </p>

                </div>

            </div>

        </div>

                       <!-- RIGHT SIDE -->
        <div class="col-lg-7">

            <!-- Personal Information -->
            <div class="card bg-dark text-white shadow border-0 mb-4">

                <div class="card-header fw-bold">
                    Personal Information
                </div>

                <div class="card-body p-0">

                    <table class="table table-dark table-hover mb-0">

                        <tr>
                            <th width="220">Full Name</th>
                            <td>{{ $admin->name }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $admin->email }}</td>
                        </tr>

                        <tr>
                            <th>Role</th>
                            <td>Administrator</td>
                        </tr>

                        <tr>
                            <th>Account Status</th>
                            <td>
                                <span class="badge bg-success px-3 py-2">
                                    Active
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Joined Date</th>
                            <td>{{ $admin->created_at->format('d M Y') }}</td>
                        </tr>

                    </table>

                </div>

            </div>

            <!-- Security Information -->
            <div class="card bg-dark text-white shadow border-0">

                <div class="card-header fw-bold">
                    Security Information
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <div class="alert alert-success mb-0">

                                <i class="bi bi-shield-check me-2"></i>

                                OTP Verification Enabled

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="alert alert-primary mb-0">

                                <i class="bi bi-cpu me-2"></i>

                                AI Dashboard Access

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="alert alert-warning mb-0">

                                <i class="bi bi-lock me-2"></i>

                                System Management Access

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="alert alert-info mb-0">

                                <i class="bi bi-person-check me-2"></i>

                                Full Administrator Privileges

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')

<script>
btn.addEventListener('click', function (e) {

    e.stopPropagation();

    menu.classList.toggle('show');

});

document.addEventListener('click', function () {

    menu.classList.remove('show');

});

menu.addEventListener('click', function (e) {

    e.stopPropagation();

});

</script>

@endpush