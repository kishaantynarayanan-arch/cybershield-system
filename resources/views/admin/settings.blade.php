@extends('layouts.admin')

@section('content')

<style>
    .admin-settings-page {
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        padding: 28px 32px 42px;
        color: #e7efff;
    }

    .settings-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .settings-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .settings-heading-icon {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: #ffffff;
        font-size: 25px;
        box-shadow: 0 10px 24px rgba(37, 99, 235, .26);
    }

    .settings-title {
        margin: 0;
        color: #ffffff;
        font-size: 34px;
        line-height: 1.1;
        font-weight: 800;
    }

    .settings-subtitle {
        margin-top: 6px;
        color: #8fa5c1;
        font-size: 13px;
    }

    .admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(59, 130, 246, .11);
        border: 1px solid rgba(96, 165, 250, .28);
        color: #93c5fd;
        font-size: 12px;
        font-weight: 800;
    }

    .settings-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .settings-alert.success {
        color: #86efac;
        background: rgba(34, 197, 94, .10);
        border: 1px solid rgba(34, 197, 94, .24);
    }

    .settings-alert.error {
        color: #fca5a5;
        background: rgba(239, 68, 68, .10);
        border: 1px solid rgba(239, 68, 68, .24);
    }

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .settings-card {
        background: #101b2f;
        border: 1px solid #2a4165;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(0, 0, 0, .18);
    }

    .settings-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid #263a59;
        background: #0f1a2d;
    }

    .settings-card-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .settings-card-icon {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: rgba(59, 130, 246, .11);
        border: 1px solid rgba(96, 165, 250, .18);
        color: #60a5fa;
        font-size: 18px;
    }

    .settings-card-title {
        margin: 0;
        color: #f8fafc;
        font-size: 16px;
        font-weight: 800;
    }

    .settings-card-description {
        margin-top: 3px;
        color: #7187a7;
        font-size: 11px;
        line-height: 1.45;
    }

    .settings-card-body {
        padding: 20px;
    }

    .settings-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 14px 0;
        border-bottom: 1px solid rgba(148, 163, 184, .10);
    }

    .settings-row:first-child {
        padding-top: 0;
    }

    .settings-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .settings-label {
        display: block;
        color: #f8fafc;
        font-size: 13px;
        font-weight: 700;
    }

    .settings-help {
        margin-top: 4px;
        color: #7187a7;
        font-size: 11px;
        line-height: 1.45;
    }

    .settings-value {
        color: #dce7f7;
        font-size: 13px;
        font-weight: 700;
        text-align: right;
    }

    .role-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        color: #93c5fd;
        background: rgba(59, 130, 246, .10);
        border: 1px solid rgba(96, 165, 250, .25);
        font-size: 11px;
        font-weight: 800;
    }

    .profile-btn {
        margin-top: 18px;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 10px;
        text-decoration: none;
        color: #dbeafe;
        background: #172844;
        border: 1px solid #304b72;
        font-size: 13px;
        font-weight: 800;
    }

    .form-label {
        color: #dce7f7;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .settings-input {
        width: 100%;
        min-height: 44px;
        border-radius: 10px;
        border: 1px solid #304b72;
        background: #0b1628;
        color: #ffffff;
        padding: 10px 12px;
        outline: 0;
    }

    .settings-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 .18rem rgba(59, 130, 246, .12);
    }

    .password-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .security-note {
        display: flex;
        gap: 10px;
        margin-top: 14px;
        padding: 12px 13px;
        border-radius: 10px;
        color: #9db2d1;
        background: rgba(59, 130, 246, .07);
        border: 1px solid rgba(96, 165, 250, .14);
        font-size: 11px;
    }

    .notification-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 15px 0;
        border-bottom: 1px solid rgba(148, 163, 184, .10);
    }

    .notification-item:last-child {
        border-bottom: 0;
    }

    .switch {
        position: relative;
        width: 46px;
        height: 25px;
        flex: 0 0 46px;
    }

    .switch input {
        width: 0;
        height: 0;
        opacity: 0;
    }

    .switch-slider {
        position: absolute;
        inset: 0;
        cursor: pointer;
        border-radius: 999px;
        background: #26364f;
        border: 1px solid #39516f;
    }

    .switch-slider::before {
        content: "";
        position: absolute;
        width: 17px;
        height: 17px;
        left: 3px;
        top: 3px;
        border-radius: 50%;
        background: #cbd5e1;
        transition: .2s;
    }

    .switch input:checked + .switch-slider {
        background: #2563eb;
    }

    .switch input:checked + .switch-slider::before {
        transform: translateX(21px);
        background: #ffffff;
    }

    .form-footer {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .save-btn {
        min-width: 190px;
        border: 0;
        border-radius: 11px;
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: #ffffff;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 800;
    }

    @media(max-width: 992px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 640px) {
        .password-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="container-fluid admin-settings-page">

    <div class="settings-header">

        <div class="settings-heading">

            <div class="settings-heading-icon">
                <i class="bi bi-gear-fill"></i>
            </div>

            <div>
                <h1 class="settings-title">Settings</h1>

                <div class="settings-subtitle">
                    Manage your administrator account, notifications,
                    password and session preferences.
                </div>
            </div>

        </div>

        <div class="admin-badge">
            <i class="bi bi-shield-check"></i>
            Administrator Account
        </div>

    </div>


    @if(session('success'))

        <div class="settings-alert success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>

    @endif


    @if($errors->any())

        <div class="settings-alert error">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>

                <strong>Please check the following:</strong>

                <ul class="mb-0 mt-1">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif


    <form
        method="POST"
        action="{{ route('admin.settings.update') }}"
    >

        @csrf


        <div class="settings-grid">


            {{-- ADMIN ACCOUNT --}}

            <section class="settings-card">

                <div class="settings-card-header">

                    <div class="settings-card-title-wrap">

                        <div class="settings-card-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>

                        <div>

                            <h2 class="settings-card-title">
                                Administrator Account
                            </h2>

                            <div class="settings-card-description">
                                Your current CyberShield administrator information.
                            </div>

                        </div>

                    </div>

                </div>


                <div class="settings-card-body">


                    <div class="settings-row">

                        <span class="settings-label">
                            Full Name
                        </span>

                        <span class="settings-value">
                            {{ $admin->name ?? 'Administrator' }}
                        </span>

                    </div>


                    <div class="settings-row">

                        <span class="settings-label">
                            Email Address
                        </span>

                        <span class="settings-value">
                            {{ $admin->email ?? '-' }}
                        </span>

                    </div>


                    <div class="settings-row">

                        <span class="settings-label">
                            Role
                        </span>

                        <span class="role-pill">

                            <i class="bi bi-shield-lock-fill"></i>

                            {{ ucfirst((string)($admin->role ?? 'admin')) }}

                        </span>

                    </div>


                    <a
                        href="{{ route('admin.profile') }}"
                        class="profile-btn"
                    >

                        <i class="bi bi-pencil-square"></i>

                        Edit Admin Profile

                    </a>


                </div>

            </section>



            {{-- SECURITY --}}

            <section class="settings-card">

                <div class="settings-card-header">

                    <div class="settings-card-title-wrap">

                        <div class="settings-card-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>

                        <div>

                            <h2 class="settings-card-title">
                                Security
                            </h2>

                            <div class="settings-card-description">
                                Change your administrator account password.
                            </div>

                        </div>

                    </div>

                </div>


                <div class="settings-card-body">


                    <div class="password-grid">


                        <div>

                            <label
                                class="form-label"
                                for="password"
                            >
                                New Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="settings-input"
                                placeholder="Leave blank to keep current password"
                                autocomplete="new-password"
                            >

                        </div>


                        <div>

                            <label
                                class="form-label"
                                for="password_confirmation"
                            >
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="settings-input"
                                placeholder="Confirm new password"
                                autocomplete="new-password"
                            >

                        </div>


                    </div>


                    @error('password')

                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>

                    @enderror


                    <div class="security-note">

                        <i class="bi bi-info-circle-fill"></i>

                        <div>
                            Leave both password fields empty if
                            you do not want to change your password.
                        </div>

                    </div>


                </div>

            </section>



            {{-- NOTIFICATIONS --}}

            <section class="settings-card">

                <div class="settings-card-header">

                    <div class="settings-card-title-wrap">

                        <div class="settings-card-icon">
                            <i class="bi bi-bell"></i>
                        </div>

                        <div>

                            <h2 class="settings-card-title">
                                Notification Preferences
                            </h2>

                            <div class="settings-card-description">
                                Choose which CyberShield events notify you.
                            </div>

                        </div>

                    </div>

                </div>


                <div class="settings-card-body">


                    <div class="notification-item">

                        <div>

                            <span class="settings-label">
                                New Employee Registration
                            </span>

                            <div class="settings-help">
                                Notify when a new employee account
                                requires attention.
                            </div>

                        </div>


                        <label class="switch">

                            <input
                                type="checkbox"
                                name="employee_notification"
                                value="1"
                                @checked(
                                    old(
                                        'employee_notification',
                                        (bool)$settings->employee_notification
                                    )
                                )
                            >

                            <span class="switch-slider"></span>

                        </label>

                    </div>



                    <div class="notification-item">

                        <div>

                            <span class="settings-label">
                                Security Alerts
                            </span>

                            <div class="settings-help">
                                Notify about important security events
                                detected by CyberShield.
                            </div>

                        </div>


                        <label class="switch">

                            <input
                                type="checkbox"
                                name="security_alert_notification"
                                value="1"
                                @checked(
                                    old(
                                        'security_alert_notification',
                                        (bool)$settings->security_alert_notification
                                    )
                                )
                            >

                            <span class="switch-slider"></span>

                        </label>

                    </div>



                    <div class="notification-item">

                        <div>

                            <span class="settings-label">
                                File Approval Requests
                            </span>

                            <div class="settings-help">
                                Notify when uploaded files require
                                administrator approval.
                            </div>

                        </div>


                        <label class="switch">

                            <input
                                type="checkbox"
                                name="approval_notification"
                                value="1"
                                @checked(
                                    old(
                                        'approval_notification',
                                        (bool)$settings->approval_notification
                                    )
                                )
                            >

                            <span class="switch-slider"></span>

                        </label>

                    </div>


                </div>

            </section>



            {{-- SESSION SETTINGS --}}

            <section class="settings-card">

                <div class="settings-card-header">

                    <div class="settings-card-title-wrap">

                        <div class="settings-card-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>

                        <div>

                            <h2 class="settings-card-title">
                                Session Settings
                            </h2>

                            <div class="settings-card-description">
                                Configure administrator automatic logout.
                            </div>

                        </div>

                    </div>

                </div>


                <div class="settings-card-body">


                    <label
                        for="auto_logout"
                        class="form-label"
                    >
                        Auto Logout Time
                    </label>


                    <input
                        type="number"
                        id="auto_logout"
                        name="auto_logout"
                        class="settings-input"
                        min="1"
                        step="1"
                        value="{{ old('auto_logout', $settings->auto_logout ?? 30) }}"
                        required
                    >


                    <div class="settings-help mt-2">

                        Enter the number of minutes before
                        the administrator session automatically logs out.

                    </div>


                    @error('auto_logout')

                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>

                    @enderror


                </div>

            </section>


        </div>


        <div class="form-footer">

            <button
                type="submit"
                class="save-btn"
            >

                <i class="bi bi-check2-circle me-1"></i>

                Save Settings

            </button>

        </div>


    </form>

</div>

@endsection