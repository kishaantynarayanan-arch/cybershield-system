@extends('layouts.employee')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">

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

            <div class="card border-0 shadow-lg">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white mb-3"
                             style="width:80px;height:80px;font-size:34px;">
                            <i class="bi bi-key-fill"></i>
                        </div>

                        <h4 class="fw-bold mb-2">Protected File Access</h4>

                        <p class="text-muted mb-0">
                            Enter the one-time access key sent to your registered email address.
                        </p>
                    </div>

                    <div class="border rounded p-3 mb-4 bg-light">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="text-muted small">File</div>
                                <div class="fw-bold">{{ $file->file_name ?? 'Protected File' }}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted small">Permission</div>
                                <div class="fw-bold">
                                    {{ ($share->permission ?? '') === 'download'
                                        ? 'Download Only'
                                        : 'View Only' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted small">Access Begins</div>
                                <div class="fw-bold">
                                    {{ $share->start_date
                                        ? \Carbon\Carbon::parse($share->start_date)->format('d M Y, h:i A')
                                        : 'Immediately' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted small">Access Expires</div>
                                <div class="fw-bold">
                                    {{ $share->expiry_date
                                        ? \Carbon\Carbon::parse($share->expiry_date)->format('d M Y, h:i A')
                                        : 'No expiry' }}
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="alert alert-warning">
                        <div class="fw-bold mb-1">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            One key attempt only
                        </div>

                        Enter the key correctly once to unlock
                        <strong>{{ ($share->permission ?? '') === 'download'
                            ? 'Download'
                            : 'View' }}</strong>
                        access for this file during the approved access period.
                        If the key is entered incorrectly, it becomes invalid immediately.
                    </div>

                    <form method="POST"
                          action="{{ route('employee.shared.unlock', $share->id) }}">

                        @csrf

                        <input type="hidden"
                               name="action"
                               value="{{ $action }}">

                        <div class="mb-3">
                            <label for="one_time_key" class="form-label fw-bold">
                                One-Time Access Key
                            </label>

                            <input
                                type="text"
                                id="one_time_key"
                                name="one_time_key"
                                value="{{ old('one_time_key') }}"
                                class="form-control form-control-lg text-center @error('one_time_key') is-invalid @enderror"
                                placeholder="CS-XXXX-XXXX-XXXX"
                                autocomplete="off"
                                required
                            >

                            @error('one_time_key')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="form-text">
                                Copy the complete key from your registered Gmail and paste it here.
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex">

                            <a href="{{ route('employee.shared') }}"
                               class="btn btn-secondary flex-fill">
                                <i class="bi bi-arrow-left me-1"></i>
                                Back
                            </a>

                            <button type="submit"
                                    class="btn btn-primary flex-fill">
                                <i class="bi bi-unlock me-1"></i>
                                {{ $action === 'download'
                                    ? 'Unlock & Download'
                                    : 'Unlock & View' }}
                            </button>

                        </div>

                    </form>

                    <hr class="my-4">

                    <div class="text-center">

                        <p class="mb-2 text-muted">
                            Didn't receive the email?
                        </p>

                        <form method="POST"
                              action="{{ route('employee.shared.resend-key', $share->id) }}"
                              onsubmit="return confirm('Generate a new access key? Your previous key will become invalid.');">

                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-primary">
                                <i class="bi bi-envelope-arrow-up me-1"></i>
                                Generate & Send New Access Key
                            </button>

                        </form>

                        <div class="small text-muted mt-2">
                            A new key will be sent to your registered email address.
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
