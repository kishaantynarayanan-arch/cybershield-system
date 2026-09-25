@extends('layouts.employee')

@section('content')

<div class="container py-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">
                <i class="bi bi-share-fill"></i>
                Share File
            </h4>

        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong>Success!</strong>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Unable to share file.</strong>
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('employee.files.share.store') }}"
                  method="POST">

                @csrf

                {{-- FILE --}}
                <div class="mb-3">
                    <label class="form-label">File</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $file->file_name }}"
                           readonly>

                    <input type="hidden"
                           name="file_id"
                           value="{{ $file->id }}">
                </div>

                {{-- SHARE WITH --}}
                <div class="mb-3">
                    <label class="form-label">Share With</label>

                    <select class="form-select"
                            name="shared_user_id"
                            required>

                        <option value="">Select Employee</option>

                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}"
                                {{ (string) old('shared_user_id') === (string) $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- PERMISSION --}}
                <div class="mb-3">
                    <label class="form-label">Permission</label>

                    <select class="form-select"
                            name="permission"
                            required>

                        <option value="">Select Permission</option>

                        <option value="view"
                            {{ old('permission') === 'view' ? 'selected' : '' }}>
                            View
                        </option>

                        <option value="download"
                            {{ old('permission') === 'download' ? 'selected' : '' }}>
                            Download
                        </option>

                    </select>

                    <div class="form-text">
                        View allows protected viewing only. Download allows downloading only.
                    </div>
                </div>

                <div class="row g-3">

                    {{-- OPENING DATE --}}
                    <div class="col-md-6">
                        <label class="form-label">Opened Date</label>

                        <input type="date"
                               class="form-control"
                               name="start_date"
                               value="{{ old('start_date') }}"
                               min="{{ now()->format('Y-m-d') }}"
                               required>
                    </div>

                    {{-- OPENING TIME --}}
                    <div class="col-md-6">
                        <label class="form-label">Opened Time</label>

                        <input type="time"
                               class="form-control"
                               name="start_time"
                               value="{{ old('start_time') }}"
                               required>
                    </div>

                    {{-- CLOSING DATE --}}
                    <div class="col-md-6">
                        <label class="form-label">Closed Date</label>

                        <input type="date"
                               class="form-control"
                               name="expiry_date"
                               value="{{ old('expiry_date') }}"
                               min="{{ now()->format('Y-m-d') }}"
                               required>
                    </div>

                    {{-- CLOSING TIME --}}
                    <div class="col-md-6">
                        <label class="form-label">Closed Time</label>

                        <input type="time"
                               class="form-control"
                               name="expiry_time"
                               value="{{ old('expiry_time') }}"
                               required>
                    </div>

                </div>

                {{-- REASON --}}
                <div class="mb-3 mt-3">
                    <label class="form-label">Reason for Sharing</label>

                    <textarea class="form-control"
                              name="reason"
                              rows="3"
                              maxlength="500"
                              placeholder="Example: Project review, Monthly audit..."
                              required>{{ old('reason') }}</textarea>
                </div>

                <div class="alert alert-info py-2">
                    <i class="bi bi-shield-lock-fill me-1"></i>
                    The receiver will be notified. When they choose the permitted action from
                    <strong>Shared Files</strong>, CyberShield will send a one-time decryption key
                    to their registered email address.
                </div>

                {{-- BUTTONS --}}
                <button type="submit"
                        class="btn btn-primary">
                    <i class="bi bi-share-fill"></i>
                    Share File
                </button>

                <a href="{{ route('employee.files') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

@endsection
