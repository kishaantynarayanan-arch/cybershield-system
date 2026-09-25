@extends('layouts.employee')

@section('content')

<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-8">

            <div class="mb-4">
                <h1 class="fw-bold mb-1" style="color:#ffffff;">
                    <i class="bi bi-key-fill me-2"></i>
                    Decryption Key
                </h1>

                <p class="mb-0" style="color:#dbeafe;">
                    The .csafe file is valid. Enter the key sent to your registered email.
                </p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="card border-0 shadow">
                <div class="card-body p-4 p-md-5">

                    <div class="border rounded p-3 mb-4 bg-light">
                        <div class="text-muted small mb-1">
                            Protected File
                        </div>

                        <div class="fw-bold">
                            <i class="bi bi-file-earmark-lock me-2 text-primary"></i>
                            {{ $file->file_name }}
                        </div>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('employee.shared.csafe.verify-key', $share->id) }}"
                    >
                        @csrf

                        <div class="mb-4">
                            <label
                                for="one_time_key"
                                class="form-label fw-bold"
                            >
                                Decryption Access Key
                            </label>

                            <input
                                type="text"
                                id="one_time_key"
                                name="one_time_key"
                                value="{{ old('one_time_key') }}"
                                class="form-control form-control-lg text-center"
                                placeholder="CS-XXXX-XXXX-XXXX"
                                autocomplete="off"
                                autofocus
                                required
                            >

                            <div class="form-text">
                                Use the CyberShield key that was emailed when the owner approved your request.
                            </div>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            <a
                                href="{{ route('employee.shared.download.ready', $share->id) }}"
                                class="btn btn-outline-secondary"
                            >
                                <i class="bi bi-arrow-left me-1"></i>
                                Back
                            </a>

                            <button
                                type="submit"
                                class="btn btn-success"
                            >
                                <i class="bi bi-unlock-fill me-1"></i>
                                Verify Key & Open File
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
