<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>OTP Verification | CyberShield</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {

            margin: 0;

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                radial-gradient(
                    circle at top left,
                    #1e3a8a 0%,
                    #111827 45%,
                    #020617 100%
                );

            font-family:
                "Segoe UI",
                Tahoma,
                Geneva,
                Verdana,
                sans-serif;

            color: #ffffff;

        }


        /* MAIN WRAPPER */

        .otp-wrapper {

            width: 100%;

            max-width: 480px;

            padding: 20px;

        }


        /* BRAND */

        .brand {

            text-align: center;

            margin-bottom: 25px;

        }


        .brand-icon {

            width: 65px;

            height: 65px;

            margin: 0 auto 15px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 18px;

            background: rgba(59, 130, 246, 0.15);

            border: 1px solid rgba(96, 165, 250, 0.3);

            color: #60a5fa;

            font-size: 32px;

            box-shadow:
                0 0 25px rgba(59, 130, 246, 0.15);

        }


        .brand h1 {

            margin: 0;

            font-size: 28px;

            font-weight: 700;

            letter-spacing: 0.3px;

        }


        .brand p {

            margin-top: 6px;

            margin-bottom: 0;

            color: #94a3b8;

            font-size: 14px;

        }


        /* CARD */

        .otp-card {

            background: rgba(15, 23, 42, 0.96);

            border: 1px solid rgba(148, 163, 184, 0.15);

            border-radius: 20px;

            padding: 40px;

            box-shadow:
                0 25px 60px rgba(0, 0, 0, 0.45);

        }


        .verification-icon {

            width: 70px;

            height: 70px;

            margin: 0 auto 20px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: rgba(34, 197, 94, 0.12);

            color: #4ade80;

            font-size: 30px;

        }


        .otp-title {

            text-align: center;

            font-size: 25px;

            font-weight: 700;

            margin-bottom: 10px;

        }


        .otp-description {

            text-align: center;

            color: #94a3b8;

            font-size: 14px;

            line-height: 1.6;

            margin-bottom: 30px;

        }


        /* SUCCESS MESSAGE */

        .approval-message {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 12px 15px;

            margin-bottom: 25px;

            border-radius: 10px;

            background: rgba(34, 197, 94, 0.10);

            border: 1px solid rgba(34, 197, 94, 0.25);

            color: #86efac;

            font-size: 13px;

        }


        /* OTP LABEL */

        .form-label {

            color: #e2e8f0;

            font-weight: 600;

            font-size: 14px;

            margin-bottom: 4px;

            display: block;

        }

        .form-sublabel {

            color: #64748b;

            font-size: 12.5px;

            margin-bottom: 14px;

            display: block;

        }


        /* OTP BOXES */

        .otp-boxes {

            display: flex;

            justify-content: space-between;

            gap: 10px;

            margin-bottom: 6px;

        }

        .otp-box {

            width: 100%;

            aspect-ratio: 1 / 1;

            min-width: 0;

            border-radius: 12px;

            border: 1px solid #334155;

            background: #0f172a;

            color: #ffffff;

            text-align: center;

            font-size: 24px;

            font-weight: 700;

            outline: none;

            transition: all 0.2s ease;

            -moz-appearance: textfield;

        }

        .otp-box::-webkit-outer-spin-button,
        .otp-box::-webkit-inner-spin-button {

            -webkit-appearance: none;

            margin: 0;

        }

        .otp-box:focus {

            border-color: #3b82f6;

            box-shadow:
                0 0 0 3px rgba(59, 130, 246, 0.25),
                0 0 18px rgba(59, 130, 246, 0.25);

            background: #111827;

        }

        .otp-box.otp-box-filled {

            border-color: #3b82f6;

            background: #111c30;

            box-shadow: 0 0 10px rgba(59, 130, 246, 0.15);

        }

        .otp-box.otp-box-error {

            border-color: #ef4444;

            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.18);

        }

        .otp-helper {

            font-size: 12px;

            color: #64748b;

            margin-bottom: 4px;

            min-height: 16px;

        }


        /* VERIFY BUTTON */

        .verify-btn {

            width: 100%;

            height: 52px;

            margin-top: 22px;

            border: none;

            border-radius: 11px;

            background: linear-gradient(
                135deg,
                #2563eb,
                #3b82f6
            );

            color: #ffffff;

            font-size: 15px;

            font-weight: 600;

            transition: all 0.2s ease;

        }


        .verify-btn:hover {

            transform: translateY(-1px);

            box-shadow:
                0 8px 20px rgba(37, 99, 235, 0.3);

        }


        .verify-btn:disabled {

            opacity: 0.55;

            cursor: not-allowed;

            transform: none;

            box-shadow: none;

        }


        .verify-btn i {

            margin-right: 7px;

        }


        /* SECURITY NOTE */

        .security-note {

            margin-top: 25px;

            text-align: center;

            color: #64748b;

            font-size: 12px;

        }


        .security-note i {

            color: #4ade80;

            margin-right: 4px;

        }


        /* ERROR */

        .alert-danger {

            display: flex;

            align-items: center;

            background: rgba(239, 68, 68, 0.10);

            border: 1px solid rgba(239, 68, 68, 0.25);

            color: #fca5a5;

            border-radius: 10px;

            font-size: 13px;

            padding: 12px 15px;

            margin-bottom: 18px;

        }


        /* MOBILE */

        @media (max-width: 576px) {

            .otp-wrapper {

                padding: 15px;

            }

            .otp-card {

                padding: 26px 18px;

            }

            .brand h1 {

                font-size: 24px;

            }

            .otp-title {

                font-size: 22px;

            }

            .otp-boxes {

                gap: 7px;

            }

            .otp-box {

                font-size: 20px;

                border-radius: 10px;

            }

        }

        @media (max-width: 360px) {

            .otp-boxes {

                gap: 5px;

            }

        }

    </style>

</head>


<body>


<div class="otp-wrapper">


    <!-- CYBERSHIELD BRAND -->

    <div class="brand">

        <div class="brand-icon">

            <i class="bi bi-shield-lock-fill"></i>

        </div>

        <h1>CyberShield</h1>

        <p>Secure Document Management System</p>

    </div>


    <!-- OTP CARD -->

    <div class="otp-card">


        <!-- VERIFICATION ICON -->

        <div class="verification-icon">

            <i class="bi bi-shield-check"></i>

        </div>


        <!-- TITLE -->

        <h2 class="otp-title">

            OTP Verification

        </h2>


        <p class="otp-description">

            Your account has been approved by the Administrator.

            Please enter the verification code sent to your registered email address.

        </p>


        <!-- APPROVAL MESSAGE -->

        <div class="approval-message">

            <i class="bi bi-check-circle-fill"></i>

            <span>

                Your account approval has been confirmed.

            </span>

        </div>


        <!-- ERROR MESSAGE -->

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


        <!-- OTP FORM -->

        <form method="POST" action="{{ route('otp.verify') }}" id="otpForm">

            @csrf


            <label class="form-label">

                Enter Verification Code

            </label>

            <span class="form-sublabel">
                Enter the 6-digit code sent to your registered email.
            </span>


            <div class="otp-boxes" id="otpBoxes">

                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" autocomplete="one-time-code" required>
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" required>
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" required>
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" required>
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" required>
                <input type="text" class="otp-box" maxlength="1" inputmode="numeric" required>

            </div>

            <div class="otp-helper" id="otpHelper"></div>

            <input type="hidden" name="otp" id="otp">


            <button
                type="submit"
                class="verify-btn"
                id="verifyBtn"
            >

                <i class="bi bi-shield-check"></i>

                Verify OTP

            </button>


        </form>


        <!-- SECURITY NOTE -->

        <div class="security-note">

            <i class="bi bi-lock-fill"></i>

            Your verification code is protected by CyberShield security.

        </div>


    </div>


</div>


<script>

    (function () {

        var boxes = Array.prototype.slice.call(document.querySelectorAll('.otp-box'));
        var hiddenInput = document.getElementById('otp');
        var form = document.getElementById('otpForm');
        var helper = document.getElementById('otpHelper');
        var verifyBtn = document.getElementById('verifyBtn');

        function syncHiddenField() {

            var value = boxes.map(function (box) {
                return box.value;
            }).join('');

            hiddenInput.value = value;

            boxes.forEach(function (box) {

                if (box.value) {
                    box.classList.add('otp-box-filled');
                } else {
                    box.classList.remove('otp-box-filled');
                }

                box.classList.remove('otp-box-error');

            });

            helper.textContent = '';

            return value;

        }

        boxes.forEach(function (box, index) {

            box.addEventListener('input', function (e) {

                // Allow numbers only
                var digitsOnly = box.value.replace(/[^0-9]/g, '');

                box.value = digitsOnly.slice(-1);

                if (box.value && index < boxes.length - 1) {
                    boxes[index + 1].focus();
                }

                syncHiddenField();

            });

            box.addEventListener('keydown', function (e) {

                if (e.key === 'Backspace') {

                    if (!box.value && index > 0) {
                        boxes[index - 1].focus();
                        boxes[index - 1].value = '';
                    }

                    syncHiddenField();

                }

                if (e.key === 'ArrowLeft' && index > 0) {
                    boxes[index - 1].focus();
                }

                if (e.key === 'ArrowRight' && index < boxes.length - 1) {
                    boxes[index + 1].focus();
                }

            });

            box.addEventListener('paste', function (e) {

                e.preventDefault();

                var pasted = (e.clipboardData || window.clipboardData)
                    .getData('text')
                    .replace(/[^0-9]/g, '')
                    .slice(0, boxes.length);

                if (!pasted) {
                    return;
                }

                pasted.split('').forEach(function (digit, i) {

                    if (boxes[i]) {
                        boxes[i].value = digit;
                    }

                });

                var nextIndex = Math.min(pasted.length, boxes.length - 1);

                boxes[nextIndex].focus();

                syncHiddenField();

            });

        });

        form.addEventListener('submit', function (e) {

            var value = syncHiddenField();

            if (value.length !== boxes.length) {

                e.preventDefault();

                helper.textContent = 'Please enter all ' + boxes.length + ' digits of your verification code.';
                helper.style.color = '#f87171';

                boxes.forEach(function (box) {

                    if (!box.value) {
                        box.classList.add('otp-box-error');
                    }

                });

                var firstEmpty = boxes.find(function (box) {
                    return !box.value;
                });

                if (firstEmpty) {
                    firstEmpty.focus();
                }

                return false;

            }

            verifyBtn.disabled = true;

        });

        if (boxes[0]) {
            boxes[0].focus();
        }

    })();

</script>


</body>

</html>