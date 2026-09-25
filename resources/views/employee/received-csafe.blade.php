@extends('layouts.employee')

@section('content')

<style>
    .received-page {
        padding: 28px 0 40px;
    }

    .received-card {
        max-width: 760px;
        margin: 0 auto;
        background: #111827;
        border: 1px solid rgba(148,163,184,.14);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 18px 45px rgba(0,0,0,.22);
    }

    .received-head {
        padding: 20px 22px;
        border-bottom: 1px solid rgba(148,163,184,.12);
    }

    .received-title {
        color: #ffffff;
        font-size: 24px;
        font-weight: 800;
        margin: 0;
    }

    .received-subtitle {
        color: #8ea4c3;
        margin-top: 5px;
    }

    .received-body {
        padding: 22px;
    }

    .received-info {
        background: rgba(37,99,235,.10);
        border: 1px solid rgba(59,130,246,.24);
        color: #cfe0ff;
        border-radius: 13px;
        padding: 14px 16px;
        margin-bottom: 20px;
    }

    .received-page label {
        color: #f8fafc;
        font-weight: 700;
    }

    .received-page .form-control {
        background: #0f172a;
        border-color: #334155;
        color: #ffffff;
        min-height: 46px;
    }

    .received-page .form-control:focus {
        background: #0f172a;
        color: #ffffff;
        border-color: #4f8cff;
        box-shadow: 0 0 0 .2rem rgba(79,140,255,.12);
    }
</style>


<div class="container-fluid received-page">

    <div class="received-card">

        <div class="received-head">

            <h1 class="received-title">
                <i class="bi bi-file-earmark-lock2-fill text-primary me-2"></i>
                Open Received .csafe
            </h1>

            <div class="received-subtitle">
                For CyberShield files received from another employee through WhatsApp, email or USB.
            </div>

        </div>


        <div class="received-body">

            @if(session('error'))

                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>

            @endif


            <div class="received-info">

                <i class="bi bi-shield-check me-2"></i>

                You must already have your own active
                <strong>Download Only</strong>
                approval for this file.
                Enter the access key issued to
                <strong>your own CyberShield account</strong>.

            </div>


            <form
                method="POST"
                action="{{ route('employee.received-csafe.open') }}"
                enctype="multipart/form-data"
            >

                @csrf


                <div class="mb-4">

                    <label class="form-label">
                        Select Received .csafe File
                    </label>

                    <input
                        type="file"
                        name="csafe_file"
                        class="form-control"
                        required
                    >

                    @error('csafe_file')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mb-4">

                    <label class="form-label">
                        Your CyberShield Access Key
                    </label>

                    <input
                        type="text"
                        name="one_time_key"
                        value="{{ old('one_time_key') }}"
                        class="form-control text-center fw-bold"
                        placeholder="CS-XXXX-XXXX-XXXX"
                        autocomplete="off"
                        required
                    >

                    @error('one_time_key')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="d-flex gap-2 flex-wrap">

                    <a
                        href="{{ route('employee.shared') }}"
                        class="btn btn-secondary"
                    >
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to My Requests
                    </a>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <i class="bi bi-unlock-fill me-1"></i>
                        Validate & Open
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
