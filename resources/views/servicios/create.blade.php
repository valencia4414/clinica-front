@extends('layouts.app')

@section('title', 'Crear Servicio')

@section('content')
<div class="mb-4">
    <div class="page-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Crear Servicio</div>
    <div class="page-subtitle">Complete los campos para registrar un nuevo servicio</div>
</div>

<div class="card">
    <div class="card-header">
        <span class="fw-semibold"><i class="bi bi-form me-2"></i>Formulario de Registro</span>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('servicios.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <!-- Código -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Código <span class="text-danger">*</span></label>
                    <input type="text" name="codigo"
                        class="form-control @error('codigo') is-invalid @enderror"
                        value="{{ old('codigo') }}" maxlength="10" placeholder="Ej: SRV-001">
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
                        value="{{ old('nombre') }}" maxlength="500" placeholder="Nombre completo del servicio">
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
                            value="{{ old('precio') }}" placeholder="0.00">
                        @error('precio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Estado -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
                    <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                        <option value="1" {{ old('estado', '1') == '1' ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo</option>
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
                                {{ old('requiereAutorizacion') ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="requiereAutorizacion">
                                Requiere Autorización
                            </label>
                        </div>
                    </div>
                </div>

            </div>

            <hr class="mt-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-2"></i>Guardar Servicio
                </button>
                <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left me-2"></i>Cancelar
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