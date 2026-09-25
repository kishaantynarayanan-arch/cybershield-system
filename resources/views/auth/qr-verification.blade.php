<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>QR Verification - CyberShield</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 500px;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            padding: 35px 30px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.10);
            text-align: center;
        }

        .logo {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            border-radius: 16px;
            background: #1e3a8a;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
        }

        h1 {
            color: #172033;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .employee-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .employee-name {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
        }

        .employee-email {
            margin-top: 5px;
            color: #64748b;
            font-size: 13px;
            word-break: break-word;
        }

        .qr-wrapper {
            width: 260px;
            height: 260px;
            margin: 0 auto 20px;
            padding: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #qrcode {
            width: 230px;
            height: 230px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #qrcode img,
        #qrcode canvas {
            max-width: 230px;
            max-height: 230px;
        }

        .scan-text {
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .instruction {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .status-box {
            border-radius: 12px;
            padding: 14px;
            font-size: 13px;
            line-height: 1.5;
            margin-top: 18px;
        }

        .status-waiting {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
        }

        .status-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .status-expired {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .timer {
            margin-top: 12px;
            font-size: 13px;
            color: #64748b;
        }

        .timer strong {
            color: #1e293b;
        }

        .security-note {
            margin-top: 25px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.6;
        }

        .cancel-link {
            display: inline-block;
            margin-top: 18px;
            color: #64748b;
            font-size: 13px;
            text-decoration: none;
        }

        .cancel-link:hover {
            color: #1e3a8a;
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="logo">
            CS
        </div>

        <h1>QR Verification</h1>

        <p class="subtitle">
            Scan this QR code using your phone to approve
            this first-time CyberShield login.
        </p>


        <!-- Employee Information -->

        <div class="employee-box">

            <div class="employee-name">
                {{ $user->name }}
            </div>

            <div class="employee-email">
                {{ \Illuminate\Support\Str::mask(
                    $user->email,
                    '*',
                    2,
                    max(strlen($user->email) - 6, 0)
                ) }}
            </div>

        </div>


        <!-- QR CODE -->

        <div class="qr-wrapper">

            <div id="qrcode"></div>

        </div>


        <div class="scan-text">
            Scan the QR code with your phone
        </div>

        <div class="instruction">
            After scanning, review the login information on your phone
            and press <strong>Approve Login</strong>.
        </div>


        <!-- Status -->

        <div
            id="statusBox"
            class="status-box status-waiting"
        >
            Waiting for QR approval...
        </div>


        <!-- Countdown -->

        <div class="timer">
            QR request expires in:
            <strong id="countdown">05:00</strong>
        </div>


        <a
            href="{{ route('login') }}"
            class="cancel-link"
        >
            Cancel
        </a>


        <div class="security-note">
            For your security, this QR request is temporary,
            randomly generated and can only be used once.
            After QR approval, an OTP will be sent to your
            registered email address.
        </div>

    </div>

</div>


<!-- QR Code Library -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>


<script>

    /*
    |--------------------------------------------------------------------------
    | QR LOGIN TOKEN
    |--------------------------------------------------------------------------
    */

    const qrToken = @json($challenge->token);


    /*
    |--------------------------------------------------------------------------
    | QR APPROVAL URL
    |--------------------------------------------------------------------------
    |
    | This is the URL opened when the phone scans the QR code.
    |
    */

    const qrUrl = @json($qrUrl);


    /*
    |--------------------------------------------------------------------------
    | STATUS URL
    |--------------------------------------------------------------------------
    */

    const statusUrl =
        "{{ url('/qr-login/status') }}/" + qrToken;


    /*
    |--------------------------------------------------------------------------
    | CREATE QR CODE
    |--------------------------------------------------------------------------
    */

    new QRCode(
        document.getElementById("qrcode"),
        {
            text: qrUrl,
            width: 230,
            height: 230,
            correctLevel: QRCode.CorrectLevel.H
        }
    );


    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const statusBox =
        document.getElementById("statusBox");

    const countdownElement =
        document.getElementById("countdown");


    /*
    |--------------------------------------------------------------------------
    | EXPIRY TIME
    |--------------------------------------------------------------------------
    */

    const expiresAt =
        new Date(
            @json($challenge->expires_at->toIso8601String())
        ).getTime();


    /*
    |--------------------------------------------------------------------------
    | TRACK POLLING
    |--------------------------------------------------------------------------
    */

    let pollingActive = true;


    /*
    |--------------------------------------------------------------------------
    | COUNTDOWN
    |--------------------------------------------------------------------------
    */

    function updateCountdown()
    {
        const now =
            new Date().getTime();

        const remaining =
            expiresAt - now;


        if (remaining <= 0) {

            countdownElement.innerText =
                "Expired";

            statusBox.className =
                "status-box status-expired";

            statusBox.innerText =
                "This QR verification request has expired. Please login again.";

            pollingActive = false;

            return;
        }


        const totalSeconds =
            Math.floor(
                remaining / 1000
            );


        const minutes =
            Math.floor(
                totalSeconds / 60
            );


        const seconds =
            totalSeconds % 60;


        countdownElement.innerText =
            String(minutes).padStart(2, '0')
            + ":"
            + String(seconds).padStart(2, '0');
    }


    /*
    |--------------------------------------------------------------------------
    | INITIAL COUNTDOWN
    |--------------------------------------------------------------------------
    */

    updateCountdown();


    /*
    |--------------------------------------------------------------------------
    | UPDATE EVERY SECOND
    |--------------------------------------------------------------------------
    */

    const countdownInterval =
        setInterval(
            function () {

                updateCountdown();

            },
            1000
        );


    /*
    |--------------------------------------------------------------------------
    | CHECK QR STATUS
    |--------------------------------------------------------------------------
    |
    | The computer repeatedly asks the server whether the
    | QR request has been approved.
    |
    */

    function checkQrStatus()
    {
        if (!pollingActive) {
            return;
        }


        fetch(statusUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
        .then(response => {

            if (!response.ok) {
                throw new Error(
                    'Unable to check QR status.'
                );
            }

            return response.json();
        })
        .then(data => {

            /*
            |--------------------------------------------------------------------------
            | APPROVED
            |--------------------------------------------------------------------------
            */

            if (data.status === 'approved') {

                pollingActive = false;

                clearInterval(
                    countdownInterval
                );


                statusBox.className =
                    "status-box status-success";

                statusBox.innerText =
                    "QR approved successfully. Redirecting to OTP verification...";


                /*
                |--------------------------------------------------------------------------
                | REDIRECT TO OTP
                |--------------------------------------------------------------------------
                */

                setTimeout(
                    function () {

                        window.location.href =
                            data.redirect;

                    },
                    1000
                );

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | EXPIRED
            |--------------------------------------------------------------------------
            */

            if (data.status === 'expired') {

                pollingActive = false;

                clearInterval(
                    countdownInterval
                );

                statusBox.className =
                    "status-box status-expired";

                statusBox.innerText =
                    "This QR verification request has expired. Please login again.";

                countdownElement.innerText =
                    "Expired";

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | INVALID
            |--------------------------------------------------------------------------
            */

            if (data.status === 'invalid') {

                pollingActive = false;

                clearInterval(
                    countdownInterval
                );

                statusBox.className =
                    "status-box status-expired";

                statusBox.innerText =
                    "This QR verification request is invalid.";

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | USED
            |--------------------------------------------------------------------------
            */

            if (data.status === 'used') {

                pollingActive = false;

                clearInterval(
                    countdownInterval
                );

                statusBox.className =
                    "status-box status-expired";

                statusBox.innerText =
                    "This QR verification request has already been used.";

                return;
            }

        })
        .catch(error => {

            console.error(
                'QR status error:',
                error
            );

        });
    }


    /*
    |--------------------------------------------------------------------------
    | START POLLING
    |--------------------------------------------------------------------------
    |
    | Check every 2 seconds.
    |
    */

    checkQrStatus();

    const pollingInterval =
        setInterval(
            checkQrStatus,
            2000
        );

</script>

</body>
</html>