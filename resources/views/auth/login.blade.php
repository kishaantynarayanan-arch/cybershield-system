<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In — CyberShield</title>

    <meta
        name="description"
        content="Sign in to CyberShield to continue protecting confidential files with Artificial Intelligence."
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        :root {
            --bg: #050B18;
            --bg-deep: #071126;
            --primary: #2563EB;
            --secondary: #3B82F6;
            --glow: #60A5FA;

            --card: #0D1930;
            --card-raised: #111F3A;

            --text: #F5F9FF;
            --text-secondary: #B8C7DC;
            --text-muted: #71819A;

            --border: rgba(148, 163, 184, 0.14);
            --input-bg: rgba(3, 12, 28, 0.72);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;

            /*
             * IMPORTANT:
             * Keep the authentication page fixed inside the viewport.
             */
            width: 100%;
            height: 100dvh;
            min-height: 100dvh;

            overflow: hidden;
        }

        h1,
        h2,
        h3,
        .display-font {
            font-family: 'Manrope', 'Inter', sans-serif;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        p {
            color: var(--text-secondary);
        }

        a {
            text-decoration: none;
        }

        ::selection {
            background: var(--primary);
            color: #fff;
        }

        /* =========================================================
           PAGE SHELL
        ========================================================= */

        .auth-shell {
            width: 100%;
            height: 100dvh;
            min-height: 100dvh;

            display: flex;

            overflow: hidden;
        }

        /* =========================================================
           LEFT PANEL
        ========================================================= */

        .auth-left {
            flex: 0 0 50%;
            max-width: 50%;

            position: relative;

            height: 100dvh;
            min-height: 100dvh;

            padding: 34px 64px;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                radial-gradient(
                    circle at 20% 15%,
                    rgba(37, 99, 235, 0.32),
                    transparent 45%
                ),
                radial-gradient(
                    circle at 82% 78%,
                    rgba(96, 165, 250, 0.18),
                    transparent 42%
                ),
                linear-gradient(
                    160deg,
                    #050B18 0%,
                    #091631 55%,
                    #050B18 100%
                );

            overflow: hidden;
        }

        .grid-pattern {
            position: absolute;
            inset: 0;

            background-image:
                linear-gradient(
                    rgba(96, 165, 250, 0.035) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(96, 165, 250, 0.035) 1px,
                    transparent 1px
                );

            background-size: 42px 42px;

            mask-image:
                radial-gradient(
                    circle at 50% 45%,
                    black 20%,
                    transparent 78%
                );

            pointer-events: none;
        }

        .glow-circle {
            position: absolute;

            border-radius: 50%;

            filter: blur(45px);

            opacity: 0.28;

            animation: pulseGlow 6s ease-in-out infinite;

            pointer-events: none;
        }

        @keyframes pulseGlow {
            0%,
            100% {
                opacity: 0.22;
                transform: scale(1);
            }

            50% {
                opacity: 0.42;
                transform: scale(1.08);
            }
        }

        .float-dot {
            position: absolute;

            border-radius: 50%;

            background: var(--glow);

            filter: blur(1px);

            opacity: 0.55;

            animation: floatDot 7s ease-in-out infinite;
        }

        @keyframes floatDot {
            0%,
            100% {
                transform: translateY(0) translateX(0);
            }

            50% {
                transform: translateY(-14px) translateX(6px);
            }
        }

        .auth-left-inner {
            position: relative;
            z-index: 1;

            width: 100%;
            max-width: 680px;

            /*
             * Keeps everything inside the viewport.
             */
            height: 100%;

            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* =========================================================
           BRAND
        ========================================================= */

        .brand-logo {
            display: flex;
            align-items: center;

            gap: 10px;

            color: var(--text);

            font-family: 'Manrope', sans-serif;

            font-size: 1.28rem;
            font-weight: 800;

            margin-bottom: 24px;
        }

        .brand-logo .shield-emoji {
            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid rgba(96, 165, 250, 0.30);

            border-radius: 11px;

            background:
                linear-gradient(
                    145deg,
                    rgba(37, 99, 235, 0.20),
                    rgba(15, 35, 70, 0.65)
                );

            font-size: 1.25rem;

            filter:
                drop-shadow(
                    0 0 12px rgba(96, 165, 250, 0.40)
                );
        }

        .brand-logo::after {
            content: "SECURE DOCUMENT PROTECTION";

            color: var(--glow);

            font-family: 'Inter', sans-serif;

            font-size: 0.63rem;
            font-weight: 700;

            letter-spacing: 0.16em;

            padding-left: 10px;

            border-left: 1px solid rgba(96, 165, 250, 0.25);
        }

        /* =========================================================
           LEFT CONTENT
        ========================================================= */

        .auth-left h1 {
            font-size: clamp(2.8rem, 4.1vw, 4.1rem);

            line-height: 0.98;

            margin: 0 0 16px;

            max-width: 520px;
        }

        .auth-left h1::first-line {
            color: #F8FBFF;
        }

        .auth-left p.lead {
            max-width: 620px;

            font-size: 1.02rem;

            line-height: 1.6;

            color: var(--text-secondary);

            margin-bottom: 13px;
        }

        /* =========================================================
           TYPEWRITER
        ========================================================= */

        .typing-line {
            display: flex;
            align-items: center;

            min-height: 25px;

            border-left: 2px solid var(--glow);

            padding-left: 12px;

            margin-bottom: 18px;

            font-family:
                'Inter',
                monospace;

            font-size: 0.88rem;

            font-weight: 500;

            color: var(--glow);

            text-shadow:
                0 0 12px rgba(96, 165, 250, 0.25);

            white-space: nowrap;
        }

        .typing-line .cursor {
            animation: blink 1s step-start infinite;
            margin-left: 2px;
        }

        @keyframes blink {
            50% {
                opacity: 0;
            }
        }

        /* =========================================================
           ILLUSTRATION
        ========================================================= */

        .auth-illustration {
            width: 100%;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 0 12px;

            animation: floatY 6s ease-in-out infinite;
        }

        @keyframes floatY {
            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .auth-illustration svg {
            width: 100%;
            max-width: 390px;

            height: auto;

            filter:
                drop-shadow(
                    0 0 28px rgba(37, 99, 235, 0.28)
                );
        }

        /* =========================================================
           WHY CYBERSHIELD
        ========================================================= */

        .why-register h5 {
            font-size: 0.75rem;

            text-transform: uppercase;

            letter-spacing: 0.14em;

            color: var(--glow);

            font-weight: 700;

            margin-bottom: 11px;
        }

        .why-list {
            list-style: none;

            padding: 0;
            margin: 0;

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 8px 22px;
        }

        .why-list li {
            display: flex;
            align-items: center;

            gap: 9px;

            font-size: 0.84rem;

            color: var(--text-secondary);

            line-height: 1.25;
        }

        .why-check {
            flex: 0 0 22px;

            width: 22px;
            height: 22px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(
                    135deg,
                    var(--primary),
                    var(--secondary)
                );

            font-size: 0.62rem;

            font-weight: 800;

            color: #fff;

            box-shadow:
                0 0 12px rgba(37, 99, 235, 0.35);
        }

        /* =========================================================
           RIGHT PANEL
        ========================================================= */

        .auth-right {
            flex: 0 0 50%;
            max-width: 50%;

            height: 100dvh;
            min-height: 100dvh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 24px 50px;

            position: relative;

            background:
                radial-gradient(
                    circle at 50% 40%,
                    rgba(37, 99, 235, 0.055),
                    transparent 45%
                ),
                #050A17;

            overflow: hidden;
        }

        .auth-right-inner {
            width: 100%;

            max-width: 470px;

            /*
             * The entire right section stays within viewport.
             */
            max-height: 100%;
        }

        /* =========================================================
           AUTH CARD
        ========================================================= */

        .auth-card {
            width: 100%;

            background:
                linear-gradient(
                    180deg,
                    rgba(17, 31, 58, 0.88),
                    rgba(9, 20, 40, 0.88)
                );

            border: 1px solid var(--border);

            border-radius: 22px;

            padding: 30px 34px;

            backdrop-filter:
                blur(18px)
                saturate(160%);

            -webkit-backdrop-filter:
                blur(18px)
                saturate(160%);

            box-shadow:
                0 25px 65px rgba(0, 0, 0, 0.42),
                0 0 50px rgba(37, 99, 235, 0.07);

            opacity: 0;

            transform: translateY(20px);

            animation:
                cardIn 0.65s ease forwards 0.1s;
        }

        @keyframes cardIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .auth-card h2 {
            font-size: 1.8rem;

            margin-bottom: 6px;

            color: #F7FAFF;
        }

        .auth-card .card-sub {
            font-size: 0.98rem;

            margin-bottom: 24px;

            color: var(--text-secondary);
        }

        /* =========================================================
           FORM
        ========================================================= */

        .form-label-cyber {
            font-size: 0.94rem;

            font-weight: 600;

            color: #D8E3F3;

            margin-bottom: 8px;

            display: block;
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap .field-icon {
            position: absolute;

            left: 15px;
            top: 50%;

            transform: translateY(-50%);

            color: #71819A;

            font-size: 1rem;

            pointer-events: none;

            transition:
                color 0.25s ease;
        }

        .input-cyber {
            width: 100%;

            min-height: 48px;

            background: var(--input-bg);

            border: 1px solid rgba(148, 163, 184, 0.15);

            color: #fff;

            border-radius: 11px;

            padding:
                0.72rem
                3.8rem
                0.72rem
                2.75rem;

            font-size: 0.96rem;

            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease,
                background 0.25s ease;
        }

        .input-cyber::placeholder {
            color: #687790;
        }

        .input-cyber:focus {
            outline: none;

            border-color: var(--glow);

            background:
                rgba(3, 12, 28, 0.90);

            box-shadow:
                0 0 0 4px rgba(96, 165, 250, 0.12);
        }

        .input-cyber.is-invalid {
            border-color: #EF4444;
        }

        .input-icon-wrap:focus-within .field-icon {
            color: var(--glow);
        }

        .input-group-cyber {
            position: relative;

            margin-bottom: 17px;
        }

        .toggle-pass {
            position: absolute;

            right: 13px;
            top: 50%;

            transform: translateY(-50%);

            background: none;

            border: none;

            color: #8FA0B8;

            font-size: 0.86rem;

            font-weight: 600;

            cursor: pointer;

            padding: 5px;

            z-index: 2;
        }

        .toggle-pass:hover {
            color: var(--glow);
        }

        .field-error {
            color: #FCA5A5;

            font-size: 0.84rem;

            margin-top: 6px;
        }

        /* =========================================================
           REMEMBER / FORGOT
        ========================================================= */

        .form-row-between {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 20px;

            flex-wrap: wrap;

            gap: 10px;
        }

        .remember-check {
            display: flex;

            align-items: center;

            gap: 9px;
        }

        .remember-check input {
            width: 17px;
            height: 17px;

            accent-color: var(--primary);

            cursor: pointer;
        }

        .remember-check label {
            font-size: 0.91rem;

            color: var(--text-secondary);

            cursor: pointer;

            margin: 0;
        }

        .forgot-link {
            font-size: 0.91rem;

            color: var(--glow);

            font-weight: 600;

            position: relative;
        }

        .forgot-link::after {
            content: "";

            position: absolute;

            left: 0;
            right: 0;
            bottom: -3px;

            height: 1.5px;

            background: var(--glow);

            transform: scaleX(0);

            transform-origin: left;

            transition:
                transform 0.25s ease;
        }

        .forgot-link:hover::after {
            transform: scaleX(1);
        }

        /* =========================================================
           LOGIN BUTTON
        ========================================================= */

        .btn-login {
            width: 100%;

            border: none;

            border-radius: 12px;

            min-height: 49px;

            padding: 0.75rem 1.5rem;

            font-weight: 700;

            font-size: 1rem;

            color: #fff;

            background:
                linear-gradient(
                    135deg,
                    var(--primary),
                    var(--secondary)
                );

            box-shadow:
                0 0 0 rgba(37, 99, 235, 0);

            transition:
                box-shadow 0.3s ease,
                transform 0.25s ease;
        }

        .btn-login:hover {
            box-shadow:
                0 10px 32px rgba(37, 99, 235, 0.42);

            transform: translateY(-2px);

            color: #fff;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login:disabled {
            opacity: 0.75;

            cursor: not-allowed;

            transform: none;
        }

        /* =========================================================
           SPINNER
        ========================================================= */

        .spinner-cyber {
            width: 18px;
            height: 18px;

            border: 2.5px solid rgba(255, 255, 255, 0.35);

            border-top-color: #fff;

            border-radius: 50%;

            animation:
                spinCyber 0.7s linear infinite;

            display: none;
        }

        @keyframes spinCyber {
            to {
                transform: rotate(360deg);
            }
        }

        /* =========================================================
           REGISTER
        ========================================================= */

        .register-row {
            text-align: center;

            margin-top: 17px;

            font-size: 0.94rem;

            color: var(--text-secondary);
        }

        .register-row a {
            color: var(--glow);

            font-weight: 700;

            position: relative;
        }

        .register-row a::after {
            content: "";

            position: absolute;

            left: 0;
            right: 0;
            bottom: -3px;

            height: 1.5px;

            background: var(--glow);

            transform: scaleX(0);

            transform-origin: left;

            transition:
                transform 0.25s ease;
        }

        .register-row a:hover::after {
            transform: scaleX(1);
        }

        /* =========================================================
           SECURITY MESSAGE
        ========================================================= */

        .security-msg {
            display: flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            font-size: 0.84rem;

            line-height: 1.45;

            color: #8FA0B8;

            margin-top: 17px;

            text-align: center;
        }

        .auth-footer-note {
            text-align: center;

            font-size: 0.79rem;

            line-height: 1.45;

            color: #687790;

            margin-top: 14px;
        }

        /* =========================================================
           ALERTS
        ========================================================= */

        .alert-cyber {
            border-radius: 11px;

            padding: 12px 15px;

            font-size: 0.86rem;

            margin-bottom: 17px;

            border: 1px solid;
        }

        .alert-cyber.error {
            background:
                rgba(239, 68, 68, 0.08);

            border-color:
                rgba(239, 68, 68, 0.35);

            color: #FCA5A5;
        }

        .alert-cyber.success {
            background:
                rgba(34, 197, 94, 0.08);

            border-color:
                rgba(34, 197, 94, 0.35);

            color: #86EFAC;
        }

        .alert-cyber ul {
            margin: 0;

            padding-left: 18px;
        }

        /* =========================================================
           NEED HELP
        ========================================================= */

        .need-help {
            margin-top: 12px;

            text-align: center;

            padding: 12px 18px;

            border: 1px solid var(--border);

            border-radius: 14px;

            background:
                rgba(13, 25, 48, 0.48);

            backdrop-filter: blur(10px);

            -webkit-backdrop-filter: blur(10px);
        }

        .need-help .help-icon {
            font-size: 1.05rem;

            margin-bottom: 3px;

            display: inline-block;
        }

        .need-help h6 {
            font-size: 0.88rem;

            font-weight: 700;

            color: #fff;

            margin-bottom: 2px;
        }

        .need-help p {
            font-size: 0.78rem;

            line-height: 1.35;

            margin: 0;

            color: #8A97AC;
        }

        /* =========================================================
           LARGE LAPTOP / SMALL DESKTOP
        ========================================================= */

        @media (max-width: 1300px) {

            .auth-left {
                padding: 28px 48px;
            }

            .auth-right {
                padding: 20px 36px;
            }

            .auth-left h1 {
                font-size: clamp(2.65rem, 4vw, 3.6rem);
            }

            .auth-illustration svg {
                max-width: 330px;
            }

            .auth-card {
                padding: 27px 30px;
            }
        }

        /* =========================================================
           LOWER HEIGHT LAPTOPS
        ========================================================= */

        @media (max-height: 800px) and (min-width: 992px) {

            .auth-left {
                padding-top: 20px;
                padding-bottom: 20px;
            }

            .brand-logo {
                margin-bottom: 16px;
            }

            .brand-logo .shield-emoji {
                width: 38px;
                height: 38px;
            }

            .auth-left h1 {
                font-size: 3rem;

                margin-bottom: 11px;
            }

            .auth-left p.lead {
                font-size: 0.92rem;

                line-height: 1.45;

                margin-bottom: 8px;
            }

            .typing-line {
                margin-bottom: 7px;

                font-size: 0.82rem;
            }

            .auth-illustration {
                margin-bottom: 4px;
            }

            .auth-illustration svg {
                max-width: 285px;
            }

            .why-register h5 {
                margin-bottom: 7px;
            }

            .why-list {
                gap: 6px 18px;
            }

            .why-list li {
                font-size: 0.78rem;
            }

            .why-check {
                width: 19px;
                height: 19px;

                flex-basis: 19px;
            }

            .auth-card {
                padding: 23px 29px;
            }

            .auth-card h2 {
                font-size: 1.65rem;
            }

            .auth-card .card-sub {
                margin-bottom: 18px;
            }

            .input-group-cyber {
                margin-bottom: 13px;
            }

            .input-cyber {
                min-height: 44px;
            }

            .form-row-between {
                margin-bottom: 15px;
            }

            .btn-login {
                min-height: 45px;
            }

            .register-row {
                margin-top: 13px;
            }

            .security-msg {
                margin-top: 12px;
            }

            .auth-footer-note {
                margin-top: 9px;
            }

            .need-help {
                padding: 9px 16px;

                margin-top: 8px;
            }
        }

        /* =========================================================
           TABLET / MOBILE
        ========================================================= */

        @media (max-width: 991px) {

            /*
             * On smaller screens the two-column layout becomes
             * a vertical layout. The desktop version remains
             * completely fixed.
             */
            body {
                overflow-y: auto;
                height: auto;
                min-height: 100dvh;
            }

            .auth-shell {
                height: auto;
                min-height: 100dvh;

                overflow: visible;

                flex-direction: column;
            }

            .auth-left,
            .auth-right {
                flex: 0 0 100%;
                max-width: 100%;

                height: auto;
                min-height: auto;
            }

            .auth-left {
                padding: 42px 40px 34px;
            }

            .auth-left-inner {
                height: auto;
            }

            .auth-right {
                padding: 0 30px 40px;

                overflow: visible;
            }

            .auth-card {
                margin-top: -5px;
            }

            .auth-illustration svg {
                max-width: 310px;
            }
        }

        /* =========================================================
           MOBILE
        ========================================================= */

        @media (max-width: 576px) {

            .auth-left {
                padding: 32px 22px 25px;
            }

            .brand-logo {
                font-size: 1.12rem;

                margin-bottom: 22px;
            }

            .brand-logo::after {
                display: none;
            }

            .auth-left h1 {
                font-size: 2.55rem;
            }

            .auth-left p.lead {
                font-size: 0.91rem;
            }

            .typing-line {
                font-size: 0.78rem;

                white-space: normal;
            }

            .auth-illustration {
                display: none;
            }

            .why-list {
                grid-template-columns: 1fr;
            }

            .auth-right {
                padding: 0 18px 32px;
            }

            .auth-card {
                padding: 26px 21px;

                border-radius: 18px;
            }

            .auth-card h2 {
                font-size: 1.55rem;
            }

            .need-help {
                padding: 14px 16px;
            }
        }

        /* =========================================================
           REDUCED MOTION
        ========================================================= */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<div class="auth-shell">

    <!-- =========================================================
         LEFT PANEL
    ========================================================== -->

    <div class="auth-left">

        <div class="grid-pattern"></div>

        <div
            class="glow-circle"
            style="
                width:220px;
                height:220px;
                background:#2563EB;
                top:8%;
                right:8%;
            "
        ></div>

        <div
            class="glow-circle"
            style="
                width:180px;
                height:180px;
                background:#60A5FA;
                bottom:10%;
                left:6%;
                animation-delay:2s;
            "
        ></div>

        <div
            class="float-dot"
            style="
                width:6px;
                height:6px;
                top:16%;
                left:70%;
                animation-delay:0s;
            "
        ></div>

        <div
            class="float-dot"
            style="
                width:4px;
                height:4px;
                top:60%;
                left:12%;
                animation-delay:1.5s;
            "
        ></div>

        <div
            class="float-dot"
            style="
                width:8px;
                height:8px;
                top:78%;
                left:66%;
                animation-delay:3s;
            "
        ></div>

        <div
            class="float-dot"
            style="
                width:5px;
                height:5px;
                top:28%;
                left:5%;
                animation-delay:2.2s;
            "
        ></div>


        <div class="auth-left-inner">

            <!-- BRAND -->

            <a
                href="{{ route('welcome') }}"
                class="brand-logo"
            >
                <span class="shield-emoji">🛡</span>
                CyberShield
            </a>


            <!-- HEADING -->

            <h1>
                Welcome<br>
                Back.
            </h1>

            <p class="lead">
                Sign in to continue protecting confidential files
                with Artificial Intelligence.
            </p>


            <!-- TYPEWRITER -->

            <div class="typing-line">
                <span id="typedText"></span>
                <span class="cursor">|</span>
            </div>


            <!-- CYBERSECURITY ILLUSTRATION -->

            <div class="auth-illustration">

                <svg
                    viewBox="0 0 400 360"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <defs>

                        <linearGradient
                            id="shieldGrad3"
                            x1="0"
                            y1="0"
                            x2="1"
                            y2="1"
                        >
                            <stop
                                offset="0%"
                                stop-color="#3B82F6"
                            />

                            <stop
                                offset="100%"
                                stop-color="#60A5FA"
                            />
                        </linearGradient>

                        <radialGradient
                            id="glowGrad3"
                            cx="50%"
                            cy="50%"
                            r="50%"
                        >
                            <stop
                                offset="0%"
                                stop-color="#2563EB"
                                stop-opacity="0.45"
                            />

                            <stop
                                offset="100%"
                                stop-color="#2563EB"
                                stop-opacity="0"
                            />
                        </radialGradient>

                    </defs>


                    <!-- GLOW -->

                    <circle
                        cx="200"
                        cy="170"
                        r="160"
                        fill="url(#glowGrad3)"
                    />


                    <!-- NETWORK LINES -->

                    <g
                        stroke="#3B82F6"
                        stroke-width="1"
                        opacity="0.35"
                    >

                        <line
                            x1="70"
                            y1="90"
                            x2="200"
                            y2="170"
                        />

                        <line
                            x1="330"
                            y1="90"
                            x2="200"
                            y2="170"
                        />

                        <line
                            x1="70"
                            y1="260"
                            x2="200"
                            y2="170"
                        />

                        <line
                            x1="330"
                            y1="260"
                            x2="200"
                            y2="170"
                        />

                        <line
                            x1="200"
                            y1="40"
                            x2="200"
                            y2="170"
                        />

                    </g>


                    <!-- NETWORK NODES -->

                    <circle
                        cx="70"
                        cy="90"
                        r="5"
                        fill="#60A5FA"
                    />

                    <circle
                        cx="330"
                        cy="90"
                        r="5"
                        fill="#60A5FA"
                    />

                    <circle
                        cx="70"
                        cy="260"
                        r="5"
                        fill="#60A5FA"
                    />

                    <circle
                        cx="330"
                        cy="260"
                        r="5"
                        fill="#60A5FA"
                    />


                    <!-- AI BRAIN -->

                    <g
                        transform="translate(160,20)"
                        opacity="0.9"
                    >

                        <circle
                            cx="40"
                            cy="20"
                            r="20"
                            fill="#111827"
                            stroke="#60A5FA"
                            stroke-width="2.5"
                        />

                        <path
                            d="M28 16c4-6 20-6 24 0M26 24c6 5 18 5 28 0"
                            stroke="#60A5FA"
                            stroke-width="1.6"
                            fill="none"
                            opacity="0.7"
                        />

                        <circle
                            cx="32"
                            cy="18"
                            r="1.6"
                            fill="#60A5FA"
                        />

                        <circle
                            cx="48"
                            cy="18"
                            r="1.6"
                            fill="#60A5FA"
                        />

                        <circle
                            cx="40"
                            cy="26"
                            r="1.6"
                            fill="#60A5FA"
                        />

                    </g>


                    <!-- SHIELD -->

                    <path
                        d="
                            M200 60
                            L290 92
                            V172
                            C290 232 250 272 200 295
                            C150 272 110 232 110 172
                            V92
                            Z
                        "
                        fill="#111827"
                        stroke="url(#shieldGrad3)"
                        stroke-width="3"
                    />

                    <path
                        d="
                            M200 88
                            L262 112
                            V170
                            C262 214 232 246 200 264
                            C168 246 138 214 138 170
                            V112
                            Z
                        "
                        fill="url(#shieldGrad3)"
                        opacity="0.15"
                    />


                    <!-- LOCK -->

                    <rect
                        x="172"
                        y="160"
                        width="56"
                        height="42"
                        rx="7"
                        fill="#0B1120"
                        stroke="#60A5FA"
                        stroke-width="2.5"
                    />

                    <path
                        d="
                            M183 160
                            V144
                            a17 17 0 0 1 34 0
                            V160
                        "
                        fill="none"
                        stroke="#60A5FA"
                        stroke-width="4.5"
                    />

                    <circle
                        cx="200"
                        cy="180"
                        r="5.5"
                        fill="#60A5FA"
                    />


                    <!-- SECURE DOCUMENT -->

                    <g transform="translate(240,220)">

                        <rect
                            x="0"
                            y="0"
                            width="60"
                            height="76"
                            rx="6"
                            fill="#0B1120"
                            stroke="#3B82F6"
                            stroke-width="2"
                        />

                        <line
                            x1="12"
                            y1="18"
                            x2="48"
                            y2="18"
                            stroke="#3B82F6"
                            stroke-width="2.5"
                            opacity="0.7"
                        />

                        <line
                            x1="12"
                            y1="30"
                            x2="48"
                            y2="30"
                            stroke="#3B82F6"
                            stroke-width="2.5"
                            opacity="0.5"
                        />

                        <line
                            x1="12"
                            y1="42"
                            x2="34"
                            y2="42"
                            stroke="#3B82F6"
                            stroke-width="2.5"
                            opacity="0.5"
                        />

                        <circle
                            cx="46"
                            cy="60"
                            r="12"
                            fill="#111827"
                            stroke="#60A5FA"
                            stroke-width="2"
                        />

                        <path
                            d="
                                M40 60
                                l4 4
                                l8-8
                            "
                            fill="none"
                            stroke="#60A5FA"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                    </g>


                    <!-- CLOUD -->

                    <g opacity="0.85">

                        <ellipse
                            cx="100"
                            cy="230"
                            rx="30"
                            ry="16"
                            fill="#111827"
                            stroke="#3B82F6"
                            stroke-width="2"
                        />

                        <ellipse
                            cx="122"
                            cy="222"
                            rx="20"
                            ry="12"
                            fill="#111827"
                            stroke="#3B82F6"
                            stroke-width="2"
                        />

                    </g>

                </svg>

            </div>


            <!-- WHY CYBERSHIELD -->

            <div class="why-register">

                <h5>
                    Why CyberShield?
                </h5>

                <ul class="why-list">

                    <li>
                        <span class="why-check">✓</span>
                        <span>AI-powered confidential file protection</span>
                    </li>

                    <li>
                        <span class="why-check">✓</span>
                        <span>Intelligent risk detection</span>
                    </li>

                    <li>
                        <span class="why-check">✓</span>
                        <span>Real-time security monitoring</span>
                    </li>

                    <li>
                        <span class="why-check">✓</span>
                        <span>Secure file sharing</span>
                    </li>

                    <li>
                        <span class="why-check">✓</span>
                        <span>Investigation workflow</span>
                    </li>

                    <li>
                        <span class="why-check">✓</span>
                        <span>Role-based access control</span>
                    </li>

                </ul>

            </div>

        </div>

    </div>


    <!-- =========================================================
         RIGHT PANEL
    ========================================================== -->

    <div class="auth-right">

        <div class="auth-right-inner">

            <div class="auth-card">

                <!-- FORM HEADER -->

                <h2>
                    Sign In
                </h2>

                <p class="card-sub">
                    Access your CyberShield account securely.
                </p>


                <!-- VALIDATION ERRORS -->

                @if ($errors->any())

                    <div class="alert-cyber error">

                        <ul>

                            @foreach ($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <!-- SUCCESS STATUS -->

                @if (session('status'))

                    <div class="alert-cyber success">
                        {{ session('status') }}
                    </div>

                @endif


                <!-- LOGIN FORM -->

                <form
                    method="POST"
                    action="{{ route('login') }}"
                    id="loginForm"
                    novalidate
                >

                    @csrf


                    <!-- EMAIL -->

                    <div class="input-group-cyber">

                        <label
                            class="form-label-cyber"
                            for="email"
                        >
                            Email Address
                        </label>

                        <div class="input-icon-wrap">

                            <span class="field-icon">
                                ✉
                            </span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="input-cyber @error('email') is-invalid @enderror"
                                placeholder="you@company.com"
                                value="{{ old('email') }}"
                                required
                                autofocus
                            >

                        </div>

                        @error('email')

                            <div class="field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- PASSWORD -->

                    <div class="input-group-cyber">

                        <label
                            class="form-label-cyber"
                            for="password"
                        >
                            Password
                        </label>

                        <div class="input-icon-wrap">

                            <span class="field-icon">
                                🔒
                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="input-cyber @error('password') is-invalid @enderror"
                                placeholder="Enter your password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-pass"
                                data-target="password"
                            >
                                Show
                            </button>

                        </div>

                        @error('password')

                            <div class="field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- REMEMBER / FORGOT -->

                    <div class="form-row-between">

                        <div class="remember-check">

                            <input
                                type="checkbox"
                                id="remember_me"
                                name="remember"
                            >

                            <label for="remember_me">
                                Remember Me
                            </label>

                        </div>

                        <a
                            href="{{ route('password.request') }}"
                            class="forgot-link"
                        >
                            Forgot Password?
                        </a>

                    </div>


                    <!-- LOGIN BUTTON -->

                    <button
                        type="submit"
                        class="btn-login"
                        id="loginBtn"
                    >

                        <span
                            class="spinner-cyber"
                            id="btnSpinner"
                        ></span>

                        <span id="btnText">
                            Sign In
                        </span>

                    </button>

                </form>


                <!-- REGISTER -->

                <div class="register-row">

                    Don't have an account?

                    <a href="{{ route('register') }}">
                        Register Here
                    </a>

                </div>


                <!-- SECURITY MESSAGE -->

                <div class="security-msg">

                    <span>🔒</span>

                    <span>
                        Your account is protected using secure
                        authentication and encrypted communication.
                    </span>

                </div>


                <!-- FOOTER NOTE -->

                <div class="auth-footer-note">

                    CyberShield uses secure authentication and
                    role-based access control to protect
                    organizational data.

                </div>

            </div>


            <!-- NEED HELP -->

            <div class="need-help">

                <span class="help-icon">
                    🛟
                </span>

                <h6>
                    Need Help?
                </h6>

                <p>
                    Contact your System Administrator if you are
                    unable to access your account.
                </p>

            </div>

        </div>

    </div>

</div>


<!-- =============================================================
     JAVASCRIPT
============================================================= -->

<script>

    /* =========================================================
       TYPEWRITER ANIMATION
    ========================================================= */

    const typedTextEl =
        document.getElementById('typedText');

    const typingString =
        "Protecting Confidential Files with Artificial Intelligence...";

    let typeIndex = 0;

    function typeLoop() {

        if (typeIndex <= typingString.length) {

            typedTextEl.textContent =
                typingString.slice(0, typeIndex);

            typeIndex++;

            setTimeout(typeLoop, 45);

        } else {

            setTimeout(() => {

                typeIndex = 0;

                typeLoop();

            }, 2200);

        }
    }

    typeLoop();


    /* =========================================================
       SHOW / HIDE PASSWORD
    ========================================================= */

    document
        .querySelectorAll('.toggle-pass')
        .forEach(btn => {

            btn.addEventListener('click', () => {

                const target =
                    document.getElementById(
                        btn.getAttribute('data-target')
                    );

                const isPassword =
                    target.type === 'password';

                target.type =
                    isPassword
                        ? 'text'
                        : 'password';

                btn.textContent =
                    isPassword
                        ? 'Hide'
                        : 'Show';

            });

        });


    /* =========================================================
       LOGIN LOADING STATE
    ========================================================= */

    const form =
        document.getElementById('loginForm');

    const loginBtn =
        document.getElementById('loginBtn');

    const btnSpinner =
        document.getElementById('btnSpinner');

    const btnText =
        document.getElementById('btnText');


    form.addEventListener('submit', () => {

        loginBtn.disabled = true;

        btnSpinner.style.display =
            'inline-block';

        btnText.textContent =
            'Signing in...';

    });

</script>

</body>
</html>