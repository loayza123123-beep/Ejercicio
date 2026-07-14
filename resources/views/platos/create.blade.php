@extends('layouts.app')

@section('title', 'Crear Plato')

@section('header', 'Crear Nuevo Plato')

@section('actions')
    <a href="{{ route('platos.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Datos del Plato</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('platos.store') }}" method="POST" id="platoForm">
                    @csrf
                    
                    <div class="row g-3">
                        <!-- Nombre -->
                        <div class="col-12">
                            <label for="nombre" class="form-label required">Nombre del Plato *</label>
                            <input type="text" 
                                   class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="{{ old('nombre') }}"
                                   placeholder="Ej: Lomo Saltado, Ceviche, etc."
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Precio -->
                        <div class="col-12 col-md-6">
                            <label for="precio" class="form-label required">Precio (Bs.) *</label>
                            <div class="input-group">
                                <span class="input-group-text">Bs.</span>
                                <input type="number" 
                                       class="form-control @error('precio') is-invalid @enderror" 
                                       id="precio" 
                                       name="precio" 
                                       value="{{ old('precio') }}"
                                       step="0.01"
                                       min="0"
                                       placeholder="0.00"
                                       required>
                                @error('precio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Categoría -->
                        <div class="col-12 col-md-6">
                            <label for="categoria" class="form-label required">Categoría *</label>
                            <select class="form-select @error('categoria') is-invalid @enderror" 
                                    id="categoria" 
                                    name="categoria" 
                                    required>
                                <option value="">Seleccionar categoría</option>
                                <option value="Entrada" {{ old('categoria') == 'Entrada' ? 'selected' : '' }}>Entrada</option>
                                <option value="Plato Principal" {{ old('categoria') == 'Plato Principal' ? 'selected' : '' }}>Plato Principal</option>
                                <option value="Postre" {{ old('categoria') == 'Postre' ? 'selected' : '' }}>Postre</option>
                                <option value="Bebida" {{ old('categoria') == 'Bebida' ? 'selected' : '' }}>Bebida</option>
                                <option value="Acompañamiento" {{ old('categoria') == 'Acompañamiento' ? 'selected' : '' }}>Acompañamiento</option>
                            </select>
                            @error('categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div class="col-12">
                            <label for="estado" class="form-label required">Estado *</label>
                            <div class="row g-2">
                                <div class="col-12 col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="estado" 
                                               id="estadoActivo" 
                                               value="1"
                                               {{ old('estado', 1) == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="estadoActivo">
                                            <span class="badge bg-success">Activo</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="estado" 
                                               id="estadoInactivo" 
                                               value="0"
                                               {{ old('estado') == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="estadoInactivo">
                                            <span class="badge bg-danger">Inactivo</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('estado')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex flex-column flex-sm-row gap-2 justify-content-end">
                        <a href="{{ route('platos.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Guardar Plato
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .required:after {
        content: " *";
        color: red;
    }
    .form-check-input:checked + .form-check-label .badge {
        transform: scale(1.05);
        transition: transform 0.2s;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validación en tiempo real del precio
        const precioInput = document.getElementById('precio');
        precioInput.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
            // Limitar a 2 decimales
            if (this.value.includes('.')) {
                const parts = this.value.split('.');
                if (parts[1] && parts[1].length > 2) {
                    this.value = parseFloat(this.value).toFixed(2);
                }
            }
        });
    });
</script>
@endpush