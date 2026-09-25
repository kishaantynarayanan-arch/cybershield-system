<!DOCTYPE html>
<html>

<head>

    <title>CyberShield</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body text-center p-5">

            <h1 class="text-danger">

                <i class="bi bi-shield-lock"></i>

                Account Temporarily Restricted

            </h1>

            <hr>

            <p class="fs-5">

                Your account has been temporarily blocked due to suspicious activity.

            </p>

            <p>

                A Security Officer is currently investigating your account.

            </p>

            <p>

                Some system functions have been disabled.

            </p>

            <p>

                Please wait for the Administrator to complete the investigation.

            </p>

            <a href="{{ route('logout') }}"
               onclick="event.preventDefault();
               document.getElementById('logout-form').submit();"
               class="btn btn-danger">

                Logout

            </a>

            <form id="logout-form"
                  action="{{ route('logout') }}"
                  method="POST">

                @csrf

            </form>

        </div>

    </div>

</div>

</body>

</html>