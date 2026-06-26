<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Clínica - Gestión de Servicios')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #1a3a5c;
            --sidebar-hover: #16304e;
            --sidebar-active: #0d6efd;
            --sidebar-width: 250px;
            --header-height: 60px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            min-height: 100vh;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
        }

        .sidebar-brand h4 {
            color: #fff;
            margin: 0;
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }

        .sidebar-brand small {
            color: rgba(255,255,255,0.5);
            font-size: 0.75rem;
        }

        .sidebar-menu {
            padding: 16px 0;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-section-title {
            padding: 8px 20px 4px;
            color: rgba(255,255,255,0.4);
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 700;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 20px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.9rem;
        }

        .sidebar-menu a:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        .sidebar-menu a.active {
            background: var(--sidebar-active);
            color: #fff;
            font-weight: 600;
        }

        .sidebar-menu a i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
        }

        /* Header */
        #header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            z-index: 900;
            display: flex;
            align-items: center;
            padding: 0 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }

        /* Main content */
        #main-content {
            margin-left: var(--sidebar-width);
            padding-top: calc(var(--header-height) + 24px);
            padding-left: 24px;
            padding-right: 24px;
            padding-bottom: 40px;
            min-height: 100vh;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            border-radius: 12px 12px 0 0 !important;
            padding: 16px 20px;
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            font-size: 0.875rem;
        }

        /* Table */
        .table thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Badges */
        .badge-activo {
            background-color: #d1fae5;
            color: #065f46;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-inactivo {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        /* Breadcrumb */
        .page-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .page-subtitle {
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Alert custom */
        .alert {
            border: none;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #header, #main-content { left: 0; margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <h4><i class="bi bi-hospital me-2"></i>Clínica</h4>
        <small>Sistema de Gestión</small>
    </div>

    <div class="sidebar-menu">
        <div class="sidebar-section-title">Principal</div>
        <a href="{{ route('servicios.index') }}" class="{{ request()->routeIs('servicios.index') ? 'active' : '' }}">
            <i class="bi bi-grid-3x3-gap"></i> Listar Servicios
        </a>

        <div class="sidebar-section-title">Acciones</div>
        <a href="{{ route('servicios.create') }}" class="{{ request()->routeIs('servicios.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle"></i> Crear Servicio
        </a>

        <div class="sidebar-section-title">Configuración</div>
        <a href="#" onclick="return false;" style="opacity:0.4; cursor:default;">
            <i class="bi bi-gear"></i> Configuración
        </a>
    </div>

    <div style="padding: 16px; border-top: 1px solid rgba(255,255,255,0.1);">
        <small style="color: rgba(255,255,255,0.3); font-size: 0.72rem;">v1.0.0 — Clínica CRUD</small>
    </div>
</nav>

<!-- HEADER -->
<header id="header">
    <div class="d-flex align-items-center gap-3">
        <div>
            <span class="fw-semibold text-dark">Gestión de Servicios</span>
            <span class="text-muted ms-2" style="font-size:0.8rem;">| Clínica</span>
        </div>
    </div>
    <div class="ms-auto d-flex align-items-center gap-2">
        <span class="badge bg-primary">
            <i class="bi bi-circle-fill me-1" style="font-size:0.5rem;"></i> En línea
        </span>
    </div>
</header>

<!-- MAIN CONTENT -->
<main id="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
