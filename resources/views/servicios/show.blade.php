@extends('layouts.app')

@section('title', 'Detalle del Servicio')

@section('content')
<div class="mb-4">
    <div class="page-title"><i class="bi bi-eye me-2 text-info"></i>Detalle del Servicio</div>
    <div class="page-subtitle">Información completa del servicio <strong>{{ $servicio->codigo }}</strong></div>
</div>

<div class="row g-4">
    <!-- Info principal -->
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-info-circle me-2"></i>Información del Servicio</span>
                @if($servicio->estado)
                    <span class="badge-activo">● Activo</span>
                @else
                    <span class="badge-inactivo">● Inactivo</span>
                @endif
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th style="width:200px; color:#64748b; font-size:0.85rem;">ID</th>
                        <td class="fw-semibold">{{ $servicio->id }}</td>
                    </tr>
                    <tr>
                        <th style="color:#64748b; font-size:0.85rem;">Código</th>
                        <td><span class="badge bg-light text-dark border fs-6">{{ $servicio->codigo }}</span></td>
                    </tr>
                    <tr>
                        <th style="color:#64748b; font-size:0.85rem;">Nombre</th>
                        <td class="fw-semibold">{{ $servicio->nombre }}</td>
                    </tr>
                    <tr>
                        <th style="color:#64748b; font-size:0.85rem;">Precio</th>
                        <td class="fw-semibold text-success">$ {{ number_format($servicio->precio, 2) }}</td>
                    </tr>
                    <tr>
                        <th style="color:#64748b; font-size:0.85rem;">Requiere Autorización</th>
                        <td>
                            @if($servicio->requiereAutorizacion)
                                <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Sí</span>
                            @else
                                <span class="text-muted"><i class="bi bi-dash-circle me-1"></i>No</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th style="color:#64748b; font-size:0.85rem;">Estado</th>
                        <td>
                            @if($servicio->estado)
                                <span class="badge-activo">● Activo</span>
                            @else
                                <span class="badge-inactivo">● Inactivo</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Fechas y acciones -->
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <span class="fw-semibold"><i class="bi bi-calendar3 me-2"></i>Fechas</span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block">Fecha de Creación</small>
                    <span class="fw-semibold">
                        @if(isset($servicio->created_at) && $servicio->created_at)
                            {{ \Carbon\Carbon::parse($servicio->created_at)->format('d/m/Y H:i') }}
                        @else
                            N/A
                        @endif
                    </span>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Última Actualización</small>
                    <span class="fw-semibold">
                        @if(isset($servicio->updated_at) && $servicio->updated_at)
                            {{ \Carbon\Carbon::parse($servicio->updated_at)->format('d/m/Y H:i') }}
                        @else
                            Sin actualizar
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Acciones rápidas -->
        <div class="card">
            <div class="card-header">
                <span class="fw-semibold"><i class="bi bi-lightning me-2"></i>Acciones</span>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('servicios.edit', $servicio->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-2"></i>Editar Servicio
                </a>
                <form action="{{ route('servicios.toggle-estado', $servicio->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-{{ $servicio->estado ? 'secondary' : 'success' }} w-100"
                        onclick="return confirm('¿Desea {{ $servicio->estado ? 'inactivar' : 'activar' }} este servicio?')">
                        <i class="bi bi-toggle-{{ $servicio->estado ? 'on' : 'off' }} me-2"></i>
                        {{ $servicio->estado ? 'Inactivar' : 'Activar' }} Servicio
                    </button>
                </form>
                <form action="{{ route('servicios.destroy', $servicio->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100"
                        onclick="return confirm('¿Está seguro de ELIMINAR el servicio {{ addslashes($servicio->nombre) }}? Esta acción no se puede deshacer.')">
                        <i class="bi bi-trash me-2"></i>Eliminar Servicio
                    </button>
                </form>
                <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver al Listado
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
