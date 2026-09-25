<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        CyberShield External File Unlock
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background:
                radial-gradient(circle at top right, rgba(37, 99, 235, .20), transparent 34%),
                #0b1425;
            color: #e7efff;
        }

        .external-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
        }

        .external-card {
            width: 100%;
            max-width: 660px;
            background: #101b2f;
            border: 1px solid #2a4165;
            border-radius: 20px;
            box-shadow: 0 24px 70px rgba(0,0,0,.35);
            overflow: hidden;
        }

        .external-head {
            padding: 24px 26px;
            border-bottom: 1px solid #2a4165;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            color: #ffffff;
        }

        .brand i {
            color: #5d96ff;
        }

        .subtitle {
            color: #9db2d1;
            margin-top: 6px;
        }

        .external-body {
            padding: 26px;
        }

        .security-box {
            background: rgba(37,99,235,.10);
            border: 1px solid rgba(96,165,250,.25);
            border-radius: 14px;
            padding: 14px 16px;
            color: #cfe0ff;
            margin-bottom: 20px;
        }

        label {
            color: #f2f6ff;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-control {
            background: #0a1528;
            border: 1px solid #304b72;
            color: #ffffff;
            min-height: 48px;
        }

        .form-control:focus {
            background: #0a1528;
            border-color: #4f8cff;
            color: #ffffff;
            box-shadow: 0 0 0 .2rem rgba(79,140,255,.12);
        }

        .btn-unlock {
            min-height: 48px;
            border: 0;
            border-radius: 12px;
            font-weight: 800;
            background: linear-gradient(135deg,#2563eb,#3b82f6);
        }

        .small-note {
            color: #8299bb;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="external-shell">

    <div class="external-card">

        <div class="external-head">

            <div class="brand">
                <i class="bi bi-shield-lock-fill me-2"></i>
                CyberShield
            </div>

            <div class="subtitle">
                External Protected File Unlock
            </div>

        </div>


        <div class="external-body">

            @if(session('error'))

                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                </div>

            @endif


            <div class="security-box">
                <i class="bi bi-info-circle-fill me-2"></i>

                A `.csafe` file cannot be opened by itself.
                Upload the protected file and enter the
                <strong>External Share Key</strong>
                provided by the sender.
            </div>


            <form
                method="POST"
                action="{{ route('external.share.unlock') }}"
                enctype="multipart/form-data"
            >

                @csrf


                <div class="mb-4">

                    <label>
                        Select .csafe File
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

                    <label>
                        External Share Key
                    </label>

                    <input
                        type="text"
                        name="share_key"
                        value="{{ old('share_key') }}"
                        class="form-control text-center fw-bold"
                        placeholder="CS-EXT-XXXX-XXXX-XXXX"
                        autocomplete="off"
                        required
                    >

                    @error('share_key')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <button
                    type="submit"
                    class="btn btn-primary btn-unlock w-100"
                >
                    <i class="bi bi-unlock-fill me-2"></i>
                    Unlock Protected File
                </button>

            </form>


            <div class="small-note mt-4">

                <i class="bi bi-shield-check me-1"></i>

                External sharing is available only for eligible
                <strong>Internal</strong> files.
                Confidential files cannot be opened externally.

            </div>

        </div>

    </div>

</div>

</body>
</html>
