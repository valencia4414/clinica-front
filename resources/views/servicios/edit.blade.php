@extends('layouts.app')

@section('title', 'Editar Servicio')

@section('content')
<div class="mb-4">
    <div class="page-title"><i class="bi bi-pencil-square me-2 text-warning"></i>Editar Servicio</div>
    <div class="page-subtitle">Modifique los campos necesarios para el servicio <strong>{{ $servicio->codigo }}</strong></div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-form me-2"></i>Formulario de Actualización</span>
        <span class="badge {{ $servicio->estado ? 'bg-success' : 'bg-danger' }}">
            {{ $servicio->estado ? 'Activo' : 'Inactivo' }}
        </span>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('servicios.update', $servicio->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="row g-3">

                <!-- Código -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Código <span class="text-danger">*</span></label>
                    <input type="text" name="codigo"
                        class="form-control @error('codigo') is-invalid @enderror"
                        value="{{ old('codigo', $servicio->codigo) }}" maxlength="10">
                    @error('codigo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Máximo 10 caracteres. Debe ser único.</small>
                </div>

                <!-- Nombre -->
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                    <input type="text" name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre', $servicio->nombre) }}" maxlength="500">
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Precio -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Precio <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                        <input type="number" name="precio" step="0.01" min="0"
                            class="form-control @error('precio') is-invalid @enderror"
                            value="{{ old('precio', $servicio->precio) }}">
                        @error('precio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Estado -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
                    <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                        <option value="1" {{ old('estado', $servicio->estado ? '1' : '0') == '1' ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ old('estado', $servicio->estado ? '1' : '0') == '0' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                    @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Requiere Autorización -->
                <div class="col-md-4 d-flex align-items-end">
                    <div class="p-3 bg-light rounded-3 w-100">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="requiereAutorizacion"
                                value="1" id="requiereAutorizacion"
                                {{ old('requiereAutorizacion', $servicio->requiereAutorizacion) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="requiereAutorizacion">
                                Requiere Autorización
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Info fechas (solo lectura) -->
                @if(isset($servicio->created_at) && $servicio->created_at)
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Fecha de Creación</label>
                    <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($servicio->created_at)->format('d/m/Y H:i') }}" disabled>
                </div>
                @endif

                @if(isset($servicio->updated_at) && $servicio->updated_at)
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Última Actualización</label>
                    <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($servicio->updated_at)->format('d/m/Y H:i') }}" disabled>
                    <small class="text-muted">Se actualizará automáticamente al guardar.</small>
                </div>
                @endif

            </div>

            <hr class="mt-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning px-4">
                    <i class="bi bi-save me-2"></i>Actualizar Servicio
                </button>
                <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left me-2"></i>Cancelar
                </a>
                <a href="{{ route('servicios.show', $servicio->id) }}" class="btn btn-outline-info px-4 ms-auto">
                    <i class="bi bi-eye me-2"></i>Ver Detalle
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelector('form').addEventListener('submit', function () {
        const requiere = document.getElementById('requiereAutorizacion');
        if (!requiere.checked) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'requiereAutorizacion';
            input.value = '0';
            this.appendChild(input);
            requiere.removeAttribute('name');
        }
    });
</script>
@endsection