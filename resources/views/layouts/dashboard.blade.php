<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Biblioteca Virtual - @yield('titulo', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            padding-top: 20px;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            border-radius: 5px;
            margin: 2px 10px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #495057;
            color: #fff;
        }
        .sidebar .brand {
            color: #fff;
            font-size: 1.3rem;
            font-weight: bold;
            padding: 10px 20px 25px 20px;
            border-bottom: 1px solid #495057;
            margin-bottom: 15px;
        }
        .main-content { padding: 30px; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-radius: 10px; }
        .card-header { border-radius: 10px 10px 0 0 !important; }
        .btn-sm { border-radius: 5px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 px-0 sidebar">
            <div class="brand">
                <i class="bi bi-book"></i> Biblioteca Virtual
            </div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('dashboard.alumnos') }}" class="{{ request()->routeIs('dashboard.alumnos') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Alumnos
            </a>
            <a href="{{ route('dashboard.profesores') }}" class="{{ request()->routeIs('dashboard.profesores') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Profesores
            </a>
            <a href="{{ route('dashboard.cursos') }}" class="{{ request()->routeIs('dashboard.cursos') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark"></i> Cursos
            </a>
            <a href="{{ route('dashboard.matriculas') }}" class="{{ request()->routeIs('dashboard.matriculas') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i> Matrículas
            </a>
            <hr style="border-color: #495057; margin: 15px 10px;">
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
        </div>

        <!-- Contenido principal -->
        <div class="col-md-10 main-content">
            @yield('contenido')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@yield('scripts')
</body>
</html>