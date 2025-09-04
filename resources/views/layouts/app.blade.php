<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Aplikasi Rumah Sakit</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
    /* Styling tambahan */
    .navbar {
        background: linear-gradient(90deg, #007bff, #0056b3);
    }

    .navbar-brand {
        font-weight: bold;
        color: #fff !important;
    }

    .nav-link {
        color: #fff !important;
        margin-right: 15px;
        transition: 0.2s;
    }

    .nav-link:hover {
        color: #ffc107 !important;
        transform: scale(1.05);
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg shadow">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">🏥 Sistem RS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('rumah-sakit.index') }}" class="nav-link">Rumah Sakit</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pasien.index') }}" class="nav-link">Pasien</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>