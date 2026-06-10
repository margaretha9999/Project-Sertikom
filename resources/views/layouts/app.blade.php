<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frozeria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        .bg-pink {
            background-color: #ff69b4 !important; /* Warna Hot Pink */
        }
        .btn-pink {
            background-color: #ff1493 !important; /* Warna Deep Pink untuk tombol aksi */
            color: white !important;
        }
        .btn-pink:hover {
            background-color: #ff69b4 !important;
            color: white !important;
        }
        .btn-menu-pink {
            background-color: #fff0f5 !important; /* Pink sangat muda untuk tombol menu navbar */
            color: #d11a5b !important;
            border: 1px solid #ffb6c1 !important;
        }
        .btn-menu-pink:hover {
            background-color: #ffb6c1 !important;
            color: white !important;
        }
    </style>
</head>

<body class="bg-light">  

    <nav class="navbar navbar-expand-lg navbar-dark bg-pink shadow-sm">

        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                Frozeria
            </a>

            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-menu-pink btn-sm fw-semibold me-1">
                    Dashboard
                </a>

                <a href="{{ route('kategori.index') }}" class="btn btn-menu-pink btn-sm fw-semibold me-1">
                    Kategori
                </a>

                <a href="{{ route('bantuan') }}" class="btn btn-menu-pink btn-sm fw-semibold me-1">
                    Bantuan
                </a>

        </div>

    </nav>

    <div class="container py-4">

        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>