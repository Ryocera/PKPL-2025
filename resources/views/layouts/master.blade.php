<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <style>
        .footer {
            position: fixed;
            background-color: black;
            color: white;
            bottom: 0;
            right: 0%;
            padding: 10px;
            width: 100%;
            text-align: center;
        }
    </style>

    @include('layouts.navbar')

    <div class="container mt-3">
        @if(Auth::check() && Auth::user()->role === 'admin')
            <div class="alert alert-info mb-3">
                Anda login sebagai <strong>Admin</strong>
            </div>
        @elseif(Auth::check())
            <div class="alert alert-success mb-3">
                Anda login sebagai <strong>User</strong>
            </div>
        @endif

        @yield('content')
    </div>

    @include('layouts.footer')
</body>

</html>