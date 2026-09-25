<!DOCTYPE html>
<html lang="en">

@php

use App\Models\Notification;

$notifications = Notification::where('user_id', auth()->id())
    ->where('is_read', false)
    ->latest()
    ->get();

$unreadCount = Notification::where('user_id', auth()->id())
    ->where('is_read', false)
    ->count();

@endphp

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CyberShield Admin</title>


    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Google Font -->
    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- Bootstrap Icons -->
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

            background: #142850;

            font-family: 'Poppins', sans-serif;

            color: #F8FAFC;

            letter-spacing: .3px;
        }


        /* =========================================================
           SIDEBAR
        ========================================================= */

        .sidebar {

            position: fixed;

            top: 0;
            left: 0;

            width: 250px;
            height: 100vh;

            background:
                linear-gradient(
                    180deg,
                    #0B1120,
                    #111827,
                    #1E293B
                );

            color: white;

            overflow-y: auto;

            z-index: 1000;
        }


        .logo {

            font-size: 30px;

            font-weight: 800;

            color: white;

            letter-spacing: 1px;

            text-shadow:
                0 3px 15px rgba(59, 130, 246, .35);

            padding: 25px;

            text-align: center;

            border-bottom:
                1px solid rgba(255,255,255,.08);
        }


        .sidebar a {

            display: flex;

            align-items: center;

            gap: 12px;

            color: #D1D5DB;

            text-decoration: none;

            padding: 15px 25px;

            transition: .3s;

            font-size: 15px;

            font-weight: 600;
        }


        .sidebar a:hover {

            background: #1f2937;

            color: white;
        }


        .sidebar a.active {

            background:
                linear-gradient(
                    90deg,
                    #2563EB,
                    #1D4ED8
                );

            color: white;
        }


        .sidebar a i {

            font-size: 18px;

            min-width: 22px;

            text-align: center;
        }

        /* =========================================================
        SIDEBAR CLOSED
        ========================================================= */

        .sidebar.closed {
            width: 78px;
        }

        .sidebar.closed .logo {
            font-size: 0;
            padding: 25px 0;
            text-align: center;
        }

        .sidebar.closed .logo::after {
            content: "🛡";
            font-size: 28px;
        }

        .sidebar.closed a {
            justify-content: center;
            padding: 15px 0;
        }

        .sidebar.closed a span {
            display: none;
        }

        .sidebar.closed a i {
            font-size: 21px;
            width: auto;
        }

        .sidebar.closed .ai-sidebar-card {
            margin: 10px;
            padding: 10px !important;
            text-align: center;
        }

        .sidebar.closed .ai-sidebar-title {
            justify-content: center;
        }

        .sidebar.closed .ai-sidebar-title span {
            display: none;
        }

        .sidebar.closed .ai-sidebar-status {
            justify-content: center;
        }

        .sidebar.closed .ai-sidebar-status span {
            display: none;
        }

        /* =========================================================
           AI SECURITY ASSISTANT SIDEBAR CARD
        ========================================================= */

        .ai-sidebar-card {

            margin: 18px;

            padding: 16px;

            border-radius: 15px;

            background:
                linear-gradient(
                    135deg,
                    rgba(37,99,235,.25),
                    rgba(30,64,175,.15)
                );

            border:
                1px solid rgba(96,165,250,.25);

            box-shadow:
                0 8px 20px rgba(0,0,0,.2);

            color: #93C5FD;

            text-decoration: none !important;

            display: block !important;
        }


        .sidebar a.ai-sidebar-card {

            padding: 16px !important;

            color: #93C5FD;

            display: block !important;
        }


        .sidebar a.ai-sidebar-card:hover {

            background:
                linear-gradient(
                    135deg,
                    rgba(37,99,235,.38),
                    rgba(30,64,175,.25)
                );

            color: #BFDBFE;

            transform: translateY(-1px);
        }


        .sidebar a.ai-sidebar-card.active {

            background:
                linear-gradient(
                    135deg,
                    rgba(37,99,235,.45),
                    rgba(30,64,175,.30)
                );

            color: #BFDBFE;
        }


        .ai-sidebar-title {

            display: flex;

            align-items: center;

            gap: 10px;

            color: #93C5FD;

            font-size: 14px;

            font-weight: 700;

            margin-bottom: 8px;
        }


        .ai-sidebar-status {

            display: flex;

            align-items: center;

            gap: 7px;

            font-size: 12px;

            color: #CBD5E1;
        }


        .ai-status-dot {

            width: 9px;

            height: 9px;

            border-radius: 50%;

            background: #22C55E;

            box-shadow:
                0 0 8px rgba(34,197,94,.7);
        }


        /* =========================================================
           PENDING BADGE
        ========================================================= */

        .notification-badge {

            margin-left: auto;

            min-width: 22px;

            height: 22px;

            padding: 0 6px;

            border-radius: 50%;

            background: #dc3545;

            color: white;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 12px;

            font-weight: bold;

            animation: pulse 1s infinite;
        }


        @keyframes pulse {

            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.15);
            }

            100% {
                transform: scale(1);
            }
        }


        /* =========================================================
           MAIN
        ========================================================= */

        .main {

            margin-left: 250px;

            min-height: 100vh;

            transition: margin-left 0.3s ease;
        }

        .main.sidebar-closed {

            margin-left: 78px;
        }


        /* =========================================================
           TOPBAR
        ========================================================= */

        .topbar {

            height: 70px;

            background:
                rgba(17,24,39,.95);

            backdrop-filter: blur(18px);

            border-bottom:
                1px solid rgba(255,255,255,.08);

            display: flex;

            justify-content: flex-end;

            align-items: center;

            padding: 0 30px;

            color: white;

            box-shadow:
                0 2px 8px rgba(0,0,0,.3);

            position: sticky;

            top: 0;

            z-index: 900;
        }

        /* =========================================================
        SIDEBAR TOGGLE BUTTON
        ========================================================= */

        .sidebar-toggle {

            width: 45px;
            height: 45px;

            border: none;
            border-radius: 10px;

            background: #1f2937;

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 23px;

            cursor: pointer;

            transition: 0.3s;
        }

        .sidebar-toggle:hover {

            background: #374151;

            color: #60a5fa;
        }


        /* =========================================================
           CONTENT
        ========================================================= */

        .content {

            padding: 35px;
        }


        .page-title {

            font-size: 42px;

            font-weight: 800;

            color: #FFFFFF;

            margin-bottom: 35px;

            letter-spacing: .5px;

            text-shadow:
                0 3px 15px rgba(0,0,0,.35);
        }


        .card {

            border: none;

            border-radius: 15px;
        }


        /* =========================================================
           DASHBOARD GRID
        ========================================================= */

        .dashboard-grid {

            display: grid;

            grid-template-columns:
                repeat(
                    auto-fit,
                    minmax(280px, 1fr)
                );

            gap: 25px;

            width: 100%;
        }


        .dashboard-card h3 {

            font-size: 17px;

            font-weight: 600;

            color: #E5E7EB;

            margin-top: 15px;

            margin-bottom: 5px;
        }


        .dashboard-card h1 {

            font-size: 50px;

            font-weight: 800;

            color: white;

            margin-bottom: 10px;
        }


        .dashboard-card p {

            font-size: 15px;

            color: #D1D5DB;

            font-weight: 500;

            line-height: 24px;
        }


        /* =========================================================
           ADMIN DROPDOWN
        ========================================================= */

        .admin-btn {

            background: #1f2937;

            color: white;

            border: none;

            padding: 10px 18px;

            border-radius: 10px;

            font-weight: 700;

            font-size: 15px;
        }


        .admin-btn:hover {

            background: #374151;

            color: white;
        }


        .dropdown-menu {

            border-radius: 12px;

            padding: 10px;
        }


        .dropdown-item {

            padding: 12px 16px;
        }


        /* =========================================================
           ACTIVITY LIST
        ========================================================= */

        .activity-list {

            list-style: none;

            padding: 0;

            margin: 0;
        }


        .activity-list li {

            color: #E2E8F0;

            font-size: 15px;

            font-weight: 500;

            padding: 14px 0;

            border-bottom:
                1px solid rgba(255,255,255,.08);

            line-height: 25px;
        }


        .quick-btn {

            font-size: 16px;

            font-weight: 600;

            letter-spacing: .3px;
        }


        .time {

            color: #60A5FA;

            font-weight: 700;

            margin-right: 12px;
        }


        /* =========================================================
           NOTIFICATION BUTTON
        ========================================================= */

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

            width: 20px;

            height: 20px;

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

                min-width: 320px;

                max-width: 380px;

                max-height: 550px;

                overflow-y: auto;

                border-radius: 12px;

                padding: 12px 16px;
            }


        .notification-menu .dropdown-item {

            padding: 12px 16px;

            white-space: normal;
        }


        /* =========================================================
           WELCOME BANNER
        ========================================================= */

        .welcome-banner {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 35px;

            margin-bottom: 35px;

            border-radius: 22px;

            background:
                linear-gradient(
                    135deg,
                    #2563EB,
                    #1D4ED8
                );

            box-shadow:
                0 12px 30px rgba(0,0,0,.25);
        }


        .welcome-title {

            font-size: 36px;

            font-weight: 800;

            color: white;
        }


        .welcome-text {

            margin-top: 12px;

            font-size: 16px;

            color: #E5E7EB;

            line-height: 28px;
        }


        .status-box {

            text-align: center;
        }


        .status-box h5 {

            color: white;

            margin-bottom: 10px;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media(max-width: 992px) {

            .sidebar {

                width: 250px;
            }


            .sidebar a {

                justify-content: flex-start;

                font-size: 15px;

                position: relative;

                align-items: center;

                gap: 12px;

                color: #cbd5e1;

                text-decoration: none;

                padding: 15px 25px;
            }

            .notification-badge {

                position: absolute;

                right: 8px;

                top: 8px;

                margin-left: 0;

                width: 18px;

                min-width: 18px;

                height: 18px;

                font-size: 10px;
            }


            .ai-sidebar-card {

                margin: 10px;

                padding: 10px;

                text-align: center;
            }


            .sidebar a.ai-sidebar-card {

                padding: 10px !important;
            }


            .ai-sidebar-title {

                justify-content: center;
            }


            .ai-sidebar-title span {

                display: none;
            }


            .ai-sidebar-status {

                justify-content: center;
            }


            .ai-sidebar-status span {

                display: none;
            }


            .main {

                margin-left:  250px;
            }
        }


        @media(max-width: 768px) {

            .content {

                padding: 20px;
            }


            .welcome-banner {

                flex-direction: column;

                align-items: flex-start;

                gap: 25px;
            }


            .welcome-title {

                font-size: 28px;
            }


            .page-title {

                font-size: 30px;
            }


            .topbar {

                padding: 0 15px;
            }
        }

    
        /* ==========================================================
           PROFESSIONAL ADMIN SIDEBAR - MATCH EMPLOYEE UI
           ========================================================== */
        .sidebar {
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        }

        .sidebar .logo {
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
            font-weight: 700;
            letter-spacing: -0.4px;
        }

        .sidebar > a,
        .sidebar .ai-sidebar-card {
            margin: 4px 12px;
            padding: 12px 14px;
            border-radius: 10px;
            color: #d6e2f3;
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.1px;
            transition: background-color .18s ease, color .18s ease, transform .18s ease;
            border-left: 3px solid transparent;
            box-shadow: none;
            background: transparent;
        }

        .sidebar > a i,
        .sidebar .ai-sidebar-card i {
            width: 22px;
            min-width: 22px;
            font-size: 17px;
        }

        .sidebar > a:hover,
        .sidebar .ai-sidebar-card:hover {
            color: #ffffff;
            background: rgba(59, 130, 246, .11);
            transform: translateX(2px);
        }

        .sidebar > a.active,
        .sidebar .ai-sidebar-card.active {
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

        .sidebar > a.active i,
        .sidebar .ai-sidebar-card.active i {
            color: #60a5fa;
        }

        .ai-sidebar-card {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            min-height: auto;
        }

        .ai-sidebar-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .ai-sidebar-status {
            display: none;
        }

        .ai-status-dot {
            display: none;
        }

        .notification-badge {
            margin-left: auto;
            position: static;
            transform: none;
        }

    
        /* ==========================================================
           DISTINCT AI SECURITY ASSISTANT CARD
           ========================================================== */
        .sidebar .ai-sidebar-card {
            margin: 14px 12px 10px !important;
            padding: 14px 14px 13px !important;
            border-radius: 14px !important;
            display: block !important;
            color: #dcecff !important;
            background:
                linear-gradient(
                    135deg,
                    rgba(37, 99, 235, .22),
                    rgba(14, 165, 233, .08)
                ) !important;
            border: 1px solid rgba(96, 165, 250, .30) !important;
            border-left: 3px solid #60a5fa !important;
            box-shadow: 0 8px 22px rgba(0, 0, 0, .12) !important;
            transition: .18s ease !important;
        }

        .sidebar .ai-sidebar-card:hover {
            color: #ffffff !important;
            background:
                linear-gradient(
                    135deg,
                    rgba(37, 99, 235, .30),
                    rgba(14, 165, 233, .12)
                ) !important;
            transform: translateY(-1px) !important;
        }

        .sidebar .ai-sidebar-card.active {
            color: #ffffff !important;
            background:
                linear-gradient(
                    135deg,
                    rgba(37, 99, 235, .42),
                    rgba(29, 78, 216, .20)
                ) !important;
            border-color: rgba(96, 165, 250, .48) !important;
            border-left-color: #60a5fa !important;
            box-shadow:
                inset 0 0 0 1px rgba(96, 165, 250, .10),
                0 10px 26px rgba(0, 0, 0, .16) !important;
        }

        .sidebar .ai-sidebar-title {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            margin: 0 0 8px !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            line-height: 1.25 !important;
        }

        .sidebar .ai-sidebar-title i {
            width: 27px !important;
            height: 27px !important;
            min-width: 27px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 8px !important;
            color: #7dd3fc !important;
            background: rgba(56, 189, 248, .10) !important;
            font-size: 15px !important;
        }

        .sidebar .ai-sidebar-status {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            color: #a9bfd9 !important;
            font-size: 11.5px !important;
            font-weight: 500 !important;
            line-height: 1.25 !important;
            padding-left: 2px !important;
        }

        .sidebar .ai-status-dot {
            display: inline-block !important;
            width: 8px !important;
            height: 8px !important;
            min-width: 8px !important;
            border-radius: 50% !important;
            background: #22c55e !important;
            box-shadow: 0 0 9px rgba(34, 197, 94, .85) !important;
        }

    </style>

</head>


<body>


<!-- ============================================================
     SIDEBAR
============================================================ -->

<div class="sidebar">


    <!-- Logo -->

    <div class="logo">

        🛡 CyberShield

    </div>



    <!-- Dashboard -->

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
    >

        <i class="bi bi-speedometer2"></i>

        <span>
            Dashboard
        </span>

    </a>



    <!-- Employees -->

    <a href="{{ route('admin.employees') }}"
       class="{{ request()->routeIs('admin.employees', 'admin.employee.*') ? 'active' : '' }}"
    >

        <i class="bi bi-people"></i>

        <span>
            Employees
        </span>


        @if(isset($pendingEmployees) && $pendingEmployees > 0)

            <span class="notification-badge">
                {{ $pendingEmployees }}
            </span>

        @endif

    </a>



    <!-- ========================================================
         AI SECURITY ASSISTANT
    ========================================================= -->

    @if(Route::has('admin.ai.assistant'))

        <a
            href="{{ route('admin.ai.assistant') }}"
            class="ai-sidebar-card {{ request()->routeIs('admin.ai.assistant') ? 'active' : '' }}"
        >

            <div class="ai-sidebar-title">

                <i class="bi bi-robot"></i>

                <span>
                    AI Security Assistant
                </span>

            </div>

            <div class="ai-sidebar-status">

                <span class="ai-status-dot"></span>

                <span>
                    Live threat monitoring
                </span>

            </div>

        </a>

    @endif


    {{-- ========================================================
        ADMIN FILES
    ========================================================= --}}

    <a
        href="{{ route('admin.files') }}"
        class="{{ request()->routeIs('admin.files*') ? 'active' : '' }}"
    >

        <i class="bi bi-cloud-arrow-up"></i>

        <span>
            Admin Files
        </span>

    </a>


    <!-- File Review -->

    <a
        href="{{ route('admin.confidential.files') }}"
        class="{{ request()->routeIs(
            'admin.confidential.files',
            'admin.file.review.*',
            'admin.file.approve',
            'admin.file.reject'
        ) ? 'active' : '' }}"
    >

        <i class="bi bi-file-earmark-lock"></i>

        <span>
            File Review
        </span>

    </a>



    <!-- Audit Logs -->

    <a
        href="{{ route('admin.audit.logs') }}"
        class="{{ request()->routeIs('admin.audit.logs') ? 'active' : '' }}"
    >

        <i class="bi bi-journal-text"></i>

        <span>
            Audit Logs
        </span>

    </a>



    <!-- History -->

    <a
        href="{{ route('admin.history') }}"
        class="{{ request()->routeIs('admin.history*') ? 'active' : '' }}"
    >

        <i class="bi bi-clock-history"></i>

        <span>
            History
        </span>

    </a>



    <!-- Settings -->

    <a
        href="{{ route('admin.settings') }}"
        class="{{ request()->routeIs('admin.settings*', 'admin.profile*') ? 'active' : '' }}"
    >

        <i class="bi bi-gear"></i>

        <span>
            Settings
        </span>

    </a>


</div>



<!-- ============================================================
     MAIN
============================================================ -->

<div class="main">



    <!-- ========================================================
         TOPBAR
    ========================================================= -->

    <div class="topbar">

    <!-- SIDEBAR TOGGLE -->
    <button
        type="button"
        class="sidebar-toggle me-auto"
        id="sidebarToggle"
        aria-label="Toggle sidebar"
        title="Open / Close Sidebar"
    >
        <i class="bi bi-list"></i>
    </button>

        <div class="d-flex align-items-center ms-auto gap-3">


            <!-- =================================================
                 NOTIFICATIONS
            ================================================= -->

            <div class="dropdown">

                <button
                    class="notification-btn position-relative"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >

                    <i class="bi bi-bell-fill"></i>


                    @if($unreadCount > 0)

                        <span class="notification-count">

                            {{ $unreadCount }}

                        </span>

                    @endif

                </button>



                <ul class="dropdown-menu dropdown-menu-end notification-menu">


                    <li class="dropdown-header fw-bold">

                        Notifications

                    </li>


                    @forelse($notifications as $notification)

                        <li>

                            <a
                                href="{{ $notification->file_id
                                    ? route('admin.confidential.files', ['file_id' => $notification->file_id])
                                    : '#' }}"
                                class="dropdown-item text-start {{ $notification->is_read ? '' : 'fw-bold' }}"
                                onclick="markNotificationAsRead(event, {{ $notification->id }}, this.href)"
                            >

                                <strong>
                                    {{ $notification->title }}
                                </strong>

                                <br>

                                <small class="text-muted">
                                    {{ $notification->message }}
                                </small>

                            </a>

                        </li>

                    @empty

                        <li>

                            <span class="dropdown-item text-muted">

                                No notifications

                            </span>

                        </li>

                    @endforelse


                </ul>

            </div>



            <!-- =================================================
                 ADMIN ACCOUNT
            ================================================= -->

            <div class="dropdown">


                <button
                    class="admin-btn dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >

                    <i class="bi bi-person-circle"></i>

                    {{ auth()->user()->name }}

                </button>



                <div class="dropdown-menu dropdown-menu-end">


                    <!-- Profile -->

                    <a
                        class="dropdown-item"
                        href="{{ route('admin.profile') }}"
                    >

                        <i class="bi bi-person me-2"></i>

                        Profile

                    </a>



                    <!-- Settings -->

                    <a
                        class="dropdown-item"
                        href="{{ route('admin.settings') }}"
                    >

                        <i class="bi bi-gear me-2"></i>

                        Settings

                    </a>



                    <!-- Logout -->

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >

                        @csrf


                        <button
                            type="submit"
                            class="dropdown-item border-0 bg-transparent w-100 text-start"
                        >

                            <i class="bi bi-box-arrow-right me-2"></i>

                            Logout

                        </button>

                    </form>


                </div>

            </div>


        </div>

    </div>



    <!-- ========================================================
         PAGE CONTENT
    ========================================================= -->

    <div class="content">
        @yield('content')
    </div>


</div>
<!-- ============================================================
     BOOTSTRAP JAVASCRIPT
============================================================ -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- Page-specific scripts -->

@stack('scripts')

<!-- ============================================================
     SIDEBAR TOGGLE SCRIPT
============================================================ -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const sidebar =
        document.querySelector('.sidebar');

    const main =
        document.querySelector('.main');

    const toggleButton =
        document.getElementById('sidebarToggle');

    const toggleIcon =
        toggleButton.querySelector('i');


    toggleButton.addEventListener('click', function () {

        sidebar.classList.toggle('closed');

        main.classList.toggle('sidebar-closed');


        if (sidebar.classList.contains('closed')) {

            toggleIcon.classList.remove('bi-list');

            toggleIcon.classList.add('bi-layout-sidebar');

        } else {

            toggleIcon.classList.remove('bi-layout-sidebar');

            toggleIcon.classList.add('bi-list');

        }

    });

});

</script>

<script>

function markNotificationAsRead(event, notificationId, redirectUrl)
{
    event.preventDefault();

    const notificationLink = event.currentTarget;

    const notificationItem = notificationLink.closest('li');

    fetch("{{ url('/notifications') }}/" + notificationId + "/read", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        }
    })
    .then(function () {

        /*
        |--------------------------------------------------------------------------
        | Remove notification immediately from dropdown
        |--------------------------------------------------------------------------
        */

        if (notificationItem) {
            notificationItem.remove();
        }

        /*
        |--------------------------------------------------------------------------
        | Update notification count
        |--------------------------------------------------------------------------
        */

        const badge = document.querySelector('.notification-count');

        if (badge) {

            let count = parseInt(badge.textContent.trim());

            count = Math.max(0, count - 1);

            if (count > 0) {

                badge.textContent = count;

            } else {

                badge.remove();
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Redirect to notification destination
        |--------------------------------------------------------------------------
        */

        window.location.href = redirectUrl;

    })
    .catch(function () {

        /*
        |--------------------------------------------------------------------------
        | Redirect even if notification request fails
        |--------------------------------------------------------------------------
        */

        window.location.href = redirectUrl;

    });
}



</script>


</body>

</html>a