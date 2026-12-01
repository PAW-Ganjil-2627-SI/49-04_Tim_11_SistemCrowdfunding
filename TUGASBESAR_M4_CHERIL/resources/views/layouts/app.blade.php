
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Lembaga Penyalur')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS Utama Kelompok -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            background-color: #f8fafc;
        }

        .container, .container-fluid {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 4vw !important;
            padding-right: 4vw !important;
        }

        .navbar-brand img {
            height: 45px !important;
            width: auto !important;
        }
    </style>

    @yield('css')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top mb-4">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('penyalurs.index') }}">
                <img src="{{ asset('Peduli_Sosial.png') }}"
                     alt="Logo Peduli Sosial"
                     height="42"
                     onerror="this.style.display='none'">
                Lembaga Penyalur
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('penyalurs.index') }}">
                            <i class="fas fa-building"></i> Data Penyalur
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark text-light pt-4 pb-3 mt-5 border-top border-warning border-3">
        <div class="container text-center">
            <small class="text-secondary">
                Copyright &copy; 2026 Peduli Sosial. All rights reserved.
            </small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('js')

</body>
</html>
