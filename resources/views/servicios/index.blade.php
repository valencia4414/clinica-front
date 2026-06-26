@extends('layouts.app')

@section('title', 'Listar Servicios')

@section('content')

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <div class="page-title">
            <i class="bi bi-list-ul me-2 text-primary"></i>Servicios
        </div>
        <div class="page-subtitle">
            Listado de todos los servicios registrados
        </div>
    </div>

    <a href="{{ route('servicios.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nuevo Servicio
    </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('servicios.index') }}" class="row g-2 align-items-end">

            <div class="col-md-4">
                <label class="form-label fw-semibold mb-1" style="font-size:0.82rem;">
                    Buscar
                </label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        name="buscar"
                        value="{{ request('buscar') }}"
                        class="form-control"
                        placeholder="Código o nombre..."
                    >
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:0.82rem;">
                    Estado
                </label>

                <select name="estado" class="form-select">
                    <option value="">Todos</option>
                    <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>
                        Activo
                    </option>
                    <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>
                        Inactivo
                    </option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>

                <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>

        </form>
    </div>
</div>

<!-- Tabla -->
<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold text-dark">
            <i class="bi bi-table me-2"></i>Resultados
        </span>

        <span class="badge bg-secondary">
            {{ count($servicios) }} registros
        </span>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>Req. Autorización</th>
                        <th>Precio</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($servicios as $servicio)

                        <tr>

                            <td class="ps-4 text-muted fw-semibold">
                                {{ $servicio['id'] ?? '' }}
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $servicio['codigo'] ?? '' }}
                                </span>
                            </td>

                            <td class="fw-semibold">
                                {{ $servicio['nombre'] ?? '' }}
                            </td>

                            <td>
                                @if($servicio['estado'] ?? false)
                                    <span class="badge-activo">● Activo</span>
                                @else
                                    <span class="badge-inactivo">● Inactivo</span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($servicio['requiereAutorizacion'] ?? false)
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                @else
                                    <i class="bi bi-dash-circle text-muted"></i>
                                @endif
                            </td>

                            <td>
                                $ {{ number_format($servicio['precio'] ?? 0, 2) }}
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-1">

                                    <a href="{{ route('servicios.show', $servicio['id']) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('servicios.edit', $servicio['id']) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('servicios.destroy', $servicio['id']) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Eliminar"
                                                onclick="return confirm('¿Está seguro de eliminar este servicio?')">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">

                                <i class="bi bi-inbox display-6 d-block mb-2"></i>

                                No se encontraron servicios registrados.

                                <br>

                                <a href="{{ route('servicios.create') }}"
                                   class="btn btn-primary btn-sm mt-2">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Crear primer servicio
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection