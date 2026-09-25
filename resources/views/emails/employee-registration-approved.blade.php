<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        CyberShield Employee Registration Approved
    </title>

</head>


<body style="
    margin:0;
    padding:0;
    background:#f4f7fb;
    font-family:Arial, Helvetica, sans-serif;
">


<table width="100%"
       cellpadding="0"
       cellspacing="0"
       role="presentation"
       style="
            background:#f4f7fb;
            padding:30px 15px;
       ">

    <tr>

        <td align="center">


            <table width="100%"
                   cellpadding="0"
                   cellspacing="0"
                   role="presentation"
                   style="
                        max-width:600px;
                        background:#ffffff;
                        border-radius:16px;
                        overflow:hidden;
                        box-shadow:0 8px 25px rgba(0,0,0,0.08);
                   ">


                {{-- HEADER --}}
                <tr>

                    <td style="
                        background:#0b1120;
                        padding:28px 30px;
                        text-align:center;
                    ">

                        <div style="
                            font-size:25px;
                            font-weight:700;
                            color:#ffffff;
                        ">

                            CyberShield

                        </div>

                        <div style="
                            margin-top:6px;
                            font-size:13px;
                            color:#cbd5e1;
                        ">

                            AI-Powered Confidential File Security System

                        </div>

                    </td>

                </tr>


                {{-- BODY --}}
                <tr>

                    <td style="
                        padding:34px 32px;
                    ">


                        <h2 style="
                            margin:0 0 16px;
                            color:#172033;
                            font-size:22px;
                        ">

                            Registration Approved

                        </h2>


                        <p style="
                            margin:0 0 18px;
                            color:#475569;
                            line-height:1.7;
                        ">

                            Hello

                            <strong>
                                {{ $user->name }}
                            </strong>,

                        </p>


                        <p style="
                            margin:0 0 22px;
                            color:#475569;
                            line-height:1.7;
                        ">

                            Your CyberShield employee account has been
                            approved successfully by the Administrator.

                        </p>


                        {{-- ACCOUNT INFORMATION --}}
                        <table width="100%"
                               cellpadding="0"
                               cellspacing="0"
                               role="presentation"
                               style="
                                    background:#f8fafc;
                                    border:1px solid #e2e8f0;
                                    border-radius:12px;
                                    margin-bottom:24px;
                               ">

                            <tr>

                                <td style="
                                    padding:20px;
                                ">


                                    <div style="
                                        font-size:11px;
                                        color:#94a3b8;
                                        text-transform:uppercase;
                                        margin-bottom:5px;
                                    ">

                                        Name

                                    </div>


                                    <div style="
                                        font-size:14px;
                                        font-weight:700;
                                        color:#172033;
                                        margin-bottom:18px;
                                    ">

                                        {{ $user->name }}

                                    </div>


                                    <div style="
                                        font-size:11px;
                                        color:#94a3b8;
                                        text-transform:uppercase;
                                        margin-bottom:5px;
                                    ">

                                        Email Address

                                    </div>


                                    <div style="
                                        font-size:14px;
                                        font-weight:700;
                                        color:#172033;
                                        margin-bottom:18px;
                                    ">

                                        {{ $user->email }}

                                    </div>


                                    <div style="
                                        font-size:11px;
                                        color:#94a3b8;
                                        text-transform:uppercase;
                                        margin-bottom:5px;
                                    ">

                                        Account Status

                                    </div>


                                    <div style="
                                        display:inline-block;
                                        padding:6px 12px;
                                        background:#dcfce7;
                                        color:#166534;
                                        font-size:13px;
                                        font-weight:700;
                                        border-radius:20px;
                                    ">

                                        Approved

                                    </div>


                                </td>

                            </tr>

                        </table>


                        {{-- NEXT STEP --}}
                        <div style="
                            background:#eff6ff;
                            border:1px solid #bfdbfe;
                            border-radius:12px;
                            padding:18px;
                            margin-bottom:22px;
                        ">

                            <div style="
                                font-size:15px;
                                font-weight:700;
                                color:#1e40af;
                                margin-bottom:8px;
                            ">

                                Next Step

                            </div>


                            <div style="
                                font-size:14px;
                                color:#475569;
                                line-height:1.7;
                            ">

                                You may now sign in to CyberShield using
                                your registered email address and password.

                                If this is your first login, complete the
                                required security verification steps shown
                                by the system.

                            </div>

                        </div>


                        <p style="
                            margin:0;
                            color:#64748b;
                            font-size:13px;
                            line-height:1.7;
                        ">

                            If you did not create this account,
                            please contact your CyberShield Administrator.

                        </p>


                    </td>

                </tr>


                {{-- FOOTER --}}
                <tr>

                    <td style="
                        background:#f8fafc;
                        padding:20px 30px;
                        text-align:center;
                        border-top:1px solid #e2e8f0;
                    ">

                        <div style="
                            font-size:12px;
                            color:#94a3b8;
                            line-height:1.6;
                        ">

                            This is an automated security notification
                            from CyberShield.

                            <br>

                            Please do not reply to this email.

                        </div>

                    </td>

                </tr>


            </table>


        </td>

    </tr>

</table>


</body>

</html>