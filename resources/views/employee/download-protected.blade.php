@extends('layouts.employee')

@section('content')

<div class="container-fluid py-4">

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-9">

            <div class="mb-4">
                <h1 class="fw-bold mb-1" style="color:#ffffff;">
                    <i class="bi bi-shield-lock me-2"></i>
                    Secure Download
                </h1>

                <p class="mb-0" style="color:#dbeafe;">
                    Your approved download remains encrypted outside CyberShield.
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="card border-0 shadow mb-4">
                <div class="card-body p-4">

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                        <div>
                            <div class="text-muted small mb-1">
                                Approved File
                            </div>

                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-file-earmark-lock me-2 text-primary"></i>
                                {{ $file->file_name }}
                            </h5>

                            <div class="small text-muted">
                                Permission: Download Only
                            </div>
                        </div>

                        <a
                            href="{{ route('employee.shared.csafe.download', $share->id) }}"
                            class="btn btn-primary"
                        >
                            <i class="bi bi-download me-1"></i>
                            Download Encrypted .csafe
                        </a>

                    </div>

                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                First download the encrypted <strong>.csafe</strong> file. Then select that downloaded file below.
                After CyberShield validates it, the <strong>Decryption Key</strong> screen will appear.
            </div>

            <div class="card border-0 shadow">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-2">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>
                        Upload Downloaded .csafe
                    </h4>

                    <p class="text-muted mb-4">
                        Upload the .csafe package first. No key is required on this page.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('employee.shared.csafe.open', $share->id) }}"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <div class="mb-3">
                            <label
                                for="csafe_file"
                                class="form-label fw-bold"
                            >
                                Select .csafe File
                            </label>

                            <input
                                type="file"
                                id="csafe_file"
                                name="csafe_file"
                                class="form-control @error('csafe_file') is-invalid @enderror"
                                accept=".csafe,application/octet-stream"
                                required
                            >

                            @error('csafe_file')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 flex-wrap">

                            <a
                                href="{{ route('employee.shared') }}"
                                class="btn btn-outline-secondary"
                            >
                                <i class="bi bi-arrow-left me-1"></i>
                                Back to My Requests
                            </a>

                            <button
                                type="submit"
                                class="btn btn-success"
                            >
                                <i class="bi bi-arrow-right-circle me-1"></i>
                                Continue to Decryption Key
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
