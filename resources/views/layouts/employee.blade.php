<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        CyberShield Employee
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    @vite([
        'resources/css/app.css',
        'resources/css/admin.css'
    ])

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: #1a2d54;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #111827;
            color: white;
            z-index: 1000;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 15px 25px;
            transition: .3s;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: white;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
            margin-top: 0 !important;
            padding-top: 0 !important;
            position: relative !important;
            top: 0 !important;
            transform: none !important;
        }

        .main::before,
        .main::after {
            content: none !important;
            display: none !important;
        }

        .topbar {
            height: 70px !important;
            min-height: 70px !important;
            width: 100% !important;

            margin: 0 !important;
            padding: 0 30px !important;

            position: relative !important;
            top: 0 !important;
            right: auto !important;
            bottom: auto !important;
            left: 0 !important;
            transform: none !important;

            background: #111827 !important;

            display: flex !important;
            justify-content: flex-end !important;
            align-items: center !important;

            color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,.3);
            z-index: 900;
        }

        .topbar::before,
        .topbar::after {
            content: none !important;
            display: none !important;
        }

        .content {
            margin: 0 !important;
            padding: 35px;
            position: relative !important;
            top: 0 !important;
            transform: none !important;
        }

        .page-title {
            color: white;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .admin-btn {
            background: #1f2937;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
        }

        .admin-btn:hover {
            background: #374151;
            color: white;
        }

        /*
        |--------------------------------------------------------------------------
        | NOTIFICATIONS
        |--------------------------------------------------------------------------
        */

        .notification-btn {
            width: 45px;
            height: 45px;
            border: none;
            border-radius: 12px;
            background: #1f2937;
            color: white;
            font-size: 20px;
            position: relative;
            transition: .3s;
        }

        .notification-btn:hover {
            background: #374151;
        }

        .notification-count {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 50%;
            background: #ef4444;
            color: white;
            font-size: 11px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .notification-menu {
            width: 390px;
            max-height: 550px;
            overflow-y: auto;
            border-radius: 12px;
            padding: 8px;
        }

        .notification-menu .dropdown-item {
            padding: 12px 14px;
            white-space: normal;
            border-radius: 8px;
        }

        .notification-menu .dropdown-item:hover {
            background: #f1f5f9;
        }

        .notification-unread {
            background: #eff6ff;
        }

        .notification-title {
            font-weight: 700;
            color: #111827;
        }

        .notification-message {
            font-size: 13px;
            color: #64748b;
            margin-top: 3px;
        }

        .notification-time {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 5px;
        }

        .notification-form {
            margin: 0;
        }

        .notification-form button {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
        }

        @media(max-width:992px) {

            .sidebar {
                width: 80px;
            }

            .sidebar .logo {
                font-size: 0;
            }

            .sidebar a {
                justify-content: center;
                font-size: 22px;
                position: relative;
            }

            .sidebar a span {
                display: none;
            }

            .main {
                margin-left: 80px;
            }
        }

        @media(max-width:768px) {

            .content {
                padding: 20px;
            }

            .notification-menu {
                width: 320px;
            }
        }

    
        /* ==========================================================
           PROFESSIONAL EMPLOYEE SIDEBAR
           ========================================================== */
        .sidebar {
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        }

        .sidebar .logo {
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
            font-weight: 700;
            letter-spacing: -0.4px;
        }

        .sidebar a {
            margin: 4px 12px;
            padding: 12px 14px;
            border-radius: 10px;
            color: #d6e2f3;
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.1px;
            transition: background-color .18s ease, color .18s ease, transform .18s ease;
            border-left: 3px solid transparent;
        }

        .sidebar a i {
            width: 22px;
            min-width: 22px;
            font-size: 17px;
        }

        .sidebar a:hover {
            color: #ffffff;
            background: rgba(59, 130, 246, .11);
            transform: translateX(2px);
        }

        .sidebar a.active {
            color: #ffffff;
            background: linear-gradient(
                90deg,
                rgba(37, 99, 235, .28),
                rgba(37, 99, 235, .10)
            );
            border-left-color: #60a5fa;
            box-shadow: inset 0 0 0 1px rgba(96, 165, 250, .12);
            font-weight: 600;
        }

        .sidebar a.active i {
            color: #60a5fa;
        }

    </style>

</head>


<body>


@php

    /*
    |--------------------------------------------------------------------------
    | CURRENT USER NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    $layoutNotifications =
        auth()->check()
            ? \App\Models\Notification::where(
                'user_id',
                auth()->id()
            )
            ->latest()
            ->take(8)
            ->get()
            : collect();


    $unreadNotificationCount =
        auth()->check()
            ? \App\Models\Notification::where(
                'user_id',
                auth()->id()
            )
            ->where(
                'is_read',
                false
            )
            ->count()
            : 0;

@endphp


<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        🛡 CyberShield
    </div>


    <a href="{{ route('employee.dashboard') }}"
       class="{{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">

        <i class="bi bi-grid-1x2"></i>

        <span>
            {{ __('Dashboard') }}
        </span>

    </a>


    <a href="{{ route('employee.files') }}"
       class="{{ request()->routeIs('employee.files*') && !request()->routeIs('employee.files.share*') ? 'active' : '' }}">

        <i class="bi bi-folder2-open"></i>

        <span>
            {{ __('My Files') }}
        </span>

    </a>


    <a href="{{ route('employee.available.files') }}"
       class="{{ request()->routeIs('employee.available.files', 'employee.public.*') ? 'active' : '' }}">

        <i class="bi bi-buildings"></i>

        <span>
            {{ __('Employee Files') }}
        </span>

    </a>


    <a href="{{ route('employee.shared') }}"
       class="{{ request()->routeIs(
            'employee.shared',
            'employee.shared.view',
            'employee.shared.download',
            'employee.shared.unlock',
            'employee.shared.resend-key',
            'employee.shared.download.ready',
            'employee.shared.csafe.*'
       ) ? 'active' : '' }}">

        <i class="bi bi-send"></i>

        <span>
            {{ __('My Requests') }}
        </span>

    </a>


    <a href="{{ route('employee.shared.files') }}"
       class="{{ request()->routeIs('employee.shared.files', 'employee.shared.notification') ? 'active' : '' }}">

        <i class="bi bi-folder-symlink"></i>

        <span>
            {{ __('Shared Files') }}
        </span>

    </a>


    <a href="{{ route('employee.requests') }}"
       class="{{ request()->routeIs(
            'employee.requests',
            'employee.request.approve',
            'employee.request.reject',
            'employee.file.requests'
       ) ? 'active' : '' }}">

        <i class="bi bi-inbox"></i>

        <span>
            {{ __('Requests For My Files') }}
        </span>

    </a>



    <a href="{{ route('employee.file.history') }}"
       class="{{ request()->routeIs('employee.file.history', 'employee.file.restore', 'employee.file.forceDelete') ? 'active' : '' }}">

        <i class="bi bi-clock-history"></i>

        <span>
            {{ __('File History') }}
        </span>

    </a>


    <a href="{{ route('employee.settings') }}"
       class="{{ request()->routeIs('employee.settings', 'employee.password.*', 'employee.profile*') ? 'active' : '' }}">

        <i class="bi bi-gear"></i>

        <span>
            {{ __('Settings') }}
        </span>

    </a>

</div>



<!-- MAIN -->

<div class="main">


    <!-- TOPBAR -->

    <div class="topbar">

        <div class="d-flex align-items-center ms-auto gap-3">


            <!-- NOTIFICATIONS -->

            <div class="dropdown">

                <button
                    class="notification-btn position-relative"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >

                    <i class="bi bi-bell-fill"></i>


                    @if($unreadNotificationCount > 0)

                        <span class="notification-count">

                            {{ $unreadNotificationCount > 99
                                ? '99+'
                                : $unreadNotificationCount }}

                        </span>

                    @endif

                </button>


                <ul
                    class="dropdown-menu dropdown-menu-end notification-menu shadow"
                >

                    <li class="dropdown-header fw-bold">

                        <i class="bi bi-bell-fill me-2"></i>

                        {{ __('Notifications') }}

                    </li>


                    @forelse(
                        $layoutNotifications
                        as $notification
                    )

                        <li>

                            <form
                                method="POST"
                                action="{{ in_array($notification->title, ['File Shared', 'File Access Revoked'], true)
                                    ? route('employee.shared.notification', $notification->id)
                                    : route('notifications.read', $notification->id) }}"
                                class="notification-form"
                            >

                                @csrf


                                <button
                                    type="submit"
                                    class="
                                        dropdown-item
                                        {{ !$notification->is_read
                                            ? 'notification-unread'
                                            : '' }}
                                    "
                                >

                                    <div class="d-flex gap-2">

                                        <div>

                                            @if(
                                                $notification->type
                                                === 'danger'
                                            )

                                                🔴

                                            @elseif(
                                                $notification->type
                                                === 'warning'
                                            )

                                                ⚠️

                                            @elseif(
                                                $notification->type
                                                === 'success'
                                            )

                                                🟢

                                            @else

                                                🔔

                                            @endif

                                        </div>


                                        <div>

                                            <div
                                                class="notification-title"
                                            >

                                                {{ $notification->title }}

                                            </div>


                                            <div
                                                class="notification-message"
                                            >

                                                {{ $notification->message }}

                                            </div>


                                            <div
                                                class="notification-time"
                                            >

                                                {{ $notification->created_at->diffForHumans() }}

                                            </div>

                                        </div>

                                    </div>

                                </button>

                            </form>

                        </li>

                    @empty

                        <li>

                            <div
                                class="dropdown-item text-center text-muted py-4"
                            >

                                <i
                                    class="bi bi-bell-slash fs-4"
                                ></i>

                                <div class="mt-2">
                                    No notifications
                                </div>

                            </div>

                        </li>

                    @endforelse


                    <li>

                        <hr class="dropdown-divider">

                    </li>


                    <li>

                        <a
                            class="dropdown-item text-center fw-semibold"
                            href="{{ route('notifications.index') }}"
                        >

                            <i
                                class="bi bi-list-ul me-1"
                            ></i>

                            {{ __('View All Notifications') }}

                        </a>

                    </li>

                </ul>

            </div>



            <!-- EMPLOYEE MENU -->

            <div class="dropdown">

                <button
                    class="admin-btn dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                >

                    <i class="bi bi-person-circle"></i>

                    {{ auth()->user()->name }}

                </button>


                <div
                    class="dropdown-menu dropdown-menu-end shadow border-0"
                >

                    <a
                        class="dropdown-item"
                        href="{{ route('employee.profile') }}"
                    >

                        <i
                            class="bi bi-person-circle me-2"
                        ></i>

                        {{ __('My Profile') }}

                    </a>


                    <a
                        class="dropdown-item"
                        href="{{ route('employee.settings') }}"
                    >

                        <i
                            class="bi bi-gear me-2"
                        ></i>

                        {{ __('Settings') }}

                    </a>


                    <hr class="dropdown-divider">


                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="dropdown-item text-danger"
                        >

                            <i
                                class="bi bi-box-arrow-right me-2"
                            ></i>

                            {{ __('Logout') }}

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>



    <!-- PAGE CONTENT -->

    <div class="content">

        @yield('content')

    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

@stack('scripts')

</body>

</html>