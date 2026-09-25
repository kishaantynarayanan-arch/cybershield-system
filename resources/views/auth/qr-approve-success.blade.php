<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Approved - CyberShield</title>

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
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 430px;
        }

        .card {
            background: #ffffff;
            border-radius: 18px;
            padding: 35px 25px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.10);
            text-align: center;
        }

        .success-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: bold;
        }

        h1 {
            font-size: 24px;
            color: #172033;
            margin-bottom: 10px;
        }

        .message {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .employee {
            font-weight: 700;
            color: #1e293b;
        }

        .info-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 15px;
            color: #166534;
            font-size: 13px;
            line-height: 1.6;
        }

        .waiting {
            margin-top: 18px;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.5;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="success-icon">
            ✓
        </div>

        <h1>Login Approved</h1>

        <p class="message">
            The login request for
            <span class="employee">
                {{ $user->name }}
            </span>
            has been successfully approved.
        </p>

        <div class="info-box">
            <strong>QR verification completed.</strong><br>
            The computer will now continue with the
            next security verification step.
        </div>

        <div class="waiting">
            Please return to the computer where you started
            the CyberShield login.
        </div>

    </div>

</div>

</body>
</html>