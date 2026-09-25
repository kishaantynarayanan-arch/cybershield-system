<!DOCTYPE html>
<html lang="en">

    @php

    use App\Models\Notification;

    $notifications = Notification::where('user_id', auth()->id())
        ->latest()
        ->take(5)
        ->get();

    $unreadCount = Notification::where('user_id', auth()->id())
        ->where('is_read', false)
        ->count();

    @endphp

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <title>CyberShield Security Office</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


   @vite(['resources/css/app.css', 'resources/css/admin.css'])

<style>


*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}



html, body{
    background:#1a2d54;
    font-family:'Segoe UI',sans-serif;
}




/* =====================
Sidebar
===================== */


.sidebar{


    position:fixed;

    top:0;

    left:0;

    width:250px;

    height:100vh;

    background:#111827;

    color:white;

}

.logo{
    font-size:28px;
    font-weight:bold;
    padding:25px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,.08);
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    color:#cbd5e1;
    text-decoration:none;
    padding:15px 25px;
    transition:.3s;
}



.sidebar a:hover{
    background:#1f2937;
    color:white;
}

/* =====================
Main
===================== */
.main{
    margin-left:250px;
    min-height:100vh;
}


/* =====================
Topbar
===================== */
.topbar{
    height:70px;
    background:#111827;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    padding:0 30px;
    color:white;
    box-shadow:0 2px 8px rgba(0,0,0,.3);
}

.content{
    padding:35px;
}


.page-title{
    color:white;
    font-size:42px;
    font-weight:700;
    margin-bottom:30px;
}


.card{
    border:none;
    border-radius:15px;
}

.dashboard-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
    width:100%;
}


/* =====================
Admin Dropdown
===================== */

.admin-btn{
    background:#1f2937;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:10px;
    font-weight:600;
}

.admin-btn:hover{
    background:#374151;
    color:white;
}

.dropdown-menu{
    border-radius:12px;
    padding:10px;
}




.dropdown-item{
    padding:10px 15px;
}

/* =====================
Responsive
===================== */


@media(max-width:992px){


    .sidebar{
        width:80px;
    }


    .sidebar .logo{
        font-size:0;
    }


    .sidebar a{
        justify-content:center;
        font-size:22px;
        position:relative;
        align-items:center;
        gap:12px;
        color:#cbd5e1;
        text-decoration:none;
        padding:15px 25px;
        transition:.3s;
    }


    .sidebar a span{
        display:none;
    }

    .notification-badge{
    margin-left:auto;
    width:22px;
    height:22px;
    border-radius:50%;
    background:#dc3545;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:12px;
    font-weight:bold;
    animation:pulse 1s infinite;

}

@keyframes pulse{
0%{transform:scale(1);}
50%{transform:scale(1.15);}
100%{transform:scale(1);}
}

    .main{
        margin-left:80px;
    }
}

@media(max-width:768px){

    .content{
        padding:20px;
    }

}

    /* ===========================
Notification Button
=========================== */

.notification-btn{

    width:45px;
    height:45px;

    border:none;

    border-radius:12px;

    background:#1f2937;

    color:white;

    font-size:20px;

    position:relative;

    transition:.3s;

}

.notification-btn:hover{

    background:#374151;

}

.notification-count{

    position:absolute;

    top:-5px;

    right:-5px;

    width:20px;

    height:20px;

    border-radius:50%;

    background:#ef4444;

    color:white;

    font-size:11px;

    display:flex;

    justify-content:center;

    align-items:center;

    font-weight:bold;

}

.notification-menu{

    min-width:280px;

    border-radius:12px;

}

.notification-menu .dropdown-item{

    padding:12px 16px;

}

</style>
</head>

<body>
<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        🛡 CyberShield
    </div>

    <a href="{{ route('security.dashboard') }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard </span>
    </a>

     <a href="{{ route('security.alerts') }}">
        <i class="bi bi-shield-exclamation"></i>
        <span>Security Alerts</span>
    </a>

      <a href="{{ route('security.blocked.accounts') }}">
        <i class="bi bi-person-lock"></i>
        <span>Investigated Employees</span>
    </a>


    <a href="{{ route('security.reports') }}">
        <i class="bi bi-file-earmark-text"></i>
        <span>Reports</span>
    </a>

   <a href="{{ route('security.profile') }}">
        <i class="bi bi-person-circle"></i>
        <span>Profile</span>
    </a>


        <a href="{{ route('security.settings') }}">
        <i class="bi bi-gear"></i>
        <span>Settings</span>
    </a>

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

    <div class="d-flex align-items-center ms-auto gap-3">

        <!-- Notification -->
        <div class="dropdown">

            <button class="notification-btn position-relative"
                    type="button"
                    data-bs-toggle="dropdown">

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

                    <form
                        action="{{ route('notifications.read', $notification->id) }}"
                        method="POST">

                        @csrf

                        <button
                            type="submit"
                            class="dropdown-item text-start {{ $notification->is_read ? '' : 'fw-bold' }}">

                            <strong>

                                {{ $notification->title }}

                            </strong>

                            <br>

                            <small>

                                {{ $notification->message }}

                            </small>

                        </button>

                    </form>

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

        <!-- Employee Dropdown -->
        <div class="dropdown">

            <button class="admin-btn dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown">

                <i class="bi bi-person-circle"></i>

                {{ auth()->user()->name }}

            </button>

            <div class="dropdown-menu dropdown-menu-end shadow border-0">

                <a class="dropdown-item"
                   href="{{ route('security.profile') }}">

                    <i class="bi bi-person-circle me-2"></i>

                    Security Officer Profile

                </a>

                <a class="dropdown-item"
                   href="{{ route('security.settings') }}">

                    <i class="bi bi-gear me-2"></i>

                    Settings

                </a>

                <hr class="dropdown-divider">

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="dropdown-item text-danger">

                        <i class="bi bi-box-arrow-right me-2"></i>

                        Logout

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


<!-- Bootstrap JS (Dropdown needs this) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>