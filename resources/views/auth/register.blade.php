<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account — CyberShield</title>

    <meta name="description"
          content="Create your CyberShield employee or administrator account and access intelligent document security.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>

        /* =========================================================
           CYBERSHIELD REGISTER PAGE
           Design only — existing functionality preserved
        ========================================================= */

        :root {
            --bg-void: #050B18;
            --bg-base: #081225;
            --bg-panel: #0D1930;
            --bg-panel-raised: #111F3A;

            --blue-primary: #2563EB;
            --blue-secondary: #3B82F6;
            --blue-bright: #60A5FA;

            --text-primary: #F5F9FF;
            --text-secondary: #B8C7DC;
            --text-muted: #71819A;

            --line: rgba(96, 165, 250, 0.14);
            --line-strong: rgba(96, 165, 250, 0.24);

            --blue-glow: rgba(59, 130, 246, 0.20);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
        }

        body {
            background: var(--bg-void);
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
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
            background: var(--blue-primary);
            color: #fff;
        }


        /* =========================================================
           MAIN SHELL
        ========================================================= */

        .auth-shell {
            width: 100%;
            height: 100dvh;
            min-height: 620px;
            display: flex;
            overflow: hidden;

            background:
                radial-gradient(
                    circle at 50% 50%,
                    rgba(37, 99, 235, 0.035),
                    transparent 55%
                ),
                var(--bg-void);
        }


        /* =========================================================
           LEFT SIDE
        ========================================================= */

        .auth-left {
            position: relative;

            flex: 0 0 62%;
            max-width: 62%;

            height: 100dvh;
            min-height: 620px;

            padding: clamp(34px, 5vh, 58px)
                     clamp(42px, 6vw, 96px);

            display: flex;
            align-items: center;

            overflow: hidden;

            background:
                radial-gradient(
                    circle at 20% 18%,
                    rgba(37, 99, 235, 0.30),
                    transparent 42%
                ),
                radial-gradient(
                    circle at 65% 65%,
                    rgba(59, 130, 246, 0.10),
                    transparent 42%
                ),
                linear-gradient(
                    145deg,
                    #071127 0%,
                    #08162D 52%,
                    #050C19 100%
                );

            border-right: 1px solid rgba(96, 165, 250, 0.10);
        }


        /* Grid */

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
                    circle at 45% 48%,
                    black 15%,
                    transparent 78%
                );

            -webkit-mask-image:
                radial-gradient(
                    circle at 45% 48%,
                    black 15%,
                    transparent 78%
                );

            pointer-events: none;
        }


        /* Decorative glow */

        .auth-left::before {
            content: "";

            position: absolute;

            width: 520px;
            height: 520px;

            left: 20%;
            top: 48%;

            transform: translate(-50%, -50%);

            background:
                radial-gradient(
                    circle,
                    rgba(37, 99, 235, 0.10),
                    transparent 68%
                );

            pointer-events: none;
        }


        /* Floating dots */

        .float-dot {
            position: absolute;

            border-radius: 50%;

            background: var(--blue-bright);

            box-shadow:
                0 0 14px rgba(96, 165, 250, 0.7);

            opacity: .55;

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
            z-index: 2;

            width: 100%;
            max-width: 850px;

            display: flex;
            flex-direction: column;
            justify-content: center;
        }


        /* =========================================================
           BRAND
        ========================================================= */

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;

            width: fit-content;

            color: var(--text-primary);

            font-family: 'Manrope', sans-serif;
            font-size: 1.18rem;
            font-weight: 800;

            margin-bottom: clamp(28px, 5vh, 50px);
        }

        .brand-mark {
            width: 40px;
            height: 40px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 11px;

            border: 1px solid rgba(96, 165, 250, 0.32);

            background:
                linear-gradient(
                    145deg,
                    rgba(37, 99, 235, 0.22),
                    rgba(59, 130, 246, 0.06)
                );

            color: var(--blue-bright);

            box-shadow:
                0 0 24px rgba(37, 99, 235, 0.16);
        }


        .brand-meta {
            display: flex;
            align-items: center;
            gap: 9px;

            margin-left: 3px;

            color: var(--blue-bright);

            font-family: 'Inter', sans-serif;
            font-size: .67rem;
            font-weight: 700;

            letter-spacing: .18em;
            text-transform: uppercase;
        }

        .brand-meta::before {
            content: "";

            width: 7px;
            height: 7px;

            border-radius: 50%;

            background: var(--blue-bright);

            box-shadow:
                0 0 10px rgba(96, 165, 250, .9);
        }


        /* =========================================================
           HERO TEXT
        ========================================================= */

        .auth-left h1 {
            max-width: 650px;

            margin: 0 0 20px;

            font-size: clamp(
                3rem,
                5vw,
                5rem
            );

            line-height: .98;

            color: var(--text-primary);
        }

        .auth-left h1 span {
            color: var(--blue-bright);

            background:
                linear-gradient(
                    135deg,
                    #FFFFFF 0%,
                    #DDEBFF 40%,
                    #60A5FA 100%
                );

            -webkit-background-clip: text;
            background-clip: text;

            -webkit-text-fill-color: transparent;
        }


        .auth-left .lead {
            max-width: 650px;

            margin: 0;

            font-size: clamp(
                .92rem,
                1.2vw,
                1.08rem
            );

            line-height: 1.75;

            color: var(--text-secondary);
        }


        /* =========================================================
           SECURITY VISUAL
        ========================================================= */

        .security-visual {
            position: relative;

            width: min(360px, 42vw);
            height: min(230px, 26vh);

            margin-top: clamp(22px, 4vh, 38px);
            margin-bottom: clamp(20px, 4vh, 34px);

            display: flex;
            align-items: center;
            justify-content: center;
        }


        .visual-orbit {
            position: absolute;

            border-radius: 50%;

            border: 1px solid rgba(59, 130, 246, .14);

            animation: orbitPulse 5s ease-in-out infinite;
        }

        .orbit-one {
            width: 180px;
            height: 180px;
        }

        .orbit-two {
            width: 260px;
            height: 260px;
            opacity: .65;
        }

        .orbit-three {
            width: 340px;
            height: 340px;
            opacity: .35;
        }

        @keyframes orbitPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: .45;
            }

            50% {
                transform: scale(1.035);
                opacity: .75;
            }
        }


        .security-core {
            position: relative;
            z-index: 3;

            width: 128px;
            height: 128px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 30px;

            background:
                linear-gradient(
                    145deg,
                    rgba(20, 39, 72, .95),
                    rgba(7, 20, 40, .96)
                );

            border: 1px solid rgba(96, 165, 250, .30);

            box-shadow:
                0 20px 60px rgba(0, 0, 0, .38),
                0 0 45px rgba(37, 99, 235, .20),
                inset 0 0 30px rgba(59, 130, 246, .05);

            animation: coreFloat 5s ease-in-out infinite;
        }

        @keyframes coreFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }


        .security-core svg {
            width: 64px;
            height: 64px;

            color: var(--blue-bright);

            filter:
                drop-shadow(
                    0 0 15px
                    rgba(96, 165, 250, .55)
                );
        }


        /* Orbit dots */

        .visual-dot {
            position: absolute;

            width: 8px;
            height: 8px;

            border-radius: 50%;

            background: var(--blue-bright);

            box-shadow:
                0 0 14px rgba(96, 165, 250, .9);
        }

        .visual-dot.d1 {
            left: 13%;
            top: 48%;
        }

        .visual-dot.d2 {
            right: 13%;
            top: 25%;
        }

        .visual-dot.d3 {
            right: 18%;
            bottom: 16%;
        }

        .visual-dot.d4 {
            left: 24%;
            bottom: 8%;
        }


        /* =========================================================
           BENEFITS
        ========================================================= */

        .benefit-grid {
            display: grid;

            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 14px 34px;

            max-width: 690px;
        }

        .benefit-item {
            display: flex;
            align-items: center;

            gap: 10px;

            color: var(--text-secondary);

            font-size: .82rem;
            line-height: 1.3;
        }

        .benefit-icon {
            width: 25px;
            height: 25px;

            flex: 0 0 25px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            color: var(--blue-bright);

            background:
                rgba(37, 99, 235, .10);

            border: 1px solid rgba(96, 165, 250, .20);
        }


        /* =========================================================
           RIGHT SIDE
        ========================================================= */

        .auth-right {
            position: relative;

            flex: 0 0 38%;
            max-width: 38%;

            height: 100dvh;

            padding:
                clamp(16px, 2.5vh, 26px)
                clamp(20px, 3vw, 44px);

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;

            background:
                radial-gradient(
                    circle at 50% 20%,
                    rgba(37, 99, 235, .055),
                    transparent 55%
                ),
                #050C19;
        }


        /* =========================================================
           REGISTER CARD
        ========================================================= */

        .auth-card {
            position: relative;

            width: 100%;
            max-width: 500px;

            /*
             * IMPORTANT:
             * The card is deliberately compact so the entire
             * registration form fits inside the viewport.
             */

            max-height: calc(100dvh - 30px);

            padding:
                clamp(22px, 3vh, 30px)
                clamp(24px, 2.5vw, 34px);

            border-radius: 24px;

            background:
                linear-gradient(
                    160deg,
                    rgba(17, 31, 58, .94),
                    rgba(9, 20, 38, .96)
                );

            border: 1px solid rgba(96, 165, 250, .16);

            box-shadow:
                0 28px 70px rgba(0, 0, 0, .42),
                0 0 55px rgba(37, 99, 235, .06);

            backdrop-filter: blur(20px) saturate(140%);
            -webkit-backdrop-filter: blur(20px) saturate(140%);

            animation: cardIn .65s ease forwards;

            opacity: 0;
            transform: translateY(18px);
        }

        @keyframes cardIn {

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /* Top accent */

        .auth-card::before {
            content: "";

            position: absolute;

            top: 0;
            left: 12%;
            right: 12%;

            height: 1px;

            background:
                linear-gradient(
                    90deg,
                    transparent,
                    rgba(96, 165, 250, .65),
                    transparent
                );

            opacity: .8;
        }


        /* =========================================================
           CARD HEADER
        ========================================================= */

        .card-kicker {
            display: flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 7px;

            color: var(--blue-bright);

            font-family: monospace;
            font-size: .64rem;
            font-weight: 700;

            letter-spacing: .17em;
            text-transform: uppercase;
        }

        .card-kicker svg {
            width: 15px;
            height: 15px;
        }


        .auth-card h2 {
            margin: 0 0 5px;

            font-size: clamp(
                1.55rem,
                2vw,
                1.85rem
            );

            line-height: 1.15;
        }

        .card-sub {
            margin: 0 0 18px;

            color: var(--text-muted);

            font-size: .79rem;
            line-height: 1.5;
        }


        /* =========================================================
           ALERTS
        ========================================================= */

        .alert-cyber {
            border-radius: 10px;

            padding: 10px 13px;

            margin-bottom: 14px;

            font-size: .76rem;

            border: 1px solid;
        }

        .alert-cyber.error {
            background: rgba(239, 68, 68, .08);
            border-color: rgba(239, 68, 68, .30);
            color: #FCA5A5;
        }

        .alert-cyber.success {
            background: rgba(34, 197, 94, .08);
            border-color: rgba(34, 197, 94, .30);
            color: #86EFAC;
        }

        .alert-cyber ul {
            margin: 0;
            padding-left: 17px;
        }


        /* =========================================================
           FORM
        ========================================================= */

        .input-group-cyber {
            position: relative;

            margin-bottom: 12px;
        }


        .form-label-cyber {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 5px;

            color: #D8E4F5;

            font-size: .73rem;
            font-weight: 700;
        }


        .field-hint {
            color: #65758D;

            font-size: .58rem;
            font-weight: 600;

            letter-spacing: .08em;
            text-transform: uppercase;
        }


        .input-cyber {
            width: 100%;
            height: 45px;

            padding: 0 13px;

            border-radius: 11px;

            background: rgba(4, 12, 25, .68);

            border: 1px solid rgba(96, 165, 250, .12);

            color: #fff;

            font-size: .79rem;

            transition:
                border-color .22s ease,
                box-shadow .22s ease,
                background .22s ease;
        }

        .input-cyber::placeholder {
            color: #52637B;
        }

        .input-cyber:hover {
            border-color: rgba(96, 165, 250, .20);
        }

        .input-cyber:focus {
            outline: none;

            background: rgba(4, 12, 25, .88);

            border-color: rgba(96, 165, 250, .62);

            box-shadow:
                0 0 0 3px rgba(59, 130, 246, .10),
                0 0 22px rgba(37, 99, 235, .08);
        }

        .input-cyber.is-invalid {
            border-color: rgba(239, 68, 68, .65);
        }


        /* Select */

        select.input-cyber {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;

            cursor: pointer;

            padding-right: 40px;

            background-image:
                linear-gradient(
                    45deg,
                    transparent 50%,
                    #8292AA 50%
                ),
                linear-gradient(
                    135deg,
                    #8292AA 50%,
                    transparent 50%
                );

            background-position:
                calc(100% - 17px) 19px,
                calc(100% - 12px) 19px;

            background-size:
                5px 5px,
                5px 5px;

            background-repeat: no-repeat;
        }

        select.input-cyber option {
            background: #0D1930;
            color: #fff;
        }


        /* Password */

        .toggle-pass {
            position: absolute;

            right: 11px;
            bottom: 1px;

            height: 43px;

            padding: 0 5px;

            border: none;
            background: transparent;

            color: #71819A;

            font-size: .67rem;
            font-weight: 700;

            cursor: pointer;
        }

        .toggle-pass:hover {
            color: var(--blue-bright);
        }


        .field-error {
            margin-top: 4px;

            color: #FCA5A5;

            font-size: .68rem;
        }


        /* =========================================================
           TERMS
        ========================================================= */

        .form-check-cyber {
            display: flex;
            align-items: flex-start;

            gap: 8px;

            margin: 3px 0 14px;
        }

        .form-check-cyber input {
            width: 15px;
            height: 15px;

            margin-top: 1px;

            flex: 0 0 15px;

            accent-color: var(--blue-primary);

            cursor: pointer;
        }

        .form-check-cyber label {
            color: #8292AA;

            font-size: .69rem;
            line-height: 1.4;

            cursor: pointer;
        }

        .form-check-cyber a {
            color: var(--blue-bright);
            font-weight: 600;
        }

        .form-check-cyber a:hover {
            text-decoration: underline;
        }


        /* =========================================================
           REGISTER BUTTON
        ========================================================= */

        .btn-register {
            width: 100%;
            height: 45px;

            display: flex;
            align-items: center;
            justify-content: center;

            gap: 9px;

            border: none;
            border-radius: 11px;

            background:
                linear-gradient(
                    135deg,
                    #2563EB,
                    #3B82F6
                );

            color: #fff;

            font-size: .79rem;
            font-weight: 800;

            box-shadow:
                0 10px 30px rgba(37, 99, 235, .20);

            transition:
                transform .2s ease,
                box-shadow .25s ease,
                filter .25s ease;
        }

        .btn-register:hover {
            color: #fff;

            transform: translateY(-1px);

            filter: brightness(1.08);

            box-shadow:
                0 14px 34px rgba(37, 99, 235, .34);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-register:disabled {
            opacity: .75;

            cursor: not-allowed;

            transform: none;
        }


        /* Spinner */

        .spinner-cyber {
            width: 15px;
            height: 15px;

            border: 2px solid rgba(255,255,255,.35);
            border-top-color: #fff;

            border-radius: 50%;

            animation: spinCyber .7s linear infinite;

            display: none;
        }

        @keyframes spinCyber {
            to {
                transform: rotate(360deg);
            }
        }


        /* =========================================================
           BOTTOM INFORMATION
        ========================================================= */

        .signin-row {
            margin-top: 13px;

            text-align: center;

            color: #71819A;

            font-size: .71rem;
        }

        .signin-row a {
            color: var(--blue-bright);
            font-weight: 700;
        }

        .signin-row a:hover {
            text-decoration: underline;
        }


        .security-msg {
            display: flex;
            align-items: center;
            justify-content: center;

            gap: 7px;

            margin-top: 11px;

            color: #61728A;

            font-family: monospace;
            font-size: .58rem;

            text-align: center;
        }

        .security-msg svg {
            color: var(--blue-bright);
            flex-shrink: 0;
        }


        .auth-footer-note {
            margin-top: 13px;
            padding-top: 12px;

            border-top: 1px solid rgba(96, 165, 250, .08);

            color: #53637A;

            font-size: .59rem;
            line-height: 1.5;

            text-align: center;
        }

        .auth-footer-note a {
            color: #7486A0;
        }

        .auth-footer-note a:hover {
            color: var(--blue-bright);
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        /*
         * Large desktop
         */

        @media (min-width: 1400px) {

            .auth-left {
                flex-basis: 63%;
                max-width: 63%;
            }

            .auth-right {
                flex-basis: 37%;
                max-width: 37%;
            }

            .auth-left h1 {
                font-size: 5rem;
            }

            .auth-card {
                max-width: 510px;
            }
        }


        /*
         * Medium desktop / laptop
         */

        @media (max-width: 1200px) {

            .auth-left {
                flex-basis: 58%;
                max-width: 58%;

                padding-left: 48px;
                padding-right: 48px;
            }

            .auth-right {
                flex-basis: 42%;
                max-width: 42%;

                padding-left: 24px;
                padding-right: 24px;
            }

            .auth-left h1 {
                font-size: clamp(2.8rem, 4.6vw, 4rem);
            }

            .security-visual {
                transform: scale(.9);
                transform-origin: center left;
            }
        }


        /*
         * Short laptop screens
         *
         * Important for 1366x768 / 1280x720 style screens.
         */

        @media (min-width: 992px) and (max-height: 820px) {

            .auth-left {
                padding-top: 24px;
                padding-bottom: 24px;
            }

            .brand-logo {
                margin-bottom: 22px;
            }

            .auth-left h1 {
                font-size: clamp(2.55rem, 4vw, 3.5rem);

                margin-bottom: 13px;
            }

            .auth-left .lead {
                font-size: .86rem;
                line-height: 1.55;
            }

            .security-visual {
                height: 170px;

                margin-top: 15px;
                margin-bottom: 16px;

                transform: scale(.78);
            }

            .benefit-grid {
                gap: 9px 22px;
            }

            .benefit-item {
                font-size: .74rem;
            }

            .auth-card {
                padding-top: 20px;
                padding-bottom: 20px;

                border-radius: 20px;
            }

            .card-sub {
                margin-bottom: 13px;
            }

            .input-group-cyber {
                margin-bottom: 9px;
            }

            .input-cyber {
                height: 41px;
            }

            .toggle-pass {
                height: 39px;
            }

            .form-check-cyber {
                margin-bottom: 10px;
            }

            .btn-register {
                height: 42px;
            }

            .signin-row {
                margin-top: 9px;
            }

            .security-msg {
                margin-top: 7px;
            }

            .auth-footer-note {
                margin-top: 8px;
                padding-top: 8px;
            }
        }


        /*
         * Tablet / mobile
         *
         * At smaller sizes the two-column layout becomes
         * one column. Natural scrolling is allowed because
         * mobile screens cannot physically display the entire
         * registration form at once.
         */

        @media (max-width: 991px) {

            html,
            body {
                height: auto;
                min-height: 100%;
            }

            body {
                overflow-x: hidden;
                overflow-y: auto;
            }

            .auth-shell {
                height: auto;
                min-height: 100dvh;

                flex-direction: column;

                overflow: visible;
            }

            .auth-left,
            .auth-right {
                flex: 0 0 100%;
                max-width: 100%;

                width: 100%;
                height: auto;
                min-height: 0;
            }

            .auth-left {
                padding:
                    42px
                    34px
                    30px;

                border-right: none;

                border-bottom: 1px solid rgba(96,165,250,.10);
            }

            .auth-left-inner {
                max-width: 760px;
            }

            .auth-left h1 {
                font-size: clamp(2.7rem, 7vw, 4.2rem);
            }

            .security-visual {
                margin-left: auto;
                margin-right: auto;
            }

            .auth-right {
                padding:
                    28px
                    24px
                    45px;

                overflow: visible;
            }

            .auth-card {
                max-width: 540px;
                max-height: none;
            }
        }


        @media (max-width: 576px) {

            .auth-left {
                padding:
                    28px
                    20px
                    24px;
            }

            .brand-logo {
                margin-bottom: 30px;
            }

            .brand-meta {
                display: none;
            }

            .auth-left h1 {
                font-size: 2.65rem;
            }

            .auth-left .lead {
                font-size: .86rem;
                line-height: 1.6;
            }

            .security-visual {
                width: 280px;
                height: 180px;

                transform: scale(.85);
                margin-top: 14px;
                margin-bottom: 5px;
            }

            .benefit-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .auth-right {
                padding:
                    20px
                    16px
                    36px;
            }

            .auth-card {
                padding:
                    24px
                    20px;

                border-radius: 19px;
            }
        }


        /*
         * Accessibility
         */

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

    <section class="auth-left">

        <div class="grid-pattern"></div>

        <div class="float-dot"
             style="width:6px;height:6px;top:18%;left:75%;animation-delay:0s;">
        </div>

        <div class="float-dot"
             style="width:4px;height:4px;top:65%;left:15%;animation-delay:1.5s;">
        </div>

        <div class="float-dot"
             style="width:8px;height:8px;top:80%;left:70%;animation-delay:3s;">
        </div>

        <div class="float-dot"
             style="width:5px;height:5px;top:30%;left:8%;animation-delay:2.2s;">
        </div>


        <div class="auth-left-inner">

            <!-- BRAND -->

            <a href="{{ route('welcome') }}" class="brand-logo">

                <span class="brand-mark">

                    <svg width="21"
                         height="21"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path d="M12 3L20 6V11.5C20 16.7 16.7 20 12 21C7.3 20 4 16.7 4 11.5V6L12 3Z"
                              stroke-linejoin="round"/>

                        <path d="M9.5 12L11.2 13.7L14.8 10.1"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                    </svg>

                </span>

                <span>CyberShield</span>

                <span class="brand-meta">
                    Secure Document Protection
                </span>

            </a>


            <!-- HERO -->

            <h1>
                Create your<br>
                CyberShield<br>
                <span>account.</span>
            </h1>

            <p class="lead">
                Join a secure environment for protecting, managing,
                and sharing company files with intelligent security
                controls and controlled access.
            </p>


            <!-- SECURITY VISUAL -->

            <div class="security-visual">

                <div class="visual-orbit orbit-three"></div>
                <div class="visual-orbit orbit-two"></div>
                <div class="visual-orbit orbit-one"></div>

                <span class="visual-dot d1"></span>
                <span class="visual-dot d2"></span>
                <span class="visual-dot d3"></span>
                <span class="visual-dot d4"></span>

                <div class="security-core">

                    <svg viewBox="0 0 64 64"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.2">

                        <path d="M32 6L51 13V27C51 39.5 43.1 49.3 32 54C20.9 49.3 13 39.5 13 27V13L32 6Z"
                              stroke-linejoin="round"/>

                        <rect x="22"
                              y="27"
                              width="20"
                              height="16"
                              rx="3"/>

                        <path d="M26 27V22C26 18.7 28.7 16 32 16C35.3 16 38 18.7 38 22V27"/>

                        <circle cx="32"
                                cy="35"
                                r="2.2"
                                fill="currentColor"
                                stroke="none"/>

                    </svg>

                </div>

            </div>


            <!-- BENEFITS -->

            <div class="benefit-grid">

                <div class="benefit-item">

                    <span class="benefit-icon">

                        <svg width="13"
                             height="13"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <path d="M12 3L20 6V11.5C20 16.7 16.7 20 12 21C7.3 20 4 16.7 4 11.5V6L12 3Z"
                                  stroke-linejoin="round"/>

                            <path d="M9.5 12L11.2 13.7L14.8 10.1"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>

                        </svg>

                    </span>

                    Secure company file management

                </div>


                <div class="benefit-item">

                    <span class="benefit-icon">

                        <svg width="13"
                             height="13"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <circle cx="12"
                                    cy="12"
                                    r="8"/>

                            <path d="M12 8V12L15 14"/>

                        </svg>

                    </span>

                    AI-powered file security analysis

                </div>


                <div class="benefit-item">

                    <span class="benefit-icon">

                        <svg width="13"
                             height="13"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <rect x="5"
                                  y="10"
                                  width="14"
                                  height="10"
                                  rx="2"/>

                            <path d="M8 10V7C8 4.8 9.8 3 12 3C14.2 3 16 4.8 16 7V10"/>

                        </svg>

                    </span>

                    AES-256-GCM protected files

                </div>


                <div class="benefit-item">

                    <span class="benefit-icon">

                        <svg width="13"
                             height="13"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <circle cx="12"
                                    cy="12"
                                    r="8"/>

                            <path d="M12 7V12L15 14"/>

                        </svg>

                    </span>

                    Time-controlled file access

                </div>

            </div>

        </div>

    </section>


    <!-- =========================================================
         RIGHT PANEL
    ========================================================== -->

    <section class="auth-right">

        <div class="auth-card">

            <!-- HEADER -->

            <div class="card-kicker">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8">

                    <path d="M12 3L20 6V11.5C20 16.7 16.7 20 12 21C7.3 20 4 16.7 4 11.5V6L12 3Z"
                          stroke-linejoin="round"/>

                </svg>

                Account Registration

            </div>


            <h2>Create Account</h2>

            <p class="card-sub">
                Enter your information below to create your
                CyberShield account.
            </p>


            <!-- ERROR -->

            @if ($errors->any())

                <div class="alert-cyber error">

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- SUCCESS -->

            @if (session('status'))

                <div class="alert-cyber success">
                    {{ session('status') }}
                </div>

            @endif


            <!-- =================================================
                 REGISTRATION FORM
                 Existing functionality preserved
            ================================================== -->

            <form method="POST"
                  action="{{ route('register') }}"
                  id="registerForm"
                  novalidate>

                @csrf


                <!-- FULL NAME -->

                <div class="input-group-cyber">

                    <label class="form-label-cyber"
                           for="name">

                        <span>Full Name</span>

                        <span class="field-hint">
                            Required
                        </span>

                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="input-cyber @error('name') is-invalid @enderror"
                        placeholder="Enter your full name"
                        value="{{ old('name') }}"
                        required
                    >

                    @error('name')

                        <div class="field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <!-- EMAIL -->

                <div class="input-group-cyber">

                    <label class="form-label-cyber"
                           for="email">

                        <span>Email Address</span>

                        <span class="field-hint">
                            Required
                        </span>

                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="input-cyber @error('email') is-invalid @enderror"
                        placeholder="you@company.com"
                        value="{{ old('email') }}"
                        required
                    >

                    @error('email')

                        <div class="field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <!-- ROLE -->

                <div class="input-group-cyber">

                    <label class="form-label-cyber"
                           for="role">

                        <span>Role</span>

                        <span class="field-hint">
                            Select One
                        </span>

                    </label>

                    <select
                        id="role"
                        name="role"
                        class="input-cyber @error('role') is-invalid @enderror"
                        required
                    >

                        <option value="employee"
                            {{ old('role', 'employee') === 'employee' ? 'selected' : '' }}>
                            Employee
                        </option>

                        <option value="admin"
                            {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Administrator
                        </option>

                    </select>

                    @error('role')

                        <div class="field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <!-- PASSWORD -->

                <div class="input-group-cyber">

                    <label class="form-label-cyber"
                           for="password">

                        <span>Password</span>

                        <span class="field-hint">
                            Min. 8 Characters
                        </span>

                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="input-cyber @error('password') is-invalid @enderror"
                        placeholder="Create a strong password"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-pass"
                        data-target="password">
                        Show
                    </button>

                    @error('password')

                        <div class="field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <!-- CONFIRM PASSWORD -->

                <div class="input-group-cyber">

                    <label class="form-label-cyber"
                           for="password_confirmation">

                        <span>Confirm Password</span>

                        <span class="field-hint">
                            Required
                        </span>

                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="input-cyber"
                        placeholder="Re-enter your password"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-pass"
                        data-target="password_confirmation">
                        Show
                    </button>

                    <div id="passMismatch"
                         class="field-error"
                         style="display:none;">

                        Passwords do not match.

                    </div>

                </div>


                <!-- TERMS -->

                <div class="form-check-cyber">

                    <input
                        type="checkbox"
                        id="agree_terms"
                        name="agree_terms"
                        required
                    >

                    <label for="agree_terms">

                        I agree to the

                        <a href="{{ url('/terms') }}">
                            Terms &amp; Conditions
                        </a>

                    </label>

                </div>


                <!-- SUBMIT -->

                <button
                    type="submit"
                    class="btn-register"
                    id="registerBtn">

                    <span
                        class="spinner-cyber"
                        id="btnSpinner">
                    </span>

                    <span id="btnText">
                        Create Account
                    </span>

                </button>

            </form>


            <!-- SIGN IN -->

            <div class="signin-row">

                Already have an account?

                <a href="{{ route('login') }}">
                    Sign In
                </a>

            </div>


            <!-- SECURITY -->

            <div class="security-msg">

                <svg width="13"
                     height="13"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8">

                    <rect x="5"
                          y="10"
                          width="14"
                          height="10"
                          rx="2"/>

                    <path d="M8 10V7C8 4.8 9.8 3 12 3C14.2 3 16 4.8 16 7V10"/>

                </svg>

                Your information is securely protected by CyberShield.

            </div>


            <!-- FOOTER -->

            <div class="auth-footer-note">

                By creating an account, you agree to our

                <a href="{{ url('/privacy') }}">
                    Privacy Policy
                </a>

                and

                <a href="{{ url('/terms') }}">
                    Terms of Service
                </a>.

            </div>

        </div>

    </section>

</div>


<!-- =========================================================
     JAVASCRIPT
     Existing functionality preserved
========================================================== -->

<script>

    /* =========================================================
       SHOW / HIDE PASSWORD
    ========================================================= */

    document.querySelectorAll('.toggle-pass').forEach(btn => {

        btn.addEventListener('click', () => {

            const target =
                document.getElementById(
                    btn.getAttribute('data-target')
                );

            const isPassword =
                target.type === 'password';

            target.type =
                isPassword ? 'text' : 'password';

            btn.textContent =
                isPassword ? 'Hide' : 'Show';

        });

    });


    /* =========================================================
       PASSWORD MATCH CHECK
    ========================================================= */

    const form =
        document.getElementById('registerForm');

    const password =
        document.getElementById('password');

    const confirmPassword =
        document.getElementById(
            'password_confirmation'
        );

    const mismatchMsg =
        document.getElementById('passMismatch');

    const registerBtn =
        document.getElementById('registerBtn');

    const btnSpinner =
        document.getElementById('btnSpinner');

    const btnText =
        document.getElementById('btnText');


    function checkMatch() {

        if (
            confirmPassword.value &&
            password.value !== confirmPassword.value
        ) {

            mismatchMsg.style.display = 'block';

            confirmPassword.style.borderColor =
                '#EF4444';

            return false;
        }

        mismatchMsg.style.display = 'none';

        confirmPassword.style.borderColor = '';

        return true;
    }


    password.addEventListener(
        'input',
        checkMatch
    );

    confirmPassword.addEventListener(
        'input',
        checkMatch
    );


    /* =========================================================
       SUBMIT LOADING STATE
    ========================================================= */

    form.addEventListener('submit', (e) => {

        if (!checkMatch()) {

            e.preventDefault();

            return;
        }

        registerBtn.disabled = true;

        btnSpinner.style.display =
            'inline-block';

        btnText.textContent =
            'Creating account...';

    });

</script>

</body>
</html>