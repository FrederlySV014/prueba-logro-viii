<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Denuncias</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite('resources/css/denuncias.css')
</head>

<body>
    <!-- Overlay para móviles -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="app-container">
        <!-- Sidebar Elegante -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="#" class="brand">
                    <div class="brand-icon">
                        <i class="bi bi-grid"></i>
                    </div>
                    <span class="brand-text">PNL</span>
                </a>
            </div>

            <nav class="nav flex-column">
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-house-door nav-icon"></i>
                        <span class="nav-text">Escritorio</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('denuncias.index') }}" class="nav-link active">
                        <i class="bi bi-flag nav-icon"></i>
                        <span class="nav-text">Denuncias</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-info-circle nav-icon"></i>
                        <span class="nav-text">Acerca de</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Contenido Principal -->
        <div class="main-content-wrapper">
            <!-- Header -->
            <header class="main-header">
                <div class="header-content">
                    <div class="d-flex align-items-center gap-3">
                        <button class="toggle-btn" id="btn-toggle">
                            <i class="bi bi-list"></i>
                        </button>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="bi bi-house-door"></i>
                                        Escritorio</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><i class="bi bi-flag"></i>
                                    Denuncias</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="header-actions">
                        <span class="fw-semibold text-dark">PNL - Ing. Sistemas</span>
                        <button class="action-btn">
                            <i class="bi bi-bell"></i>
                        </button>
                        <button class="action-btn">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </button>
                        <button class="action-btn">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Contenido -->
            <main class="main-content fade-in">
                <!-- Encabezado y Acciones -->
                <div class="page-header">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">Gestión de Denuncias</h1>
                        <p class="text-muted mb-0">Administra y revisa todas las denuncias ciudadanas</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
                        <i class="bi bi-plus-circle"></i> Nueva Denuncia
                    </button>
                </div>

                {{-- Búsqueda --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <form class="d-flex" method="GET">
                            <input type="text" class="form-control me-2" name="search" placeholder="Buscar..."
                                value="{{ request('search') }}">
                            <button class="btn btn-primary">
                                <i class="bi bi-search"></i> Buscar
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Tabla de Denuncias - MEJORADO CON SCROLL HORIZONTAL -->
                <div class="table-container">
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 120px; min-width: 120px;">Acciones</th>
                                    <th style="min-width: 80px;">ID</th>
                                    <th style="min-width: 150px;">Título</th>
                                    <th style="min-width: 200px;">Descripción</th>
                                    <th style="min-width: 150px;">Ubicación</th>
                                    <th style="min-width: 120px;">Ciudadano</th>
                                    <th style="min-width: 120px;">Fecha</th>
                                    <th style="min-width: 120px;">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($denuncias as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#modalEdit{{ $item->id }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal" data-bs-target="#modalDelete{{ $item->id }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td><strong>#{{ $item->id }}</strong></td>
                                        <td>{{ $item->titulo }}</td>
                                        <td class="text-truncate" style="max-width: 200px;"
                                            title="{{ $item->descripcion }}">
                                            {{ $item->descripcion }}
                                        </td>
                                        <td>{{ $item->ubicacion }}</td>
                                        <td>{{ $item->ciudadano }}</td>
                                        <td>{{ $item->fecha_registro }}</td>
                                        <td>
                                            @php
                                                $badgeClass = 'badge-pendiente';
                                                if ($item->estado == 'En proceso') {
                                                    $badgeClass = 'badge-proceso';
                                                }
                                                if ($item->estado == 'Resuelto') {
                                                    $badgeClass = 'badge-resuelto';
                                                }
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $item->estado }}</span>
                                        </td>
                                    </tr>
                                    {{-- Modal Edit --}}
                                    @include('denuncias.modalEdit', ['denuncia' => $item])
                                    {{-- Modal Eliminar --}}
                                    @include('denuncias.modalDelete', ['denuncia' => $item])
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox display-4 d-block mb-2"></i>
                                                No hay denuncias registradas
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Mostrando {{ $denuncias->count() }} de {{ $denuncias->total() }} registros
                    </div>
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item {{ $denuncias->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $denuncias->previousPageUrl() }}">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                            @for ($i = 1; $i <= $denuncias->lastPage(); $i++)
                                <li class="page-item {{ $i == $denuncias->currentPage() ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $denuncias->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor
                            <li class="page-item {{ !$denuncias->hasMorePages() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $denuncias->nextPageUrl() }}">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </main>
        </div>
    </div>

    {{-- Modal Crear --}}
    @include('denuncias.modalCreate')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @vite('resources/js/denuncias.js')
</body>
</html>
