<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Examen Práctico')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm py-3" style="background: linear-gradient(135deg, #0f52ba 0%, #0047ab 100%);">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('productos.index') }}">
                <i class="bi bi-box-seam text-white"></i>
                <span class="logo-gradiente">Examen Práctico</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-side navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link px-3 enlace-menu {{ Request::is('productos*') ? 'activo' : '' }}"
                            href="{{ route('productos.index') }}">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 enlace-menu {{ Request::is('categorias*') ? 'activo' : '' }}"
                            href="{{ route('categorias.index') }}">Tipos de Productos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="my-5 flex-grow-1 px-3 contenedor-dinamico">
        <div class="p-4 border bg-white shadow-sm contenedor-principal">
            @yield('content')
        </div>
    </div>

    <footer class="footer text-white text-center py-4 mt-auto shadow-lg" style="background-color: #0f172a; border-top: 1px solid #1e293b;">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
            <div class="text-white-50">
                © 2026 EXAMEN PRÁCTICO DE PROYECTO WEB <span class="badge-practicantes text-uppercase ms-1">Para Practicantes</span>
            </div>
            <div class="fw-bold text-white opacity-75">
                Softura Solutions
            </div>
        </div>
    </footer>

</body>

</html>