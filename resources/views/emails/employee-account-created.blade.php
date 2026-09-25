<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CyberShield Employee Account</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; padding: 30px;">

    <div style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px;">

        <h2>Welcome to CyberShield</h2>

        <p>Hello {{ $employee->name }},</p>

        <p>
            Your CyberShield employee account has been successfully created by the Administrator.
        </p>

        <h3>Login Details</h3>

        <p>
            <strong>Email:</strong> {{ $employee->email }}
        </p>

        <p>
            <strong>Password:</strong> {{ $plainPassword }}
        </p>

        <p>
            Please keep your login details secure and do not share your password with anyone.
        </p>

        <p>
            You can now log in to the CyberShield system using your registered email address.
        </p>

        <br>

        <p>
            Thank you,<br>
            <strong>CyberShield Administration</strong>
        </p>

    </div>

</body>
</html>