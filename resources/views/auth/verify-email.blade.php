<x-guest-layout>

    <style>

        /* Scoped to this page only — does not affect other guest-layout pages */

        .cs-verify-page {
            font-family: inherit;
        }

        .cs-verify-card {
            background: linear-gradient(180deg, #111c30 0%, #0d1626 100%);
            border: 1px solid rgba(77, 171, 247, 0.15);
            border-radius: 18px;
            padding: 34px 32px;
            box-shadow: 0 14px 34px rgba(29, 23, 23, 0.35);
        }

        .cs-verify-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            background: linear-gradient(135deg, rgba(77, 171, 247, 0.18), rgba(13, 110, 253, 0.08));
            border: 1px solid rgba(77, 171, 247, 0.35);
            box-shadow: 0 0 22px rgba(77, 171, 247, 0.15);
        }

        .cs-verify-icon svg {
            width: 28px;
            height: 28px;
            color: #4dabf7;
        }

        .cs-verify-title {
            color: #ffffff;
            font-size: 21px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 10px;
            letter-spacing: 0.2px;
        }

        .cs-verify-desc {
            color: #9fb3ca;
            font-size: 14px;
            line-height: 1.7;
            text-align: center;
            margin-bottom: 22px;
        }

        .cs-inbox-notice {
            background: rgba(37, 99, 235, 0.1);
            border: 1px solid rgba(77, 171, 247, 0.3);
            border-left: 4px solid #4dabf7;
            border-radius: 10px;
            padding: 16px 18px;
            margin-bottom: 24px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .cs-inbox-notice svg {
            width: 20px;
            height: 20px;
            min-width: 20px;
            color: #4dabf7;
            margin-top: 1px;
        }

        .cs-inbox-notice-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .cs-inbox-notice-text {
            color: #b9c7db;
            font-size: 13px;
            line-height: 1.65;
        }

        .cs-verify-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .cs-logout-btn {
            font-size: 13.5px;
            color: #8fa1b8;
            text-decoration: underline;
            text-underline-offset: 3px;
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .cs-logout-btn:hover {
            color: #e2e8f0;
        }

        @media (max-width: 480px) {

            .cs-verify-card {
                padding: 26px 20px;
                border-radius: 14px;
            }

            .cs-verify-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .cs-verify-actions form {
                width: 100%;
            }

            .cs-verify-actions form button,
            .cs-verify-actions form span,
            .cs-verify-actions .cs-logout-btn {
                width: 100%;
                text-align: center;
            }

        }

    </style>


    <div class="cs-verify-page">

        <div class="cs-verify-card">

            {{-- Icon --}}
            <div class="cs-verify-icon">

                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0-.621.504-1.125 1.125-1.125h17.25c.621 0 1.125.504 1.125 1.125v10.5c0 .621-.504 1.125-1.125 1.125H3.375A1.125 1.125 0 0 1 2.25 17.25V6.75Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 6.75 9 6.25 9-6.25" />
                </svg>

            </div>


            {{-- Title --}}
            <h1 class="cs-verify-title">
                Verify Your Email Address
            </h1>


            {{-- Instruction --}}
            <div class="cs-verify-desc">
                Thanks for signing up! Before getting started, please verify your email address by clicking the verification link we sent to your email. If you haven't received it, you can request another verification email below.
            </div>


            {{-- Spam/Junk notice --}}
            @if (session('status') == 'verification-link-sent')

                <div class="cs-inbox-notice">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>

                    <div>

                        <div class="cs-inbox-notice-title">
                            Check Your Inbox
                        </div>

                        <div class="cs-inbox-notice-text">
                            A new verification link has been sent to the email address you provided during registration. If you don't see it in your inbox, please check your Spam or Junk folder and mark the email as "Not Spam" or "Not Junk" so you can easily find it.
                        </div>

                    </div>

                </div>

            @endif


            {{-- Actions --}}
            <div class="cs-verify-actions">

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf

                    <div>
                        <x-primary-button>
                            Resend Verification Email
                        </x-primary-button>
                    </div>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="cs-logout-btn">
                        Log Out
                    </button>
                </form>

            </div>

        </div>

    </div>

</x-guest-layout>