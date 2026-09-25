<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>CyberShield OTP Verification</title>

    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->

    <style>

        /* Email-safe responsive rules (supported by Gmail app,
           Apple Mail, and most modern clients; Outlook falls
           back gracefully to the inline styles below) */

        @media only screen and (max-width: 620px) {

            .cs-wrapper-padding {
                padding: 24px 10px !important;
            }

            .cs-card {
                width: 100% !important;
                border-radius: 10px !important;
            }

            .cs-header {
                padding: 26px 20px !important;
            }

            .cs-content {
                padding: 30px 24px !important;
            }

            .cs-otp-value {
                font-size: 30px !important;
                letter-spacing: 5px !important;
            }

            .cs-title {
                font-size: 21px !important;
            }

        }

    </style>

</head>

<body style="
    margin:0;
    padding:0;
    background:#0b1320;
    font-family:Arial, Helvetica, sans-serif;
">

<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#0b1320;">

    <tr>

        <td align="center" class="cs-wrapper-padding" style="padding:44px 15px;">

            <!-- Main Card -->
            <table
                width="600"
                cellpadding="0"
                cellspacing="0"
                role="presentation"
                class="cs-card"
                style="
                    max-width:600px;
                    width:100%;
                    background:#ffffff;
                    border-radius:16px;
                    overflow:hidden;
                    box-shadow:0 12px 34px rgba(0,0,0,0.35);
                    border:1px solid #1e293b;
                "
            >

                <!-- Top accent bar -->
                <tr>

                    <td style="
                        background:#2563eb;
                        height:4px;
                        line-height:4px;
                        font-size:0;
                    ">
                        &nbsp;
                    </td>

                </tr>


                <!-- Header -->
                <tr>

                    <td
                        align="center"
                        class="cs-header"
                        style="
                            background:#0f172a;
                            padding:36px 20px 30px;
                        "
                    >

                        <table cellpadding="0" cellspacing="0" role="presentation">

                            <tr>

                                <td align="center" style="
                                    width:56px;
                                    height:56px;
                                    background:#16233a;
                                    border:1px solid #2f4a72;
                                    border-radius:14px;
                                    font-size:26px;
                                    line-height:56px;
                                    text-align:center;
                                ">
                                    🛡️
                                </td>

                            </tr>

                        </table>


                        <div style="
                            color:#ffffff;
                            font-size:24px;
                            font-weight:bold;
                            letter-spacing:0.4px;
                            margin-top:16px;
                        ">
                            CyberShield
                        </div>

                        <div style="
                            color:#7d93b2;
                            font-size:13px;
                            margin-top:6px;
                            letter-spacing:0.3px;
                        ">
                            Secure Document Management System
                        </div>

                    </td>

                </tr>


                <!-- Content -->
                <tr>

                    <td class="cs-content" style="
                        padding:42px 45px 10px;
                        color:#1e293b;
                    ">

                        <h2 class="cs-title" style="
                            margin:0 0 16px 0;
                            font-size:23px;
                            color:#0f172a;
                            font-weight:bold;
                        ">
                            Account Verification
                        </h2>


                        <p style="
                            font-size:15px;
                            line-height:1.7;
                            margin:0 0 15px 0;
                            color:#334155;
                        ">
                            Hello,
                        </p>


                        <p style="
                            font-size:15px;
                            line-height:1.7;
                            margin:0 0 25px 0;
                            color:#334155;
                        ">
                            Your CyberShield employee account has been
                            approved by the Administrator.
                        </p>


                        <p style="
                            font-size:15px;
                            line-height:1.7;
                            margin:0 0 6px 0;
                            color:#334155;
                        ">
                            Please use the verification code below to
                            complete your account verification:
                        </p>


                        <!-- OTP Box -->
                        <table
                            width="100%"
                            cellpadding="0"
                            cellspacing="0"
                            role="presentation"
                            style="margin:26px 0;"
                        >

                            <tr>

                                <td
                                    align="center"
                                    style="
                                        background:#eef4ff;
                                        border:2px solid #2563eb;
                                        border-radius:12px;
                                        padding:26px 20px;
                                    "
                                >

                                    <div style="
                                        font-size:12px;
                                        color:#3b5a8a;
                                        text-transform:uppercase;
                                        letter-spacing:2.5px;
                                        margin-bottom:10px;
                                        font-weight:bold;
                                    ">
                                        Verification Code
                                    </div>


                                    <div class="cs-otp-value" style="
                                        font-size:38px;
                                        font-weight:bold;
                                        letter-spacing:9px;
                                        color:#1d4ed8;
                                        font-family:'Courier New', Courier, monospace;
                                    ">
                                        {{ $otp }}
                                    </div>

                                </td>

                            </tr>

                        </table>


                        <p style="
                            font-size:14px;
                            line-height:1.7;
                            color:#475569;
                            margin:0 0 20px 0;
                        ">
                            Enter this code on the CyberShield OTP
                            verification page to complete your
                            account verification.
                        </p>


                        <!-- Security Notice -->
                        <table
                            width="100%"
                            cellpadding="0"
                            cellspacing="0"
                            role="presentation"
                            style="
                                background:#eff6ff;
                                border-left:4px solid #2563eb;
                                border-radius:6px;
                                margin:26px 0;
                            "
                        >

                            <tr>

                                <td style="
                                    padding:16px 18px;
                                    font-size:13px;
                                    line-height:1.6;
                                    color:#334155;
                                ">

                                    <div style="
                                        color:#1d4ed8;
                                        font-weight:bold;
                                        font-size:13.5px;
                                        margin-bottom:4px;
                                    ">
                                        🔒 Security Notice
                                    </div>

                                    Do not share this verification code
                                    with anyone. CyberShield administrators
                                    will never ask you to disclose your OTP.

                                </td>

                            </tr>

                        </table>


                        <p style="
                            font-size:14px;
                            line-height:1.7;
                            color:#475569;
                            margin-top:6px;
                        ">
                            If you did not request this verification,
                            please contact your system administrator
                            immediately.
                        </p>


                        <p style="
                            font-size:15px;
                            line-height:1.7;
                            margin-top:28px;
                            margin-bottom:36px;
                            color:#334155;
                        ">
                            Thank you,<br>

                            <strong style="color:#0f172a;">
                                CyberShield Security Team
                            </strong>
                        </p>

                    </td>

                </tr>


                <!-- Footer -->
                <tr>

                    <td
                        align="center"
                        style="
                            background:#f8fafc;
                            border-top:1px solid #e2e8f0;
                            padding:22px 20px;
                        "
                    >

                        <div style="
                            font-size:12px;
                            color:#64748b;
                            line-height:1.7;
                        ">

                            This is an automated security message
                            from CyberShield.

                            <br>

                            Please do not reply to this email.

                        </div>

                    </td>

                </tr>

            </table>


            <!-- Sub-footer note outside the card -->
            <table width="600" cellpadding="0" cellspacing="0" role="presentation" class="cs-card" style="max-width:600px; width:100%; margin-top:18px;">

                <tr>

                    <td align="center" style="
                        font-size:11px;
                        color:#4b5b74;
                        line-height:1.6;
                        padding:0 10px;
                    ">
                        © CyberShield Secure Document Management System
                    </td>

                </tr>

            </table>

        </td>

    </tr>

</table>

</body>
</html>