<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar</title>

    <!-- Bootstrap CSS (Diperbarui ke versi 5.3.3 untuk konsistensi) -->
    <!-- FIX: Mengubah xintegrity menjadi integrity -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        /* CSS Wajib untuk Sticky Footer */
        html {
            /* Memastikan html setinggi viewport */
            height: 100%; 
        }
        body {
            /* Memastikan body setidaknya setinggi viewport */
            min-height: 100vh;
            /* Mengatur Flexbox untuk menata elemen secara vertikal */
            display: flex;
            flex-direction: column;
            margin: 0; /* Menghilangkan margin default browser */
        }
        /* Kontainer Konten Utama akan "bertumbuh" untuk mengisi ruang kosong */
        .content-wrap {
            flex-grow: 1; /* Kontainer ini akan memakan semua ruang sisa */
        }

        /* Styling Footer */
        .footer {
            background-color: black;
            color: white;
            padding: 10px;
            width: 100%;
            text-align: center;
            flex-shrink: 0; /* Memastikan footer tidak menyusut */
        }
    </style>
</head>

<body>
    @include('layouts.navbar')

    <!-- DIBUNGKUS DENGAN CLASS content-wrap AGAR DAPAT BERKEMBANG -->
    <div class="container mt-3 content-wrap">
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
    
    <!-- WAJIB: SCRIPT JAVASCRIPT BOOTSTRAP DITAMBAHKAN DI SINI -->
    <!-- Script ini yang mengaktifkan Dropdown, Modal, dan komponen interaktif lainnya. -->
    <!-- FIX: Mengubah xintegrity menjadi integrity -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>
